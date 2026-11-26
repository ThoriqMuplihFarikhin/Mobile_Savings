<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('transaksi_penarikan', function (Blueprint $table) {
            $table->enum('lokasi_pengambilan', ['rumah_kolektor', 'kantor', 'diantar_kolektor', 'ambil_sendiri'])
                ->change();
            $table->enum('jalur_pengajuan', ['online', 'offline', 'offline_kolektor', 'admin_kantor', 'serah_terima_paket'])
                ->change();
            $table->enum('metode_verifikasi', ['pin_nasabah', 'manual_admin', 'serah_terima_paket', 'tanpa_verifikasi_offline'])
                ->nullable()
                ->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transaksi_penarikan', function (Blueprint $table) {
            $table->enum('lokasi_pengambilan', ['rumah_kolektor', 'kantor'])
                ->change();
            $table->enum('jalur_pengajuan', ['online', 'offline'])
                ->change();
            $table->enum('metode_verifikasi', ['pin_nasabah', 'manual_admin'])
                ->nullable()
                ->change();
        });
    }
};
