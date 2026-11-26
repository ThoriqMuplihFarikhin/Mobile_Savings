<?php

namespace App\Livewire\Admin;

use App\Helpers\ActivityLogger;
use App\Livewire\Concerns\AuthorizesRoles;
use App\Livewire\Concerns\ValidatesKolektorNasabah;
use App\Models\KepesertaanPaket;
use App\Models\KolektorNasabah;
use App\Models\LogAktivitas;
use App\Models\SaldoProduk;
use App\Models\TransaksiPenarikan;
use App\Models\TransaksiSetoran;
use App\Models\User;
use App\Support\JenisNotifikasi;
use App\Support\KasKolektorHitung;
use Carbon\Carbon;
use DomainException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
class SerahTerimaPaket extends Component
{
    use AuthorizesRoles;
    use ValidatesKolektorNasabah;
    use WithFileUploads;

    /** @var string */
    public $filter = 'siap';

    /** @var string */
    public $cari = '';

    /** @var string */
    public $filterMetode = '';

    /** @var string */
    public $diterimaOleh = '';

    /** @var string */
    public $tanggalSerahTerima = '';

    /** @var UploadedFile|TemporaryUploadedFile|null */
    public $buktiFoto = null;

    /** @var int|null */
    public $konfirmasiId = null;

    /** @var int|null */
    public $detailBuktiId = null;

    /** @var string */
    public $opsiPenyelesaian = 'normal';

    /** @var string */
    public $catatanPilihanNasabah = '';

    /**
     * @var array<int, array{index:int,nama:string,harga:float,jumlah:int,dipilih:bool}>
     */
    public array $barangDipilih = [];

    /** @var string */
    public $nominalSelisihBayarInput = '0';

    /** @var string */
    public $nominalPelunasanSisaInput = '0';

    /**
     * @return array<int, string>
     */
    protected function requiredRoles(): array
    {
        return ['admin', 'kolektor'];
    }

    public function mount(): void
    {
        $this->tanggalSerahTerima = now()->toDateString();
    }

    public function pilihFilter(string $filter): void
    {
        if (in_array($filter, ['siap', 'belum', 'sudah'], true)) {
            $this->filter = $filter;
            $this->konfirmasiId = null;
            $this->detailBuktiId = null;
        }
    }

    public function resetFilter(): void
    {
        $this->cari = '';
        $this->filterMetode = '';
    }

    public function bukaBukti(int $kepesertaanId): void
    {
        $this->detailBuktiId = $kepesertaanId;
    }

    public function tutupBukti(): void
    {
        $this->detailBuktiId = null;
    }

    public function bukaKonfirmasi(int $kepesertaanId): void
    {
        $this->konfirmasiId = $kepesertaanId;
        $this->detailBuktiId = null;
        $this->diterimaOleh = '';
        $this->buktiFoto = null;
        $this->opsiPenyelesaian = 'normal';
        $this->catatanPilihanNasabah = '';
        $this->nominalSelisihBayarInput = '0';
        $this->nominalPelunasanSisaInput = '0';
        $this->muatBarangPaket($kepesertaanId);
    }

    public function batalKonfirmasi(): void
    {
        $this->konfirmasiId = null;
        $this->opsiPenyelesaian = 'normal';
        $this->catatanPilihanNasabah = '';
        $this->barangDipilih = [];
        $this->nominalSelisihBayarInput = '0';
        $this->nominalPelunasanSisaInput = '0';
    }

    public function updatedOpsiPenyelesaian(): void
    {
        if ($this->opsiPenyelesaian !== 'sebagian_barang') {
            foreach ($this->barangDipilih as $i => $barang) {
                $barang['dipilih'] = false;
                $this->barangDipilih[$i] = $barang;
            }
            $this->nominalSelisihBayarInput = '0';
        }

        if ($this->opsiPenyelesaian !== 'lunasi_sisa') {
            $this->nominalPelunasanSisaInput = '0';
        } else {
            $item = $this->konfirmasiItemAktif();
            if ($item instanceof KepesertaanPaket) {
                $terkumpul = $this->terkumpulAktual($item);
                $target = (float) ($item->targetKepesertaan() ?? 0);
                $sisa = max(0.0, round($target - $terkumpul, 2));
                $this->nominalPelunasanSisaInput = $sisa > 0 ? (string) (int) round($sisa) : '0';
            }
        }
    }

    public function acakBarangSesuaiBudget(): void
    {
        $item = $this->konfirmasiItemAktif();
        if (! $item instanceof KepesertaanPaket) {
            return;
        }

        $budget = $this->terkumpulAktual($item);
        $indices = array_keys($this->barangDipilih);
        shuffle($indices);
        $terpakai = 0.0;

        foreach ($this->barangDipilih as $i => $barang) {
            $barang['dipilih'] = false;
            $this->barangDipilih[$i] = $barang;
        }

        foreach ($indices as $i) {
            $barang = $this->barangDipilih[$i] ?? null;
            if ($barang === null) {
                continue;
            }
            $harga = (float) $barang['harga'];
            if ($harga <= 0) {
                continue;
            }
            if (bccomp((string) ($terpakai + $harga), (string) $budget, 2) <= 0) {
                $barang['dipilih'] = true;
                $this->barangDipilih[$i] = $barang;
                $terpakai += $harga;
            }
        }

        $this->nominalSelisihBayarInput = '0';
    }

    /**
     * @return array{total_harga:float, selisih:float, komisi:float, diterima:float}
     */
    public function ringkasanSebagianBarang(?KepesertaanPaket $item = null): array
    {
        $item ??= $this->konfirmasiItemAktif();
        $terkumpul = $item instanceof KepesertaanPaket ? $this->terkumpulAktual($item) : 0.0;
        $totalHarga = 0.0;
        foreach ($this->barangDipilih as $barang) {
            if ($barang['dipilih']) {
                $totalHarga += (float) $barang['harga'];
            }
        }

        $selisih = max(0.0, round($totalHarga - $terkumpul, 2));
        $dariSaldo = min($totalHarga, $terkumpul);
        $komisi = round(max(0.0, $terkumpul - $dariSaldo) + ($selisih * 0.10), 2);

        return [
            'total_harga' => round($totalHarga, 2),
            'selisih' => $selisih,
            'komisi' => $komisi,
            'diterima' => round($totalHarga, 2),
        ];
    }

    private function muatBarangPaket(int $kepesertaanId): void
    {
        $this->barangDipilih = [];
        $item = KepesertaanPaket::with('produk')->find($kepesertaanId);
        if (! $item instanceof KepesertaanPaket) {
            return;
        }

        $isiPaket = $item->produk?->isi_paket;
        if (! is_array($isiPaket)) {
            return;
        }

        foreach (array_values($isiPaket) as $index => $barang) {
            if (! is_array($barang)) { // @phpstan-ignore function.alreadyNarrowedType
                continue;
            }
            /** @var array<string, mixed> $barang */
            $nama = trim((string) ($barang['nama'] ?? ''));
            $harga = (float) ($barang['harga'] ?? 0);
            $jumlah = max(1, (int) ($barang['jumlah'] ?? 1));
            if ($nama === '' || $harga <= 0) {
                continue;
            }

            $this->barangDipilih[] = [
                'index' => $index,
                'nama' => $nama,
                'harga' => round($harga, 2),
                'jumlah' => $jumlah,
                'dipilih' => false,
            ];
        }
    }

    private function konfirmasiItemAktif(): ?KepesertaanPaket
    {
        if (! $this->konfirmasiId) {
            return null;
        }

        $query = KepesertaanPaket::with(['nasabah', 'produk'])->whereKey($this->konfirmasiId);
        if (auth()->user()?->role === 'kolektor') {
            $query->whereIn('nasabah_id', KolektorNasabah::where('kolektor_id', Auth::id())
                ->where('status', 'aktif')
                ->select('nasabah_id'));
        }

        return $query->first();
    }

    private function terkumpulAktual(KepesertaanPaket $item): float
    {
        return round((float) $item->setoran()->where('status', '!=', 'dibatalkan')->sum('nominal'), 2);
    }

    /**
     * Konfirmasi penyerahan paket ke nasabah. Mendukung penyelesaian normal,
     * cair uang (opsi 1), lunasi sisa lalu serah terima normal (opsi 2a),
     * dan ambil sebagian barang sesuai budget (opsi 2b).
     */
    public function konfirmasi(int $kepesertaanId): void
    {
        $this->validate([
            'diterimaOleh' => 'required|string|max:255',
            'tanggalSerahTerima' => 'required|date',
            'buktiFoto' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'opsiPenyelesaian' => 'required|in:normal,cair_uang,lunasi_sisa,sebagian_barang',
            'catatanPilihanNasabah' => 'nullable|string|max:1000',
            'nominalPelunasanSisaInput' => 'nullable|string|max:30',
        ]);

        $foto = $this->buktiFoto;

        if ($foto === null) {
            session()->flash('error', 'Foto bukti serah terima wajib diunggah.');

            return;
        }

        $path = (string) $foto->store('serah-terima', 'local');

        try {
            $kepesertaan = DB::transaction(function () use ($kepesertaanId, $path): KepesertaanPaket {
                $item = KepesertaanPaket::with(['produk', 'nasabah'])->whereKey($kepesertaanId)->lockForUpdate()->first();
                if (! $item instanceof KepesertaanPaket) {
                    throw new DomainException('Kepesertaan tidak ditemukan.');
                }

                if ($item->status_serah_terima === 'sudah_diterima') {
                    throw new DomainException('Kepesertaan ini sudah pernah diserahkan.');
                }

                if ($item->metode_pengambilan === null) {
                    throw new DomainException('Nasabah belum memilih metode pengambilan.');
                }

                $user = auth()->user();
                if ($user?->role === 'kolektor') {
                    if ($item->metode_pengambilan !== 'diantar_kolektor') {
                        throw new DomainException('Serah terima dengan metode ini hanya dikonfirmasi admin.');
                    }
                    if (! $this->isNasabahBinaan((int) $item->nasabah_id)) {
                        throw new DomainException('Hanya kolektor penanggung jawab nasabah ini yang dapat mengonfirmasi.');
                    }
                }

                $status = $item->statusPencairan();
                $opsi = $this->opsiPenyelesaian;
                $terkumpul = round((float) $item->setoran()->where('status', '!=', 'dibatalkan')->sum('nominal'), 2);
                $ringkasan = [
                    'opsi' => $opsi,
                    'terkumpul' => $terkumpul,
                    'komisi' => 0.0,
                    'diterima_tunai' => 0.0,
                    'selisih_bayar' => 0.0,
                    'barang' => [],
                ];

                $penarikanSerah = null;

                if ($opsi === 'normal') {
                    if (! $status['boleh']) {
                        throw new DomainException((string) $status['alasan']);
                    }
                    $ringkasan['opsi'] = 'normal';
                } elseif ($opsi === 'lunasi_sisa') {
                    $target = $item->targetKepesertaan();
                    $sisaTarget = ($target !== null && $target > 0)
                        ? max(0.0, round($target - $terkumpul, 2))
                        : 0.0;
                    $nominalPelunasan = round((float) str_replace(['.', ','], ['', '.'], (string) $this->nominalPelunasanSisaInput), 2);

                    if ($sisaTarget > 0 && $nominalPelunasan < $sisaTarget) {
                        throw new DomainException('Nominal pelunasan sisa minimal Rp '.number_format($sisaTarget, 0, ',', '.').'.');
                    }

                    if ($nominalPelunasan > 0) {
                        $this->catatSetoranSelisihSerahTerima(
                            $item,
                            $nominalPelunasan,
                            'Setoran pelunasan sisa serah terima paket (opsi 2a)'
                        );
                        $terkumpul = round($terkumpul + $nominalPelunasan, 2);
                    }

                    $item->refresh();
                    $statusSetelahLunas = $item->statusPencairan(simpan: false);
                    if (! $statusSetelahLunas['boleh']) {
                        throw new DomainException((string) ($statusSetelahLunas['alasan'] ?? 'Paket belum memenuhi syarat serah terima normal setelah pelunasan sisa.'));
                    }

                    $ringkasan['opsi'] = 'lunasi_sisa';
                    $ringkasan['terkumpul'] = $terkumpul;
                } elseif ($opsi === 'cair_uang') {
                    if ($item->komitmen_disetujui_pada === null) {
                        throw new DomainException(KepesertaanPaket::ALASAN_BELUM_KOMITMEN);
                    }
                    if ($terkumpul <= 0) {
                        throw new DomainException('Saldo paket belum ada untuk dicairkan.');
                    }

                    $komisi = round($terkumpul * 0.10, 2);
                    $diterima = round($terkumpul - $komisi, 2);
                    $ringkasan['komisi'] = $komisi;
                    $ringkasan['diterima_tunai'] = $diterima;

                    $penarikanSerah = $this->buatPenarikanSerahTerima(
                        $item,
                        $terkumpul,
                        $komisi,
                        $diterima,
                        10.0,
                        'Serah terima paket - cairkan uang (opsi 1)'
                    );
                } elseif ($opsi === 'sebagian_barang') {
                    if ($item->komitmen_disetujui_pada === null) {
                        throw new DomainException(KepesertaanPaket::ALASAN_BELUM_KOMITMEN);
                    }

                    $barangDipilih = $this->barangDipilihValid();
                    if ($barangDipilih === []) {
                        throw new DomainException('Pilih minimal satu barang paket yang akan diserahkan.');
                    }

                    $totalHargaBarang = round((float) collect($barangDipilih)->sum('harga'), 2);
                    $selisih = max(0.0, round($totalHargaBarang - $terkumpul, 2));
                    $selisihInput = round((float) str_replace(['.', ','], ['', '.'], (string) $this->nominalSelisihBayarInput), 2);
                    if ($selisih > 0 && $selisihInput < $selisih) {
                        throw new DomainException('Selisih bayar barang Rp '.number_format($selisih, 0, ',', '.').' belum dikonfirmasi lunas.');
                    }

                    $dariSaldo = min($totalHargaBarang, $terkumpul);
                    $komisi = round(max(0.0, $terkumpul - $dariSaldo) + ($selisih * 0.10), 2);
                    $ringkasan['komisi'] = $komisi;
                    $ringkasan['selisih_bayar'] = $selisih;
                    $ringkasan['barang'] = $barangDipilih;

                    if ($selisih > 0) {
                        $this->catatSetoranSelisihSerahTerima($item, $selisih);
                    }

                    $nominalDiterimaBarang = round(max(0, $terkumpul - $komisi), 2);
                    $penarikanSerah = $this->buatPenarikanSerahTerima(
                        $item,
                        $terkumpul,
                        $komisi,
                        $nominalDiterimaBarang,
                        $terkumpul > 0 ? round(($komisi / $terkumpul) * 100, 2) : 0.0,
                        'Serah terima paket - sebagian barang (opsi 2b)',
                        false
                    );
                }

                $this->potongSaldoPaketPenuh($item, $terkumpul);

                $item->update([
                    'status_serah_terima' => 'sudah_diterima',
                    'diterima_oleh' => $this->diterimaOleh,
                    'tanggal_serah_terima' => $this->tanggalSerahTerima,
                    'bukti_foto_url' => $path,
                    'opsi_penyelesaian_serah_terima' => $ringkasan['opsi'],
                    'barang_diserahkan' => $ringkasan['barang'] !== [] ? $ringkasan['barang'] : null,
                    'nominal_terkumpul_saat_serah' => $terkumpul,
                    'nominal_selisih_bayar' => $ringkasan['selisih_bayar'],
                    'nominal_komisi_serah_terima' => $ringkasan['komisi'],
                    'transaksi_penarikan_serah_id' => $penarikanSerah?->id,
                    'catatan_pilihan_nasabah' => trim($this->catatanPilihanNasabah) !== '' ? trim($this->catatanPilihanNasabah) : null,
                    'keputusan_akhir' => 'selesai_diserahkan',
                    'tunggakan' => 0,
                    'status_alert' => 'normal',
                ]);

                $item->refresh();
                $item->setRelation('transaksiPenarikanSerah', $penarikanSerah);

                ActivityLogger::log('serah_terima_paket', 'kepesertaan_paket', $item->id, [
                    'nasabah_id' => $item->nasabah_id,
                    'produk_id' => $item->produk_id,
                    'metode_pengambilan' => $item->metode_pengambilan,
                    'diterima_oleh' => $item->diterima_oleh,
                    'tanggal_serah_terima' => Carbon::parse($this->tanggalSerahTerima)->toDateString(),
                    'bukti_foto' => $item->bukti_foto_url,
                    'opsi_penyelesaian' => $ringkasan['opsi'],
                    'nominal_terkumpul' => $terkumpul,
                    'nominal_komisi' => $ringkasan['komisi'],
                    'nominal_diterima_tunai' => $ringkasan['diterima_tunai'],
                    'nominal_selisih_bayar' => $ringkasan['selisih_bayar'],
                    'barang_diserahkan' => $ringkasan['barang'],
                    'transaksi_penarikan_serah_id' => $penarikanSerah?->id,
                    'catatan_pilihan_nasabah' => $item->catatan_pilihan_nasabah,
                ]);

                return $item;
            });
        } catch (DomainException $e) {
            Storage::disk('local')->delete($path);
            session()->flash('error', $e->getMessage());

            return;
        } catch (\Throwable $e) {
            Storage::disk('local')->delete($path);
            report($e);
            session()->flash('error', 'Gagal mengonfirmasi serah terima paket.');

            return;
        }

        try {
            $tanggal = Carbon::parse($this->tanggalSerahTerima);
            ActivityLogger::notify(
                (int) $kepesertaan->nasabah_id,
                'Serah Terima Paket',
                'Paket tabungan Anda sudah diserahkan oleh '.$kepesertaan->diterima_oleh.' pada '.$tanggal->translatedFormat('d M Y').'.',
                JenisNotifikasi::Both
            );
        } catch (\Throwable $e) {
            report($e);
        }

        $this->konfirmasiId = null;
        $this->diterimaOleh = '';
        $this->buktiFoto = null;
        $this->tanggalSerahTerima = now()->toDateString();
        $this->opsiPenyelesaian = 'normal';
        $this->catatanPilihanNasabah = '';
        $this->barangDipilih = [];
        $this->nominalSelisihBayarInput = '0';
        $this->nominalPelunasanSisaInput = '0';

        session()->flash('success', 'Serah terima paket berhasil dikonfirmasi.');
    }

    /**
     * @return array<int, array{nama:string,jumlah:int,harga:float}>
     */
    private function barangDipilihValid(): array
    {
        $valid = [];
        foreach ($this->barangDipilih as $barang) {
            if (empty($barang['dipilih'])) {
                continue;
            }

            $nama = trim((string) $barang['nama']);
            $harga = round((float) $barang['harga'], 2);
            $jumlah = max(1, (int) $barang['jumlah']);
            if ($nama === '' || $harga <= 0) {
                continue;
            }

            $valid[] = [
                'nama' => $nama,
                'jumlah' => $jumlah,
                'harga' => $harga,
            ];
        }

        return $valid;
    }

    private function potongSaldoPaketPenuh(KepesertaanPaket $item, float $terkumpul): void
    {
        $saldo = SaldoProduk::where('nasabah_id', $item->nasabah_id)
            ->where('produk_id', $item->produk_id)
            ->lockForUpdate()
            ->first();

        if ($saldo) {
            $saldo->update(['saldo' => 0]);
        }

        $item->update([
            'total_aktual_terkumpul' => $terkumpul,
        ]);
    }

    private function catatSetoranSelisihSerahTerima(KepesertaanPaket $item, float $selisih, string $catatan = 'Setoran selisih serah terima paket (opsi 2b)'): void
    {
        $user = auth()->user();
        if (! $user) {
            throw new DomainException('Pengguna tidak valid.');
        }

        TransaksiSetoran::create([
            'nasabah_id' => $item->nasabah_id,
            'produk_id' => $item->produk_id,
            'kepesertaan_id' => $item->id,
            'nominal' => $selisih,
            'tanggal_transaksi' => now()->toDateString(),
            'tanggal_input_sistem' => now(),
            'input_by' => $user->id,
            'sumber_input' => 'real_time',
            'status' => 'tercatat',
            'catatan' => $catatan,
        ]);
    }

    private function buatPenarikanSerahTerima(
        KepesertaanPaket $item,
        float $nominalDiminta,
        float $komisi,
        float $nominalDiterima,
        float $persenKomisi,
        string $catatan,
        bool $tunaiKeluar = true
    ): TransaksiPenarikan {
        $user = auth()->user();
        $isKolektor = $user?->role === 'kolektor';
        $isDiantarKolektor = $item->metode_pengambilan === 'diantar_kolektor';

        $dibayarOleh = $user?->id;
        if (! $isKolektor && $tunaiKeluar && $nominalDiterima > 0 && $isDiantarKolektor) {
            $kolektorId = KolektorNasabah::where('nasabah_id', $item->nasabah_id)
                ->where('status', 'aktif')
                ->value('kolektor_id');
            if ($kolektorId) {
                $dibayarOleh = (int) $kolektorId;
            }
        }

        $dibayarOlehKolektor = $dibayarOleh ? User::query()->whereKey($dibayarOleh)->value('role') === 'kolektor' : false;
        $mempengaruhiKas = $tunaiKeluar && $dibayarOlehKolektor && $nominalDiterima > 0;

        if ($mempengaruhiKas) {
            KasKolektorHitung::kunciBarisKas((int) $dibayarOleh);
            $kas = KasKolektorHitung::kasDiTangan((int) $dibayarOleh);
            if (! KasKolektorHitung::bolehKasMinus() && bccomp($kas, (string) $nominalDiterima, 2) < 0) {
                throw new DomainException('Kas kolektor tidak mencukupi untuk pencairan serah terima ini.');
            }
        }

        return TransaksiPenarikan::create([
            'nasabah_id' => $item->nasabah_id,
            'produk_id' => $item->produk_id,
            'nominal_diminta' => $nominalDiminta,
            'persen_komisi_terpakai' => $persenKomisi,
            'nominal_komisi' => $komisi,
            'nominal_diterima' => $nominalDiterima,
            'jalur_pengajuan' => $isKolektor ? 'offline_kolektor' : 'admin_kantor',
            'lokasi_pengambilan' => $item->metode_pengambilan ?? 'kantor',
            'status' => 'selesai',
            'disetujui_oleh' => $user?->id,
            'waktu_approval' => now(),
            'waktu_pencairan' => now(),
            'diverifikasi_oleh' => $user?->id,
            'metode_verifikasi' => 'serah_terima_paket',
            'catatan_kolektor' => $catatan,
            'dibayar_oleh' => $dibayarOleh,
            'mempengaruhi_kas' => $mempengaruhiKas,
        ]);
    }

    public function render(): View
    {
        $query = KepesertaanPaket::query()->with(['produk', 'nasabah']);

        if (auth()->user()?->role === 'kolektor') {
            $query->whereIn('nasabah_id', KolektorNasabah::where('kolektor_id', Auth::id())
                ->where('status', 'aktif')
                ->select('nasabah_id'));
        }

        if ($this->filter === 'sudah') {
            $query->where('status_serah_terima', 'sudah_diterima');
        } else {
            $query->where('status_serah_terima', 'belum');

            if ($this->filter === 'siap') {
                $query->whereNotNull('metode_pengambilan');
            }
        }

        if (! empty(trim($this->cari))) {
            $term = '%'.trim($this->cari).'%';
            $query->where(function ($q) use ($term): void {
                $q->whereHas('nasabah', fn ($qn) => $qn->where('name', 'like', $term)->orWhere('no_hp', 'like', $term))
                    ->orWhereHas('produk', fn ($qp) => $qp->where('nama', 'like', $term));
            });
        }

        if (! empty($this->filterMetode)) {
            $query->where('metode_pengambilan', $this->filterMetode);
        }

        $kepesertaan = $query->orderByDesc('tanggal_mulai_ikut')->get();

        if ($this->filter === 'siap') {
            $kepesertaan = $kepesertaan
                ->filter(fn (KepesertaanPaket $item): bool => $this->bisaDiprosesSerahTerima($item))
                ->values();
        } elseif ($this->filter === 'belum') {
            $kepesertaan = $kepesertaan
                ->filter(fn (KepesertaanPaket $item): bool => ! $this->bisaDiprosesSerahTerima($item))
                ->values();
            foreach ($kepesertaan as $item) {
                $item->hitungUlangKepesertaan(false);
            }
        } else {
            foreach ($kepesertaan as $item) {
                $item->hitungUlangKepesertaan(false);
            }
        }

        $konfirmasiItem = null;
        $konfirmasiPencairan = null;
        if ($this->konfirmasiId) {
            $konfirmasiQuery = KepesertaanPaket::with(['nasabah', 'produk']);
            if (auth()->user()?->role === 'kolektor') {
                $konfirmasiQuery->whereIn('nasabah_id', KolektorNasabah::where('kolektor_id', Auth::id())
                    ->where('status', 'aktif')
                    ->select('nasabah_id'));
            }
            $konfirmasiItem = $konfirmasiQuery->find($this->konfirmasiId);
            if ($konfirmasiItem instanceof KepesertaanPaket) {
                $konfirmasiPencairan = $konfirmasiItem->statusPencairan(simpan: false);
            }
        }

        $detailBuktiItem = null;
        $diserahkanOleh = null;
        if ($this->detailBuktiId) {
            $detailBuktiQuery = KepesertaanPaket::with(['nasabah', 'produk']);
            if (auth()->user()?->role === 'kolektor') {
                $detailBuktiQuery->whereIn('nasabah_id', KolektorNasabah::where('kolektor_id', Auth::id())
                    ->where('status', 'aktif')
                    ->select('nasabah_id'));
            }
            $detailBuktiItem = $detailBuktiQuery->find($this->detailBuktiId);
            if ($detailBuktiItem) {
                $log = LogAktivitas::where('aksi', 'serah_terima_paket')
                    ->where('entitas_id', $detailBuktiItem->id)
                    ->with('user')
                    ->latest()
                    ->first();
                $diserahkanOleh = $log?->user?->name
                    ?? ($detailBuktiItem->metode_pengambilan === 'diantar_kolektor'
                        ? (KolektorNasabah::where('nasabah_id', $detailBuktiItem->nasabah_id)->where('status', 'aktif')->with('kolektor')->first()?->kolektor?->name ?? 'Kolektor')
                        : 'Kantor Pusat');
            }
        }

        $ringkasanSebagianBarang = $konfirmasiItem instanceof KepesertaanPaket
            ? $this->ringkasanSebagianBarang($konfirmasiItem)
            : ['total_harga' => 0.0, 'selisih' => 0.0, 'komisi' => 0.0, 'diterima' => 0.0];
        $konfirmasiTerkumpul = $konfirmasiItem instanceof KepesertaanPaket
            ? $this->terkumpulAktual($konfirmasiItem)
            : 0.0;

        return view('livewire.admin.serah-terima-paket', [
            'kepesertaan' => $kepesertaan,
            'jumlahSiap' => $this->jumlahSiap(),
            'jumlahBelum' => $this->jumlahBelum(),
            'jumlahSudah' => $this->jumlahSudah(),
            'konfirmasiItem' => $konfirmasiItem,
            'konfirmasiPencairan' => $konfirmasiPencairan,
            'konfirmasiTerkumpul' => $konfirmasiTerkumpul,
            'ringkasanSebagianBarang' => $ringkasanSebagianBarang,
            'detailBuktiItem' => $detailBuktiItem,
            'diserahkanOleh' => $diserahkanOleh,
        ]);
    }

    private function bisaDiprosesSerahTerima(KepesertaanPaket $item): bool
    {
        if ($item->status_serah_terima === 'sudah_diterima') {
            return false;
        }

        if ($item->metode_pengambilan === null || $item->komitmen_disetujui_pada === null) {
            return false;
        }

        return true;
    }

    private function jumlahSiap(): int
    {
        $query = KepesertaanPaket::query()->with('produk')
            ->where('status_serah_terima', 'belum')
            ->whereNotNull('metode_pengambilan')
            ->whereNotNull('komitmen_disetujui_pada');

        if (auth()->user()?->role === 'kolektor') {
            $query->whereIn('nasabah_id', KolektorNasabah::where('kolektor_id', Auth::id())
                ->where('status', 'aktif')
                ->select('nasabah_id'));
        }

        return $query->count();
    }

    private function jumlahBelum(): int
    {
        $query = KepesertaanPaket::query()->with('produk')
            ->where('status_serah_terima', 'belum')
            ->where(function ($q): void {
                $q->whereNull('metode_pengambilan')
                    ->orWhereNull('komitmen_disetujui_pada');
            });

        if (auth()->user()?->role === 'kolektor') {
            $query->whereIn('nasabah_id', KolektorNasabah::where('kolektor_id', Auth::id())
                ->where('status', 'aktif')
                ->select('nasabah_id'));
        }

        return $query->count();
    }

    private function jumlahSudah(): int
    {
        $query = KepesertaanPaket::query()
            ->where('status_serah_terima', 'sudah_diterima');

        if (auth()->user()?->role === 'kolektor') {
            $query->whereIn('nasabah_id', KolektorNasabah::where('kolektor_id', Auth::id())
                ->where('status', 'aktif')
                ->select('nasabah_id'));
        }

        return $query->count();
    }
}
