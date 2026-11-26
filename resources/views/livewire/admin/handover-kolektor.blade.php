<div class="space-y-5" data-portal="admin">
    {{-- Header Halaman --}}
    <x-admin.page-header
        breadcrumb="Operasional"
        title="Handover Kolektor"
        subtitle="Alihkan seluruh nasabah binaan aktif dari kolektor lama ke kolektor pengganti."
    >
        <x-slot:actions>
            <a
                href="{{ route('admin.kolektor.index') }}"
                wire:navigate
                class="min-h-11 md:min-h-0 h-[38px] inline-flex items-center justify-center rounded-[10px] border border-hairline bg-surface px-3.5 text-xs font-semibold text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors"
            >
                Kelola Kolektor
            </a>
            <a
                href="{{ route('admin.rekonsiliasi.index') }}"
                wire:navigate
                class="min-h-11 md:min-h-0 h-[38px] inline-flex items-center justify-center rounded-[10px] border border-hairline bg-surface px-3.5 text-xs font-semibold text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors"
            >
                Rekonsiliasi Kas
            </a>
        </x-slot:actions>
    </x-admin.page-header>

    {{-- Banner Notifikasi Flash --}}
    @if (session('success'))
        <div class="flex items-center gap-2.5 rounded-[10px] border border-primary/20 bg-primary-soft px-4 py-3 text-xs font-medium text-on-primary-soft" data-test="flash-sukses">
            <svg xmlns="http://www.w3.org/2000/svg" class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="flex items-center gap-2.5 rounded-[10px] border border-danger/20 bg-danger-soft px-4 py-3 text-xs font-medium text-danger-deep dark:bg-dark-danger-soft dark:text-dark-danger-text" data-test="flash-error">
            <svg xmlns="http://www.w3.org/2000/svg" class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- Grid Dua Kolom: Form Proses Handover & Riwayat Handover --}}
    <div class="grid gap-5 lg:grid-cols-12 items-start">
        {{-- Kolom Kiri: Form Proses Handover --}}
        <section class="lg:col-span-5 overflow-hidden rounded-[14px] border border-hairline bg-surface transition-colors">
            <div class="border-b border-hairline px-5 py-4 bg-surface">
                <h2 class="text-sm font-semibold text-ink">Proses Handover</h2>
                <p class="mt-0.5 text-xs text-mute">
                    Pilih kolektor asal dan pengganti. Akun kolektor asal otomatis dikunci setelah handover.
                </p>
            </div>

            <div class="p-5 space-y-4">
                {{-- Pilihan Kolektor --}}
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-xs font-medium text-ink">Kolektor lama (akan dinonaktifkan)</label>
                        <select
                            wire:model.live="kolektorLamaId"
                            aria-label="Pilih kolektor lama"
                            class="h-10 w-full rounded-[10px] border border-hairline bg-surface px-3 text-xs font-medium text-ink focus:border-ink focus:outline-none focus:ring-1 focus:ring-accent cursor-pointer"
                        >
                            <option value="">Pilih Kolektor Lama</option>
                            @foreach ($kolektorList as $k)
                                <option value="{{ $k->id }}">{{ $k->name }} ({{ $k->no_hp }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-medium text-ink">Kolektor pengganti</label>
                        <select
                            wire:model.live="kolektorBaruId"
                            aria-label="Pilih kolektor pengganti"
                            {{ empty($kolektorLamaId) ? 'disabled' : '' }}
                            class="h-10 w-full rounded-[10px] border border-hairline bg-surface px-3 text-xs font-medium text-ink focus:border-ink focus:outline-none focus:ring-1 focus:ring-accent disabled:cursor-not-allowed disabled:opacity-50 cursor-pointer"
                        >
                            <option value="">Pilih Kolektor Pengganti</option>
                            @foreach ($kolektorList as $k)
                                @if ($k->id != $kolektorLamaId)
                                    <option value="{{ $k->id }}">{{ $k->name }} ({{ $k->no_hp }})</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Checklist Prasyarat Handover --}}
                <div class="rounded-[12px] border border-hairline bg-canvas/50 p-4 space-y-1">
                    <h3 class="text-xs font-semibold text-ink mb-2">Checklist handover</h3>
                    <div class="flex flex-wrap items-center justify-between gap-2 py-2 border-b border-hairline text-xs">
                        <span class="text-mute">Status kas</span>
                        @if ($selectedKolektorLama)
                            @if ($hasUnsettledCash)
                                <span class="inline-flex items-center rounded-full bg-danger-soft px-2.5 py-0.5 text-xs font-medium text-danger-deep dark:bg-dark-danger-soft dark:text-dark-danger-text tabular-nums">
                                    Belum setor: Rp {{ number_format($unsettledCash, 0, ',', '.') }} (Diblokir)
                                </span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-primary-soft px-2.5 py-0.5 text-xs font-medium text-on-primary-soft">
                                    Semua kas sudah disetor ke kantor
                                </span>
                            @endif
                        @else
                            <span class="text-mute">-</span>
                        @endif
                    </div>

                    <div class="flex items-center justify-between pt-2 text-xs">
                        <span class="text-mute">Nasabah aktif</span>
                        <b class="font-semibold text-ink tabular-nums">
                            {{ $selectedKolektorLama ? count($nasabahList) . ' nasabah' : '-' }}
                        </b>
                    </div>
                </div>

                {{-- Daftar Nasabah yang Akan Dipindahkan --}}
                <div class="rounded-[12px] border border-hairline bg-canvas/50 p-4 space-y-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="text-xs font-semibold text-ink">Daftar nasabah yang akan dipindahkan</h3>
                        @if ($selectedKolektorLama)
                            <span class="text-xs text-mute tabular-nums">{{ count($nasabahList) }} orang</span>
                        @endif
                    </div>

                    @if ($selectedKolektorLama)
                        @if (count($nasabahList) > 0)
                            <div class="max-h-56 divide-y divide-hairline overflow-y-auto rounded-[10px] border border-hairline bg-surface">
                                @foreach ($nasabahList as $item)
                                    <div class="flex items-center justify-between gap-3 px-3.5 py-2.5 text-xs">
                                        <div class="min-w-0">
                                            <span class="block font-medium text-ink truncate">{{ $item->nasabah->name ?? '-' }}</span>
                                            @if ($item->tanggal_mulai_ditangani)
                                                <span class="block text-mute tabular-nums">Sejak {{ $item->tanggal_mulai_ditangani->translatedFormat('d M Y') }}</span>
                                            @endif
                                        </div>
                                        <x-admin.status-chip status="Aktif" />
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="rounded-[10px] border border-dashed border-hairline bg-surface p-4 text-center">
                                <p class="text-xs text-mute">Tidak ada nasabah aktif yang ditugaskan ke kolektor ini.</p>
                            </div>
                        @endif
                    @else
                        <div class="rounded-[10px] border border-dashed border-hairline bg-surface p-4 text-center">
                            <p class="text-xs text-mute">Pilih kolektor lama terlebih dahulu untuk melihat daftar nasabah.</p>
                        </div>
                    @endif
                </div>

                {{-- Pesan Peringatan & Ringkasan Konfirmasi --}}
                @if ($kolektorLamaId && $kolektorBaruId && $kolektorLamaId == $kolektorBaruId)
                    <div class="rounded-[10px] border border-danger/20 bg-danger-soft px-3.5 py-2.5 text-xs font-medium text-danger-deep dark:bg-dark-danger-soft dark:text-dark-danger-text">
                        Kolektor lama dan pengganti tidak boleh sama.
                    </div>
                @elseif ($hasUnsettledCash)
                    <div class="rounded-[10px] border border-danger/20 bg-danger-soft px-3.5 py-2.5 text-xs font-medium text-danger-deep dark:bg-dark-danger-soft dark:text-dark-danger-text flex flex-wrap items-center justify-between gap-2">
                        <span>Setorkan kas ke kantor lewat Rekonsiliasi terlebih dahulu sebelum handover.</span>
                        <a href="{{ route('admin.rekonsiliasi.index') }}" wire:navigate class="font-semibold underline">
                            Buka Rekonsiliasi
                        </a>
                    </div>
                @elseif ($showConfirmation)
                    <div class="rounded-[10px] border border-primary/20 bg-primary-soft px-3.5 py-2.5 text-xs text-on-primary-soft leading-relaxed">
                        Semua <strong>{{ count($nasabahList) }}</strong> nasabah akan dialihkan ke <strong>{{ $kolektorList->where('id', $kolektorBaruId)->first()->name ?? '-' }}</strong>. Akun kolektor lama akan dinonaktifkan secara otomatis.
                    </div>
                @endif
            </div>

            {{-- Footer Aksi --}}
            <div class="flex items-center justify-end border-t border-hairline bg-surface px-5 py-3.5">
                <button
                    type="button"
                    wire:click="processHandover"
                    wire:loading.attr="disabled"
                    @if ($showConfirmation) wire:confirm="Yakin ingin melakukan handover? Tindakan ini tidak dapat dibatalkan." @endif
                    @disabled(empty($kolektorLamaId) || empty($kolektorBaruId) || $hasUnsettledCash || count($nasabahList) === 0 || $kolektorLamaId == $kolektorBaruId)
                    class="min-h-11 md:min-h-0 h-9 inline-flex items-center justify-center rounded-[8px] bg-accent px-5 text-xs font-semibold text-accent-foreground transition hover:opacity-90 active:scale-[0.98] disabled:cursor-not-allowed disabled:opacity-40 cursor-pointer"
                >
                    <span wire:loading.remove wire:target="processHandover">Proses Handover</span>
                    <span wire:loading wire:target="processHandover">Memproses...</span>
                </button>
            </div>
        </section>

        {{-- Kolom Kanan: Riwayat Handover --}}
        <div class="lg:col-span-7">
            <x-admin.table :count="$riwayat->count()" :total="$riwayat->total()" :pagination="$riwayat->links()">
                <x-slot:toolbar>
                    <x-admin.toolbar>
                        <div class="flex items-center justify-between gap-3 w-full">
                            <div>
                                <h2 class="text-sm font-semibold text-ink">Riwayat Handover</h2>
                                <p class="text-xs text-mute mt-0.5">Catatan perpindahan penugasan nasabah antar kolektor.</p>
                            </div>
                            <button
                                type="button"
                                wire:click="$refresh"
                                class="h-8 inline-flex items-center gap-1.5 rounded-[8px] border border-hairline bg-surface px-3 text-xs font-medium text-ink hover:border-hairline-strong hover:bg-surface-2 transition cursor-pointer shrink-0"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="size-3.5 text-mute" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg>
                                <span>Muat Ulang</span>
                            </button>
                        </div>
                    </x-admin.toolbar>
                </x-slot:toolbar>

                <x-slot:head>
                    <th class="px-4 py-2.5 text-xs font-medium">Tanggal</th>
                    <th class="px-4 py-2.5 text-xs font-medium">Perpindahan Kolektor</th>
                    <th class="px-4 py-2.5 text-center text-xs font-medium">Nasabah</th>
                    <th class="px-4 py-2.5 text-center text-xs font-medium">Status Kas</th>
                    <th class="px-4 py-2.5 text-xs font-medium">Diproses Oleh</th>
                </x-slot:head>

                <x-slot:body>
                    @forelse ($riwayat as $item)
                        <tr wire:key="handover-row-{{ $item->id }}" class="hover:bg-surface-2/40 transition-colors">
                            <td class="px-4 py-3 text-xs text-mute whitespace-nowrap tabular-nums">
                                {{ $item->tanggal_handover->translatedFormat('d M Y') }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap items-center gap-1.5 text-xs">
                                    <span class="font-medium text-mute line-through decoration-hairline-strong">{{ $item->kolektorLama->name ?? '-' }}</span>
                                    <span class="text-mute">&rarr;</span>
                                    <span class="font-semibold text-ink">{{ $item->kolektorBaru->name ?? '-' }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-center tabular-nums text-sm font-medium text-ink">
                                {{ number_format((int) $item->jumlah_nasabah_dipindah, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3 text-center whitespace-nowrap">
                                <x-admin.status-chip :status="$item->status_kas_saat_handover === 'lunas' ? 'Lunas' : 'Tunggakan'" />
                            </td>
                            <td class="px-4 py-3 text-xs text-body whitespace-nowrap">
                                {{ $item->diprosesOleh->name ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-0">
                                <x-admin.empty-state
                                    title="Belum ada riwayat handover"
                                    description="Perpindahan penugasan nasabah antar kolektor akan tercatat di sini."
                                />
                            </td>
                        </tr>
                    @endforelse
                </x-slot:body>

                <x-slot:cards>
                    @forelse ($riwayat as $item)
                        <div wire:key="handover-card-{{ $item->id }}" class="p-4 space-y-2.5">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-xs font-semibold text-ink">
                                        {{ $item->kolektorLama->name ?? '-' }} &rarr; {{ $item->kolektorBaru->name ?? '-' }}
                                    </p>
                                    <p class="mt-0.5 text-xs text-mute tabular-nums">
                                        {{ $item->tanggal_handover->translatedFormat('d M Y') }}
                                    </p>
                                </div>
                                <x-admin.status-chip :status="$item->status_kas_saat_handover === 'lunas' ? 'Lunas' : 'Tunggakan'" />
                            </div>
                            <div class="grid grid-cols-2 gap-2 rounded-[10px] border border-hairline bg-surface-2/60 p-2.5 text-xs">
                                <div>
                                    <span class="block text-mute">Nasabah Dipindah</span>
                                    <span class="mt-0.5 block tabular-nums font-semibold text-ink">{{ $item->jumlah_nasabah_dipindah }} nasabah</span>
                                </div>
                                <div>
                                    <span class="block text-mute">Diproses Oleh</span>
                                    <span class="mt-0.5 block font-medium text-ink">{{ $item->diprosesOleh->name ?? '-' }}</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <x-admin.empty-state
                            title="Belum ada riwayat handover"
                            description="Perpindahan penugasan nasabah antar kolektor akan tercatat di sini."
                        />
                    @endforelse
                </x-slot:cards>
            </x-admin.table>
        </div>
    </div>
</div>
