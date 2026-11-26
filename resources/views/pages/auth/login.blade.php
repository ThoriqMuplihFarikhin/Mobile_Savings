@php
    $labelPortal = \App\Support\PortalLogin::labelPortal($portal);
    $aksenPortal = \App\Support\PortalLogin::aksen($portal);
    $portalLain = array_values(array_filter(\App\Support\PortalLogin::semua(), fn (string $p) => $p !== $portal));

    $portalAdmin = $portal === \App\Support\PortalLogin::ADMIN;
    $portalKolektor = $portal === \App\Support\PortalLogin::KOLEKTOR;

    $kelasTombol = $portalAdmin
        ? 'h-10 rounded-md bg-portal-admin text-white text-sm font-semibold hover:bg-zinc-800 active:scale-[0.99] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ink focus-visible:ring-offset-2 cursor-pointer'
        : 'h-12 rounded-full bg-primary text-on-primary text-base hover:bg-primary-hover';

    $ukuranInput = $portalAdmin ? 'h-10 rounded-md' : 'h-12 rounded-xl';

    $kelasFokus = $portalAdmin
        ? 'focus:border-ink focus:ring-ink/10'
        : 'focus:border-primary focus:ring-primary/20';

    $kelasTautan = $portalAdmin ? 'text-info' : 'text-primary';
@endphp

@if ($portalAdmin)
    {{-- Portal Admin: Pertahankan tampilan ringkas padat eksisting (IMPLEMENTASI_PLAN.md butir 6) --}}
    <x-layouts::auth :title="'Login '.$labelPortal.' - KawalDuit'" :portal="$portal">
        <div class="flex flex-col gap-6">
            <div class="flex w-full flex-col items-center text-center">
                <a href="{{ route('home') }}" class="mb-3 inline-flex transition hover:scale-105 duration-200">
                    <x-app-logo-icon class="size-14" />
                </a>
                <h1 class="text-2xl font-bold tracking-tight"><span class="text-ink">Kawal</span><span class="text-emerald-600">Duit</span></h1>
                <p class="mt-0.5 text-xs font-semibold tracking-widest text-mute uppercase">Tabungan Digital</p>
                <span data-test="label-portal" class="mt-2.5 inline-flex items-center rounded-full px-3 py-1 text-xs font-medium text-white" style="background: {{ $aksenPortal }}">Portal {{ $labelPortal }}</span>
            </div>

            @if (session('locked'))
                <div role="alert" class="flex items-center gap-2.5 rounded-xl border border-danger-soft bg-danger-soft px-4 py-3 text-sm text-danger-deep">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z" /></svg>
                    {{ __('Akun terkunci karena terlalu banyak percobaan gagal. Hubungi admin.') }}
                </div>
            @endif

            @if (session('idle_expired'))
                <div role="alert" class="flex items-center gap-2.5 rounded-xl border border-danger-soft bg-danger-soft px-4 py-3 text-sm text-danger-deep">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z" /></svg>
                    {{ __('Sesi berakhir karena tidak aktif. Silakan masuk kembali.') }}
                </div>
            @endif

            @error('no_hp')
                <div role="alert" class="flex items-center gap-2.5 rounded-xl border border-danger-soft bg-danger-soft px-4 py-3 text-sm text-danger-deep">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                    {{ $message }}
                </div>
            @enderror

            <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-5">
                @csrf

                <input type="hidden" name="portal" value="{{ $portal }}">

                <div class="flex flex-col gap-1.5">
                    <label class="text-sm font-medium text-ink" for="no_hp">Nomor HP</label>
                    <input id="no_hp" name="no_hp" type="tel" value="{{ old('no_hp') }}" required autofocus autocomplete="tel" placeholder="08xxxxxxxxxx"
                        class="w-full border border-hairline-strong bg-white px-3 text-base tabular-nums text-ink placeholder:text-subtle {{ $ukuranInput }} {{ $kelasFokus }} focus:outline-none" />
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-sm font-medium text-ink" for="pin">PIN 6 Digit</label>
                    <input id="pin" name="password" type="password" required autocomplete="current-password" placeholder="••••••" maxlength="6" pattern="[0-9]{6}" inputmode="numeric"
                        class="w-full border border-hairline-strong bg-white px-3 text-center text-xl font-semibold tracking-[0.25em] tabular-nums text-ink placeholder:text-subtle {{ $ukuranInput }} {{ $kelasFokus }} focus:outline-none" />
                </div>

                <div class="flex items-center justify-end">
                    <a href="{{ route('home') }}" class="text-xs font-medium text-mute hover:text-ink hover:underline transition">Kembali ke Beranda</a>
                </div>

                <button type="submit" data-test="login-button"
                    class="flex w-full items-center justify-center transition {{ $kelasTombol }}">
                    Masuk
                </button>
            </form>

            <div class="text-center text-xs text-mute">
                <p>Hubungi admin jika lupa PIN atau akun terkunci</p>
            </div>

            <div class="pt-4 border-t border-hairline flex flex-col gap-2">
                <span class="text-center text-xs text-mute">Portal lain</span>
                <div class="grid grid-cols-2 gap-2.5">
                    @foreach ($portalLain as $p)
                        <a href="{{ route(\App\Support\PortalLogin::routeName($p)) }}" data-test="tautan-portal-lain"
                            class="inline-flex h-9 items-center justify-center rounded-md border border-hairline bg-canvas px-3 text-xs font-medium text-ink hover:border-hairline-strong hover:bg-inset focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ink transition">
                            Masuk {{ \App\Support\PortalLogin::labelPortal($p) }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </x-layouts::auth>
@elseif ($portalKolektor)
    {{-- Portal Kolektor: Split-Screen Operasional Biru Kobalt untuk Kerja Lapangan --}}
    <x-layouts::auth.portal :title="'Login '.$labelPortal.' - KawalDuit'" :portal="$portal">
        <x-auth.two-step-form
            :portal="$portal"
            step-color-class="bg-portal-kolektor"
            heading="Selamat bekerja"
            subheading="Masukkan nomor HP akun kolektor yang didaftarkan admin."
            help-prompt-step1="Belum punya akun atau lupa PIN?"
        >
            <x-slot:topBarLeft>
                <span class="inline-flex items-center gap-2 rounded-full border border-portal-kolektor/20 bg-info-soft px-3 py-1.5 text-xs font-semibold text-info">
                    <span class="size-1.5 rounded-full bg-portal-kolektor" aria-hidden="true"></span>
                    <span>Akses Petugas Lapangan</span>
                </span>
            </x-slot:topBarLeft>

            <x-slot:footerRight>
                <a href="{{ route('login') }}" data-test="tautan-portal-lain" class="min-h-11 sm:min-h-0 inline-flex items-center font-medium text-mute hover:text-ink transition">
                    Masuk Nasabah
                </a>
                <span class="text-hairline" aria-hidden="true">•</span>
                <a href="{{ route('login.admin') }}" data-test="tautan-portal-lain" class="min-h-11 sm:min-h-0 inline-flex items-center font-medium text-mute hover:text-ink transition">
                    Masuk Admin
                </a>
            </x-slot:footerRight>
        </x-auth.two-step-form>
    </x-layouts::auth.portal>
@else
    {{-- Portal Nasabah: Kartu Terpusat Ramah & Ringan di Kanvas Hangat --}}
    <x-layouts::auth.nasabah :title="'Login '.$labelPortal.' - KawalDuit'" :portal="$portal">
        <x-auth.two-step-form
            :portal="$portal"
            step-color-class="bg-portal-nasabah"
            heading="Selamat datang kembali"
            subheading="Masukkan nomor HP yang didaftarkan kolektor Anda."
            help-prompt-step1="Baru mendaftar atau lupa nomor?"
        >
            <x-slot:headerCenter>
                <a href="{{ route('home') }}" class="group inline-flex flex-col items-center text-center auth-enter-lead">
                    <span class="flex size-14 items-center justify-center rounded-2xl border border-hairline-warm bg-canvas-warm/70 p-2 shadow-xs transition duration-200 group-hover:scale-105 group-active:scale-95">
                        <x-app-logo-icon class="size-10" />
                    </span>
                    <span class="mt-2.5 text-xl font-bold tracking-tight leading-tight"><span class="text-ink">Kawal</span><span class="text-emerald-600">Duit</span></span>
                    <span class="mt-0.5 text-[10px] font-semibold tracking-[0.2em] text-mute uppercase">Tabungan Digital</span>
                </a>
            </x-slot:headerCenter>

            <x-slot:footerRight>
                <a href="{{ route('login.kolektor') }}" data-test="tautan-portal-lain" class="min-h-11 sm:min-h-0 inline-flex items-center font-medium text-mute hover:text-ink transition">
                    Kolektor
                </a>
                <span class="text-hairline" aria-hidden="true">•</span>
                <a href="{{ route('login.admin') }}" data-test="tautan-portal-lain" class="min-h-11 sm:min-h-0 inline-flex items-center font-medium text-mute hover:text-ink transition">
                    Admin
                </a>
            </x-slot:footerRight>
        </x-auth.two-step-form>
    </x-layouts::auth.nasabah>
@endif
