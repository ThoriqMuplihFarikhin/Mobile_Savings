<div class="space-y-5" data-portal="admin">
    <style>
        @page { margin: 14mm; }
        @media print {
            body * { visibility: hidden !important; }
            .laporan-cetak, .laporan-cetak * { visibility: visible !important; }
            .laporan-cetak { position: absolute; left: 0; top: 0; width: 100%; }
        }
    </style>

    <div class="laporan-cetak space-y-5">
        {{-- Header Khusus Cetak --}}
        <div class="mb-4 hidden print:block">
            <h2 class="text-lg font-semibold text-ink">Laporan Komisi</h2>
            <p class="text-sm text-body">
                Periode {{ $dariTanggal ? \Illuminate\Support\Carbon::parse($dariTanggal)->format('d/m/Y') : 'awal' }} - {{ $sampaiTanggal ? \Illuminate\Support\Carbon::parse($sampaiTanggal)->format('d/m/Y') : 'akhir' }}
                &middot; Dasar tanggal: {{ $dasarTanggal === 'waktu_pencairan' ? 'Pencairan' : 'Approval' }}
                &middot; Status: {{ $status !== '' ? $status : 'approved & selesai' }}
            </p>
        </div>

        {{-- Header Halaman --}}
        <div class="print:hidden">
            <x-admin.page-header
                breadcrumb="Keuangan"
                title="Laporan Komisi"
                subtitle="Rincian komisi dari penarikan yang sudah disetujui dan dicairkan."
            >
                <x-slot:actions>
                    <a
                        href="{{ route('admin.penarikan.index') }}"
                        wire:navigate
                        class="min-h-11 md:min-h-0 h-[38px] inline-flex items-center justify-center rounded-[10px] border border-hairline bg-surface px-3.5 text-xs font-semibold text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors"
                    >
                        Approval Penarikan
                    </a>
                    <a
                        href="{{ route('admin.laporan.index') }}"
                        wire:navigate
                        class="min-h-11 md:min-h-0 h-[38px] inline-flex items-center justify-center rounded-[10px] border border-hairline bg-surface px-3.5 text-xs font-semibold text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors"
                    >
                        Laporan Keuangan
                    </a>
                </x-slot:actions>
            </x-admin.page-header>
        </div>

        {{-- Toolbar Filter --}}
        <div class="print:hidden overflow-hidden rounded-[14px] border border-hairline bg-surface p-3.5 space-y-3 transition-colors">
            {{-- Baris 1: Segmen Produk, Status, & Lokasi --}}
            <div class="flex flex-wrap items-center justify-between gap-2.5">
                <div class="flex flex-wrap items-center gap-2">
                    {{-- Segmen 1: Produk --}}
                    <x-admin.segment aria-label="Filter produk komisi">
                        <button
                            type="button"
                            wire:click="$set('produkId', '')"
                            @class([
                                'h-7 rounded-[7px] px-3 text-xs font-medium transition cursor-pointer select-none whitespace-nowrap',
                                'bg-surface font-semibold text-ink shadow-xs' => $produkId === '',
                                'text-mute hover:text-ink' => $produkId !== '',
                            ])
                        >
                            Semua Produk
                        </button>
                        @foreach ($produkList as $produk)
                            <button
                                type="button"
                                wire:click="$set('produkId', '{{ $produk->id }}')"
                                @class([
                                    'h-7 rounded-[7px] px-3 text-xs font-medium transition cursor-pointer select-none whitespace-nowrap',
                                    'bg-surface font-semibold text-ink shadow-xs' => (string) $produkId === (string) $produk->id,
                                    'text-mute hover:text-ink' => (string) $produkId !== (string) $produk->id,
                                ])
                            >
                                {{ $produk->nama }}
                            </button>
                        @endforeach
                    </x-admin.segment>

                    {{-- Segmen 2: Status --}}
                    <x-admin.segment aria-label="Filter status penarikan">
                        <button
                            type="button"
                            wire:click="$set('status', '')"
                            @class([
                                'h-7 rounded-[7px] px-3 text-xs font-medium transition cursor-pointer select-none whitespace-nowrap',
                                'bg-surface font-semibold text-ink shadow-xs' => $status === '',
                                'text-mute hover:text-ink' => $status !== '',
                            ])
                        >
                            Semua Status
                        </button>
                        <button
                            type="button"
                            wire:click="$set('status', 'approved')"
                            @class([
                                'h-7 rounded-[7px] px-3 text-xs font-medium transition cursor-pointer select-none whitespace-nowrap',
                                'bg-surface font-semibold text-ink shadow-xs' => $status === 'approved',
                                'text-mute hover:text-ink' => $status !== 'approved',
                            ])
                        >
                            Approved
                        </button>
                        <button
                            type="button"
                            wire:click="$set('status', 'selesai')"
                            @class([
                                'h-7 rounded-[7px] px-3 text-xs font-medium transition cursor-pointer select-none whitespace-nowrap',
                                'bg-surface font-semibold text-ink shadow-xs' => $status === 'selesai',
                                'text-mute hover:text-ink' => $status !== 'selesai',
                            ])
                        >
                            Selesai
                        </button>
                    </x-admin.segment>

                    {{-- Segmen 3: Lokasi --}}
                    <x-admin.segment aria-label="Filter lokasi pengambilan">
                        <button
                            type="button"
                            wire:click="$set('lokasiPengambilan', '')"
                            @class([
                                'h-7 rounded-[7px] px-3 text-xs font-medium transition cursor-pointer select-none whitespace-nowrap',
                                'bg-surface font-semibold text-ink shadow-xs' => $lokasiPengambilan === '',
                                'text-mute hover:text-ink' => $lokasiPengambilan !== '',
                            ])
                        >
                            Semua Lokasi
                        </button>
                        <button
                            type="button"
                            wire:click="$set('lokasiPengambilan', 'kantor')"
                            @class([
                                'h-7 rounded-[7px] px-3 text-xs font-medium transition cursor-pointer select-none whitespace-nowrap',
                                'bg-surface font-semibold text-ink shadow-xs' => $lokasiPengambilan === 'kantor',
                                'text-mute hover:text-ink' => $lokasiPengambilan !== 'kantor',
                            ])
                        >
                            Kantor
                        </button>
                        <button
                            type="button"
                            wire:click="$set('lokasiPengambilan', 'rumah_kolektor')"
                            @class([
                                'h-7 rounded-[7px] px-3 text-xs font-medium transition cursor-pointer select-none whitespace-nowrap',
                                'bg-surface font-semibold text-ink shadow-xs' => $lokasiPengambilan === 'rumah_kolektor',
                                'text-mute hover:text-ink' => $lokasiPengambilan !== 'rumah_kolektor',
                            ])
                        >
                            Rumah Kolektor
                        </button>
                    </x-admin.segment>
                </div>

                <button
                    type="button"
                    wire:click="resetFilter"
                    class="h-8 inline-flex items-center justify-center rounded-[8px] border border-hairline bg-surface px-3 text-xs font-medium text-mute hover:text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors cursor-pointer"
                >
                    Reset filter
                </button>
            </div>

            {{-- Baris 2: Periode Tanggal, Kolektor, Dasar Tanggal & Aksi Ekspor --}}
            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-hairline pt-3 text-xs">
                <div data-test="baris-tanggal-filter" class="flex flex-wrap items-center gap-2">
                    <div class="flex items-center gap-1.5 text-mute font-medium">
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span>Periode</span>
                    </div>

                    <div class="w-36">
                        <x-ui.tanggal
                            wire:model.live="dariTanggal"
                            placeholder="Dari tanggal"
                            aria-label="Dari tanggal"
                            class="h-[36px] w-full rounded-[10px] border border-hairline bg-surface-2 px-2.5 pr-8 text-xs font-medium text-ink focus:border-ink focus:bg-surface focus:outline-none focus:ring-1 focus:ring-accent cursor-pointer"
                        />
                    </div>
                    <span class="text-xs font-medium text-mute">&ndash;</span>
                    <div class="w-36">
                        <x-ui.tanggal
                            wire:model.live="sampaiTanggal"
                            :min="$dariTanggal"
                            placeholder="Sampai tanggal"
                            aria-label="Sampai tanggal"
                            class="h-[36px] w-full rounded-[10px] border border-hairline bg-surface-2 px-2.5 pr-8 text-xs font-medium text-ink focus:border-ink focus:bg-surface focus:outline-none focus:ring-1 focus:ring-accent cursor-pointer"
                        />
                    </div>

                    <select
                        wire:model.live="kolektorId"
                        aria-label="Filter kolektor"
                        class="h-[36px] rounded-[10px] border border-hairline bg-surface-2 px-3 text-xs font-medium text-ink focus:border-ink focus:bg-surface focus:outline-none focus:ring-1 focus:ring-accent transition-colors cursor-pointer"
                    >
                        <option value="">Semua Kolektor</option>
                        @foreach ($kolektorList as $kolektor)
                            <option value="{{ $kolektor->id }}">{{ $kolektor->name }}</option>
                        @endforeach
                    </select>

                    <select
                        wire:model.live="dasarTanggal"
                        aria-label="Dasar tanggal periode"
                        title="Dasar tanggal penentuan periode"
                        class="h-[36px] rounded-[10px] border border-hairline bg-surface-2 px-3 text-xs font-medium text-ink focus:border-ink focus:bg-surface focus:outline-none focus:ring-1 focus:ring-accent transition-colors cursor-pointer"
                    >
                        <option value="waktu_approval">Dasar: Tanggal Approval</option>
                        <option value="waktu_pencairan">Dasar: Tanggal Pencairan</option>
                    </select>
                </div>

                <div data-test="baris-aksi-filter" class="flex flex-wrap items-center gap-2">
                    <button
                        type="button"
                        x-on:click="window.print()"
                        class="min-h-11 md:min-h-0 h-[36px] inline-flex items-center gap-1.5 rounded-[10px] border border-hairline bg-surface px-3.5 text-xs font-semibold text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors cursor-pointer"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-3.5 text-mute" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                        </svg>
                        <span>Cetak</span>
                    </button>
                    <button
                        type="button"
                        wire:click="exportCsv"
                        class="min-h-11 md:min-h-0 h-[36px] inline-flex items-center gap-1.5 rounded-[10px] bg-accent px-4 text-xs font-semibold text-accent-foreground hover:opacity-90 active:scale-[0.98] transition cursor-pointer"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        <span>Unduh CSV</span>
                    </button>
                </div>
            </div>
        </div>

        {{-- Strip KPI --}}
        <x-admin.kpi-grid cols="3">
            <x-admin.kpi-card
                label="Total Komisi"
                :value="'Rp ' . number_format($totalKomisi, 0, ',', '.')"
                :sub="'Dari ' . number_format($totalTransaksi, 0, ',', '.') . ' transaksi pada periode'"
            />
            <x-admin.kpi-card
                label="Total Nominal Penarikan"
                :value="'Rp ' . number_format($totalNominalPenarikan, 0, ',', '.')"
                sub="Dasar pengenaan komisi sistem"
            />
            <x-admin.kpi-card
                label="Rata-rata Komisi/Transaksi"
                :value="'Rp ' . ($totalTransaksi > 0 ? number_format($totalKomisi / $totalTransaksi, 0, ',', '.') : '0')"
                sub="Rata-rata per penarikan disetujui"
            />
        </x-admin.kpi-grid>

        {{-- Ringkasan 2 Kolom: Komisi per Produk & Komisi per Bulan --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            {{-- Komisi per Produk --}}
            <section class="overflow-hidden rounded-[14px] border border-hairline bg-surface transition-colors">
                <div class="flex items-center justify-between border-b border-hairline px-4 py-3 bg-surface">
                    <h2 class="text-sm font-semibold text-ink">Komisi per Produk</h2>
                    <span class="text-xs text-mute tabular-nums">{{ $komisiPerProduk->count() }} produk</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm border-collapse">
                        <thead>
                            <tr class="bg-surface-2 text-mute border-b border-hairline">
                                <th class="px-4 py-2.5 text-xs font-medium">Produk</th>
                                <th class="px-4 py-2.5 text-center text-xs font-medium">Transaksi</th>
                                <th class="px-4 py-2.5 text-right text-xs font-medium">Total Komisi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-hairline">
                            @forelse ($komisiPerProduk as $item)
                                <tr class="hover:bg-surface-2/40 transition-colors">
                                    <td class="px-4 py-3 text-sm font-medium text-ink">{{ $item->nama }}</td>
                                    <td class="px-4 py-3 text-center text-xs text-body tabular-nums">{{ number_format((int) ($item->jumlah_transaksi ?? 0), 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 text-right text-sm font-semibold tabular-nums text-ink">
                                        Rp {{ number_format((float) $item->total_komisi, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="p-0">
                                        <x-admin.empty-state
                                            title="Belum ada komisi pada periode ini"
                                            description="Ubah rentang tanggal atau filter produk untuk melihat data."
                                        />
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- Komisi per Bulan --}}
            <section class="overflow-hidden rounded-[14px] border border-hairline bg-surface transition-colors">
                <div class="flex items-center justify-between border-b border-hairline px-4 py-3 bg-surface">
                    <h2 class="text-sm font-semibold text-ink">Komisi per Bulan</h2>
                    <span class="text-xs text-mute tabular-nums">{{ $rekapBulan->count() }} bulan</span>
                </div>

                {{-- Desktop --}}
                <div class="overflow-x-auto">
                    <table class="hidden md:table w-full text-left text-sm border-collapse">
                        <thead>
                            <tr class="bg-surface-2 text-mute border-b border-hairline">
                                <th class="px-4 py-2.5 text-xs font-medium">Bulan</th>
                                <th class="px-4 py-2.5 text-center text-xs font-medium">Transaksi</th>
                                <th class="px-4 py-2.5 text-right text-xs font-medium">Total Komisi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-hairline">
                            @forelse ($rekapBulan as $item)
                                @php
                                    $namaBulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                                    [$tahun, $bulan] = explode('-', $item->bulan);
                                    $labelBulan = $namaBulan[(int) $bulan - 1] . ' ' . $tahun;
                                @endphp
                                <tr class="hover:bg-surface-2/40 transition-colors">
                                    <td class="px-4 py-3 text-sm font-medium text-ink">{{ $labelBulan }}</td>
                                    <td class="px-4 py-3 text-center text-xs tabular-nums text-body">{{ number_format((int) $item->jumlah_transaksi, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 text-right text-sm font-semibold tabular-nums text-ink">
                                        Rp {{ number_format((float) $item->total_komisi, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="p-0">
                                        <x-admin.empty-state
                                            title="Belum ada komisi pada periode ini"
                                            description="Belum ada transaksi ber-komisi pada bulan terpilih."
                                        />
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Mobile --}}
                <div data-test="kartu-komisi-bulan" class="divide-y divide-hairline md:hidden">
                    @forelse ($rekapBulan as $item)
                        @php
                            $namaBulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                            [$tahun, $bulan] = explode('-', $item->bulan);
                            $labelBulan = $namaBulan[(int) $bulan - 1] . ' ' . $tahun;
                        @endphp
                        <div class="flex items-center justify-between gap-3 px-4 py-3">
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-ink">{{ $labelBulan }}</p>
                                <p class="text-xs text-mute tabular-nums">{{ $item->jumlah_transaksi }} transaksi</p>
                            </div>
                            <span class="tabular-nums text-sm font-semibold text-ink">
                                Rp {{ number_format((float) $item->total_komisi, 0, ',', '.') }}
                            </span>
                        </div>
                    @empty
                        <x-admin.empty-state
                            title="Belum ada komisi pada periode ini"
                            description="Belum ada transaksi ber-komisi pada bulan terpilih."
                        />
                    @endforelse
                </div>
            </section>
        </div>

        {{-- Riwayat Transaksi Komisi --}}
        <section class="overflow-hidden rounded-[14px] border border-hairline bg-surface transition-colors">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-hairline px-4 py-3.5 bg-surface">
                <div>
                    <h2 class="text-sm font-semibold text-ink">Riwayat Transaksi</h2>
                    <p class="text-xs text-mute mt-0.5">Daftar penarikan yang menyumbang komisi sistem sesuai filter aktif.</p>
                </div>
                <span class="text-xs text-mute tabular-nums">{{ number_format($riwayat->total(), 0, ',', '.') }} transaksi</span>
            </div>

            {{-- Desktop --}}
            <div class="overflow-x-auto">
                <table class="hidden md:table w-full text-left text-sm border-collapse">
                    <thead>
                        <tr class="bg-surface-2 text-mute border-b border-hairline">
                            <th class="px-4 py-2.5 text-xs font-medium">Tanggal</th>
                            <th class="px-4 py-2.5 text-xs font-medium">Nasabah</th>
                            <th class="px-4 py-2.5 text-xs font-medium">Produk</th>
                            <th class="px-4 py-2.5 text-right text-xs font-medium">Penarikan</th>
                            <th class="px-4 py-2.5 text-right text-xs font-medium">Komisi</th>
                            <th class="px-4 py-2.5 text-center text-xs font-medium">Status</th>
                            <th class="px-4 py-2.5 text-xs font-medium">Disetujui Oleh</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-hairline">
                        @forelse ($riwayat as $item)
                            <tr class="hover:bg-surface-2/40 transition-colors">
                                <td class="px-4 py-3 text-xs text-mute whitespace-nowrap tabular-nums">
                                    {{ $item->waktu_approval ? \Carbon\Carbon::parse($item->waktu_approval)->translatedFormat('d M Y') : '-' }}
                                </td>
                                <td class="px-4 py-3 text-sm font-medium text-ink whitespace-nowrap">
                                    {{ $item->nasabah->name ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-xs text-body whitespace-nowrap">
                                    {{ $item->produk->nama ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-right text-xs text-body tabular-nums whitespace-nowrap">
                                    Rp {{ number_format((float) $item->nominal_diminta, 0, ',', '.') }}
                                    @if ((float) ($item->persen_komisi_terpakai ?? 0) > 0)
                                        <span class="text-mute">({{ rtrim(rtrim(number_format((float) $item->persen_komisi_terpakai, 2, ',', '.'), '0'), ',') }}%)</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right text-sm font-semibold tabular-nums text-ink whitespace-nowrap">
                                    Rp {{ number_format((float) $item->nominal_komisi, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-center whitespace-nowrap">
                                    <x-admin.status-chip domain="penarikan" :status="$item->status" />
                                </td>
                                <td class="px-4 py-3 text-xs text-mute whitespace-nowrap">
                                    {{ $item->disetujuiOleh->name ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-0">
                                    <x-admin.empty-state
                                        title="Tidak ada data komisi pada periode ini"
                                        description="Sesuaikan filter produk, status, lokasi, atau rentang tanggal."
                                    />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile --}}
            <div data-test="kartu-riwayat-komisi" class="divide-y divide-hairline md:hidden">
                @forelse ($riwayat as $item)
                    <div class="p-4 space-y-2.5">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-ink truncate">{{ $item->nasabah->name ?? '-' }}</p>
                                <p class="text-xs text-mute mt-0.5 tabular-nums">
                                    {{ $item->waktu_approval ? \Carbon\Carbon::parse($item->waktu_approval)->translatedFormat('d M Y') : '-' }} &middot; {{ $item->produk->nama ?? '-' }}
                                </p>
                            </div>
                            <x-admin.status-chip domain="penarikan" :status="$item->status" />
                        </div>

                        <div class="flex items-center justify-between gap-2 rounded-[10px] border border-hairline bg-surface-2/60 px-3 py-2 text-xs">
                            <div>
                                <span class="block text-mute">Komisi</span>
                                <span class="font-semibold tabular-nums text-sm text-ink">
                                    Rp {{ number_format((float) $item->nominal_komisi, 0, ',', '.') }}
                                </span>
                            </div>
                            <div class="text-right">
                                <span class="block text-mute">Penarikan</span>
                                <span class="font-medium tabular-nums text-body">
                                    Rp {{ number_format((float) $item->nominal_diminta, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        <div class="flex items-center justify-between text-xs text-mute">
                            <span>Disetujui oleh</span>
                            <span class="font-medium text-ink">{{ $item->disetujuiOleh->name ?? '-' }}</span>
                        </div>
                    </div>
                @empty
                    <x-admin.empty-state
                        title="Tidak ada data komisi pada periode ini"
                        description="Sesuaikan filter produk, status, lokasi, atau rentang tanggal."
                    />
                @endforelse
            </div>

            {{-- Footer & Paginasi --}}
            <div class="border-t border-hairline px-4 py-2.5 text-xs text-mute flex flex-wrap items-center justify-between gap-2 bg-surface">
                <span class="tabular-nums">Menampilkan {{ $riwayat->count() }} dari {{ $riwayat->total() }} data</span>
                @if ($riwayat->hasPages())
                    <div>{{ $riwayat->links() }}</div>
                @else
                    <span>Halaman 1 dari 1</span>
                @endif
            </div>
        </section>
    </div>
</div>
