@props([
    'portal' => 'nasabah',
    'stepColorClass' => 'bg-portal-nasabah',
    'heading' => 'Selamat datang kembali',
    'subheading' => 'Masukkan nomor HP yang didaftarkan kolektor Anda.',
    'helpPromptStep1' => 'Baru mendaftar atau lupa nomor?',
])

@php
    $isKolektor = $portal === \App\Support\PortalLogin::KOLEKTOR;
    $labelPortal = \App\Support\PortalLogin::labelPortal($portal);

    $nomorWa = \App\Models\AdminSetting::get('nomor_wa_bantuan') ?: config('services.admin_wa');
    $waLink = $nomorWa ? 'https://wa.me/'.preg_replace('/\D/', '', (string) $nomorWa) : null;
@endphp

<div x-data="loginFlow({
        oldHp: '{{ old('no_hp') }}',
        hasServerError: {{ $errors->any() ? 'true' : 'false' }},
        isLocked: {{ session('locked') ? 'true' : 'false' }}
     })"
     @td-text-size-changed.window="textBig = $event.detail.big"
     @keydown.escape.window="openBantuanModal = false"
     x-effect="document.documentElement.classList.toggle('overflow-hidden', openBantuanModal)"
     x-cloak>

    {{-- Bar Atas: Logo Terpusat (Nasabah) atau Bar Konteks (Kolektor) + Tombol Aksesibilitas A+ --}}
    <div class="{{ isset($headerCenter) ? 'relative mb-6 pt-1 flex flex-col items-center text-center' : 'flex items-center justify-between gap-3 mb-5' }}">
        @isset($headerCenter)
            {{ $headerCenter }}
        @else
            <div class="min-w-0">
                {{ $topBarLeft ?? '' }}
            </div>
        @endisset

        <button type="button"
                onclick="window.toggleUkuranTeks()"
                id="btn-toggle-teks"
                aria-label="Perbesar ukuran teks"
                :aria-pressed="textBig.toString()"
                :class="textBig ? 'border-primary bg-primary-soft text-on-primary-soft' : 'border-hairline bg-surface-inset text-ink hover:bg-surface'"
                class="{{ isset($headerCenter) ? 'absolute right-0 top-0 ' : '' }}min-h-11 min-w-11 sm:min-h-9 sm:min-w-9 sm:h-9 sm:w-9 shrink-0 rounded-full border text-xs font-semibold inline-flex items-center justify-center transition active:scale-95 cursor-pointer">
            A+
        </button>
    </div>

    {{-- Indikator Progres 2 Langkah --}}
    <div class="w-full mb-5 flex items-center justify-between gap-3">
        <div class="flex items-center gap-1.5">
            <div class="h-1.5 w-14 rounded-full transition-all duration-300 {{ $stepColorClass }}"></div>
            <div class="h-1.5 rounded-full transition-all duration-300"
                 :class="step === 2 ? 'w-14 {{ $stepColorClass }}' : 'w-8 bg-hairline'"></div>
        </div>
        <span class="text-xs font-medium text-mute tabular-nums" x-text="'Langkah ' + step + ' dari 2'"></span>
    </div>

    {{-- Pesan Status & Galat dari Server --}}
    @if (session('locked'))
        <div role="alert" class="mb-5 flex items-center gap-2.5 rounded-xl border border-danger/20 bg-danger-soft px-4 py-3 text-sm text-danger-deep">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z" />
            </svg>
            <span>{{ __('Akun terkunci karena terlalu banyak percobaan gagal. Hubungi admin.') }}</span>
        </div>
    @endif

    @if (session('idle_expired'))
        <div role="alert" class="mb-5 flex items-center gap-2.5 rounded-xl border border-warning/20 bg-warning-soft px-4 py-3 text-sm text-warning-deep">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z" />
            </svg>
            <span>{{ __('Sesi berakhir karena tidak aktif. Silakan masuk kembali.') }}</span>
        </div>
    @endif

    @error('no_hp')
        <div role="alert" class="mb-5 flex items-center gap-2.5 rounded-xl border border-danger/20 bg-danger-soft px-4 py-3 text-sm text-danger-deep auth-pin-shake">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
            <span>{{ $message }}</span>
        </div>
    @enderror

    {{-- Fallback Tanpa JavaScript --}}
    <noscript>
        <div class="mb-4 rounded-xl border border-warning/20 bg-warning-soft p-4 text-xs text-warning-deep">
            JavaScript tidak aktif di peramban Anda. Menggunakan formulir masuk standar.
        </div>
        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-4">
            @csrf
            <input type="hidden" name="portal" value="{{ $portal }}">

            <div class="flex flex-col gap-1.5">
                <label class="text-sm font-medium text-ink" for="noscript_no_hp">Nomor HP</label>
                <input id="noscript_no_hp" name="no_hp" type="tel" value="{{ old('no_hp') }}" required placeholder="08xxxxxxxxxx"
                       class="w-full h-12 px-3 text-base tabular-nums rounded-xl border border-hairline-strong bg-surface text-ink focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none" />
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-sm font-medium text-ink" for="noscript_pin">PIN 6 Digit</label>
                <input id="noscript_pin" name="password" type="password" required maxlength="6" inputmode="numeric" placeholder="••••••"
                       class="w-full h-12 px-3 text-center text-xl tracking-[0.25em] tabular-nums rounded-xl border border-hairline-strong bg-surface text-ink focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none" />
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" name="remember" id="noscript_remember" class="size-4 rounded accent-primary" {{ old('remember') ? 'checked' : '' }} />
                <label for="noscript_remember" class="text-sm text-body cursor-pointer select-none">Ingat saya di HP ini</label>
            </div>

            <button type="submit" data-test="login-button"
                    class="flex h-12 w-full items-center justify-center rounded-full bg-primary font-medium text-on-primary hover:bg-primary-hover transition">
                Masuk
            </button>
        </form>
    </noscript>

    {{-- Formulir Autentikasi 2 Langkah --}}
    <form method="POST" action="{{ route('login.store') }}" x-ref="loginForm" class="flex flex-col">
        @csrf
        <input type="hidden" name="portal" value="{{ $portal }}">
        <input type="hidden" name="no_hp" :value="rawHp">

        <input type="password"
               name="password"
               x-ref="pinInput"
               id="password"
               x-model="pin"
               @input="onPinDirectInput($event)"
               inputmode="numeric"
               maxlength="6"
               autocomplete="current-password"
               class="sr-only"
               tabindex="-1"
               aria-hidden="true">

        {{-- LANGKAH 1: Input Nomor HP --}}
        <div x-show="step === 1"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="flex flex-col">
            <div class="text-left">
                <h1 class="text-2xl sm:text-[28px] font-semibold tracking-tight text-ink">
                    {{ $heading }}
                </h1>
                <p class="text-xs sm:text-sm text-mute mt-1.5 leading-relaxed">
                    {{ $subheading }}
                </p>
            </div>

            <div class="mt-5 sm:mt-6 flex flex-col gap-2">
                <label class="text-sm font-medium text-ink" for="no_hp_tampilan">Nomor HP</label>
                <div class="flex items-center rounded-xl px-3.5 focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20 transition border border-hairline-strong bg-surface">
                    <span class="text-base font-semibold text-mute select-none pr-3">+62</span>
                    <span class="h-6 w-px mr-3 bg-hairline"></span>
                    <input id="no_hp_tampilan"
                           type="tel"
                           x-ref="hpInput"
                           x-model="displayHp"
                           @input="onHpInput($event)"
                           @keydown.enter.prevent="if (isHpValid) goToStep2()"
                           autofocus
                           autocomplete="tel"
                           placeholder="Masukkan nomor HP aktif"
                           class="w-full bg-transparent py-3 text-base sm:text-lg font-medium tabular-nums text-ink placeholder:text-subtle placeholder:text-sm sm:placeholder:text-base placeholder:font-normal focus:outline-none" />
                    <span x-show="isHpValid"
                          x-transition:enter="transition ease-out duration-150"
                          x-transition:enter-start="opacity-0 scale-75"
                          x-transition:enter-end="opacity-100 scale-100"
                          class="ml-2 flex size-5 shrink-0 items-center justify-center rounded-full bg-primary-soft text-primary"
                          aria-hidden="true">
                        <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </span>
                </div>
            </div>

            <div class="mt-4 flex items-center gap-2.5">
                <input type="checkbox" name="remember" id="remember" value="1"
                       class="size-4 rounded border-hairline-strong accent-primary cursor-pointer"
                       {{ old('remember') ? 'checked' : '' }} />
                <label for="remember" class="min-h-10 sm:min-h-0 inline-flex items-center text-sm text-body cursor-pointer select-none">Ingat saya di HP ini</label>
            </div>

            <button type="button"
                    @click="goToStep2()"
                    :disabled="!isHpValid"
                    class="group/btn auth-hover-lift mt-5 flex h-12 w-full items-center justify-center gap-2 rounded-full bg-primary font-semibold text-on-primary transition active:scale-[0.98] disabled:opacity-40 disabled:cursor-not-allowed hover:bg-primary-hover cursor-pointer">
                <span>Lanjut</span>
                <svg class="h-4 w-4 transition-transform duration-150 group-hover/btn:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </button>

            <div class="text-center mt-4">
                <button type="button"
                        @click="openBantuanModal = true"
                        class="min-h-11 sm:min-h-0 inline-flex items-center justify-center rounded-lg px-2.5 py-1 text-xs sm:text-sm font-medium text-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/30 cursor-pointer">
                    {{ $helpPromptStep1 }}
                </button>
            </div>
        </div>

        {{-- LANGKAH 2: Masukkan PIN 6 Digit --}}
        <div x-show="step === 2"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="flex flex-col gap-4 sm:gap-5">
            <div class="flex items-center justify-between rounded-2xl p-3 sm:p-3.5 bg-surface-inset border border-hairline">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-mute border border-hairline bg-surface">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <span class="block text-xs font-medium text-mute">Nomor HP</span>
                        <span class="block text-sm font-semibold tabular-nums text-ink truncate" x-text="maskedHp"></span>
                    </div>
                </div>
                <button type="button"
                        @click="goToStep1()"
                        class="min-h-11 sm:min-h-0 text-xs font-semibold px-3 py-1.5 rounded-lg text-primary hover:bg-surface transition cursor-pointer shrink-0">
                    Ubah
                </button>
            </div>

            <div class="text-center">
                <h2 class="text-lg sm:text-xl font-semibold tracking-tight text-ink">Masukkan 6 Digit PIN</h2>
                <p class="text-xs text-mute mt-1">Ketik atau tekan PIN keamanan akun Anda.</p>
            </div>

            <x-ui.pin-pad :portal="$portal" :locked="session('locked') ? true : false" />

            <button type="submit"
                    data-test="login-button"
                    :disabled="isLocked || pin.length < 6 || isSubmitting"
                    class="auth-hover-lift flex h-12 w-full items-center justify-center rounded-full bg-primary text-base font-semibold text-on-primary transition active:scale-[0.98] disabled:opacity-40 disabled:cursor-not-allowed hover:bg-primary-hover cursor-pointer">
                <span x-show="!isSubmitting">Masuk</span>
                <span x-show="isSubmitting" class="inline-flex items-center gap-2">
                    <svg class="animate-spin h-4 w-4 text-on-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span>Memeriksa...</span>
                </span>
            </button>

            <div class="text-center">
                <button type="button"
                        @click="openBantuanModal = true"
                        class="min-h-11 sm:min-h-0 inline-flex items-center justify-center rounded-lg px-2.5 py-1 text-xs sm:text-sm font-medium text-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/30 cursor-pointer">
                    Lupa PIN? Hubungi admin
                </button>
            </div>
        </div>
    </form>

    {{-- Footer Tautan Navigasi --}}
    <div class="mt-6 sm:mt-8 flex flex-wrap items-center justify-between gap-2 border-t border-hairline pt-4 text-xs">
        <a href="{{ route('home') }}" class="min-h-11 sm:min-h-0 inline-flex items-center gap-1.5 font-medium text-mute hover:text-ink transition">
            <svg class="size-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Kembali ke Beranda</span>
        </a>
        <div class="flex items-center gap-3">
            {{ $footerRight ?? '' }}
        </div>
    </div>

    {{-- Modal Dialog Bantuan (Teleport ke body agar selalu penuh viewport) --}}
    <template x-teleport="body">
        <div x-show="openBantuanModal"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 bg-slate-950/55 backdrop-blur-[2px]"
             role="dialog"
             aria-modal="true"
             aria-labelledby="judul-bantuan-modal"
             style="display: none;">
            <div class="fixed inset-0" @click="openBantuanModal = false" aria-hidden="true"></div>

            <div @click.stop
                 x-show="openBantuanModal"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                 x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                 class="relative z-10 w-full max-w-[400px] rounded-[24px] border border-hairline bg-surface p-6 shadow-2xl">
                <div class="flex items-start justify-between gap-3 pb-4 border-b border-hairline">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="flex size-10 shrink-0 items-center justify-center rounded-xl {{ $isKolektor ? 'bg-info-soft text-portal-kolektor' : 'bg-primary-soft text-primary' }}">
                            <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 9.75a3.375 3.375 0 116.75 0c0 1.46-.934 2.416-1.883 3.058-.637.431-1.087.98-1.087 1.749v.193m0 3.375h.008v.008h-.008v-.008zM21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-mute">Portal {{ $labelPortal }}</p>
                            <h3 id="judul-bantuan-modal" class="text-base sm:text-lg font-semibold tracking-tight text-ink leading-snug">Butuh Bantuan Masuk?</h3>
                        </div>
                    </div>

                    <button type="button"
                            @click="openBantuanModal = false"
                            aria-label="Tutup dialog bantuan"
                            class="flex size-9 shrink-0 items-center justify-center rounded-full bg-surface-inset text-mute transition hover:bg-hairline/70 hover:text-ink active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary cursor-pointer">
                        <flux:icon.x-mark class="size-4" />
                    </button>
                </div>

                <div class="mt-4 space-y-3.5 text-sm text-body leading-relaxed">
                    @if ($isKolektor)
                        <p>Akun kolektor didaftarkan oleh administrator sistem di kantor. Jika belum memiliki akun atau lupa PIN, silakan hubungi bagian administrasi.</p>
                    @else
                        <p>Pendaftaran nasabah baru dilakukan langsung oleh kolektor resmi KawalDuit saat kunjungan ke rumah atau pasar.</p>
                        <p>Jika lupa nomor atau PIN tabungan Anda, hubungi kolektor yang bertugas di wilayah Anda atau admin kantor.</p>
                    @endif

                    <div class="flex items-start gap-2.5 rounded-2xl border border-hairline bg-surface-inset px-3.5 py-3 text-xs text-mute leading-relaxed">
                        <svg class="mt-0.5 size-4 shrink-0 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Siapkan nama lengkap dan nomor HP terdaftar agar admin lebih cepat membantu verifikasi akun Anda.</span>
                    </div>
                </div>

                <div class="mt-5 flex flex-col gap-2.5">
                    @if ($waLink)
                        <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer"
                           class="auth-hover-lift flex h-11 min-h-[44px] w-full items-center justify-center gap-2 rounded-full bg-primary px-4 text-sm font-semibold text-on-primary shadow-xs transition hover:bg-primary-hover active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                            <svg class="size-4.5 fill-current shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.174.086.275.072.376-.044.101-.116.433-.506.549-.68.116-.173.231-.145.39-.086s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.099.824z" />
                            </svg>
                            <span>Hubungi WhatsApp Admin</span>
                        </a>

                        <button type="button" @click="openBantuanModal = false"
                                class="flex h-11 min-h-[44px] w-full items-center justify-center rounded-full border border-hairline bg-surface px-4 text-sm font-medium text-ink transition hover:bg-surface-inset active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/30 cursor-pointer">
                            Tutup
                        </button>
                    @else
                        <button type="button" @click="openBantuanModal = false"
                                class="auth-hover-lift flex h-11 min-h-[44px] w-full items-center justify-center rounded-full bg-primary px-4 text-sm font-semibold text-on-primary shadow-xs transition hover:bg-primary-hover active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 cursor-pointer">
                            Tutup
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </template>
</div>

<script>
    function loginFlow(config) {
        return {
            openBantuanModal: false,
            textBig: document.documentElement.classList.contains('big'),
            step: config.hasServerError ? 2 : 1,
            rawHp: '',
            displayHp: '',
            pin: '',
            showPin: false,
            hasError: config.hasServerError,
            isSubmitting: false,
            isLocked: config.isLocked,
            peekTimer: null,

            init() {
                if (config.oldHp) {
                    this.setHp(config.oldHp);
                }

                if (this.hasError) {
                    setTimeout(() => {
                        this.hasError = false;
                    }, 1200);
                }

                this.$watch('step', (val) => {
                    if (val === 2) {
                        this.$nextTick(() => {
                            if (this.$refs.pinInput) {
                                this.$refs.pinInput.focus();
                            }
                        });
                    }
                });
            },

            setHp(val) {
                let digits = String(val).replace(/\D/g, '');
                if (digits.startsWith('62')) {
                    digits = digits.substring(2);
                } else if (digits.startsWith('0')) {
                    digits = digits.substring(1);
                }

                this.displayHp = this.formatDisplay(digits);
                this.rawHp = digits ? '0' + digits : '';
            },

            formatDisplay(digits) {
                if (!digits) return '';
                if (digits.length <= 3) return digits;
                if (digits.length <= 7) return digits.slice(0, 3) + ' ' + digits.slice(3);
                return digits.slice(0, 3) + ' ' + digits.slice(3, 7) + ' ' + digits.slice(7, 12);
            },

            onHpInput(e) {
                const val = e.target.value;
                let digits = val.replace(/\D/g, '');
                if (digits.startsWith('62')) {
                    digits = digits.substring(2);
                } else if (digits.startsWith('0')) {
                    digits = digits.substring(1);
                }
                this.displayHp = this.formatDisplay(digits);
                this.rawHp = digits ? '0' + digits : '';
            },

            get isHpValid() {
                return this.rawHp.length >= 10;
            },

            get maskedHp() {
                if (!this.rawHp) return '+62 •••• ••••';
                const num = this.rawHp.startsWith('0') ? this.rawHp.substring(1) : this.rawHp;
                const awal = num.slice(0, 3);
                const akhir = num.slice(-4);
                return '+62 ' + awal + ' •••• ' + akhir;
            },

            goToStep2() {
                if (!this.isHpValid) return;
                this.step = 2;
                this.pin = '';
                this.hasError = false;
            },

            goToStep1() {
                this.step = 1;
                this.pin = '';
                this.hasError = false;
                this.$nextTick(() => {
                    if (this.$refs.hpInput) {
                        this.$refs.hpInput.focus();
                    }
                });
            },

            appendDigit(d) {
                if (this.isLocked || this.isSubmitting) return;
                if (this.pin.length >= 6) return;

                this.pin += String(d);
                this.hasError = false;

                if (this.pin.length === 6) {
                    this.submitForm();
                }
            },

            deleteDigit() {
                if (this.isLocked || this.isSubmitting) return;
                if (this.pin.length > 0) {
                    this.pin = this.pin.slice(0, -1);
                    this.hasError = false;
                }
            },

            peekPin() {
                if (this.isLocked || this.pin.length === 0) return;
                this.showPin = true;
                if (this.peekTimer) clearTimeout(this.peekTimer);
                this.peekTimer = setTimeout(() => {
                    this.showPin = false;
                }, 1200);
            },

            onPinDirectInput(e) {
                const val = String(e.target.value).replace(/\D/g, '').slice(0, 6);
                this.pin = val;
                if (this.pin.length === 6 && !this.isSubmitting && !this.isLocked) {
                    this.submitForm();
                }
            },

            submitForm() {
                if (this.isLocked || this.isSubmitting) return;
                this.isSubmitting = true;
                this.$nextTick(() => {
                    if (this.$refs.loginForm) {
                        this.$refs.loginForm.requestSubmit();
                    }
                });
            }
        };
    }
</script>
