<div class="space-y-5">
    {{-- Header Halaman --}}
    <x-admin.page-header
        breadcrumb="Keuangan"
        title="Rekonsiliasi Kas Kolektor"
        subtitle="Proses pengajuan setoran dari kolektor dan cocokkan kas fisik."
    >
        <x-slot:actions>
            <a
                href="{{ route('admin.kas-kolektor.index') }}"
                wire:navigate
                class="min-h-11 md:min-h-0 h-[38px] inline-flex items-center justify-center rounded-[10px] border border-hairline bg-surface px-3.5 text-xs font-semibold text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors"
            >
                Kas Kolektor
            </a>
            <a
                href="{{ route('admin.tinjauan-penarikan-offline') }}"
                wire:navigate
                class="min-h-11 md:min-h-0 h-[38px] inline-flex items-center justify-center rounded-[10px] border border-hairline bg-surface px-3.5 text-xs font-semibold text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors"
            >
                Tinjauan Offline
            </a>
            <button
                type="button"
                wire:click="openInputManual"
                class="min-h-11 md:min-h-0 h-[38px] inline-flex items-center justify-center gap-1.5 rounded-[10px] bg-accent px-4 text-xs font-semibold text-accent-foreground hover:opacity-90 active:scale-[0.98] transition cursor-pointer"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.25" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>Input Manual Setoran Kas</span>
            </button>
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

    @php
        $mapStatus = [
            'pending' => 'Menunggu',
            'cocok' => 'Cocok',
            'lebih' => 'Lebih',
            'kurang' => 'Kurang',
            'dibatalkan' => 'Ditolak',
        ];
    @endphp

    {{-- Antrean Menunggu Pemrosesan --}}
    <section class="overflow-hidden rounded-[14px] border border-hairline bg-surface transition-colors">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-hairline px-4 py-3.5 bg-surface">
            <div>
                <h2 class="text-sm font-semibold text-ink">Menunggu pemrosesan</h2>
                <p class="text-xs text-mute mt-0.5">Pengajuan setor kantor dari kolektor yang menunggu pencocokan kas fisik.</p>
            </div>
            @if ($pendingSubmissions->count() > 0)
                <div class="flex items-center gap-2">
                    <span class="rounded-full bg-warning-soft px-2.5 py-0.5 text-xs font-medium text-warning-deep tabular-nums">
                        {{ $pendingSubmissions->count() }} antrean
                    </span>
                    <span class="text-xs font-semibold text-ink tabular-nums">
                        Rp {{ number_format((float) $pendingSubmissions->sum('total_seharusnya'), 0, ',', '.') }}
                    </span>
                </div>
            @endif
        </div>

        @if ($pendingSubmissions->count() > 0)
            <div class="divide-y divide-hairline">
                @foreach ($pendingSubmissions as $item)
                    <div data-test="baris-pengajuan" class="flex flex-wrap items-center justify-between gap-4 px-4 py-3.5 hover:bg-surface-2/40 transition-colors">
                        <div class="min-w-[200px] flex-1 flex items-center gap-3">
                            <div class="flex size-9 shrink-0 items-center justify-center rounded-[10px] border border-hairline bg-surface-2 text-ink font-semibold text-xs uppercase">
                                {{ Str::substr($item->kolektor->name ?? 'K', 0, 2) }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-ink truncate">{{ $item->kolektor->name ?? '-' }}</p>
                                <p class="text-xs text-mute mt-0.5">
                                    {{ $item->tanggal_setor->isToday() ? 'Hari ini' : ($item->tanggal_setor->isYesterday() ? 'Kemarin' : $item->tanggal_setor->translatedFormat('d M Y')) }}
                                    @if ($item->keterangan_selisih)
                                        &middot; {{ $item->keterangan_selisih }}
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="text-left sm:text-right sm:px-3">
                            <span class="block text-xs text-mute">Total seharusnya</span>
                            <b class="text-sm font-semibold tabular-nums text-ink">
                                Rp {{ number_format((float) $item->total_seharusnya, 0, ',', '.') }}
                            </b>
                        </div>

                        <div class="flex items-center gap-1.5">
                            <button
                                type="button"
                                wire:click="startProcess({{ $item->id }})"
                                class="min-h-11 md:min-h-0 h-8 inline-flex items-center justify-center rounded-[8px] bg-accent px-3.5 text-xs font-semibold text-accent-foreground hover:opacity-90 active:scale-[0.98] transition cursor-pointer"
                            >
                                Proses
                            </button>
                            <button
                                type="button"
                                wire:click="startReject({{ $item->id }})"
                                class="min-h-11 md:min-h-0 h-8 inline-flex items-center justify-center rounded-[8px] bg-danger-soft px-3 text-xs font-semibold text-danger-deep dark:bg-dark-danger-soft dark:text-dark-danger-text hover:bg-danger hover:text-white active:scale-[0.98] transition cursor-pointer"
                            >
                                Tolak
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <x-admin.empty-state
                title="Tidak ada pengajuan setoran"
                description="Semua pengajuan setoran kantor dari kolektor sudah diproses."
            />
        @endif
    </section>

    {{-- Riwayat Rekonsiliasi --}}
    <section class="overflow-hidden rounded-[14px] border border-hairline bg-surface transition-colors">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-hairline px-4 py-3.5 bg-surface">
            <div>
                <h2 class="text-sm font-semibold text-ink">Riwayat Rekonsiliasi</h2>
                <p class="text-xs text-mute mt-0.5">Catatan seluruh verifikasi setoran kas kolektor ke kantor.</p>
            </div>
            <span class="hidden sm:inline-block text-xs text-mute">Klik baris untuk melihat rincian</span>
        </div>

        {{-- Tabel Desktop (>= md) --}}
        <div class="overflow-x-auto">
            <table class="hidden md:table w-full text-left text-sm border-collapse">
                <thead>
                    <tr class="bg-surface-2 text-mute border-b border-hairline">
                        <th class="px-4 py-2.5 text-xs font-medium">Tanggal</th>
                        <th class="px-4 py-2.5 text-xs font-medium">Kolektor</th>
                        <th class="px-4 py-2.5 text-right text-xs font-medium">Seharusnya</th>
                        <th class="px-4 py-2.5 text-right text-xs font-medium">Diterima</th>
                        <th class="px-4 py-2.5 text-right text-xs font-medium">Selisih</th>
                        <th class="px-4 py-2.5 text-center text-xs font-medium">Status</th>
                        <th class="px-4 py-2.5 text-right text-xs font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-hairline">
                    @forelse ($riwayat as $item)
                        <tr
                            wire:key="rekon-row-{{ $item->id }}"
                            wire:click="bukaDetail({{ $item->id }})"
                            class="cursor-pointer hover:bg-surface-2/40 transition-colors"
                            title="Klik untuk melihat rincian rekonsiliasi"
                        >
                            <td class="px-4 py-3 text-xs text-mute whitespace-nowrap tabular-nums">
                                {{ $item->tanggal_setor->translatedFormat('d M Y') }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="text-sm font-medium text-ink">{{ $item->kolektor->name ?? '-' }}</div>
                                @if ($item->diterimaOleh)
                                    <div class="text-xs text-mute">Oleh: {{ $item->diterimaOleh->name }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right tabular-nums text-body">
                                Rp {{ number_format((float) $item->total_seharusnya, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3 text-right tabular-nums font-semibold text-ink">
                                @if ($item->total_diterima !== null)
                                    Rp {{ number_format((float) $item->total_diterima, 0, ',', '.') }}
                                @else
                                    <span class="text-mute font-normal">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right tabular-nums">
                                @if ($item->selisih !== null)
                                    @if ($item->selisih > 0)
                                        <span class="font-semibold text-warning-deep">+Rp {{ number_format((float) $item->selisih, 0, ',', '.') }}</span>
                                    @elseif ($item->selisih < 0)
                                        <span class="font-semibold text-danger">Rp -{{ number_format(abs((float) $item->selisih), 0, ',', '.') }}</span>
                                    @else
                                        <span class="text-mute">Rp 0</span>
                                    @endif
                                @else
                                    <span class="text-mute">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center whitespace-nowrap">
                                <x-admin.status-chip :status="$mapStatus[$item->status] ?? ucfirst($item->status)" />
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <button
                                    type="button"
                                    wire:click.stop="bukaDetail({{ $item->id }})"
                                    class="h-8 inline-flex items-center justify-center rounded-[8px] border border-hairline bg-surface px-3 text-xs font-medium text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors cursor-pointer"
                                >
                                    Detail
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-0">
                                <x-admin.empty-state
                                    title="Belum ada riwayat rekonsiliasi"
                                    description="Semua setoran kantor yang telah diverifikasi akan tercatat di sini."
                                />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Daftar Kartu Mobile (< md) --}}
        <div data-test="kartu-riwayat" class="divide-y divide-hairline md:hidden">
            @forelse ($riwayat as $item)
                <div
                    wire:key="rekon-card-{{ $item->id }}"
                    wire:click="bukaDetail({{ $item->id }})"
                    class="p-4 space-y-3 cursor-pointer hover:bg-surface-2/40 active:scale-[0.99] transition"
                >
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <p class="text-sm font-semibold text-ink">{{ $item->kolektor->name ?? '-' }}</p>
                            <p class="text-xs text-mute mt-0.5 tabular-nums">{{ $item->tanggal_setor->translatedFormat('d M Y') }}</p>
                        </div>
                        <x-admin.status-chip :status="$mapStatus[$item->status] ?? ucfirst($item->status)" />
                    </div>

                    <div class="grid grid-cols-3 gap-2 rounded-[10px] border border-hairline bg-surface-2/60 p-2.5 text-xs">
                        <div>
                            <span class="block text-mute">Seharusnya</span>
                            <div class="mt-0.5 font-medium tabular-nums text-body">
                                Rp {{ number_format((float) $item->total_seharusnya, 0, ',', '.') }}
                            </div>
                        </div>
                        <div>
                            <span class="block text-mute">Diterima</span>
                            <div class="mt-0.5 font-semibold tabular-nums text-ink">
                                @if ($item->total_diterima !== null)
                                    Rp {{ number_format((float) $item->total_diterima, 0, ',', '.') }}
                                @else
                                    -
                                @endif
                            </div>
                        </div>
                        <div>
                            <span class="block text-mute">Selisih</span>
                            <div class="mt-0.5 font-semibold tabular-nums">
                                @if ($item->selisih !== null)
                                    @if ($item->selisih > 0)
                                        <span class="text-warning-deep">+Rp {{ number_format((float) $item->selisih, 0, ',', '.') }}</span>
                                    @elseif ($item->selisih < 0)
                                        <span class="text-danger">Rp -{{ number_format(abs((float) $item->selisih), 0, ',', '.') }}</span>
                                    @else
                                        <span class="text-mute">Rp 0</span>
                                    @endif
                                @else
                                    <span class="text-mute">-</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <x-admin.empty-state
                    title="Belum ada riwayat rekonsiliasi"
                    description="Semua setoran kantor yang telah diverifikasi akan tercatat di sini."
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

    {{-- Modal: Proses Setoran --}}
    @php
        $selectedItem = $this->selectedSubmission;
    @endphp
    @if ($processingId && $selectedItem)
        <div
            class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
            role="dialog"
            aria-modal="true"
            aria-label="Proses setoran {{ $selectedItem->kolektor->name ?? 'Kolektor' }}"
        >
            <div class="fixed inset-0 bg-black/45 transition-opacity cursor-pointer" wire:click="cancelProcess"></div>

            <div class="relative z-10 my-auto w-full max-w-[460px] overflow-hidden rounded-[14px] border border-hairline bg-surface shadow-lg">
                <div class="flex items-start justify-between gap-3 border-b border-hairline px-5 py-4">
                    <div>
                        <h3 class="text-base font-semibold text-ink leading-tight">
                            Proses setoran {{ $selectedItem->kolektor->name ?? 'Kolektor' }}
                        </h3>
                        <p class="mt-1 text-xs text-mute">
                            Total seharusnya <span class="font-semibold text-ink tabular-nums">Rp {{ number_format((float) $selectedItem->total_seharusnya, 0, ',', '.') }}</span>
                        </p>
                    </div>
                    <button
                        type="button"
                        wire:click="cancelProcess"
                        class="flex size-8 shrink-0 items-center justify-center rounded-[8px] border border-hairline text-mute hover:bg-surface-2 hover:text-ink transition cursor-pointer"
                        aria-label="Tutup dialog"
                    >
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="p-5 space-y-4">
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-ink">Total Diterima (Fisik)</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs font-semibold text-mute">Rp</span>
                            <input
                                type="number"
                                wire:model.live="processTotalDiterima"
                                class="h-10 w-full rounded-[10px] border border-hairline bg-surface pl-10 pr-4 text-sm font-semibold text-ink tabular-nums focus:border-ink focus:outline-none focus:ring-1 focus:ring-accent transition"
                                placeholder="0"
                            />
                        </div>
                        @error('processTotalDiterima') <p class="mt-1.5 text-xs font-medium text-danger">{{ $message }}</p> @enderror
                    </div>

                    @if ($processTotalDiterima !== '' && $processTotalDiterima != $selectedItem->total_seharusnya)
                        <div class="rounded-[10px] border p-3.5 {{ $processTotalDiterima > $selectedItem->total_seharusnya ? 'border-warning/25 bg-warning-soft text-warning-deep' : 'border-danger/25 bg-danger-soft text-danger-deep dark:bg-dark-danger-soft dark:text-dark-danger-text' }}">
                            <p class="text-xs font-semibold tabular-nums">
                                Selisih: Rp {{ number_format(abs((float) $processTotalDiterima - (float) $selectedItem->total_seharusnya), 0, ',', '.') }} ({{ $processTotalDiterima > $selectedItem->total_seharusnya ? 'Lebih' : 'Kurang' }})
                            </p>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold text-ink">Keterangan Selisih (Wajib)</label>
                            <textarea
                                wire:model.live="processKeterangan"
                                rows="2"
                                class="w-full rounded-[10px] border border-hairline bg-surface px-3.5 py-2.5 text-sm text-ink placeholder:text-mute focus:border-ink focus:outline-none focus:ring-1 focus:ring-accent transition"
                                placeholder="Jelaskan penyebab selisih..."
                            ></textarea>
                            @error('processKeterangan') <p class="mt-1 text-xs font-medium text-danger">{{ $message }}</p> @enderror
                        </div>
                    @endif
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-hairline bg-surface px-5 py-3.5">
                    <button
                        type="button"
                        wire:click="cancelProcess"
                        class="min-h-11 md:min-h-0 h-9 rounded-[8px] border border-hairline bg-surface px-4 text-xs font-medium text-ink hover:border-hairline-strong hover:bg-surface-2 transition cursor-pointer"
                    >
                        Batal
                    </button>
                    <button
                        type="button"
                        wire:click="processSubmission({{ $selectedItem->id }})"
                        wire:loading.attr="disabled"
                        wire:confirm="Yakin mengonfirmasi dan menyimpan hasil rekonsiliasi kas ini?"
                        class="min-h-11 md:min-h-0 h-9 rounded-[8px] bg-accent px-4 text-xs font-semibold text-accent-foreground hover:opacity-90 active:scale-[0.98] transition cursor-pointer disabled:opacity-50"
                    >
                        Konfirmasi &amp; Simpan
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- Modal: Tolak Pengajuan --}}
    @if ($rejectingId)
        <div
            class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
            role="dialog"
            aria-modal="true"
            aria-label="Tolak pengajuan?"
        >
            <div class="fixed inset-0 bg-black/45 transition-opacity cursor-pointer" wire:click="cancelReject"></div>

            <div class="relative z-10 my-auto w-full max-w-[460px] overflow-hidden rounded-[14px] border border-hairline bg-surface shadow-lg">
                <div class="flex items-start justify-between gap-3 border-b border-hairline px-5 py-4">
                    <div>
                        <h3 class="text-base font-semibold text-ink leading-tight">Tolak pengajuan?</h3>
                        <p class="mt-1 text-xs text-mute">
                            Menolak pengajuan akan mengembalikan seluruh setoran terkait ke status belum disetor.
                        </p>
                    </div>
                    <button
                        type="button"
                        wire:click="cancelReject"
                        class="flex size-8 shrink-0 items-center justify-center rounded-[8px] border border-hairline text-mute hover:bg-surface-2 hover:text-ink transition cursor-pointer"
                        aria-label="Tutup dialog"
                    >
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="p-5">
                    <label class="mb-1.5 block text-xs font-semibold text-ink">Alasan Penolakan (Wajib)</label>
                    <textarea
                        wire:model="rejectAlasan"
                        rows="3"
                        class="w-full rounded-[10px] border border-hairline bg-surface px-3.5 py-2.5 text-sm text-ink placeholder:text-mute focus:border-danger focus:outline-none focus:ring-1 focus:ring-danger transition"
                        placeholder="Jelaskan alasan penolakan..."
                    ></textarea>
                    @error('rejectAlasan') <p class="mt-1.5 text-xs font-medium text-danger">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-hairline bg-surface px-5 py-3.5">
                    <button
                        type="button"
                        wire:click="cancelReject"
                        class="min-h-11 md:min-h-0 h-9 rounded-[8px] border border-hairline bg-surface px-4 text-xs font-medium text-ink hover:border-hairline-strong hover:bg-surface-2 transition cursor-pointer"
                    >
                        Batal
                    </button>
                    <button
                        type="button"
                        wire:click="rejectSubmission"
                        wire:loading.attr="disabled"
                        wire:confirm="Yakin menolak pengajuan setoran ini?"
                        class="min-h-11 md:min-h-0 h-9 rounded-[8px] bg-danger px-4 text-xs font-semibold text-white hover:opacity-90 active:scale-[0.98] transition cursor-pointer disabled:opacity-50"
                    >
                        Tolak Pengajuan
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- Modal: Input Manual Setoran Kas --}}
    @if ($showManualModal)
        <div
            class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
            role="dialog"
            aria-modal="true"
            aria-label="Input Manual Setoran Kas"
        >
            <div class="fixed inset-0 bg-black/45 transition-opacity cursor-pointer" wire:click="closeInputManual"></div>

            <div class="relative z-10 my-auto w-full max-w-[500px] overflow-hidden rounded-[14px] border border-hairline bg-surface shadow-lg">
                <div class="flex items-start justify-between gap-3 border-b border-hairline px-5 py-4">
                    <div>
                        <h3 class="text-base font-semibold text-ink leading-tight">Input Manual Setoran Kas</h3>
                        <p class="mt-1 text-xs text-mute">Catat setoran kas kolektor yang diserahkan langsung ke kantor.</p>
                    </div>
                    <button
                        type="button"
                        wire:click="closeInputManual"
                        class="flex size-8 shrink-0 items-center justify-center rounded-[8px] border border-hairline text-mute hover:bg-surface-2 hover:text-ink transition cursor-pointer"
                        aria-label="Tutup dialog"
                    >
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="p-5 space-y-4 max-h-[75vh] overflow-y-auto">
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-ink">Kolektor</label>
                        <select
                            wire:model.live="kolektorId"
                            class="h-10 w-full rounded-[10px] border border-hairline bg-surface px-3.5 text-sm font-medium text-ink focus:border-ink focus:outline-none focus:ring-1 focus:ring-accent transition cursor-pointer"
                        >
                            <option value="">Pilih Kolektor</option>
                            @foreach ($kolektorList as $k)
                                <option value="{{ $k->id }}">{{ $k->name }} ({{ $k->no_hp }})</option>
                            @endforeach
                        </select>
                        @error('kolektorId') <p class="mt-1.5 text-xs font-medium text-danger">{{ $message }}</p> @enderror
                    </div>

                    @if ($showForm && $kolektorId)
                        <div class="rounded-[12px] border border-hairline bg-canvas/60 p-4 space-y-2">
                            <div class="flex justify-between text-xs">
                                <span class="text-mute">Setoran Masuk</span>
                                <span class="tabular-nums font-semibold text-ink">Rp {{ number_format($totalSetoranMasuk, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-xs">
                                <span class="text-mute">Penarikan Tunai</span>
                                <span class="tabular-nums font-semibold text-ink">Rp {{ number_format($totalPenarikanTunai, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between border-t border-hairline pt-2 text-sm font-semibold">
                                <span class="text-ink">Total Seharusnya</span>
                                <span class="tabular-nums text-primary">Rp {{ number_format($totalSeharusnya, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        @if (($rincianLangsung['belum']['jumlah'] ?? 0) + ($rincianLangsung['sesuai']['jumlah'] ?? 0) + ($rincianLangsung['bermasalah']['jumlah'] ?? 0) > 0)
                            <div class="rounded-[12px] border border-warning/25 bg-warning-soft p-3.5 space-y-1 text-xs text-warning-deep">
                                <p class="font-semibold">Rincian penarikan offline langsung kolektor ini</p>
                                <p class="tabular-nums">
                                    belum ditinjau {{ $rincianLangsung['belum']['jumlah'] }} (Rp {{ number_format($rincianLangsung['belum']['nominal'], 0, ',', '.') }})
                                    &middot; sesuai {{ $rincianLangsung['sesuai']['jumlah'] }} (Rp {{ number_format($rincianLangsung['sesuai']['nominal'], 0, ',', '.') }})
                                    &middot; bermasalah {{ $rincianLangsung['bermasalah']['jumlah'] }} (Rp {{ number_format($rincianLangsung['bermasalah']['nominal'], 0, ',', '.') }})
                                </p>
                            </div>
                        @endif

                        @if ($detailTransaksi->count() > 0)
                            <div>
                                <label class="mb-1.5 block text-xs font-semibold text-ink">Total Diterima (Fisik)</label>
                                <div class="relative">
                                    <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs font-semibold text-mute">Rp</span>
                                    <input
                                        type="number"
                                        wire:model="totalDiterima"
                                        class="h-10 w-full rounded-[10px] border border-hairline bg-surface pl-10 pr-4 text-sm font-semibold text-ink tabular-nums focus:border-ink focus:outline-none focus:ring-1 focus:ring-accent transition"
                                        placeholder="0"
                                    />
                                </div>
                                @error('totalDiterima') <p class="mt-1.5 text-xs font-medium text-danger">{{ $message }}</p> @enderror
                            </div>

                            @if ($totalDiterima && $totalDiterima != $totalSeharusnya)
                                <div class="rounded-[10px] border p-3.5 {{ $totalDiterima > $totalSeharusnya ? 'border-warning/25 bg-warning-soft text-warning-deep' : 'border-danger/25 bg-danger-soft text-danger-deep dark:bg-dark-danger-soft dark:text-dark-danger-text' }}">
                                    <p class="text-xs font-semibold tabular-nums">
                                        Selisih: Rp {{ number_format(abs((float) $totalDiterima - $totalSeharusnya), 0, ',', '.') }} ({{ $totalDiterima > $totalSeharusnya ? 'Lebih' : 'Kurang' }})
                                    </p>
                                </div>
                                <div>
                                    <label class="mb-1.5 block text-xs font-semibold text-ink">Keterangan Selisih (Wajib)</label>
                                    <textarea
                                        wire:model="keterangan"
                                        rows="2"
                                        class="w-full rounded-[10px] border border-hairline bg-surface px-3.5 py-2.5 text-sm text-ink placeholder:text-mute focus:border-ink focus:outline-none focus:ring-1 focus:ring-accent transition"
                                        placeholder="Jelaskan penyebab selisih..."
                                    ></textarea>
                                    @error('keterangan') <p class="mt-1 text-xs font-medium text-danger">{{ $message }}</p> @enderror
                                </div>
                            @endif
                        @else
                            <p class="rounded-[10px] border border-hairline bg-surface-2 px-3.5 py-3 text-xs text-mute text-center">
                                Tidak ada transaksi yang perlu disetor untuk kolektor ini.
                            </p>
                        @endif
                    @endif
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-hairline bg-surface px-5 py-3.5">
                    <button
                        type="button"
                        wire:click="closeInputManual"
                        class="min-h-11 md:min-h-0 h-9 rounded-[8px] border border-hairline bg-surface px-4 text-xs font-medium text-ink hover:border-hairline-strong hover:bg-surface-2 transition cursor-pointer"
                    >
                        Batal
                    </button>
                    @if ($showForm && $kolektorId && $detailTransaksi->count() > 0)
                        <button
                            type="button"
                            wire:click="submit"
                            wire:loading.attr="disabled"
                            class="min-h-11 md:min-h-0 h-9 rounded-[8px] bg-accent px-4 text-xs font-semibold text-accent-foreground hover:opacity-90 active:scale-[0.98] transition cursor-pointer disabled:opacity-50"
                        >
                            Simpan Rekonsiliasi
                        </button>
                    @endif
                </div>
            </div>
        </div>
    @endif

    {{-- Drawer Slide-over: Detail Rekonsiliasi Kas --}}
    @if ($detailId && $detailSetoran)
        <div class="fixed inset-0 z-50 flex justify-end" role="dialog" aria-modal="true" aria-label="Detail Rekonsiliasi Kas">
            <div class="fixed inset-0 bg-black/40 transition-opacity cursor-pointer" wire:click="tutupDetail"></div>

            <aside class="relative z-10 flex h-full w-full max-w-[500px] flex-col border-l border-hairline bg-surface shadow-lg">
                {{-- Header Drawer --}}
                <div class="flex items-start justify-between gap-3 border-b border-hairline bg-surface px-5 py-4 shrink-0">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-base font-semibold text-ink">Detail Rekonsiliasi Kas</h3>
                            <x-admin.status-chip :status="$mapStatus[$detailSetoran->status] ?? ucfirst($detailSetoran->status)" />
                        </div>
                        <p class="mt-0.5 text-xs text-mute tabular-nums">
                            Setoran Kantor #{{ $detailSetoran->id }} &middot; {{ $detailSetoran->tanggal_setor->translatedFormat('d F Y') }}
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
                    {{-- 1. Kolektor & Verifikator --}}
                    <div class="rounded-[12px] border border-hairline bg-canvas/50 p-4 space-y-1">
                        <h4 class="text-xs font-semibold text-ink mb-2">Informasi Setoran</h4>
                        <div class="flex items-center justify-between gap-3 py-1.5 border-b border-hairline text-xs sm:text-sm">
                            <span class="text-mute">Kolektor Penyetor</span>
                            <b class="font-medium text-ink text-right">{{ $detailSetoran->kolektor->name ?? '-' }}</b>
                        </div>
                        <div class="flex items-center justify-between gap-3 py-1.5 border-b border-hairline text-xs sm:text-sm">
                            <span class="text-mute">Kontak Kolektor</span>
                            <b class="font-medium text-ink tabular-nums text-right">{{ $detailSetoran->kolektor->no_hp ?? '-' }}</b>
                        </div>
                        <div class="flex items-center justify-between gap-3 pt-1.5 text-xs sm:text-sm">
                            <span class="text-mute">Diterima / Diverifikasi Oleh</span>
                            <b class="font-medium text-ink text-right">{{ $detailSetoran->diterimaOleh->name ?? 'Admin Kantor' }}</b>
                        </div>
                    </div>

                    {{-- 2. Ringkasan Finansial --}}
                    <div class="rounded-[12px] border border-hairline bg-canvas/50 p-4 space-y-1.5">
                        <h4 class="text-xs font-semibold text-ink mb-1">Ringkasan Kas</h4>
                        <div class="flex items-center justify-between gap-3 py-1.5 border-b border-hairline text-xs sm:text-sm">
                            <span class="text-mute">Total Seharusnya</span>
                            <b class="font-medium text-ink tabular-nums">Rp {{ number_format((float) $detailSetoran->total_seharusnya, 0, ',', '.') }}</b>
                        </div>
                        <div class="flex items-center justify-between gap-3 py-1.5 text-xs sm:text-sm">
                            <span class="text-mute">Total Diterima Fisik</span>
                            <b class="font-semibold text-ink tabular-nums">
                                @if ($detailSetoran->total_diterima !== null)
                                    Rp {{ number_format((float) $detailSetoran->total_diterima, 0, ',', '.') }}
                                @else
                                    -
                                @endif
                            </b>
                        </div>
                        <div class="flex items-center justify-between gap-3 rounded-[8px] bg-surface-2 px-3 py-2 text-xs sm:text-sm">
                            <span class="font-medium text-ink">Selisih Kas</span>
                            <b class="font-semibold tabular-nums">
                                @if ($detailSetoran->selisih !== null)
                                    @if ($detailSetoran->selisih > 0)
                                        <span class="text-warning-deep">+Rp {{ number_format((float) $detailSetoran->selisih, 0, ',', '.') }} (Lebih)</span>
                                    @elseif ($detailSetoran->selisih < 0)
                                        <span class="text-danger">Rp -{{ number_format(abs((float) $detailSetoran->selisih), 0, ',', '.') }} (Kurang)</span>
                                    @else
                                        <span class="text-primary">Rp 0 (Cocok)</span>
                                    @endif
                                @else
                                    <span class="text-mute">-</span>
                                @endif
                            </b>
                        </div>

                        @if ($detailSetoran->keterangan_selisih)
                            <div class="pt-2 text-xs space-y-1">
                                <span class="block text-mute">Catatan / Keterangan</span>
                                <p class="rounded-[8px] bg-surface-2 p-2.5 text-ink">{{ $detailSetoran->keterangan_selisih }}</p>
                            </div>
                        @endif
                    </div>

                    {{-- 3. Daftar Transaksi Setoran Nasabah Terkait --}}
                    @if ($detailSetoran->transaksiSetorans && $detailSetoran->transaksiSetorans->count() > 0)
                        <div class="rounded-[12px] border border-hairline bg-canvas/50 overflow-hidden">
                            <div class="flex items-center justify-between px-4 py-3 border-b border-hairline bg-surface">
                                <h4 class="text-xs font-semibold text-ink">Rincian Setoran Nasabah</h4>
                                <span class="text-xs text-mute tabular-nums">{{ $detailSetoran->transaksiSetorans->count() }} transaksi</span>
                            </div>
                            <div class="divide-y divide-hairline">
                                @foreach ($detailSetoran->transaksiSetorans as $trx)
                                    <div class="px-4 py-2.5 text-xs flex items-center justify-between gap-3">
                                        <div class="min-w-0">
                                            <p class="font-medium text-ink truncate">{{ $trx->nasabah->name ?? 'Nasabah' }}</p>
                                            <p class="text-mute mt-0.5 tabular-nums">
                                                {{ $trx->produk->nama ?? 'Tabungan' }} &middot; {{ $trx->tanggal_input_sistem ? $trx->tanggal_input_sistem->format('H:i') : '-' }}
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
                </div>

                {{-- Footer Drawer --}}
                <div class="border-t border-hairline bg-surface px-5 py-3.5 flex justify-end shrink-0">
                    <button
                        type="button"
                        wire:click="tutupDetail"
                        class="min-h-11 md:min-h-0 h-9 w-full md:w-auto inline-flex items-center justify-center rounded-[8px] border border-hairline bg-surface px-4 text-xs font-medium text-ink hover:border-hairline-strong hover:bg-surface-2 transition cursor-pointer"
                    >
                        Tutup
                    </button>
                </div>
            </aside>
        </div>
    @endif
</div>
