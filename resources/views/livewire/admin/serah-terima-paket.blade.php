<div class="space-y-5">
    {{-- Header Halaman --}}
    <x-admin.page-header
        breadcrumb="Operasional"
        title="Serah Terima Paket"
        subtitle="Konfirmasi penyerahan paket kepada nasabah beserta foto bukti."
    >
        @if (auth()->user()?->isAdmin())
            <x-slot:actions>
                <a href="{{ route('admin.produk.index') }}" wire:navigate
                   class="min-h-11 md:min-h-0 h-[38px] inline-flex items-center justify-center gap-1.5 rounded-[10px] border border-hairline bg-surface px-3.5 text-xs font-semibold text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors">
                    <span>Produk Tabungan</span>
                </a>
                <a href="{{ route('admin.persetujuan.index') }}" wire:navigate
                   class="min-h-11 md:min-h-0 h-[38px] inline-flex items-center justify-center gap-1.5 rounded-[10px] border border-hairline bg-surface px-3.5 text-xs font-semibold text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors">
                    <span>Hub Persetujuan</span>
                </a>
            </x-slot:actions>
        @endif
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

    {{-- Ringkasan KPI --}}
    <div class="grid grid-cols-3 gap-2 sm:gap-3.5">
        <x-admin.kpi-card
            label="Siap"
            :value="number_format($jumlahSiap, 0, ',', '.')"
            sub="Komitmen & metode sudah dipilih"
            :badge="$jumlahSiap > 0 ? 'Siap proses' : null"
            variant="default"
        />
        <x-admin.kpi-card
            label="Tertunda"
            :value="number_format($jumlahBelum, 0, ',', '.')"
            sub="Menunggu metode atau persetujuan komitmen"
            :badge="$jumlahBelum > 0 ? 'Tertunda' : null"
            :variant="$jumlahBelum > 0 ? 'warn' : 'default'"
        />
        <x-admin.kpi-card
            label="Diterima"
            :value="number_format($jumlahSudah, 0, ',', '.')"
            sub="Lengkap dengan foto bukti penyerahan"
        />
    </div>

    {{-- Kontainer Utama Daftar Serah Terima (Div-based agar konsisten desktop & mobile) --}}
    <div class="overflow-hidden rounded-[14px] border border-hairline bg-surface transition-colors">
        {{-- Toolbar: Tab Segmen Status + Pencarian + Filter Metode --}}
        <x-admin.toolbar>
            <div class="flex flex-wrap items-center gap-2">
                <x-admin.segment aria-label="Kategori serah terima" class="w-full md:w-auto">
                    <button
                        type="button"
                        wire:click="pilihFilter('siap')"
                        @class([
                            'min-h-11 md:min-h-0 md:h-7 flex-1 md:flex-none inline-flex items-center justify-center rounded-[8px] md:rounded-[7px] px-2 sm:px-3 text-xs font-medium transition cursor-pointer select-none whitespace-nowrap tabular-nums',
                            'bg-surface font-semibold text-ink shadow-xs' => $filter === 'siap',
                            'text-mute hover:text-ink' => $filter !== 'siap',
                        ])
                    >
                        <span class="sm:hidden">Siap ({{ $jumlahSiap }})</span><span class="hidden sm:inline">Siap diserahkan ({{ $jumlahSiap }})</span>
                    </button>
                    <button
                        type="button"
                        wire:click="pilihFilter('belum')"
                        @class([
                            'min-h-11 md:min-h-0 md:h-7 flex-1 md:flex-none inline-flex items-center justify-center rounded-[8px] md:rounded-[7px] px-2 sm:px-3 text-xs font-medium transition cursor-pointer select-none whitespace-nowrap tabular-nums',
                            'bg-surface font-semibold text-ink shadow-xs' => $filter === 'belum',
                            'text-mute hover:text-ink' => $filter !== 'belum',
                        ])
                    >
                        <span class="sm:hidden">Belum ({{ $jumlahBelum }})</span><span class="hidden sm:inline">Belum bisa ({{ $jumlahBelum }})</span>
                    </button>
                    <button
                        type="button"
                        wire:click="pilihFilter('sudah')"
                        @class([
                            'min-h-11 md:min-h-0 md:h-7 flex-1 md:flex-none inline-flex items-center justify-center rounded-[8px] md:rounded-[7px] px-2 sm:px-3 text-xs font-medium transition cursor-pointer select-none whitespace-nowrap tabular-nums',
                            'bg-surface font-semibold text-ink shadow-xs' => $filter === 'sudah',
                            'text-mute hover:text-ink' => $filter !== 'sudah',
                        ])
                    >
                        <span class="sm:hidden">Sudah ({{ $jumlahSudah }})</span><span class="hidden sm:inline">Sudah diterima ({{ $jumlahSudah }})</span>
                    </button>
                </x-admin.segment>
            </div>

            <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                <div class="relative min-w-[210px] flex-1 sm:flex-initial">
                    <svg class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-mute" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1010.5 18a7.5 7.5 0 006.15-3.35z" />
                    </svg>
                    <input
                        type="text"
                        wire:model.live.debounce.300ms="cari"
                        placeholder="Cari nasabah atau paket..."
                        aria-label="Cari nasabah atau paket"
                        class="h-[36px] w-full rounded-[10px] border border-hairline bg-surface-2 pl-9 pr-8 text-xs text-ink placeholder:text-mute focus:border-ink focus:bg-surface focus:outline-none focus:ring-1 focus:ring-accent transition-colors"
                    />
                    @if (!empty($cari))
                        <button
                            type="button"
                            wire:click="$set('cari', '')"
                            class="absolute right-2.5 top-1/2 -translate-y-1/2 text-mute hover:text-ink cursor-pointer"
                            aria-label="Hapus pencarian"
                        >
                            <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    @endif
                </div>

                <select
                    wire:model.live="filterMetode"
                    aria-label="Filter metode pengambilan"
                    class="h-[36px] rounded-[10px] border border-hairline bg-surface-2 px-3 text-xs font-medium text-ink focus:border-ink focus:bg-surface focus:outline-none focus:ring-1 focus:ring-accent transition-colors cursor-pointer"
                >
                    <option value="">Semua Metode</option>
                    <option value="diantar_kolektor">Diantar Kolektor</option>
                    <option value="ambil_sendiri">Ambil di Kantor</option>
                </select>

                @if (!empty($cari) || !empty($filterMetode))
                    <button
                        type="button"
                        wire:click="resetFilter"
                        class="h-[36px] inline-flex items-center gap-1 rounded-[10px] border border-hairline bg-surface px-3 text-xs font-medium text-mute hover:text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors cursor-pointer"
                    >
                        Reset
                    </button>
                @endif
            </div>
        </x-admin.toolbar>

        @if ($kepesertaan->isNotEmpty())
            {{-- Tampilan Desktop (Grid Baris, tanpa elemen <table>) --}}
            <div class="hidden md:block">
                <div class="grid grid-cols-12 gap-4 bg-surface-2 border-b border-hairline px-4 py-2.5 text-xs font-medium text-mute">
                    <div class="col-span-3">Nasabah</div>
                    <div class="col-span-3">Produk &amp; Isi Paket</div>
                    <div class="col-span-2">Metode</div>
                    <div class="col-span-2">{{ $filter === 'sudah' ? 'Penerima & Tanggal' : 'Status / Keterangan' }}</div>
                    <div class="col-span-2 text-right">Aksi</div>
                </div>

                <div class="divide-y divide-hairline">
                    @foreach ($kepesertaan as $item)
                        @php
                            $isiPaketTeks = !empty($item->produk?->isi_paket)
                                ? (is_array($item->produk->isi_paket)
                                    ? collect($item->produk->isi_paket)->pluck('nama')->filter()->implode(', ')
                                    : (string) $item->produk->isi_paket)
                                : null;
                        @endphp
                        <div class="grid grid-cols-12 gap-4 px-4 py-3 items-center hover:bg-surface-2/40 transition-colors">
                            {{-- Nasabah --}}
                            <div class="col-span-3 min-w-0">
                                @if ($filter === 'sudah')
                                    <button
                                        type="button"
                                        wire:click="bukaBukti({{ $item->id }})"
                                        class="text-left text-sm font-medium text-ink hover:text-primary transition-colors cursor-pointer truncate block max-w-full"
                                    >
                                        {{ $item->nasabah?->name ?? '-' }}
                                    </button>
                                @else
                                    <div class="text-sm font-medium text-ink truncate">{{ $item->nasabah?->name ?? '-' }}</div>
                                @endif
                                @if (!empty($item->nasabah?->no_hp))
                                    <div class="mt-0.5 text-xs text-mute tabular-nums">{{ $item->nasabah->no_hp }}</div>
                                @endif
                            </div>

                            {{-- Produk & Isi Paket --}}
                            <div class="col-span-3 min-w-0">
                                <div class="text-sm font-medium text-ink truncate">{{ $item->produk?->nama ?? '-' }}</div>
                                @if ($isiPaketTeks || !empty($item->produk?->uang_tunai))
                                    <div class="mt-0.5 flex flex-wrap items-center gap-x-2 gap-y-0.5 text-xs text-mute">
                                        @if ($isiPaketTeks)
                                            <span class="truncate max-w-[200px]" title="{{ $isiPaketTeks }}">{{ $isiPaketTeks }}</span>
                                        @endif
                                        @if (!empty($item->produk?->uang_tunai))
                                            <span class="font-medium text-ink tabular-nums">
                                                Rp {{ number_format((float) $item->produk->uang_tunai, 0, ',', '.') }}
                                            </span>
                                        @endif
                                    </div>
                                @endif
                            </div>

                            {{-- Metode --}}
                            <div class="col-span-2">
                                @if ($item->metode_pengambilan === 'diantar_kolektor')
                                    <span class="text-xs font-medium text-ink">Diantar kolektor</span>
                                @elseif ($item->metode_pengambilan === 'ambil_sendiri')
                                    <span class="text-xs font-medium text-ink">Ambil di kantor</span>
                                @else
                                    <span class="text-xs font-medium text-warning-deep">Belum dipilih</span>
                                @endif
                            </div>

                            {{-- Status / Keterangan --}}
                            <div class="col-span-2">
                                @if ($filter === 'siap')
                                    <x-admin.status-chip status="Boleh" teks="Boleh cair" />
                                @elseif ($filter === 'sudah')
                                    <div class="text-sm font-medium text-ink truncate">{{ $item->diterima_oleh ?? '-' }}</div>
                                    <div class="text-xs text-mute tabular-nums">{{ $item->tanggal_serah_terima?->translatedFormat('d M Y') ?? '-' }}</div>
                                @else
                                    @php
                                        $st = $item->statusPencairan(false);
                                    @endphp
                                    @if ($item->metode_pengambilan === null)
                                        <span class="inline-flex items-center rounded-full bg-warning-soft px-2.5 py-0.5 text-xs font-medium text-warning-deep">
                                            Belum pilih metode
                                        </span>
                                        <p class="mt-0.5 text-xs text-mute">Menunggu pilihan nasabah</p>
                                    @elseif ($st['kode'] === 'ada_tunggakan')
                                        <x-admin.status-chip status="Tunggakan" :teks="'Tunggakan ' . ($item->tunggakan_hari ?? 0) . ' hari'" />
                                        <p class="mt-0.5 text-xs text-mute tabular-nums">
                                            Kurang Rp {{ number_format($item->tunggakan_nominal ?? 0, 0, ',', '.') }}
                                        </p>
                                    @elseif ($st['kode'] === 'belum_waktunya')
                                        <span class="inline-flex items-center rounded-full bg-surface-2 border border-hairline px-2.5 py-0.5 text-xs font-medium text-mute">
                                            Belum jatuh tempo
                                        </span>
                                        <p class="mt-0.5 text-xs text-mute tabular-nums">
                                            Cair: {{ $item->produk?->tanggal_boleh_cair ? \Carbon\Carbon::parse($item->produk->tanggal_boleh_cair)->translatedFormat('d M Y') : 'Belum tiba' }}
                                        </p>
                                    @else
                                        <span class="text-xs text-mute">
                                            {{ $st['alasan'] ?? 'Lunasi tunggakan sebelum mencairkan paket.' }}
                                        </span>
                                    @endif
                                @endif
                            </div>

                            {{-- Aksi --}}
                            <div class="col-span-2 flex items-center justify-end gap-1.5">
                                @if ($filter === 'siap')
                                    <button
                                        type="button"
                                        wire:click="bukaKonfirmasi({{ $item->id }})"
                                        class="min-h-11 md:min-h-0 md:h-8 inline-flex items-center justify-center rounded-[8px] bg-accent px-3 text-xs font-semibold text-accent-foreground transition hover:opacity-90 active:scale-[0.98] cursor-pointer whitespace-nowrap"
                                    >
                                        Serah terima
                                    </button>
                                @elseif ($filter === 'sudah')
                                    <button
                                        type="button"
                                        wire:click="bukaBukti({{ $item->id }})"
                                        class="min-h-11 md:min-h-0 md:h-8 inline-flex items-center justify-center rounded-[8px] border border-hairline bg-surface px-3 text-xs font-medium text-ink transition hover:border-hairline-strong hover:bg-surface-2 cursor-pointer whitespace-nowrap"
                                    >
                                        Lihat bukti
                                    </button>
                                @else
                                    @if (!empty($item->nasabah?->no_hp))
                                        @php
                                            $waNumber = preg_replace('/^0/', '62', preg_replace('/\D/', '', $item->nasabah->no_hp));
                                            $waMsg = urlencode("Halo {$item->nasabah->name}, kami dari KawalDuit mengonfirmasi mengenai paket tabungan {$item->produk?->nama}.");
                                        @endphp
                                        <a
                                            href="https://wa.me/{{ $waNumber }}?text={{ $waMsg }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="min-h-11 md:min-h-0 md:h-8 inline-flex items-center justify-center rounded-[8px] border border-hairline bg-surface px-3 text-xs font-medium text-ink transition hover:border-hairline-strong hover:bg-surface-2 whitespace-nowrap"
                                            title="Hubungi Nasabah via WhatsApp"
                                        >
                                            Hubungi
                                        </a>
                                    @else
                                        <span class="text-xs text-mute">—</span>
                                    @endif
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Tampilan Mobile (< md, Kartu Touch-Friendly) --}}
            <div data-test="kartu-tabel" class="divide-y divide-hairline md:hidden">
                @foreach ($kepesertaan as $item)
                    @php
                        $isiPaketTeks = !empty($item->produk?->isi_paket)
                            ? (is_array($item->produk->isi_paket)
                                ? collect($item->produk->isi_paket)->pluck('nama')->filter()->implode(', ')
                                : (string) $item->produk->isi_paket)
                            : null;
                        $namaNasabah = $item->nasabah?->name ?? '-';
                        $inisial = collect(explode(' ', $namaNasabah))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
                    @endphp
                    <article class="space-y-4 p-4">
                        <div class="flex items-start gap-3">
                            <div class="flex size-11 shrink-0 items-center justify-center rounded-2xl bg-primary-soft text-sm font-bold text-on-primary-soft" aria-hidden="true">
                                {{ $inisial ?: '?' }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-ink">{{ $namaNasabah }}</p>
                                        @if (!empty($item->nasabah?->no_hp))
                                            <p class="text-xs text-mute tabular-nums">{{ $item->nasabah->no_hp }}</p>
                                        @endif
                                    </div>
                                    @if ($filter === 'siap')
                                        <x-admin.status-chip status="Boleh" teks="Boleh cair" />
                                    @elseif ($filter === 'sudah')
                                        <x-admin.status-chip status="Selesai" />
                                    @endif
                                </div>
                                <p class="mt-1 text-xs font-medium text-body">{{ $item->produk?->nama ?? '-' }}</p>
                            </div>
                        </div>

                        @if ($isiPaketTeks || !empty($item->produk?->uang_tunai))
                            <div class="flex flex-wrap items-center gap-x-2 gap-y-1 rounded-xl bg-surface-inset/50 px-3 py-2 text-xs text-mute">
                                @if ($isiPaketTeks)
                                    <span class="min-w-0 flex-1">{{ $isiPaketTeks }}</span>
                                @endif
                                @if (!empty($item->produk?->uang_tunai))
                                    <span class="shrink-0 font-semibold text-ink tabular-nums">
                                        Rp {{ number_format((float) $item->produk->uang_tunai, 0, ',', '.') }}
                                    </span>
                                @endif
                            </div>
                        @endif

                        <div class="grid grid-cols-2 gap-2.5 text-xs">
                            <div class="rounded-xl border border-hairline/70 bg-surface px-3 py-2.5">
                                <p class="text-mute">Metode</p>
                                <p class="mt-1 font-medium text-ink">
                                    {{ $item->metode_pengambilan === 'diantar_kolektor' ? 'Diantar kolektor' : ($item->metode_pengambilan === 'ambil_sendiri' ? 'Ambil di kantor' : 'Belum dipilih') }}
                                </p>
                            </div>
                            <div class="rounded-xl border border-hairline/70 bg-surface px-3 py-2.5">
                                <p class="text-mute">Terkumpul</p>
                                <p class="mt-1 font-semibold text-ink tabular-nums">
                                    Rp {{ number_format((float) $item->setoran()->where('status', '!=', 'dibatalkan')->sum('nominal'), 0, ',', '.') }}
                                </p>
                            </div>
                        </div>

                        @if ($filter === 'belum')
                            @php
                                $st = $item->statusPencairan(false);
                            @endphp
                            @if ($item->metode_pengambilan === null)
                                <div class="rounded-[12px] border border-warning/20 bg-warning-soft/40 px-3.5 py-3 text-xs text-warning-deep">
                                    <p class="font-semibold">Belum memilih metode pengambilan</p>
                                    <p class="mt-0.5 text-mute">Hubungi nasabah untuk memastikan opsi antar atau ambil sendiri.</p>
                                </div>
                            @elseif ($st['kode'] === 'ada_tunggakan')
                                <div class="rounded-[12px] border border-danger/20 bg-danger-soft/50 px-3.5 py-3 text-xs text-danger-deep dark:bg-dark-danger-soft dark:text-dark-danger-text">
                                    <p class="font-semibold">Ada tunggakan ({{ $item->tunggakan_hari ?? 0 }} hari)</p>
                                    <p class="mt-0.5 tabular-nums">Kurang Rp {{ number_format($item->tunggakan_nominal ?? 0, 0, ',', '.') }}</p>
                                </div>
                            @elseif ($st['kode'] === 'belum_waktunya')
                                <div class="rounded-[12px] border border-hairline bg-surface-2 px-3.5 py-3 text-xs">
                                    <p class="font-semibold text-ink">Belum jatuh tempo</p>
                                    <p class="mt-0.5 text-mute tabular-nums">
                                        Jadwal cair: {{ $item->produk?->tanggal_boleh_cair ? \Carbon\Carbon::parse($item->produk->tanggal_boleh_cair)->translatedFormat('d M Y') : 'Belum tiba' }}
                                    </p>
                                </div>
                            @else
                                <div class="rounded-[12px] border border-hairline bg-surface-2 px-3.5 py-3 text-xs text-mute">
                                    {{ $st['alasan'] ?? 'Lunasi tunggakan sebelum mencairkan paket.' }}
                                </div>
                            @endif
                        @elseif ($filter === 'sudah')
                            <div class="rounded-[12px] border border-hairline bg-surface-2 px-3.5 py-3 text-xs">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-mute">Diterima oleh</span>
                                    <span class="font-medium text-ink">{{ $item->diterima_oleh ?? '-' }}</span>
                                </div>
                                <div class="mt-1.5 flex items-center justify-between gap-2 border-t border-hairline/70 pt-1.5">
                                    <span class="text-mute">Tanggal serah</span>
                                    <span class="font-medium text-ink tabular-nums">{{ $item->tanggal_serah_terima?->translatedFormat('d M Y') }}</span>
                                </div>
                            </div>
                        @endif

                        <div class="pt-0.5">
                            @if ($filter === 'siap')
                                <button
                                    type="button"
                                    wire:click="bukaKonfirmasi({{ $item->id }})"
                                    class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-[12px] bg-accent px-4 text-sm font-semibold text-accent-foreground transition hover:opacity-95 active:scale-[0.99]"
                                >
                                    <flux:icon.check-circle class="size-4" aria-hidden="true" />
                                    Serah terima
                                </button>
                            @elseif ($filter === 'sudah')
                                <button
                                    type="button"
                                    wire:click="bukaBukti({{ $item->id }})"
                                    class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-[12px] border border-hairline bg-surface px-4 text-sm font-semibold text-ink transition hover:border-hairline-strong hover:bg-surface-2 active:scale-[0.99]"
                                >
                                    <flux:icon.photo class="size-4" aria-hidden="true" />
                                    Lihat bukti
                                </button>
                            @elseif ($filter === 'belum' && !empty($item->nasabah?->no_hp))
                                @php
                                    $waNumber = preg_replace('/^0/', '62', preg_replace('/\D/', '', $item->nasabah->no_hp));
                                    $waMsg = urlencode("Halo {$item->nasabah->name}, kami dari KawalDuit mengonfirmasi mengenai paket tabungan {$item->produk?->nama}.");
                                @endphp
                                <a
                                    href="https://wa.me/{{ $waNumber }}?text={{ $waMsg }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-[12px] border border-hairline bg-surface px-4 text-sm font-semibold text-ink transition hover:border-hairline-strong hover:bg-surface-2"
                                >
                                    <flux:icon.chat-bubble-left-right class="size-4" aria-hidden="true" />
                                    Hubungi via WhatsApp
                                </a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            {{-- Empty State Tunggal (Desktop & Mobile) --}}
            <x-admin.empty-state
                title="Tidak ada kepesertaan"
                :description="(!empty($cari) || !empty($filterMetode))
                    ? 'Tidak ada data kepesertaan yang cocok dengan filter saat ini.'
                    : 'Belum ada paket di kategori ini.'"
            >
                @if (empty($cari) && empty($filterMetode))
                    @if ($filter === 'siap' && $jumlahBelum > 0)
                        <button
                            type="button"
                            wire:click="pilihFilter('belum')"
                            class="min-h-11 md:min-h-0 h-9 inline-flex items-center justify-center gap-1.5 rounded-[10px] border border-warning/30 bg-warning-soft px-4 text-xs font-semibold text-warning-deep transition hover:opacity-90 cursor-pointer"
                        >
                            Lihat {{ $jumlahBelum }} paket tertunda
                        </button>
                    @elseif ($filter === 'belum' && $jumlahSiap > 0)
                        <button
                            type="button"
                            wire:click="pilihFilter('siap')"
                            class="min-h-11 md:min-h-0 h-9 inline-flex items-center justify-center gap-1.5 rounded-[10px] bg-accent px-4 text-xs font-semibold text-accent-foreground transition hover:opacity-90 cursor-pointer"
                        >
                            Buka {{ $jumlahSiap }} paket siap diserahkan
                        </button>
                    @endif
                @else
                    <button
                        type="button"
                        wire:click="resetFilter"
                        class="min-h-11 md:min-h-0 h-9 inline-flex items-center justify-center gap-1.5 rounded-[10px] border border-hairline bg-surface px-4 text-xs font-medium text-ink transition hover:border-hairline-strong hover:bg-surface-2 cursor-pointer"
                    >
                        Reset filter pencarian
                    </button>
                @endif
            </x-admin.empty-state>
        @endif

        {{-- Footer Kontainer --}}
        <div class="border-t border-hairline px-4 py-2.5 text-xs text-mute flex flex-wrap items-center justify-between gap-2 bg-surface">
            <span class="tabular-nums">Menampilkan {{ $kepesertaan->count() }} data</span>
            <span>
                Kategori:
                <b class="font-medium text-ink">
                    {{ $filter === 'siap' ? 'Siap diserahkan' : ($filter === 'belum' ? 'Belum bisa diserahkan' : 'Sudah diterima') }}
                </b>
            </span>
        </div>
    </div>

    {{-- Modal Konfirmasi Serah Terima --}}
    @if ($konfirmasiId && $konfirmasiItem)
        <div
            class="fixed inset-0 z-50 flex items-end justify-center bg-black/45 p-0 sm:items-center sm:p-4"
            x-data="kompresFoto"
            role="dialog"
            aria-modal="true"
            aria-labelledby="modal-title"
        >
            <div class="fixed inset-0" wire:click="batalKonfirmasi" aria-hidden="true"></div>
            <div class="relative flex w-full max-w-lg max-h-[92vh] flex-col overflow-hidden rounded-t-[20px] border border-hairline bg-surface shadow-lg sm:max-h-[90vh] sm:rounded-[14px]">
                <div class="flex justify-center pt-2 pb-0 sm:hidden" aria-hidden="true">
                    <span class="h-1 w-10 rounded-full bg-hairline-strong/60"></span>
                </div>
                {{-- Header Modal --}}
                <div class="flex items-start justify-between gap-3 border-b border-hairline px-5 py-4 shrink-0">
                    <div class="min-w-0">
                        <h2 id="modal-title" class="text-base font-semibold text-ink">Serah terima paket</h2>
                        <p class="mt-0.5 text-xs text-mute truncate">
                            {{ $konfirmasiItem->nasabah?->name ?? '-' }} &middot; {{ $konfirmasiItem->produk?->nama ?? '-' }}
                        </p>
                    </div>
                    <button
                        type="button"
                        wire:click="batalKonfirmasi"
                        class="inline-flex size-11 shrink-0 items-center justify-center rounded-[10px] border border-hairline text-mute transition hover:bg-surface-2 hover:text-ink cursor-pointer"
                        aria-label="Tutup modal"
                    >
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Body Form --}}
                <div class="flex-1 overflow-y-auto p-5 space-y-4">
                    @php
                        $terkumpul = (float) ($konfirmasiTerkumpul ?? 0);
                        $target = $konfirmasiItem->targetKepesertaan();
                        $sisaTarget = $target !== null ? max(0, round($target - $terkumpul, 2)) : null;
                        $bolehNormal = (bool) ($konfirmasiPencairan['boleh'] ?? false);
                    @endphp

                    {{-- Ringkasan Kepesertaan --}}
                    <div class="rounded-[12px] border border-hairline bg-canvas/60 p-4 text-xs space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-semibold text-ink">Ringkasan kepesertaan</span>
                            <span @class([
                                'rounded-full px-2.5 py-0.5 text-xs font-medium',
                                'bg-primary-soft text-on-primary-soft' => $bolehNormal,
                                'bg-warning-soft text-warning-deep' => !$bolehNormal,
                            ])>
                                {{ $bolehNormal ? 'Bisa diserahkan' : 'Perlu opsi penyelesaian' }}
                            </span>
                        </div>
                        <div class="grid grid-cols-3 gap-3 border-t border-hairline pt-2.5">
                            <div>
                                <span class="block text-mute">Terkumpul</span>
                                <span class="mt-0.5 block font-semibold text-ink tabular-nums">Rp {{ number_format($terkumpul, 0, ',', '.') }}</span>
                            </div>
                            <div>
                                <span class="block text-mute">Target</span>
                                <span class="mt-0.5 block font-semibold text-ink tabular-nums">{{ $target !== null ? 'Rp '.number_format($target, 0, ',', '.') : '-' }}</span>
                            </div>
                            <div>
                                <span class="block text-mute">Sisa target</span>
                                <span class="mt-0.5 block font-semibold text-ink tabular-nums">{{ $sisaTarget !== null ? 'Rp '.number_format($sisaTarget, 0, ',', '.') : '-' }}</span>
                            </div>
                        </div>
                        @if (!$bolehNormal && !empty($konfirmasiPencairan['alasan']))
                            <p class="rounded-[8px] bg-warning-soft/60 px-2.5 py-1.5 text-xs text-warning-deep">
                                {{ $konfirmasiPencairan['alasan'] }}
                            </p>
                        @endif
                    </div>

                    {{-- Opsi Penyelesaian --}}
                    <div class="space-y-2">
                        <div>
                            <label class="block text-xs font-semibold text-ink">Opsi penyelesaian</label>
                            <p class="mt-0.5 text-xs text-mute">Pilih opsi penyelesaian yang disetujui admin. Kolektor melaksanakan sesuai perintah admin.</p>
                        </div>
                        <div class="space-y-2">
                            <label @class([
                                'flex items-start gap-2.5 rounded-[10px] border p-3 text-xs transition-colors cursor-pointer',
                                'border-primary bg-primary-soft/20' => $opsiPenyelesaian === 'normal',
                                'border-hairline bg-surface hover:border-hairline-strong' => $opsiPenyelesaian !== 'normal',
                                'opacity-60 cursor-not-allowed' => !$bolehNormal,
                            ])>
                                <input type="radio" wire:model.live="opsiPenyelesaian" value="normal" class="mt-0.5 accent-primary" @disabled(!$bolehNormal)>
                                <span>
                                    <span class="font-semibold text-ink">Serah terima normal</span>
                                    <span class="mt-0.5 block text-mute">Semua barang diserahkan. Hanya tersedia jika syarat normal terpenuhi.</span>
                                </span>
                            </label>

                            <label @class([
                                'flex items-start gap-2.5 rounded-[10px] border p-3 text-xs transition-colors cursor-pointer',
                                'border-primary bg-primary-soft/20' => $opsiPenyelesaian === 'cair_uang',
                                'border-hairline bg-surface hover:border-hairline-strong' => $opsiPenyelesaian !== 'cair_uang',
                            ])>
                                <input type="radio" wire:model.live="opsiPenyelesaian" value="cair_uang" class="mt-0.5 accent-primary">
                                <span>
                                    <span class="font-semibold text-ink">Cairkan jadi uang (opsi 1)</span>
                                    <span class="mt-0.5 block text-mute">Nasabah menerima 90% dari terkumpul, komisi 10% masuk sistem.</span>
                                </span>
                            </label>

                            <label @class([
                                'flex items-start gap-2.5 rounded-[10px] border p-3 text-xs transition-colors cursor-pointer',
                                'border-primary bg-primary-soft/20' => $opsiPenyelesaian === 'lunasi_sisa',
                                'border-hairline bg-surface hover:border-hairline-strong' => $opsiPenyelesaian !== 'lunasi_sisa',
                            ])>
                                <input type="radio" wire:model.live="opsiPenyelesaian" value="lunasi_sisa" class="mt-0.5 accent-primary">
                                <span>
                                    <span class="font-semibold text-ink">Lunasi sisa, ambil semua paket (opsi 2a)</span>
                                    <span class="mt-0.5 block text-mute">Catat setoran lunas sisa + serah terima normal dalam satu aksi.</span>
                                </span>
                            </label>

                            <label @class([
                                'flex items-start gap-2.5 rounded-[10px] border p-3 text-xs transition-colors cursor-pointer',
                                'border-primary bg-primary-soft/20' => $opsiPenyelesaian === 'sebagian_barang',
                                'border-hairline bg-surface hover:border-hairline-strong' => $opsiPenyelesaian !== 'sebagian_barang',
                            ])>
                                <input type="radio" wire:model.live="opsiPenyelesaian" value="sebagian_barang" class="mt-0.5 accent-primary">
                                <span>
                                    <span class="font-semibold text-ink">Ambil sebagian barang (opsi 2b)</span>
                                    <span class="mt-0.5 block text-mute">Pilih item barang yang diserahkan. Bisa acak sesuai budget atau pilih manual; selisih bayar + komisi mengikuti aturan 2b.</span>
                                </span>
                            </label>
                        </div>
                        @error('opsiPenyelesaian') <p class="text-xs font-semibold text-danger">{{ $message }}</p> @enderror
                    </div>

                    @if ($opsiPenyelesaian === 'cair_uang')
                        @php
                            $komisiCair = round($terkumpul * 0.10, 2);
                            $diterimaCair = round($terkumpul - $komisiCair, 2);
                        @endphp
                        <div class="rounded-[12px] border border-primary/25 bg-primary-soft/20 p-3.5 text-xs space-y-1.5">
                            <p class="font-semibold text-ink">Ringkasan opsi 1</p>
                            <div class="flex justify-between text-mute">
                                <span>Terkumpul</span>
                                <span class="tabular-nums">Rp {{ number_format($terkumpul, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-mute">
                                <span>Komisi sistem (10%)</span>
                                <span class="tabular-nums">Rp {{ number_format($komisiCair, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between border-t border-hairline pt-1.5 font-semibold text-ink">
                                <span>Diterima nasabah</span>
                                <span class="tabular-nums">Rp {{ number_format($diterimaCair, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @endif

                    @if ($opsiPenyelesaian === 'lunasi_sisa')
                        @php
                            $sisaPelunasan = max(0.0, round((float) ($target ?? 0) - $terkumpul, 2));
                        @endphp
                        <div class="rounded-[12px] border border-primary/25 bg-primary-soft/15 p-3.5 text-xs space-y-2.5">
                            <p class="font-semibold text-ink">Pelunasan sisa (opsi 2a)</p>
                            <div class="space-y-1">
                                <div class="flex justify-between text-mute">
                                    <span>Target</span>
                                    <span class="tabular-nums">{{ $target !== null ? 'Rp '.number_format($target, 0, ',', '.') : '-' }}</span>
                                </div>
                                <div class="flex justify-between text-mute">
                                    <span>Terkumpul saat ini</span>
                                    <span class="tabular-nums">Rp {{ number_format($terkumpul, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between border-t border-hairline pt-1 font-semibold text-ink">
                                    <span>Sisa perlu dilunasi</span>
                                    <span class="tabular-nums">Rp {{ number_format($sisaPelunasan, 0, ',', '.') }}</span>
                                </div>
                            </div>
                            <div>
                                <label for="nominalPelunasanSisaInput" class="mb-1 block text-xs font-semibold text-ink">Nominal setoran pelunasan (Rp)</label>
                                <input
                                    id="nominalPelunasanSisaInput"
                                    type="text"
                                    wire:model="nominalPelunasanSisaInput"
                                    class="h-[38px] w-full rounded-[10px] border border-hairline bg-surface px-3 text-xs text-ink tabular-nums focus:border-ink focus:outline-none focus:ring-1 focus:ring-accent"
                                    placeholder="{{ number_format($sisaPelunasan, 0, ',', '.') }}"
                                />
                                <p class="mt-1 text-xs text-mute">Sistem mencatat setoran pelunasan terverifikasi, lalu menyelesaikan serah terima normal dalam satu aksi.</p>
                                @error('nominalPelunasanSisaInput') <p class="mt-1 text-xs font-semibold text-danger">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    @endif

                    @if ($opsiPenyelesaian === 'sebagian_barang')
                        <div class="rounded-[12px] border border-primary/25 bg-primary-soft/15 p-3.5 text-xs space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <p class="font-semibold text-ink">Pilih barang diserahkan</p>
                                <button
                                    type="button"
                                    wire:click="acakBarangSesuaiBudget"
                                    class="min-h-11 md:min-h-0 h-8 inline-flex items-center rounded-[8px] border border-hairline bg-surface px-3 text-xs font-semibold text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors cursor-pointer"
                                >
                                    Acak sesuai budget
                                </button>
                            </div>

                            <div class="space-y-1.5">
                                @forelse ($barangDipilih as $i => $barang)
                                    <label class="flex items-start gap-2.5 rounded-[8px] border border-hairline bg-surface p-2.5 cursor-pointer hover:border-hairline-strong transition-colors">
                                        <input type="checkbox" wire:model.live="barangDipilih.{{ $i }}.dipilih" class="mt-0.5 accent-primary">
                                        <span class="flex-1 flex items-center justify-between gap-2">
                                            <span class="font-medium text-ink">
                                                {{ is_array($barang['nama'] ?? '') ? implode(', ', $barang['nama']) : ($barang['nama'] ?? '-') }}
                                            </span>
                                            <span class="font-medium text-ink tabular-nums shrink-0">
                                                Rp {{ number_format((float) (is_array($barang['harga'] ?? 0) ? 0 : ($barang['harga'] ?? 0)), 0, ',', '.') }}
                                            </span>
                                        </span>
                                    </label>
                                @empty
                                    <p class="text-xs text-mute">Isi paket belum memiliki harga barang yang dapat dipilih.</p>
                                @endforelse
                            </div>

                            <div class="rounded-[8px] border border-hairline bg-surface p-3 space-y-1">
                                <div class="flex justify-between text-mute">
                                    <span>Total harga barang dipilih</span>
                                    <span class="tabular-nums">Rp {{ number_format($ringkasanSebagianBarang['total_harga'], 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between text-mute">
                                    <span>Saldo terkumpul</span>
                                    <span class="tabular-nums">Rp {{ number_format($terkumpul, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between text-mute">
                                    <span>Selisih bayar nasabah</span>
                                    <span class="tabular-nums">Rp {{ number_format($ringkasanSebagianBarang['selisih'], 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between border-t border-hairline pt-1 font-semibold text-ink">
                                    <span>Komisi sistem (5A)</span>
                                    <span class="tabular-nums">Rp {{ number_format($ringkasanSebagianBarang['komisi'], 0, ',', '.') }}</span>
                                </div>
                            </div>

                            @if ($ringkasanSebagianBarang['selisih'] > 0)
                                <div>
                                    <label for="nominalSelisihBayarInput" class="mb-1 block text-xs font-semibold text-ink">
                                        Konfirmasi selisih bayar lunas (Rp)
                                    </label>
                                    <input
                                        id="nominalSelisihBayarInput"
                                        type="text"
                                        wire:model="nominalSelisihBayarInput"
                                        class="h-[38px] w-full rounded-[10px] border border-hairline bg-surface px-3 text-xs text-ink tabular-nums focus:border-ink focus:outline-none focus:ring-1 focus:ring-accent"
                                        placeholder="{{ number_format($ringkasanSebagianBarang['selisih'], 0, ',', '.') }}"
                                    />
                                    <p class="mt-1 text-xs text-mute">
                                        Isi nominal selisih yang dibayar tunai nasabah saat serah terima. Sistem mencatat setoran selisih terverifikasi.
                                    </p>
                                </div>
                            @endif
                        </div>
                    @endif

                    {{-- Catatan Keputusan Nasabah --}}
                    <div>
                        <label for="catatanPilihanNasabah" class="mb-1 block text-xs font-semibold text-ink">
                            Catatan keputusan (opsional)
                        </label>
                        <textarea
                            id="catatanPilihanNasabah"
                            wire:model="catatanPilihanNasabah"
                            rows="2"
                            class="w-full rounded-[10px] border border-hairline bg-surface px-3.5 py-2.5 text-xs text-ink placeholder:text-mute focus:border-ink focus:outline-none focus:ring-1 focus:ring-accent"
                            placeholder="Contoh: Nasabah memilih opsi 2b, disetujui admin."
                        ></textarea>
                        @error('catatanPilihanNasabah') <p class="mt-1 text-xs font-semibold text-danger">{{ $message }}</p> @enderror
                    </div>

                    {{-- Diterima Oleh --}}
                    <div>
                        <label for="diterimaOleh" class="mb-1 block text-xs font-semibold text-ink">Diterima oleh</label>
                        <input
                            id="diterimaOleh"
                            type="text"
                            wire:model="diterimaOleh"
                            class="h-[38px] w-full rounded-[10px] border border-hairline bg-surface px-3.5 text-xs text-ink placeholder:text-mute focus:border-ink focus:outline-none focus:ring-1 focus:ring-accent"
                            placeholder="Contoh: {{ $konfirmasiItem->nasabah?->name }} (Nasabah) / Istri"
                        />

                        <div class="mt-2 flex flex-wrap gap-1.5">
                            <button
                                type="button"
                                @click="$wire.set('diterimaOleh', '{{ addslashes($konfirmasiItem->nasabah?->name ?? '') }}')"
                                class="inline-flex min-h-11 items-center rounded-full border border-hairline bg-surface px-3.5 text-xs font-medium text-mute transition hover:border-hairline-strong hover:text-ink cursor-pointer"
                            >
                                + Nasabah Sendiri
                            </button>
                            <button
                                type="button"
                                @click="$wire.set('diterimaOleh', 'Pasangan (Suami/Istri)')"
                                class="inline-flex min-h-11 items-center rounded-full border border-hairline bg-surface px-3.5 text-xs font-medium text-mute transition hover:border-hairline-strong hover:text-ink cursor-pointer"
                            >
                                + Pasangan
                            </button>
                            <button
                                type="button"
                                @click="$wire.set('diterimaOleh', 'Keluarga Serumah')"
                                class="inline-flex min-h-11 items-center rounded-full border border-hairline bg-surface px-3.5 text-xs font-medium text-mute transition hover:border-hairline-strong hover:text-ink cursor-pointer"
                            >
                                + Keluarga Serumah
                            </button>
                        </div>
                        @error('diterimaOleh') <p class="mt-1 text-xs font-semibold text-danger">{{ $message }}</p> @enderror
                    </div>

                    {{-- Tanggal Serah Terima --}}
                    <div>
                        <label for="tanggalSerahTerima" class="mb-1 block text-xs font-semibold text-ink">Tanggal serah terima</label>
                        <x-ui.tanggal wire:model="tanggalSerahTerima" :max="now()->toDateString()" id="tanggalSerahTerima" />
                        @error('tanggalSerahTerima') <p class="mt-1 text-xs font-semibold text-danger">{{ $message }}</p> @enderror
                    </div>

                    {{-- Foto Bukti --}}
                    <div>
                        <label for="buktiFoto" class="mb-1 block text-xs font-semibold text-ink">
                            Foto bukti terlampir (JPG/PNG/WebP, maks. 5 MB)
                        </label>
                        <p class="text-xs text-mute mb-2.5">
                            Ambil foto langsung di hadapan penerima atau pilih file dari galeri HP (maks 5 MB).
                        </p>

                        <input id="buktiFoto" x-ref="kameraInput" type="file" accept="image/*" capture
                            x-on:change="proses($event.target)"
                            class="sr-only" />

                        <input id="buktiFotoGaleri" x-ref="galeriInput" type="file" accept="image/jpeg,image/png,image/webp,image/*"
                            x-on:change="proses($event.target)"
                            class="sr-only" />

                        <div class="flex gap-2" x-show="!pratinjauUrl && !@js((bool)$buktiFoto)">
                            <button
                                type="button"
                                x-on:click="$refs.kameraInput.click()"
                                class="flex-1 inline-flex min-h-11 items-center justify-center gap-1.5 rounded-[10px] border border-hairline bg-surface-2 px-3 text-xs font-medium text-ink transition hover:border-hairline-strong hover:bg-surface cursor-pointer"
                            >
                                Ambil Foto Kamera
                            </button>
                            <button
                                type="button"
                                x-on:click="$refs.galeriInput.click()"
                                class="flex-1 inline-flex min-h-11 items-center justify-center gap-1.5 rounded-[10px] border border-hairline bg-surface-2 px-3 text-xs font-medium text-ink transition hover:border-hairline-strong hover:bg-surface cursor-pointer"
                            >
                                Pilih dari Galeri
                            </button>
                        </div>

                        <p x-show="sedangKompres" style="display:none" class="mt-2 text-xs font-medium text-info">
                            Mengompres foto...
                        </p>

                        <div x-show="pratinjauUrl || @js((bool)$buktiFoto)" style="display:none" class="mt-2.5">
                            <div class="overflow-hidden rounded-[12px] border border-hairline bg-surface-2">
                                <template x-if="pratinjauUrl">
                                    <img :src="pratinjauUrl" alt="Pratinjau Foto Bukti" class="max-h-56 w-full object-cover">
                                </template>
                                @if ($buktiFoto)
                                    <div x-show="!pratinjauUrl">
                                        <img src="{{ $buktiFoto->temporaryUrl() }}" alt="Pratinjau Foto Bukti" class="max-h-56 w-full object-cover">
                                    </div>
                                @endif
                                <div class="flex items-center justify-between gap-2 border-t border-hairline bg-surface px-3 py-2">
                                    <span class="text-xs font-medium text-primary">Foto bukti siap diunggah</span>
                                    <button
                                        type="button"
                                        x-on:click="hapusFoto()"
                                        class="inline-flex min-h-11 items-center gap-1 rounded-[8px] border border-danger/30 bg-danger-soft px-3 text-xs font-semibold text-danger-deep dark:bg-dark-danger-soft dark:text-dark-danger-text transition hover:bg-danger hover:text-white cursor-pointer"
                                    >
                                        Ganti
                                    </button>
                                </div>
                            </div>
                        </div>

                        @error('buktiFoto') <p class="mt-1 text-xs font-semibold text-danger">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Footer Modal --}}
                <div class="flex items-center justify-end gap-2 border-t border-hairline bg-surface px-5 py-3.5 shrink-0">
                    <button
                        type="button"
                        wire:click="batalKonfirmasi"
                        class="min-h-11 rounded-[10px] border border-hairline bg-surface px-4 text-xs font-medium text-ink transition hover:border-hairline-strong hover:bg-surface-2 cursor-pointer"
                    >
                        Batal
                    </button>
                    <button
                        type="button"
                        wire:click="konfirmasi({{ $konfirmasiId }})"
                        class="min-h-11 inline-flex items-center justify-center rounded-[10px] bg-accent px-5 text-xs font-semibold text-accent-foreground transition hover:opacity-90 active:scale-[0.98] disabled:opacity-60 cursor-pointer"
                        wire:loading.attr="disabled"
                        wire:target="konfirmasi"
                    >
                        <span wire:loading.remove wire:target="konfirmasi">Konfirmasi serah terima</span>
                        <span wire:loading wire:target="konfirmasi">Menyimpan...</span>
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- Drawer Slide-Over Bukti Serah Terima --}}
    @if ($detailBuktiId && $detailBuktiItem)
        <div class="fixed inset-0 z-50 flex justify-end" role="dialog" aria-modal="true" aria-labelledby="drawer-bukti-title">
            <div class="fixed inset-0 bg-black/40 transition-opacity cursor-pointer" wire:click="tutupBukti"></div>

            <aside class="relative z-10 flex h-full w-full max-w-[500px] flex-col border-l border-hairline bg-surface shadow-lg">
                {{-- Header Drawer --}}
                <div class="flex items-start justify-between gap-3 border-b border-hairline bg-surface px-5 py-4 shrink-0">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 id="drawer-bukti-title" class="text-base font-semibold text-ink">Bukti Serah Terima</h3>
                            <x-admin.status-chip status="Selesai" />
                        </div>
                        <p class="mt-0.5 text-xs text-mute truncate">
                            {{ $detailBuktiItem->nasabah?->name ?? '-' }} &middot; {{ $detailBuktiItem->produk?->nama ?? '-' }}
                        </p>
                    </div>
                    <button
                        type="button"
                        wire:click="tutupBukti"
                        class="inline-flex size-11 shrink-0 items-center justify-center rounded-[10px] border border-hairline text-mute transition hover:bg-surface-2 hover:text-ink cursor-pointer"
                        aria-label="Tutup"
                    >
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Isi Drawer --}}
                <div class="flex-1 overflow-y-auto p-5 space-y-4 text-sm">
                    {{-- 1. Informasi Verifikasi & Penyerahan --}}
                    <div class="rounded-[12px] border border-hairline bg-canvas/50 p-4 space-y-1">
                        <h4 class="text-xs font-semibold text-ink mb-2">Diverifikasi Fisik Paket</h4>
                        <div class="flex items-center justify-between gap-3 py-1.5 border-b border-hairline text-xs sm:text-sm">
                            <span class="text-mute">Nasabah</span>
                            <b class="font-medium text-ink text-right">{{ $detailBuktiItem->nasabah?->name ?? '-' }}</b>
                        </div>
                        <div class="flex items-center justify-between gap-3 py-1.5 border-b border-hairline text-xs sm:text-sm">
                            <span class="text-mute">Produk</span>
                            <b class="font-medium text-ink text-right">{{ $detailBuktiItem->produk?->nama ?? '-' }}</b>
                        </div>
                        <div class="flex items-center justify-between gap-3 py-1.5 border-b border-hairline text-xs sm:text-sm">
                            <span class="text-mute">Diserahkan oleh</span>
                            <b class="font-medium text-ink text-right">{{ $diserahkanOleh ?? '-' }}</b>
                        </div>
                        <div class="flex items-center justify-between gap-3 py-1.5 border-b border-hairline text-xs sm:text-sm">
                            <span class="text-mute">Diterima oleh</span>
                            <b class="font-medium text-ink text-right">{{ $detailBuktiItem->diterima_oleh ?? '-' }}</b>
                        </div>
                        <div class="flex items-center justify-between gap-3 py-1.5 border-b border-hairline text-xs sm:text-sm">
                            <span class="text-mute">Tanggal serah</span>
                            <b class="font-medium text-ink text-right tabular-nums">
                                {{ $detailBuktiItem->tanggal_serah_terima?->translatedFormat('d M Y') ?? '-' }}
                            </b>
                        </div>
                        <div class="flex items-center justify-between gap-3 pt-1.5 text-xs sm:text-sm">
                            <span class="text-mute">Metode</span>
                            <b class="font-medium text-ink text-right">
                                {{ $detailBuktiItem->metode_pengambilan === 'diantar_kolektor' ? 'Diantar kolektor' : ($detailBuktiItem->metode_pengambilan === 'ambil_sendiri' ? 'Ambil di kantor' : 'Belum dipilih') }}
                            </b>
                        </div>
                    </div>

                    {{-- 2. Rincian Penyelesaian (jika ada) --}}
                    @if ($detailBuktiItem->opsi_penyelesaian_serah_terima)
                        <div class="rounded-[12px] border border-hairline bg-canvas/50 p-4 space-y-1">
                            <h4 class="text-xs font-semibold text-ink mb-2">Penyelesaian Serah Terima</h4>
                            <div class="flex items-center justify-between gap-3 py-1.5 border-b border-hairline text-xs sm:text-sm">
                                <span class="text-mute">Opsi</span>
                                <b class="font-medium text-ink text-right">
                                    @switch($detailBuktiItem->opsi_penyelesaian_serah_terima)
                                        @case('cair_uang') Cairkan uang (opsi 1) @break
                                        @case('lunasi_sisa') Lunasi sisa, semua paket (opsi 2a) @break
                                        @case('sebagian_barang') Sebagian barang (opsi 2b) @break
                                        @default Normal
                                    @endswitch
                                </b>
                            </div>
                            <div class="flex items-center justify-between gap-3 py-1.5 border-b border-hairline text-xs sm:text-sm">
                                <span class="text-mute">Terkumpul saat serah</span>
                                <b class="font-medium text-ink text-right tabular-nums">Rp {{ number_format((float) ($detailBuktiItem->nominal_terkumpul_saat_serah ?? 0), 0, ',', '.') }}</b>
                            </div>
                            <div class="flex items-center justify-between gap-3 py-1.5 text-xs sm:text-sm {{ (float) ($detailBuktiItem->nominal_selisih_bayar ?? 0) > 0 ? 'border-b border-hairline' : '' }}">
                                <span class="text-mute">Komisi sistem</span>
                                <b class="font-medium text-ink text-right tabular-nums">Rp {{ number_format((float) ($detailBuktiItem->nominal_komisi_serah_terima ?? 0), 0, ',', '.') }}</b>
                            </div>
                            @if ((float) ($detailBuktiItem->nominal_selisih_bayar ?? 0) > 0)
                                <div class="flex items-center justify-between gap-3 pt-1.5 text-xs sm:text-sm">
                                    <span class="text-mute">Selisih bayar</span>
                                    <b class="font-medium text-ink text-right tabular-nums">Rp {{ number_format((float) $detailBuktiItem->nominal_selisih_bayar, 0, ',', '.') }}</b>
                                </div>
                            @endif

                            @if (is_array($detailBuktiItem->barang_diserahkan) && $detailBuktiItem->barang_diserahkan !== [])
                                <div class="border-t border-hairline pt-2.5 mt-2 space-y-1.5 text-xs">
                                    <span class="block text-mute font-medium">Barang diserahkan</span>
                                    @foreach ($detailBuktiItem->barang_diserahkan as $barang)
                                        <div class="flex justify-between gap-2">
                                            <span class="text-ink">{{ $barang['nama'] ?? '-' }} ({{ $barang['jumlah'] ?? 1 }}x)</span>
                                            <span class="font-medium text-ink tabular-nums">Rp {{ number_format((float) ($barang['harga'] ?? 0), 0, ',', '.') }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            @if ($detailBuktiItem->catatan_pilihan_nasabah)
                                <div class="border-t border-hairline pt-2.5 mt-2 text-xs space-y-1">
                                    <span class="block text-mute">Catatan keputusan</span>
                                    <p class="rounded-[8px] bg-surface-2 p-2.5 text-ink">{{ $detailBuktiItem->catatan_pilihan_nasabah }}</p>
                                </div>
                            @endif
                        </div>
                    @endif

                    {{-- 3. Foto Bukti --}}
                    <div class="rounded-[12px] border border-hairline bg-canvas/50 p-4 space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <h4 class="text-xs font-semibold text-ink">Foto Bukti</h4>
                            @if ($detailBuktiItem->bukti_foto_url)
                                <a
                                    href="{{ route('serah-terima.bukti', $detailBuktiItem) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="text-xs font-medium text-primary hover:underline"
                                >
                                    Buka ukuran penuh
                                </a>
                            @endif
                        </div>

                        @if ($detailBuktiItem->bukti_foto_url)
                            <div class="overflow-hidden rounded-[10px] border border-hairline bg-surface flex items-center justify-center min-h-[200px]">
                                <img
                                    src="{{ route('serah-terima.bukti', $detailBuktiItem) }}"
                                    alt="Foto Bukti {{ $detailBuktiItem->nasabah?->name ?? 'Nasabah' }}"
                                    class="max-h-80 w-full object-contain"
                                />
                            </div>
                        @else
                            <div class="flex h-40 w-full flex-col items-center justify-center rounded-[10px] border border-dashed border-hairline bg-surface text-center p-4">
                                <p class="text-xs text-mute">Foto bukti tidak tersedia</p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Footer Drawer --}}
                <div class="border-t border-hairline bg-surface px-5 py-3.5 flex justify-end shrink-0">
                    <button
                        type="button"
                        wire:click="tutupBukti"
                        class="min-h-11 md:min-h-0 h-9 w-full md:w-auto inline-flex items-center justify-center rounded-[8px] border border-hairline bg-surface px-4 text-xs font-medium text-ink transition hover:border-hairline-strong hover:bg-surface-2 cursor-pointer"
                    >
                        Tutup
                    </button>
                </div>
            </aside>
        </div>
    @endif
</div>
