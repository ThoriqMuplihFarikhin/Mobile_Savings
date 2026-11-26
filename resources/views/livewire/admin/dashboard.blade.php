@php
    $hasTrenData = $trenSetoran->isNotEmpty();
    $maxSaldo = $hasTrenData ? max($trenSetoran->pluck('nominal')->max(), 1) : 1;
    $totalTren30Hari = $hasTrenData ? (float) $trenSetoran->sum('nominal') : 0;
    $rataHarian30Hari = $hasTrenData && $trenSetoran->count() > 0 ? round($totalTren30Hari / $trenSetoran->count()) : 0;

    $totalBebas = $komposisiProduk->where('tipe', 'bebas')->sum('total') ?? 0;
    $totalPaket = $komposisiProduk->where('tipe', 'paket')->sum('total') ?? 0;
    $totalAll = $totalBebas + $totalPaket;
    $persenBebas = $totalAll > 0 ? round(($totalBebas / $totalAll) * 100) : 0;
    $persenPaket = $totalAll > 0 ? round(($totalPaket / $totalAll) * 100) : 0;

    // Circumference for r=14 is 2 * pi * 14 ≈ 87.96 ≈ 88
    $dashPaket = round(($persenPaket / 100) * 88);

    // DESIGN.md §10 "padanan teks": ringkasan awal/akhir/tertinggi/terendah
    // untuk pembaca layar (E-a). Segmen Paket memakai teal §612–614 (E-b).
    $ariaTrenSetoran = '';
    if ($hasTrenData) {
        $nominalTren = $trenSetoran->pluck('nominal');
        $idxTertinggi = (int) $nominalTren->search($nominalTren->max());
        $idxTerendah = (int) $nominalTren->search($nominalTren->min());
        $ariaTrenSetoran = 'Grafik tren setoran 30 hari terakhir. '
            .'Awal '.number_format((float) $nominalTren->first(), 0, ',', '.').' rupiah pada '.$trenSetoran->first()['tanggal'].', '
            .'akhir '.number_format((float) $nominalTren->last(), 0, ',', '.').' rupiah pada '.$trenSetoran->last()['tanggal'].'. '
            .'Tertinggi '.number_format((float) $nominalTren->max(), 0, ',', '.').' rupiah pada '.$trenSetoran[$idxTertinggi]['tanggal'].', '
            .'terendah '.number_format((float) $nominalTren->min(), 0, ',', '.').' rupiah pada '.$trenSetoran[$idxTerendah]['tanggal'].'.';
    }

    $ariaKomposisi = $totalAll > 0
        ? 'Komposisi saldo seluruh nasabah. Bebas '.number_format((float) $totalBebas, 0, ',', '.').' rupiah ('.$persenBebas.' persen), '
            .'Paket '.number_format((float) $totalPaket, 0, ',', '.').' rupiah ('.$persenPaket.' persen). '
            .'Total '.number_format((float) $totalAll, 0, ',', '.').' rupiah.'
        : '';

    $subNasabah = $nasabahMingguIni > 0
        ? ('+' . number_format($nasabahMingguIni, 0, ',', '.') . ' minggu ini')
        : 'Belum ada pendaftaran minggu ini';
    $subSetoran = number_format($transaksiHariIniCount, 0, ',', '.') . ' transaksi hari ini';
    $antreanDashboard = \App\Support\AntreanPersetujuan::total();
    $maxKolektorNominal = $kolektorTeratas->isNotEmpty() ? max((float) $kolektorTeratas->max('total_nominal'), 1) : 1;
@endphp

<div class="space-y-5">
    {{-- Header Halaman & Aksi Cepat --}}
    <x-admin.page-header title="Dashboard" subtitle="Ringkasan operasional KawalDuit hari ini.">
        <x-slot:actions>
            <a href="{{ route('admin.setoran.create') }}" wire:navigate
               class="inline-flex h-[38px] items-center justify-center gap-1.5 rounded-[10px] border border-hairline bg-surface px-3.5 text-xs font-semibold text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors">
                <svg class="size-4 text-mute" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                </svg>
                <span>Catat Setoran</span>
            </a>
            <a href="{{ route('admin.persetujuan.index') }}" wire:navigate
               class="btn-primary gap-2 text-xs font-semibold">
                <span>Hub Persetujuan</span>
                @if($antreanDashboard > 0)
                    <span class="inline-flex min-w-5 items-center justify-center rounded-full bg-warning-soft px-1.5 py-0.5 text-xs font-semibold text-warning-deep tabular-nums">
                        {{ $antreanDashboard > 99 ? '99+' : $antreanDashboard }}
                    </span>
                @endif
            </a>
        </x-slot:actions>
    </x-admin.page-header>

    {{-- 4 KPI Utama (1 Baris Lapang, Grafik Langsung Terlihat di Layar Awal) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3.5">
        <x-admin.kpi-card
            label="Total Saldo Tabungan"
            :value="'Rp ' . number_format($totalSaldo, 0, ',', '.')"
            sub="Dari {{ number_format($totalNasabah, 0, ',', '.') }} nasabah terdaftar" />

        <x-admin.kpi-card
            label="Setoran Hari Ini"
            :value="'Rp ' . number_format($setoranHariIni, 0, ',', '.')"
            :sub="$subSetoran" />

        <x-admin.kpi-card
            label="Kas di Tangan Kolektor"
            :value="'Rp ' . number_format($totalKasKolektor, 0, ',', '.')"
            :sub="$kolektorLewatBatas > 0 ? $kolektorLewatBatas . ' kolektor lewat batas kas' : 'Semua dalam batas aman'"
            :variant="$kolektorLewatBatas > 0 ? 'error' : 'default'"
            href="{{ route('admin.kas-kolektor.index') }}" />

        <x-admin.kpi-card
            label="Perlu review"
            :value="number_format($perluReview, 0, ',', '.')"
            sub="Kepesertaan paket bermasalah"
            :badge="$perluReview > 0 ? 'Tinjau' : null"
            :variant="$perluReview > 0 ? 'warn' : 'default'"
            href="{{ route('admin.bermasalah.index') }}" />
    </div>

    {{-- Strip Metrik Operasional Ringkas (Tanpa Memenuhi Layar) --}}
    <div class="rounded-[12px] border border-hairline bg-surface px-4 py-2.5 flex flex-wrap items-center justify-between gap-x-6 gap-y-2 text-xs">
        <div class="flex flex-wrap items-center gap-x-5 gap-y-1.5">
            <a href="{{ route('admin.nasabah.index') }}" wire:navigate class="inline-flex items-center gap-1.5 text-mute hover:text-ink transition-colors">
                <span>Nasabah</span>
                <strong class="font-semibold text-ink tabular-nums">{{ number_format($totalNasabah, 0, ',', '.') }}</strong>
                <span class="text-subtle">({{ $nasabahMingguIni > 0 ? '+' . $nasabahMingguIni . ' minggu ini' : 'aktif' }})</span>
            </a>
            <span class="hidden sm:inline text-hairline" aria-hidden="true">|</span>
            <a href="{{ route('admin.nasabah.index') }}" wire:navigate class="inline-flex items-center gap-1.5 text-mute hover:text-ink transition-colors">
                <span>Nasabah Offline</span>
                <strong class="font-semibold text-ink tabular-nums">{{ number_format($nasabahOffline, 0, ',', '.') }}</strong>
            </a>
            <span class="hidden sm:inline text-hairline" aria-hidden="true">|</span>
            <a href="{{ route('admin.kolektor.index') }}" wire:navigate class="inline-flex items-center gap-1.5 text-mute hover:text-ink transition-colors">
                <span>Kolektor Aktif</span>
                <strong class="font-semibold text-ink tabular-nums">{{ number_format($totalKolektor, 0, ',', '.') }}</strong>
            </a>
            <span class="hidden sm:inline text-hairline" aria-hidden="true">|</span>
            <a href="{{ route('admin.komisi.index') }}" wire:navigate class="inline-flex items-center gap-1.5 text-mute hover:text-ink transition-colors">
                <span>Total Komisi</span>
                <strong class="font-semibold text-ink tabular-nums">Rp {{ number_format($totalKomisi, 0, ',', '.') }}</strong>
            </a>
        </div>

        <a href="{{ route('admin.kas-kolektor.index') }}" wire:navigate class="inline-flex items-center gap-1.5 text-mute hover:text-ink transition-colors">
            <span>Kolektor Lewat Batas:</span>
            <strong class="font-semibold tabular-nums {{ $kolektorLewatBatas > 0 ? 'text-danger' : 'text-ink' }}">{{ number_format($kolektorLewatBatas, 0, ',', '.') }}</strong>
        </a>
    </div>

    {{-- Baris 1: Tren Setoran & Komposisi Produk --}}
    <div class="grid grid-cols-1 min-[900px]:grid-cols-[1.6fr_1fr] gap-4">
        {{-- Tren Setoran --}}
        <div class="rounded-[14px] border border-hairline bg-surface p-5 flex flex-col justify-between">
            <div class="mb-4 flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="text-base font-semibold text-ink">Tren Setoran</h2>
                    @if($hasTrenData)
                        <p class="mt-0.5 text-xs text-mute tabular-nums">
                            Total <span class="font-semibold text-ink">Rp {{ number_format($totalTren30Hari, 0, ',', '.') }}</span>
                            &middot; Rata-rata Rp {{ number_format($rataHarian30Hari, 0, ',', '.') }}/hari
                        </p>
                    @endif
                </div>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-surface-2 text-mute border border-hairline shrink-0">30 hari terakhir</span>
            </div>

            @if($hasTrenData)
                <div>
                    <div class="bars flex items-end gap-1 h-[144px] pt-3 border-b border-hairline overflow-hidden" role="img" aria-label="{{ $ariaTrenSetoran }}">
                        @foreach($trenSetoran as $i => $item)
                            @php
                                $heightPct = $maxSaldo > 0 ? max(3, round(($item['nominal'] / $maxSaldo) * 100)) : 3;
                                $isToday = $i === ($trenSetoran->count() - 1);
                            @endphp
                            <div class="flex-1 rounded-t-[4px] transition-colors duration-150 {{ $isToday ? 'bg-primary' : 'bg-primary/25 hover:bg-primary/60' }}"
                                 style="height: {{ $heightPct }}%; min-height: 4px;"
                                 title="{{ $item['tanggal'] }}: Rp {{ number_format($item['nominal'], 0, ',', '.') }}"></div>
                        @endforeach
                    </div>
                    <div class="mt-2 flex items-center justify-between text-xs text-mute tabular-nums">
                        <span>{{ $trenSetoran->first()['tanggal'] }}</span>
                        <span>Hari ini ({{ $trenSetoran->last()['tanggal'] }})</span>
                    </div>
                </div>
            @else
                <x-admin.empty-state
                    title="Belum ada data setoran"
                    description="Grafik akan muncul setelah ada transaksi setoran pertama." />
            @endif
        </div>

        {{-- Komposisi Produk --}}
        <div class="rounded-[14px] border border-hairline bg-surface p-5 flex flex-col justify-between">
            <div class="mb-4 flex items-center justify-between gap-2">
                <h2 class="text-base font-semibold text-ink">Komposisi Produk</h2>
                <span class="text-xs font-medium text-mute">Total saldo aktif</span>
            </div>

            @if($totalAll > 0)
                <div class="flex flex-col sm:flex-row min-[900px]:flex-col xl:flex-row items-center gap-5 my-auto">
                    <div class="relative shrink-0">
                        <svg viewBox="0 0 36 36" class="h-[132px] w-[132px] rounded-full block" role="img" aria-label="{{ $ariaKomposisi }}">
                            <circle cx="18" cy="18" r="14" fill="none" stroke="currentColor" class="text-accent" stroke-width="3.8" />
                            <circle cx="18" cy="18" r="14" fill="none" stroke="currentColor" class="text-tile-teal-fg" stroke-width="3.8"
                                    stroke-dasharray="{{ $dashPaket }} 88"
                                    transform="rotate(-90 18 18)" />
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-center pointer-events-none">
                            <span class="text-xs text-mute">Paket</span>
                            <span class="text-base font-semibold text-ink tabular-nums">{{ $persenPaket }}%</span>
                        </div>
                    </div>

                    <div class="w-full space-y-3">
                        <div class="flex items-center justify-between gap-2 pb-2.5 border-b border-hairline">
                            <span class="inline-flex items-center gap-2 text-xs font-medium text-body">
                                <i class="inline-block size-2.5 rounded-full bg-tile-teal-fg shrink-0" aria-hidden="true"></i>
                                Paket ({{ $persenPaket }}%)
                            </span>
                            <span class="text-xs font-semibold text-ink tabular-nums">
                                Rp {{ number_format((float) $totalPaket, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex items-center gap-2 text-xs font-medium text-body">
                                <i class="inline-block size-2.5 rounded-full bg-accent shrink-0" aria-hidden="true"></i>
                                Bebas ({{ $persenBebas }}%)
                            </span>
                            <span class="text-xs font-semibold text-ink tabular-nums">
                                Rp {{ number_format((float) $totalBebas, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>
            @else
                <x-admin.empty-state
                    title="Belum ada produk aktif"
                    description="Komposisi akan muncul setelah nasabah memiliki tabungan." />
            @endif
        </div>
    </div>

    {{-- Baris 2: Transaksi Terbaru & Kolektor Teratas --}}
    <div class="grid grid-cols-1 min-[900px]:grid-cols-[1.6fr_1fr] gap-4">
        {{-- Tabel Transaksi Terbaru --}}
        <div class="rounded-[14px] border border-hairline bg-surface overflow-hidden">
            <div class="px-5 py-4 flex items-center justify-between gap-3 border-b border-hairline">
                <h2 class="text-base font-semibold text-ink">Transaksi Terbaru</h2>
                <a href="{{ route('admin.monitoring-setoran.index') }}" wire:navigate
                   class="text-xs font-semibold text-primary hover:underline whitespace-nowrap">
                    Lihat semua &rarr;
                </a>
            </div>
            @if($transaksiTerbaru->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm border-collapse">
                        <thead>
                            <tr class="bg-surface-2 text-xs uppercase tracking-[0.04em] text-mute font-medium">
                                <th class="px-4 py-2.5">Nasabah</th>
                                <th class="px-4 py-2.5">Produk</th>
                                <th class="px-4 py-2.5 text-right">Nominal</th>
                                <th class="px-4 py-2.5">Tanggal</th>
                                <th class="px-4 py-2.5 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transaksiTerbaru as $trx)
                                <tr class="hover:bg-surface-2/60 transition text-ink">
                                    <td class="whitespace-nowrap px-4 py-3 border-t border-hairline font-medium">{{ $trx->nasabah_name }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 border-t border-hairline text-mute">{{ $trx->produk_name ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 border-t border-hairline text-right tabular-nums text-sm font-semibold">Rp {{ number_format($trx->nominal, 0, ',', '.') }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 border-t border-hairline text-mute text-xs tabular-nums">{{ \Carbon\Carbon::parse($trx->tanggal_transaksi)->format('d M') }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 border-t border-hairline text-right">
                                        <x-admin.status-chip domain="setoran" :status="$trx->status ?? 'tercatat'" />
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-4">
                    <x-admin.empty-state
                        title="Belum ada transaksi"
                        description="Data transaksi akan muncul setelah ada setoran dari nasabah." />
                </div>
            @endif
        </div>

        {{-- Kolektor Teratas --}}
        <div class="rounded-[14px] border border-hairline bg-surface overflow-hidden">
            <div class="px-5 py-4 flex items-center justify-between gap-3 border-b border-hairline">
                <div>
                    <h2 class="text-base font-semibold text-ink">Kolektor Teratas</h2>
                    <p class="text-xs text-mute">30 hari terakhir</p>
                </div>
                <a href="{{ route('admin.kolektor.index') }}" wire:navigate
                   class="text-xs font-semibold text-primary hover:underline whitespace-nowrap">
                    Kelola &rarr;
                </a>
            </div>
            @if($kolektorTeratas->isNotEmpty())
                <div class="divide-y divide-hairline">
                    @foreach($kolektorTeratas as $i => $k)
                        @php
                            $rasioKolektor = min(100, max(6, round(((float) $k->total_nominal / $maxKolektorNominal) * 100)));
                        @endphp
                        <div class="px-5 py-3.5 hover:bg-surface-2/60 transition">
                            <div class="flex items-center gap-3">
                                <span class="size-8 rounded-full bg-primary-soft text-on-primary-soft flex items-center justify-center font-semibold text-xs shrink-0 tabular-nums">
                                    {{ $i + 1 }}
                                </span>
                                <div class="min-w-0 flex-1">
                                    <b class="truncate text-sm font-semibold text-ink block leading-tight">{{ $k->name }}</b>
                                    <span class="block text-xs text-mute mt-0.5 tabular-nums">{{ $k->jumlah_setoran }} transaksi</span>
                                </div>
                                <b class="whitespace-nowrap tabular-nums text-sm font-semibold text-ink">
                                    Rp {{ number_format($k->total_nominal, 0, ',', '.') }}
                                </b>
                            </div>
                            <div class="mt-2.5 ml-11 h-1.5 rounded-full bg-surface-2 overflow-hidden">
                                <div class="h-full rounded-full bg-accent" style="width: {{ $rasioKolektor }}%;"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-4">
                    <x-admin.empty-state
                        title="Belum ada data kolektor"
                        description="Peringkat kolektor akan muncul setelah ada aktivitas setoran." />
                </div>
            @endif
        </div>
    </div>
</div>

