<div class="space-y-5" data-portal="admin">
    {{-- Header Halaman --}}
    <x-admin.page-header
        breadcrumb="Sistem"
        title="Log Aktivitas"
        subtitle="Pantau jejak audit seluruh aktivitas pengguna, transaksi, dan persetujuan sistem."
    >
        <x-slot:actions>
            <a
                href="{{ route('admin.laporan.index') }}"
                wire:navigate
                class="min-h-11 md:min-h-0 h-[38px] inline-flex items-center justify-center rounded-[10px] border border-hairline bg-surface px-3.5 text-xs font-semibold text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors"
            >
                Laporan Lengkap
            </a>
            <a
                href="{{ route('admin.pengaturan.index') }}"
                wire:navigate
                class="min-h-11 md:min-h-0 h-[38px] inline-flex items-center justify-center rounded-[10px] border border-hairline bg-surface px-3.5 text-xs font-semibold text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors"
            >
                Pengaturan
            </a>
        </x-slot:actions>
    </x-admin.page-header>

    {{-- Ringkasan KPI Audit --}}
    <x-admin.kpi-grid cols="3">
        <x-admin.kpi-card
            label="Total Log Tercatat"
            :value="number_format($totalLog, 0, ',', '.')"
            sub="Seluruh riwayat aktivitas sistem"
        />
        <x-admin.kpi-card
            label="Aktivitas Hari Ini"
            :value="number_format($logHariIni, 0, ',', '.')"
            :sub="'Tercatat pada ' . now()->translatedFormat('d M Y')"
        />
        <x-admin.kpi-card
            label="Log Transaksi &amp; Kas"
            :value="number_format($logKeuangan, 0, ',', '.')"
            sub="Setoran, penarikan, &amp; rekonsiliasi"
        />
    </x-admin.kpi-grid>

    @php
        $aksiTabs = [
            '' => 'Semua Aksi',
            'setor' => 'Setor',
            'tarik' => 'Tarik',
            'verifikasi' => 'Verifikasi',
            'approve_penarikan' => 'Approve Penarikan',
            'komplain' => 'Komplain',
            'rekon' => 'Rekonsiliasi',
        ];
    @endphp

    {{-- Kontainer Tabel & Kartu Mobile --}}
    <x-admin.table :count="$logs->count()" :total="$logs->total()" :pagination="$logs->links()">
        <x-slot:toolbar>
            <x-admin.toolbar>
                <div class="flex flex-wrap items-center gap-2">
                    <x-admin.segment
                        wire:model.live="aksiFilter"
                        :selected="$aksiFilter"
                        :options="$aksiTabs"
                        aria-label="Filter aksi log aktivitas"
                    />
                </div>

                <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                    <div class="relative min-w-[220px] flex-1 sm:flex-initial">
                        <svg class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-mute" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                        <input
                            type="search"
                            wire:model.live.debounce.300ms="search"
                            placeholder="Cari keterangan, pengguna, atau IP..."
                            aria-label="Cari log aktivitas"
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

                    <div class="w-[146px]">
                        <x-ui.tanggal
                            wire:model.live="tanggalFilter"
                            :max="now()->toDateString()"
                            placeholder="Filter tanggal"
                            aria-label="Filter tanggal log"
                            class="h-[36px] w-full rounded-[10px] border border-hairline bg-surface-2 px-2.5 pr-8 text-xs font-medium text-ink focus:border-ink focus:bg-surface focus:outline-none focus:ring-1 focus:ring-accent cursor-pointer"
                        />
                    </div>

                    @if ($search !== '' || $aksiFilter !== '' || $tanggalFilter !== '')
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
            <th class="px-4 py-2.5 text-xs font-medium">Waktu</th>
            <th class="px-4 py-2.5 text-xs font-medium">Aksi</th>
            <th class="px-4 py-2.5 text-xs font-medium">Pengguna</th>
            <th class="px-4 py-2.5 text-xs font-medium">Keterangan</th>
            <th class="px-4 py-2.5 text-xs font-medium">IP Address</th>
            <th class="px-4 py-2.5 text-right text-xs font-medium">Detail</th>
        </x-slot:head>

        <x-slot:body>
            @forelse ($logs as $log)
                @php
                    $waktuLog = $log->timestamp ?? $log->created_at;
                    $badgeKelas = $this->kelasBadgeAksi((string) $log->aksi);
                    $isSelected = $selectedLogId === $log->id;
                @endphp
                <tr
                    wire:key="log-row-{{ $log->id }}"
                    @class([
                        'transition-colors hover:bg-surface-2/40',
                        'bg-primary-soft/20' => $isSelected,
                    ])
                >
                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="text-sm font-medium text-ink tabular-nums">
                            {{ $waktuLog ? $waktuLog->translatedFormat('d M Y') : '-' }}
                        </div>
                        @if ($waktuLog)
                            <div class="text-xs text-mute tabular-nums">
                                {{ $waktuLog->setTimezone('Asia/Jakarta')->format('H:i:s') }} WIB
                            </div>
                        @endif
                    </td>

                    <td class="px-4 py-3 whitespace-nowrap">
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $badgeKelas }}">
                            {{ $this->formatAksi($log->aksi) }}
                        </span>
                    </td>

                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="flex items-center gap-2.5">
                            <div class="flex size-7 shrink-0 items-center justify-center rounded-[7px] border border-hairline bg-surface-2 text-[11px] font-semibold text-ink uppercase">
                                {{ Str::substr($log->user?->name ?? 'S', 0, 2) }}
                            </div>
                            <div class="min-w-0">
                                <div class="text-sm font-medium text-ink truncate">{{ $log->user?->name ?? 'Sistem' }}</div>
                                @if ($log->user?->role)
                                    <div class="text-[11px] text-mute capitalize">{{ $log->user->role }}</div>
                                @endif
                            </div>
                        </div>
                    </td>

                    <td class="px-4 py-3 max-w-[360px]">
                        <p class="text-xs text-body leading-relaxed break-words">
                            {{ $this->formatKeterangan($log) }}
                        </p>
                        @if ($log->entitas_terkait)
                            <div class="mt-0.5 text-[11px] font-mono text-mute">
                                {{ $log->entitas_terkait }}{{ $log->entitas_id ? ' #' . $log->entitas_id : '' }}
                            </div>
                        @endif
                    </td>

                    <td class="px-4 py-3 whitespace-nowrap">
                        <span class="rounded-[6px] bg-surface-2 px-2 py-0.5 font-mono text-xs text-mute tabular-nums">
                            {{ $log->ip_address ?? '-' }}
                        </span>
                    </td>

                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <button
                            type="button"
                            wire:click="showDetail({{ $log->id }})"
                            class="h-[30px] rounded-[8px] border border-hairline bg-surface px-2.5 text-xs font-medium text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors cursor-pointer"
                        >
                            Detail
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="p-0">
                        <x-admin.empty-state
                            title="Tidak ada log aktivitas"
                            :description="$search !== '' || $aksiFilter !== '' || $tanggalFilter !== '' ? 'Tidak ada aktivitas yang cocok dengan filter pencarian atau tanggal saat ini.' : 'Belum ada riwayat aktivitas sistem yang tercatat.'"
                        >
                            @if ($search !== '' || $aksiFilter !== '' || $tanggalFilter !== '')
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
            @forelse ($logs as $log)
                @php
                    $waktuLog = $log->timestamp ?? $log->created_at;
                    $badgeKelas = $this->kelasBadgeAksi((string) $log->aksi);
                @endphp
                <div wire:key="log-card-{{ $log->id }}" class="p-4 space-y-2.5">
                    <div class="flex items-start justify-between gap-2.5">
                        <div class="flex min-w-0 items-center gap-2.5">
                            <div class="flex size-8 shrink-0 items-center justify-center rounded-[8px] border border-hairline bg-surface-2 text-xs font-semibold text-ink uppercase">
                                {{ Str::substr($log->user?->name ?? 'S', 0, 2) }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-ink truncate">{{ $log->user?->name ?? 'Sistem' }}</p>
                                <p class="text-xs text-mute tabular-nums">
                                    {{ $waktuLog ? $waktuLog->translatedFormat('d M Y, H:i') : '-' }}
                                </p>
                            </div>
                        </div>

                        <span class="inline-flex shrink-0 items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $badgeKelas }}">
                            {{ $this->formatAksi($log->aksi) }}
                        </span>
                    </div>

                    <p class="rounded-[10px] border border-hairline bg-surface-2/60 p-2.5 text-xs text-body leading-relaxed break-words">
                        {{ $this->formatKeterangan($log) }}
                    </p>

                    <div class="flex items-center justify-between gap-2 pt-0.5">
                        <span class="font-mono text-xs text-mute tabular-nums">{{ $log->ip_address ?? '-' }}</span>
                        <button
                            type="button"
                            wire:click="showDetail({{ $log->id }})"
                            class="min-h-11 inline-flex items-center rounded-[9px] border border-hairline bg-surface px-3 text-xs font-semibold text-ink hover:bg-surface-2 transition-colors cursor-pointer"
                        >
                            Lihat Detail
                        </button>
                    </div>
                </div>
            @empty
                <x-admin.empty-state
                    title="Tidak ada log aktivitas"
                    :description="$search !== '' || $aksiFilter !== '' || $tanggalFilter !== '' ? 'Tidak ada aktivitas yang cocok dengan filter pencarian atau tanggal saat ini.' : 'Belum ada riwayat aktivitas sistem yang tercatat.'"
                />
            @endforelse
        </x-slot:cards>
    </x-admin.table>

    {{-- Drawer Detail Log Aktivitas --}}
    @if (! empty($selectedLog))
        @php
            $waktuDetail = $selectedLog->timestamp ?? $selectedLog->created_at;
        @endphp
        <div
            class="fixed inset-0 z-50 flex justify-end"
            role="dialog"
            aria-modal="true"
            aria-labelledby="drawer-log-title"
            x-data
            @keydown.escape.window="$wire.tutupDetail()"
        >
            <div class="fixed inset-0 bg-black/45 transition-opacity cursor-pointer" wire:click="tutupDetail"></div>

            <div class="relative z-10 flex h-full w-full max-w-[480px] flex-col border-l border-hairline bg-surface shadow-lg transition-colors">
                <div class="flex items-center justify-between border-b border-hairline px-5 py-4 shrink-0 bg-surface">
                    <div class="min-w-0">
                        <h3 id="drawer-log-title" class="text-base font-semibold text-ink truncate">Detail Log Aktivitas</h3>
                        <p class="text-xs text-mute truncate">
                            {{ $this->formatAksi($selectedLog->aksi) }} &middot; {{ $waktuDetail ? $waktuDetail->translatedFormat('d M Y, H:i:s') : '-' }}
                        </p>
                    </div>
                    <button
                        type="button"
                        wire:click="tutupDetail"
                        class="flex size-8 shrink-0 items-center justify-center rounded-[10px] border border-hairline bg-surface-2 text-mute transition hover:bg-hairline hover:text-ink cursor-pointer"
                        aria-label="Tutup"
                    >
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="flex-1 overflow-y-auto p-5 space-y-5">
                    <div>
                        <h4 class="text-xs font-semibold uppercase tracking-wider text-mute mb-2.5">Metadata Kejadian</h4>
                        <div class="rounded-[12px] border border-hairline bg-surface-2 px-3.5 divide-y divide-dashed divide-hairline text-xs">
                            <div class="flex items-center justify-between gap-3 py-2.5">
                                <span class="text-mute">Pengguna</span>
                                <b class="font-medium text-ink text-right">
                                    {{ $selectedLog->user?->name ?? 'Sistem' }}
                                    @if ($selectedLog->user?->role)
                                        ({{ ucfirst($selectedLog->user->role) }})
                                    @endif
                                </b>
                            </div>
                            <div class="flex items-center justify-between gap-3 py-2.5">
                                <span class="text-mute">Kode Aksi</span>
                                <code class="font-mono text-ink">{{ $selectedLog->aksi }}</code>
                            </div>
                            <div class="flex items-center justify-between gap-3 py-2.5">
                                <span class="text-mute">Entitas</span>
                                <code class="font-mono text-ink">
                                    {{ $selectedLog->entitas_terkait ?? '-' }}{{ $selectedLog->entitas_id ? ' #' . $selectedLog->entitas_id : '' }}
                                </code>
                            </div>
                            <div class="flex items-center justify-between gap-3 py-2.5">
                                <span class="text-mute">IP Address</span>
                                <code class="font-mono text-ink tabular-nums">{{ $selectedLog->ip_address ?? '-' }}</code>
                            </div>
                            <div class="flex items-center justify-between gap-3 py-2.5">
                                <span class="text-mute">Waktu</span>
                                <b class="font-medium text-ink tabular-nums text-right">
                                    {{ $waktuDetail ? $waktuDetail->setTimezone('Asia/Jakarta')->translatedFormat('d M Y, H:i:s') . ' WIB' : '-' }}
                                </b>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h4 class="text-xs font-semibold uppercase tracking-wider text-mute mb-2">Ringkasan Keterangan</h4>
                        <p class="rounded-[12px] border border-hairline bg-surface p-3.5 text-xs text-ink leading-relaxed break-words">
                            {{ $this->formatKeterangan($selectedLog) }}
                        </p>
                    </div>

                    @if (is_array($selectedLog->detail) && count($selectedLog->detail) > 0)
                        <div>
                            <h4 class="text-xs font-semibold uppercase tracking-wider text-mute mb-2">Rincian Payload</h4>
                            <div class="rounded-[12px] border border-hairline bg-surface-2 px-3.5 divide-y divide-dashed divide-hairline text-xs">
                                @foreach ($selectedLog->detail as $kunci => $nilai)
                                    <div class="flex items-start justify-between gap-3 py-2.5">
                                        <span class="font-mono text-mute shrink-0">{{ $kunci }}</span>
                                        <span class="text-ink text-right break-all">
                                            {{ is_scalar($nilai) ? $nilai : json_encode($nilai, JSON_UNESCAPED_UNICODE) }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <div class="border-t border-hairline p-4 bg-surface">
                    <button
                        type="button"
                        wire:click="tutupDetail"
                        class="min-h-11 md:min-h-0 h-[38px] w-full rounded-[10px] border border-hairline bg-surface text-xs font-semibold text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors cursor-pointer"
                    >
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
