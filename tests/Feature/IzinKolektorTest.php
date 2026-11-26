<?php

use App\Livewire\Admin\MonitoringAbsensi;
use App\Livewire\Kolektor\AjukanIzin;
use App\Livewire\Kolektor\Pengaturan;
use App\Models\AbsensiKolektor;
use App\Models\IzinKolektor;
use App\Models\KolektorNasabah;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

it('kolektor dapat mengajukan izin dengan tanggal dan alasan', function () {
    $kolektor = User::factory()->kolektor()->create();

    $this->actingAs($kolektor);

    Livewire::test(AjukanIzin::class)
        ->set('tanggalMulai', now()->toDateString())
        ->set('tanggalSelesai', now()->addDays(2)->toDateString())
        ->set('alasan', 'Acara keluarga di luar kota')
        ->call('ajukan')
        ->assertSee('Pengajuan izin terkirim')
        ->assertSet('alasan', '');

    $this->assertDatabaseHas('izin_kolektor', [
        'kolektor_id' => $kolektor->id,
        'tanggal_mulai' => now()->toDateString(),
        'tanggal_selesai' => now()->addDays(2)->toDateString(),
        'alasan' => 'Acara keluarga di luar kota',
        'status' => 'pending',
    ]);
});

it('penanggalan izin tervalidasi: selesai tidak boleh sebelum mulai', function () {
    $kolektor = User::factory()->kolektor()->create();

    $this->actingAs($kolektor);

    Livewire::test(AjukanIzin::class)
        ->set('tanggalMulai', now()->toDateString())
        ->set('tanggalSelesai', now()->subDay()->toDateString())
        ->set('alasan', 'Salah input tanggal')
        ->call('ajukan')
        ->assertHasErrors(['tanggalSelesai']);

    $this->assertDatabaseCount('izin_kolektor', 0);
});

it('daftar izin hanya menampilkan pengajuan milik sendiri', function () {
    $kolektor = User::factory()->kolektor()->create();
    $kolektorLain = User::factory()->kolektor()->create();

    IzinKolektor::create([
        'kolektor_id' => $kolektor->id,
        'tanggal_mulai' => now()->toDateString(),
        'tanggal_selesai' => now()->addDay()->toDateString(),
        'alasan' => 'Cuti milik sendiri',
        'status' => 'pending',
    ]);
    IzinKolektor::create([
        'kolektor_id' => $kolektorLain->id,
        'tanggal_mulai' => now()->toDateString(),
        'tanggal_selesai' => now()->addDay()->toDateString(),
        'alasan' => 'Cuti milik kolektor lain',
        'status' => 'pending',
    ]);

    $this->actingAs($kolektor);

    Livewire::test(AjukanIzin::class)
        ->assertSee('Cuti milik sendiri')
        ->assertDontSee('Cuti milik kolektor lain');
});

it('admin dapat menyetujui dan menolak pengajuan izin beserta catatan', function () {
    $kolektor = User::factory()->kolektor()->create();
    $kolektor2 = User::factory()->kolektor()->create();
    $admin = User::factory()->admin()->create();

    $izin1 = IzinKolektor::create([
        'kolektor_id' => $kolektor->id,
        'tanggal_mulai' => now()->toDateString(),
        'tanggal_selesai' => now()->addDay()->toDateString(),
        'alasan' => 'Keperluan mendesak',
        'status' => 'pending',
    ]);
    $izin2 = IzinKolektor::create([
        'kolektor_id' => $kolektor2->id,
        'tanggal_mulai' => now()->addDays(3)->toDateString(),
        'tanggal_selesai' => now()->addDays(4)->toDateString(),
        'alasan' => 'Acara keluarga',
        'status' => 'pending',
    ]);

    $this->actingAs($admin);

    Livewire::test(MonitoringAbsensi::class)
        ->call('prosesIzin', $izin1->id, 'disetujui')
        ->assertSee('berhasil disetujui');

    $izin1->refresh();
    expect($izin1->status)->toBe('disetujui')
        ->and((int) $izin1->diproses_oleh)->toBe((int) $admin->id);

    Livewire::test(MonitoringAbsensi::class)
        ->set('catatanIzin', [$izin2->id => 'Periode berbenturan dengan jadwal kunjungan'])
        ->call('prosesIzin', $izin2->id, 'ditolak')
        ->assertSee('berhasil ditolak');

    $izin2->refresh();
    expect($izin2->status)->toBe('ditolak')
        ->and((int) $izin2->diproses_oleh)->toBe((int) $admin->id)
        ->and($izin2->catatan_admin)->toBe('Periode berbenturan dengan jadwal kunjungan');
});

it('pengajuan yang sudah diproses tidak bisa diproses ulang', function () {
    $kolektor = User::factory()->kolektor()->create();
    $admin = User::factory()->admin()->create();
    $adminLain = User::factory()->admin()->create();

    $izin = IzinKolektor::create([
        'kolektor_id' => $kolektor->id,
        'tanggal_mulai' => now()->toDateString(),
        'tanggal_selesai' => now()->addDay()->toDateString(),
        'alasan' => 'Keperluan mendesak',
        'status' => 'disetujui',
        'diproses_oleh' => $admin->id,
    ]);

    $this->actingAs($adminLain);

    Livewire::test(MonitoringAbsensi::class)
        ->call('prosesIzin', $izin->id, 'ditolak')
        ->assertSee('tidak dapat diproses');

    $izin->refresh();
    expect($izin->status)->toBe('disetujui')
        ->and((int) $izin->diproses_oleh)->toBe((int) $admin->id);
});

it('izin disetujui dihitung sebagai izin bukan belum absen di monitoring', function () {
    $kolektorIzin = User::factory()->kolektor()->create();
    $kolektorKosong = User::factory()->kolektor()->create();
    $admin = User::factory()->admin()->create();

    IzinKolektor::create([
        'kolektor_id' => $kolektorIzin->id,
        'tanggal_mulai' => now()->toDateString(),
        'tanggal_selesai' => now()->toDateString(),
        'alasan' => 'Sakit',
        'status' => 'disetujui',
        'diproses_oleh' => $admin->id,
    ]);

    $this->actingAs($admin);

    Livewire::test(MonitoringAbsensi::class)
        ->assertSet('jumlahIzin', 1)
        ->assertSet('jumlahBelumAbsen', 1)
        ->assertSee('Sedang Izin')
        ->assertSee('Belum absen');
});

it('pengajuan izin menunggu tampil di monitoring untuk diproses admin', function () {
    $kolektor = User::factory()->kolektor()->create();
    $admin = User::factory()->admin()->create();

    IzinKolektor::create([
        'kolektor_id' => $kolektor->id,
        'tanggal_mulai' => now()->addDay()->toDateString(),
        'tanggal_selesai' => now()->addDays(2)->toDateString(),
        'alasan' => 'Perjalanan dinas keluarga',
        'status' => 'pending',
    ]);

    $this->actingAs($admin);

    Livewire::test(MonitoringAbsensi::class)
        ->assertSee('Perjalanan dinas keluarga')
        ->assertSee('Setujui')
        ->assertSee('Tolak');
});

it('tautan ajukan izin kembali tampil di pengaturan kolektor', function () {
    $kolektor = User::factory()->kolektor()->create();

    $this->actingAs($kolektor);

    Livewire::test(Pengaturan::class)
        ->assertSee('Ajukan izin / cuti');
});

it('halaman ajukan izin dapat diakses kolektor', function () {
    $kolektor = User::factory()->kolektor()->create();

    $this->actingAs($kolektor)
        ->get(route('kolektor.izin.index'))
        ->assertOk()
        ->assertSee('Ajukan Izin');
});

it('monitoring absensi menyediakan data tanda kalender untuk tanggal absen dan izin', function () {
    $admin = User::factory()->admin()->create();
    $kolektor = User::factory()->kolektor()->create();

    $tglAbsen = now()->subDays(2)->toDateString();
    $tglIzinMulai = now()->subDays(1)->toDateString();
    $tglIzinSelesai = now()->toDateString();

    AbsensiKolektor::create([
        'kolektor_id' => $kolektor->id,
        'tanggal' => $tglAbsen,
        'waktu_masuk' => now()->setTime(8, 0),
        'latitude' => -6.2,
        'longitude' => 106.8,
    ]);

    IzinKolektor::create([
        'kolektor_id' => $kolektor->id,
        'tanggal_mulai' => $tglIzinMulai,
        'tanggal_selesai' => $tglIzinSelesai,
        'alasan' => 'Izin keperluan keluarga',
        'status' => 'disetujui',
        'diproses_oleh' => $admin->id,
    ]);

    $this->actingAs($admin);

    $test = Livewire::test(MonitoringAbsensi::class);
    $viewData = $test->viewData('tandaKalender');

    expect($viewData)->toBeArray()
        ->and($viewData[$tglAbsen]['absen'])->toBe(1)
        ->and($viewData[$tglIzinMulai]['izin'])->toBe(1)
        ->and($viewData[$tglIzinSelesai]['izin'])->toBe(1);
});

it('monitoring absensi dapat memfilter kolektor berdasarkan status pencarian dan kembali ke hari ini', function () {
    $admin = User::factory()->admin()->create();
    $kolektorHadir = User::factory()->kolektor()->create(['name' => 'Budi Hadir']);
    $kolektorIzin = User::factory()->kolektor()->create(['name' => 'Siti Izin']);
    $kolektorBelum = User::factory()->kolektor()->create(['name' => 'Andi Belum']);

    AbsensiKolektor::create([
        'kolektor_id' => $kolektorHadir->id,
        'tanggal' => now()->toDateString(),
        'waktu_masuk' => '08:00:00',
        'latitude' => -6.2,
        'longitude' => 106.8,
    ]);

    IzinKolektor::create([
        'kolektor_id' => $kolektorIzin->id,
        'tanggal_mulai' => now()->toDateString(),
        'tanggal_selesai' => now()->toDateString(),
        'alasan' => 'Izin keluarga',
        'status' => 'disetujui',
        'diproses_oleh' => $admin->id,
    ]);

    $this->actingAs($admin);

    Livewire::test(MonitoringAbsensi::class)
        ->set('statusFilter', 'hadir')
        ->assertSee('Budi Hadir')
        ->assertDontSee('Siti Izin')
        ->assertDontSee('Andi Belum')
        ->set('statusFilter', 'izin')
        ->assertSee('Siti Izin')
        ->assertDontSee('Budi Hadir')
        ->set('statusFilter', '')
        ->set('search', 'Andi')
        ->assertSee('Andi Belum')
        ->assertDontSee('Budi Hadir')
        ->call('resetFilter')
        ->assertSet('search', '')
        ->assertSet('statusFilter', '')
        ->set('tanggal', now()->subDay()->toDateString())
        ->call('keHariIni')
        ->assertSet('tanggal', now()->toDateString());
});

it('kolektor dapat mengajukan izin dengan bukti gambar opsional', function () {
    Storage::fake('local');
    $kolektor = User::factory()->kolektor()->create();

    $this->actingAs($kolektor);

    Livewire::test(AjukanIzin::class)
        ->set('tanggalMulai', now()->toDateString())
        ->set('tanggalSelesai', now()->addDay()->toDateString())
        ->set('alasan', 'Sakit dengan surat dokter')
        ->set('buktiFoto', UploadedFile::fake()->image('surat-dokter.jpg'))
        ->call('ajukan')
        ->assertHasNoErrors()
        ->assertSee('Pengajuan izin terkirim');

    $izin = IzinKolektor::first();
    expect($izin)->not->toBeNull()
        ->and($izin->bukti_path)->not->toBeNull();

    Storage::disk('local')->assertExists($izin->bukti_path);
});

it('menolak bukti izin yang bukan gambar valid', function () {
    Storage::fake('local');
    $kolektor = User::factory()->kolektor()->create();

    $this->actingAs($kolektor);

    Livewire::test(AjukanIzin::class)
        ->set('tanggalMulai', now()->toDateString())
        ->set('tanggalSelesai', now()->toDateString())
        ->set('alasan', 'Izin dengan lampiran salah')
        ->set('buktiFoto', UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'))
        ->call('ajukan')
        ->assertHasErrors(['buktiFoto']);

    $this->assertDatabaseCount('izin_kolektor', 0);
});

it('admin dan kolektor pemilik dapat melihat bukti izin, pihak lain ditolak', function () {
    Storage::fake('local');
    $admin = User::factory()->admin()->create();
    $kolektor = User::factory()->kolektor()->create();
    $kolektorLain = User::factory()->kolektor()->create();
    $nasabah = User::factory()->nasabah()->create();

    $path = 'izin/bukti-test.jpg';
    Storage::disk('local')->put($path, 'isi-gambar');

    $izin = IzinKolektor::create([
        'kolektor_id' => $kolektor->id,
        'tanggal_mulai' => now()->toDateString(),
        'tanggal_selesai' => now()->toDateString(),
        'alasan' => 'Izin sakit',
        'bukti_path' => $path,
        'status' => 'pending',
    ]);

    $this->actingAs($admin)->get(route('izin.bukti', $izin))->assertOk();
    $this->actingAs($kolektor)->get(route('izin.bukti', $izin))->assertOk();
    $this->actingAs($kolektorLain)->get(route('izin.bukti', $izin))->assertForbidden();
    $this->actingAs($nasabah)->get(route('izin.bukti', $izin))->assertForbidden();
});

it('monitoring menampilkan tautan bukti atau tanpa bukti pada izin pending', function () {
    $admin = User::factory()->admin()->create();
    $kolektor = User::factory()->kolektor()->create();
    $kolektor2 = User::factory()->kolektor()->create();

    IzinKolektor::create([
        'kolektor_id' => $kolektor->id,
        'tanggal_mulai' => now()->toDateString(),
        'tanggal_selesai' => now()->toDateString(),
        'alasan' => 'Izin dengan bukti',
        'bukti_path' => 'izin/bukti-ada.jpg',
        'status' => 'pending',
    ]);
    IzinKolektor::create([
        'kolektor_id' => $kolektor2->id,
        'tanggal_mulai' => now()->toDateString(),
        'tanggal_selesai' => now()->toDateString(),
        'alasan' => 'Izin tanpa bukti',
        'status' => 'pending',
    ]);

    $this->actingAs($admin);

    Livewire::test(MonitoringAbsensi::class)
        ->assertSee('Lihat bukti')
        ->assertSee('Tanpa bukti');
});

it('nasabah melihat pemberitahuan saat kolektor aktifnya sedang izin disetujui', function () {
    $admin = User::factory()->admin()->create();
    $kolektor = User::factory()->kolektor()->create(['name' => 'Kolektor Izin']);
    $nasabah = User::factory()->nasabah()->create();

    KolektorNasabah::create([
        'kolektor_id' => $kolektor->id,
        'nasabah_id' => $nasabah->id,
        'tanggal_mulai_ditangani' => now()->toDateString(),
        'status' => 'aktif',
    ]);

    IzinKolektor::create([
        'kolektor_id' => $kolektor->id,
        'tanggal_mulai' => now()->subDay()->toDateString(),
        'tanggal_selesai' => now()->addDay()->toDateString(),
        'alasan' => 'Sakit',
        'status' => 'disetujui',
        'diproses_oleh' => $admin->id,
    ]);

    $this->actingAs($nasabah)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Kolektor Anda sedang izin')
        ->assertSee('Kolektor Izin')
        ->assertDontSee('Lihat bukti');
});
