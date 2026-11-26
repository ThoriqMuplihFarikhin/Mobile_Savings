<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @if ($portalHtml = \App\Support\PortalLogin::dariPeran(auth()->user()?->role)) data-portal="{{ $portalHtml }}" @endif class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">
        <flux:sidebar sticky collapsible="mobile" class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-surface">
            <flux:sidebar.header>
                <div class="flex items-center gap-2.5">
                    <x-app-logo-icon class="size-8 shrink-0" />
                    <div class="min-w-0 flex-1">
                        <span class="block text-sm font-bold tracking-tight leading-tight"><span class="text-zinc-800 dark:text-zinc-200">Kawal</span><span class="text-primary">Duit</span></span>
                        <span class="block text-[10px] font-semibold tracking-widest text-zinc-400 dark:text-zinc-500 uppercase">Tabungan Digital</span>
                    </div>
                    <x-peran-chip />
                </div>
                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>

            <flux:sidebar.nav>
                @if(auth()->user()->isKolektor())
                    <flux:sidebar.group :heading="__('Kolektor')" class="grid">
                        <flux:sidebar.item icon="house" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>
                            {{ __('Dashboard') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="users" href="/kolektor/nasabah" :current="request()->routeIs('kolektor.nasabah.*')" wire:navigate>
                            {{ __('Nasabah Binaan') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="user-plus" href="/kolektor/daftar-nasabah" :current="request()->routeIs('kolektor.daftar-nasabah.*')" wire:navigate>
                            {{ __('Daftarkan Nasabah') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="circle-plus" href="/kolektor/setoran" :current="request()->routeIs('kolektor.setoran.*')" wire:navigate>
                            {{ __('Input Setoran') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="calendar" href="/kolektor/jadwal" :current="request()->routeIs('kolektor.jadwal.*')" wire:navigate>
                            {{ __('Jadwal Kunjungan') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="banknote" href="/kolektor/setor-kantor" :current="request()->routeIs('kolektor.setor-kantor.*')" wire:navigate>
                            {{ __('Setor ke Kantor') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="arrow-up-from-line" href="/kolektor/penarikan-offline" :current="request()->routeIs('kolektor.penarikan-offline.*')" wire:navigate>
                            {{ __('Penarikan Offline') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="package" href="/serah-terima-paket" :current="request()->routeIs('serah-terima.*')" wire:navigate>
                            {{ __('Serah Terima Paket') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="shield-check" href="/kolektor/verifikasi-penarikan" :current="request()->routeIs('kolektor.verifikasi-penarikan.*')" wire:navigate>
                            {{ __('Verifikasi Penarikan') }}
                        </flux:sidebar.item>
                    </flux:sidebar.group>
                @else
                    <flux:sidebar.group :heading="__('Nasabah')" class="grid">
                        <flux:sidebar.item icon="house" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>
                            {{ __('Dashboard') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="wallet" href="/nasabah/saldo" :current="request()->routeIs('nasabah.saldo.*')" wire:navigate>
                            {{ __('Saldo Saya') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="clock" href="/nasabah/riwayat" :current="request()->routeIs('nasabah.riwayat.*')" wire:navigate>
                            {{ __('Riwayat Penarikan') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="clock" href="/nasabah/riwayat-tabungan" :current="request()->routeIs('nasabah.riwayat-tabungan.*')" wire:navigate>
                            {{ __('Riwayat Tabungan') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="package" href="/nasabah/progres-paket" :current="request()->routeIs('nasabah.progres-paket.*')" wire:navigate>
                            {{ __('Progres Paket') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="arrow-down-to-line" href="/nasabah/penarikan" :current="request()->routeIs('nasabah.penarikan.*')" wire:navigate>
                            {{ __('Penarikan') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="megaphone" href="/nasabah/komplain" :current="request()->routeIs('nasabah.komplain.*')" wire:navigate>
                            {{ __('Komplain') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="bell" href="/nasabah/notifikasi" :current="request()->routeIs('nasabah.notifikasi.*')" wire:navigate>
                            {{ __('Notifikasi') }}
                            @php
                                $unreadCount = \App\Models\LogNotifikasi::where('nasabah_id', auth()->id())
                                    ->where('is_read', false)
                                    ->count();
                            @endphp
                            @if($unreadCount > 0)
                                <span class="ml-auto inline-flex h-5 min-w-[20px] items-center justify-center rounded-full bg-info-soft px-1 text-xs font-medium text-info">{{ $unreadCount > 99 ? '99+' : $unreadCount }}</span>
                            @endif
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="cog-6-tooth" href="/nasabah/pengaturan" :current="request()->routeIs('nasabah.pengaturan.*')" wire:navigate>
                            {{ __('Pengaturan') }}
                        </flux:sidebar.item>
                    </flux:sidebar.group>
                @endif
            </flux:sidebar.nav>

            <flux:spacer />

            <flux:sidebar.nav>
                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <button type="submit"
                        class="flex items-center gap-2.5 px-3 py-2 rounded-md text-sm w-full
                               text-sidebar-text hover:text-ink dark:hover:text-white transition-colors cursor-pointer">
                        {{ __('Logout') }}
                    </button>
                </form>
            </flux:sidebar.nav>

            <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="menu" inset="left" />

            <div class="flex items-center gap-2">
                <x-app-logo-icon class="size-6 shrink-0" />
                <span class="text-sm font-semibold tracking-tight"><span class="text-zinc-800 dark:text-zinc-200">Kawal</span><span class="text-brand-700 dark:text-brand-300">Duit</span></span>
            </div>

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevrons-up-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <flux:avatar
                                    :name="auth()->user()->name"
                                    :initials="auth()->user()->initials()"
                                />

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                                    <flux:text class="truncate">{{ auth()->user()->no_hp }}</flux:text>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item
                            as="button"
                            type="submit"
                            class="w-full cursor-pointer"
                            data-test="logout-button"
                        >
                            {{ __('Log out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
