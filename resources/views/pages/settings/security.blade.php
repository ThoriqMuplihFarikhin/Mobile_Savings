<?php

use App\Actions\Pin\UbahPinAction;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Ganti PIN')] class extends Component
{
    public string $current_pin = '';

    public string $pin = '';

    public string $pin_confirmation = '';

    public function mount(): void {}

    public function updatePin(): void
    {
        try {
            $validated = $this->validate([
                'current_pin' => ['required', 'string', 'digits:6'],
                'pin' => ['required', 'string', 'digits:6', 'confirmed'],
            ]);

            app(UbahPinAction::class)->execute(
                Auth::user(),
                $validated['current_pin'],
                $validated['pin'],
            );

            Flux::toast(variant: 'success', text: 'PIN berhasil diperbarui.');
        } finally {
            $this->reset('current_pin', 'pin', 'pin_confirmation');
        }
    }

    public function render()
    {
        return view('pages.settings.security')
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
                <p class="text-xs font-medium uppercase tracking-[0.16em] text-on-hero-mute">Keamanan</p>
                <h1 class="mt-1 text-xl font-semibold text-white">Ganti PIN</h1>
                <p class="mt-1 text-sm text-on-hero-mute">Jaga akun Anda dengan PIN 6 digit yang aman.</p>
            </div>
        </div>

        <svg class="absolute -bottom-px left-0 h-7 w-full text-canvas-warm dark:text-dark-canvas" viewBox="0 0 400 28" preserveAspectRatio="none" fill="currentColor" aria-hidden="true">
            <path d="M0 28V16C70 0 130 0 200 12s130 8 200-6v22z"/>
        </svg>
    </div>

    {{-- Form --}}
    <div class="relative -mt-5 rounded-[20px] border border-hairline bg-white p-5 shadow-xs dark:bg-surface">
        <div class="mb-5 flex items-start gap-3">
            <div class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary-soft text-on-primary-soft">
                <flux:icon.lock-closed class="size-5" aria-hidden="true" />
            </div>
            <div class="min-w-0">
                <p class="text-sm font-semibold text-ink">Perbarui PIN akun</p>
                <p class="mt-0.5 text-xs text-mute">Masukkan PIN lama, lalu buat PIN baru 6 digit yang tidak mudah ditebak.</p>
            </div>
        </div>

        <form wire:submit="updatePin" class="space-y-5">
            {{-- PIN Saat Ini --}}
            <div>
                <label for="current-pin" class="mb-1.5 block text-sm font-medium text-body">PIN Saat Ini</label>
                <input
                    id="current-pin"
                    type="password"
                    wire:model="current_pin"
                    required
                    maxlength="6"
                    pattern="[0-9]{6}"
                    inputmode="numeric"
                    autocomplete="current-password"
                    placeholder="Masukkan 6 digit PIN"
                    class="h-12 w-full rounded-xl border {{ $errors->has('current_pin') ? 'border-danger' : 'border-hairline-strong' }} bg-white px-4 text-base tracking-[0.35em] text-ink placeholder:tracking-normal placeholder:text-subtle focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 dark:bg-surface"
                />
                @error('current_pin')
                    <p class="mt-1.5 flex items-center gap-1 text-sm text-danger dark:text-dark-danger-text"><flux:icon.exclamation-circle class="size-4 shrink-0" aria-hidden="true" />{{ $message }}</p>
                @enderror
            </div>

            {{-- PIN Baru --}}
            <div>
                <label for="new-pin" class="mb-1.5 block text-sm font-medium text-body">PIN Baru</label>
                <input
                    id="new-pin"
                    type="password"
                    wire:model="pin"
                    required
                    maxlength="6"
                    pattern="[0-9]{6}"
                    inputmode="numeric"
                    autocomplete="new-password"
                    placeholder="Buat PIN baru 6 digit"
                    class="h-12 w-full rounded-xl border {{ $errors->has('pin') ? 'border-danger' : 'border-hairline-strong' }} bg-white px-4 text-base tracking-[0.35em] text-ink placeholder:tracking-normal placeholder:text-subtle focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 dark:bg-surface"
                />
                @error('pin')
                    <p class="mt-1.5 flex items-center gap-1 text-sm text-danger dark:text-dark-danger-text"><flux:icon.exclamation-circle class="size-4 shrink-0" aria-hidden="true" />{{ $message }}</p>
                @enderror
            </div>

            {{-- Konfirmasi PIN --}}
            <div>
                <label for="confirm-pin" class="mb-1.5 block text-sm font-medium text-body">Konfirmasi PIN Baru</label>
                <input
                    id="confirm-pin"
                    type="password"
                    wire:model="pin_confirmation"
                    required
                    maxlength="6"
                    pattern="[0-9]{6}"
                    inputmode="numeric"
                    autocomplete="new-password"
                    placeholder="Ulangi PIN baru"
                    class="h-12 w-full rounded-xl border {{ $errors->has('pin_confirmation') ? 'border-danger' : 'border-hairline-strong' }} bg-white px-4 text-base tracking-[0.35em] text-ink placeholder:tracking-normal placeholder:text-subtle focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 dark:bg-surface"
                />
                @error('pin_confirmation')
                    <p class="mt-1.5 flex items-center gap-1 text-sm text-danger dark:text-dark-danger-text"><flux:icon.exclamation-circle class="size-4 shrink-0" aria-hidden="true" />{{ $message }}</p>
                @enderror
            </div>

            <div class="rounded-xl bg-inset/60 px-4 py-3 text-xs text-mute">
                <p class="font-medium text-ink">Tips keamanan PIN</p>
                <p class="mt-1">Hindari PIN mudah ditebak seperti urutan angka, digit sama, atau tanggal lahir.</p>
            </div>

            <div class="border-t border-hairline pt-5">
                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    wire:target="updatePin"
                    class="flex h-12 w-full items-center justify-center rounded-full bg-primary text-base font-medium text-on-primary transition hover:bg-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary active:scale-[0.98] disabled:cursor-not-allowed disabled:opacity-60"
                >
                    <span wire:loading.remove wire:target="updatePin">Simpan PIN Baru</span>
                    <span wire:loading wire:target="updatePin">Menyimpan...</span>
                </button>
            </div>
        </form>
    </div>
</section>
