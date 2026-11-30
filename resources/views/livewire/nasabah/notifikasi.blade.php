<div class="space-y-6">
    {{-- Header navigasi kembali & judul --}}
    <div class="flex items-start justify-between gap-3">
        <div class="flex min-w-0 items-start gap-3">
            <a href="{{ route('dashboard') }}" wire:navigate
               aria-label="Kembali ke Beranda"
               class="flex size-11 shrink-0 items-center justify-center rounded-full border border-hairline bg-surface text-ink transition hover:bg-inset active:scale-95">
                <flux:icon.arrow-left class="size-5" />
            </a>
            <div class="min-w-0">
                <h1 class="text-xl font-semibold tracking-tight text-ink leading-tight">Notifikasi</h1>
                <p class="text-xs text-mute">Pesan dan informasi terbaru untuk Anda.</p>
            </div>
        </div>

        <button wire:click="markAllRead"
            class="inline-flex min-h-11 shrink-0 items-center gap-1.5 rounded-full px-3 text-xs font-medium text-primary transition hover:bg-primary-soft active:scale-95">
            <flux:icon.check class="size-4" aria-hidden="true" />
            <span class="hidden sm:inline">Tandai semua dibaca</span>
            <span class="sm:hidden">Baca semua</span>
        </button>
    </div>

    {{-- Daftar notifikasi --}}
    <div class="space-y-2.5">
        @forelse($notifikasi as $item)
            @php
                $judulLower = strtolower($item->judul);
            @endphp
            <button type="button" wire:click="markAsRead({{ $item->id }})"
                class="flex w-full items-start gap-3 rounded-2xl p-4 text-left transition {{ $item->is_read ? 'border border-hairline bg-inset' : 'border border-hairline border-l-[3px] border-l-primary/60 bg-surface shadow-xs' }}">
                <x-ui.tile kategori="hijau" ukuran="40" aria-hidden="true">
                    @if(str_contains($judulLower, 'setoran'))
                        <flux:icon.arrow-down-left class="size-4" />
                    @elseif(str_contains($judulLower, 'penarikan'))
                        <flux:icon.arrow-up-right class="size-4" />
                    @elseif(str_contains($judulLower, 'paket') || str_contains($judulLower, 'komitmen'))
                        <flux:icon.shopping-bag class="size-4" />
                    @else
                        <flux:icon.bell class="size-4" />
                    @endif
                </x-ui.tile>

                <div class="min-w-0 flex-1">
                    <div class="flex items-center justify-between gap-2">
                        <span class="block text-sm {{ $item->is_read ? 'text-mute font-medium' : 'font-semibold text-ink' }} truncate">
                            {{ $item->judul }}
                        </span>
                        @if(!$item->is_read)
                            <span class="size-2 shrink-0 rounded-full bg-primary" aria-label="Belum dibaca"></span>
                        @endif
                    </div>
                    <span class="mt-0.5 block text-xs leading-relaxed {{ $item->is_read ? 'text-mute' : 'text-body' }}">
                        {{ $item->pesan }}
                    </span>
                    <span class="mt-1.5 block text-xs text-mute">
                        {{ $item->created_at->diffForHumans() }}
                    </span>
                </div>
            </button>
        @empty
            <div class="rounded-[20px] border border-hairline bg-surface px-5 py-10 text-center shadow-xs">
                <span class="mx-auto flex size-14 items-center justify-center rounded-full bg-inset text-mute" aria-hidden="true">
                    <flux:icon.bell class="size-6" />
                </span>
                <h2 class="mt-3 text-sm font-semibold text-ink">Belum ada notifikasi</h2>
                <p class="mt-1 text-xs text-mute">Anda akan mendapat notifikasi untuk setiap aktivitas tabungan.</p>
            </div>
        @endforelse
    </div>

    @if($notifikasi->hasPages())
        <div>{{ $notifikasi->links() }}</div>
    @endif
</div>
