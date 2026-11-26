<?php

use App\Livewire\Admin\KelolaKolektor;
use App\Models\KolektorNasabah;
use App\Models\LogAktivitas;
use App\Models\NasabahProfil;
use App\Models\ProdukTabungan;
use App\Models\TransaksiSetoran;
use App\Models\User;
use Livewire\Livewire;

it('allows admin to assign nasabah to kolektor', function () {
    $admin = User::factory()->admin()->create();
    $kolektor = User::factory()->kolektor()->create();
    $nasabah = User::factory()->nasabah()->create();

    NasabahProfil::create([
        'user_id' => $nasabah->id,
        'nama' => 'Nasabah Test',
        'alamat' => 'Jl. Test No. 1',
        'didaftarkan_oleh' => $admin->id,
        'status_pendaftaran' => 'aktif',
    ]);

    $this->actingAs($admin);

    Livewire::test(KelolaKolektor::class)
        ->call('toggleAssign', $kolektor->id)
        ->set('assignNasabahId', $nasabah->id)
        ->call('assignNasabah')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('kolektor_nasabah', [
        'kolektor_id' => $kolektor->id,
        'nasabah_id' => $nasabah->id,
        'status' => 'aktif',
    ]);
});

it('allows admin to remove nasabah assignment', function () {
    $admin = User::factory()->admin()->create();
    $kolektor = User::factory()->kolektor()->create();
    $nasabah = User::factory()->nasabah()->create();

    NasabahProfil::create([
        'user_id' => $nasabah->id,
        'nama' => 'Nasabah Test',
        'alamat' => 'Jl. Test No. 1',
        'didaftarkan_oleh' => $admin->id,
        'status_pendaftaran' => 'aktif',
    ]);

    $assignment = KolektorNasabah::create([
        'kolektor_id' => $kolektor->id,
        'nasabah_id' => $nasabah->id,
        'tanggal_mulai_ditangani' => now()->toDateString(),
        'status' => 'aktif',
        'aktif_unik' => 1,
    ]);

    $this->actingAs($admin);

    Livewire::test(KelolaKolektor::class)
        ->call('toggleAssign', $kolektor->id)
        ->call('removeAssign', $assignment->id)
        ->assertHasNoErrors();

    $this->assertDatabaseHas('kolektor_nasabah', [
        'id' => $assignment->id,
        'status' => 'nonaktif',
    ]);
});

it('allows kolektor deactivation with unsettled cash and logs it (D12)', function () {
    $admin = User::factory()->admin()->create();
    $kolektor = User::factory()->kolektor()->create();
    $nasabah = User::factory()->nasabah()->create();

    NasabahProfil::create([
        'user_id' => $nasabah->id,
        'nama' => 'Nasabah Test',
        'alamat' => 'Jl. Test No. 1',
        'didaftarkan_oleh' => $admin->id,
        'status_pendaftaran' => 'aktif',
    ]);

    $produk = ProdukTabungan::create([
        'nama' => 'Tabungan Bebas',
        'tipe' => 'bebas',
        'persen_komisi' => 5.00,
        'minimal_setor' => 10000,
        'status' => 'aktif',
    ]);

    TransaksiSetoran::create([
        'nasabah_id' => $nasabah->id,
        'produk_id' => $produk->id,
        'nominal' => 50000,
        'tanggal_transaksi' => now()->toDateString(),
        'tanggal_input_sistem' => now(),
        'input_by' => $kolektor->id,
        'sumber_input' => 'real_time',
        'status' => 'tercatat',
        'sudah_disetor_ke_kantor' => false,
    ]);

    $this->actingAs($admin);

    Livewire::test(KelolaKolektor::class)
        ->call('toggleStatus', $kolektor->id)
        ->assertSee('Kas yang belum disetor tetap dipantau');

    $this->assertDatabaseHas('users', [
        'id' => $kolektor->id,
        'status_akun' => 'terkunci',
    ]);

    $log = LogAktivitas::where('aksi', 'kunci_kolektor_dengan_kas')
        ->where('entitas_id', $kolektor->id)
        ->latest('id')
        ->first();

    expect($log)->not->toBeNull()
        ->and((int) $log->user_id)->toBe((int) $admin->id);
});

it('allows kolektor deactivation when no unsettled cash', function () {
    $admin = User::factory()->admin()->create();
    $kolektor = User::factory()->kolektor()->create(['status_akun' => 'aktif']);

    $this->actingAs($admin);

    Livewire::test(KelolaKolektor::class)
        ->call('toggleStatus', $kolektor->id)
        ->assertHasNoErrors();

    $this->assertDatabaseHas('users', [
        'id' => $kolektor->id,
        'status_akun' => 'terkunci',
    ]);
});

it('filters available nasabah by name or phone in assign modal', function () {
    $admin = User::factory()->admin()->create();
    $kolektor = User::factory()->kolektor()->create();
    $budi = User::factory()->nasabah()->create(['name' => 'Budi Santoso', 'no_hp' => '08111111111']);
    $siti = User::factory()->nasabah()->create(['name' => 'Siti Aminah', 'no_hp' => '08222222222']);

    NasabahProfil::create([
        'user_id' => $budi->id,
        'nama' => 'Budi Santoso',
        'alamat' => 'Jl. Melati No. 1',
        'didaftarkan_oleh' => $admin->id,
        'status_pendaftaran' => 'aktif',
    ]);
    NasabahProfil::create([
        'user_id' => $siti->id,
        'nama' => 'Siti Aminah',
        'alamat' => 'Jl. Mawar No. 2',
        'didaftarkan_oleh' => $admin->id,
        'status_pendaftaran' => 'aktif',
    ]);

    $this->actingAs($admin);

    Livewire::test(KelolaKolektor::class)
        ->call('toggleAssign', $kolektor->id)
        ->set('assignSearch', 'Budi')
        ->assertViewHas('availableNasabah', fn (array $items) => count($items) === 1 && $items[0]->user_id === $budi->id)
        ->set('assignSearch', '08222222222')
        ->assertViewHas('availableNasabah', fn (array $items) => count($items) === 1 && $items[0]->user_id === $siti->id);
});
