@props([
    'portal' => 'nasabah',
])

@php
    $labelPortal = \App\Support\PortalLogin::labelPortal($portal);
    $isKolektor = $portal === \App\Support\PortalLogin::KOLEKTOR;

    $headline = $isKolektor
        ? ['Rute hari ini sudah', 'siap, tinggal berangkat']
        : ['Menabung sedikit demi', 'sedikit, hasilnya terasa'];

    $deskripsi = $isKolektor
        ? 'Lihat jadwal kunjungan, catat setoran, dan serahkan kas ke kantor tanpa kertas.'
        : 'Kolektor datang ke rumah, setoran langsung tercatat, saldo bisa Anda lihat kapan saja.';
@endphp

<div {{ $attributes->merge(['class' => 'relative flex flex-col justify-between overflow-hidden px-5 pt-5 pb-4 sm:px-8 sm:pt-7 min-[900px]:p-10 lg:p-12 text-white h-full select-none']) }}>
    {{-- Ambient Subtle Vector Background (Decor, Tanpa Gradien) --}}
    <div class="pointer-events-none absolute -right-16 -top-16 size-64 rounded-full border border-white/10 auth-orbit-slow" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -left-20 bottom-10 size-56 rounded-full border border-white/8 auth-orbit-slow" style="animation-delay: -2.4s;" aria-hidden="true"></div>

    {{-- Header Merek Terintegrasi --}}
    <div class="relative z-10 flex items-center justify-between gap-3">
        <a href="{{ route('home') }}" class="group inline-flex items-center gap-3 transition active:scale-[0.98]">
            <span class="flex size-10 sm:size-11 shrink-0 items-center justify-center rounded-xl bg-white p-1.5 shadow-sm ring-1 ring-white/25 transition duration-200 group-hover:scale-105">
                <x-app-logo-icon class="size-7 sm:size-7.5" />
            </span>
            <div class="flex flex-col text-left">
                <span class="text-base sm:text-lg font-bold tracking-tight leading-tight text-white">Kawal<span class="{{ $isKolektor ? 'text-sky-200' : 'text-emerald-200' }}">Duit</span></span>
                <span class="text-[10px] font-semibold tracking-[0.2em] text-white/75 uppercase">Tabungan Digital</span>
            </div>
        </a>

        <span class="inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-[11px] font-semibold tracking-wide text-white/95 backdrop-blur-xs">
            <span class="size-1.5 rounded-full {{ $isKolektor ? 'bg-sky-300' : 'bg-emerald-300' }}"></span>
            <span>Portal {{ $labelPortal }}</span>
        </span>

        {{-- Portal Label untuk Aksesibilitas & Tes --}}
        <span data-test="label-portal" class="sr-only">Portal {{ $labelPortal }}</span>
    </div>

    {{-- Konten Utama Hero: Bersih, Ringkas, dan Fokus pada Headline --}}
    <div class="relative z-10 mt-5 mb-1 min-[900px]:my-auto min-[900px]:py-8">
        <div class="max-w-lg auth-enter-lead">
            <h1 class="text-2xl sm:text-[28px] min-[900px]:text-3xl lg:text-[40px] font-semibold tracking-tight text-white leading-[1.18]">
                {{ $headline[0] }}<br class="hidden min-[900px]:inline">
                {{ $headline[1] }}
            </h1>
            <p class="mt-2.5 sm:mt-3 text-xs sm:text-sm min-[900px]:text-base text-white/85 max-w-md leading-relaxed auth-enter-support">
                {{ $deskripsi }}
            </p>
        </div>
    </div>

    {{-- Footer Keamanan Ringkas (Desktop >= 900px) --}}
    <div class="relative z-10 hidden min-[900px]:flex items-center gap-2 pt-2 text-xs text-white/75 auth-enter-support">
        <svg class="size-4 shrink-0 text-white/80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
        </svg>
        <span>Akses terlindungi PIN pribadi 6 digit</span>
    </div>
</div>
