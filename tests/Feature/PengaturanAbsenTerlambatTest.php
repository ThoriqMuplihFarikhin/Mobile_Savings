<?php

use App\Livewire\Admin\Pengaturan;
use App\Models\AdminSetting;
use App\Models\User;
use Livewire\Livewire;

it('saves configured absen late threshold', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin);

    Livewire::test(Pengaturan::class)
        ->set('batasJamTerlambatAbsen', '09:15')
        ->call('simpanKonfigurasi')
        ->assertHasNoErrors('batasJamTerlambatAbsen');

    expect(AdminSetting::get('absen_batas_jam_terlambat'))->toBe('09:15');
});

it('rejects invalid absen late threshold format', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin);

    Livewire::test(Pengaturan::class)
        ->set('batasJamTerlambatAbsen', '9 pagi')
        ->call('simpanKonfigurasi')
        ->assertHasErrors(['batasJamTerlambatAbsen' => 'date_format']);
});

it('saves configured auto checkout time', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin);

    Livewire::test(Pengaturan::class)
        ->set('absenJamCheckoutOtomatis', '20:00')
        ->call('simpanKonfigurasi')
        ->assertHasNoErrors('absenJamCheckoutOtomatis');

    expect(AdminSetting::get('absen_jam_checkout_otomatis'))->toBe('20:00');
});

it('rejects invalid auto checkout time format', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin);

    Livewire::test(Pengaturan::class)
        ->set('absenJamCheckoutOtomatis', '7 malam')
        ->call('simpanKonfigurasi')
        ->assertHasErrors(['absenJamCheckoutOtomatis' => 'date_format']);
});
