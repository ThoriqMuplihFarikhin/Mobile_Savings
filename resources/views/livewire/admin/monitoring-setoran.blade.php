<div class="space-y-5" data-portal="admin">
    {{-- Header Halaman --}}
    <x-admin.page-header
        breadcrumb="Operasional"
        title="Monitoring Koreksi Setoran"
        subtitle="Pantau seluruh transaksi setoran, lakukan koreksi nominal, atau batalkan setoran."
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
                href="{{ route('admin.setoran.create') }}"
                wire:navigate
                class="min-h-11 md:min-h-0 h-[38px] inline-flex items-center justify-center gap-1.5 rounded-[10px] bg-accent px-4 text-xs font-semibold text-accent-foreground hover:opacity-90 active:scale-[0.98] transition"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.25" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                <span>Catat Setoran</span>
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

    @php
        $statusTabs = [
            '' => 'Semua Status',
            'tercatat' => 'Tercatat',
            'dikoreksi' => 'Dikoreksi',
            'dibatalkan' => 'Dibatalkan',
        ];
    @endphp

    {{-- Kontainer Tabel & Kartu Mobile --}}
    <x-admin.table :count="$setoran->count()" :total="$setoran->total()" :pagination="$setoran->links()">
        <x-slot:toolbar>
            <x-admin.toolbar>
                <div class="flex flex-wrap items-center gap-2">
                    <x-admin.segment
                        wire:model.live="statusFilter"
                        :selected="$statusFilter"
                        :options="$statusTabs"
                        aria-label="Status Setoran"
                    />
                </div>

                <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                    <div class="relative min-w-[210px] flex-1 sm:flex-initial">
                        <svg class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-mute" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                        <input
                            type="text"
                            wire:model.live.debounce.300ms="search"
                            placeholder="Cari nama nasabah atau produk..."
                            aria-label="Cari nama nasabah atau produk"
                            class="h-[36px] w-full rounded-[10px] border border-hairline bg-surface-2 pl-9 pr-8 text-xs text-ink placeholder:text-mute focus:border-ink focus:bg-surface focus:outline-none focus:ring-1 focus:ring-accent transition-colors"
                        />
                        @if (!empty($search))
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

                    <div class="w-[148px]">
                        <x-ui.tanggal
                            wire:model.live="tanggalFilter"
                            placeholder="Filter tanggal"
                            aria-label="Filter tanggal setoran"
                            class="h-[36px] w-full rounded-[10px] border border-hairline bg-surface-2 px-2.5 pr-8 text-xs font-medium text-ink focus:border-ink focus:bg-surface focus:outline-none focus:ring-1 focus:ring-accent cursor-pointer"
                        />
                    </div>

                    @if ($search !== '' || $statusFilter !== '' || $tanggalFilter !== '')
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
            <th class="px-4 py-2.5 text-xs font-medium">Produk</th>
            <th class="px-4 py-2.5 text-xs font-medium text-mute text-right">Nominal</th>
            <th class="px-4 py-2.5 text-xs font-medium">Input Oleh</th>
            <th class="px-4 py-2.5 text-center text-xs font-medium">Status</th>
            <th class="px-4 py-2.5 text-right text-xs font-medium">Aksi</th>
        </x-slot:head>

        <x-slot:body>
            @forelse ($setoran as $item)
                <tr wire:key="setoran-row-{{ $item->id }}" class="hover:bg-surface-2/40 transition-colors">
                    <td class="whitespace-nowrap px-4 py-3 text-xs text-mute tabular-nums">
                        <div>{{ $item->tanggal_transaksi ? $item->tanggal_transaksi->translatedFormat('d M Y') : '-' }}</div>
                        @if ($item->tanggal_input_sistem)
                            <div class="text-[11px]">{{ $item->tanggal_input_sistem->format('H:i') }}</div>
                        @endif
                    </td>

                    <td class="px-4 py-3">
                        <div class="text-sm font-medium text-ink">{{ $item->nasabah->name ?? '-' }}</div>
                        @if ($item->nasabah?->no_hp)
                            <div class="text-xs text-mute tabular-nums">{{ $item->nasabah->no_hp }}</div>
                        @endif
                    </td>

                    <td class="whitespace-nowrap px-4 py-3 text-xs text-body">
                        {{ $item->produk->nama ?? '-' }}
                    </td>

                    <td class="whitespace-nowrap px-4 py-3 text-right">
                        <div class="tabular-nums text-right text-sm font-medium text-ink">Rp {{ number_format((float) $item->nominal, 0, ',', '.') }}</div>
                        @if ($item->nominal_asli)
                            <div class="tabular-nums text-right text-xs text-mute">Asli: Rp {{ number_format((float) $item->nominal_asli, 0, ',', '.') }}</div>
                        @endif
                    </td>

                    <td class="px-4 py-3">
                        <div class="text-xs font-medium text-ink">{{ $item->inputBy->name ?? '-' }}</div>
                        <div class="text-[11px] text-mute">
                            {{ $item->sudah_disetor_ke_kantor ? 'Sudah setor kantor' : 'Belum setor kantor' }}
                        </div>
                    </td>

                    <td class="px-4 py-3 text-center">
                        <x-admin.status-chip :status="$item->status" domain="setoran" />
                        @if ($item->alasan_koreksi)
                            <div class="mt-1 max-w-[160px] mx-auto truncate text-[11px] text-mute" title="{{ $item->alasan_koreksi }}">
                                {{ $item->alasan_koreksi }}
                            </div>
                        @endif
                    </td>

                    <td class="whitespace-nowrap px-4 py-3 text-right">
                        @if (in_array($item->status, ['tercatat', 'dikoreksi'], true))
                            <div class="inline-flex items-center justify-end gap-1.5">
                                <button
                                    type="button"
                                    wire:click="toggleKoreksi({{ $item->id }})"
                                    class="h-8 inline-flex items-center justify-center rounded-[8px] border border-hairline bg-surface px-3 text-xs font-medium text-ink transition hover:border-hairline-strong hover:bg-surface-2 cursor-pointer"
                                >
                                    Koreksi
                                </button>
                                <button
                                    type="button"
                                    wire:click="toggleBatal({{ $item->id }})"
                                    class="h-8 inline-flex items-center justify-center rounded-[8px] bg-danger-soft px-3 text-xs font-semibold text-danger-deep dark:bg-dark-danger-soft dark:text-dark-danger-text transition hover:bg-danger hover:text-white cursor-pointer"
                                >
                                    Batalkan
                                </button>
                            </div>
                        @else
                            <span class="text-xs text-mute">&mdash;</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="p-0">
                        <x-admin.empty-state
                            title="Tidak ada data setoran"
                            :description="($search !== '' || $statusFilter !== '' || $tanggalFilter !== '')
                                ? 'Tidak ada transaksi setoran yang cocok dengan filter saat ini.'
                                : 'Belum ada transaksi setoran yang tercatat.'"
                        >
                            @if ($search !== '' || $statusFilter !== '' || $tanggalFilter !== '')
                                <button
                                    type="button"
                                    wire:click="resetFilter"
                                    class="h-9 inline-flex items-center justify-center rounded-[8px] border border-hairline bg-surface px-4 text-xs font-medium text-ink hover:border-hairline-strong hover:bg-surface-2 transition cursor-pointer"
                                >
                                    Reset filter
                                </button>
                            @endif
                        </x-admin.empty-state>
                    </td>
                </tr>
            @endforelse
        </x-slot:body>

        <x-slot:cards>
            @forelse ($setoran as $item)
                <div wire:key="setoran-card-{{ $item->id }}" class="p-4 space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-ink truncate">{{ $item->nasabah->name ?? '-' }}</p>
                            <p class="text-xs text-mute tabular-nums">{{ $item->nasabah->no_hp ?? '- (offline)' }}</p>
                        </div>
                        <x-admin.status-chip :status="$item->status" domain="setoran" />
                    </div>

                    <div class="grid grid-cols-2 gap-2.5 rounded-[10px] border border-hairline bg-surface-2/60 p-3 text-xs">
                        <div>
                            <span class="block text-mute">Tanggal</span>
                            <span class="mt-0.5 block tabular-nums font-medium text-ink">
                                {{ $item->tanggal_transaksi ? $item->tanggal_transaksi->translatedFormat('d M Y') : '-' }}{{ $item->tanggal_input_sistem ? ' ' . $item->tanggal_input_sistem->format('H:i') : '' }}
                            </span>
                        </div>
                        <div>
                            <span class="block text-mute">Produk</span>
                            <span class="mt-0.5 block font-medium text-ink">{{ $item->produk->nama ?? '-' }}</span>
                        </div>
                        <div>
                            <span class="block text-mute">Nominal</span>
                            <span class="mt-0.5 block tabular-nums font-semibold text-ink">
                                Rp {{ number_format((float) $item->nominal, 0, ',', '.') }}
                            </span>
                            @if ($item->nominal_asli)
                                <span class="block tabular-nums text-[11px] text-mute">
                                    Asli: Rp {{ number_format((float) $item->nominal_asli, 0, ',', '.') }}
                                </span>
                            @endif
                        </div>
                        <div>
                            <span class="block text-mute">Input Oleh</span>
                            <span class="mt-0.5 block font-medium text-ink">{{ $item->inputBy->name ?? '-' }}</span>
                            <span class="block text-[11px] text-mute">
                                {{ $item->sudah_disetor_ke_kantor ? 'Sudah setor' : 'Belum setor' }}
                            </span>
                        </div>
                    </div>

                    @if ($item->alasan_koreksi)
                        <p class="rounded-[8px] border border-hairline bg-canvas/50 px-3 py-2 text-xs text-body">
                            <span class="font-medium text-mute">Catatan:</span> {{ $item->alasan_koreksi }}
                        </p>
                    @endif

                    @if (in_array($item->status, ['tercatat', 'dikoreksi'], true))
                        <div class="flex items-center gap-2 pt-1">
                            <button
                                type="button"
                                wire:click="toggleKoreksi({{ $item->id }})"
                                class="min-h-11 flex-1 inline-flex items-center justify-center rounded-[10px] border border-hairline bg-surface px-4 text-xs font-semibold text-ink transition hover:border-hairline-strong hover:bg-surface-2 cursor-pointer"
                            >
                                Koreksi
                            </button>
                            <button
                                type="button"
                                wire:click="toggleBatal({{ $item->id }})"
                                class="min-h-11 flex-1 inline-flex items-center justify-center rounded-[10px] bg-danger-soft px-4 text-xs font-semibold text-danger-deep dark:bg-dark-danger-soft dark:text-dark-danger-text transition hover:bg-danger hover:text-white cursor-pointer"
                            >
                                Batalkan
                            </button>
                        </div>
                    @endif
                </div>
            @empty
                <x-admin.empty-state
                    title="Tidak ada data setoran"
                    :description="($search !== '' || $statusFilter !== '' || $tanggalFilter !== '')
                        ? 'Tidak ada transaksi setoran yang cocok dengan filter saat ini.'
                        : 'Belum ada transaksi setoran yang tercatat.'"
                />
            @endforelse
        </x-slot:cards>
    </x-admin.table>

    {{-- Modal: Koreksi Setoran --}}
    @if ($showKoreksi)
        <div
            class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
            role="dialog"
            aria-modal="true"
            aria-labelledby="modal-koreksi-setoran-title"
        >
            <div class="fixed inset-0 bg-black/45 transition-opacity cursor-pointer" wire:click="$set('showKoreksi', false)" aria-hidden="true"></div>

            <div class="relative z-10 my-auto w-full max-w-md overflow-hidden rounded-[14px] border border-hairline bg-surface shadow-lg" @click.stop>
                <div class="flex items-start justify-between gap-3 border-b border-hairline px-5 py-4">
                    <div>
                        <h3 id="modal-koreksi-setoran-title" class="text-base font-semibold text-ink">Koreksi Setoran</h3>
                        <p class="mt-0.5 text-xs text-mute">Ubah nominal setoran yang sudah tercatat.</p>
                    </div>
                    <button
                        type="button"
                        wire:click="$set('showKoreksi', false)"
                        aria-label="Tutup"
                        class="flex size-8 shrink-0 items-center justify-center rounded-[8px] border border-hairline text-mute transition hover:bg-surface-2 hover:text-ink cursor-pointer"
                    >
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit="koreksi" wire:confirm="Yakin menyimpan koreksi setoran ini?">
                    <div class="p-5 space-y-4">
                        @if ($sudahDisetorTerpilih)
                            <div class="rounded-[10px] border border-warning/25 bg-warning-soft px-3.5 py-2.5 text-xs text-warning-deep">
                                Setoran ini sudah disetor ke kantor. Perubahan hanya penanda audit &mdash; kas tidak diubah otomatis.
                            </div>
                        @endif

                        <div>
                            <label class="mb-1.5 block text-xs font-medium text-ink">Nominal Baru (Rp)</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs font-semibold text-mute">Rp</span>
                                <input
                                    type="number"
                                    wire:model="nominalBaru"
                                    min="0"
                                    class="h-10 w-full rounded-[10px] border border-hairline bg-surface pl-10 pr-3.5 text-sm font-semibold tabular-nums text-ink placeholder:text-mute focus:border-ink focus:outline-none focus:ring-1 focus:ring-accent"
                                />
                            </div>
                            @error('nominalBaru') <p class="mt-1 text-xs font-medium text-danger">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-medium text-ink">Alasan Koreksi</label>
                            <textarea
                                wire:model="alasanKoreksi"
                                rows="3"
                                class="w-full rounded-[10px] border border-hairline bg-surface px-3.5 py-2.5 text-xs text-ink placeholder:text-mute focus:border-ink focus:outline-none focus:ring-1 focus:ring-accent"
                                placeholder="Jelaskan alasan koreksi..."
                            ></textarea>
                            @error('alasanKoreksi') <p class="mt-1 text-xs font-medium text-danger">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2 border-t border-hairline bg-surface px-5 py-3.5">
                        <button
                            type="button"
                            wire:click="$set('showKoreksi', false)"
                            class="min-h-11 md:min-h-0 h-9 rounded-[8px] border border-hairline bg-surface px-4 text-xs font-medium text-ink transition hover:border-hairline-strong hover:bg-surface-2 cursor-pointer"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="min-h-11 md:min-h-0 h-9 inline-flex items-center justify-center rounded-[8px] bg-accent px-5 text-xs font-semibold text-accent-foreground transition hover:opacity-90 cursor-pointer"
                        >
                            Simpan Koreksi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Modal: Batalkan Setoran --}}
    @if ($showBatal)
        <div
            class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
            role="dialog"
            aria-modal="true"
            aria-labelledby="modal-batal-setoran-title"
        >
            <div class="fixed inset-0 bg-black/45 transition-opacity cursor-pointer" wire:click="$set('showBatal', false)" aria-hidden="true"></div>

            <div class="relative z-10 my-auto w-full max-w-md overflow-hidden rounded-[14px] border border-hairline bg-surface shadow-lg" @click.stop>
                <div class="flex items-start justify-between gap-3 border-b border-hairline px-5 py-4">
                    <div>
                        <h3 id="modal-batal-setoran-title" class="text-base font-semibold text-ink">Batalkan Setoran</h3>
                        <p class="mt-0.5 text-xs text-mute">Setoran yang dibatalkan akan dikurangi dari saldo nasabah.</p>
                    </div>
                    <button
                        type="button"
                        wire:click="$set('showBatal', false)"
                        aria-label="Tutup"
                        class="flex size-8 shrink-0 items-center justify-center rounded-[8px] border border-hairline text-mute transition hover:bg-surface-2 hover:text-ink cursor-pointer"
                    >
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit="batal" wire:confirm="Yakin membatalkan setoran ini? Saldo nasabah akan dikurangi.">
                    <div class="p-5 space-y-4">
                        @if ($sudahDisetorTerpilih)
                            <div class="rounded-[10px] border border-warning/25 bg-warning-soft px-3.5 py-2.5 text-xs text-warning-deep">
                                Setoran ini sudah disetor ke kantor. Perubahan hanya penanda audit &mdash; kas tidak diubah otomatis.
                            </div>
                        @endif

                        <div>
                            <label class="mb-1.5 block text-xs font-medium text-ink">Alasan Pembatalan</label>
                            <textarea
                                wire:model="alasanBatal"
                                rows="3"
                                class="w-full rounded-[10px] border border-hairline bg-surface px-3.5 py-2.5 text-xs text-ink placeholder:text-mute focus:border-danger focus:outline-none focus:ring-1 focus:ring-danger"
                                placeholder="Jelaskan alasan pembatalan..."
                            ></textarea>
                            @error('alasanBatal') <p class="mt-1 text-xs font-medium text-danger">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2 border-t border-hairline bg-surface px-5 py-3.5">
                        <button
                            type="button"
                            wire:click="$set('showBatal', false)"
                            class="min-h-11 md:min-h-0 h-9 rounded-[8px] border border-hairline bg-surface px-4 text-xs font-medium text-ink transition hover:border-hairline-strong hover:bg-surface-2 cursor-pointer"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="min-h-11 md:min-h-0 h-9 inline-flex items-center justify-center rounded-[8px] bg-danger px-5 text-xs font-semibold text-white transition hover:opacity-90 cursor-pointer"
                        >
                            Batalkan setoran
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
