@props([
    'title' => null,
    'portal' => 'nasabah',
])

@php
    $isKolektor = $portal === \App\Support\PortalLogin::KOLEKTOR;
    $kelasBgKiri = $isKolektor ? 'auth-bg-kolektor' : 'auth-bg-nasabah';
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
        <x-auth.text-size-script />
    </head>
    <body class="min-h-screen bg-surface min-[900px]:bg-canvas-warm antialiased selection:bg-primary-soft selection:text-on-primary-soft overflow-x-hidden">
        {{-- Container Utama: Top Hero + Sheet Form pada <900px, Split 2 Kolom pada >=900px --}}
        <div class="min-h-screen flex flex-col min-[900px]:grid min-[900px]:grid-cols-2 min-[900px]:items-stretch">
            {{-- Kolom Kiri / Hero Ponsel --}}
            <aside class="relative flex flex-col justify-between {{ $kelasBgKiri }} pb-9 min-[900px]:pb-0 min-[900px]:border-r min-[900px]:border-white/10">
                <x-auth.brand-panel :portal="$portal" class="h-full" />
            </aside>

            {{-- Kolom Kanan: Panel Form Login Terang (Lembar membulat di ponsel, penuh di desktop) --}}
            <main class="relative z-10 -mt-5 flex-1 rounded-t-[26px] bg-surface px-5 pt-6 pb-8 shadow-[0_-8px_24px_rgba(15,23,42,0.08)] sm:px-8 sm:pt-8 min-[900px]:mt-0 min-[900px]:rounded-none min-[900px]:shadow-none min-[900px]:flex min-[900px]:flex-col min-[900px]:items-center min-[900px]:justify-center min-[900px]:p-12">
                <div class="mx-auto w-full max-w-[420px] min-[900px]:py-4 auth-enter-panel">
                    {{ $slot }}
                </div>
            </main>
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
