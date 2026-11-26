<?php

use App\Livewire\Admin\VerifikasiNasabah;
use App\Livewire\Kolektor\DaftarNasabah;
use App\Models\NasabahProfil;
use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;

it('stores only the required profile fields when kolektor registers a nasabah', function () {
    $kolektor = User::factory()->kolektor()->create();

    $this->actingAs($kolektor);

    Livewire::test(DaftarNasabah::class)
        ->call('toggleForm')
        ->set('nama', 'Budi Santoso')
        ->set('noHp', '081234567890')
        ->set('alamat', 'Jl. Merdeka No. 1')
        ->call('submit')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('nasabah_profil', [
        'nama' => 'Budi Santoso',
        'alamat' => 'Jl. Merdeka No. 1',
    ]);

    expect(Schema::hasColumn('nasabah_profil', 'tanggal_lahir'))->toBeFalse()
        ->and(Schema::hasColumn('nasabah_profil', 'jenis_kelamin'))->toBeFalse()
        ->and(Schema::hasColumn('nasabah_profil', 'pekerjaan'))->toBeFalse();
});

it('does not show personal biodata on admin verification page', function () {
    $kolektor = User::factory()->kolektor()->create();
    $nasabah = User::factory()->nasabah()->create();

    NasabahProfil::create([
        'user_id' => $nasabah->id,
        'nama' => 'Budi Santoso',
        'alamat' => 'Jl. Merdeka No. 1',
        'didaftarkan_oleh' => $kolektor->id,
        'status_pendaftaran' => 'pending_verifikasi',
    ]);

    $admin = User::factory()->admin()->create();

    $this->actingAs($admin);

    Livewire::test(VerifikasiNasabah::class)
        ->assertSee('Budi Santoso')
        ->assertDontSee('15/05/1990')
        ->assertDontSee('Pedagang');
});
