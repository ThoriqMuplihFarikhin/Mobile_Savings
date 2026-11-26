<!DOCTYPE html>
<html lang="id" class="scroll-smooth" data-type="software">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="page-type" content="software">
    <meta name="site-kind" content="software">
    <meta name="theme-color" content="#064e3b">
    <meta name="description" content="KawalDuit — layanan tabungan harian dan paket sembako bersama petugas kolektor keliling resmi. Setoran tercatat seketika dengan struk WhatsApp dan PIN pribadi.">
    <title>KawalDuit — Tabungan Harian &amp; Kolektor Keliling Terpercaya</title>

    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <link rel="manifest" href="/manifest.webmanifest">

    <script>
        try {
            if (localStorage.getItem('td-text-size') === 'big') {
                document.documentElement.classList.add('big');
            }
        } catch (e) {}
    </script>

    @fonts
    @vite(['resources/css/app.css'])

    <style>
        :root {
            --kd-ease-out: cubic-bezier(0.23, 1, 0.32, 1);
            --kd-ease-in-out: cubic-bezier(0.77, 0, 0.175, 1);
        }

        /* Kontainer tunggal seragam untuk menjaga garis tepi kiri-kanan lurus di semua bagian */
        .kd-wrap {
            width: 100%;
            max-width: 1200px;
            margin-inline: auto;
            padding-inline: clamp(1.25rem, 4vw, 2.5rem);
        }

        /* Koreografi Masuk Hero (sekali saat muat, hanya transform & opacity) */
        @keyframes kdHeroRise {
            from {
                opacity: 0;
                transform: translateY(14px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes kdHeroCardIn {
            from {
                opacity: 0;
                transform: translateY(16px) scale(0.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes kdBarFill {
            from {
                transform: scaleX(0);
            }
            to {
                transform: scaleX(1);
            }
        }

        @keyframes kdLineDash {
            to {
                stroke-dashoffset: -24;
            }
        }

        .kd-enter {
            animation: kdHeroRise var(--kd-dur, 520ms) var(--kd-ease-out) var(--kd-delay, 0ms) both;
        }

        .kd-enter-card {
            animation: kdHeroCardIn 600ms var(--kd-ease-out) 90ms both;
        }

        .kd-bar-fill {
            transform-origin: left center;
            animation: kdBarFill 700ms var(--kd-ease-out) 360ms both;
        }

        .kd-line-dash {
            stroke-dasharray: 6 6;
            animation: kdLineDash 1.4s linear infinite;
        }

        /* Garis bawah tautan navigasi yang menggambar mulus saat hover */
        .kd-nav-link {
            position: relative;
        }
        .kd-nav-link::after {
            content: '';
            position: absolute;
            left: 0.25rem;
            right: 0.25rem;
            bottom: 0.45rem;
            height: 2px;
            border-radius: 9999px;
            background-color: var(--color-primary);
            transform: scaleX(0);
            transform-origin: left center;
            transition: transform 200ms var(--kd-ease-out);
        }

        /* Interaksi kartu, foto, & tombol (hover hanya di perangkat pointer halus, tap instan di sentuh) */
        .kd-card-lift {
            transition: transform 200ms var(--kd-ease-out), border-color 200ms ease, box-shadow 200ms var(--kd-ease-out);
        }

        .kd-photo-zoom {
            transition: transform 360ms var(--kd-ease-out);
        }

        .kd-btn-press {
            transition: transform 150ms var(--kd-ease-out), background-color 150ms ease, border-color 150ms ease, opacity 150ms ease;
        }
        .kd-btn-press:active {
            transform: scale(0.97);
        }

        @media (hover: hover) and (pointer: fine) {
            .kd-nav-link:hover::after {
                transform: scaleX(1);
            }
            .kd-card-lift:hover {
                transform: translateY(-3px);
                border-color: var(--color-primary);
            }
            .group:hover .kd-photo-zoom {
                transform: scale(1.03);
            }
            .kd-btn-press:hover {
                transform: translateY(-1px);
            }
            .kd-btn-press:active {
                transform: scale(0.97);
            }
        }

        /* Akordeon FAQ halus dengan CSS Grid rows */
        .kd-faq-panel {
            display: grid;
            grid-template-rows: 0fr;
            transition: grid-template-rows 240ms var(--kd-ease-out);
        }
        .kd-faq-panel[data-open="true"] {
            grid-template-rows: 1fr;
        }
        .kd-faq-inner {
            overflow: hidden;
            opacity: 0;
            transition: opacity 200ms ease;
        }
        .kd-faq-panel[data-open="true"] .kd-faq-inner {
            opacity: 1;
        }

        /* Hormati preferensi pengurangan gerak (D39, animate & choreograph) */
        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }
            .kd-enter,
            .kd-enter-card,
            .kd-bar-fill,
            .kd-line-dash {
                animation: none !important;
                opacity: 1 !important;
                transform: none !important;
            }
            .kd-card-lift,
            .kd-photo-zoom,
            .kd-btn-press,
            .kd-nav-link::after,
            .kd-faq-panel,
            .kd-faq-inner {
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body class="min-h-screen bg-canvas-warm text-ink antialiased selection:bg-primary selection:text-on-primary">

    <!-- Skip link untuk aksesibilitas keyboard -->
    <a href="#utama" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[60] focus:rounded-full focus:bg-primary focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-on-primary focus:outline-none focus:ring-2 focus:ring-surface">
        Lewati ke isi utama
    </a>

    <!-- Bilah Navigasi Atas (Sticky & Opaque Hairline sesuai DESIGN.md §5) -->
    <header class="sticky top-0 z-50 border-b border-hairline-warm bg-surface">
        <div class="kd-wrap flex h-18 sm:h-20 items-center justify-between gap-4">
            <!-- Logo Resmi KawalDuit -->
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 sm:gap-3 group focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 rounded-xl">
                <x-app-logo-icon class="size-10 sm:size-11 shrink-0 transition-transform duration-150 group-hover:scale-105" />
                <div class="flex flex-col text-left">
                    <span class="text-lg sm:text-xl font-bold tracking-tight leading-tight">
                        <span class="text-ink">Kawal</span><span class="text-portal-nasabah">Duit</span>
                    </span>
                    <span class="text-xs font-medium text-mute leading-none mt-0.5">Tabungan Digital</span>
                </div>
            </a>

            <!-- Navigasi Desktop -->
            <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-6 text-sm font-medium text-body">
                <a href="#cara-kerja" class="kd-nav-link min-h-[44px] inline-flex items-center px-1 hover:text-ink transition-colors">Cara Kerja</a>
                <a href="#program" class="kd-nav-link min-h-[44px] inline-flex items-center px-1 hover:text-ink transition-colors">Program Tabungan</a>
                <a href="#keamanan" class="kd-nav-link min-h-[44px] inline-flex items-center px-1 hover:text-ink transition-colors">Keamanan</a>
                <a href="#faq" class="kd-nav-link min-h-[44px] inline-flex items-center px-1 hover:text-ink transition-colors">Bantuan</a>
            </nav>

            <!-- Tombol Aksesibilitas & Masuk Portal -->
            <div class="flex items-center gap-2 sm:gap-3">
                <button type="button"
                        id="textSizeToggleBtn"
                        onclick="toggleTextSize()"
                        aria-label="Perbesar ukuran teks"
                        aria-pressed="false"
                        title="Mode Teks Besar ramah orang tua"
                        class="kd-btn-press inline-flex min-h-[44px] items-center gap-1.5 rounded-full border border-hairline-strong bg-surface px-3 sm:px-3.5 text-xs font-semibold text-ink hover:bg-inset focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                    <span class="text-sm font-semibold">A+</span>
                    <span class="hidden sm:inline">Teks Besar</span>
                </button>

                @auth
                    <a href="{{ route('dashboard') }}"
                       class="kd-btn-press hidden sm:inline-flex min-h-[44px] items-center justify-center rounded-full bg-primary px-5 text-sm font-semibold text-on-primary hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                        Ke Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="kd-btn-press hidden sm:inline-flex min-h-[44px] items-center justify-center rounded-full bg-primary px-5 text-sm font-semibold text-on-primary hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                        Masuk Nasabah
                    </a>
                @endauth

                <!-- Tombol Menu Mobile -->
                <button type="button"
                        id="mobileMenuBtn"
                        onclick="toggleMobileMenu()"
                        aria-label="Buka menu navigasi"
                        aria-expanded="false"
                        aria-controls="mobileMenu"
                        class="kd-btn-press inline-flex lg:hidden min-h-[44px] min-w-[44px] items-center justify-center rounded-xl border border-hairline bg-surface text-ink hover:bg-inset focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                    <svg id="mobileMenuIconOpen" class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                    <svg id="mobileMenuIconClose" class="size-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Drawer Navigasi Mobile -->
        <div id="mobileMenu" class="hidden lg:hidden border-t border-hairline bg-surface px-5 py-4 space-y-1">
            <a href="#cara-kerja" onclick="toggleMobileMenu()" class="flex min-h-[44px] items-center rounded-xl px-3 text-base font-medium text-body hover:bg-canvas-warm hover:text-primary">Cara Kerja</a>
            <a href="#program" onclick="toggleMobileMenu()" class="flex min-h-[44px] items-center rounded-xl px-3 text-base font-medium text-body hover:bg-canvas-warm hover:text-primary">Program Tabungan</a>
            <a href="#keamanan" onclick="toggleMobileMenu()" class="flex min-h-[44px] items-center rounded-xl px-3 text-base font-medium text-body hover:bg-canvas-warm hover:text-primary">Keamanan</a>
            <a href="#faq" onclick="toggleMobileMenu()" class="flex min-h-[44px] items-center rounded-xl px-3 text-base font-medium text-body hover:bg-canvas-warm hover:text-primary">Bantuan</a>

            <div class="pt-3 mt-2 border-t border-hairline grid grid-cols-1 gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" onclick="toggleMobileMenu()" class="kd-btn-press flex min-h-[48px] items-center justify-center rounded-full bg-primary text-sm font-semibold text-on-primary">
                        Ke Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" onclick="toggleMobileMenu()" class="kd-btn-press flex min-h-[48px] items-center justify-center rounded-full bg-primary text-sm font-semibold text-on-primary">
                        Masuk Nasabah
                    </a>
                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('login.kolektor') }}" onclick="toggleMobileMenu()" class="kd-btn-press flex min-h-[44px] items-center justify-center rounded-full bg-portal-kolektor text-xs font-semibold text-white">
                            Masuk Kolektor
                        </a>
                        <a href="{{ route('login.admin') }}" onclick="toggleMobileMenu()" class="kd-btn-press flex min-h-[44px] items-center justify-center rounded-full border border-hairline-strong bg-surface text-xs font-semibold text-ink">
                            Masuk Admin
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </header>

    <main id="utama">
        <!-- BAGIAN 1: HERO (Kanvas Hangat #f0fdf4 & Komposisi Foto + Buku Digital) -->
        <section class="py-14 sm:py-20 lg:py-24 bg-canvas-warm">
            <div class="kd-wrap">
                <div class="grid lg:grid-cols-12 gap-10 lg:gap-12 items-center">

                    <!-- Kolom Kiri: Koreografi Lead -> Support -->
                    <div class="lg:col-span-6 space-y-6 text-left">
                        <h1 style="--kd-delay: 0ms; --kd-dur: 560ms;"
                            class="kd-enter text-3xl sm:text-5xl lg:text-[50px] font-semibold tracking-[-0.03em] text-ink leading-[1.12] max-w-xl text-balance">
                            Menabung harian dari rumah, <span class="text-primary">saldo tercatat</span> langsung di HP.
                        </h1>

                        <p style="--kd-delay: 75ms; --kd-dur: 500ms;"
                           class="kd-enter text-base sm:text-lg text-body leading-relaxed max-w-xl">
                            Petugas kolektor resmi menjemput setoran Anda di rumah atau tempat usaha. Setiap transaksi langsung memperbarui saldo dan mengirim struk digital ke WhatsApp Anda.
                        </p>

                        <!-- Aksi Utama Hero -->
                        <div style="--kd-delay: 130ms; --kd-dur: 480ms;"
                             class="kd-enter pt-1 flex flex-col sm:flex-row items-stretch sm:items-center gap-3.5">
                            <a href="#program"
                               class="kd-btn-press group inline-flex min-h-[48px] items-center justify-center gap-2 rounded-full bg-primary px-7 py-3 text-base font-semibold text-on-primary hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                                <span>Lihat program tabungan</span>
                                <svg class="size-4.5 transition-transform duration-150 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                </svg>
                            </a>
                            <a href="#cara-kerja"
                               class="kd-btn-press inline-flex min-h-[48px] items-center justify-center rounded-full border border-hairline-strong bg-surface px-7 py-3 text-base font-semibold text-ink hover:bg-inset focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                                Lihat cara kerja
                            </a>
                        </div>

                        <!-- Sorotan Mekanisme Nyata -->
                        <dl style="--kd-delay: 185ms; --kd-dur: 450ms;"
                            class="kd-enter pt-6 border-t border-hairline-warm grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-5">
                            <div class="flex items-start gap-2.5">
                                <svg class="size-4.5 text-primary shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                                </svg>
                                <div>
                                    <dt class="text-sm font-semibold text-ink">Saldo seketika</dt>
                                    <dd class="text-sm text-mute mt-0.5">Langsung tercatat di HP.</dd>
                                </div>
                            </div>
                            <div class="flex items-start gap-2.5">
                                <svg class="size-4.5 text-primary shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 9.75a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375m-13.5 3.01c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 01.778-.332 48.294 48.294 0 005.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" />
                                </svg>
                                <div>
                                    <dt class="text-sm font-semibold text-ink">Struk WhatsApp</dt>
                                    <dd class="text-sm text-mute mt-0.5">Terkirim otomatis ke WA.</dd>
                                </div>
                            </div>
                            <div class="flex items-start gap-2.5">
                                <svg class="size-4.5 text-primary shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                </svg>
                                <div>
                                    <dt class="text-sm font-semibold text-ink">PIN 6 digit</dt>
                                    <dd class="text-sm text-mute mt-0.5">Aman dan teraudit rapi.</dd>
                                </div>
                            </div>
                        </dl>
                    </div>

                    <!-- Kolom Kanan: Foto Nasabah & Ringkasan Buku Digital Selaras Tepi -->
                    <div class="lg:col-span-6 kd-enter-card">
                        <div class="relative">
                            <div class="group overflow-hidden rounded-[24px] border border-hairline-warm bg-surface aspect-[4/3]">
                                <img src="/images/landing/nasabah-menabung.webp"
                                     alt="Ibu rumah tangga memeriksa saldo tabungan KawalDuit melalui ponsel di rumah pada pagi hari"
                                     width="1200"
                                     height="896"
                                     fetchpriority="high"
                                     class="kd-photo-zoom h-full w-full object-cover object-center" />
                            </div>

                            <!-- Kartu Saldo Ringkas (Berada rapi di dalam bingkai kanan-kiri tanpa memotong subjek foto) -->
                            <div class="mt-3 sm:mt-0 sm:absolute sm:bottom-4 sm:left-4 sm:w-[296px] rounded-[18px] bg-primary-deep p-4 sm:p-5 text-on-hero border border-white/15 shadow-[0_14px_28px_-8px_rgba(6,78,59,0.34)]">
                                <div class="flex items-center justify-between gap-2 mb-1.5">
                                    <span class="text-xs font-medium text-on-hero-mute">
                                        @auth
                                            Total saldo Anda
                                        @else
                                            Contoh buku digital
                                        @endauth
                                    </span>
                                    <span class="rounded-full bg-white/10 px-2 py-0.5 text-[11px] font-medium text-emerald-200 tabular-nums">
                                        Terverifikasi
                                    </span>
                                </div>

                                <p class="text-2xl sm:text-[28px] font-semibold tracking-[-0.02em] tabular-nums text-on-hero leading-tight">
                                    @auth
                                        @php
                                            $userSaldo = auth()->user()->saldoProduks ? (float) auth()->user()->saldoProduks->sum('saldo') : 0.0;
                                        @endphp
                                        Rp {{ number_format($userSaldo, 0, ',', '.') }}
                                    @else
                                        Rp 4.850.000
                                    @endauth
                                </p>

                                <div class="mt-3 pt-2.5 border-t border-white/15 flex items-center justify-between gap-2 text-xs">
                                    <span class="text-on-hero-mute">Setoran lewat kolektor</span>
                                    <span class="font-semibold tabular-nums text-emerald-200">+Rp 20.000</span>
                                </div>

                                <div class="mt-2.5 h-1.5 w-full rounded-full bg-white/15 overflow-hidden">
                                    <div class="kd-bar-fill h-full rounded-full bg-decor-gold" style="width: 75%;"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- BAGIAN 2: CARA KERJA MENABUNG (Split Seimbang Foto Lapangan + 4 Langkah Bernomor) -->
        <section id="cara-kerja" class="py-16 sm:py-24 bg-surface border-t border-hairline">
            <div class="kd-wrap">
                <div class="max-w-2xl mb-10 sm:mb-12">
                    <h2 class="text-2xl sm:text-4xl font-semibold tracking-[-0.02em] text-ink">
                        Cara menabung di KawalDuit
                    </h2>
                    <p class="mt-3 text-base sm:text-lg text-body leading-relaxed">
                        Empat langkah praktis agar menabung terasa ringan bagi warga di rumah maupun pedagang di pasar.
                    </p>
                </div>

                <div class="grid lg:grid-cols-12 gap-8 lg:gap-10 items-stretch">
                    <!-- Kolom Kiri: Foto Kolektor di Lapangan (Tinggi sejajar ujung atas & bawah kartu langkah) -->
                    <div class="lg:col-span-5">
                        <div class="group h-full overflow-hidden rounded-[24px] border border-hairline bg-canvas-warm aspect-[4/3] lg:aspect-auto lg:min-h-[420px]">
                            <img src="/images/landing/kolektor-lapangan.webp"
                                 alt="Petugas kolektor resmi berseragam hijau mencatat setoran warga secara ramah di depan warung"
                                 width="1200"
                                 height="896"
                                 loading="lazy"
                                 class="kd-photo-zoom h-full w-full object-cover object-top" />
                        </div>
                    </div>

                    <!-- Kolom Kanan: 4 Langkah Alur Bernomor Rapi -->
                    <div class="lg:col-span-7 grid sm:grid-cols-2 gap-5">
                        <!-- Langkah 1 -->
                        <div class="group rounded-[20px] border border-hairline bg-surface p-6 kd-card-lift flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-3 mb-5">
                                    <div class="size-10 rounded-[12px] bg-primary-soft text-on-primary-soft flex items-center justify-center shrink-0 transition-transform duration-150 group-hover:scale-105">
                                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z" />
                                        </svg>
                                    </div>
                                    <span class="text-sm font-semibold tabular-nums text-mute">01</span>
                                </div>
                                <h3 class="text-base sm:text-lg font-semibold text-ink">Daftar lewat petugas resmi</h3>
                                <p class="mt-2 text-sm text-body leading-relaxed">
                                    Kolektor mendaftarkan nomor HP dan pilihan tabungan Anda langsung saat kunjungan pertama.
                                </p>
                            </div>
                        </div>

                        <!-- Langkah 2 -->
                        <div class="group rounded-[20px] border border-hairline bg-surface p-6 kd-card-lift flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-3 mb-5">
                                    <div class="size-10 rounded-[12px] bg-primary-soft text-on-primary-soft flex items-center justify-center shrink-0 transition-transform duration-150 group-hover:scale-105">
                                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" />
                                        </svg>
                                    </div>
                                    <span class="text-sm font-semibold tabular-nums text-mute">02</span>
                                </div>
                                <h3 class="text-base sm:text-lg font-semibold text-ink">Setor rutin di rumah atau lapak</h3>
                                <p class="mt-2 text-sm text-body leading-relaxed">
                                    Serahkan setoran tunai harian sesuai kemampuan tabungan bebas maupun target paket Anda.
                                </p>
                            </div>
                        </div>

                        <!-- Langkah 3 -->
                        <div class="group rounded-[20px] border border-hairline bg-surface p-6 kd-card-lift flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-3 mb-5">
                                    <div class="size-10 rounded-[12px] bg-primary-soft text-on-primary-soft flex items-center justify-center shrink-0 transition-transform duration-150 group-hover:scale-105">
                                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" />
                                        </svg>
                                    </div>
                                    <span class="text-sm font-semibold tabular-nums text-mute">03</span>
                                </div>
                                <h3 class="text-base sm:text-lg font-semibold text-ink">Struk otomatis ke WhatsApp</h3>
                                <p class="mt-2 text-sm text-body leading-relaxed">
                                    Begitu petugas menyimpan nominal setoran, konfirmasi dan saldo terbaru masuk ke WhatsApp.
                                </p>
                            </div>
                        </div>

                        <!-- Langkah 4 -->
                        <div class="group rounded-[20px] border border-hairline bg-surface p-6 kd-card-lift flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-3 mb-5">
                                    <div class="size-10 rounded-[12px] bg-primary-soft text-on-primary-soft flex items-center justify-center shrink-0 transition-transform duration-150 group-hover:scale-105">
                                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.25v8.25a1.5 1.5 0 01-1.5 1.5H5.25a1.5 1.5 0 01-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 109.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1114.625 7.5H12m0 0V21m-8.625-9.75h18c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125h-18c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                                        </svg>
                                    </div>
                                    <span class="text-sm font-semibold tabular-nums text-mute">04</span>
                                </div>
                                <h3 class="text-base sm:text-lg font-semibold text-ink">Pantau dan cairkan hasilnya</h3>
                                <p class="mt-2 text-sm text-body leading-relaxed">
                                    Cek riwayat kapan saja di HP, ajukan penarikan tunai, atau terima paket sembako menjelang Lebaran.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- BAGIAN 3: PILIHAN PROGRAM TABUNGAN AKTIF (Pita Kontras Hijau Tua #064e3b + Grid Tanpa Lubang) -->
        <section id="program" class="py-16 sm:py-24 bg-primary-deep text-on-hero">
            <div class="kd-wrap">
                <div class="grid lg:grid-cols-12 gap-8 lg:gap-10 items-center mb-10 sm:mb-12">
                    <div class="lg:col-span-7 space-y-5">
                        <h2 class="text-2xl sm:text-4xl font-semibold tracking-[-0.02em] text-on-hero">
                            Program tabungan yang tersedia
                        </h2>
                        <p class="text-base sm:text-lg text-on-hero-mute leading-relaxed max-w-xl">
                            Pilih tabungan fleksibel yang bisa ditarik kapan saja atau paket barang terencana menjelang Hari Raya. Pendaftaran dilakukan langsung melalui kolektor resmi di wilayah Anda.
                        </p>
                        <div>
                            <a href="{{ route('login') }}"
                               class="kd-btn-press inline-flex min-h-[48px] items-center justify-center rounded-full bg-surface px-6 text-sm font-semibold text-on-primary-soft hover:bg-canvas-warm">
                                Cek akun Anda
                            </a>
                        </div>
                    </div>

                    <!-- Foto Paket Sembako Nyata -->
                    <div class="lg:col-span-5">
                        <div class="group overflow-hidden rounded-[20px] border border-white/15 bg-primary/30 aspect-[16/9]">
                            <img src="/images/landing/paket-sembako.webp"
                                 alt="Paket sembako Hari Raya berisi beras, minyak goreng, gula, teh, dan kue kaleng berikat pita hijau"
                                 width="1200"
                                 height="669"
                                 loading="lazy"
                                 class="kd-photo-zoom h-full w-full object-cover" />
                        </div>
                    </div>
                </div>

                @php
                    $jumlahProduk = isset($produkList) ? count($produkList) : 0;
                    $gridProgramClass = match (true) {
                        $jumlahProduk === 1 => 'grid grid-cols-1 max-w-xl',
                        $jumlahProduk === 2 || $jumlahProduk === 4 || $jumlahProduk === 0 => 'grid sm:grid-cols-2 gap-6',
                        $jumlahProduk === 5 => 'grid sm:grid-cols-2 lg:grid-cols-6 gap-6',
                        default => 'grid sm:grid-cols-2 lg:grid-cols-3 gap-6',
                    };
                @endphp

                <!-- Grid Kartu Program Aktif dari Database (Simetris untuk berbagai jumlah produk, tanpa bocor harga item) -->
                <div class="{{ $gridProgramClass }}">
                    @if($jumlahProduk > 0)
                        @foreach($produkList as $idx => $p)
                            @php
                                $isPaket = ($p['tipe'] ?? null) === 'paket';
                                $nominalDasar = $isPaket
                                    ? ($p['harga_per_hari'] ?? $p['minimal_setor'] ?? 0)
                                    : ($p['minimal_setor'] ?? 0);
                                $spanClass = $jumlahProduk === 5
                                    ? ($idx < 3 ? 'lg:col-span-2' : 'lg:col-span-3')
                                    : '';
                            @endphp
                            <article class="group kd-card-lift {{ $spanClass }} flex flex-col justify-between rounded-[20px] border border-transparent bg-surface text-ink p-6 sm:p-7">
                                <div>
                                    <div class="flex items-center justify-between gap-3 mb-5">
                                        <span class="size-10 rounded-[12px] {{ $isPaket ? 'bg-tile-teal-bg text-tile-teal-fg' : 'bg-primary-soft text-on-primary-soft' }} flex items-center justify-center shrink-0 transition-transform duration-150 group-hover:scale-105">
                                            @if($isPaket)
                                                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                                                </svg>
                                            @else
                                                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            @endif
                                        </span>
                                        <span class="inline-flex items-center rounded-full {{ $isPaket ? 'bg-tile-teal-bg text-tile-teal-fg' : 'bg-primary-soft text-on-primary-soft' }} px-3 py-1 text-xs font-medium">
                                            {{ $isPaket ? 'Paket terencana' : 'Tabungan bebas' }}
                                        </span>
                                    </div>

                                    <h3 class="text-xl font-semibold text-ink leading-snug">{{ $p['nama'] ?? '' }}</h3>

                                    <p class="mt-2 text-2xl font-semibold tabular-nums text-primary">
                                        @if($isPaket)
                                            Rp {{ number_format((float) $nominalDasar, 0, ',', '.') }}<span class="text-sm font-medium text-mute"> / hari</span>
                                        @else
                                            Mulai Rp {{ number_format((float) $nominalDasar, 0, ',', '.') }}
                                        @endif
                                    </p>

                                    @if($isPaket && !empty($p['isi_paket']) && is_array($p['isi_paket']))
                                        <ul class="mt-4 pt-4 border-t border-hairline space-y-2 text-sm text-body">
                                            @foreach(array_slice($p['isi_paket'], 0, 4) as $item)
                                                <li class="flex items-center gap-2">
                                                    <svg class="size-4 text-primary shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                                    </svg>
                                                    <span>{{ $item['nama'] ?? '' }} ({{ $item['jumlah'] ?? '' }})</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <p class="mt-4 pt-4 border-t border-hairline text-sm text-body leading-relaxed">
                                            {{ $isPaket ? 'Setoran harian rutin yang disalurkan dalam bentuk paket kebutuhan menjelang Hari Raya.' : 'Setor kapan saja sesuai kemampuan Anda. Saldo dapat diajukan untuk penarikan kapan pun diperlukan.' }}
                                        </p>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    @else
                        <article class="group kd-card-lift flex flex-col justify-between rounded-[20px] border border-transparent bg-surface text-ink p-6 sm:p-7">
                            <div>
                                <div class="flex items-center justify-between gap-3 mb-5">
                                    <span class="size-10 rounded-[12px] bg-primary-soft text-on-primary-soft flex items-center justify-center shrink-0 transition-transform duration-150 group-hover:scale-105">
                                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </span>
                                    <span class="inline-flex items-center rounded-full bg-primary-soft px-3 py-1 text-xs font-medium text-on-primary-soft">Tabungan bebas</span>
                                </div>
                                <h3 class="text-xl font-semibold text-ink">Tabungan Bebas</h3>
                                <p class="mt-2 text-2xl font-semibold tabular-nums text-primary">Setoran fleksibel</p>
                                <p class="mt-4 pt-4 border-t border-hairline text-sm text-body leading-relaxed">
                                    Setor kapan saja sesuai kemampuan Anda dan tarik saldo sewaktu-waktu tanpa penalti.
                                </p>
                            </div>
                        </article>

                        <article class="group kd-card-lift flex flex-col justify-between rounded-[20px] border border-transparent bg-surface text-ink p-6 sm:p-7">
                            <div>
                                <div class="flex items-center justify-between gap-3 mb-5">
                                    <span class="size-10 rounded-[12px] bg-tile-teal-bg text-tile-teal-fg flex items-center justify-center shrink-0 transition-transform duration-150 group-hover:scale-105">
                                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                                        </svg>
                                    </span>
                                    <span class="inline-flex items-center rounded-full bg-tile-teal-bg text-tile-teal-fg px-3 py-1 text-xs font-medium">Paket terencana</span>
                                </div>
                                <h3 class="text-xl font-semibold text-ink">Paket Sembako Lebaran</h3>
                                <p class="mt-2 text-2xl font-semibold tabular-nums text-primary">Cicilan harian</p>
                                <p class="mt-4 pt-4 border-t border-hairline text-sm text-body leading-relaxed">
                                    Menabung ringan setiap hari untuk kebutuhan pokok keluarga menjelang Hari Raya Idul Fitri.
                                </p>
                            </div>
                        </article>
                    @endif
                </div>
            </div>
        </section>

        <!-- BAGIAN 4: ARSITEKTUR KEAMANAN (Rantai Verifikasi 3-Tahap + Grid Spesifikasi Terpadu) -->
        <section id="keamanan" class="py-16 sm:py-24 bg-surface">
            <div class="kd-wrap">
                <div class="grid lg:grid-cols-12 gap-10 lg:gap-12 items-stretch">

                    <!-- Kolom Kiri (5 cols): Penjelasan + Rantai Pengamanan 3 Tahap -->
                    <div class="lg:col-span-5 flex flex-col justify-between gap-6">
                        <div>
                            <h2 class="text-2xl sm:text-4xl font-semibold tracking-[-0.02em] text-ink">
                                Keamanan yang dapat Anda periksa setiap saat
                            </h2>
                            <p class="mt-3 text-base text-body leading-relaxed">
                                Tabungan tunai membutuhkan bukti nyata. KawalDuit melindungi pencatatan dari rumah hingga laporan kantor.
                            </p>
                        </div>

                        <!-- Diagram Visual Alur Pengamanan 3 Tahap -->
                        <div class="rounded-[20px] bg-canvas-warm border border-hairline-warm p-5 sm:p-6">
                            <p class="text-xs font-semibold text-primary mb-4">Alur pengamanan setiap setoran</p>
                            <div>
                                <div class="flex items-center gap-3 rounded-xl bg-surface border border-hairline p-3">
                                    <span class="size-9 rounded-lg bg-primary-soft text-on-primary-soft flex items-center justify-center shrink-0">
                                        <svg class="size-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-ink">Setoran tunai di tempat</p>
                                        <p class="text-xs text-mute">Dicatat langsung dengan identitas kolektor</p>
                                    </div>
                                </div>

                                <div class="flex justify-center" aria-hidden="true">
                                    <svg class="h-5 w-6 text-primary" viewBox="0 0 24 20" fill="none">
                                        <line x1="12" y1="0" x2="12" y2="20" stroke="currentColor" stroke-width="2" class="kd-line-dash" />
                                    </svg>
                                </div>

                                <div class="flex items-center gap-3 rounded-xl bg-surface border border-hairline p-3">
                                    <span class="size-9 rounded-lg bg-primary-soft text-on-primary-soft flex items-center justify-center shrink-0">
                                        <svg class="size-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-ink">Validasi PIN &amp; jejak waktu</p>
                                        <p class="text-xs text-mute">Tercatat permanen tanpa edit diam-diam</p>
                                    </div>
                                </div>

                                <div class="flex justify-center" aria-hidden="true">
                                    <svg class="h-5 w-6 text-primary" viewBox="0 0 24 20" fill="none">
                                        <line x1="12" y1="0" x2="12" y2="20" stroke="currentColor" stroke-width="2" class="kd-line-dash" />
                                    </svg>
                                </div>

                                <div class="flex items-center gap-3 rounded-xl bg-surface border border-hairline p-3">
                                    <span class="size-9 rounded-lg bg-primary-soft text-on-primary-soft flex items-center justify-center shrink-0">
                                        <svg class="size-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-ink">Struk WA &amp; rekonsiliasi kantor</p>
                                        <p class="text-xs text-mute">Nasabah dan kas kantor cocok setiap hari</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kolom Kanan (7 cols): Panel Spesifikasi Keamanan Terpadu (Ritme Berbeda dari Bagian Langkah) -->
                    <div class="lg:col-span-7 rounded-[24px] border border-hairline-warm bg-canvas-warm overflow-hidden grid sm:grid-cols-2">
                        <div class="p-6 sm:p-7 border-b border-hairline-warm sm:border-r flex flex-col justify-between">
                            <div>
                                <div class="size-10 rounded-[12px] bg-surface border border-hairline text-primary flex items-center justify-center mb-4">
                                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                    </svg>
                                </div>
                                <h3 class="text-base sm:text-lg font-semibold text-ink">Dilindungi PIN pribadi 6 digit</h3>
                                <p class="mt-2 text-sm text-body leading-relaxed">
                                    Akses akun maupun konfirmasi penarikan dana memakai PIN rahasia dengan penguncian otomatis bila terjadi percobaan salah berulang.
                                </p>
                            </div>
                        </div>

                        <div class="p-6 sm:p-7 border-b border-hairline-warm flex flex-col justify-between">
                            <div>
                                <div class="size-10 rounded-[12px] bg-surface border border-hairline text-primary flex items-center justify-center mb-4">
                                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                    </svg>
                                </div>
                                <h3 class="text-base sm:text-lg font-semibold text-ink">Jejak audit waktu &amp; petugas</h3>
                                <p class="mt-2 text-sm text-body leading-relaxed">
                                    Setiap setoran maupun koreksi mencatat tanggal, jam pencatatan, sumber transaksi, dan nama kolektor yang bertugas secara terbuka.
                                </p>
                            </div>
                        </div>

                        <div class="p-6 sm:p-7 border-b sm:border-b-0 sm:border-r border-hairline-warm flex flex-col justify-between">
                            <div>
                                <div class="size-10 rounded-[12px] bg-surface border border-hairline text-primary flex items-center justify-center mb-4">
                                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                                    </svg>
                                </div>
                                <h3 class="text-base sm:text-lg font-semibold text-ink">Rekonsiliasi kas fisik harian</h3>
                                <p class="mt-2 text-sm text-body leading-relaxed">
                                    Setiap akhir rute kunjungan, uang tunai yang dibawa kolektor dicocokkan langsung dengan jumlah setoran tercatat di sistem.
                                </p>
                            </div>
                        </div>

                        <div class="p-6 sm:p-7 flex flex-col justify-between">
                            <div>
                                <div class="size-10 rounded-[12px] bg-surface border border-hairline text-primary flex items-center justify-center mb-4">
                                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" />
                                    </svg>
                                </div>
                                <h3 class="text-base sm:text-lg font-semibold text-ink">Jalur pengaduan langsung ke admin</h3>
                                <p class="mt-2 text-sm text-body leading-relaxed">
                                    Bila terdapat ketidaksesuaian catatan atau kendala penarikan, Anda dapat mengirim komplain resmi langsung dari akun nasabah.
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- BAGIAN 5: FAQ (Split 4/8 sejajar garis tepi .kd-wrap, Pertanyaan Pertama Terbuka) -->
        <section id="faq" class="py-16 sm:py-24 bg-canvas-warm border-t border-hairline">
            <div class="kd-wrap">
                <div class="grid lg:grid-cols-12 gap-10 lg:gap-12 items-start">
                    <div class="lg:col-span-4 lg:sticky lg:top-28">
                        <h2 class="text-2xl sm:text-3xl font-semibold tracking-[-0.02em] text-ink">
                            Pertanyaan yang sering ditanyakan
                        </h2>
                        <p class="mt-3 text-base text-body leading-relaxed">
                            Jawaban ringkas mengenai cara menabung, keamanan transaksi, dan pencairan dana.
                        </p>
                    </div>

                    <div class="lg:col-span-8 space-y-3.5">
                        <!-- FAQ 1 -->
                        <div class="rounded-[18px] bg-surface border border-hairline-warm overflow-hidden">
                            <button type="button"
                                    onclick="toggleFaq(1)"
                                    id="faq-btn-1"
                                    aria-expanded="true"
                                    aria-controls="faq-answer-1"
                                    class="w-full min-h-[56px] flex justify-between items-center gap-4 p-5 text-left font-semibold text-ink text-base hover:bg-canvas-warm/60 transition-colors">
                                <span>Apakah aman menabung melalui petugas kolektor keliling?</span>
                                <svg id="faq-icon-1" class="size-5 text-primary shrink-0 transition-transform duration-200 rotate-45" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                            </button>
                            <div id="faq-answer-1" data-open="true" class="kd-faq-panel">
                                <div class="kd-faq-inner">
                                    <div class="px-5 pb-5 pt-2 text-body text-sm sm:text-base leading-relaxed border-t border-hairline">
                                        Sangat aman. Setiap kali Anda menyerahkan uang setoran kepada petugas kolektor resmi kami, petugas menginputnya di aplikasi dan Anda langsung menerima pesan konfirmasi WhatsApp beserta struk digital saat itu juga.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- FAQ 2 -->
                        <div class="rounded-[18px] bg-surface border border-hairline-warm overflow-hidden">
                            <button type="button"
                                    onclick="toggleFaq(2)"
                                    id="faq-btn-2"
                                    aria-expanded="false"
                                    aria-controls="faq-answer-2"
                                    class="w-full min-h-[56px] flex justify-between items-center gap-4 p-5 text-left font-semibold text-ink text-base hover:bg-canvas-warm/60 transition-colors">
                                <span>Bagaimana jika saya orang tua yang kurang terbiasa memakai smartphone?</span>
                                <svg id="faq-icon-2" class="size-5 text-primary shrink-0 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                            </button>
                            <div id="faq-answer-2" data-open="false" class="kd-faq-panel">
                                <div class="kd-faq-inner">
                                    <div class="px-5 pb-5 pt-2 text-body text-sm sm:text-base leading-relaxed border-t border-hairline">
                                        Tidak masalah. Petugas kami melayani secara langsung dan ramah. Anda cukup melihat pesan WhatsApp yang masuk tiap selesai setor, atau mengaktifkan tombol "Teks Besar" (A+) agar tulisan di layar lebih jelas dibaca.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- FAQ 3 -->
                        <div class="rounded-[18px] bg-surface border border-hairline-warm overflow-hidden">
                            <button type="button"
                                    onclick="toggleFaq(3)"
                                    id="faq-btn-3"
                                    aria-expanded="false"
                                    aria-controls="faq-answer-3"
                                    class="w-full min-h-[56px] flex justify-between items-center gap-4 p-5 text-left font-semibold text-ink text-base hover:bg-canvas-warm/60 transition-colors">
                                <span>Kapan Paket Sembako Lebaran disalurkan kepada nasabah?</span>
                                <svg id="faq-icon-3" class="size-5 text-primary shrink-0 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                            </button>
                            <div id="faq-answer-3" data-open="false" class="kd-faq-panel">
                                <div class="kd-faq-inner">
                                    <div class="px-5 pb-5 pt-2 text-body text-sm sm:text-base leading-relaxed border-t border-hairline">
                                        Paket Sembako Lebaran disalurkan menjelang Hari Raya Idul Fitri sesuai jadwal yang ditetapkan kantor, dan dapat diantarkan langsung ke rumah Anda oleh petugas kolektor atau diambil di lokasi resmi.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- FAQ 4 -->
                        <div class="rounded-[18px] bg-surface border border-hairline-warm overflow-hidden">
                            <button type="button"
                                    onclick="toggleFaq(4)"
                                    id="faq-btn-4"
                                    aria-expanded="false"
                                    aria-controls="faq-answer-4"
                                    class="w-full min-h-[56px] flex justify-between items-center gap-4 p-5 text-left font-semibold text-ink text-base hover:bg-canvas-warm/60 transition-colors">
                                <span>Bisakah saya menarik uang sebelum jangka waktu berakhir?</span>
                                <svg id="faq-icon-4" class="size-5 text-primary shrink-0 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                            </button>
                            <div id="faq-answer-4" data-open="false" class="kd-faq-panel">
                                <div class="kd-faq-inner">
                                    <div class="px-5 pb-5 pt-2 text-body text-sm sm:text-base leading-relaxed border-t border-hairline">
                                        Untuk produk <strong>Tabungan Bebas</strong>, dana dapat ditarik kapan saja melalui pengajuan di aplikasi atau petugas kolektor. Sedangkan produk <strong>Paket Sembako</strong> dicairkan sesuai periode paket menjelang Hari Raya.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- BAGIAN 6: FOOTER (Midnight Navy #0f172a) -->
    <footer class="bg-ink text-white/80 pt-14 pb-10 sm:pt-16 sm:pb-12">
        <div class="kd-wrap">

            <!-- Grid Footer -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 pb-10 border-b border-white/15">
                <div class="space-y-4 md:col-span-2">
                    <div class="flex items-center gap-2.5">
                        <x-app-logo-icon class="size-9 shrink-0" />
                        <div class="flex flex-col">
                            <span class="text-xl font-bold tracking-tight leading-tight">
                                <span class="text-white">Kawal</span><span class="text-emerald-400">Duit</span>
                            </span>
                            <span class="text-xs font-medium text-white/70">Tabungan Digital</span>
                        </div>
                    </div>
                    <p class="text-sm text-white/75 max-w-sm leading-relaxed">
                        Layanan pencatatan tabungan harian dan paket sembako bersama kolektor keliling resmi untuk masyarakat Indonesia.
                    </p>
                </div>

                <div>
                    <p class="text-sm font-semibold text-white mb-4">Navigasi halaman</p>
                    <ul class="space-y-2.5 text-sm text-white/75">
                        <li><a href="#cara-kerja" class="hover:text-white transition-colors">Cara Kerja</a></li>
                        <li><a href="#program" class="hover:text-white transition-colors">Program Tabungan</a></li>
                        <li><a href="#keamanan" class="hover:text-white transition-colors">Jaminan Keamanan</a></li>
                        <li><a href="#faq" class="hover:text-white transition-colors">Bantuan (FAQ)</a></li>
                    </ul>
                </div>

                <div>
                    <p class="text-sm font-semibold text-white mb-4">Keamanan sistem</p>
                    <p class="text-sm text-white/75 leading-relaxed">
                        Akses dilindungi nomor HP terdaftar, PIN rahasia 6 digit, struk WhatsApp otomatis, serta rekonsiliasi kas harian kantor.
                    </p>
                </div>
            </div>

            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between text-xs text-white/65 gap-4">
                <p>&copy; 2026 KawalDuit. Sistem Tabungan Keliling Digital.</p>
                <p>Layanan Terverifikasi PIN &amp; Struk WhatsApp</p>
            </div>
        </div>
    </footer>

    <!-- Logika Interaktif FAQ, Menu Mobile, dan Mode Teks Besar -->
    <script>
        function toggleTextSize() {
            const root = document.documentElement;
            const btn = document.getElementById('textSizeToggleBtn');
            const aktif = root.classList.toggle('big');

            try {
                localStorage.setItem('td-text-size', aktif ? 'big' : '');
            } catch (e) {}

            if (btn) {
                btn.setAttribute('aria-pressed', aktif ? 'true' : 'false');
                if (aktif) {
                    btn.classList.add('bg-primary', 'text-on-primary', 'border-primary');
                    btn.classList.remove('bg-surface', 'text-ink', 'border-hairline-strong');
                } else {
                    btn.classList.remove('bg-primary', 'text-on-primary', 'border-primary');
                    btn.classList.add('bg-surface', 'text-ink', 'border-hairline-strong');
                }
            }
        }

        function syncInitialTextSizeButton() {
            const btn = document.getElementById('textSizeToggleBtn');
            if (btn && document.documentElement.classList.contains('big')) {
                btn.setAttribute('aria-pressed', 'true');
                btn.classList.add('bg-primary', 'text-on-primary', 'border-primary');
                btn.classList.remove('bg-surface', 'text-ink', 'border-hairline-strong');
            }
        }

        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            const btn = document.getElementById('mobileMenuBtn');
            const iconOpen = document.getElementById('mobileMenuIconOpen');
            const iconClose = document.getElementById('mobileMenuIconClose');

            const isHidden = menu.classList.toggle('hidden');
            if (btn) {
                btn.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
            }
            if (iconOpen && iconClose) {
                iconOpen.classList.toggle('hidden', !isHidden);
                iconClose.classList.toggle('hidden', isHidden);
            }
        }

        function toggleFaq(index) {
            const ans = document.getElementById(`faq-answer-${index}`);
            const btn = document.getElementById(`faq-btn-${index}`);
            const icon = document.getElementById(`faq-icon-${index}`);
            if (!ans) return;

            const isOpen = ans.getAttribute('data-open') === 'true';
            const willOpen = !isOpen;
            ans.setAttribute('data-open', willOpen ? 'true' : 'false');

            if (btn) {
                btn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
            }
            if (icon) {
                icon.classList.toggle('rotate-45', willOpen);
            }
        }

        window.addEventListener('DOMContentLoaded', syncInitialTextSizeButton);
    </script>
</body>
</html>
