<div class="space-y-5" data-portal="admin">
    {{-- Header Halaman --}}
    <x-admin.page-header
        breadcrumb="Operasional"
        title="Antrian Komplain"
        subtitle="Tinjau laporan kendala nasabah, tindak lanjuti proses, dan dokumentasikan penyelesaian."
    >
        <x-slot:actions>
            <a
                href="{{ route('admin.persetujuan.index') }}"
                wire:navigate
                class="min-h-11 md:min-h-0 h-[38px] inline-flex items-center justify-center rounded-[10px] border border-hairline bg-surface px-3.5 text-xs font-semibold text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors"
            >
                Pusat Persetujuan
            </a>
            <a
                href="{{ route('admin.monitoring-setoran.index') }}"
                wire:navigate
                class="min-h-11 md:min-h-0 h-[38px] inline-flex items-center justify-center rounded-[10px] border border-hairline bg-surface px-3.5 text-xs font-semibold text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors"
            >
                Monitoring Setoran
            </a>
        </x-slot:actions>
    </x-admin.page-header>

    {{-- Banner Notifikasi Flash --}}
    @if (session('success'))
        <div class="flex items-center gap-2.5 rounded-[10px] border border-primary/20 bg-primary-soft px-4 py-3 text-xs font-medium text-on-primary-soft" data-test="flash-sukses">
            <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="flex items-center gap-2.5 rounded-[10px] border border-danger/20 bg-danger-soft px-4 py-3 text-xs font-medium text-danger-deep dark:bg-dark-danger-soft dark:text-dark-danger-text" data-test="flash-error">
            <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- Strip KPI --}}
    @php
        $baruCount = (int) ($ringkasanStatus['baru'] ?? 0);
        $diprosesCount = (int) ($ringkasanStatus['diproses'] ?? 0);
        $selesaiCount = (int) ($ringkasanStatus['selesai'] ?? 0);
    @endphp
    <x-admin.kpi-grid cols="3">
        <x-admin.kpi-card
            label="Komplain Baru"
            :value="number_format($baruCount, 0, ',', '.')"
            :badge="$baruCount > 0 ? 'Perlu tindakan' : null"
            :variant="$baruCount > 0 ? 'warn' : 'default'"
            :sub="$baruCount > 0 ? 'Menunggu pemeriksaan awal admin' : 'Tidak ada komplain masuk baru'"
        />
        <x-admin.kpi-card
            label="Sedang Diproses"
            :value="number_format($diprosesCount, 0, ',', '.')"
            sub="Dalam tindak lanjut &amp; verifikasi"
        />
        <x-admin.kpi-card
            label="Komplain Selesai"
            :value="number_format($selesaiCount, 0, ',', '.')"
            sub="Telah diselesaikan dengan catatan"
        />
    </x-admin.kpi-grid>

    @php
        $statusTabs = [
            'semua' => 'Semua',
            'baru' => 'Baru',
            'diproses' => 'Diproses',
            'selesai' => 'Selesai',
        ];
    @endphp

    {{-- Kontainer Tabel & Kartu Mobile --}}
    <x-admin.table :count="$komplains->count()" :total="$komplains->total()" :pagination="$komplains->links()">
        <x-slot:toolbar>
            <x-admin.toolbar>
                <div class="flex flex-wrap items-center gap-2">
                    <x-admin.segment
                        wire:model.live="statusFilter"
                        :selected="$statusFilter"
                        :options="$statusTabs"
                        aria-label="Filter status komplain"
                    />
                </div>

                <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                    <div class="relative min-w-[220px] flex-1 sm:flex-initial">
                        <svg class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-mute" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                        <input
                            type="text"
                            wire:model.live.debounce.300ms="search"
                            placeholder="Cari nasabah, kategori, atau keluhan..."
                            aria-label="Cari komplain"
                            class="h-[36px] w-full rounded-[10px] border border-hairline bg-surface-2 pl-9 pr-8 text-xs text-ink placeholder:text-mute focus:border-ink focus:bg-surface focus:outline-none focus:ring-1 focus:ring-accent transition-colors"
                        />
                        @if ($search !== '')
                            <button
                                type="button"
                                wire:click="$set('search', '')"
                                class="absolute right-2.5 top-1/2 -translate-y-1/2 text-mute hover:text-ink cursor-pointer"
                                aria-label="Hapus pencarian"
                            >
                                <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        @endif
                    </div>

                    @if ($search !== '' || $statusFilter !== 'semua')
                        <button
                            type="button"
                            wire:click="resetFilter"
                            class="h-[36px] inline-flex items-center rounded-[10px] border border-hairline bg-surface px-3 text-xs font-medium text-mute hover:text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors cursor-pointer"
                        >
                            Reset
                        </button>
                    @endif
                </div>
            </x-admin.toolbar>
        </x-slot:toolbar>

        <x-slot:head>
            <th class="px-4 py-2.5 text-xs font-medium">Tanggal</th>
            <th class="px-4 py-2.5 text-xs font-medium">Nasabah</th>
            <th class="px-4 py-2.5 text-xs font-medium">Kategori &amp; Keluhan</th>
            <th class="px-4 py-2.5 text-xs font-medium">Status</th>
            <th class="px-4 py-2.5 text-right text-xs font-medium">Aksi</th>
        </x-slot:head>

        <x-slot:body>
            @forelse ($komplains as $item)
                @php
                    $labelKategori = \App\Livewire\Admin\AntrianKomplain::labelKategori($item->kategori);
                    $isSelected = $tampilDetail && $selectedId === $item->id;
                @endphp
                <tr
                    wire:key="komplain-row-{{ $item->id }}"
                    @class([
                        'transition-colors hover:bg-surface-2/40',
                        'bg-primary-soft/20' => $isSelected,
                    ])
                >
                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="text-sm font-medium text-ink tabular-nums">
                            {{ $item->tanggal_dibuat ? $item->tanggal_dibuat->translatedFormat('d M Y') : '-' }}
                        </div>
                        @if ($item->tanggal_dibuat)
                            <div class="text-xs text-mute tabular-nums">
                                {{ $item->tanggal_dibuat->setTimezone('Asia/Jakarta')->format('H:i') }} WIB
                            </div>
                        @endif
                    </td>

                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="flex items-center gap-3">
                            <div class="flex size-8 shrink-0 items-center justify-center rounded-[8px] border border-hairline bg-surface-2 text-xs font-semibold text-ink uppercase">
                                {{ Str::substr($item->nasabah?->name ?? 'N', 0, 2) }}
                            </div>
                            <div class="min-w-0">
                                <div class="text-sm font-medium text-ink truncate">{{ $item->nasabah?->name ?? '-' }}</div>
                                <div class="text-xs text-mute tabular-nums">{{ $item->nasabah?->no_hp ?? '-' }}</div>
                            </div>
                        </div>
                    </td>

                    <td class="px-4 py-3 max-w-[340px]">
                        <div class="text-xs font-semibold text-ink">{{ $labelKategori }}</div>
                        <p class="mt-0.5 text-xs text-body line-clamp-2 leading-relaxed">
                            {{ $item->deskripsi }}
                        </p>
                    </td>

                    <td class="px-4 py-3 whitespace-nowrap">
                        <x-admin.status-chip domain="komplain" :status="$item->status" />
                    </td>

                    <td class="px-4 py-3 whitespace-nowrap text-right">
                        @if ($item->status === 'baru')
                            <div class="inline-flex items-center justify-end gap-1.5">
                                <button
                                    type="button"
                                    wire:click="proses({{ $item->id }})"
                                    wire:loading.attr="disabled"
                                    wire:target="proses({{ $item->id }})"
                                    class="h-[32px] px-3 rounded-[8px] bg-primary hover:bg-primary-hover text-xs font-semibold text-on-primary transition active:scale-[0.98] cursor-pointer disabled:opacity-60"
                                >
                                    Proses
                                </button>
                                <button
                                    type="button"
                                    wire:click="showDetail({{ $item->id }})"
                                    class="h-[32px] px-3 rounded-[8px] border border-hairline bg-surface text-ink hover:border-hairline-strong hover:bg-surface-2 text-xs font-medium transition cursor-pointer"
                                >
                                    Detail
                                </button>
                            </div>
                        @elseif ($item->status === 'diproses')
                            <button
                                type="button"
                                wire:click="showDetail({{ $item->id }})"
                                class="h-[32px] px-3.5 rounded-[8px] bg-primary hover:bg-primary-hover text-xs font-semibold text-on-primary transition active:scale-[0.98] cursor-pointer"
                            >
                                Selesaikan
                            </button>
                        @else
                            <button
                                type="button"
                                wire:click="showDetail({{ $item->id }})"
                                class="h-[32px] px-3 rounded-[8px] border border-hairline bg-surface text-ink hover:border-hairline-strong hover:bg-surface-2 text-xs font-medium transition cursor-pointer"
                            >
                                Detail
                            </button>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="p-0">
                        <x-admin.empty-state
                            title="Tidak ada komplain"
                            :description="$search !== '' || $statusFilter !== 'semua' ? 'Tidak ada komplain yang cocok dengan filter status atau pencarian saat ini.' : 'Belum ada komplain nasabah yang tercatat saat ini.'"
                        >
                            @if ($search !== '' || $statusFilter !== 'semua')
                                <button
                                    type="button"
                                    wire:click="resetFilter"
                                    class="h-[34px] inline-flex items-center rounded-[10px] border border-hairline bg-surface px-3 text-xs font-medium text-ink hover:bg-surface-2 cursor-pointer"
                                >
                                    Reset Filter
                                </button>
                            @endif
                        </x-admin.empty-state>
                    </td>
                </tr>
            @endforelse
        </x-slot:body>

        <x-slot:cards>
            @forelse ($komplains as $item)
                @php
                    $labelKategori = \App\Livewire\Admin\AntrianKomplain::labelKategori($item->kategori);
                @endphp
                <div wire:key="komplain-card-{{ $item->id }}" class="p-4 space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex min-w-0 items-center gap-2.5">
                            <div class="flex size-8 shrink-0 items-center justify-center rounded-[8px] border border-hairline bg-surface-2 text-xs font-semibold text-ink uppercase">
                                {{ Str::substr($item->nasabah?->name ?? 'N', 0, 2) }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-ink truncate">{{ $item->nasabah?->name ?? '-' }}</p>
                                <p class="text-xs text-mute mt-0.5 tabular-nums">
                                    {{ $item->tanggal_dibuat ? $item->tanggal_dibuat->translatedFormat('d M Y') : '-' }} &middot; {{ $labelKategori }}
                                </p>
                            </div>
                        </div>
                        <x-admin.status-chip domain="komplain" :status="$item->status" />
                    </div>

                    <div class="rounded-[10px] border border-hairline bg-surface-2/60 p-3 text-xs text-body leading-relaxed">
                        {{ $item->deskripsi }}
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-0.5">
                        @if ($item->status === 'baru')
                            <button
                                type="button"
                                wire:click="proses({{ $item->id }})"
                                class="min-h-11 flex-1 inline-flex items-center justify-center rounded-[10px] bg-primary hover:bg-primary-hover px-3.5 text-xs font-semibold text-on-primary transition active:scale-[0.98] cursor-pointer"
                            >
                                Proses
                            </button>
                            <button
                                type="button"
                                wire:click="showDetail({{ $item->id }})"
                                class="min-h-11 flex-1 inline-flex items-center justify-center rounded-[10px] border border-hairline bg-surface text-ink hover:bg-surface-2 px-3.5 text-xs font-medium transition cursor-pointer"
                            >
                                Detail
                            </button>
                        @elseif ($item->status === 'diproses')
                            <button
                                type="button"
                                wire:click="showDetail({{ $item->id }})"
                                class="min-h-11 w-full inline-flex items-center justify-center rounded-[10px] bg-primary hover:bg-primary-hover px-4 text-xs font-semibold text-on-primary transition active:scale-[0.98] cursor-pointer"
                            >
                                Selesaikan
                            </button>
                        @else
                            <button
                                type="button"
                                wire:click="showDetail({{ $item->id }})"
                                class="min-h-11 w-full inline-flex items-center justify-center rounded-[10px] border border-hairline bg-surface text-ink hover:bg-surface-2 px-3.5 text-xs font-medium transition cursor-pointer"
                            >
                                Detail
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <x-admin.empty-state
                    title="Tidak ada komplain"
                    :description="$search !== '' || $statusFilter !== 'semua' ? 'Tidak ada komplain yang cocok dengan filter status atau pencarian saat ini.' : 'Belum ada komplain nasabah yang tercatat saat ini.'"
                />
            @endforelse
        </x-slot:cards>
    </x-admin.table>

    {{-- Drawer Detail Komplain --}}
    @if ($tampilDetail && ! empty($selectedKomplain))
        <div
            class="fixed inset-0 z-50 flex justify-end"
            role="dialog"
            aria-modal="true"
            aria-labelledby="drawer-komplain-title"
            x-data
            @keydown.escape.window="$wire.set('tampilDetail', false)"
        >
            <div class="fixed inset-0 bg-black/45 transition-opacity cursor-pointer" wire:click="$set('tampilDetail', false)"></div>

            <div class="relative z-10 flex h-full w-full max-w-[560px] flex-col border-l border-hairline bg-surface shadow-lg transition-colors">
                {{-- Header Drawer --}}
                <div class="flex items-center justify-between border-b border-hairline px-5 py-4 shrink-0 bg-surface">
                    <div class="min-w-0">
                        <h3 id="drawer-komplain-title" class="text-base font-semibold text-ink truncate">Detail Komplain</h3>
                        <p class="text-xs text-mute truncate">
                            {{ $selectedKomplain->nasabah?->name ?? 'Nasabah' }} &middot; {{ \App\Livewire\Admin\AntrianKomplain::labelKategori($selectedKomplain->kategori) }}
                        </p>
                    </div>
                    <button
                        type="button"
                        wire:click="$set('tampilDetail', false)"
                        class="flex size-8 shrink-0 items-center justify-center rounded-[10px] border border-hairline bg-surface-2 text-mute transition hover:bg-hairline hover:text-ink cursor-pointer"
                        aria-label="Tutup"
                    >
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Content Drawer --}}
                <div class="flex-1 overflow-y-auto p-5 space-y-5">
                    {{-- Section: Komplain --}}
                    <div>
                        <h4 class="text-xs font-semibold uppercase tracking-wider text-mute mb-2.5">
                            Informasi Komplain
                        </h4>
                        <div class="rounded-[12px] border border-hairline bg-surface-2 px-3.5 divide-y divide-dashed divide-hairline text-xs">
                            <div class="flex items-center justify-between gap-3 py-2.5">
                                <span class="text-mute">Nasabah</span>
                                <b class="font-medium text-ink text-right">{{ $selectedKomplain->nasabah?->name ?? '-' }}</b>
                            </div>
                            <div class="flex items-center justify-between gap-3 py-2.5">
                                <span class="text-mute">Kategori</span>
                                <b class="font-medium text-ink text-right">
                                    {{ \App\Livewire\Admin\AntrianKomplain::labelKategori($selectedKomplain->kategori) }}
                                </b>
                            </div>
                            <div class="flex items-center justify-between gap-3 py-2.5">
                                <span class="text-mute">Tanggal Masuk</span>
                                <b class="font-medium text-ink text-right tabular-nums">
                                    {{ $selectedKomplain->tanggal_dibuat?->translatedFormat('d M Y, H:i') ?? '-' }}
                                </b>
                            </div>
                            <div class="flex items-center justify-between gap-3 py-2.5">
                                <span class="text-mute">Status</span>
                                <div>
                                    <x-admin.status-chip domain="komplain" :status="$selectedKomplain->status" />
                                </div>
                            </div>
                        </div>
                        <div class="mt-3 rounded-[12px] border border-hairline bg-surface p-3.5 text-sm text-ink leading-relaxed">
                            {{ $selectedKomplain->deskripsi }}
                        </div>
                    </div>

                    {{-- Section: Transaksi Terkait --}}
                    @if ($selectedKomplain->transaksiTerkait)
                        <div class="pt-4 border-t border-hairline">
                            <h4 class="text-xs font-semibold uppercase tracking-wider text-mute mb-2.5">
                                Transaksi Terkait
                            </h4>
                            <div class="rounded-[12px] border border-hairline bg-surface-2 px-3.5 divide-y divide-dashed divide-hairline text-xs">
                                <div class="flex items-center justify-between gap-3 py-2.5">
                                    <span class="text-mute">Tanggal Transaksi</span>
                                    <b class="font-medium text-ink text-right tabular-nums">
                                        {{ $selectedKomplain->transaksiTerkait->tanggal_transaksi?->translatedFormat('d M Y') ?? '-' }}
                                    </b>
                                </div>
                                <div class="flex items-center justify-between gap-3 py-2.5">
                                    <span class="text-mute">Produk</span>
                                    <b class="font-medium text-ink text-right">
                                        {{ $selectedKomplain->transaksiTerkait->produk?->nama ?? '-' }}
                                    </b>
                                </div>
                                <div class="flex items-center justify-between gap-3 py-2.5">
                                    <span class="text-mute">Nominal</span>
                                    <b class="font-semibold text-ink tabular-nums text-right">
                                        Rp {{ number_format($selectedKomplain->transaksiTerkait->nominal, 0, ',', '.') }}
                                    </b>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Section: Penyelesaian --}}
                    @if ($selectedKomplain->status !== 'selesai')
                        <div class="pt-4 border-t border-hairline space-y-3">
                            <h4 class="text-xs font-semibold uppercase tracking-wider text-mute">
                                Tindak Lanjut &amp; Penyelesaian
                            </h4>

                            @if ($selectedKomplain->status === 'baru')
                                <div class="flex items-center justify-between gap-3 rounded-[10px] border border-hairline bg-surface-2 p-3 text-xs">
                                    <span class="text-body">Tandai komplain ini sebagai sedang diproses sebelum menyelesaikan.</span>
                                    <button
                                        type="button"
                                        wire:click="proses({{ $selectedKomplain->id }})"
                                        class="h-[32px] shrink-0 px-3 rounded-[8px] bg-accent text-xs font-semibold text-accent-foreground hover:opacity-90 transition cursor-pointer"
                                    >
                                        Tandai Diproses
                                    </button>
                                </div>
                            @endif

                            <div>
                                <label for="catatan" class="block text-xs font-medium text-ink mb-1.5">
                                    Catatan Penyelesaian
                                </label>
                                <textarea
                                    id="catatan"
                                    wire:model="catatan"
                                    rows="3"
                                    class="w-full rounded-[10px] border border-hairline bg-surface-2 p-3 text-xs text-ink placeholder:text-mute focus:border-ink focus:bg-surface focus:outline-none focus:ring-1 focus:ring-accent transition-colors"
                                    placeholder="Jelaskan tindakan atau solusi yang diberikan kepada nasabah..."
                                ></textarea>
                                @error('catatan')
                                    <p class="mt-1 text-xs font-semibold text-danger dark:text-dark-danger-text">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex items-center justify-end gap-2 pt-1">
                                <button
                                    type="button"
                                    wire:click="$set('tampilDetail', false)"
                                    class="min-h-11 md:min-h-0 h-[38px] px-4 rounded-[10px] border border-hairline bg-surface text-xs font-medium text-ink hover:bg-surface-2 transition-colors cursor-pointer"
                                >
                                    Batal
                                </button>
                                <button
                                    type="button"
                                    wire:click="selesai({{ $selectedKomplain->id }})"
                                    wire:loading.attr="disabled"
                                    wire:target="selesai"
                                    class="min-h-11 md:min-h-0 h-[38px] px-4 rounded-[10px] bg-primary hover:bg-primary-hover text-xs font-semibold text-on-primary transition active:scale-[0.98] cursor-pointer disabled:opacity-60"
                                >
                                    Selesaikan
                                </button>
                            </div>
                        </div>
                    @else
                        <div class="pt-4 border-t border-hairline">
                            <h4 class="text-xs font-semibold uppercase tracking-wider text-mute mb-2.5">
                                Catatan Penyelesaian
                            </h4>
                            <div class="rounded-[12px] border border-hairline bg-surface-2 px-3.5 divide-y divide-dashed divide-hairline text-xs">
                                <div class="flex items-center justify-between gap-3 py-2.5">
                                    <span class="text-mute">Tanggal Selesai</span>
                                    <b class="font-medium text-ink text-right tabular-nums">
                                        {{ $selectedKomplain->tanggal_selesai?->translatedFormat('d M Y, H:i') ?? '-' }}
                                    </b>
                                </div>
                                <div class="flex items-center justify-between gap-3 py-2.5">
                                    <span class="text-mute">Ditangani oleh</span>
                                    <b class="font-medium text-ink text-right">
                                        {{ $selectedKomplain->ditanganiOleh?->name ?? 'Admin' }}
                                    </b>
                                </div>
                            </div>
                            <p class="mt-3 rounded-[12px] border border-hairline bg-surface p-3.5 text-xs text-body leading-relaxed">
                                {{ $selectedKomplain->catatan_penyelesaian ?? '-' }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>
