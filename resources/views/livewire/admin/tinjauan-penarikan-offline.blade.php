<div class="space-y-5">
    {{-- Header Halaman --}}
    <x-admin.page-header
        breadcrumb="Keuangan"
        title="Tinjauan Penarikan Offline"
        subtitle="Tinjau pasca-fakta penarikan tunai langsung oleh kolektor di lapangan."
    >
        <x-slot:actions>
            <a href="{{ route('admin.penarikan.index') }}" wire:navigate
               class="min-h-11 md:min-h-0 h-[38px] inline-flex items-center justify-center gap-1.5 rounded-[10px] border border-hairline bg-surface px-3.5 text-xs font-semibold text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors">
                <span>Approval Penarikan</span>
            </a>
            <a href="{{ route('admin.persetujuan.index') }}" wire:navigate
               class="min-h-11 md:min-h-0 h-[38px] inline-flex items-center justify-center gap-1.5 rounded-[10px] border border-hairline bg-surface px-3.5 text-xs font-semibold text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors">
                <span>Hub Persetujuan</span>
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
    <x-admin.kpi-grid>
        <x-admin.kpi-card
            label="Belum ditinjau"
            :value="number_format($hitungKpi['belum'] ?? 0, 0, ',', '.')"
            sub="Menunggu tinjauan pasca-fakta"
            :badge="($hitungKpi['belum'] ?? 0) > 0 ? 'Perlu tindakan' : null"
            :variant="($hitungKpi['belum'] ?? 0) > 0 ? 'warn' : 'default'"
        />
        <x-admin.kpi-card
            label="Sesuai"
            :value="number_format($hitungKpi['sesuai'] ?? 0, 0, ',', '.')"
            sub="Sudah diverifikasi sesuai"
        />
        <x-admin.kpi-card
            label="Bermasalah"
            :value="number_format($hitungKpi['bermasalah'] ?? 0, 0, ',', '.')"
            sub="Memiliki catatan ketidaksesuaian"
            :badge="($hitungKpi['bermasalah'] ?? 0) > 0 ? 'Audit' : null"
            :variant="($hitungKpi['bermasalah'] ?? 0) > 0 ? 'error' : 'default'"
        />
    </x-admin.kpi-grid>

    @php
        $statusTabs = [
            'semua' => 'Semua',
            'belum' => 'Belum ditinjau',
            'sesuai' => 'Sesuai',
            'bermasalah' => 'Bermasalah',
        ];
    @endphp

    {{-- Card Container Tabel & Filter --}}
    <x-admin.table :count="$penarikans->count()" :total="$penarikans->total()" :pagination="$penarikans->links()">
        <x-slot:toolbar>
            <x-admin.toolbar data-test="baris-filter">
                <div class="flex flex-wrap items-center gap-2">
                    <x-admin.segment
                        wire:model.live="statusFilter"
                        :selected="$statusFilter"
                        :options="$statusTabs"
                        aria-label="Status Tinjauan"
                    />
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <select
                        wire:model.live="kolektorFilter"
                        aria-label="Filter kolektor"
                        class="h-[36px] rounded-[10px] border border-hairline bg-surface-2 px-3 text-xs font-medium text-ink focus:border-ink focus:bg-surface focus:outline-none focus:ring-1 focus:ring-accent transition-colors cursor-pointer"
                    >
                        <option value="">Semua Kolektor</option>
                        @foreach ($kolektors as $k)
                            <option value="{{ $k->id }}">{{ $k->name }}</option>
                        @endforeach
                    </select>

                    <x-ui.tanggal
                        wire:model.live="dariTanggal"
                        placeholder="Dari tgl"
                        aria-label="Dari tanggal"
                        class="h-[36px] w-[130px] rounded-[10px] border border-hairline bg-surface-2 px-2.5 text-xs text-ink focus:border-ink focus:bg-surface focus:outline-none focus:ring-1 focus:ring-accent cursor-pointer"
                    />

                    <x-ui.tanggal
                        wire:model.live="sampaiTanggal"
                        placeholder="Sampai tgl"
                        aria-label="Sampai tanggal"
                        class="h-[36px] w-[130px] rounded-[10px] border border-hairline bg-surface-2 px-2.5 text-xs text-ink focus:border-ink focus:bg-surface focus:outline-none focus:ring-1 focus:ring-accent cursor-pointer"
                    />

                    @if($statusFilter !== 'semua' || $kolektorFilter !== '' || $dariTanggal !== '' || $sampaiTanggal !== '')
                        <button type="button"
                                wire:click="$set('statusFilter', 'semua'); $set('kolektorFilter', ''); $set('dariTanggal', ''); $set('sampaiTanggal', '')"
                                class="h-8 px-2.5 rounded-[8px] text-xs font-medium text-mute hover:bg-surface-2 hover:text-ink transition-colors cursor-pointer">
                            Reset
                        </button>
                    @endif
                </div>
            </x-admin.toolbar>
        </x-slot:toolbar>

        <x-slot:head>
            <th class="px-4 py-2.5 font-medium text-xs uppercase tracking-[0.04em] text-mute">Waktu</th>
            <th class="px-4 py-2.5 font-medium text-xs uppercase tracking-[0.04em] text-mute">Kolektor</th>
            <th class="px-4 py-2.5 font-medium text-xs uppercase tracking-[0.04em] text-mute">Nasabah / Produk</th>
            <th class="px-4 py-2.5 font-medium text-xs uppercase tracking-[0.04em] text-mute text-right">Nominal</th>
            <th class="px-4 py-2.5 font-medium text-xs uppercase tracking-[0.04em] text-mute">Lokasi &amp; Kas</th>
            <th class="px-4 py-2.5 font-medium text-xs uppercase tracking-[0.04em] text-mute">Catatan &amp; Bukti</th>
            <th class="px-4 py-2.5 font-medium text-xs uppercase tracking-[0.04em] text-mute text-center">Tinjauan</th>
            <th class="px-4 py-2.5 font-medium text-xs uppercase tracking-[0.04em] text-mute text-right">Aksi</th>
        </x-slot:head>

        <x-slot:body>
            @forelse ($penarikans as $item)
                <tr class="hover:bg-surface-2/60 transition-colors text-ink" data-test="baris-tinjauan-{{ $item->id }}">
                    <td class="whitespace-nowrap px-4 py-3 text-xs text-mute tabular-nums">
                        @if($item->waktu_pencairan)
                            @if($item->waktu_pencairan->isToday())
                                Hari ini {{ $item->waktu_pencairan->format('H.i') }}
                            @elseif($item->waktu_pencairan->isYesterday())
                                Kemarin {{ $item->waktu_pencairan->format('H.i') }}
                            @else
                                {{ $item->waktu_pencairan->translatedFormat('d M H.i') }}
                            @endif
                        @else
                            -
                        @endif
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-xs font-semibold text-ink">
                        {{ $item->dibayarOleh->name ?? '-' }}
                    </td>
                    <td class="px-4 py-3">
                        <button type="button"
                                wire:click="bukaDetail({{ $item->id }})"
                                class="text-left font-semibold text-ink hover:text-primary transition-colors cursor-pointer">
                            {{ $item->nasabah->name ?? '-' }}
                        </button>
                        @if($item->produk)
                            <div class="text-xs text-mute mt-0.5">{{ $item->produk->nama }}</div>
                        @endif
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 tabular-nums text-right text-sm font-medium text-ink dark:text-white">
                        Rp {{ number_format((float) $item->nominal_diminta, 0, ',', '.') }}
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-xs text-body">
                        <div>{{ $item->lokasi_pengambilan === 'kantor' ? 'Kantor' : 'Rumah Kolektor' }}</div>
                        <div class="text-xs {{ $item->mempengaruhi_kas ? 'text-danger font-medium' : 'text-mute' }}">
                            {{ $item->mempengaruhi_kas ? 'mengurangi kas' : 'tanpa dampak kas' }}
                        </div>
                    </td>
                    <td class="px-4 py-3 text-xs text-body">
                        <div class="max-w-[200px] truncate">{{ $item->catatan_kolektor ?? '-' }}</div>
                        @if ($item->bukti_path)
                            <a
                                href="{{ route('penarikan.bukti', $item) }}"
                                @click.prevent="$dispatch('buka-foto-bukti', { url: '{{ route('penarikan.bukti', $item) }}', judul: 'Bukti Penarikan Offline', keterangan: '{{ $item->nasabah?->name ?? 'Nasabah' }}' })"
                                class="text-xs font-semibold text-primary hover:underline cursor-pointer inline-block mt-0.5"
                            >
                                Lihat bukti
                            </a>
                        @endif
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-center">
                        @if ($item->hasil_tinjauan === null)
                            <x-admin.status-chip status="Belum ditinjau" />
                        @elseif ($item->hasil_tinjauan === 'sesuai')
                            <x-admin.status-chip status="Sesuai" />
                        @else
                            <x-admin.status-chip status="Bermasalah" />
                        @endif
                        @if ($item->ditinjau_oleh)
                            <div class="mt-0.5 text-xs text-mute">oleh {{ $item->ditinjauOleh->name ?? '-' }}</div>
                        @endif
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-1.5">
                            <button
                                type="button"
                                wire:click="bukaDetail({{ $item->id }})"
                                class="h-8 inline-flex items-center justify-center rounded-[8px] border border-hairline bg-surface px-2.5 text-xs font-medium text-ink transition hover:border-hairline-strong hover:bg-surface-2 cursor-pointer"
                            >
                                Detail
                            </button>
                            @if ($item->hasil_tinjauan === null)
                                <button
                                    type="button"
                                    wire:click="sesuai({{ $item->id }})"
                                    wire:confirm="Tandai penarikan ini sesuai?"
                                    class="h-8 inline-flex items-center justify-center rounded-[8px] bg-accent px-3 text-xs font-semibold text-accent-foreground transition hover:opacity-90 active:scale-[0.98] cursor-pointer"
                                >
                                    Sesuai
                                </button>
                                <button
                                    type="button"
                                    wire:click="pilihTinjauan({{ $item->id }})"
                                    class="h-8 inline-flex items-center justify-center rounded-[8px] bg-danger-soft px-3 text-xs font-semibold text-danger-deep dark:bg-dark-danger-soft dark:text-dark-danger-text transition hover:bg-danger hover:text-white active:scale-[0.98] cursor-pointer"
                                >
                                    Bermasalah
                                </button>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="p-0" data-test="tinjauan-kosong">
                        <x-admin.empty-state
                            title="Tidak ada penarikan offline pada filter ini."
                            description="Data penarikan langsung kolektor yang cocok dengan filter akan muncul di sini."
                        />
                    </td>
                </tr>
            @endforelse
        </x-slot:body>

        {{-- Kartu Mobile (< md) --}}
        <x-slot:cards>
            @forelse ($penarikans as $item)
                <div class="p-4 space-y-3" data-test="kartu-tinjauan-{{ $item->id }}">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="font-semibold text-sm text-ink">{{ $item->nasabah->name ?? '-' }}</p>
                            <p class="text-xs text-mute mt-0.5 tabular-nums">
                                {{ $item->dibayarOleh->name ?? '-' }} &middot;
                                {{ $item->waktu_pencairan ? $item->waktu_pencairan->format('d/m/Y H:i') : '-' }}
                            </p>
                        </div>
                        <span class="shrink-0 tabular-nums font-semibold text-sm text-ink">
                            Rp {{ number_format((float) $item->nominal_diminta, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="text-xs text-ink bg-surface-2 p-2.5 rounded-[10px] border border-hairline space-y-0.5">
                        <div class="text-mute">{{ $item->produk->nama ?? '-' }} &middot; {{ $item->lokasi_pengambilan === 'kantor' ? 'Kantor' : 'Rumah Kolektor' }}</div>
                        <div class="font-medium">{{ $item->catatan_kolektor ?? '-' }}</div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                        <div>
                            @if ($item->bukti_path)
                                <a
                                    href="{{ route('penarikan.bukti', $item) }}"
                                    @click.prevent="$dispatch('buka-foto-bukti', { url: '{{ route('penarikan.bukti', $item) }}', judul: 'Bukti Penarikan Offline', keterangan: '{{ $item->nasabah?->name ?? 'Nasabah' }}' })"
                                    class="font-semibold text-primary hover:underline cursor-pointer"
                                >
                                    Lihat bukti
                                </a>
                            @endif
                        </div>
                        <div>
                            @if ($item->hasil_tinjauan === null)
                                <x-admin.status-chip status="Belum ditinjau" />
                            @elseif ($item->hasil_tinjauan === 'sesuai')
                                <x-admin.status-chip status="Sesuai" />
                            @else
                                <x-admin.status-chip status="Bermasalah" />
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center gap-2 pt-2.5 border-t border-hairline">
                        <button
                            type="button"
                            wire:click="bukaDetail({{ $item->id }})"
                            class="min-h-11 flex-1 inline-flex items-center justify-center rounded-[10px] border border-hairline bg-surface px-3 text-xs font-medium text-ink transition hover:border-hairline-strong hover:bg-surface-2 cursor-pointer"
                        >
                            Detail
                        </button>
                        @if ($item->hasil_tinjauan === null)
                            <button
                                type="button"
                                wire:click="sesuai({{ $item->id }})"
                                wire:confirm="Tandai penarikan ini sesuai?"
                                class="min-h-11 flex-1 inline-flex items-center justify-center rounded-[10px] bg-accent px-3 text-xs font-semibold text-accent-foreground transition hover:opacity-90 active:scale-[0.98] cursor-pointer"
                            >
                                Sesuai
                            </button>
                            <button
                                type="button"
                                wire:click="pilihTinjauan({{ $item->id }})"
                                class="min-h-11 flex-1 inline-flex items-center justify-center rounded-[10px] bg-danger-soft px-3 text-xs font-semibold text-danger-deep dark:bg-dark-danger-soft dark:text-dark-danger-text transition hover:bg-danger hover:text-white active:scale-[0.98] cursor-pointer"
                            >
                                Bermasalah
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-0" data-test="kartu-tinjauan-kosong">
                    <x-admin.empty-state
                        title="Tidak ada penarikan offline pada filter ini."
                        description="Data penarikan langsung kolektor yang cocok dengan filter akan muncul di sini."
                    />
                </div>
            @endforelse
        </x-slot:cards>
    </x-admin.table>

    {{-- Modal Dialog Tandai Bermasalah --}}
    @if ($terpilihId !== null)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto" role="dialog" aria-modal="true" aria-label="Tandai bermasalah">
            <div class="fixed inset-0 bg-black/45 transition-opacity cursor-pointer" wire:click="batalTinjauan" aria-hidden="true"></div>

            <div class="relative w-full max-w-[460px] rounded-[16px] border border-hairline bg-surface p-5 shadow-lg transition-colors z-10 my-auto" data-test="form-bermasalah">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h3 class="text-base font-semibold text-ink leading-tight">Tandai Bermasalah</h3>
                        <p class="mt-1 text-xs text-mute leading-relaxed">Wajib mengisi alasan minimal 10 karakter.</p>
                    </div>
                    <button
                        type="button"
                        wire:click="batalTinjauan"
                        class="flex size-8 shrink-0 items-center justify-center rounded-[8px] text-mute transition hover:bg-surface-2 hover:text-ink cursor-pointer"
                        aria-label="Tutup dialog"
                    >
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="mt-4 space-y-3.5 text-left">
                    <div>
                        <label for="catatan-tinjauan" class="mb-1 block text-xs font-medium text-ink">Alasan</label>
                        <textarea
                            id="catatan-tinjauan"
                            wire:model="catatanTinjauan"
                            rows="3"
                            maxlength="255"
                            placeholder="mis. nominal tidak cocok dengan bukti tanda tangan"
                            class="w-full rounded-[10px] border border-hairline bg-surface p-2.5 text-xs text-ink placeholder-mute focus:border-danger focus:outline-none focus:ring-1 focus:ring-danger"
                        ></textarea>
                        @error('catatanTinjauan')
                            <p class="mt-1 text-xs text-danger font-medium" data-test="error-tinjauan">{{ $message }}</p>
                        @enderror
                    </div>

                    <label class="flex items-start gap-2.5 rounded-[10px] border border-hairline bg-canvas/50 p-3 text-xs text-ink cursor-pointer select-none">
                        <input type="checkbox" wire:model="bekukanKolektor" class="mt-0.5 size-4 rounded border-hairline-strong text-danger focus:ring-danger shrink-0 cursor-pointer">
                        <span class="leading-relaxed">Bekukan penarikan offline langsung kolektor ini <span class="text-mute">(disarankan)</span>.</span>
                    </label>
                </div>

                <div class="mt-5 flex items-center justify-end gap-2 pt-3 border-t border-hairline">
                    <button
                        type="button"
                        wire:click="batalTinjauan"
                        class="min-h-11 sm:min-h-0 sm:h-[38px] rounded-[10px] border border-hairline bg-surface px-4 text-xs font-medium text-ink transition hover:border-hairline-strong hover:bg-surface-2 cursor-pointer"
                    >
                        Batal
                    </button>
                    <button
                        type="button"
                        wire:click="bermasalah({{ $terpilihId }})"
                        data-test="submit-bermasalah"
                        class="min-h-11 sm:min-h-0 sm:h-[38px] rounded-[10px] bg-danger px-4 text-xs font-semibold text-white transition hover:bg-danger-hover cursor-pointer"
                    >
                        Simpan Bermasalah
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- Drawer Detail Penarikan Offline --}}
    @if($showDetail && $detailPenarikan)
        {{-- Backdrop Scrim --}}
        <div class="fixed inset-0 bg-black/40 z-40 transition-opacity" wire:click="tutupDetail"></div>

        {{-- Drawer Slide-over Panel --}}
        <aside class="fixed inset-y-0 right-0 z-50 w-full max-w-[500px] bg-surface border-l border-hairline shadow-lg flex flex-col">
            {{-- Header Drawer --}}
            <div class="flex items-start justify-between gap-3 px-5 py-4 border-b border-hairline bg-surface shrink-0">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="text-base font-semibold text-ink">Detail Penarikan Offline</h3>
                        @if ($detailPenarikan->hasil_tinjauan === null)
                            <x-admin.status-chip status="Belum ditinjau" />
                        @elseif ($detailPenarikan->hasil_tinjauan === 'sesuai')
                            <x-admin.status-chip status="Sesuai" />
                        @else
                            <x-admin.status-chip status="Bermasalah" />
                        @endif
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
                {{-- 1. Data Nasabah --}}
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
                        <x-admin.status-chip domain="mode_akses" :status="$detailPenarikan->nasabah?->mode_akses ?? 'offline'" :teks="ucfirst($detailPenarikan->nasabah?->mode_akses ?? 'Offline')" />
                    </div>
                </div>

                {{-- 2. Transaksi & Keuangan --}}
                <div class="rounded-[12px] border border-hairline bg-canvas/50 p-4 space-y-1.5">
                    <h4 class="text-xs font-semibold text-ink mb-1">Rincian Penarikan</h4>
                    <div class="flex items-center justify-between gap-3 py-1.5 border-b border-hairline text-xs sm:text-sm">
                        <span class="text-mute">Produk Tabungan</span>
                        <b class="font-medium text-ink">{{ $detailPenarikan->produk->nama ?? '-' }}</b>
                    </div>
                    <div class="flex items-center justify-between gap-3 py-1.5 text-xs sm:text-sm">
                        <span class="text-mute">Dampak Kas</span>
                        <span class="text-xs font-semibold {{ $detailPenarikan->mempengaruhi_kas ? 'text-danger' : 'text-mute' }}">
                            {{ $detailPenarikan->mempengaruhi_kas ? 'Mengurangi Kas Kolektor' : 'Tanpa Dampak Kas' }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between gap-3 rounded-[8px] bg-surface-2 px-3 py-2 text-sm">
                        <span class="font-medium text-ink">Nominal Dibayarkan</span>
                        <b class="font-semibold text-primary text-base tabular-nums">Rp {{ number_format((float) $detailPenarikan->nominal_diminta, 0, ',', '.') }}</b>
                    </div>
                </div>

                {{-- 3. Operasional Lapangan & Tinjauan --}}
                <div class="rounded-[12px] border border-hairline bg-canvas/50 p-4 space-y-1">
                    <h4 class="text-xs font-semibold text-ink mb-2">Operasional &amp; Tinjauan</h4>
                    <div class="flex items-center justify-between gap-3 py-1.5 border-b border-hairline text-xs sm:text-sm">
                        <span class="text-mute">Kolektor Pembayar</span>
                        <b class="font-medium text-ink">{{ $detailPenarikan->dibayarOleh->name ?? '-' }}</b>
                    </div>
                    <div class="flex items-center justify-between gap-3 py-1.5 border-b border-hairline text-xs sm:text-sm">
                        <span class="text-mute">Lokasi Penyerahan</span>
                        <span class="font-medium text-ink">{{ $detailPenarikan->lokasi_pengambilan === 'kantor' ? 'Kantor' : 'Rumah Kolektor' }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-3 py-1.5 border-b border-hairline text-xs sm:text-sm">
                        <span class="text-mute">Waktu Pencairan</span>
                        <span class="text-ink font-medium tabular-nums">{{ optional($detailPenarikan->waktu_pencairan)->format('d/m/Y H:i') ?? '-' }}</span>
                    </div>
                    @if($detailPenarikan->ditinjauOleh)
                        <div class="flex items-center justify-between gap-3 py-1.5 border-b border-hairline text-xs sm:text-sm">
                            <span class="text-mute">Ditinjau Oleh</span>
                            <span class="text-ink font-medium">{{ $detailPenarikan->ditinjauOleh->name }}</span>
                        </div>
                    @endif
                    @if($detailPenarikan->ditinjau_pada)
                        <div class="flex items-center justify-between gap-3 py-1.5 border-b border-hairline text-xs sm:text-sm">
                            <span class="text-mute">Waktu Tinjauan</span>
                            <span class="text-ink font-medium tabular-nums">{{ $detailPenarikan->ditinjau_pada->format('d/m/Y H:i') }}</span>
                        </div>
                    @endif
                    @if($detailPenarikan->catatan_tinjauan)
                        <div class="flex flex-col gap-1 pt-2 text-xs">
                            <span class="text-mute">Catatan Tinjauan Admin</span>
                            <p class="text-danger-deep bg-danger-soft p-2.5 rounded-[8px]">{{ $detailPenarikan->catatan_tinjauan }}</p>
                        </div>
                    @endif
                    @if($detailPenarikan->catatan_kolektor)
                        <div class="flex flex-col gap-1 pt-2 text-xs">
                            <span class="text-mute">Catatan Kolektor</span>
                            <p class="text-ink bg-surface-2 p-2.5 rounded-[8px]">{{ $detailPenarikan->catatan_kolektor }}</p>
                        </div>
                    @endif
                </div>

                {{-- 4. Lampiran Bukti --}}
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
                @if ($detailPenarikan->hasil_tinjauan === null)
                    <button
                        type="button"
                        wire:click="sesuai({{ $detailPenarikan->id }})"
                        wire:confirm="Tandai penarikan ini sesuai?"
                        class="h-9 inline-flex items-center justify-center rounded-[8px] bg-accent px-4 text-xs font-semibold text-accent-foreground transition hover:opacity-90 active:scale-[0.98] cursor-pointer"
                    >
                        Sesuai
                    </button>
                    <button
                        type="button"
                        wire:click="pilihTinjauan({{ $detailPenarikan->id }})"
                        class="h-9 inline-flex items-center justify-center rounded-[8px] bg-danger-soft px-4 text-xs font-semibold text-danger-deep dark:bg-dark-danger-soft dark:text-dark-danger-text transition hover:bg-danger hover:text-white active:scale-[0.98] cursor-pointer"
                    >
                        Bermasalah
                    </button>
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
</div>
