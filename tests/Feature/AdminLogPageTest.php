<?php

use App\Helpers\ActivityLogger;
use App\Livewire\Admin\LogAktivitas;
use App\Models\User;
use Livewire\Livewire;

it('allows admin to access log aktivitas page', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get('/admin/log')
        ->assertOk()
        ->assertSee('Log Aktivitas');
});

it('prevents non-admin from accessing log aktivitas page', function () {
    $nasabah = User::factory()->nasabah()->create();

    $this->actingAs($nasabah)
        ->get('/admin/log')
        ->assertForbidden();
});

it('menampilkan log aktivitas dengan tabel desktop dan kartu mobile', function () {
    $admin = User::factory()->admin()->create();
    $nasabah = User::factory()->nasabah()->create(['name' => 'Siti Aminah']);

    $this->actingAs($admin);

    ActivityLogger::log('setor', 'transaksi_setoran', 1, [
        'nasabah_nama' => 'Siti Aminah',
        'nominal' => 20000,
    ], $admin->id);

    ActivityLogger::log('verifikasi_nasabah', 'nasabah_profil', 2, [
        'nama' => 'Lilis Suryani',
    ], $admin->id);

    $component = Livewire::test(LogAktivitas::class);

    $component->assertSee('Siti Aminah')
        ->assertSee('Setor')
        ->assertSee('Verifikasi')
        ->assertSee('hidden md:table', false)
        ->assertSee('data-test="kartu-tabel"', false);

    // Filter aksi
    $component->set('aksiFilter', 'setor')
        ->assertSee('Siti Aminah')
        ->assertDontSee('Lilis Suryani');

    // Reset filter and search
    $component->set('aksiFilter', '')
        ->set('search', 'Lilis')
        ->assertSee('Lilis Suryani')
        ->assertDontSee('Siti Aminah');
});

it('dapat memfilter berdasarkan tanggal membuka drawer detail dan mereset filter log', function () {
    $admin = User::factory()->admin()->create();
    $this->actingAs($admin);

    $logHariIni = App\Models\LogAktivitas::create([
        'user_id' => $admin->id,
        'aksi' => 'rekon',
        'entitas_terkait' => 'setoran_kolektor_kantor',
        'entitas_id' => 99,
        'detail' => ['kolektor_nama' => 'Kolektor Hari Ini', 'diterima' => 150000],
        'ip_address' => '127.0.0.1',
        'timestamp' => now(),
    ]);

    App\Models\LogAktivitas::create([
        'user_id' => $admin->id,
        'aksi' => 'setor',
        'entitas_terkait' => 'transaksi_setoran',
        'entitas_id' => 100,
        'detail' => ['nasabah_nama' => 'Nasabah Kemarin', 'nominal' => 25000],
        'ip_address' => '127.0.0.1',
        'timestamp' => now()->subDay(),
    ]);

    Livewire::test(LogAktivitas::class)
        ->set('tanggalFilter', now()->toDateString())
        ->assertSee('Kolektor Hari Ini')
        ->assertDontSee('Nasabah Kemarin')
        ->call('showDetail', $logHariIni->id)
        ->assertSee('Detail Log Aktivitas')
        ->assertSee('setoran_kolektor_kantor #99')
        ->call('tutupDetail')
        ->assertDontSee('Metadata Kejadian')
        ->call('resetFilter')
        ->assertSet('tanggalFilter', '')
        ->assertSee('Kolektor Hari Ini')
        ->assertSee('Nasabah Kemarin');
});
