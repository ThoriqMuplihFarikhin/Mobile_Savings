{{-- Overlay (mobile drawer backdrop) --}}
<div x-data x-show="$store.ui.sidebarOpen" x-transition.opacity
     @click="$store.ui.closeSidebar()"
     class="fixed inset-0 bg-black/45 z-40 lg:hidden cursor-pointer"
     style="display:none"></div>

<aside x-data
       @keydown.escape.window="$store.ui.closeSidebar()"
       :class="$store.ui.sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
       role="navigation"
       aria-label="Navigasi admin"
       class="fixed lg:sticky top-0 left-0 h-screen w-[268px] shrink-0 z-50 flex flex-col
              bg-surface text-ink border-r border-hairline transition-transform duration-250 ease-in-out shadow-xl lg:shadow-none">

    {{-- Brand Header (Tinggi selaras topbar 59px, hairline rata) --}}
    <div class="flex min-h-[59px] items-center gap-2.5 px-4 py-2.5 border-b border-hairline shrink-0">
        <a href="{{ route('dashboard') }}" wire:navigate class="flex min-w-0 flex-1 items-center gap-2.5 rounded-[8px] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary group">
            <x-app-logo-icon class="size-8 shrink-0 transition-transform duration-150 group-hover:scale-105" />
            <div class="min-w-0 flex-1">
                <span class="block text-sm font-bold tracking-tight text-ink leading-tight truncate">
                    Kawal<span class="text-brand-700 dark:text-brand-300">Duit</span>
                </span>
                <span class="block text-xs font-medium text-mute leading-tight truncate">
                    Konsol Admin
                </span>
            </div>
        </a>
        <x-peran-chip class="shrink-0 text-xs" />

        {{-- Tombol Tutup Drawer Mobile --}}
        <button type="button"
                @click="$store.ui.closeSidebar()"
                aria-label="Tutup menu navigasi"
                class="lg:hidden flex size-9 items-center justify-center rounded-[8px] text-mute hover:bg-surface-2 hover:text-ink cursor-pointer focus-visible:outline-2 focus-visible:outline-primary shrink-0">
            <svg class="size-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    {{-- Navigation (Semua kelompok terbuka default agar siap dipindai, tersimpan di localStorage) --}}
    <nav class="flex-1 overflow-y-auto px-3 py-3 space-y-3 [scrollbar-width:thin] [scrollbar-color:var(--color-hairline)_transparent] [&::-webkit-scrollbar]:w-1.5 [&::-webkit-scrollbar-track]:bg-transparent [&::-webkit-scrollbar-thumb]:bg-hairline [&::-webkit-scrollbar-thumb]:rounded-full hover:[&::-webkit-scrollbar-thumb]:bg-mute/40">
        @if(auth()->user()->isAdmin())
            @php
                $antreanNav = \App\Support\AntreanPersetujuan::ringkas();
                $totalAntreanNav = array_sum($antreanNav);

                $aktifNasabah = request()->routeIs('admin.nasabah.*')
                    || request()->routeIs('admin.registrasi.*')
                    || request()->routeIs('admin.verifikasi.*')
                    || request()->routeIs('admin.bermasalah.*');
                $pendingNasabah = (($antreanNav['verifikasi'] ?? 0) + ($antreanNav['bermasalah'] ?? 0)) > 0;

                $aktifKeuangan = request()->routeIs('admin.penarikan.*')
                    || request()->routeIs('admin.tinjauan-penarikan-offline*')
                    || request()->routeIs('admin.rekonsiliasi.*')
                    || request()->routeIs('admin.kas-kolektor.*')
                    || request()->routeIs('admin.komisi.*')
                    || request()->routeIs('admin.produk.*');
                $pendingKeuangan = (($antreanNav['penarikan'] ?? 0) + ($antreanNav['tinjauan'] ?? 0) + ($antreanNav['setoran_kantor'] ?? 0)) > 0;

                $aktifOperasional = request()->routeIs('admin.kolektor.*')
                    || request()->routeIs('admin.handover.*')
                    || request()->routeIs('admin.setoran.*')
                    || request()->routeIs('admin.monitoring-setoran.*')
                    || request()->routeIs('admin.monitoring-absensi.*')
                    || request()->routeIs('serah-terima.*')
                    || request()->routeIs('admin.komplain.*');
                $pendingOperasional = (($antreanNav['izin'] ?? 0) + ($antreanNav['komplain'] ?? 0)) > 0;

                $aktifSistem = request()->routeIs('admin.laporan.*')
                    || request()->routeIs('admin.log.*')
                    || request()->routeIs('admin.pengaturan.*')
                    || request()->routeIs('admin.settings.*');
            @endphp

            {{-- 1. Beranda --}}
            <div class="space-y-0.5">
                <x-admin.nav-item href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')">
                    <svg class="size-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 11l9-8 9 8v9a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1z" />
                    </svg>
                    <span>Dashboard</span>
                </x-admin.nav-item>
                <x-admin.nav-item href="{{ route('admin.persetujuan.index') }}" :active="request()->routeIs('admin.persetujuan.*')" :badge="$totalAntreanNav">
                    <svg class="size-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M22 12h-6l-2 3h-4l-2-3H2M5 5h14l3 7v6a2 2 0 01-2 2H4a2 2 0 01-2-2v-6z" />
                    </svg>
                    <span>Hub Persetujuan</span>
                </x-admin.nav-item>
            </div>

            {{-- 2. Nasabah --}}
            <div x-data="{
                    terbuka: true,
                    init() { try { const v = localStorage.getItem('kd-nav-nasabah'); if (v !== null && !{{ $aktifNasabah ? 'true' : 'false' }}) this.terbuka = v === '1'; } catch(e){} },
                    toggle() { this.terbuka = !this.terbuka; try { localStorage.setItem('kd-nav-nasabah', this.terbuka ? '1' : '0'); } catch(e){} }
                 }"
                 class="pt-2.5 border-t border-hairline/70 space-y-0.5">
                <x-admin.nav-section label="Nasabah" :has-pending="$pendingNasabah" />
                <div x-show="terbuka" x-transition.opacity.duration.150ms class="space-y-0.5">
                    <x-admin.nav-item href="{{ route('admin.nasabah.index') }}" :active="request()->routeIs('admin.nasabah.*')">
                        <svg class="size-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <circle cx="9" cy="8" r="3.5" /><path stroke-linecap="round" stroke-linejoin="round" d="M2 20a7 7 0 0114 0M17 4.5a3.5 3.5 0 010 7M22 20a6 6 0 00-4-5.6" />
                        </svg>
                        <span>Manajemen Nasabah</span>
                    </x-admin.nav-item>
                    <x-admin.nav-item href="{{ route('admin.registrasi.index') }}" :active="request()->routeIs('admin.registrasi.*')">
                        <svg class="size-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <circle cx="9" cy="8" r="4" /><path stroke-linecap="round" stroke-linejoin="round" d="M2 21a7 7 0 0114 0M19 8v6M16 11h6" />
                        </svg>
                        <span>Registrasi Nasabah</span>
                    </x-admin.nav-item>
                    <x-admin.nav-item href="{{ route('admin.verifikasi.index') }}" :active="request()->routeIs('admin.verifikasi.*')" :badge="$antreanNav['verifikasi']">
                        <svg class="size-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Verifikasi Nasabah</span>
                    </x-admin.nav-item>
                    <x-admin.nav-item href="{{ route('admin.bermasalah.index') }}" :active="request()->routeIs('admin.bermasalah.*')" :badge="$antreanNav['bermasalah']">
                        <svg class="size-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                        </svg>
                        <span>Nasabah Bermasalah</span>
                    </x-admin.nav-item>
                </div>
            </div>

            {{-- 3. Keuangan --}}
            <div x-data="{
                    terbuka: true,
                    init() { try { const v = localStorage.getItem('kd-nav-keuangan'); if (v !== null && !{{ $aktifKeuangan ? 'true' : 'false' }}) this.terbuka = v === '1'; } catch(e){} },
                    toggle() { this.terbuka = !this.terbuka; try { localStorage.setItem('kd-nav-keuangan', this.terbuka ? '1' : '0'); } catch(e){} }
                 }"
                 class="pt-2.5 border-t border-hairline/70 space-y-0.5">
                <x-admin.nav-section label="Keuangan" :has-pending="$pendingKeuangan" />
                <div x-show="terbuka" x-transition.opacity.duration.150ms class="space-y-0.5">
                    <x-admin.nav-item href="{{ route('admin.penarikan.index') }}" :active="request()->routeIs('admin.penarikan.*')" :badge="$antreanNav['penarikan']">
                        <svg class="size-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <rect x="2" y="6" width="20" height="12" rx="2" /><circle cx="12" cy="12" r="3" />
                        </svg>
                        <span>Approval Penarikan</span>
                    </x-admin.nav-item>
                    <x-admin.nav-item href="{{ route('admin.tinjauan-penarikan-offline') }}" :active="request()->routeIs('admin.tinjauan-penarikan-offline*')" :badge="$antreanNav['tinjauan']">
                        <svg class="size-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z" /><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" />
                        </svg>
                        <span>Tinjauan Penarikan Offline</span>
                    </x-admin.nav-item>
                    <x-admin.nav-item href="{{ route('admin.rekonsiliasi.index') }}" :active="request()->routeIs('admin.rekonsiliasi.*')" :badge="$antreanNav['setoran_kantor']">
                        <svg class="size-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18M5 7h14M5 7l-3 7a4 4 0 006 0zM19 7l-3 7a4 4 0 006 0z" />
                        </svg>
                        <span>Rekonsiliasi Kas</span>
                    </x-admin.nav-item>
                    <x-admin.nav-item href="{{ route('admin.kas-kolektor.index') }}" :active="request()->routeIs('admin.kas-kolektor.*')">
                        <svg class="size-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 012-2h13v4M3 7v11a2 2 0 002 2h15V9H5a2 2 0 01-2-2zM16 14h2" />
                        </svg>
                        <span>Kas di Tangan Kolektor</span>
                    </x-admin.nav-item>
                    <x-admin.nav-item href="{{ route('admin.komisi.index') }}" :active="request()->routeIs('admin.komisi.*')">
                        <svg class="size-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" /><path stroke-linecap="round" stroke-linejoin="round" d="M14.5 9.5a3 3 0 00-5 1c0 3 5 1.5 5 4.5a3 3 0 01-5 1M12 6v2M12 16v2" />
                        </svg>
                        <span>Komisi</span>
                    </x-admin.nav-item>
                    <x-admin.nav-item href="{{ route('admin.produk.index') }}" :active="request()->routeIs('admin.produk.*')">
                        <svg class="size-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8l-9-5-9 5v8l9 5 9-5zM3 8l9 5 9-5M12 13v8" />
                        </svg>
                        <span>Produk Tabungan</span>
                    </x-admin.nav-item>
                </div>
            </div>

            {{-- 4. Operasional --}}
            <div x-data="{
                    terbuka: true,
                    init() { try { const v = localStorage.getItem('kd-nav-operasional'); if (v !== null && !{{ $aktifOperasional ? 'true' : 'false' }}) this.terbuka = v === '1'; } catch(e){} },
                    toggle() { this.terbuka = !this.terbuka; try { localStorage.setItem('kd-nav-operasional', this.terbuka ? '1' : '0'); } catch(e){} }
                 }"
                 class="pt-2.5 border-t border-hairline/70 space-y-0.5">
                <x-admin.nav-section label="Operasional" :has-pending="$pendingOperasional" />
                <div x-show="terbuka" x-transition.opacity.duration.150ms class="space-y-0.5">
                    <x-admin.nav-item href="{{ route('admin.kolektor.index') }}" :active="request()->routeIs('admin.kolektor.*')">
                        <svg class="size-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <rect x="4" y="4" width="16" height="16" rx="3" /><circle cx="12" cy="10" r="2.5" /><path stroke-linecap="round" stroke-linejoin="round" d="M8.5 16.5a3.5 3.5 0 017 0" />
                        </svg>
                        <span>Kelola Kolektor</span>
                    </x-admin.nav-item>
                    <x-admin.nav-item href="{{ route('admin.handover.index') }}" :active="request()->routeIs('admin.handover.*')">
                        <svg class="size-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 4l-4 4 4 4M3 8h14M17 20l4-4-4-4M21 16H7" />
                        </svg>
                        <span>Handover Kolektor</span>
                    </x-admin.nav-item>
                    <x-admin.nav-item href="{{ route('admin.setoran.create') }}" :active="request()->routeIs('admin.setoran.*')">
                        <svg class="size-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                        </svg>
                        <span>Catat Setoran</span>
                    </x-admin.nav-item>
                    <x-admin.nav-item href="{{ route('admin.monitoring-setoran.index') }}" :active="request()->routeIs('admin.monitoring-setoran.*')">
                        <svg class="size-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z" /><circle cx="12" cy="12" r="3" />
                        </svg>
                        <span>Monitoring Setoran</span>
                    </x-admin.nav-item>
                    <x-admin.nav-item href="{{ route('admin.monitoring-absensi.index') }}" :active="request()->routeIs('admin.monitoring-absensi.*')" :badge="$antreanNav['izin']">
                        <svg class="size-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="16" rx="2" /><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M8 3v4M16 3v4" />
                        </svg>
                        <span>Monitoring Absensi</span>
                    </x-admin.nav-item>
                    <x-admin.nav-item href="{{ route('serah-terima.index') }}" :active="request()->routeIs('serah-terima.*')">
                        <svg class="size-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <rect x="3" y="8" width="18" height="4" rx="1" /><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v13M5 12v8a1 1 0 001 1h12a1 1 0 001-1v-8M8 8a2.5 2.5 0 114-2 2.5 2.5 0 114 2" />
                        </svg>
                        <span>Serah Terima Paket</span>
                    </x-admin.nav-item>
                    <x-admin.nav-item href="{{ route('admin.komplain.index') }}" :active="request()->routeIs('admin.komplain.*')" :badge="$antreanNav['komplain']">
                        <svg class="size-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a8 8 0 01-11.5 7.2L3 21l1.8-6A8 8 0 1121 12z" />
                        </svg>
                        <span>Komplain</span>
                    </x-admin.nav-item>
                </div>
            </div>

            {{-- 5. Sistem --}}
            <div x-data="{
                    terbuka: true,
                    init() { try { const v = localStorage.getItem('kd-nav-sistem'); if (v !== null && !{{ $aktifSistem ? 'true' : 'false' }}) this.terbuka = v === '1'; } catch(e){} },
                    toggle() { this.terbuka = !this.terbuka; try { localStorage.setItem('kd-nav-sistem', this.terbuka ? '1' : '0'); } catch(e){} }
                 }"
                 class="pt-2.5 border-t border-hairline/70 space-y-0.5">
                <x-admin.nav-section label="Sistem" />
                <div x-show="terbuka" x-transition.opacity.duration.150ms class="space-y-0.5">
                    <x-admin.nav-item href="{{ route('admin.laporan.index') }}" :active="request()->routeIs('admin.laporan.*')">
                        <svg class="size-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 3H6a1 1 0 00-1 1v16a1 1 0 001 1h12a1 1 0 001-1V8z" /><path stroke-linecap="round" stroke-linejoin="round" d="M14 3v5h5M9 13h6M9 17h6" />
                        </svg>
                        <span>Laporan</span>
                    </x-admin.nav-item>
                    <x-admin.nav-item href="{{ route('admin.log.index') }}" :active="request()->routeIs('admin.log.*')">
                        <svg class="size-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                        </svg>
                        <span>Log Aktivitas</span>
                    </x-admin.nav-item>
                    <x-admin.nav-item href="{{ route('admin.pengaturan.index') }}" :active="request()->routeIs('admin.pengaturan.*') || request()->routeIs('admin.settings.*')">
                        <svg class="size-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <circle cx="12" cy="12" r="3" /><path stroke-linecap="round" stroke-linejoin="round" d="M19 12a7 7 0 00-.1-1.2l2-1.5-2-3.5-2.3 1a7 7 0 00-2-1.2L14.3 3h-4l-.4 2.6a7 7 0 00-2 1.2l-2.3-1-2 3.5 2 1.5A7 7 0 005 12c0 .4 0 .8.1 1.2l-2 1.5 2 3.5 2.3-1a7 7 0 002 1.2l.4 2.6h4l.4-2.6a7 7 0 002-1.2l2.3 1 2-3.5-2-1.5c.1-.4.1-.8.1-1.2z" />
                        </svg>
                        <span>Pengaturan</span>
                    </x-admin.nav-item>
                </div>
            </div>
        @endif
    </nav>

    {{-- Footer Akun Admin & Keluar --}}
    <div class="p-3 border-t border-hairline shrink-0 space-y-1.5">
        <a href="{{ route('admin.settings.profile') }}" wire:navigate
           class="group flex items-center gap-2.5 px-2.5 py-2 rounded-[10px] hover:bg-surface-2 transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
            <div class="flex size-8 shrink-0 items-center justify-center rounded-full bg-primary-soft text-xs font-semibold text-on-primary-soft border border-primary/15 select-none">
                {{ auth()->user()?->initials() ?? 'AD' }}
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-[13px] font-semibold text-ink truncate leading-tight">
                    {{ auth()->user()?->name ?? 'Admin' }}
                </p>
                <p class="text-xs text-mute truncate leading-tight mt-0.5">Administrator</p>
            </div>
            <svg class="size-4 shrink-0 text-mute opacity-60 group-hover:opacity-100 group-hover:text-ink transition-opacity" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
            </svg>
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="flex items-center gap-2.5 w-full px-2.5 py-2 rounded-[10px] text-[13.5px] font-medium min-h-[38px] text-body hover:bg-danger-soft hover:text-danger-deep transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary select-none">
                <svg class="size-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9" />
                </svg>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</aside>
