<?php

namespace App\Http\Controllers;

use App\Livewire\Admin\KasKolektor;
use App\Models\AbsensiKolektor;
use App\Models\IzinKolektor;
use App\Models\KepesertaanPaket;
use App\Models\KolektorNasabah;
use App\Models\LogNotifikasi;
use App\Models\SaldoProduk;
use App\Models\TransaksiPenarikan;
use App\Models\TransaksiSetoran;
use App\Models\User;
use App\Support\KasKolektorHitung;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        return match ($user->role) {
            'admin' => $this->adminDashboard($user),
            'kolektor' => $this->kolektorDashboard($user),
            'nasabah' => $this->nasabahDashboard($user),
            default => view('dashboard'),
        };
    }

    private function adminDashboard(User $user): View
    {
        $totalNasabah = DB::table('users')->where('role', 'nasabah')->count();
        $nasabahMingguIni = DB::table('users')
            ->where('role', 'nasabah')
            ->where('created_at', '>=', Carbon::now()->startOfWeek())
            ->count();
        $nasabahOffline = DB::table('users')->where('role', 'nasabah')->where('mode_akses', 'offline')->count();
        $totalKolektor = DB::table('users')->where('role', 'kolektor')->count();
        $totalSaldo = DB::table('saldo_produk')->sum('saldo');
        $setoranHariIni = DB::table('transaksi_setoran')
            ->where('tanggal_transaksi', today())
            ->whereIn('status', ['tercatat', 'dikoreksi'])
            ->sum('nominal');
        $transaksiHariIniCount = DB::table('transaksi_setoran')
            ->where('tanggal_transaksi', today())
            ->whereIn('status', ['tercatat', 'dikoreksi'])
            ->count();

        $totalKomisi = DB::table('transaksi_penarikan')
            ->whereIn('status', ['approved', 'selesai'])
            ->sum('nominal_komisi');

        $perluReview = KepesertaanPaket::whereNull('keputusan_akhir')
            ->where('status_alert', 'perlu_review')
            ->where('status_serah_terima', 'belum')
            ->count();

        $ringkasKasKolektor = KasKolektor::ringkasUntukDashboard();
        $totalKasKolektor = $ringkasKasKolektor['total_kas'];
        $kolektorLewatBatas = $ringkasKasKolektor['lewat_batas'];

        $trenSetoran = $this->trenSetoranHarian();

        $komposisiProduk = DB::table('saldo_produk')
            ->join('produk_tabungan', 'saldo_produk.produk_id', '=', 'produk_tabungan.id')
            ->select('produk_tabungan.tipe', DB::raw('SUM(saldo_produk.saldo) as total'))
            ->groupBy('produk_tabungan.tipe')
            ->get();

        $transaksiTerbaru = DB::table('transaksi_setoran')
            ->join('users', 'transaksi_setoran.nasabah_id', '=', 'users.id')
            ->leftJoin('produk_tabungan', 'transaksi_setoran.produk_id', '=', 'produk_tabungan.id')
            ->select(
                'transaksi_setoran.*',
                'users.name as nasabah_name',
                'produk_tabungan.nama as produk_name'
            )
            ->whereIn('transaksi_setoran.status', ['tercatat', 'dikoreksi'])
            ->orderByDesc('transaksi_setoran.tanggal_transaksi')
            ->limit(5)
            ->get();

        $kolektorTeratas = DB::table('transaksi_setoran')
            ->join('users', 'transaksi_setoran.input_by', '=', 'users.id')
            ->select('users.name', DB::raw('COUNT(*) as jumlah_setoran'), DB::raw('SUM(transaksi_setoran.nominal) as total_nominal'))
            ->whereIn('transaksi_setoran.status', ['tercatat', 'dikoreksi'])
            ->where('transaksi_setoran.tanggal_transaksi', '>=', Carbon::now()->subDays(30))
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('total_nominal')
            ->limit(4)
            ->get();

        return view('dashboard', compact(
            'user',
            'totalNasabah',
            'nasabahMingguIni',
            'nasabahOffline',
            'totalKolektor',
            'totalSaldo',
            'setoranHariIni',
            'transaksiHariIniCount',
            'totalKomisi',
            'perluReview',
            'totalKasKolektor',
            'kolektorLewatBatas',
            'trenSetoran',
            'komposisiProduk',
            'transaksiTerbaru',
            'kolektorTeratas',
        ));
    }

    /**
     * Tren setoran 30 hari terakhir dalam satu query agregat; hari tanpa setoran diisi 0 di PHP.
     *
     * @return Collection<int, array{tanggal: string, nominal: float}>
     */
    private function trenSetoranHarian(): Collection
    {
        $hariIni = Carbon::today();
        $rentang = collect(range(29, 0))->map(fn (int $i) => $hariIni->copy()->subDays($i));

        $perTanggal = DB::table('transaksi_setoran')
            ->selectRaw('tanggal_transaksi, SUM(nominal) as total')
            ->whereIn('status', ['tercatat', 'dikoreksi'])
            ->whereBetween('tanggal_transaksi', [
                $hariIni->copy()->subDays(29)->toDateString(),
                $hariIni->toDateString(),
            ])
            ->groupBy('tanggal_transaksi')
            ->pluck('total', 'tanggal_transaksi');

        return $rentang->map(fn (Carbon $tanggal) => [
            'tanggal' => $tanggal->format('d M'),
            'nominal' => (float) ($perTanggal[$tanggal->toDateString()] ?? 0),
        ])->values();
    }

    private function kolektorDashboard(User $user): View
    {
        $sudahAbsenHariIni = AbsensiKolektor::where('kolektor_id', $user->id)
            ->where('tanggal', today())
            ->whereNotNull('waktu_masuk')
            ->exists();

        $jadwalHariIni = DB::table('jadwal_kunjungan')
            ->where('kolektor_id', $user->id)
            ->where('tanggal_jadwal', today())
            ->join('users', 'jadwal_kunjungan.nasabah_id', '=', 'users.id')
            ->leftJoin('nasabah_profil', 'users.id', '=', 'nasabah_profil.user_id')
            ->select(
                'jadwal_kunjungan.*',
                'users.name as nasabah_name',
                'nasabah_profil.alamat as nasabah_alamat'
            )
            ->orderBy('jadwal_kunjungan.id')
            ->get();

        $kepesertaanTerpilih = KepesertaanPaket::with('produk')
            ->whereIn('nasabah_id', $jadwalHariIni->pluck('nasabah_id')->unique()->values())
            ->whereNull('keputusan_akhir')
            ->where('status_serah_terima', 'belum')
            ->orderByDesc('tunggakan')
            ->get()
            ->groupBy('nasabah_id')
            ->map(fn ($rows) => $rows->first());

        $jadwalHariIni->each(function ($jadwal) use ($kepesertaanTerpilih) {
            $kepesertaan = $kepesertaanTerpilih->get($jadwal->nasabah_id);

            $jadwal->tunggakan = $kepesertaan?->tunggakan;
            $jadwal->status_alert = $kepesertaan?->status_alert;
            $jadwal->produk_name = $kepesertaan?->produk->nama ?? null;
        });

        $jadwalTotal = $jadwalHariIni->count();
        $jadwalSelesai = $jadwalHariIni->where('status_kunjungan', 'dikunjungi')->count();
        $persenKunjungan = $jadwalTotal > 0 ? (int) round(($jadwalSelesai / $jadwalTotal) * 100) : 0;
        $kunjunganBerikutnya = $jadwalHariIni->firstWhere('status_kunjungan', '!=', 'dikunjungi');

        $stats = [
            // D13: kas net di tangan kolektor — setoran belum disetor dikurangi
            // penarikan tunai yang belum direkonsiliasi (sumber tunggal).
            'setoran_belum_disetor' => (float) KasKolektorHitung::kasDiTangan((int) $user->id),
            'kunjungan_selesai' => $jadwalSelesai,
            'kunjungan_total' => $jadwalTotal,
        ];

        $nasabahIds = DB::table('kolektor_nasabah')
            ->where('kolektor_id', $user->id)
            ->where('status', 'aktif')
            ->pluck('nasabah_id');

        $nasabahTunggakParah = KepesertaanPaket::whereIn('nasabah_id', $nasabahIds)
            ->whereIn('status_alert', ['peringatan', 'perlu_review'])
            ->whereNull('keputusan_akhir')
            ->count();

        $totalNasabahBinaan = DB::table('kolektor_nasabah')
            ->where('kolektor_id', $user->id)
            ->where('status', 'aktif')
            ->count();

        $penarikanMenungguDiantar = TransaksiPenarikan::where('lokasi_pengambilan', 'rumah_kolektor')
            ->where('status', 'approved')
            ->whereIn('nasabah_id', $nasabahIds)
            ->count();

        $paketSiapDiserahkan = KepesertaanPaket::whereIn('nasabah_id', $nasabahIds)
            ->where('status_serah_terima', 'belum')
            ->whereNotNull('metode_pengambilan')
            ->count();

        $setoranMasukHariIni = (float) DB::table('transaksi_setoran')
            ->where('input_by', $user->id)
            ->where('tanggal_transaksi', today())
            ->whereIn('status', ['tercatat', 'dikoreksi'])
            ->sum('nominal');

        $hariIni = Carbon::today();
        $rentang6Hari = collect(range(5, 0))->map(fn (int $i) => $hariIni->copy()->subDays($i));

        $setoranPerHari = DB::table('transaksi_setoran')
            ->selectRaw('tanggal_transaksi, SUM(nominal) as total')
            ->where('input_by', $user->id)
            ->whereIn('status', ['tercatat', 'dikoreksi'])
            ->whereBetween('tanggal_transaksi', [
                $hariIni->copy()->subDays(5)->toDateString(),
                $hariIni->toDateString(),
            ])
            ->groupBy('tanggal_transaksi')
            ->pluck('total', 'tanggal_transaksi');

        $kinerja6Hari = $rentang6Hari->map(function (Carbon $tanggal) use ($setoranPerHari, $hariIni) {
            $hariSingkat = match ($tanggal->dayOfWeekIso) {
                1 => 'Sen',
                2 => 'Sel',
                3 => 'Rab',
                4 => 'Kam',
                5 => 'Jum',
                6 => 'Sab',
                default => 'Min',
            };

            return [
                'tanggal' => $tanggal->toDateString(),
                'label' => $hariSingkat,
                'nominal' => (float) ($setoranPerHari[$tanggal->toDateString()] ?? 0),
                'is_hari_ini' => $tanggal->isSameDay($hariIni),
            ];
        });

        $rataRataKinerja = $kinerja6Hari->count() > 0 ? (float) ($kinerja6Hari->avg('nominal') ?? 0) : 0;
        $targetHarian = 1500000;

        $unreadNotifikasiCount = LogNotifikasi::where('nasabah_id', $user->id)
            ->where('is_read', false)
            ->count();

        $menungguAdminSetor = DB::table('setoran_kolektor_kantor')
            ->where('kolektor_id', $user->id)
            ->where('status', 'menunggu')
            ->exists();

        return view('dashboard', compact(
            'user',
            'stats',
            'jadwalHariIni',
            'sudahAbsenHariIni',
            'nasabahTunggakParah',
            'totalNasabahBinaan',
            'penarikanMenungguDiantar',
            'paketSiapDiserahkan',
            'persenKunjungan',
            'kunjunganBerikutnya',
            'setoranMasukHariIni',
            'kinerja6Hari',
            'rataRataKinerja',
            'targetHarian',
            'unreadNotifikasiCount',
            'menungguAdminSetor',
        ));
    }

    private function nasabahDashboard(User $user): View
    {
        $saldoPerProduk = SaldoProduk::where('nasabah_id', $user->id)
            ->with('produk')
            ->get();
        $totalSaldo = $saldoPerProduk->sum('saldo');

        $riwayatSetoran = TransaksiSetoran::where('nasabah_id', $user->id)
            ->whereIn('status', ['tercatat', 'dikoreksi'])
            ->with('produk')
            ->latest('tanggal_transaksi')
            ->limit(5)
            ->get();

        $riwayatPenarikan = TransaksiPenarikan::where('nasabah_id', $user->id)
            ->whereIn('status', ['selesai', 'approved'])
            ->with('produk')
            ->latest('waktu_pencairan')
            ->limit(5)
            ->get();

        $riwayatGabungan = $riwayatSetoran->map(fn ($t) => [
            'type' => 'setoran',
            'id' => $t->id,
            'nama' => $t->produk->nama ?? '-',
            'tanggal' => $t->tanggal_transaksi,
            'nominal' => $t->nominal,
        ])->concat($riwayatPenarikan->filter(fn (TransaksiPenarikan $t) => $t->waktu_pencairan !== null)->map(fn ($t) => [
            'type' => 'penarikan',
            'id' => $t->id,
            'nama' => $t->produk->nama ?? '-',
            'tanggal' => $t->waktu_pencairan,
            'nominal' => $t->nominal_diterima,
        ]))->sortByDesc('tanggal')->take(5)->values();

        $unreadNotifikasi = LogNotifikasi::where('nasabah_id', $user->id)
            ->where('is_read', false)
            ->exists();

        $kepesertaanAktif = KepesertaanPaket::where('nasabah_id', $user->id)
            ->whereNull('keputusan_akhir')
            ->where('status_serah_terima', 'belum')
            ->with('produk')
            ->first();

        $streak = $this->hitungStreak($user->id);

        $streakMingguIni = $this->streakMingguan($user->id);

        $kolektorAktifId = KolektorNasabah::where('nasabah_id', $user->id)
            ->where('status', 'aktif')
            ->value('kolektor_id');

        $kolektorIzinAktif = $kolektorAktifId
            ? IzinKolektor::with('kolektor:id,name')
                ->where('kolektor_id', $kolektorAktifId)
                ->where('status', 'disetujui')
                ->whereDate('tanggal_mulai', '<=', today())
                ->whereDate('tanggal_selesai', '>=', today())
                ->first()
            : null;

        return view('dashboard', compact(
            'user',
            'saldoPerProduk',
            'totalSaldo',
            'riwayatGabungan',
            'unreadNotifikasi',
            'kepesertaanAktif',
            'streak',
            'streakMingguIni',
            'kolektorIzinAktif',
        ));
    }

    private function hitungStreak(int $nasabahId): int
    {
        $tanggalSetor = TransaksiSetoran::where('nasabah_id', $nasabahId)
            ->whereIn('status', ['tercatat', 'dikoreksi'])
            ->orderByDesc('tanggal_transaksi')
            ->pluck('tanggal_transaksi')
            ->map(fn ($t) => Carbon::parse($t)->toDateString())
            ->unique()
            ->values();

        $hariIni = now()->toDateString();
        $streak = 0;
        $cursor = $hariIni;

        foreach ($tanggalSetor as $tanggal) {
            if ($tanggal > $hariIni) {
                continue;
            }

            if ($tanggal === $cursor || $tanggal === Carbon::parse($cursor)->subDay()->toDateString()) {
                $streak++;
                $cursor = $tanggal;
            } else {
                break;
            }
        }

        return $streak;
    }

    /**
     * Tujuh titik streak mingguan (Senin–Minggu) untuk beranda nasabah
     * (DESIGN.md §7 "Streak" dan §14 baris Beranda). Hari tanpa setoran tetap
     * terkirim agar dirender sebagai lingkaran kosong; setoran ber-tanggal
     * masa depan diabaikan, sama seperti hitungStreak.
     *
     * @return Collection<int, array{label: string, tanggal: string, ada_setoran: bool}>
     */
    private function streakMingguan(int $nasabahId): Collection
    {
        $hariIni = Carbon::today();
        $awalMinggu = $hariIni->copy()->startOfWeek(Carbon::MONDAY);

        $tanggalSetor = TransaksiSetoran::where('nasabah_id', $nasabahId)
            ->whereIn('status', ['tercatat', 'dikoreksi'])
            ->whereBetween('tanggal_transaksi', [$awalMinggu->toDateString(), $hariIni->toDateString()])
            ->pluck('tanggal_transaksi')
            ->map(fn ($t) => Carbon::parse($t)->toDateString())
            ->unique()
            ->flip();

        $label = ['S', 'S', 'R', 'K', 'J', 'S', 'M'];

        return collect(range(0, 6))->map(function (int $i) use ($awalMinggu, $tanggalSetor, $label) {
            $tanggal = $awalMinggu->copy()->addDays($i)->toDateString();

            return [
                'label' => $label[$i],
                'tanggal' => $tanggal,
                'ada_setoran' => $tanggalSetor->has($tanggal),
            ];
        })->values();
    }
}
