<div class="space-y-5" data-portal="admin">
    {{-- Header Halaman --}}
    <x-admin.page-header
        breadcrumb="Operasional"
        title="Catat Setoran"
        subtitle="Catat setoran nasabah yang diserahkan langsung di kantor."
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

    {{-- Grid Dua Kolom: Form Setoran & Riwayat Setoran Hari Ini --}}
    <div class="grid gap-5 lg:grid-cols-12 items-start">
        {{-- Kolom Kiri: Form Setoran --}}
        <section class="lg:col-span-7 overflow-hidden rounded-[14px] border border-hairline bg-surface transition-colors">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-hairline px-5 py-4 bg-surface">
                <div>
                    <h2 class="text-sm font-semibold text-ink">Form Setoran Kantor</h2>
                    <p class="mt-0.5 text-xs text-mute">Uang diterima langsung oleh kantor sehingga tidak menambah kas kolektor.</p>
                </div>
                <span class="rounded-full bg-surface-2 border border-hairline px-2.5 py-0.5 text-[11px] font-medium text-mute">
                    Langsung disetor
                </span>
            </div>

            <form wire:submit="submit">
                <div class="p-5 space-y-5">
                    {{-- Pemilihan Nasabah --}}
                    <div>
                        <label class="mb-1.5 block text-xs font-medium text-ink">Nasabah</label>

                        @if ($selectedNasabah)
                            <div class="flex items-center justify-between gap-3 rounded-[12px] border border-hairline bg-canvas/50 p-3.5">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="flex size-9 shrink-0 items-center justify-center rounded-[8px] border border-hairline bg-surface-2 text-ink font-semibold text-xs uppercase">
                                        {{ mb_substr($selectedNasabah['nama'], 0, 2) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-ink">{{ $selectedNasabah['nama'] }}</p>
                                        <p class="truncate text-xs text-mute">{{ $selectedNasabah['alamat'] }}</p>
                                    </div>
                                </div>
                                <button
                                    type="button"
                                    wire:click="gantiNasabah"
                                    class="min-h-11 md:min-h-0 h-8 shrink-0 rounded-[8px] border border-hairline bg-surface px-3 text-xs font-medium text-ink hover:border-hairline-strong hover:bg-surface-2 transition cursor-pointer"
                                >
                                    Ganti nasabah
                                </button>
                            </div>
                        @else
                            <div class="space-y-2">
                                <div class="relative">
                                    <svg class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-mute" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                                    </svg>
                                    <input
                                        type="text"
                                        wire:model.live.debounce.300ms="searchNasabah"
                                        placeholder="Ketik nama nasabah..."
                                        aria-label="Cari nama nasabah"
                                        class="h-10 w-full rounded-[10px] border border-hairline bg-surface-2 pl-9 pr-8 text-xs text-ink placeholder:text-mute focus:border-ink focus:bg-surface focus:outline-none focus:ring-1 focus:ring-accent transition-colors"
                                    />
                                    @if (!empty($searchNasabah))
                                        <button
                                            type="button"
                                            wire:click="$set('searchNasabah', '')"
                                            class="absolute right-2.5 top-1/2 -translate-y-1/2 text-mute hover:text-ink cursor-pointer"
                                            aria-label="Hapus pencarian nasabah"
                                        >
                                            <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    @endif
                                </div>

                                <div class="max-h-52 divide-y divide-hairline overflow-y-auto rounded-[10px] border border-hairline bg-surface">
                                    @forelse ($nasabahList as $n)
                                        <button
                                            type="button"
                                            wire:key="nasabah-opt-{{ $n['id'] }}"
                                            wire:click="pilihNasabah({{ $n['id'] }})"
                                            class="flex w-full items-center justify-between gap-3 px-3.5 py-2.5 text-left text-xs transition-colors hover:bg-surface-2/60 cursor-pointer"
                                        >
                                            <div class="min-w-0">
                                                <span class="block font-medium text-ink truncate">{{ $n['nama'] }}</span>
                                                <span class="block text-mute truncate">{{ $n['alamat'] }}</span>
                                            </div>
                                            <span class="shrink-0 rounded-full border border-hairline bg-surface-2 px-2.5 py-0.5 text-[11px] font-medium text-mute">
                                                Pilih
                                            </span>
                                        </button>
                                    @empty
                                        <p class="px-4 py-6 text-center text-xs text-mute">Nasabah tidak ditemukan.</p>
                                    @endforelse
                                </div>
                            </div>
                        @endif

                        @error('nasabahId') <p class="mt-1 text-xs font-medium text-danger">{{ $message }}</p> @enderror
                    </div>

                    {{-- Produk & Tanggal --}}
                    @php
                        $produkTerdaftar = array_values(array_filter($produkList, fn (array $p): bool => (bool) ($p['terdaftar'] ?? false)));
                        $produkBebasLainnya = array_values(array_filter($produkList, fn (array $p): bool => ! ($p['terdaftar'] ?? false) && ($p['tipe'] ?? '') === 'bebas'));
                    @endphp
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-xs font-medium text-ink">Produk Tabungan</label>
                            <select
                                wire:model.live="produkId"
                                aria-label="Pilih produk tabungan"
                                @disabled(!$selectedNasabah)
                                class="h-10 w-full rounded-[10px] border border-hairline bg-surface px-3 text-xs font-medium text-ink focus:border-ink focus:outline-none focus:ring-1 focus:ring-accent disabled:cursor-not-allowed disabled:opacity-60 cursor-pointer"
                            >
                                <option value="">{{ $selectedNasabah ? 'Pilih produk...' : 'Pilih nasabah terlebih dahulu...' }}</option>
                                @if ($selectedNasabah)
                                    @if (count($produkTerdaftar) > 0)
                                        <optgroup label="Tabungan Terdaftar Nasabah">
                                            @foreach ($produkTerdaftar as $p)
                                                <option value="{{ $p['id'] }}">
                                                    {{ $p['nama'] }} ({{ $p['tipe'] === 'paket' ? 'Paket' : 'Bebas' }} &middot; Saldo Rp {{ number_format((float) ($p['saldo'] ?? 0), 0, ',', '.') }})
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endif
                                    @if (count($produkBebasLainnya) > 0)
                                        <optgroup label="{{ count($produkTerdaftar) > 0 ? 'Tabungan Bebas Lainnya' : 'Buka Tabungan Bebas' }}">
                                            @foreach ($produkBebasLainnya as $p)
                                                <option value="{{ $p['id'] }}">
                                                    {{ $p['nama'] }} (Bebas &middot; Rekening baru)
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endif
                                @endif
                            </select>
                            @if ($selectedNasabah)
                                @if (count($produkTerdaftar) > 0)
                                    <p class="mt-1 text-[11px] text-mute tabular-nums">
                                        Menampilkan {{ count($produkTerdaftar) }} tabungan terdaftar milik nasabah ini.
                                    </p>
                                @else
                                    <p class="mt-1 text-[11px] text-mute">
                                        Belum ada paket terdaftar; pilih Tabungan Bebas atau
                                        <a href="{{ route('admin.nasabah.detail', $selectedNasabah['id']) }}" wire:navigate class="font-medium text-ink underline">daftarkan paket</a>.
                                    </p>
                                @endif
                            @endif
                            @error('produkId') <p class="mt-1 text-xs font-medium text-danger">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-medium text-ink">Tanggal Transaksi</label>
                            <div class="flex h-10 items-center justify-between rounded-[10px] border border-hairline bg-surface-2/70 px-3.5 text-xs text-ink tabular-nums">
                                <span>{{ \Illuminate\Support\Carbon::parse($tanggal_transaksi)->translatedFormat('d F Y') }}</span>
                                <span class="text-[11px] text-mute">Hari ini</span>
                            </div>
                        </div>
                    </div>

                    {{-- Input Nominal & Quick Presets --}}
                    @php
                        $adminProduk = $this->selectedProduk;
                        $isAdminPaket = $adminProduk && $adminProduk->isPaket() && (int) $adminProduk->harga_per_hari > 0;
                    @endphp
                    <div class="space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <label class="block text-xs font-medium text-ink">Nominal Setoran (Rp)</label>
                            @if ($adminProduk && !$isAdminPaket && ($adminProduk->minimal_setor ?? 0) > 0)
                                <span class="text-xs text-mute tabular-nums">
                                    Min. setor Rp {{ number_format((float) $adminProduk->minimal_setor, 0, ',', '.') }}
                                </span>
                            @endif
                        </div>

                        <div class="relative">
                            <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs font-semibold text-mute">Rp</span>
                            <input
                                type="number"
                                wire:model.live="nominal"
                                min="0"
                                step="1"
                                placeholder="0"
                                class="h-10 w-full rounded-[10px] border border-hairline bg-surface pl-10 pr-4 text-sm font-semibold tabular-nums text-ink placeholder:text-mute focus:border-ink focus:outline-none focus:ring-1 focus:ring-accent"
                            />
                        </div>
                        @error('nominal') <p class="text-xs font-medium text-danger">{{ $message }}</p> @enderror

                        {{-- Tombol Cepat Nominal --}}
                        <div class="flex flex-wrap gap-1.5">
                            @foreach ([10000, 20000, 30000, 50000, 100000] as $nomPreset)
                                @php $isPresetActive = (int) $nominal === $nomPreset; @endphp
                                <button
                                    type="button"
                                    wire:click="setNominalAngka({{ $nomPreset }})"
                                    @class([
                                        'h-8 rounded-[8px] border px-3 text-xs font-medium tabular-nums transition cursor-pointer',
                                        'border-ink bg-surface-2 font-semibold text-ink' => $isPresetActive,
                                        'border-hairline bg-surface text-body hover:border-hairline-strong hover:bg-surface-2' => !$isPresetActive,
                                    ])
                                >
                                    Rp {{ number_format($nomPreset, 0, ',', '.') }}
                                </button>
                            @endforeach
                        </div>

                        {{-- Presets Khusus Paket Tabungan --}}
                        @if ($isAdminPaket)
                            @php
                                $harianAdmin = (int) $adminProduk->harga_per_hari;
                                $nominalAdminInt = (int) $nominal;
                                $hariAdmin = $harianAdmin > 0 ? (int) floor($nominalAdminInt / $harianAdmin) : 0;
                                $sisaAdmin = $harianAdmin > 0 ? $nominalAdminInt % $harianAdmin : 0;
                                $presetsAdmin = [
                                    ['label' => '1 Hari', 'nilai' => $harianAdmin * 1],
                                    ['label' => '2 Hari', 'nilai' => $harianAdmin * 2],
                                    ['label' => '3 Hari', 'nilai' => $harianAdmin * 3],
                                    ['label' => '1 Minggu', 'nilai' => $harianAdmin * 7],
                                    ['label' => '2 Minggu', 'nilai' => $harianAdmin * 14],
                                    ['label' => '1 Bulan', 'nilai' => $harianAdmin * 30],
                                ];
                            @endphp

                            <div class="rounded-[12px] border border-hairline bg-canvas/50 p-3.5 space-y-2.5">
                                <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                                    <span class="text-mute">
                                        Skema Paket: <strong class="font-semibold text-ink tabular-nums">Rp {{ number_format($harianAdmin, 0, ',', '.') }}/hari</strong>
                                    </span>
                                    @if ($nominalAdminInt > 0 && $hariAdmin > 0)
                                        <span class="rounded-full bg-primary-soft px-2.5 py-0.5 text-xs font-medium text-on-primary-soft tabular-nums">
                                            Setara {{ $hariAdmin }} Hari Cicilan{{ $sisaAdmin > 0 ? ' (+Rp '.number_format($sisaAdmin, 0, ',', '.').')' : '' }}
                                        </span>
                                    @endif
                                </div>
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach ($presetsAdmin as $ps)
                                        @php $isPaketActive = $nominalAdminInt === (int) $ps['nilai']; @endphp
                                        <button
                                            type="button"
                                            wire:key="preset-admin-{{ $ps['nilai'] }}"
                                            wire:click="setNominalAngka({{ $ps['nilai'] }})"
                                            @class([
                                                'h-7 rounded-[7px] border px-2.5 text-xs font-medium tabular-nums transition cursor-pointer',
                                                'border-ink bg-surface font-semibold text-ink shadow-xs' => $isPaketActive,
                                                'border-hairline bg-surface text-body hover:border-hairline-strong hover:bg-surface-2' => !$isPaketActive,
                                            ])
                                        >
                                            {{ $ps['label'] }} (Rp {{ number_format($ps['nilai'], 0, ',', '.') }})
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- Catatan --}}
                    <div>
                        <label class="mb-1.5 block text-xs font-medium text-ink">Catatan</label>
                        <textarea
                            wire:model="catatan"
                            rows="2"
                            placeholder="Opsional, misal keterangan penyetor"
                            class="w-full rounded-[10px] border border-hairline bg-surface px-3.5 py-2.5 text-xs text-ink placeholder:text-mute focus:border-ink focus:outline-none focus:ring-1 focus:ring-accent"
                        ></textarea>
                        @error('catatan') <p class="mt-1 text-xs font-medium text-danger">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Footer Submit --}}
                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-hairline bg-surface px-5 py-3.5">
                    <span class="text-xs text-mute tabular-nums">
                        @if ((float) $nominal > 0)
                            Nominal dicatat: <b class="font-semibold text-ink">Rp {{ number_format((float) $nominal, 0, ',', '.') }}</b>
                        @else
                            Setoran dicatat pada tanggal hari ini
                        @endif
                    </span>
                    <button
                        type="submit"
                        wire:loading.attr="disabled"
                        wire:target="submit"
                        class="min-h-11 md:min-h-0 h-9 inline-flex items-center justify-center rounded-[8px] bg-accent px-5 text-xs font-semibold text-accent-foreground transition hover:opacity-90 active:scale-[0.98] disabled:opacity-60 cursor-pointer"
                    >
                        <span wire:loading.remove wire:target="submit">Catat Setoran</span>
                        <span wire:loading wire:target="submit">Menyimpan...</span>
                    </button>
                </div>
            </form>
        </section>

        {{-- Kolom Kanan: Setoran Hari Ini --}}
        <div class="lg:col-span-5">
            <x-admin.table :count="$riwayatHariIni->count()">
                <x-slot:toolbar>
                    <x-admin.toolbar>
                        <div class="flex items-center justify-between gap-2 w-full">
                            <div>
                                <h2 class="text-sm font-semibold text-ink">Setoran Hari Ini</h2>
                                <p class="text-xs text-mute mt-0.5">10 transaksi terbaru yang dicatat admin hari ini.</p>
                            </div>
                            <span class="rounded-full bg-surface-2 border border-hairline px-2.5 py-1 text-xs font-semibold text-ink tabular-nums shrink-0">
                                Rp {{ number_format($totalHariIni, 0, ',', '.') }}
                            </span>
                        </div>
                    </x-admin.toolbar>
                </x-slot:toolbar>

                <x-slot:head>
                    <th class="px-4 py-2.5 text-xs font-medium">Jam</th>
                    <th class="px-4 py-2.5 text-xs font-medium">Nasabah</th>
                    <th class="px-4 py-2.5 text-xs font-medium">Produk</th>
                    <th class="px-4 py-2.5 text-right text-xs font-medium">Nominal</th>
                </x-slot:head>

                <x-slot:body>
                    @forelse ($riwayatHariIni as $riwayat)
                        <tr wire:key="setoran-hari-ini-{{ $riwayat->id }}" class="hover:bg-surface-2/40 transition-colors">
                            <td class="px-4 py-3 text-xs text-mute tabular-nums whitespace-nowrap">
                                {{ $riwayat->created_at?->format('H:i') }}
                            </td>
                            <td class="px-4 py-3 text-xs font-medium text-ink">
                                {{ $riwayat->nasabah?->name ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-xs text-body">
                                {{ $riwayat->produk?->nama ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-right text-xs font-semibold text-ink tabular-nums whitespace-nowrap">
                                Rp {{ number_format((float) $riwayat->nominal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-0">
                                <x-admin.empty-state
                                    title="Belum ada setoran hari ini"
                                    description="Setoran yang dicatat langsung di kantor akan langsung muncul di sini."
                                />
                            </td>
                        </tr>
                    @endforelse
                </x-slot:body>

                <x-slot:cards>
                    @forelse ($riwayatHariIni as $riwayat)
                        <div wire:key="setoran-card-{{ $riwayat->id }}" class="p-4 space-y-1.5">
                            <div class="flex items-center justify-between gap-3">
                                <p class="truncate text-sm font-semibold text-ink">{{ $riwayat->nasabah?->name ?? '-' }}</p>
                                <p class="shrink-0 tabular-nums text-sm font-semibold text-ink">
                                    Rp {{ number_format((float) $riwayat->nominal, 0, ',', '.') }}
                                </p>
                            </div>
                            <div class="flex items-center justify-between gap-3 text-xs text-mute">
                                <p class="truncate">{{ $riwayat->produk?->nama ?? '-' }}</p>
                                <p class="shrink-0 tabular-nums">{{ $riwayat->created_at?->format('H:i') }}</p>
                            </div>
                        </div>
                    @empty
                        <x-admin.empty-state
                            title="Belum ada setoran hari ini"
                            description="Setoran yang dicatat langsung di kantor akan langsung muncul di sini."
                        />
                    @endforelse
                </x-slot:cards>
            </x-admin.table>
        </div>
    </div>
</div>
