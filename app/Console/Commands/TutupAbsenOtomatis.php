<?php

namespace App\Console\Commands;

use App\Models\AbsensiKolektor;
use App\Models\AdminSetting;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class TutupAbsenOtomatis extends Command
{
    protected $signature = 'absensi:tutup-otomatis';

    protected $description = 'Menutup absen kolektor yang lupa checkout pada batas jam maksimal yang dikonfigurasi';

    public function handle(): int
    {
        $jamCheckout = (string) AdminSetting::get('absen_jam_checkout_otomatis', '19:00');

        if (! preg_match('/^\d{2}:\d{2}$/', $jamCheckout)) {
            $this->warn("Format jam checkout otomatis tidak valid: {$jamCheckout}.");

            return self::FAILURE;
        }

        $now = now();
        $batas = Carbon::today($now->getTimezone())->setTimeFromTimeString($jamCheckout.':00');

        if ($now->lt($batas)) {
            $this->info('Belum melewati batas jam checkout otomatis.');

            return self::SUCCESS;
        }

        $tanggal = $now->toDateString();
        $waktuKeluar = $jamCheckout.':00';

        $jumlah = AbsensiKolektor::query()
            ->whereDate('tanggal', $tanggal)
            ->whereNotNull('waktu_masuk')
            ->whereNull('waktu_keluar')
            ->update(['waktu_keluar' => $waktuKeluar]);

        $this->info("Absen otomatis ditutup: {$jumlah} record.");

        return self::SUCCESS;
    }
}
