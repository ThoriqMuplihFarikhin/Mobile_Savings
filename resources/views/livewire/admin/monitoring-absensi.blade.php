<div class="space-y-5" data-portal="admin">
    {{-- Header Halaman --}}
    <x-admin.page-header
        breadcrumb="Operasional"
        title="Monitoring Absensi"
        subtitle="Pantau kehadiran harian kolektor, tinjau pengajuan izin, serta verifikasi bukti absen."
    >
        <x-slot:actions>
            <a
                href="{{ route('admin.kolektor.index') }}"
                wire:navigate
                class="min-h-11 md:min-h-0 h-[38px] inline-flex items-center justify-center rounded-[10px] border border-hairline bg-surface px-3.5 text-xs font-semibold text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors"
            >
                Kelola Kolektor
            </a>
            <a
                href="{{ route('admin.laporan.index') }}"
                wire:navigate
                class="min-h-11 md:min-h-0 h-[38px] inline-flex items-center justify-center rounded-[10px] border border-hairline bg-surface px-3.5 text-xs font-semibold text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors"
            >
                Laporan
            </a>
            @if ($tanggalCarbon->toDateString() !== now()->toDateString())
                <button
                    type="button"
                    wire:click="keHariIni"
                    class="min-h-11 md:min-h-0 h-[38px] inline-flex items-center justify-center rounded-[10px] border border-hairline bg-surface px-3.5 text-xs font-semibold text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors cursor-pointer"
                >
                    Hari Ini
                </button>
            @endif
            <div class="w-[152px]">
                <x-ui.tanggal
                    wire:model.live="tanggal"
                    :tanda="$tandaKalender"
                    tandaModel="tandaKalender"
                    aria-label="Pilih tanggal absensi"
                    class="min-h-11 md:min-h-0 h-[38px] w-full rounded-[10px] border border-hairline bg-surface pl-3 pr-9 text-xs font-semibold text-ink hover:border-hairline-strong focus:border-ink focus:outline-none focus:ring-1 focus:ring-accent cursor-pointer"
                />
            </div>
        </x-slot:actions>
    </x-admin.page-header>

    {{-- Banner Notifikasi Flash --}}
    @if (session('success'))
        <div class="flex items-center gap-2.5 rounded-[10px] border border-primary/20 bg-primary-soft px-4 py-3 text-xs font-medium text-on-primary-soft" data-test="flash-sukses">
            <svg xmlns="http://www.w3.org/2000/svg" class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="flex items-center gap-2.5 rounded-[10px] border border-danger/20 bg-danger-soft px-4 py-3 text-xs font-medium text-danger-deep dark:bg-dark-danger-soft dark:text-dark-danger-text" data-test="flash-error">
            <svg xmlns="http://www.w3.org/2000/svg" class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- Ringkasan KPI Harian --}}
    @php
        $totalKolektor = $kolektors->count();
        $jumlahSudahAbsen = $absensi->count();
        $persenHadir = $totalKolektor > 0 ? round(($jumlahSudahAbsen / $totalKolektor) * 100) : 0;
    @endphp
    <x-admin.kpi-grid cols="4">
        <x-admin.kpi-card
            label="Total Kolektor"
            :value="number_format($totalKolektor, 0, ',', '.')"
            :sub="'Jadwal ' . $tanggalCarbon->translatedFormat('d M Y')"
        />
        <x-admin.kpi-card
            label="Sudah Absen"
            :value="number_format($jumlahSudahAbsen, 0, ',', '.')"
            :badge="$totalKolektor > 0 ? $persenHadir . '%' : null"
            :sub="$jumlahSudahAbsen > 0 ? 'Kehadiran tercatat di lapangan' : 'Belum ada check-in tercatat'"
        />
        <x-admin.kpi-card
            label="Sedang Izin"
            :value="number_format($jumlahIzin, 0, ',', '.')"
            :badge="$izinPending->isNotEmpty() ? $izinPending->count() . ' pending' : null"
            :variant="$izinPending->isNotEmpty() ? 'warn' : 'default'"
            sub="Izin disetujui pada tanggal ini"
        />
        <x-admin.kpi-card
            label="Belum Absen"
            :value="number_format($jumlahBelumAbsen, 0, ',', '.')"
            :variant="$jumlahBelumAbsen > 0 ? 'warn' : 'default'"
            :sub="$jumlahBelumAbsen > 0 ? 'Tanpa absen maupun izin aktif' : 'Seluruh kolektor terpantau'"
        />
    </x-admin.kpi-grid>

    {{-- Pengajuan Izin Pending --}}
    @if ($izinPending->isNotEmpty())
        <div class="overflow-hidden rounded-[14px] border border-warning/30 bg-surface transition-colors">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-warning/20 bg-warning-soft/50 px-4 py-3">
                <div class="flex items-center gap-2.5">
                    <span class="flex size-7 shrink-0 items-center justify-center rounded-[8px] bg-warning-soft text-warning-deep">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </span>
                    <div>
                        <h2 class="text-sm font-semibold text-ink">Pengajuan Izin Menunggu Persetujuan</h2>
                        <p class="text-xs text-mute">Tinjau periode izin kolektor dan berikan catatan bila diperlukan.</p>
                    </div>
                </div>
                <span class="rounded-full bg-warning-soft px-2.5 py-0.5 text-xs font-semibold text-warning-deep tabular-nums">
                    {{ $izinPending->count() }} antrean
                </span>
            </div>

            <div class="divide-y divide-hairline">
                @foreach ($izinPending as $izin)
                    @php
                        $mulaiIzin = \Carbon\Carbon::parse($izin->tanggal_mulai);
                        $selesaiIzin = \Carbon\Carbon::parse($izin->tanggal_selesai);
                        $durasiHari = $mulaiIzin->diffInDays($selesaiIzin) + 1;
                    @endphp
                    <div wire:key="izin-pending-{{ $izin->id }}" class="p-4 space-y-3">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div class="flex min-w-0 items-start gap-3">
                                <div class="flex size-8 shrink-0 items-center justify-center rounded-[8px] border border-hairline bg-surface-2 text-xs font-semibold text-ink uppercase">
                                    {{ Str::substr($izin->kolektor?->name ?? 'K', 0, 2) }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-sm font-medium text-ink">{{ $izin->kolektor?->name ?? 'Kolektor' }}</span>
                                        <span class="rounded-full bg-surface-2 px-2 py-0.5 text-[11px] font-medium text-mute tabular-nums">
                                            {{ $mulaiIzin->translatedFormat('d M Y') }} – {{ $selesaiIzin->translatedFormat('d M Y') }} ({{ $durasiHari }} hari)
                                        </span>
                                    </div>
                                    <p class="mt-1 text-xs text-body leading-relaxed">{{ $izin->alasan }}</p>
                                    @if ($izin->bukti_path)
                                        <a href="{{ route('izin.bukti', $izin) }}" target="_blank" rel="noopener"
                                           class="mt-2 inline-flex min-h-11 items-center gap-1.5 rounded-lg border border-hairline bg-surface px-2.5 text-xs font-medium text-body transition hover:bg-surface-2">
                                            Lihat bukti
                                        </a>
                                    @else
                                        <p class="mt-2 text-[11px] text-mute">Tanpa bukti</p>
                                    @endif
                                </div>
                            </div>

                            <div class="flex shrink-0 items-center gap-2">
                                <button
                                    type="button"
                                    wire:click="prosesIzin({{ $izin->id }}, 'ditolak')"
                                    wire:loading.attr="disabled"
                                    wire:target="prosesIzin"
                                    class="min-h-11 md:min-h-0 h-[36px] inline-flex items-center justify-center rounded-[10px] border border-danger/30 bg-danger-soft px-3.5 text-xs font-semibold text-danger-deep dark:bg-dark-danger-soft dark:text-dark-danger-text hover:opacity-90 active:scale-[0.98] transition cursor-pointer disabled:opacity-60"
                                >
                                    Tolak
                                </button>
                                <button
                                    type="button"
                                    wire:click="prosesIzin({{ $izin->id }}, 'disetujui')"
                                    wire:loading.attr="disabled"
                                    wire:target="prosesIzin"
                                    class="min-h-11 md:min-h-0 h-[36px] inline-flex items-center justify-center rounded-[10px] bg-primary px-3.5 text-xs font-semibold text-on-primary hover:bg-primary-hover active:scale-[0.98] transition cursor-pointer disabled:opacity-60"
                                >
                                    Setujui
                                </button>
                            </div>
                        </div>

                        <input
                            type="text"
                            wire:model="catatanIzin.{{ $izin->id }}"
                            placeholder="Catatan admin (opsional)"
                            aria-label="Catatan admin untuk pengajuan izin {{ $izin->kolektor?->name ?? 'kolektor' }}"
                            class="h-[36px] w-full rounded-[10px] border border-hairline bg-surface-2 px-3 text-xs text-ink placeholder:text-mute focus:border-ink focus:bg-surface focus:outline-none focus:ring-1 focus:ring-accent transition-colors"
                        />
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @php
        $statusTabs = [
            '' => 'Semua',
            'hadir' => 'Sudah Absen',
            'izin' => 'Izin',
            'belum' => 'Belum Absen',
        ];
    @endphp

    {{-- Kontainer Tabel & Kartu Kehadiran --}}
    <x-admin.table>
        <x-slot:toolbar>
            <x-admin.toolbar>
                <div class="flex flex-wrap items-center gap-2">
                    <x-admin.segment
                        wire:model.live="statusFilter"
                        :selected="$statusFilter"
                        :options="$statusTabs"
                        aria-label="Filter status kehadiran"
                    />
                </div>

                <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                    <div class="relative min-w-[210px] flex-1 sm:flex-initial">
                        <svg class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-mute" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                        <input
                            type="text"
                            wire:model.live.debounce.300ms="search"
                            placeholder="Cari nama atau no. HP kolektor..."
                            aria-label="Cari nama atau nomor HP kolektor"
                            class="h-[36px] w-full rounded-[10px] border border-hairline bg-surface-2 pl-9 pr-8 text-xs text-ink placeholder:text-mute focus:border-ink focus:bg-surface focus:outline-none focus:ring-1 focus:ring-accent transition-colors"
                        />
                        @if ($search !== '')
                            <button
                                type="button"
                                wire:click="$set('search', '')"
                                class="absolute right-2.5 top-1/2 -translate-y-1/2 text-mute hover:text-ink cursor-pointer"
                                aria-label="Hapus pencarian"
                            >
                                <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        @endif
                    </div>

                    @if ($search !== '' || $statusFilter !== '')
                        <button
                            type="button"
                            wire:click="resetFilter"
                            class="h-[36px] inline-flex items-center rounded-[10px] border border-hairline bg-surface px-3 text-xs font-medium text-mute hover:text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors cursor-pointer"
                        >
                            Reset
                        </button>
                    @endif
                </div>
            </x-admin.toolbar>
        </x-slot:toolbar>

        <x-slot:head>
            <th class="px-4 py-2.5 text-xs font-medium">Kolektor</th>
            <th class="px-4 py-2.5 text-xs font-medium">Status</th>
            <th class="px-4 py-2.5 text-xs font-medium">Jam Masuk</th>
            <th class="px-4 py-2.5 text-xs font-medium">Lokasi GPS</th>
            <th class="px-4 py-2.5 text-right text-xs font-medium">Bukti Absen</th>
        </x-slot:head>

        <x-slot:body>
            @forelse ($daftarKolektor as $kolektor)
                @php
                    $absen = $absensi->get($kolektor->id);
                    $izinAktif = $izinHariIniDetail->get($kolektor->id);
                    $isSelected = $selectedKolektorId === $kolektor->id;
                @endphp
                <tr
                    wire:key="absensi-row-{{ $kolektor->id }}"
                    @class([
                        'transition-colors hover:bg-surface-2/40',
                        'bg-primary-soft/25' => $isSelected,
                    ])
                >
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <div class="flex size-8 shrink-0 items-center justify-center rounded-[8px] border border-hairline bg-surface-2 text-xs font-semibold text-ink uppercase">
                                {{ Str::substr($kolektor->name ?? 'K', 0, 2) }}
                            </div>
                            <div class="min-w-0">
                                <div class="text-sm font-medium text-ink truncate">{{ $kolektor->name }}</div>
                                <div class="text-xs text-mute tabular-nums">{{ $kolektor->no_hp ?? '-' }}</div>
                            </div>
                        </div>
                    </td>

                    <td class="px-4 py-3 whitespace-nowrap">
                        @if ($absen)
                            <x-admin.status-chip status="Sudah absen" />
                        @elseif ($izinHariIni->contains($kolektor->id))
                            <div class="flex flex-col items-start gap-0.5">
                                <x-admin.status-chip status="Izin" title="Sedang Izin" aria-label="Sedang Izin" />
                                @if ($izinAktif)
                                    <span class="text-[11px] text-mute tabular-nums">
                                        {{ \Carbon\Carbon::parse($izinAktif->tanggal_mulai)->translatedFormat('d M') }} – {{ \Carbon\Carbon::parse($izinAktif->tanggal_selesai)->translatedFormat('d M') }}
                                    </span>
                                @endif
                            </div>
                        @else
                            <x-admin.status-chip status="Belum absen" />
                        @endif
                    </td>

                    <td class="px-4 py-3 text-xs text-body tabular-nums whitespace-nowrap">
                        @if ($absen && $absen->waktu_masuk)
                            <span class="font-medium text-ink">
                                {{ \Carbon\Carbon::parse($absen->waktu_masuk)->setTimezone('Asia/Jakarta')->format('H:i') }}
                            </span>
                            <span class="text-mute">WIB</span>
                        @else
                            <span class="text-mute">-</span>
                        @endif
                    </td>

                    <td class="px-4 py-3 text-xs text-body whitespace-nowrap">
                        @if ($absen && $absen->latitude && $absen->longitude)
                            <a
                                href="https://www.google.com/maps?q={{ $absen->latitude }},{{ $absen->longitude }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1 font-medium text-body hover:text-primary hover:underline tabular-nums"
                            >
                                <svg class="size-3.5 text-mute shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span>{{ round($absen->latitude, 4) }}, {{ round($absen->longitude, 4) }}</span>
                            </a>
                        @else
                            <span class="text-mute">-</span>
                        @endif
                    </td>

                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        @if ($absen)
                            <button
                                type="button"
                                wire:click="selectKolektor({{ $kolektor->id }})"
                                @class([
                                    'inline-flex h-[32px] items-center justify-center rounded-[8px] border px-2.5 text-xs font-medium transition-colors cursor-pointer',
                                    'border-primary bg-primary-soft text-on-primary-soft font-semibold' => $isSelected,
                                    'border-hairline bg-surface text-ink hover:border-hairline-strong hover:bg-surface-2' => ! $isSelected,
                                ])
                            >
                                Lihat bukti
                            </button>
                        @else
                            <span class="text-xs text-mute">-</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="p-0">
                        <x-admin.empty-state
                            title="Tidak ada data kolektor"
                            :description="$search !== '' || $statusFilter !== '' ? 'Tidak ada kolektor yang sesuai dengan filter atau pencarian saat ini.' : 'Belum ada akun kolektor yang terdaftar di sistem.'"
                        >
                            @if ($search !== '' || $statusFilter !== '')
                                <button
                                    type="button"
                                    wire:click="resetFilter"
                                    class="h-[34px] inline-flex items-center rounded-[10px] border border-hairline bg-surface px-3 text-xs font-medium text-ink hover:bg-surface-2 cursor-pointer"
                                >
                                    Reset Filter
                                </button>
                            @endif
                        </x-admin.empty-state>
                    </td>
                </tr>
            @endforelse
        </x-slot:body>

        <x-slot:cards>
            @forelse ($daftarKolektor as $kolektor)
                @php
                    $absen = $absensi->get($kolektor->id);
                    $izinAktif = $izinHariIniDetail->get($kolektor->id);
                @endphp
                <div wire:key="absensi-card-{{ $kolektor->id }}" class="p-4 space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex min-w-0 items-center gap-2.5">
                            <div class="flex size-8 shrink-0 items-center justify-center rounded-[8px] border border-hairline bg-surface-2 text-xs font-semibold text-ink uppercase">
                                {{ Str::substr($kolektor->name ?? 'K', 0, 2) }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-ink truncate">{{ $kolektor->name }}</p>
                                <p class="text-xs text-mute tabular-nums">{{ $kolektor->no_hp ?? '-' }}</p>
                            </div>
                        </div>

                        @if ($absen)
                            <x-admin.status-chip status="Sudah absen" />
                        @elseif ($izinHariIni->contains($kolektor->id))
                            <x-admin.status-chip status="Izin" title="Sedang Izin" aria-label="Sedang Izin" />
                        @else
                            <x-admin.status-chip status="Belum absen" />
                        @endif
                    </div>

                    @if ($absen)
                        <div class="grid grid-cols-2 gap-2 rounded-[10px] border border-hairline bg-surface-2/60 p-2.5 text-xs">
                            <div>
                                <span class="text-mute">Jam Masuk</span>
                                <p class="mt-0.5 font-medium text-ink tabular-nums">
                                    {{ $absen->waktu_masuk ? \Carbon\Carbon::parse($absen->waktu_masuk)->setTimezone('Asia/Jakarta')->format('H:i') . ' WIB' : '-' }}
                                </p>
                            </div>
                            <div class="text-right">
                                <span class="text-mute">Koordinat</span>
                                @if ($absen->latitude && $absen->longitude)
                                    <p class="mt-0.5">
                                        <a
                                            href="https://www.google.com/maps?q={{ $absen->latitude }},{{ $absen->longitude }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="font-medium text-primary hover:underline tabular-nums"
                                        >
                                            {{ round($absen->latitude, 4) }}, {{ round($absen->longitude, 4) }}
                                        </a>
                                    </p>
                                @else
                                    <p class="mt-0.5 text-mute">-</p>
                                @endif
                            </div>
                        </div>

                        <button
                            type="button"
                            wire:click="selectKolektor({{ $kolektor->id }})"
                            class="min-h-11 w-full inline-flex items-center justify-center rounded-[10px] border border-hairline bg-surface px-3 text-xs font-semibold text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors cursor-pointer"
                        >
                            Lihat bukti
                        </button>
                    @elseif ($izinAktif)
                        <div class="rounded-[10px] border border-hairline bg-surface-2/60 px-3 py-2 text-xs text-mute">
                            Periode izin:
                            <span class="font-medium text-ink tabular-nums">
                                {{ \Carbon\Carbon::parse($izinAktif->tanggal_mulai)->translatedFormat('d M Y') }} – {{ \Carbon\Carbon::parse($izinAktif->tanggal_selesai)->translatedFormat('d M Y') }}
                            </span>
                        </div>
                    @endif
                </div>
            @empty
                <x-admin.empty-state
                    title="Tidak ada data kolektor"
                    :description="$search !== '' || $statusFilter !== '' ? 'Tidak ada kolektor yang sesuai dengan filter atau pencarian saat ini.' : 'Belum ada akun kolektor yang terdaftar di sistem.'"
                />
            @endforelse
        </x-slot:cards>

        <x-slot:footer>
            <div class="flex flex-wrap items-center gap-3 text-xs text-mute">
                <span class="tabular-nums">Menampilkan {{ $daftarKolektor->count() }} dari {{ $totalKolektor }} kolektor</span>
                <span class="hidden sm:inline text-hairline-strong">&middot;</span>
                <span>{{ $tanggalCarbon->translatedFormat('l, d M Y') }}</span>
            </div>
            <div class="flex items-center gap-3 text-xs text-mute">
                <span class="inline-flex items-center gap-1.5 font-medium">
                    <span class="size-2 rounded-full bg-primary inline-block" aria-hidden="true"></span>
                    <span>Absen di kalender</span>
                </span>
                <span class="inline-flex items-center gap-1.5 font-medium">
                    <span class="size-2 rounded-full bg-warning inline-block" aria-hidden="true"></span>
                    <span>Izin di kalender</span>
                </span>
            </div>
        </x-slot:footer>
    </x-admin.table>

    {{-- Drawer Detail Absensi --}}
    @if ($selectedKolektorId && $selectedAbsen)
        <div class="fixed inset-0 z-50 flex justify-end" role="dialog" aria-modal="true" aria-label="Detail Absensi">
            <div class="fixed inset-0 bg-black/45 transition-opacity cursor-pointer" wire:click="selectKolektor(null)"></div>

            <div class="relative z-10 flex h-full w-full max-w-[440px] flex-col border-l border-hairline bg-surface shadow-lg transition-colors">
                {{-- Header Drawer --}}
                <div class="flex items-center justify-between border-b border-hairline px-5 py-4 shrink-0 bg-surface">
                    <div class="min-w-0">
                        <h3 class="text-base font-semibold text-ink truncate">Detail Absensi</h3>
                        <p class="text-xs text-mute truncate">
                            {{ $selectedAbsen->kolektor?->name ?? 'Kolektor' }} &middot; {{ $selectedAbsen->tanggal ? $selectedAbsen->tanggal->translatedFormat('d M Y') : '' }}
                        </p>
                    </div>
                    <button
                        type="button"
                        wire:click="selectKolektor(null)"
                        class="flex size-8 shrink-0 items-center justify-center rounded-[10px] border border-hairline bg-surface-2 text-mute transition hover:bg-hairline hover:text-ink cursor-pointer"
                        aria-label="Tutup"
                    >
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Content Drawer --}}
                <div class="flex-1 overflow-y-auto p-5 space-y-4">
                    {{-- Info Ringkas --}}
                    <div class="rounded-[12px] border border-hairline bg-surface-2 p-3.5 text-xs space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-mute">Kolektor</span>
                            <span class="font-medium text-ink">{{ $selectedAbsen->kolektor?->name ?? '-' }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-mute">Waktu Masuk</span>
                            <span class="font-medium text-ink tabular-nums">
                                {{ $selectedAbsen->waktu_masuk ? \Carbon\Carbon::parse($selectedAbsen->waktu_masuk)->setTimezone('Asia/Jakarta')->format('H:i:s') . ' WIB' : '-' }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-mute">Koordinat</span>
                            @if ($selectedAbsen->latitude && $selectedAbsen->longitude)
                                <a
                                    href="https://www.google.com/maps?q={{ $selectedAbsen->latitude }},{{ $selectedAbsen->longitude }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1 font-medium text-primary hover:underline tabular-nums"
                                >
                                    <span>{{ round($selectedAbsen->latitude, 5) }}, {{ round($selectedAbsen->longitude, 5) }}</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="size-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                    </svg>
                                </a>
                            @else
                                <span class="text-mute">-</span>
                            @endif
                        </div>
                    </div>

                    {{-- Bukti Foto & Tanda Tangan --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <p class="mb-1.5 text-xs font-semibold text-ink">Foto Selfie</p>
                            @if ($selectedAbsen->foto_selfie_path)
                                <img
                                    src="{{ route('absensi.foto', [$selectedAbsen, 'selfie']) }}"
                                    alt="Selfie {{ $selectedAbsen->kolektor?->name }}"
                                    class="h-44 w-full rounded-[12px] border border-hairline object-cover"
                                />
                            @else
                                <div class="flex h-44 w-full items-center justify-center rounded-[12px] border border-dashed border-hairline bg-surface-2 text-xs text-mute text-center p-3">
                                    Tidak ada foto selfie
                                </div>
                            @endif
                        </div>

                        <div>
                            <p class="mb-1.5 text-xs font-semibold text-ink">Tanda Tangan</p>
                            @if ($selectedAbsen->tanda_tangan_path)
                                <img
                                    src="{{ route('absensi.foto', [$selectedAbsen, 'tanda-tangan']) }}"
                                    alt="Tanda Tangan {{ $selectedAbsen->kolektor?->name }}"
                                    class="h-44 w-full rounded-[12px] border border-hairline bg-surface object-contain p-2"
                                />
                            @else
                                <div class="flex h-44 w-full items-center justify-center rounded-[12px] border border-dashed border-hairline bg-surface-2 text-xs text-mute text-center p-3">
                                    Tidak ada tanda tangan
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Footer Drawer --}}
                <div class="border-t border-hairline p-4 bg-surface">
                    <button
                        type="button"
                        wire:click="selectKolektor(null)"
                        class="min-h-11 md:min-h-0 h-[38px] w-full rounded-[10px] border border-hairline bg-surface text-xs font-semibold text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors cursor-pointer"
                    >
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
