<?php

use App\Actions\Paket\DaftarkanKePaketAction;
use App\Livewire\Admin\SerahTerimaPaket;
use App\Livewire\Nasabah\ProgresPaket;
use App\Models\AdminSetting;
use App\Models\KepesertaanPaket;
use App\Models\KolektorNasabah;
use App\Models\LogAktivitas;
use App\Models\LogNotifikasi;
use App\Models\ProdukTabungan;
use App\Models\SaldoProduk;
use App\Models\TransaksiPenarikan;
use App\Models\TransaksiSetoran;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;

/**
 * @return array{0: User, 1: KepesertaanPaket}
 */
function p61Fixture(array $opsi = []): array
{
    $nasabah = User::factory()->nasabah()->create();
    $produk = ProdukTabungan::create([
        'nama' => 'Paket P61',
        'tipe' => 'paket',
        'persen_komisi' => 0,
        'harga_per_hari' => 10000,
        'tanggal_boleh_cair' => $opsi['tanggal_boleh_cair'] ?? now()->toDateString(),
        'status' => 'aktif',
    ]);

    $kepesertaan = KepesertaanPaket::create([
        'nasabah_id' => $nasabah->id,
        'produk_id' => $produk->id,
        'tanggal_mulai_ikut' => now()->toDateString(),
        'metode_pengambilan' => $opsi['metode'] ?? null,
        'status_serah_terima' => 'belum',
        'komitmen_disetujui_pada' => now(),
        'komitmen_via' => 'migrasi',
    ]);

    if ($opsi['lunas'] ?? false) {
        DB::table('transaksi_setoran')->insert([
            'nasabah_id' => $nasabah->id,
            'produk_id' => $produk->id,
            'kepesertaan_id' => $kepesertaan->id,
            'nominal' => 10000,
            'tanggal_transaksi' => now()->toDateString(),
            'tanggal_input_sistem' => now(),
            'input_by' => $nasabah->id,
            'sumber_input' => 'real_time',
            'status' => 'tercatat',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    return [$nasabah, $kepesertaan->fresh()];
}

function p61JadikanBinaan(User $kolektor, User $nasabah): void
{
    KolektorNasabah::create([
        'kolektor_id' => $kolektor->id,
        'nasabah_id' => $nasabah->id,
        'tanggal_mulai_ditangani' => now()->toDateString(),
        'status' => 'aktif',
    ]);
}

function p61IsiFormKonfirmasi(Testable $tes, string $nama): Testable
{
    return $tes
        ->set('diterimaOleh', $nama)
        ->set('tanggalSerahTerima', now()->toDateString())
        ->set('buktiFoto', UploadedFile::fake()->image('bukti.jpg'));
}

it('nasabah memilih metode pengambilan setelah tanggal boleh cair dan tanpa tunggakan', function () {
    [$nasabah, $kepesertaan] = p61Fixture(['lunas' => true]);

    Livewire::actingAs($nasabah)
        ->test(ProgresPaket::class)
        ->call('pilihMetodePengambilan', $kepesertaan->id, 'diantar_kolektor');

    expect($kepesertaan->fresh()->metode_pengambilan)->toBe('diantar_kolektor');
});

it('nasabah menolak memilih metode sebelum tanggal boleh cair', function () {
    [$nasabah, $kepesertaan] = p61Fixture([
        'lunas' => true,
        'tanggal_boleh_cair' => now()->addDay()->toDateString(),
    ]);

    Livewire::actingAs($nasabah)
        ->test(ProgresPaket::class)
        ->call('pilihMetodePengambilan', $kepesertaan->id, 'ambil_sendiri')
        ->assertSee('belum boleh cair');

    expect($kepesertaan->fresh()->metode_pengambilan)->toBeNull();
});

it('nasabah menolak memilih metode saat masih ada tunggakan', function () {
    [$nasabah, $kepesertaan] = p61Fixture();

    Livewire::actingAs($nasabah)
        ->test(ProgresPaket::class)
        ->call('pilihMetodePengambilan', $kepesertaan->id, 'ambil_sendiri')
        ->assertSee('Lunasi tunggakan');

    expect($kepesertaan->fresh()->metode_pengambilan)->toBeNull();
});

it('admin mengonfirmasi serah terima lengkap dengan foto bukti', function () {
    Queue::fake();
    Storage::fake('local');
    [$nasabah, $kepesertaan] = p61Fixture(['lunas' => true, 'metode' => 'ambil_sendiri']);
    $admin = User::factory()->admin()->create();

    p61IsiFormKonfirmasi(
        Livewire::actingAs($admin)->test(SerahTerimaPaket::class),
        'Budi Santoso'
    )->call('konfirmasi', $kepesertaan->id);

    $kepesertaan->refresh();

    expect($kepesertaan->status_serah_terima)->toBe('sudah_diterima')
        ->and($kepesertaan->diterima_oleh)->toBe('Budi Santoso')
        ->and($kepesertaan->tanggal_serah_terima?->toDateString())->toBe(now()->toDateString())
        ->and(Storage::disk('local')->exists((string) $kepesertaan->bukti_foto_url))->toBeTrue()
        ->and(LogAktivitas::where('aksi', 'serah_terima_paket')->where('entitas_id', $kepesertaan->id)->count())->toBe(1)
        ->and(LogNotifikasi::where('nasabah_id', $nasabah->id)->where('judul', 'Serah Terima Paket')->exists())->toBeTrue();
});

it('menolak konfirmasi kedua kali dan tidak mencatat log ganda', function () {
    Queue::fake();
    Storage::fake('local');
    [$nasabah, $kepesertaan] = p61Fixture(['lunas' => true, 'metode' => 'ambil_sendiri']);
    $admin = User::factory()->admin()->create();

    p61IsiFormKonfirmasi(
        Livewire::actingAs($admin)->test(SerahTerimaPaket::class),
        'Budi Santoso'
    )->call('konfirmasi', $kepesertaan->id);

    p61IsiFormKonfirmasi(
        Livewire::actingAs($admin)->test(SerahTerimaPaket::class),
        'Budi Santoso'
    )->call('konfirmasi', $kepesertaan->id)
        ->assertSee('sudah pernah diserahkan');

    expect(LogAktivitas::where('aksi', 'serah_terima_paket')->where('entitas_id', $kepesertaan->id)->count())->toBe(1);
});

it('kolektor penanggung jawab mengonfirmasi penyerahan diantar kolektor', function () {
    Queue::fake();
    Storage::fake('local');
    [$nasabah, $kepesertaan] = p61Fixture(['lunas' => true, 'metode' => 'diantar_kolektor']);
    $kolektor = User::factory()->kolektor()->create();
    p61JadikanBinaan($kolektor, $nasabah);

    p61IsiFormKonfirmasi(
        Livewire::actingAs($kolektor)->test(SerahTerimaPaket::class),
        'Kolektor Kurir'
    )->call('konfirmasi', $kepesertaan->id);

    expect($kepesertaan->fresh()->status_serah_terima)->toBe('sudah_diterima');
});

it('kolektor tidak dapat mengonfirmasi metode ambil sendiri', function () {
    Storage::fake('local');
    [$nasabah, $kepesertaan] = p61Fixture(['lunas' => true, 'metode' => 'ambil_sendiri']);
    $kolektor = User::factory()->kolektor()->create();
    p61JadikanBinaan($kolektor, $nasabah);

    p61IsiFormKonfirmasi(
        Livewire::actingAs($kolektor)->test(SerahTerimaPaket::class),
        'Kolektor Kurir'
    )->call('konfirmasi', $kepesertaan->id)
        ->assertSee('hanya dikonfirmasi admin');

    expect($kepesertaan->fresh()->status_serah_terima)->toBe('belum');
});

it('kolektor tidak dapat mengonfirmasi nasabah di luar binaannya', function () {
    Storage::fake('local');
    [$nasabah, $kepesertaan] = p61Fixture(['lunas' => true, 'metode' => 'diantar_kolektor']);
    $kolektor = User::factory()->kolektor()->create();

    p61IsiFormKonfirmasi(
        Livewire::actingAs($kolektor)->test(SerahTerimaPaket::class),
        'Kolektor Kurir'
    )->call('konfirmasi', $kepesertaan->id)
        ->assertSee('penanggung jawab');

    expect($kepesertaan->fresh()->status_serah_terima)->toBe('belum');
});

it('menolak foto bukti yang bukan gambar', function () {
    [$nasabah, $kepesertaan] = p61Fixture(['lunas' => true, 'metode' => 'ambil_sendiri']);
    $admin = User::factory()->admin()->create();

    Livewire::actingAs($admin)
        ->test(SerahTerimaPaket::class)
        ->set('diterimaOleh', 'Budi Santoso')
        ->set('tanggalSerahTerima', now()->toDateString())
        ->set('buktiFoto', UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'))
        ->call('konfirmasi', $kepesertaan->id)
        ->assertHasErrors(['buktiFoto']);

    expect($kepesertaan->fresh()->status_serah_terima)->toBe('belum');
});

it('halaman serah terima hanya untuk admin dan kolektor', function () {
    $admin = User::factory()->admin()->create();
    $kolektor = User::factory()->kolektor()->create();
    $nasabah = User::factory()->nasabah()->create();

    $this->actingAs($admin)->get('/serah-terima-paket')->assertOk();
    $this->actingAs($kolektor)->get('/serah-terima-paket')->assertOk();
    $this->actingAs($nasabah)->get('/serah-terima-paket')->assertForbidden();
});

it('menyajikan foto bukti hanya kepada pihak berwenang', function () {
    Storage::fake('local');
    [$nasabah, $kepesertaan] = p61Fixture(['lunas' => true, 'metode' => 'ambil_sendiri']);
    $admin = User::factory()->admin()->create();
    $nasabahLain = User::factory()->nasabah()->create();

    $path = 'serah-terima/bukti-p61.jpg';
    Storage::disk('local')->put($path, 'isi-gambar');
    $kepesertaan->update([
        'status_serah_terima' => 'sudah_diterima',
        'diterima_oleh' => 'Budi Santoso',
        'tanggal_serah_terima' => now()->toDateString(),
        'bukti_foto_url' => $path,
    ]);

    $this->actingAs($admin)->get(route('serah-terima.bukti', $kepesertaan))->assertOk();
    $this->actingAs($nasabah)->get(route('serah-terima.bukti', $kepesertaan))->assertOk();
    $this->actingAs($nasabahLain)->get(route('serah-terima.bukti', $kepesertaan))->assertForbidden();
});

it('kepesertaan yang sudah diterima keluar dari hitungan tunggakan dan daftar aktif', function () {
    [$nasabah, $kepesertaan] = p61Fixture();

    $kepesertaan->update(['status_serah_terima' => 'sudah_diterima']);

    expect($kepesertaan->hitungUlangKepesertaan(false))
        ->toBe(['tunggakan_hari' => 0, 'tunggakan_rupiah' => 0]);

    $this->actingAs($nasabah)->get('/dashboard')->assertOk()
        ->assertViewHas('kepesertaanAktif', fn ($aktif) => $aktif === null);
});

it('dapat membuka dan menutup drawer bukti serah terima dengan detail lengkap', function () {
    Storage::fake('local');
    [$nasabah, $kepesertaan] = p61Fixture(['lunas' => true, 'metode' => 'diantar_kolektor']);
    $admin = User::factory()->admin()->create();

    $path = 'serah-terima/bukti-drawer.jpg';
    Storage::disk('local')->put($path, 'isi-gambar-bukti');
    $kepesertaan->update([
        'status_serah_terima' => 'sudah_diterima',
        'diterima_oleh' => 'Siti Nurhaliza',
        'tanggal_serah_terima' => now()->toDateString(),
        'bukti_foto_url' => $path,
    ]);

    Livewire::actingAs($admin)
        ->test(SerahTerimaPaket::class)
        ->call('pilihFilter', 'sudah')
        ->assertSee('Lihat bukti')
        ->call('bukaBukti', $kepesertaan->id)
        ->assertSee('Bukti Serah Terima')
        ->assertSee('Diverifikasi Fisik Paket')
        ->assertSee('Siti Nurhaliza')
        ->assertSee(route('serah-terima.bukti', $kepesertaan))
        ->call('tutupBukti')
        ->assertDontSee('Diverifikasi Fisik Paket');
});

it('opsi 1 cairkan uang memotong saldo penuh, mencatat komisi 10%, dan menutup kepesertaan', function () {
    Storage::fake('local');
    [$nasabah, $kepesertaan] = p61Fixture(['metode' => 'diantar_kolektor', 'tanggal_boleh_cair' => now()->addDays(30)->toDateString()]);
    $admin = User::factory()->admin()->create();

    DB::table('transaksi_setoran')->insert([
        'nasabah_id' => $nasabah->id,
        'produk_id' => $kepesertaan->produk_id,
        'kepesertaan_id' => $kepesertaan->id,
        'nominal' => 200000,
        'tanggal_transaksi' => now()->toDateString(),
        'tanggal_input_sistem' => now(),
        'input_by' => $admin->id,
        'sumber_input' => 'real_time',
        'status' => 'tercatat',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    SaldoProduk::create(['nasabah_id' => $nasabah->id, 'produk_id' => $kepesertaan->produk_id, 'saldo' => 200000]);

    Livewire::actingAs($admin)
        ->test(SerahTerimaPaket::class)
        ->set('konfirmasiId', $kepesertaan->id)
        ->set('opsiPenyelesaian', 'cair_uang')
        ->set('diterimaOleh', 'Nasabah')
        ->set('tanggalSerahTerima', now()->toDateString())
        ->set('buktiFoto', UploadedFile::fake()->image('bukti.jpg'))
        ->call('konfirmasi', $kepesertaan->id)
        ->assertHasNoErrors();

    $kepesertaan->refresh();
    expect(session('error'))->toBeNull()
        ->and($kepesertaan->status_serah_terima)->toBe('sudah_diterima')
        ->and($kepesertaan->keputusan_akhir)->toBe('selesai_diserahkan')
        ->and((float) $kepesertaan->nominal_komisi_serah_terima)->toBe(20000.0)
        ->and((float) SaldoProduk::where('nasabah_id', $nasabah->id)->where('produk_id', $kepesertaan->produk_id)->value('saldo'))->toBe(0.0);

    $penarikan = TransaksiPenarikan::where('nasabah_id', $nasabah->id)->where('produk_id', $kepesertaan->produk_id)->first();
    expect($penarikan)->not->toBeNull()
        ->and($penarikan->status)->toBe('selesai')
        ->and((float) $penarikan->nominal_diminta)->toBe(200000.0)
        ->and((float) $penarikan->nominal_komisi)->toBe(20000.0)
        ->and((float) $penarikan->nominal_diterima)->toBe(180000.0);
});

it('opsi 2b sebagian barang menyimpan barang diserahkan, komisi 5A, dan menutup kepesertaan', function () {
    Storage::fake('local');
    $nasabah = User::factory()->nasabah()->create();
    $produk = ProdukTabungan::create([
        'nama' => 'Paket Barang',
        'tipe' => 'paket',
        'persen_komisi' => 0,
        'harga_per_hari' => 10000,
        'tanggal_boleh_cair' => now()->addDays(30)->toDateString(),
        'status' => 'aktif',
        'isi_paket' => [
            ['nama' => 'Beras', 'jumlah' => 1, 'harga' => 150000],
            ['nama' => 'Gula', 'jumlah' => 1, 'harga' => 50000],
            ['nama' => 'Minyak', 'jumlah' => 1, 'harga' => 80000],
        ],
    ]);
    $kepesertaan = KepesertaanPaket::create([
        'nasabah_id' => $nasabah->id,
        'produk_id' => $produk->id,
        'tanggal_mulai_ikut' => now()->toDateString(),
        'metode_pengambilan' => 'ambil_sendiri',
        'status_serah_terima' => 'belum',
        'komitmen_disetujui_pada' => now(),
        'komitmen_via' => 'migrasi',
    ]);
    $admin = User::factory()->admin()->create();
    DB::table('transaksi_setoran')->insert([
        'nasabah_id' => $nasabah->id,
        'produk_id' => $produk->id,
        'kepesertaan_id' => $kepesertaan->id,
        'nominal' => 200000,
        'tanggal_transaksi' => now()->toDateString(),
        'tanggal_input_sistem' => now(),
        'input_by' => $admin->id,
        'sumber_input' => 'real_time',
        'status' => 'tercatat',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    SaldoProduk::create(['nasabah_id' => $nasabah->id, 'produk_id' => $produk->id, 'saldo' => 200000]);

    Livewire::actingAs($admin)
        ->test(SerahTerimaPaket::class)
        ->call('bukaKonfirmasi', $kepesertaan->id)
        ->set('opsiPenyelesaian', 'sebagian_barang')
        ->set('barangDipilih.0.dipilih', true)
        ->set('barangDipilih.1.dipilih', true)
        ->set('diterimaOleh', 'Nasabah')
        ->set('tanggalSerahTerima', now()->toDateString())
        ->set('buktiFoto', UploadedFile::fake()->image('bukti.jpg'))
        ->call('konfirmasi', $kepesertaan->id)
        ->assertHasNoErrors();

    $kepesertaan->refresh();
    expect($kepesertaan->status_serah_terima)->toBe('sudah_diterima')
        ->and($kepesertaan->keputusan_akhir)->toBe('selesai_diserahkan')
        ->and($kepesertaan->opsi_penyelesaian_serah_terima)->toBe('sebagian_barang')
        ->and($kepesertaan->barang_diserahkan)->toHaveCount(2)
        ->and((float) $kepesertaan->nominal_komisi_serah_terima)->toBe(0.0)
        ->and((float) SaldoProduk::where('nasabah_id', $nasabah->id)->where('produk_id', $produk->id)->value('saldo'))->toBe(0.0);

    $penarikan = TransaksiPenarikan::where('nasabah_id', $nasabah->id)->where('produk_id', $produk->id)->first();
    expect($penarikan)->not->toBeNull()
        ->and($penarikan->status)->toBe('selesai')
        ->and((float) $penarikan->nominal_diminta)->toBe(200000.0)
        ->and((float) $penarikan->nominal_komisi)->toBe(0.0);
});

it('kepesertaan selesai diserahkan bisa didaftarkan ulang ke paket', function () {
    [$nasabah, $kepesertaan] = p61Fixture(['metode' => 'diantar_kolektor', 'lunas' => true]);
    $kepesertaan->update(['status_serah_terima' => 'sudah_diterima', 'keputusan_akhir' => 'selesai_diserahkan']);

    $produk = ProdukTabungan::find($kepesertaan->produk_id);
    $admin = User::factory()->admin()->create();

    $baru = app(DaftarkanKePaketAction::class)->execute(
        $admin,
        $nasabah,
        $produk,
        'daftar ulang setelah serah terima'
    );

    expect($baru->id)->not->toBe($kepesertaan->id)
        ->and($baru->keputusan_akhir)->toBeNull();
});

it('opsi 2a lunasi sisa setelah terpenuhi menutup kepesertaan sebagai serah terima normal', function () {
    Storage::fake('local');
    [$nasabah, $kepesertaan] = p61Fixture(['metode' => 'diantar_kolektor', 'lunas' => true]);
    $admin = User::factory()->admin()->create();
    SaldoProduk::create(['nasabah_id' => $nasabah->id, 'produk_id' => $kepesertaan->produk_id, 'saldo' => 10000]);

    Livewire::actingAs($admin)
        ->test(SerahTerimaPaket::class)
        ->call('bukaKonfirmasi', $kepesertaan->id)
        ->set('opsiPenyelesaian', 'lunasi_sisa')
        ->set('diterimaOleh', 'Nasabah')
        ->set('tanggalSerahTerima', now()->toDateString())
        ->set('buktiFoto', UploadedFile::fake()->image('bukti.jpg'))
        ->call('konfirmasi', $kepesertaan->id)
        ->assertHasNoErrors();
    expect(session('error'))->toBeNull();

    $kepesertaan->refresh();
    expect($kepesertaan->status_serah_terima)->toBe('sudah_diterima')
        ->and($kepesertaan->keputusan_akhir)->toBe('selesai_diserahkan')
        ->and($kepesertaan->opsi_penyelesaian_serah_terima)->toBe('lunasi_sisa')
        ->and((float) SaldoProduk::where('nasabah_id', $nasabah->id)->where('produk_id', $kepesertaan->produk_id)->value('saldo'))->toBe(0.0);

    expect(TransaksiPenarikan::where('nasabah_id', $nasabah->id)->where('produk_id', $kepesertaan->produk_id)->count())->toBe(0);
});

it('opsi 2b over-budget mencatat selisih bayar sebagai setoran tercatat dan komisi 1A+5A', function () {
    Storage::fake('local');
    $nasabah = User::factory()->nasabah()->create();
    $produk = ProdukTabungan::create([
        'nama' => 'Paket Barang Over',
        'tipe' => 'paket',
        'persen_komisi' => 0,
        'harga_per_hari' => 10000,
        'tanggal_boleh_cair' => now()->addDays(30)->toDateString(),
        'status' => 'aktif',
        'isi_paket' => [
            ['nama' => 'Beras', 'jumlah' => 1, 'harga' => 100000],
            ['nama' => 'Gula', 'jumlah' => 1, 'harga' => 50000],
        ],
    ]);
    $kepesertaan = KepesertaanPaket::create([
        'nasabah_id' => $nasabah->id,
        'produk_id' => $produk->id,
        'tanggal_mulai_ikut' => now()->toDateString(),
        'metode_pengambilan' => 'ambil_sendiri',
        'status_serah_terima' => 'belum',
        'komitmen_disetujui_pada' => now(),
        'komitmen_via' => 'migrasi',
    ]);
    $admin = User::factory()->admin()->create();
    DB::table('transaksi_setoran')->insert([
        'nasabah_id' => $nasabah->id,
        'produk_id' => $produk->id,
        'kepesertaan_id' => $kepesertaan->id,
        'nominal' => 100000,
        'tanggal_transaksi' => now()->toDateString(),
        'tanggal_input_sistem' => now(),
        'input_by' => $admin->id,
        'sumber_input' => 'real_time',
        'status' => 'tercatat',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    SaldoProduk::create(['nasabah_id' => $nasabah->id, 'produk_id' => $produk->id, 'saldo' => 100000]);

    Livewire::actingAs($admin)
        ->test(SerahTerimaPaket::class)
        ->call('bukaKonfirmasi', $kepesertaan->id)
        ->set('opsiPenyelesaian', 'sebagian_barang')
        ->set('barangDipilih.0.dipilih', true)
        ->set('barangDipilih.1.dipilih', true)
        ->set('nominalSelisihBayarInput', '50000')
        ->set('diterimaOleh', 'Nasabah')
        ->set('tanggalSerahTerima', now()->toDateString())
        ->set('buktiFoto', UploadedFile::fake()->image('bukti.jpg'))
        ->call('konfirmasi', $kepesertaan->id)
        ->assertHasNoErrors();
    expect(session('error'))->toBeNull();

    $kepesertaan->refresh();
    expect($kepesertaan->status_serah_terima)->toBe('sudah_diterima')
        ->and($kepesertaan->keputusan_akhir)->toBe('selesai_diserahkan')
        ->and((float) $kepesertaan->nominal_selisih_bayar)->toBe(50000.0)
        ->and((float) $kepesertaan->nominal_komisi_serah_terima)->toBe(5000.0)
        ->and((float) SaldoProduk::where('nasabah_id', $nasabah->id)->where('produk_id', $produk->id)->value('saldo'))->toBe(0.0);

    $selisihSetoran = TransaksiSetoran::where('kepesertaan_id', $kepesertaan->id)
        ->where('catatan', 'like', '%selisih serah terima paket%')
        ->first();
    expect($selisihSetoran)->not->toBeNull()
        ->and((float) $selisihSetoran->nominal)->toBe(50000.0)
        ->and($selisihSetoran->status)->toBe('tercatat');

    $penarikan = TransaksiPenarikan::where('nasabah_id', $nasabah->id)->where('produk_id', $produk->id)->first();
    expect($penarikan)->not->toBeNull()
        ->and($penarikan->status)->toBe('selesai')
        ->and((float) $penarikan->nominal_diminta)->toBe(100000.0)
        ->and((float) $penarikan->nominal_komisi)->toBe(5000.0)
        ->and((float) $penarikan->nominal_diterima)->toBe(95000.0)
        ->and((bool) $penarikan->mempengaruhi_kas)->toBeFalse();
});

it('opsi 1 cairkan uang diantar kolektor yang dikonfirmasi admin mempengaruhi kas kolektor penanggung jawab', function () {
    Storage::fake('local');
    AdminSetting::set('izinkan_kas_minus', 'true');

    [$nasabah, $kepesertaan] = p61Fixture(['metode' => 'diantar_kolektor', 'tanggal_boleh_cair' => now()->addDays(30)->toDateString()]);
    $admin = User::factory()->admin()->create();
    $kolektor = User::factory()->kolektor()->create();
    KolektorNasabah::create([
        'kolektor_id' => $kolektor->id,
        'nasabah_id' => $nasabah->id,
        'tanggal_mulai_ditangani' => now()->toDateString(),
        'status' => 'aktif',
    ]);

    DB::table('transaksi_setoran')->insert([
        'nasabah_id' => $nasabah->id,
        'produk_id' => $kepesertaan->produk_id,
        'kepesertaan_id' => $kepesertaan->id,
        'nominal' => 200000,
        'tanggal_transaksi' => now()->toDateString(),
        'tanggal_input_sistem' => now(),
        'input_by' => $admin->id,
        'sumber_input' => 'real_time',
        'status' => 'tercatat',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    SaldoProduk::create(['nasabah_id' => $nasabah->id, 'produk_id' => $kepesertaan->produk_id, 'saldo' => 200000]);

    Livewire::actingAs($admin)
        ->test(SerahTerimaPaket::class)
        ->set('konfirmasiId', $kepesertaan->id)
        ->set('opsiPenyelesaian', 'cair_uang')
        ->set('diterimaOleh', 'Nasabah')
        ->set('tanggalSerahTerima', now()->toDateString())
        ->set('buktiFoto', UploadedFile::fake()->image('bukti.jpg'))
        ->call('konfirmasi', $kepesertaan->id)
        ->assertHasNoErrors();

    $penarikan = TransaksiPenarikan::where('nasabah_id', $nasabah->id)->where('produk_id', $kepesertaan->produk_id)->first();
    expect($penarikan)->not->toBeNull()
        ->and($penarikan->status)->toBe('selesai')
        ->and((int) $penarikan->dibayar_oleh)->toBe($kolektor->id)
        ->and((bool) $penarikan->mempengaruhi_kas)->toBeTrue()
        ->and((float) $penarikan->nominal_diterima)->toBe(180000.0);
});

it('opsi 2a in-flow mencatat setoran pelunasan sisa lalu menyelesaikan serah terima normal dalam satu aksi', function () {
    Storage::fake('local');
    [$nasabah, $kepesertaan] = p61Fixture(['metode' => 'diantar_kolektor', 'lunas' => false]);
    $admin = User::factory()->admin()->create();
    SaldoProduk::create(['nasabah_id' => $nasabah->id, 'produk_id' => $kepesertaan->produk_id, 'saldo' => 0]);

    Livewire::actingAs($admin)
        ->test(SerahTerimaPaket::class)
        ->call('bukaKonfirmasi', $kepesertaan->id)
        ->set('opsiPenyelesaian', 'lunasi_sisa')
        ->set('nominalPelunasanSisaInput', '10000')
        ->set('diterimaOleh', 'Nasabah')
        ->set('tanggalSerahTerima', now()->toDateString())
        ->set('buktiFoto', UploadedFile::fake()->image('bukti.jpg'))
        ->call('konfirmasi', $kepesertaan->id)
        ->assertHasNoErrors();

    expect(session('error'))->toBeNull();

    $kepesertaan->refresh();
    expect($kepesertaan->status_serah_terima)->toBe('sudah_diterima')
        ->and($kepesertaan->keputusan_akhir)->toBe('selesai_diserahkan')
        ->and($kepesertaan->opsi_penyelesaian_serah_terima)->toBe('lunasi_sisa')
        ->and((float) SaldoProduk::where('nasabah_id', $nasabah->id)->where('produk_id', $kepesertaan->produk_id)->value('saldo'))->toBe(0.0);

    $setoranPelunasan = TransaksiSetoran::where('kepesertaan_id', $kepesertaan->id)
        ->where('catatan', 'like', '%pelunasan sisa serah terima paket (opsi 2a)%')
        ->first();

    expect($setoranPelunasan)->not->toBeNull()
        ->and((float) $setoranPelunasan->nominal)->toBe(10000.0)
        ->and($setoranPelunasan->status)->toBe('tercatat');

    expect(TransaksiPenarikan::where('nasabah_id', $nasabah->id)->where('produk_id', $kepesertaan->produk_id)->count())->toBe(0);
});

it('opsi 2b boleh dipilih meski kepesertaan sudah eligible serah terima normal', function () {
    Storage::fake('local');
    $nasabah = User::factory()->nasabah()->create();
    $produk = ProdukTabungan::create([
        'nama' => 'Paket Barang Eligible',
        'tipe' => 'paket',
        'persen_komisi' => 0,
        'harga_per_hari' => 10000,
        'tanggal_boleh_cair' => now()->toDateString(),
        'status' => 'aktif',
        'isi_paket' => [
            ['nama' => 'Beras', 'jumlah' => 1, 'harga' => 10000],
            ['nama' => 'Gula', 'jumlah' => 1, 'harga' => 5000],
        ],
    ]);
    $kepesertaan = KepesertaanPaket::create([
        'nasabah_id' => $nasabah->id,
        'produk_id' => $produk->id,
        'tanggal_mulai_ikut' => now()->toDateString(),
        'metode_pengambilan' => 'ambil_sendiri',
        'status_serah_terima' => 'belum',
        'komitmen_disetujui_pada' => now(),
        'komitmen_via' => 'migrasi',
    ]);
    $admin = User::factory()->admin()->create();

    DB::table('transaksi_setoran')->insert([
        'nasabah_id' => $nasabah->id,
        'produk_id' => $produk->id,
        'kepesertaan_id' => $kepesertaan->id,
        'nominal' => 10000,
        'tanggal_transaksi' => now()->toDateString(),
        'tanggal_input_sistem' => now(),
        'input_by' => $admin->id,
        'sumber_input' => 'real_time',
        'status' => 'tercatat',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    SaldoProduk::create(['nasabah_id' => $nasabah->id, 'produk_id' => $produk->id, 'saldo' => 10000]);

    Livewire::actingAs($admin)
        ->test(SerahTerimaPaket::class)
        ->call('bukaKonfirmasi', $kepesertaan->id)
        ->set('opsiPenyelesaian', 'sebagian_barang')
        ->set('barangDipilih.0.dipilih', true)
        ->set('diterimaOleh', 'Nasabah')
        ->set('tanggalSerahTerima', now()->toDateString())
        ->set('buktiFoto', UploadedFile::fake()->image('bukti.jpg'))
        ->call('konfirmasi', $kepesertaan->id)
        ->assertHasNoErrors();

    expect(session('error'))->toBeNull();

    $kepesertaan->refresh();
    expect($kepesertaan->status_serah_terima)->toBe('sudah_diterima')
        ->and($kepesertaan->keputusan_akhir)->toBe('selesai_diserahkan')
        ->and($kepesertaan->opsi_penyelesaian_serah_terima)->toBe('sebagian_barang')
        ->and($kepesertaan->barang_diserahkan)->toHaveCount(1);
});

it('preview dan eksekusi serah terima memakai sumber terkumpul live yang konsisten', function () {
    Storage::fake('local');
    [$nasabah, $kepesertaan] = p61Fixture(['metode' => 'diantar_kolektor', 'tanggal_boleh_cair' => now()->addDays(30)->toDateString()]);
    $admin = User::factory()->admin()->create();

    // Simulasi data lama/stale: kolom total_aktual_terkumpul tidak sinkron dengan setoran aktual.
    DB::table('transaksi_setoran')->insert([
        'nasabah_id' => $nasabah->id,
        'produk_id' => $kepesertaan->produk_id,
        'kepesertaan_id' => $kepesertaan->id,
        'nominal' => 150000,
        'tanggal_transaksi' => now()->toDateString(),
        'tanggal_input_sistem' => now(),
        'input_by' => $admin->id,
        'sumber_input' => 'real_time',
        'status' => 'tercatat',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    SaldoProduk::create(['nasabah_id' => $nasabah->id, 'produk_id' => $kepesertaan->produk_id, 'saldo' => 150000]);
    $kepesertaan->update(['total_aktual_terkumpul' => 0]);

    $component = Livewire::actingAs($admin)
        ->test(SerahTerimaPaket::class)
        ->call('bukaKonfirmasi', $kepesertaan->id)
        ->assertViewHas('konfirmasiTerkumpul', fn ($v): bool => (float) $v === 150000.0);

    $component
        ->set('opsiPenyelesaian', 'cair_uang')
        ->set('diterimaOleh', 'Nasabah')
        ->set('tanggalSerahTerima', now()->toDateString())
        ->set('buktiFoto', UploadedFile::fake()->image('bukti.jpg'))
        ->call('konfirmasi', $kepesertaan->id)
        ->assertHasNoErrors();

    $penarikan = TransaksiPenarikan::where('nasabah_id', $nasabah->id)->where('produk_id', $kepesertaan->produk_id)->first();
    expect($penarikan)->not->toBeNull()
        ->and((float) $penarikan->nominal_diminta)->toBe(150000.0)
        ->and((float) $penarikan->nominal_komisi)->toBe(15000.0);
});
