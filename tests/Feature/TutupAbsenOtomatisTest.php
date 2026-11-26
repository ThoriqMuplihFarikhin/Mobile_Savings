<?php

use App\Models\AbsensiKolektor;
use App\Models\AdminSetting;
use App\Models\User;
use Illuminate\Support\Carbon;

it('closes open attendance after configured auto checkout time', function () {
    Carbon::setTestNow(Carbon::parse('2026-11-26 19:05:00', 'Asia/Jakarta'));
    AdminSetting::set('absen_jam_checkout_otomatis', '19:00');

    $kolektor = User::factory()->kolektor()->create();

    $absen = AbsensiKolektor::create([
        'kolektor_id' => $kolektor->id,
        'tanggal' => '2026-11-26',
        'waktu_masuk' => '08:00:00',
        'latitude' => -6.2,
        'longitude' => 106.8,
    ]);

    $this->artisan('absensi:tutup-otomatis')->assertExitCode(0);

    $absen->refresh();
    expect($absen->waktu_keluar)->toBe('19:00:00');

    Carbon::setTestNow();
});

it('does not close attendance before configured auto checkout time', function () {
    Carbon::setTestNow(Carbon::parse('2026-11-26 18:55:00', 'Asia/Jakarta'));
    AdminSetting::set('absen_jam_checkout_otomatis', '19:00');

    $kolektor = User::factory()->kolektor()->create();

    $absen = AbsensiKolektor::create([
        'kolektor_id' => $kolektor->id,
        'tanggal' => '2026-11-26',
        'waktu_masuk' => '08:00:00',
        'latitude' => -6.2,
        'longitude' => 106.8,
    ]);

    $this->artisan('absensi:tutup-otomatis')->assertExitCode(0);

    $absen->refresh();
    expect($absen->waktu_keluar)->toBeNull();

    Carbon::setTestNow();
});

it('does not overwrite manual checkout', function () {
    Carbon::setTestNow(Carbon::parse('2026-11-26 19:30:00', 'Asia/Jakarta'));
    AdminSetting::set('absen_jam_checkout_otomatis', '19:00');

    $kolektor = User::factory()->kolektor()->create();

    $absen = AbsensiKolektor::create([
        'kolektor_id' => $kolektor->id,
        'tanggal' => '2026-11-26',
        'waktu_masuk' => '08:00:00',
        'waktu_keluar' => '17:45:00',
        'latitude' => -6.2,
        'longitude' => 106.8,
    ]);

    $this->artisan('absensi:tutup-otomatis')->assertExitCode(0);

    $absen->refresh();
    expect($absen->waktu_keluar)->toBe('17:45:00');

    Carbon::setTestNow();
});

it('is idempotent and ignores other dates', function () {
    Carbon::setTestNow(Carbon::parse('2026-11-26 20:00:00', 'Asia/Jakarta'));
    AdminSetting::set('absen_jam_checkout_otomatis', '19:00');

    $kolektor = User::factory()->kolektor()->create();

    $hariIni = AbsensiKolektor::create([
        'kolektor_id' => $kolektor->id,
        'tanggal' => '2026-11-26',
        'waktu_masuk' => '08:00:00',
        'latitude' => -6.2,
        'longitude' => 106.8,
    ]);

    $kemarin = AbsensiKolektor::create([
        'kolektor_id' => $kolektor->id,
        'tanggal' => '2026-11-25',
        'waktu_masuk' => '08:00:00',
        'latitude' => -6.2,
        'longitude' => 106.8,
    ]);

    $this->artisan('absensi:tutup-otomatis')->assertExitCode(0);
    $this->artisan('absensi:tutup-otomatis')->assertExitCode(0);

    $hariIni->refresh();
    $kemarin->refresh();
    expect($hariIni->waktu_keluar)->toBe('19:00:00')
        ->and($kemarin->waktu_keluar)->toBeNull();

    Carbon::setTestNow();
});
