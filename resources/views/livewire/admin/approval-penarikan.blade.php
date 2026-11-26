<div class="space-y-5">
    {{-- Header Halaman --}}
    <x-admin.page-header
        title="Approval Penarikan"
        subtitle="Setujui, tolak, atau selesaikan pengajuan penarikan saldo nasabah."
        breadcrumb="Keuangan"
    >
        <x-slot:actions>
            <a href="{{ route('admin.tinjauan-penarikan-offline') }}" wire:navigate
               class="min-h-11 md:min-h-0 h-[38px] inline-flex items-center justify-center gap-1.5 rounded-[10px] border border-hairline bg-surface px-3.5 text-xs font-semibold text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors">
                <span>Tinjauan Offline</span>
            </a>
            <a href="{{ route('admin.persetujuan.index') }}" wire:navigate
               class="min-h-11 md:min-h-0 h-[38px] inline-flex items-center justify-center gap-1.5 rounded-[10px] border border-hairline bg-surface px-3.5 text-xs font-semibold text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors">
                <span>Hub Persetujuan</span>
            </a>
        </x-slot:actions>
    </x-admin.page-header>

    {{-- Banner Notifikasi Flash --}}
    @if (session('success'))
        <div class="flex items-center gap-2.5 rounded-[10px] border border-primary/20 bg-primary-soft px-4 py-3 text-xs font-medium text-on-primary-soft">
            <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="flex items-center gap-2.5 rounded-[10px] border border-danger/20 bg-danger-soft px-4 py-3 text-xs font-medium text-danger-deep dark:bg-dark-danger-soft dark:text-dark-danger-text">
            <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- KPI Cards (3 Kolom Seimbang) --}}
    <x-admin.kpi-grid>
        <x-admin.kpi-card
            label="Menunggu persetujuan"
            :value="number_format($ringkasanStatus['pending'] ?? 0, 0, ',', '.')"
            sub="Pengajuan belum diputus"
            :badge="($ringkasanStatus['pending'] ?? 0) > 0 ? 'Perlu tindakan' : null"
            :variant="($ringkasanStatus['pending'] ?? 0) > 0 ? 'warn' : 'default'"
        />
        <x-admin.kpi-card
            label="Disetujui"
            :value="number_format($ringkasanStatus['approved'] ?? 0, 0, ',', '.')"
            sub="Menunggu serah terima atau verifikasi"
        />
        <x-admin.kpi-card
            label="Selesai"
            :value="number_format($ringkasanStatus['selesai'] ?? 0, 0, ',', '.')"
            sub="Pencairan sudah diverifikasi"
        />
    </x-admin.kpi-grid>

    @php
        $filterTabs = [
            'semua' => 'Semua',
            'pending' => 'Pending',
            'approved' => 'Disetujui',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
            'kedaluwarsa' => 'Kedaluwarsa',
            'ditolak' => 'Ditolak',
        ];
    @endphp

    {{-- Tabel & Filter Penarikan --}}
    <x-admin.table :count="$penarikan->count()" :total="$penarikan->total()" :pagination="$penarikan->links()">
        <x-slot:toolbar>
            <x-admin.toolbar>
                <div class="flex flex-wrap items-center gap-2 w-full justify-between">
                    <x-admin.segment
                        wire:model.live="statusFilter"
                        :selected="$statusFilter"
                        :options="$filterTabs"
                        aria-label="Status Penarikan"
                    />
                    @if($statusFilter !== 'semua')
                        <button type="button"
                                wire:click="$set('statusFilter', 'semua')"
                                class="h-8 px-2.5 rounded-[8px] text-xs font-medium text-mute hover:bg-surface-2 hover:text-ink transition-colors cursor-pointer">
                            Tampilkan semua
                        </button>
                    @endif
                </div>
            </x-admin.toolbar>
        </x-slot:toolbar>

        <x-slot:head>
            <th class="px-4 py-2.5 font-medium text-xs uppercase tracking-[0.04em] text-mute">Nasabah</th>
            <th class="px-4 py-2.5 font-medium text-xs uppercase tracking-[0.04em] text-mute">Produk</th>
            <th class="px-4 py-2.5 font-medium text-xs uppercase tracking-[0.04em] text-mute text-right">Diminta</th>
            <th class="px-4 py-2.5 font-medium text-xs uppercase tracking-[0.04em] text-mute text-right">Diterima</th>
            <th class="px-4 py-2.5 font-medium text-xs uppercase tracking-[0.04em] text-mute">Lokasi</th>
            <th class="px-4 py-2.5 font-medium text-xs uppercase tracking-[0.04em] text-mute text-center">Status</th>
            <th class="px-4 py-2.5 font-medium text-xs uppercase tracking-[0.04em] text-mute text-right">Aksi</th>
        </x-slot:head>

        <x-slot:body>
            @forelse($penarikan as $item)
                <tr class="hover:bg-surface-2/60 transition-colors text-ink">
                    <td class="px-4 py-3">
                        <button type="button"
                                wire:click="bukaDetail({{ $item->id }})"
                                class="text-left font-semibold text-ink hover:text-primary transition-colors cursor-pointer">
                            {{ $item->nasabah->name ?? '-' }}
                        </button>
                        <span class="block text-xs text-mute tabular-nums mt-0.5">
                            {{ $item->created_at?->format('d M Y, H:i') }}
                        </span>
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-xs text-body">
                        {{ $item->produk->nama ?? '-' }}
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-right text-xs font-medium text-ink tabular-nums">
                        Rp {{ number_format($item->nominal_diminta, 0, ',', '.') }}
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-right text-xs font-semibold text-ink tabular-nums">
                        Rp {{ number_format($item->nominal_diterima, 0, ',', '.') }}
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-xs text-body">
                        {{ $item->lokasi_pengambilan === 'kantor' ? 'Kantor' : 'Rumah Kolektor' }}
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-center">
                        <x-admin.status-chip domain="penarikan" :status="$item->status" />
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-1.5">
                            @if($item->bukti_path)
                                <a
                                    href="{{ route('penarikan.bukti', $item) }}"
                                    @click.prevent="$dispatch('buka-foto-bukti', { url: '{{ route('penarikan.bukti', $item) }}', judul: 'Bukti Penarikan Offline', keterangan: '{{ $item->nasabah?->name ?? 'Nasabah' }}' })"
                                    class="h-8 inline-flex items-center justify-center rounded-[8px] border border-hairline bg-surface px-2.5 text-xs font-medium text-ink transition hover:border-hairline-strong hover:bg-surface-2 cursor-pointer"
                                >
                                    Lihat bukti
                                </a>
                            @endif
                            <button
                                type="button"
                                wire:click="bukaDetail({{ $item->id }})"
                                class="h-8 inline-flex items-center justify-center rounded-[8px] border border-hairline bg-surface px-2.5 text-xs font-medium text-ink transition hover:border-hairline-strong hover:bg-surface-2 cursor-pointer"
                            >
                                Detail
                            </button>
                            @if($item->status === 'pending')
                                @if($item->disetujui_oleh === null || (int) $item->disetujui_oleh !== (int) auth()->id())
                                    <button
                                        type="button"
                                        wire:click="approve({{ $item->id }})"
                                        wire:confirm="Yakin menyetujui penarikan ini? Saldo nasabah akan dikurangi dan penarikan diproses."
                                        class="h-8 inline-flex items-center justify-center rounded-[8px] bg-accent px-3 text-xs font-semibold text-accent-foreground transition hover:opacity-90 active:scale-[0.98] cursor-pointer"
                                    >
                                        Setuju
                                    </button>
                                @else
                                    <span class="inline-flex items-center rounded-full border border-warning/20 bg-warning-soft px-2.5 py-1 text-xs font-medium text-warning-deep">
                                        Menunggu admin kedua
                                    </span>
                                @endif
                                <button
                                    type="button"
                                    wire:click="reject({{ $item->id }})"
                                    wire:confirm="Yakin menolak pengajuan penarikan ini?"
                                    class="h-8 inline-flex items-center justify-center rounded-[8px] bg-danger-soft px-3 text-xs font-semibold text-danger-deep dark:bg-dark-danger-soft dark:text-dark-danger-text transition hover:bg-danger hover:text-white active:scale-[0.98] cursor-pointer"
                                >
                                    Tolak
                                </button>
                            @elseif($item->status === 'approved')
                                @if($item->disetujui_oleh_2 !== null && in_array((int) auth()->id(), array_map('intval', [$item->disetujui_oleh, $item->disetujui_oleh_2]), true))
                                    <span class="inline-flex items-center rounded-full border border-warning/20 bg-warning-soft px-2.5 py-1 text-xs font-medium text-warning-deep">
                                        Menunggu admin lain
                                    </span>
                                @elseif($item->jalur_pengajuan === 'offline' && $item->lokasi_pengambilan === 'rumah_kolektor')
                                    <span class="inline-flex items-center rounded-full border border-warning/20 bg-warning-soft px-2.5 py-1 text-xs font-medium text-warning-deep">
                                        Menunggu verifikasi kolektor
                                    </span>
                                @else
                                    <button
                                        type="button"
                                        wire:click="toggleSelesai({{ $item->id }})"
                                        class="h-8 inline-flex items-center justify-center rounded-[8px] border border-hairline bg-surface px-3 text-xs font-medium text-ink transition hover:border-hairline-strong hover:bg-surface-2 cursor-pointer"
                                    >
                                        Tandai selesai
                                    </button>
                                @endif
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="p-0">
                        <x-admin.empty-state
                            title="Tidak ada data penarikan"
                            description="Belum ada pengajuan penarikan yang sesuai dengan filter ini."
                        />
                    </td>
                </tr>
            @endforelse
        </x-slot:body>

        {{-- Kartu Mobile (< md) --}}
        <x-slot:cards>
            @forelse($penarikan as $item)
                <div class="p-4 space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <p class="text-sm font-semibold text-ink">{{ $item->nasabah->name ?? '-' }}</p>
                            <p class="text-xs text-mute mt-0.5">{{ $item->produk->nama ?? '-' }}</p>
                        </div>
                        <x-admin.status-chip domain="penarikan" :status="$item->status" />
                    </div>

                    <div class="grid grid-cols-2 gap-2 text-xs py-2.5 border-y border-hairline">
                        <div>
                            <span class="text-mute block">Lokasi</span>
                            <span class="text-ink font-medium">{{ $item->lokasi_pengambilan === 'kantor' ? 'Kantor' : 'Rumah Kolektor' }}</span>
                        </div>
                        <div>
                            <span class="text-mute block">Diminta</span>
                            <span class="text-ink font-medium tabular-nums">Rp {{ number_format($item->nominal_diminta, 0, ',', '.') }}</span>
                        </div>
                        <div class="col-span-2 flex items-center justify-between pt-1">
                            <span class="text-mute">Bersih diterima</span>
                            <span class="text-ink font-semibold tabular-nums">Rp {{ number_format($item->nominal_diterima, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-end gap-2 pt-0.5">
                        @if($item->bukti_path)
                            <a
                                href="{{ route('penarikan.bukti', $item) }}"
                                @click.prevent="$dispatch('buka-foto-bukti', { url: '{{ route('penarikan.bukti', $item) }}', judul: 'Bukti Penarikan Offline', keterangan: '{{ $item->nasabah?->name ?? 'Nasabah' }}' })"
                                class="min-h-11 inline-flex items-center justify-center rounded-[10px] border border-hairline bg-surface px-3 text-xs font-medium text-ink transition hover:border-hairline-strong hover:bg-surface-2 cursor-pointer"
                            >
                                Lihat bukti
                            </a>
                        @endif
                        <button
                            type="button"
                            wire:click="bukaDetail({{ $item->id }})"
                            class="min-h-11 inline-flex items-center justify-center rounded-[10px] border border-hairline bg-surface px-3.5 text-xs font-medium text-ink transition hover:border-hairline-strong hover:bg-surface-2 cursor-pointer"
                        >
                            Detail
                        </button>
                        @if($item->status === 'pending')
                            @if($item->disetujui_oleh === null || (int) $item->disetujui_oleh !== (int) auth()->id())
                                <button
                                    type="button"
                                    wire:click="approve({{ $item->id }})"
                                    wire:confirm="Yakin menyetujui penarikan ini? Saldo nasabah akan dikurangi dan penarikan diproses."
                                    class="min-h-11 flex-1 inline-flex items-center justify-center rounded-[10px] bg-accent px-3 text-xs font-semibold text-accent-foreground transition hover:opacity-90 active:scale-[0.98] cursor-pointer"
                                >
                                    Setuju
                                </button>
                            @else
                                <span class="inline-flex items-center rounded-full border border-warning/20 bg-warning-soft px-2.5 py-1 text-xs font-medium text-warning-deep">
                                    Menunggu admin kedua
                                </span>
                            @endif
                            <button
                                type="button"
                                wire:click="reject({{ $item->id }})"
                                wire:confirm="Yakin menolak pengajuan penarikan ini?"
                                class="min-h-11 flex-1 inline-flex items-center justify-center rounded-[10px] bg-danger-soft px-3 text-xs font-semibold text-danger-deep dark:bg-dark-danger-soft dark:text-dark-danger-text transition hover:bg-danger hover:text-white active:scale-[0.98] cursor-pointer"
                            >
                                Tolak
                            </button>
                        @elseif($item->status === 'approved')
                            @if($item->disetujui_oleh_2 !== null && in_array((int) auth()->id(), array_map('intval', [$item->disetujui_oleh, $item->disetujui_oleh_2]), true))
                                <span class="inline-flex items-center rounded-full border border-warning/20 bg-warning-soft px-2.5 py-1 text-xs font-medium text-warning-deep">
                                    Menunggu admin lain
                                </span>
                            @elseif($item->jalur_pengajuan === 'offline' && $item->lokasi_pengambilan === 'rumah_kolektor')
                                <span class="inline-flex items-center rounded-full border border-warning/20 bg-warning-soft px-2.5 py-1 text-xs font-medium text-warning-deep">
                                    Menunggu verifikasi kolektor
                                </span>
                            @else
                                <button
                                    type="button"
                                    wire:click="toggleSelesai({{ $item->id }})"
                                    class="min-h-11 flex-1 inline-flex items-center justify-center rounded-[10px] border border-hairline bg-surface px-3 text-xs font-medium text-ink transition hover:border-hairline-strong hover:bg-surface-2 cursor-pointer"
                                >
                                    Tandai selesai
                                </button>
                            @endif
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-0">
                    <x-admin.empty-state
                        title="Tidak ada data penarikan"
                        description="Belum ada pengajuan penarikan yang sesuai dengan filter ini."
                    />
                </div>
            @endforelse
        </x-slot:cards>
    </x-admin.table>

    {{-- Drawer Detail Penarikan --}}
    @if($showDetail && $detailPenarikan)
        {{-- Backdrop Scrim --}}
        <div class="fixed inset-0 bg-black/40 z-40 transition-opacity" wire:click="tutupDetail"></div>

        {{-- Drawer Slide-over Panel --}}
        <aside class="fixed inset-y-0 right-0 z-50 w-full max-w-[500px] bg-surface border-l border-hairline shadow-lg flex flex-col">
            {{-- Header Drawer --}}
            <div class="flex items-start justify-between gap-3 px-5 py-4 border-b border-hairline bg-surface shrink-0">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="text-base font-semibold text-ink">Detail Penarikan</h3>
                        <x-admin.status-chip domain="penarikan" :status="$detailPenarikan->status" />
                    </div>
                    <p class="text-xs text-mute mt-0.5 tabular-nums">ID Transaksi #{{ $detailPenarikan->id }}</p>
                </div>
                <button
                    type="button"
                    wire:click="tutupDetail"
                    class="flex size-8 items-center justify-center rounded-[8px] border border-hairline text-mute hover:text-ink hover:bg-surface-2 transition cursor-pointer shrink-0"
                    aria-label="Tutup"
                >
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Isi Drawer --}}
            <div class="p-5 overflow-y-auto flex-1 space-y-4 text-sm">
                {{-- 1. Rincian Nasabah --}}
                <div class="rounded-[12px] border border-hairline bg-canvas/50 p-4 space-y-1">
                    <h4 class="text-xs font-semibold text-ink mb-2">Data Nasabah</h4>
                    <div class="flex items-center justify-between gap-3 py-1.5 border-b border-hairline text-xs sm:text-sm">
                        <span class="text-mute">Nama</span>
                        <b class="font-medium text-ink">{{ $detailPenarikan->nasabah->name ?? '-' }}</b>
                    </div>
                    <div class="flex items-center justify-between gap-3 py-1.5 border-b border-hairline text-xs sm:text-sm">
                        <span class="text-mute">No. HP</span>
                        <b class="font-medium text-ink tabular-nums">{{ $detailPenarikan->nasabah->no_hp ?? '- (offline)' }}</b>
                    </div>
                    @if($detailPenarikan->nasabah?->nasabahProfil?->alamat)
                        <div class="flex items-start justify-between gap-4 py-1.5 border-b border-hairline text-xs sm:text-sm">
                            <span class="text-mute shrink-0">Alamat</span>
                            <span class="font-medium text-ink text-right">{{ $detailPenarikan->nasabah->nasabahProfil->alamat }}</span>
                        </div>
                    @endif
                    <div class="flex items-center justify-between gap-3 pt-1.5 text-xs sm:text-sm">
                        <span class="text-mute">Mode Akses</span>
                        <x-admin.status-chip domain="mode_akses" :status="$detailPenarikan->nasabah?->mode_akses ?? 'digital'" :teks="ucfirst($detailPenarikan->nasabah?->mode_akses ?? 'Digital')" />
                    </div>
                </div>

                {{-- 2. Rincian Nominal & Keuangan --}}
                <div class="rounded-[12px] border border-hairline bg-canvas/50 p-4 space-y-1.5">
                    <h4 class="text-xs font-semibold text-ink mb-1">Rincian Penarikan</h4>
                    <div class="flex items-center justify-between gap-3 py-1.5 border-b border-hairline text-xs sm:text-sm">
                        <span class="text-mute">Produk Tabungan</span>
                        <b class="font-medium text-ink">{{ $detailPenarikan->produk->nama ?? '-' }}</b>
                    </div>
                    <div class="flex items-center justify-between gap-3 py-1.5 border-b border-hairline text-xs sm:text-sm">
                        <span class="text-mute">Nominal Diminta</span>
                        <b class="font-medium text-ink tabular-nums">Rp {{ number_format($detailPenarikan->nominal_diminta, 0, ',', '.') }}</b>
                    </div>
                    <div class="flex items-center justify-between gap-3 py-1.5 text-xs sm:text-sm">
                        <span class="text-mute">Potongan Komisi ({{ $detailPenarikan->persen_komisi_terpakai }}%)</span>
                        <span class="text-danger font-medium tabular-nums">- Rp {{ number_format($detailPenarikan->nominal_komisi, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-3 rounded-[8px] bg-surface-2 px-3 py-2 text-sm">
                        <span class="font-medium text-ink">Bersih Diterima</span>
                        <b class="font-semibold text-primary text-base tabular-nums">Rp {{ number_format($detailPenarikan->nominal_diterima, 0, ',', '.') }}</b>
                    </div>
                </div>

                {{-- 3. Pengiriman & Operasional --}}
                <div class="rounded-[12px] border border-hairline bg-canvas/50 p-4 space-y-1">
                    <h4 class="text-xs font-semibold text-ink mb-2">Operasional &amp; Riwayat Proses</h4>
                    <div class="flex items-center justify-between gap-3 py-1.5 border-b border-hairline text-xs sm:text-sm">
                        <span class="text-mute">Lokasi Pengambilan</span>
                        <b class="font-medium text-ink">{{ $detailPenarikan->lokasi_pengambilan === 'kantor' ? 'Kantor' : 'Rumah Kolektor' }}</b>
                    </div>
                    <div class="flex items-center justify-between gap-3 py-1.5 border-b border-hairline text-xs sm:text-sm">
                        <span class="text-mute">Jalur Pengajuan</span>
                        <span class="font-medium text-ink capitalize">{{ $detailPenarikan->jalur_pengajuan ?? 'Online' }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-3 py-1.5 border-b border-hairline text-xs sm:text-sm">
                        <span class="text-mute">Waktu Diajukan</span>
                        <span class="text-ink font-medium tabular-nums">{{ $detailPenarikan->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    @if($detailPenarikan->disetujuiOleh)
                        <div class="flex items-center justify-between gap-3 py-1.5 border-b border-hairline text-xs sm:text-sm">
                            <span class="text-mute">Disetujui Oleh (1)</span>
                            <span class="text-ink font-medium">{{ $detailPenarikan->disetujuiOleh->name }}</span>
                        </div>
                    @endif
                    @if($detailPenarikan->disetujuiOleh2)
                        <div class="flex items-center justify-between gap-3 py-1.5 border-b border-hairline text-xs sm:text-sm">
                            <span class="text-mute">Disetujui Oleh (2)</span>
                            <span class="text-ink font-medium">{{ $detailPenarikan->disetujuiOleh2->name }}</span>
                        </div>
                    @endif
                    @if($detailPenarikan->waktu_approval)
                        <div class="flex items-center justify-between gap-3 py-1.5 border-b border-hairline text-xs sm:text-sm">
                            <span class="text-mute">Waktu Approval</span>
                            <span class="text-ink font-medium tabular-nums">{{ $detailPenarikan->waktu_approval->format('d/m/Y H:i') }}</span>
                        </div>
                    @endif
                    @if($detailPenarikan->waktu_pencairan)
                        <div class="flex items-center justify-between gap-3 py-1.5 border-b border-hairline text-xs sm:text-sm">
                            <span class="text-mute">Waktu Pencairan</span>
                            <span class="text-ink font-medium tabular-nums">{{ $detailPenarikan->waktu_pencairan->format('d/m/Y H:i') }}</span>
                        </div>
                    @endif
                    @if($detailPenarikan->dibayarOleh)
                        <div class="flex items-center justify-between gap-3 py-1.5 border-b border-hairline text-xs sm:text-sm">
                            <span class="text-mute">Kolektor Pembayar</span>
                            <span class="text-ink font-medium">{{ $detailPenarikan->dibayarOleh->name }}</span>
                        </div>
                    @endif
                    @if($detailPenarikan->dibatalkanOleh)
                        <div class="flex items-center justify-between gap-3 py-1.5 border-b border-hairline text-xs sm:text-sm">
                            <span class="text-mute">Dibatalkan Oleh</span>
                            <span class="text-danger font-medium">{{ $detailPenarikan->dibatalkanOleh->name }}</span>
                        </div>
                    @endif
                    @if($detailPenarikan->alasan_batal)
                        <div class="flex flex-col gap-1 pt-2 text-xs">
                            <span class="text-mute">Alasan Pembatalan</span>
                            <p class="text-danger-deep bg-danger-soft p-2.5 rounded-[8px]">{{ $detailPenarikan->alasan_batal }}</p>
                        </div>
                    @endif
                    @if($detailPenarikan->catatan_kolektor)
                        <div class="flex flex-col gap-1 pt-2 text-xs">
                            <span class="text-mute">Catatan Kolektor</span>
                            <p class="text-ink bg-surface-2 p-2.5 rounded-[8px]">{{ $detailPenarikan->catatan_kolektor }}</p>
                        </div>
                    @endif
                </div>

                {{-- 4. Bukti Penarikan (Bila Ada) --}}
                @if($detailPenarikan->bukti_path)
                    <div class="rounded-[12px] border border-hairline bg-canvas/50 p-4 space-y-2">
                        <h4 class="text-xs font-semibold text-ink">Foto Bukti Penarikan</h4>
                        <a
                            href="{{ route('penarikan.bukti', $detailPenarikan) }}"
                            @click.prevent="$dispatch('buka-foto-bukti', { url: '{{ route('penarikan.bukti', $detailPenarikan) }}', judul: 'Bukti Penarikan Offline', keterangan: '{{ $detailPenarikan->nasabah?->name ?? 'Nasabah' }}' })"
                            class="inline-flex items-center gap-1.5 rounded-[10px] border border-hairline bg-surface px-3 py-2 text-xs font-medium text-ink transition hover:border-hairline-strong hover:bg-surface-2 cursor-pointer"
                        >
                            <svg class="size-4 text-mute" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                            </svg>
                            <span>Buka Foto Bukti Penarikan</span>
                        </a>
                    </div>
                @endif
            </div>

            {{-- Footer Drawer Aksi --}}
            <div class="px-5 py-3.5 border-t border-hairline bg-surface flex items-center justify-end gap-2 shrink-0">
                @if($detailPenarikan->status === 'pending')
                    @if($detailPenarikan->disetujui_oleh === null || (int) $detailPenarikan->disetujui_oleh !== (int) auth()->id())
                        <button
                            type="button"
                            wire:click="approve({{ $detailPenarikan->id }})"
                            wire:confirm="Yakin menyetujui penarikan ini? Saldo nasabah akan dikurangi dan penarikan diproses."
                            class="h-9 inline-flex items-center justify-center rounded-[8px] bg-accent px-4 text-xs font-semibold text-accent-foreground transition hover:opacity-90 active:scale-[0.98] cursor-pointer"
                        >
                            Setuju
                        </button>
                    @endif
                    <button
                        type="button"
                        wire:click="reject({{ $detailPenarikan->id }})"
                        wire:confirm="Yakin menolak pengajuan penarikan ini?"
                        class="h-9 inline-flex items-center justify-center rounded-[8px] bg-danger-soft px-4 text-xs font-semibold text-danger-deep dark:bg-dark-danger-soft dark:text-dark-danger-text transition hover:bg-danger hover:text-white active:scale-[0.98] cursor-pointer"
                    >
                        Tolak
                    </button>
                @elseif($detailPenarikan->status === 'approved')
                    @if(!($detailPenarikan->disetujui_oleh_2 !== null && in_array((int) auth()->id(), array_map('intval', [$detailPenarikan->disetujui_oleh, $detailPenarikan->disetujui_oleh_2]), true)) && !($detailPenarikan->jalur_pengajuan === 'offline' && $detailPenarikan->lokasi_pengambilan === 'rumah_kolektor'))
                        <button
                            type="button"
                            wire:click="toggleSelesai({{ $detailPenarikan->id }})"
                            class="h-9 inline-flex items-center justify-center rounded-[8px] bg-accent px-4 text-xs font-semibold text-accent-foreground transition hover:opacity-90 active:scale-[0.98] cursor-pointer"
                        >
                            Tandai selesai
                        </button>
                    @endif
                @endif
                <button
                    type="button"
                    wire:click="tutupDetail"
                    class="h-9 inline-flex items-center justify-center rounded-[8px] border border-hairline bg-surface px-4 text-xs font-medium text-ink transition hover:border-hairline-strong hover:bg-surface-2 cursor-pointer"
                >
                    Tutup
                </button>
            </div>
        </aside>
    @endif

    {{-- Modal Tandai Selesai --}}
    @if($showSelesai)
        <x-admin.dialog
            title="Tandai Penarikan Selesai"
            message="Pencairan manual admin wajib mencatat alasan."
            confirm-text="Tandai Selesai"
            cancel-text="Batal"
            confirm-action="selesai({{ $selesaiId }})"
            cancel-action="$set('showSelesai', false)"
        >
            <form wire:submit.prevent="selesai({{ $selesaiId }})" class="space-y-3 text-left">
                <div>
                    <label class="mb-1 block text-xs font-medium text-ink">Alasan Pencairan</label>
                    <textarea
                        wire:model="alasan"
                        rows="3"
                        class="w-full rounded-[10px] border border-hairline bg-surface p-2.5 text-xs text-ink placeholder-mute focus:border-ink focus:outline-none focus:ring-1 focus:ring-accent"
                        placeholder="Tulis alasan pencairan manual..."
                    ></textarea>
                    @error('alasan')
                        <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                    @enderror
                </div>
            </form>
        </x-admin.dialog>
    @endif
</div>