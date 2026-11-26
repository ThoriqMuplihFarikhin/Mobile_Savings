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
        Schema::table('kepesertaan_paket', function (Blueprint $table) {
            $table->enum('keputusan_akhir', ['lanjut', 'gagal_dikembalikan', 'gagal_dialihkan', 'selesai_diserahkan'])
                ->nullable()
                ->change();
            $table->string('opsi_penyelesaian_serah_terima', 30)->nullable()->after('bukti_foto_url');
            $table->json('barang_diserahkan')->nullable()->after('opsi_penyelesaian_serah_terima');
            $table->decimal('nominal_terkumpul_saat_serah', 15, 2)->nullable()->after('barang_diserahkan');
            $table->decimal('nominal_selisih_bayar', 15, 2)->default(0)->after('nominal_terkumpul_saat_serah');
            $table->decimal('nominal_komisi_serah_terima', 15, 2)->default(0)->after('nominal_selisih_bayar');
            $table->foreignId('transaksi_penarikan_serah_id')
                ->nullable()
                ->after('nominal_komisi_serah_terima')
                ->constrained('transaksi_penarikan')
                ->nullOnDelete();
            $table->text('catatan_pilihan_nasabah')->nullable()->after('transaksi_penarikan_serah_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kepesertaan_paket', function (Blueprint $table) {
            $table->dropConstrainedForeignId('transaksi_penarikan_serah_id');
            $table->dropColumn([
                'opsi_penyelesaian_serah_terima',
                'barang_diserahkan',
                'nominal_terkumpul_saat_serah',
                'nominal_selisih_bayar',
                'nominal_komisi_serah_terima',
                'catatan_pilihan_nasabah',
            ]);
            $table->enum('keputusan_akhir', ['lanjut', 'gagal_dikembalikan', 'gagal_dialihkan'])
                ->nullable()
                ->change();
        });
    }
};
