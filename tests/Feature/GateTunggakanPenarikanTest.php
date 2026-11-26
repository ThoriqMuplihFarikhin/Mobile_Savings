<?php

use App\Actions\Penarikan\AjukanPenarikanAction;
use App\Models\KepesertaanPaket;
use App\Models\ProdukTabungan;
use App\Models\SaldoProduk;
use App\Models\TransaksiPenarikan;
use App\Models\User;

it('menolak penarikan produk paket dengan pesan serah terima', function () {
    $nasabah = User::factory()->nasabah()->create();
    $produk = ProdukTabungan::create([
        'nama' => 'Paket Lebaran',
        'tipe' => 'paket',
        'persen_komisi' => 0,
        'harga_per_hari' => 5000,
        'tanggal_boleh_cair' => now()->subDays(5)->toDateString(),
        'status' => 'aktif',
    ]);

    SaldoProduk::create([
        'nasabah_id' => $nasabah->id,
        'produk_id' => $produk->id,
        'saldo' => 100000,
    ]);

    KepesertaanPaket::create([
        'nasabah_id' => $nasabah->id,
        'produk_id' => $produk->id,
        'tanggal_mulai_ikut' => now()->subDays(30)->toDateString(),
        'total_seharusnya_terkumpul' => 150000,
        'total_aktual_terkumpul' => 100000,
        'tunggakan' => 10,
        'status_alert' => 'peringatan',
        'komitmen_disetujui_pada' => now(),
        'komitmen_via' => 'migrasi',
    ]);

    $action = new AjukanPenarikanAction;

    expect(fn () => $action->execute($nasabah, $produk, 50000, 'online'))
        ->toThrow(Exception::class, 'Penarikan tidak tersedia untuk produk paket. Pengambilan paket dilakukan melalui serah terima paket.');
});

it('menolak penarikan produk paket meski lunas dan keputusan_akhir ada', function () {
    $nasabah = User::factory()->nasabah()->create();
    $produk = ProdukTabungan::create([
        'nama' => 'Paket Lebaran',
        'tipe' => 'paket',
        'persen_komisi' => 0,
        'harga_per_hari' => 5000,
        'tanggal_boleh_cair' => now()->subDays(5)->toDateString(),
        'status' => 'aktif',
    ]);

    SaldoProduk::create([
        'nasabah_id' => $nasabah->id,
        'produk_id' => $produk->id,
        'saldo' => 100000,
    ]);

    KepesertaanPaket::create([
        'nasabah_id' => $nasabah->id,
        'produk_id' => $produk->id,
        'tanggal_mulai_ikut' => now()->subDays(30)->toDateString(),
        'total_seharusnya_terkumpul' => 150000,
        'total_aktual_terkumpul' => 150000,
        'tunggakan' => 0,
        'status_alert' => 'normal',
        'keputusan_akhir' => 'lanjut',
    ]);

    $action = new AjukanPenarikanAction;

    expect(fn () => $action->execute($nasabah, $produk, 50000, 'online'))
        ->toThrow(Exception::class, 'Penarikan tidak tersedia untuk produk paket. Pengambilan paket dilakukan melalui serah terima paket.');
});

it('tidak menerapkan gate tunggakan paket pada produk bebas', function () {
    $nasabah = User::factory()->nasabah()->create();
    $produk = ProdukTabungan::create([
        'nama' => 'Tabungan Bebas',
        'tipe' => 'bebas',
        'persen_komisi' => 5.00,
        'status' => 'aktif',
    ]);

    SaldoProduk::create([
        'nasabah_id' => $nasabah->id,
        'produk_id' => $produk->id,
        'saldo' => 100000,
    ]);

    $action = new AjukanPenarikanAction;
    $penarikan = $action->execute($nasabah, $produk, 50000, 'online');

    expect($penarikan)->toBeInstanceOf(TransaksiPenarikan::class)
        ->and($penarikan->status)->toBe('pending');
});
