@props([
    'title' => null,
    'portal' => 'nasabah',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
        <x-auth.text-size-script />
    </head>
    <body class="min-h-screen bg-canvas-warm antialiased selection:bg-primary-soft selection:text-on-primary-soft overflow-x-hidden">
        <div class="relative min-h-screen flex flex-col items-center justify-center px-4 py-5 sm:px-6 sm:py-8">
            {{-- Ornamen Latar Lembut (Hijau KawalDuit, Tanpa Gradien) --}}
            <div class="pointer-events-none fixed -right-28 -top-28 size-80 rounded-full border border-primary/10 bg-primary/5 auth-orbit-slow" aria-hidden="true"></div>
            <div class="pointer-events-none fixed -left-24 bottom-8 size-64 rounded-full border border-primary/10 bg-primary/4 auth-orbit-slow" style="animation-delay: -2.6s;" aria-hidden="true"></div>

            {{-- Penanda Portal untuk Aksesibilitas & Tes (Tidak Ditampilkan Visual) --}}
            <span data-test="label-portal" class="sr-only">Portal Nasabah</span>

            {{-- Kartu Utama Nasabah (Logo & Form Menyatu agar Ringkas) --}}
            <main class="relative z-10 w-full max-w-[440px]">
                <div class="rounded-[28px] border border-hairline-warm bg-surface p-5 sm:p-8 shadow-[0_16px_40px_-14px_rgba(6,78,59,0.12)] auth-enter-panel">
                    {{ $slot }}
                </div>
            </main>

            {{-- Catatan Keamanan Ringkas --}}
            <footer class="relative z-10 mt-4 w-full max-w-[440px] flex items-center justify-center gap-2 text-xs text-mute auth-enter-support">
                <svg class="size-3.5 shrink-0 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                </svg>
                <span>Akun nasabah terlindungi PIN pribadi 6 digit</span>
            </footer>
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
