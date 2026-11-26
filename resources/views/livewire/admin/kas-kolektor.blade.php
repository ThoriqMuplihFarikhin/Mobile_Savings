<div class="space-y-5" data-portal="admin">
    {{-- Header Halaman --}}
    <x-admin.page-header
        breadcrumb="Keuangan"
        title="Kas di Tangan Kolektor"
        subtitle="Pantau uang tunai yang belum disetorkan kolektor ke kantor."
    >
        <x-slot:actions>
            <button
                type="button"
                wire:click="refreshData"
                wire:loading.attr="disabled"
                class="min-h-11 md:min-h-0 h-[38px] inline-flex items-center justify-center gap-1.5 rounded-[10px] border border-hairline bg-surface px-3.5 text-xs font-semibold text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors cursor-pointer disabled:opacity-60"
            >
                <svg class="size-3.5 text-mute" wire:loading.class="animate-spin" wire:target="refreshData" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                <span wire:loading.remove wire:target="refreshData">Perbarui Data</span>
                <span wire:loading wire:target="refreshData">Memuat...</span>
            </button>
            <a
                href="{{ route('admin.pengaturan.index') }}"
                wire:navigate
                class="min-h-11 md:min-h-0 h-[38px] inline-flex items-center justify-center rounded-[10px] border border-hairline bg-surface px-3.5 text-xs font-semibold text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors"
            >
                Atur Batas Kas
            </a>
            <a
                href="{{ route('admin.rekonsiliasi.index') }}"
                wire:navigate
                class="min-h-11 md:min-h-0 h-[38px] inline-flex items-center justify-center rounded-[10px] bg-accent px-4 text-xs font-semibold text-accent-foreground hover:opacity-90 active:scale-[0.98] transition"
            >
                Rekonsiliasi Kas
            </a>
        </x-slot:actions>
    </x-admin.page-header>

    {{-- Strip KPI --}}
    @php
        $batasKasNominal = (int) \App\Models\AdminSetting::get('batas_kas_kolektor', '0');
        $batasKasHari = (int) \App\Models\AdminSetting::get('batas_hari_kas', '0');
    @endphp
    <x-admin.kpi-grid cols="3">
        <x-admin.kpi-card
            label="Total kas di lapangan"
            :value="'Rp ' . number_format($totalKas, 0, ',', '.')"
            sub="Akumulasi kas bersih belum disetor"
        />
        <x-admin.kpi-card
            label="Kolektor melewati batas"
            :value="$jumlahLewatBatas"
            :badge="$jumlahLewatBatas > 0 ? 'Perlu tindakan' : null"
            :variant="$jumlahLewatBatas > 0 ? 'error' : 'default'"
            sub="Melebihi batas nominal atau hari"
        />
        <x-admin.kpi-card
            label="Batas kas / hari"
            :value="'Rp ' . number_format($batasKasNominal, 0, ',', '.') . ' / ' . $batasKasHari . ' hari'"
            sub="Ambang batas pengawasan aktif"
        />
    </x-admin.kpi-grid>

    {{-- Kontainer Tabel Daftar Kas Kolektor --}}
    <div class="overflow-hidden rounded-[14px] border border-hairline bg-surface transition-colors">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-hairline px-4 py-3.5 bg-surface">
            <div>
                <h2 class="text-sm font-semibold text-ink">Daftar Kas per Kolektor</h2>
                <p class="text-xs text-mute mt-0.5">Ringkasan kas bersih dari setoran masuk dikurangi penarikan tunai kolektor.</p>
            </div>
            <span class="hidden sm:inline-block text-xs text-mute">Klik baris untuk rincian transaksi</span>
        </div>

        {{-- Tabel Desktop (>= md) --}}
        <div class="overflow-x-auto">
            <table class="hidden md:table w-full text-left text-sm border-collapse">
                <thead>
                    <tr class="bg-surface-2 text-mute border-b border-hairline">
                        <th class="px-4 py-2.5 text-xs font-medium">Kolektor</th>
                        <th class="px-4 py-2.5 text-right text-xs font-medium">Setoran Masuk</th>
                        <th class="px-4 py-2.5 text-right text-xs font-medium">Penarikan Tunai</th>
                        <th class="px-4 py-2.5 text-right text-xs font-medium">Kas di Tangan</th>
                        <th class="px-4 py-2.5 text-right text-xs font-medium">Akumulasi Selisih</th>
                        <th class="px-4 py-2.5 text-center text-xs font-medium">Status</th>
                        <th class="px-4 py-2.5 text-right text-xs font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-hairline">
                    @forelse ($daftarKas as $baris)
                        <tr
                            wire:key="kas-row-{{ $baris['kolektor_id'] }}"
                            wire:click="bukaDetail({{ $baris['kolektor_id'] }})"
                            @class([
                                'cursor-pointer transition-colors hover:bg-surface-2/40',
                                'bg-danger-soft/20' => $baris['terkunci'],
                                'bg-warning-soft/15' => !$baris['terkunci'] && $baris['lewat_batas'],
                            ])
                            title="Klik untuk melihat rincian kas"
                        >
                            {{-- Kolektor & Aktivitas --}}
                            <td class="px-4 py-3">
                                <div class="text-sm font-medium text-ink">{{ $baris['nama'] }}</div>
                                <div class="mt-0.5 flex flex-wrap items-center gap-x-2 gap-y-0.5 text-xs text-mute tabular-nums">
                                    <span>{{ $baris['jumlah_transaksi'] }} transaksi</span>
                                    @if ($baris['pengajuan_pending'] > 0)
                                        <span class="rounded-full bg-warning-soft px-2 py-0.5 text-[11px] font-medium text-warning-deep">
                                            {{ $baris['pengajuan_pending'] }} pengajuan pending
                                        </span>
                                    @endif
                                </div>
                            </td>

                            {{-- Setoran Masuk --}}
                            <td class="whitespace-nowrap px-4 py-3 text-right text-sm text-body tabular-nums">
                                Rp {{ number_format($baris['total_belum_disetor'], 0, ',', '.') }}
                            </td>

                            {{-- Penarikan Tunai --}}
                            <td class="whitespace-nowrap px-4 py-3 text-right text-sm text-body tabular-nums">
                                Rp {{ number_format($baris['penarikan_tunai'], 0, ',', '.') }}
                            </td>

                            {{-- Kas di Tangan & Umur Tertua --}}
                            <td class="whitespace-nowrap px-4 py-3 text-right tabular-nums">
                                <div class="text-sm font-semibold text-ink">
                                    Rp {{ number_format($baris['kas_di_tangan'], 0, ',', '.') }}
                                </div>
                                <div class="mt-0.5 text-xs text-mute">
                                    {{ $baris['umur_terlama_hari'] > 0 ? 'Umur ' . $baris['umur_terlama_hari'] . ' hari' : 'Belum ada setoran' }}
                                </div>
                            </td>

                            {{-- Akumulasi Selisih --}}
                            <td class="whitespace-nowrap px-4 py-3 text-right text-sm font-medium tabular-nums">
                                @if ($baris['selisih_kumulatif'] != 0)
                                    @if ($baris['selisih_kumulatif'] > 0)
                                        <span class="text-warning-deep">+Rp {{ number_format($baris['selisih_kumulatif'], 0, ',', '.') }}</span>
                                    @else
                                        <span class="text-danger">Rp -{{ number_format(abs($baris['selisih_kumulatif']), 0, ',', '.') }}</span>
                                    @endif
                                @else
                                    <span class="text-mute font-normal">Rp 0</span>
                                @endif
                            </td>

                            {{-- Status --}}
                            <td class="whitespace-nowrap px-4 py-3 text-center">
                                @if ($baris['terkunci'])
                                    <x-admin.status-chip status="Terkunci" />
                                @elseif ($baris['lewat_batas'])
                                    <x-admin.status-chip status="Lewat Batas" />
                                @else
                                    <x-admin.status-chip status="Aman" />
                                @endif
                            </td>

                            {{-- Aksi --}}
                            <td class="whitespace-nowrap px-4 py-3 text-right">
                                <button
                                    type="button"
                                    wire:click.stop="bukaDetail({{ $baris['kolektor_id'] }})"
                                    class="h-8 inline-flex items-center justify-center rounded-[8px] border border-hairline bg-surface px-3 text-xs font-medium text-ink transition hover:border-hairline-strong hover:bg-surface-2 cursor-pointer"
                                >
                                    Detail
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-0">
                                <x-admin.empty-state
                                    title="Belum ada kolektor aktif"
                                    description="Data kas di tangan akan muncul saat kolektor mulai menerima setoran."
                                />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Daftar Kartu Mobile (< md) --}}
        <div data-test="kartu-kas" class="divide-y divide-hairline md:hidden">
            @forelse ($daftarKas as $baris)
                <div
                    wire:key="kas-card-{{ $baris['kolektor_id'] }}"
                    @class([
                        'p-4 space-y-3',
                        'bg-danger-soft/20' => $baris['terkunci'],
                        'bg-warning-soft/15' => !$baris['terkunci'] && $baris['lewat_batas'],
                    ])
                >
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <div class="text-sm font-semibold text-ink">{{ $baris['nama'] }}</div>
                            <div class="mt-0.5 flex flex-wrap items-center gap-x-2 gap-y-0.5 text-xs text-mute tabular-nums">
                                <span>{{ $baris['jumlah_transaksi'] }} transaksi</span>
                                <span>&middot;</span>
                                <span>{{ $baris['umur_terlama_hari'] > 0 ? 'Umur ' . $baris['umur_terlama_hari'] . ' hari' : 'Belum ada setoran' }}</span>
                            </div>
                            @if ($baris['pengajuan_pending'] > 0)
                                <span class="mt-1 inline-flex rounded-full bg-warning-soft px-2 py-0.5 text-[11px] font-medium text-warning-deep tabular-nums">
                                    {{ $baris['pengajuan_pending'] }} pengajuan pending
                                </span>
                            @endif
                        </div>
                        @if ($baris['terkunci'])
                            <x-admin.status-chip status="Terkunci" />
                        @elseif ($baris['lewat_batas'])
                            <x-admin.status-chip status="Lewat Batas" />
                        @else
                            <x-admin.status-chip status="Aman" />
                        @endif
                    </div>

                    <div class="grid grid-cols-2 gap-2.5 rounded-[10px] border border-hairline bg-surface-2/60 p-3 text-xs">
                        <div>
                            <span class="block text-mute">Setoran Masuk</span>
                            <div class="mt-0.5 font-medium tabular-nums text-ink">
                                Rp {{ number_format($baris['total_belum_disetor'], 0, ',', '.') }}
                            </div>
                        </div>
                        <div>
                            <span class="block text-mute">Penarikan Tunai</span>
                            <div class="mt-0.5 font-medium tabular-nums text-ink">
                                Rp {{ number_format($baris['penarikan_tunai'], 0, ',', '.') }}
                            </div>
                        </div>
                        <div>
                            <span class="block text-mute">Kas di Tangan</span>
                            <div class="mt-0.5 text-sm font-semibold tabular-nums text-ink">
                                Rp {{ number_format($baris['kas_di_tangan'], 0, ',', '.') }}
                            </div>
                        </div>
                        <div>
                            <span class="block text-mute">Akumulasi Selisih</span>
                            <div class="mt-0.5 font-medium tabular-nums">
                                @if ($baris['selisih_kumulatif'] != 0)
                                    @if ($baris['selisih_kumulatif'] > 0)
                                        <span class="text-warning-deep">+Rp {{ number_format($baris['selisih_kumulatif'], 0, ',', '.') }}</span>
                                    @else
                                        <span class="text-danger">Rp -{{ number_format(abs($baris['selisih_kumulatif']), 0, ',', '.') }}</span>
                                    @endif
                                @else
                                    <span class="text-mute">Rp 0</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <button
                        type="button"
                        wire:click="bukaDetail({{ $baris['kolektor_id'] }})"
                        class="min-h-11 w-full inline-flex items-center justify-center rounded-[10px] border border-hairline bg-surface px-4 text-xs font-semibold text-ink transition hover:border-hairline-strong hover:bg-surface-2 active:scale-[0.99] cursor-pointer"
                    >
                        Lihat Detail Kas
                    </button>
                </div>
            @empty
                <x-admin.empty-state
                    title="Belum ada kolektor aktif"
                    description="Data kas di tangan akan muncul saat kolektor mulai menerima setoran."
                />
            @endforelse
        </div>

        {{-- Footer Tabel --}}
        <div class="flex flex-wrap items-center justify-between gap-2 border-t border-hairline px-4 py-2.5 text-xs text-mute bg-surface">
            <span class="tabular-nums">Menampilkan {{ count($daftarKas) }} dari {{ count($daftarKas) }} data</span>
            <span>Halaman 1 dari 1</span>
        </div>
    </div>

    {{-- Drawer Slide-over: Detail Kas Kolektor --}}
    @if ($detailKolektorId && $detailKas)
        <div class="fixed inset-0 z-50 flex justify-end" role="dialog" aria-modal="true" aria-label="Detail Kas Kolektor">
            <div class="fixed inset-0 bg-black/40 transition-opacity cursor-pointer" wire:click="tutupDetail"></div>

            <aside class="relative z-10 flex h-full w-full max-w-[500px] flex-col border-l border-hairline bg-surface shadow-lg">
                {{-- Header Drawer --}}
                <div class="flex items-start justify-between gap-3 border-b border-hairline bg-surface px-5 py-4 shrink-0">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-base font-semibold text-ink">Detail Kas Kolektor</h3>
                            @if ($detailKas['baris'] && $detailKas['baris']['terkunci'])
                                <x-admin.status-chip status="Terkunci" />
                            @elseif ($detailKas['baris'] && $detailKas['baris']['lewat_batas'])
                                <x-admin.status-chip status="Lewat Batas" />
                            @else
                                <x-admin.status-chip status="Aman" />
                            @endif
                        </div>
                        <p class="mt-0.5 text-xs text-mute tabular-nums">
                            {{ $detailKas['kolektor']->name ?? 'Kolektor' }} &middot; {{ $detailKas['kolektor']->no_hp ?? '-' }}
                        </p>
                    </div>
                    <button
                        type="button"
                        wire:click="tutupDetail"
                        class="flex size-8 shrink-0 items-center justify-center rounded-[8px] border border-hairline text-mute hover:bg-surface-2 hover:text-ink transition cursor-pointer"
                        aria-label="Tutup panel detail"
                    >
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Isi Drawer --}}
                <div class="flex-1 overflow-y-auto p-5 space-y-4 text-sm">
                    @if ($detailKas['baris'])
                        {{-- 1. Ringkasan Finansial --}}
                        <div class="rounded-[12px] border border-hairline bg-canvas/50 p-4 space-y-1.5">
                            <h4 class="text-xs font-semibold text-ink mb-1">Posisi Kas Saat Ini</h4>
                            <div class="flex items-center justify-between gap-3 py-1.5 border-b border-hairline text-xs sm:text-sm">
                                <span class="text-mute">Total Setoran Masuk</span>
                                <span class="font-medium tabular-nums text-ink">
                                    Rp {{ number_format($detailKas['baris']['total_belum_disetor'], 0, ',', '.') }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between gap-3 py-1.5 border-b border-hairline text-xs sm:text-sm">
                                <span class="text-mute">Total Penarikan Tunai</span>
                                <span class="font-medium tabular-nums text-ink">
                                    Rp {{ number_format($detailKas['baris']['penarikan_tunai'], 0, ',', '.') }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between gap-3 rounded-[8px] bg-surface-2 px-3 py-2 text-xs sm:text-sm">
                                <span class="font-medium text-ink">Kas di Tangan (Net)</span>
                                <b class="font-semibold text-base tabular-nums text-ink">
                                    Rp {{ number_format($detailKas['baris']['kas_di_tangan'], 0, ',', '.') }}
                                </b>
                            </div>
                            <div class="flex items-center justify-between gap-3 pt-1.5 border-b border-hairline pb-1.5 text-xs sm:text-sm">
                                <span class="text-mute">Transaksi &amp; Umur Tertua</span>
                                <span class="text-ink tabular-nums">
                                    {{ $detailKas['baris']['jumlah_transaksi'] }} transaksi &middot; {{ $detailKas['baris']['umur_terlama_hari'] > 0 ? $detailKas['baris']['umur_terlama_hari'] . ' hari' : '-' }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between gap-3 pt-1 text-xs sm:text-sm">
                                <span class="text-mute">Akumulasi Selisih Rekon</span>
                                <span class="font-medium tabular-nums">
                                    @if ($detailKas['baris']['selisih_kumulatif'] != 0)
                                        @if ($detailKas['baris']['selisih_kumulatif'] > 0)
                                            <span class="text-warning-deep">+Rp {{ number_format($detailKas['baris']['selisih_kumulatif'], 0, ',', '.') }}</span>
                                        @else
                                            <span class="text-danger">Rp -{{ number_format(abs($detailKas['baris']['selisih_kumulatif']), 0, ',', '.') }}</span>
                                        @endif
                                    @else
                                        <span class="text-mute">Rp 0</span>
                                    @endif
                                </span>
                            </div>
                        </div>
                    @endif

                    {{-- 2. Daftar Setoran Masuk Belum Disetor --}}
                    @if ($detailKas['setoran_list']->count() > 0)
                        <div class="rounded-[12px] border border-hairline bg-canvas/50 overflow-hidden">
                            <div class="flex items-center justify-between px-4 py-3 border-b border-hairline bg-surface">
                                <h4 class="text-xs font-semibold text-ink">Setoran Masuk Belum Disetor</h4>
                                <span class="text-xs text-mute tabular-nums">{{ $detailKas['setoran_list']->count() }} terbaru</span>
                            </div>
                            <div class="divide-y divide-hairline">
                                @foreach ($detailKas['setoran_list'] as $trx)
                                    <div class="px-4 py-2.5 text-xs flex items-center justify-between gap-3">
                                        <div class="min-w-0">
                                            <p class="font-medium text-ink truncate">{{ $trx->nasabah->name ?? 'Nasabah' }}</p>
                                            <p class="text-mute mt-0.5 tabular-nums">
                                                {{ $trx->produk->nama ?? 'Tabungan' }} &middot; {{ $trx->tanggal_transaksi ? \Illuminate\Support\Carbon::parse($trx->tanggal_transaksi)->translatedFormat('d M Y') : '-' }}
                                            </p>
                                        </div>
                                        <div class="text-right shrink-0">
                                            <p class="font-semibold tabular-nums text-ink">Rp {{ number_format((float) $trx->nominal, 0, ',', '.') }}</p>
                                            <span class="text-[11px] text-mute">{{ $trx->sumber_input === 'susulan' ? 'Susulan' : 'Real-time' }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- 3. Daftar Penarikan Tunai Memotong Kas --}}
                    @if ($detailKas['penarikan_list']->count() > 0)
                        <div class="rounded-[12px] border border-hairline bg-canvas/50 overflow-hidden">
                            <div class="flex items-center justify-between px-4 py-3 border-b border-hairline bg-surface">
                                <h4 class="text-xs font-semibold text-ink">Penarikan Tunai Memotong Kas</h4>
                                <span class="text-xs text-mute tabular-nums">{{ $detailKas['penarikan_list']->count() }} terbaru</span>
                            </div>
                            <div class="divide-y divide-hairline">
                                @foreach ($detailKas['penarikan_list'] as $penarikan)
                                    <div class="px-4 py-2.5 text-xs flex items-center justify-between gap-3">
                                        <div class="min-w-0">
                                            <p class="font-medium text-ink truncate">{{ $penarikan->nasabah->name ?? 'Nasabah' }}</p>
                                            <p class="text-mute mt-0.5 tabular-nums">
                                                {{ $penarikan->produk->nama ?? 'Tabungan' }} &middot; {{ optional($penarikan->waktu_pencairan)->translatedFormat('d M Y') ?? '-' }}
                                            </p>
                                        </div>
                                        <div class="text-right shrink-0">
                                            <p class="font-semibold tabular-nums text-danger">-Rp {{ number_format((float) $penarikan->nominal_diterima, 0, ',', '.') }}</p>
                                            <span class="text-[11px] text-mute">{{ $penarikan->jalur_pengajuan === 'offline_kolektor' ? 'Offline' : 'Kantor' }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Footer Drawer --}}
                <div class="border-t border-hairline bg-surface px-5 py-3.5 flex flex-wrap items-center justify-between gap-2 shrink-0">
                    <a
                        href="{{ route('admin.rekonsiliasi.index') }}"
                        wire:navigate
                        class="min-h-11 md:min-h-0 h-9 flex-1 md:flex-initial inline-flex items-center justify-center rounded-[8px] bg-accent px-4 text-xs font-semibold text-accent-foreground hover:opacity-90 transition"
                    >
                        Buka Rekonsiliasi Kas
                    </a>
                    <button
                        type="button"
                        wire:click="tutupDetail"
                        class="min-h-11 md:min-h-0 h-9 inline-flex items-center justify-center rounded-[8px] border border-hairline bg-surface px-4 text-xs font-medium text-ink hover:border-hairline-strong hover:bg-surface-2 transition cursor-pointer"
                    >
                        Tutup
                    </button>
                </div>
            </aside>
        </div>
    @endif
</div>
