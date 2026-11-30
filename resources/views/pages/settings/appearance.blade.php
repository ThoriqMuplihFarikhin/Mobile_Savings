<?php

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Tampilan')] class extends Component
{
    public function render()
    {
        return view('pages.settings.appearance')
            ->layout('layouts.mobile');
    }
}; ?>

<section class="mx-auto w-full max-w-2xl pb-8">
    @php
        $user = Auth::user();
        $backRoute = match ($user->role) {
            'nasabah' => route('nasabah.pengaturan.index'),
            'kolektor' => route('kolektor.pengaturan.index'),
            default => route('dashboard'),
        };
    @endphp

    {{-- Header --}}
    <div class="relative -mx-4 -mt-4 overflow-hidden bg-primary-deep px-4 pb-14 pt-4 text-on-hero">
        <span class="pointer-events-none absolute -right-8 -top-10 size-36 rounded-full bg-white/10" aria-hidden="true"></span>
        <span class="pointer-events-none absolute -bottom-10 left-10 size-28 rounded-full bg-white/5" aria-hidden="true"></span>

        <div class="relative flex items-start gap-3">
            <a href="{{ $backRoute }}" wire:navigate aria-label="Kembali"
               class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-black/20 text-white transition hover:bg-black/30 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
            </a>
            <div class="min-w-0 pt-1.5">
                <p class="text-xs font-medium uppercase tracking-[0.16em] text-on-hero-mute">Pengaturan</p>
                <h1 class="mt-1 text-xl font-semibold text-white">Tampilan</h1>
                <p class="mt-1 text-sm text-on-hero-mute">Pilih mode tampilan yang paling nyaman untuk Anda.</p>
            </div>
        </div>

        <svg class="absolute -bottom-px left-0 h-7 w-full text-canvas-warm dark:text-dark-canvas" viewBox="0 0 400 28" preserveAspectRatio="none" fill="currentColor" aria-hidden="true">
            <path d="M0 28V16C70 0 130 0 200 12s130 8 200-6v22z"/>
        </svg>
    </div>

    {{-- Pilihan tema --}}
    <div class="relative -mt-5 rounded-[20px] border border-hairline bg-white p-5 shadow-xs dark:bg-surface">
        <div class="mb-4">
            <p class="text-sm font-semibold text-ink">Mode tampilan</p>
            <p class="mt-0.5 text-xs text-mute">Perubahan diterapkan langsung ke akun ini.</p>
        </div>

        <div x-data class="space-y-3" role="radiogroup" aria-label="Pilih mode tampilan">
            <button
                type="button"
                role="radio"
                :aria-checked="($flux.appearance === 'light').toString()"
                @click="$flux.appearance = 'light'"
                class="flex min-h-11 w-full items-center gap-3 rounded-2xl border p-4 text-left transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                :class="$flux.appearance === 'light' ? 'border-primary bg-primary-soft/30' : 'border-hairline bg-inset/30 hover:bg-inset/60'"
            >
                <span class="flex size-11 shrink-0 items-center justify-center rounded-xl" :class="$flux.appearance === 'light' ? 'bg-primary text-on-primary' : 'bg-surface text-mute'">
                    <flux:icon.sun class="size-5" aria-hidden="true" />
                </span>
                <span class="min-w-0 flex-1">
                    <span class="block text-sm font-semibold text-ink">Terang</span>
                    <span class="block text-xs text-mute">Tampilan cerah untuk penggunaan di tempat terang.</span>
                </span>
                <span class="flex size-5 shrink-0 items-center justify-center rounded-full border-2" :class="$flux.appearance === 'light' ? 'border-primary' : 'border-hairline-strong'">
                    <span x-show="$flux.appearance === 'light'" class="size-2.5 rounded-full bg-primary"></span>
                </span>
            </button>

            <button
                type="button"
                role="radio"
                :aria-checked="($flux.appearance === 'dark').toString()"
                @click="$flux.appearance = 'dark'"
                class="flex min-h-11 w-full items-center gap-3 rounded-2xl border p-4 text-left transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                :class="$flux.appearance === 'dark' ? 'border-primary bg-primary-soft/30' : 'border-hairline bg-inset/30 hover:bg-inset/60'"
            >
                <span class="flex size-11 shrink-0 items-center justify-center rounded-xl" :class="$flux.appearance === 'dark' ? 'bg-primary text-on-primary' : 'bg-surface text-mute'">
                    <flux:icon.moon class="size-5" aria-hidden="true" />
                </span>
                <span class="min-w-0 flex-1">
                    <span class="block text-sm font-semibold text-ink">Gelap</span>
                    <span class="block text-xs text-mute">Tampilan gelap yang nyaman untuk kondisi minim cahaya.</span>
                </span>
                <span class="flex size-5 shrink-0 items-center justify-center rounded-full border-2" :class="$flux.appearance === 'dark' ? 'border-primary' : 'border-hairline-strong'">
                    <span x-show="$flux.appearance === 'dark'" class="size-2.5 rounded-full bg-primary"></span>
                </span>
            </button>

            <button
                type="button"
                role="radio"
                :aria-checked="($flux.appearance === 'system').toString()"
                @click="$flux.appearance = 'system'"
                class="flex min-h-11 w-full items-center gap-3 rounded-2xl border p-4 text-left transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                :class="$flux.appearance === 'system' ? 'border-primary bg-primary-soft/30' : 'border-hairline bg-inset/30 hover:bg-inset/60'"
            >
                <span class="flex size-11 shrink-0 items-center justify-center rounded-xl" :class="$flux.appearance === 'system' ? 'bg-primary text-on-primary' : 'bg-surface text-mute'">
                    <flux:icon.computer-desktop class="size-5" aria-hidden="true" />
                </span>
                <span class="min-w-0 flex-1">
                    <span class="block text-sm font-semibold text-ink">Ikuti Sistem</span>
                    <span class="block text-xs text-mute">Menyesuaikan otomatis dengan pengaturan perangkat Anda.</span>
                </span>
                <span class="flex size-5 shrink-0 items-center justify-center rounded-full border-2" :class="$flux.appearance === 'system' ? 'border-primary' : 'border-hairline-strong'">
                    <span x-show="$flux.appearance === 'system'" class="size-2.5 rounded-full bg-primary"></span>
                </span>
            </button>
        </div>
    </div>
</section>
