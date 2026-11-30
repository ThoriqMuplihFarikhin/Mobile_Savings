<div class="space-y-6">
    {{-- Header navigasi kembali & judul --}}
    <div class="flex items-center gap-3">
        <a href="{{ route('dashboard') }}" wire:navigate
           aria-label="Kembali ke Beranda"
           class="flex size-11 shrink-0 items-center justify-center rounded-full border border-hairline bg-surface text-ink transition hover:bg-inset active:scale-95">
            <flux:icon.arrow-left class="size-5" />
        </a>
        <div class="min-w-0 flex-1">
            <h1 class="text-xl font-semibold tracking-tight text-ink leading-tight">Saldo saya</h1>
            <p class="text-xs text-mute truncate">Rincian saldo per produk tabungan aktif Anda.</p>
        </div>
    </div>

    {{-- Kartu saldo utama --}}
    <x-ui.kartu-saldo-hero :total-saldo="$totalSaldo" label="Total saldo" variant="surface">
        <p class="mt-2 text-sm text-mute">Dari seluruh produk tabungan aktif Anda.</p>

        <div class="mt-5 grid grid-cols-1 gap-2 sm:grid-cols-2">
            <a href="{{ route('nasabah.penarikan.index') }}" wire:navigate
                class="inline-flex min-h-11 items-center justify-center gap-2 rounded-full bg-primary px-4 text-sm font-semibold text-on-primary transition hover:bg-primary-hover active:scale-[0.98] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                data-test="tombol-ajukan-penarikan">
                <flux:icon.arrow-up-tray class="size-4" />
                Ajukan penarikan
            </a>
            <a href="{{ route('nasabah.riwayat-tabungan.index') }}" wire:navigate
                class="inline-flex min-h-11 items-center justify-center gap-2 rounded-full border border-hairline bg-surface px-4 text-sm font-medium text-ink transition hover:bg-inset active:scale-[0.98] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                <flux:icon.clock class="size-4" />
                Riwayat setoran
            </a>
        </div>
    </x-ui.kartu-saldo-hero>

    {{-- Rincian per produk --}}
    <section aria-labelledby="label-rincian" class="space-y-3">
        <div class="flex items-baseline justify-between">
            <h2 id="label-rincian" class="text-base font-semibold text-ink">Rincian tabungan</h2>
            <span class="text-sm text-mute">{{ count($saldo) }} produk</span>
        </div>

        @forelse($saldo as $item)
            @php
                // Bar capaian teal (DESIGN §2 "cincin dan bar paket") hanya untuk
                // produk paket, dihitung dari saldo produk dan target akhir yang
                // sudah ada di view ini; tanpa query baru.
                $targetProduk = $item->produk->isPaket() ? $item->produk->targetAkhir() : null;
                $capaianPersen = $targetProduk !== null && $targetProduk > 0
                    ? (int) min(100, round((float) $item->saldo / $targetProduk * 100))
                    : null;
            @endphp
            <div class="rounded-[20px] border border-hairline bg-surface p-4 shadow-xs" data-test="kartu-produk-saldo">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <x-ui.tile :kategori="$item->produk->isPaket() ? 'teal' : 'hijau'" ukuran="44" aria-hidden="true">
                            @if($item->produk->isPaket())
                                <flux:icon.shopping-bag class="size-5" />
                            @else
                                <flux:icon.banknotes class="size-5" />
                            @endif
                        </x-ui.tile>

                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <p class="truncate text-base font-semibold text-ink">{{ $item->produk->nama }}</p>
                                <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $item->produk->isPaket() ? 'bg-tile-teal-bg text-tile-teal-fg' : 'bg-primary-soft text-primary' }}">
                                    {{ $item->produk->isPaket() ? 'Paket' : 'Bebas' }}
                                </span>
                            </div>
                            <p class="text-xs text-mute mt-0.5">
                                @if($item->produk->isPaket() && $item->produk->tanggal_boleh_cair)
                                    Cair {{ \Carbon\Carbon::parse($item->produk->tanggal_boleh_cair)->translatedFormat('d M Y') }}
                                @else
                                    Bebas ditarik kapan saja
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="text-right shrink-0">
                        <p class="text-base font-semibold text-ink">
                            <x-ui.rupiah :nilai="$item->saldo" />
                        </p>
                    </div>
                </div>

                @if($capaianPersen !== null)
                    <div class="mt-3">
                        <div class="h-2 overflow-hidden rounded-full bg-tile-teal-bg" aria-hidden="true">
                            <div class="h-full rounded-full bg-tile-teal-fg transition-all duration-500" style="width: {{ $capaianPersen }}%"></div>
                        </div>
                        <p class="mt-1 text-xs text-mute tabular-nums">
                            Capaian {{ $capaianPersen }}% dari target <x-ui.rupiah :nilai="$targetProduk" />
                        </p>
                    </div>
                @endif

                <div class="mt-3.5 pt-3 border-t border-hairline flex items-center justify-between gap-3">
                    <span class="text-xs text-mute">Tersedia untuk ditarik</span>
                    <a href="{{ route('nasabah.penarikan.index', ['produk_id' => $item->produk_id]) }}" wire:navigate
                       class="inline-flex min-h-11 items-center gap-1.5 rounded-full border border-hairline bg-surface px-4 text-xs font-medium text-ink transition hover:bg-inset active:scale-95"
                       data-test="tombol-tarik-produk">
                        <flux:icon.arrow-up-tray class="size-3.5 text-primary" />
                        Tarik
                    </a>
                </div>
            </div>
        @empty
            <div class="rounded-[20px] border border-hairline bg-surface px-5 py-10 text-center shadow-xs">
                <span class="mx-auto flex size-14 items-center justify-center rounded-full bg-inset text-mute" aria-hidden="true">
                    <flux:icon.wallet class="size-6" />
                </span>
                <h3 class="mt-3 text-sm font-semibold text-ink">Belum ada tabungan aktif</h3>
                <p class="mt-1 text-xs text-mute">Hubungi kolektor Anda untuk mulai menabung.</p>
            </div>
        @endforelse
    </section>
</div>
