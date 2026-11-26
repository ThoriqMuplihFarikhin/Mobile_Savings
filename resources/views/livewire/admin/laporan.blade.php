<div class="space-y-5" data-portal="admin">
    <style>
        @page { margin: 14mm; }
        @media print {
            body * { visibility: hidden !important; }
            .laporan-cetak, .laporan-cetak * { visibility: visible !important; }
            .laporan-cetak { position: absolute; left: 0; top: 0; width: 100%; }
        }
    </style>

    {{-- Header Halaman --}}
    <x-admin.page-header
        breadcrumb="Sistem"
        title="Laporan Lengkap"
        subtitle="Rekapitulasi keuangan, kolektor, paket, dan kebutuhan barang."
        class="print:hidden"
    >
        <x-slot:actions>
            <div data-test="baris-aksi" class="flex flex-wrap items-center gap-2">
                <a
                    href="{{ route('admin.komisi.index') }}"
                    wire:navigate
                    class="min-h-11 md:min-h-0 h-[38px] inline-flex items-center justify-center gap-1.5 rounded-[10px] border border-hairline bg-surface px-3.5 text-xs font-semibold text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors cursor-pointer"
                >
                    <flux:icon.currency-dollar class="size-4 text-mute" />
                    <span>Laporan Komisi</span>
                </a>
                <button
                    type="button"
                    x-on:click="window.print()"
                    class="min-h-11 md:min-h-0 h-[38px] inline-flex items-center justify-center gap-1.5 rounded-[10px] border border-hairline bg-surface px-3.5 text-xs font-semibold text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors active:scale-[0.98] cursor-pointer"
                >
                    <flux:icon.printer class="size-4 text-mute" />
                    <span>Cetak</span>
                </button>
                <button
                    type="button"
                    wire:click="exportCsv"
                    wire:loading.attr="disabled"
                    wire:target="exportCsv"
                    class="min-h-11 md:min-h-0 h-[38px] inline-flex items-center justify-center gap-1.5 rounded-[10px] bg-accent px-4 text-xs font-semibold text-accent-foreground hover:opacity-90 active:scale-[0.98] transition cursor-pointer disabled:opacity-60"
                >
                    <flux:icon.arrow-down-tray class="size-4" />
                    <span>Ekspor CSV</span>
                </button>
            </div>
        </x-slot:actions>
    </x-admin.page-header>

    @if (session('error'))
        <div class="flex items-center gap-2.5 rounded-[10px] border border-danger/20 bg-danger-soft px-4 py-3 text-xs font-medium text-danger-deep dark:bg-dark-danger-soft dark:text-dark-danger-text print:hidden">
            <flux:icon.exclamation-circle class="size-4 shrink-0" />
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- Panel Kontrol Terpadu: Navigasi Seksi + Filter Periode & Pencarian --}}
    @php
        $kelompokMenuTab = [
            'Keuangan & Kas' => [
                'keuangan' => 'Ringkasan',
                'rekon' => 'Rekonsiliasi',
                'umurkas' => 'Umur Kas',
                'penarikan' => 'Detail Penarikan',
                'offline' => 'Penarikan Offline',
            ],
            'Kolektor & SDM' => [
                'kolektor' => 'Per Kolektor',
                'absensi' => 'Absensi & Izin',
            ],
            'Paket & Barang' => [
                'paket' => 'Per Paket',
                'barang' => 'Kebutuhan Barang',
                'tunggakan' => 'Tunggakan & Paket Gagal',
                'serah' => 'Serah Terima',
            ],
            'Nasabah' => [
                'nasabah' => 'Daftar Nasabah',
                'mutasi' => 'Mutasi Nasabah',
            ],
        ];
        $butuhPeriode = in_array($seksi, ['keuangan', 'kolektor', 'rekon', 'mutasi', 'penarikan', 'offline', 'absensi'], true);
        $placeholderCari = match ($seksi) {
            'kolektor', 'umurkas' => 'Cari nama kolektor...',
            'rekon' => 'Cari kolektor, penerima, atau keterangan...',
            'mutasi' => 'Cari nama nasabah atau tipe mutasi...',
            'penarikan' => 'Cari nasabah, produk, atau status...',
            'offline' => 'Cari kolektor, nasabah, atau tinjauan...',
            'tunggakan', 'serah' => 'Cari nasabah, paket, atau status...',
            'absensi' => 'Cari kolektor, alasan, atau status...',
            'nasabah' => 'Cari nama, no. HP, atau kolektor...',
            'paket' => 'Cari nama produk paket...',
            'barang' => 'Cari paket atau nama barang...',
            default => 'Cari data...',
        };
    @endphp
    <div class="overflow-hidden rounded-[14px] border border-hairline bg-surface print:hidden">
        {{-- Baris 1: Menu Tab Terkelompok (Semua Terlihat Langsung) --}}
        <div class="border-b border-hairline px-4 py-3" role="tablist" aria-label="Kategori Laporan">
            <div class="flex flex-wrap items-center gap-x-5 gap-y-2.5">
                @foreach ($kelompokMenuTab as $namaKelompok => $daftarTab)
                    <div @class([
                        'flex flex-wrap items-center gap-1.5',
                        'xl:border-r xl:border-hairline xl:pr-5' => ! $loop->last,
                    ])>
                        <span class="mr-1 text-[11px] font-semibold uppercase tracking-wider text-mute">
                            {{ $namaKelompok }}
                        </span>
                        @foreach ($daftarTab as $nilaiSeksi => $labelSeksi)
                            <button
                                type="button"
                                wire:click="pilihSeksi('{{ $nilaiSeksi }}')"
                                role="tab"
                                aria-selected="{{ $seksi === $nilaiSeksi ? 'true' : 'false' }}"
                                @class([
                                    'min-h-9 md:min-h-0 h-[30px] rounded-[8px] px-2.5 text-xs whitespace-nowrap transition-colors cursor-pointer select-none',
                                    'bg-accent font-semibold text-accent-foreground' => $seksi === $nilaiSeksi,
                                    'bg-surface-2/70 font-medium text-body hover:bg-surface-2 hover:text-ink' => $seksi !== $nilaiSeksi,
                                ])
                            >
                                {{ $labelSeksi }}
                            </button>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Baris 2: Filter Periode, Pemilih Nasabah, Pencarian, & Info Konteks --}}
        <div class="flex flex-wrap items-center justify-between gap-3 bg-surface-2/35 px-4 py-2.5">
            <div class="flex flex-wrap items-center gap-2.5">
                @if ($butuhPeriode)
                    <div data-test="baris-periode" class="flex flex-wrap items-center gap-1 rounded-[10px] border border-hairline bg-surface-2 p-[3px]" role="group" aria-label="Periode Laporan">
                        <button
                            type="button"
                            wire:click="setFilterPeriode('hari_ini')"
                            @class([
                                'h-7 rounded-[7px] px-3 text-xs transition cursor-pointer',
                                'bg-surface font-semibold text-ink shadow-xs' => $presetPeriode === 'hari_ini',
                                'font-medium text-mute hover:text-ink' => $presetPeriode !== 'hari_ini',
                            ])
                        >
                            Hari ini
                        </button>
                        <button
                            type="button"
                            wire:click="setFilterPeriode('7_hari')"
                            @class([
                                'h-7 rounded-[7px] px-3 text-xs transition cursor-pointer',
                                'bg-surface font-semibold text-ink shadow-xs' => $presetPeriode === '7_hari',
                                'font-medium text-mute hover:text-ink' => $presetPeriode !== '7_hari',
                            ])
                        >
                            7 hari
                        </button>
                        <button
                            type="button"
                            wire:click="setFilterPeriode('bulan_ini')"
                            @class([
                                'h-7 rounded-[7px] px-3 text-xs transition cursor-pointer',
                                'bg-surface font-semibold text-ink shadow-xs' => $presetPeriode === 'bulan_ini',
                                'font-medium text-mute hover:text-ink' => $presetPeriode !== 'bulan_ini',
                            ])
                        >
                            Bulan ini
                        </button>
                        <button
                            type="button"
                            wire:click="setFilterPeriode('kustom')"
                            @class([
                                'h-7 rounded-[7px] px-3 text-xs transition cursor-pointer',
                                'bg-surface font-semibold text-ink shadow-xs' => $presetPeriode === 'kustom',
                                'font-medium text-mute hover:text-ink' => $presetPeriode !== 'kustom',
                            ])
                        >
                            Kustom
                        </button>
                    </div>

                    @if ($periode === 'rentang')
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-xs font-medium text-mute">Dari</span>
                            <div class="w-[140px]">
                                <x-ui.tanggal
                                    wire:model.live="dariTanggal"
                                    :max="now()->toDateString()"
                                    aria-label="Tanggal mulai"
                                    class="h-[34px] w-full rounded-[9px] border border-hairline bg-surface px-2.5 pr-8 text-xs font-medium text-ink focus:border-ink focus:outline-none cursor-pointer"
                                />
                            </div>
                            <span class="text-xs font-medium text-mute">Sampai</span>
                            <div class="w-[140px]">
                                <x-ui.tanggal
                                    wire:model.live="sampaiTanggal"
                                    :min="$dariTanggal"
                                    :max="now()->toDateString()"
                                    aria-label="Tanggal selesai"
                                    class="h-[34px] w-full rounded-[9px] border border-hairline bg-surface px-2.5 pr-8 text-xs font-medium text-ink focus:border-ink focus:outline-none cursor-pointer"
                                />
                            </div>
                        </div>
                    @elseif ($periode === 'harian')
                        <div class="w-[144px]">
                            <x-ui.tanggal
                                wire:model.live="tanggal"
                                :max="now()->toDateString()"
                                aria-label="Pilih tanggal laporan"
                                class="h-[34px] w-full rounded-[9px] border border-hairline bg-surface px-2.5 pr-8 text-xs font-medium text-ink focus:border-ink focus:outline-none cursor-pointer"
                            />
                        </div>
                    @elseif ($periode === 'bulanan')
                        <div class="w-[148px]">
                            <x-ui.tanggal
                                wire:model.live="bulan"
                                mode="bulan"
                                :max="now()->toDateString()"
                                aria-label="Pilih bulan laporan"
                                class="h-[34px] w-full rounded-[9px] border border-hairline bg-surface px-2.5 pr-8 text-xs font-medium text-ink focus:border-ink focus:outline-none cursor-pointer"
                            />
                        </div>
                    @endif

                    @if ($seksi === 'mutasi')
                        <select
                            wire:model.live="mutasiNasabahId"
                            aria-label="Pilih nasabah untuk mutasi"
                            class="h-[34px] min-w-[196px] rounded-[9px] border border-hairline bg-surface px-3 text-xs font-medium text-ink focus:border-ink focus:outline-none"
                        >
                            <option value="0">Pilih nasabah</option>
                            @foreach ($mutasiNasabahList as $nasabah)
                                <option value="{{ $nasabah['id'] }}">{{ $nasabah['nama'] }}</option>
                            @endforeach
                        </select>
                    @endif
                @else
                    <span class="text-xs font-medium text-mute">Posisi data terkini (lintas periode)</span>
                @endif

                @if ($seksi !== 'keuangan')
                    <div class="relative min-w-[200px] flex-1 sm:flex-initial">
                        <svg class="pointer-events-none absolute left-2.5 top-1/2 size-3.5 -translate-y-1/2 text-mute" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                        <input
                            type="text"
                            wire:model.live.debounce.300ms="search"
                            placeholder="{{ $placeholderCari }}"
                            aria-label="{{ $placeholderCari }}"
                            class="h-[34px] w-full rounded-[9px] border border-hairline bg-surface pl-8 pr-8 text-xs text-ink placeholder:text-mute focus:border-ink focus:outline-none focus:ring-1 focus:ring-accent transition-colors"
                        />
                        @if ($search !== '')
                            <button
                                type="button"
                                wire:click="resetSearch"
                                class="absolute right-2.5 top-1/2 -translate-y-1/2 text-mute hover:text-ink cursor-pointer"
                                aria-label="Hapus pencarian"
                            >
                                <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        @endif
                    </div>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <span class="rounded-full border border-hairline bg-surface px-2.5 py-1 text-xs font-medium text-mute">
                    Nasabah Offline: <b class="font-semibold text-ink tabular-nums">{{ $jumlahNasabahOffline }}</b>
                </span>
                @if ($butuhPeriode)
                    <span class="rounded-full border border-hairline bg-surface px-2.5 py-1 text-xs font-medium text-ink">
                        Periode: {{ $this->labelPeriode }}
                    </span>
                @endif
            </div>
        </div>
    </div>

    {{-- Konten Laporan (Area Cetak) --}}
    <div class="laporan-cetak space-y-5">
        @php
            $judulSeksi = match ($seksi) {
                'kolektor' => 'Per Kolektor',
                'paket' => 'Per Paket',
                'barang' => 'Kebutuhan Barang',
                'rekon' => 'Rekonsiliasi Kas',
                'umurkas' => 'Umur Kas',
                'mutasi' => 'Mutasi Nasabah',
                'penarikan' => 'Penarikan',
                'offline' => 'Penarikan Offline',
                'tunggakan' => 'Tunggakan & Paket Gagal',
                'serah' => 'Serah Terima Paket',
                'absensi' => 'Absensi & Izin',
                'nasabah' => 'Nasabah',
                default => 'Keuangan',
            };
            $judulPeriode = $butuhPeriode
                ? match ($periode) {
                    'bulanan' => $bulan,
                    'rentang' => $dariTanggal.' s/d '.$sampaiTanggal,
                    default => $tanggal,
                }
                : now()->toDateString();
        @endphp

        <div class="hidden print:block border-b border-hairline pb-3">
            <h2 class="text-lg font-semibold text-ink">Laporan {{ $judulSeksi }} - {{ $judulPeriode }}</h2>
        </div>

        @if ($seksi === 'keuangan')
            <div class="flex items-start gap-2.5 rounded-[12px] border border-hairline bg-surface-2/80 px-4 py-3 text-xs text-body">
                <svg class="mt-0.5 size-4 shrink-0 text-mute" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <p class="font-semibold text-ink">Definisi angka</p>
                    <p class="mt-0.5 text-mute leading-relaxed">Total Setoran = jumlah setoran aktif (yang dibatalkan dikecualikan) berdasarkan tanggal transaksi. Total Penarikan = jumlah penarikan approved/selesai berdasarkan waktu approval. Total Komisi = jumlah komisi dari penarikan tersebut. Saldo Bersih = Total Setoran &minus; Total Penarikan &minus; Total Komisi. Pembulatan hanya terjadi di tampilan.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                <div class="rounded-[14px] border border-hairline bg-surface p-4 flex flex-col justify-between">
                    <p class="text-xs font-medium text-mute">Total Setoran</p>
                    <p class="mt-2 tabular-nums text-2xl font-semibold tracking-[-0.02em] text-ink">Rp {{ number_format($totalSetoran, 0, ',', '.') }}</p>
                    <p class="mt-1.5 text-xs text-mute tabular-nums">{{ $jumlahTransaksiSetoran }} transaksi</p>
                </div>
                <div class="rounded-[14px] border border-hairline bg-surface p-4 flex flex-col justify-between">
                    <p class="text-xs font-medium text-mute">Total Penarikan</p>
                    <p class="mt-2 tabular-nums text-2xl font-semibold tracking-[-0.02em] text-ink">Rp {{ number_format($totalPenarikan, 0, ',', '.') }}</p>
                    <p class="mt-1.5 text-xs text-mute tabular-nums">{{ $jumlahTransaksiPenarikan }} transaksi &middot; {{ $jumlahOverrideRisiko }} override berisiko</p>
                </div>
                <div class="rounded-[14px] border border-hairline bg-surface p-4 flex flex-col justify-between">
                    <p class="text-xs font-medium text-mute">Total Komisi</p>
                    <p class="mt-2 tabular-nums text-2xl font-semibold tracking-[-0.02em] text-ink">Rp {{ number_format($totalKomisi, 0, ',', '.') }}</p>
                    <p class="mt-1.5 text-xs text-mute">Dari penarikan disetujui/selesai</p>
                </div>
                <div class="rounded-[14px] border border-hairline bg-surface p-4 flex flex-col justify-between">
                    <p class="text-xs font-medium text-mute">Saldo Bersih</p>
                    @php $saldoBersih = $totalSetoran - $totalPenarikan - $totalKomisi; @endphp
                    <p class="mt-2 tabular-nums text-2xl font-semibold tracking-[-0.02em] {{ $saldoBersih >= 0 ? 'text-ink' : 'text-danger dark:text-dark-danger-text' }}">Rp {{ number_format($saldoBersih, 0, ',', '.') }}</p>
                    <p class="mt-1.5 text-xs text-mute">Setoran &minus; Penarikan &minus; Komisi</p>
                </div>
            </div>

            @if ($periode === 'bulanan')
                <div class="overflow-hidden rounded-[14px] border border-hairline bg-surface">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-hairline px-4 py-3.5 bg-surface">
                        <h2 class="text-sm font-semibold text-ink">Rekap Harian</h2>
                        <span class="text-xs text-mute tabular-nums">{{ $days }} hari</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="hidden md:table w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-hairline bg-surface-2">
                                    <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Tanggal</th>
                                    <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute text-right">Setoran</th>
                                    <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute text-right">Penarikan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-hairline">
                                @for ($d = 1; $d <= $days; $d++)
                                    @php $day = str_pad($d, 2, '0', STR_PAD_LEFT); @endphp
                                    <tr class="transition-colors hover:bg-surface-2/40">
                                        <td class="px-4 py-3 text-sm text-body tabular-nums">{{ $day }}</td>
                                        <td class="px-4 py-3 tabular-nums text-right text-sm text-ink">{{ isset($dailySetoran[$day]) ? 'Rp ' . number_format($dailySetoran[$day], 0, ',', '.') : '-' }}</td>
                                        <td class="px-4 py-3 tabular-nums text-right text-sm text-ink">{{ isset($dailyPenarikan[$day]) ? 'Rp ' . number_format($dailyPenarikan[$day], 0, ',', '.') : '-' }}</td>
                                    </tr>
                                @endfor
                            </tbody>
                        </table>
                    </div>
                    <div data-test="kartu-tabel" class="divide-y divide-hairline md:hidden">
                        @for ($d = 1; $d <= $days; $d++)
                            @php $day = str_pad($d, 2, '0', STR_PAD_LEFT); @endphp
                            <div class="p-4">
                                <p class="text-sm font-medium text-ink tabular-nums">Tanggal {{ $day }}</p>
                                <div class="mt-2 grid grid-cols-2 gap-x-3 gap-y-1.5">
                                    <div>
                                        <span class="block text-xs text-mute">Setoran</span>
                                        <span class="tabular-nums text-sm text-ink">{{ isset($dailySetoran[$day]) ? 'Rp ' . number_format($dailySetoran[$day], 0, ',', '.') : '-' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-xs text-mute">Penarikan</span>
                                        <span class="tabular-nums text-sm text-ink">{{ isset($dailyPenarikan[$day]) ? 'Rp ' . number_format($dailyPenarikan[$day], 0, ',', '.') : '-' }}</span>
                                    </div>
                                </div>
                            </div>
                        @endfor
                    </div>
                </div>
            @else
                <div class="rounded-[14px] border border-hairline bg-surface p-4 print:hidden">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                        <div>
                            <h2 class="text-sm font-semibold text-ink">Telusuri Rincian Periode</h2>
                            <p class="text-xs text-mute">Buka langsung laporan terperinci untuk periode {{ $this->labelPeriode }}.</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5">
                        @foreach ([
                            ['kolektor', 'Rekap Per Kolektor', 'Setoran, penarikan tunai, & selisih rekon'],
                            ['rekon', 'Rekonsiliasi Kas', 'Pengajuan setor kantor & penerima'],
                            ['penarikan', 'Detail Penarikan', 'Status, komisi, lokasi, & alasan'],
                            ['absensi', 'Absensi & Izin', 'Kehadiran harian & izin kolektor'],
                        ] as [$targetSeksi, $judulPintasan, $descPintasan])
                            <button
                                type="button"
                                wire:click="pilihSeksi('{{ $targetSeksi }}')"
                                class="group rounded-[12px] border border-hairline bg-surface-2/50 p-3 text-left transition-colors hover:border-hairline-strong hover:bg-surface-2 cursor-pointer"
                            >
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-semibold text-ink">{{ $judulPintasan }}</span>
                                    <svg class="size-3.5 text-mute group-hover:text-ink group-hover:translate-x-0.5 transition-all shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                                    </svg>
                                </div>
                                <p class="mt-1 text-xs text-mute">{{ $descPintasan }}</p>
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif
        @elseif ($seksi === 'kolektor')
            <div class="flex items-start gap-2.5 rounded-[12px] border border-hairline bg-surface-2/80 px-4 py-3 text-xs text-body">
                <svg class="mt-0.5 size-4 shrink-0 text-mute" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <p class="font-semibold text-ink">Definisi angka</p>
                    <p class="mt-0.5 text-mute leading-relaxed">Total Setoran = setoran yang diinput kolektor pada periode. Penarikan Tunai Dibayar = jumlah penarikan tunai (nominal diterima) yang dibayarkan kolektor pada periode. Kas di Tangan = setoran belum disetor kantor &minus; penarikan tunai belum direkonsiliasi (rumus D13, posisi terkini bukan periode). Setor Kantor = total pengajuan setor ke kantor pada periode. Selisih Rekon = selisih rekon lebih/kurang pada periode.</p>
                </div>
            </div>

            <div class="overflow-hidden rounded-[14px] border border-hairline bg-surface">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-hairline px-4 py-3.5 bg-surface">
                    <div class="flex items-center gap-2.5">
                        <h3 class="text-sm font-semibold text-ink">Rekap Per Kolektor</h3>
                        <span class="text-xs text-mute tabular-nums">{{ count($kolektorRows) }} kolektor</span>
                    </div>
                    <a href="{{ route('admin.kolektor.index') }}" wire:navigate class="text-xs font-medium text-primary hover:underline print:hidden">
                        Kelola Kolektor &rarr;
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="hidden md:table w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-hairline bg-surface-2">
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Kolektor</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute text-right">Total Setoran</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute text-center">Jumlah Transaksi</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute text-right">Selisih Rekon</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute text-right">Penarikan Tunai Dibayar</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute text-right">Kas di Tangan</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute text-right">Setor Kantor</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-hairline">
                            @forelse ($kolektorRows as $baris)
                                <tr class="transition-colors hover:bg-surface-2/40">
                                    <td class="px-4 py-3 text-sm font-medium text-ink">{{ $baris['nama'] }}</td>
                                    <td class="px-4 py-3 tabular-nums text-right text-sm text-ink">Rp {{ number_format($baris['total_setoran'], 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 tabular-nums text-center text-sm text-ink">{{ $baris['jumlah_transaksi'] }}</td>
                                    <td class="px-4 py-3 tabular-nums text-right text-sm {{ $baris['selisih'] < 0 ? 'text-danger dark:text-dark-danger-text font-medium' : 'text-ink' }}">Rp {{ number_format($baris['selisih'], 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 tabular-nums text-right text-sm text-ink">Rp {{ number_format($baris['penarikan_dibayar'], 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 tabular-nums text-right text-sm text-ink">Rp {{ number_format($baris['kas_di_tangan'], 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 tabular-nums text-right text-sm text-ink">Rp {{ number_format($baris['setor_kantor'], 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="px-4 py-10 text-center text-xs text-mute">Belum ada data kolektor yang cocok.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div data-test="kartu-tabel" class="divide-y divide-hairline md:hidden">
                    @forelse ($kolektorRows as $baris)
                        <div class="p-4">
                            <p class="text-sm font-medium text-ink">{{ $baris['nama'] }}</p>
                            <div class="mt-2.5 grid grid-cols-2 gap-x-3 gap-y-2 rounded-[10px] border border-hairline bg-surface-2/60 p-2.5">
                                <div>
                                    <span class="block text-xs text-mute">Total Setoran</span>
                                    <span class="tabular-nums text-sm font-medium text-ink">Rp {{ number_format($baris['total_setoran'], 0, ',', '.') }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs text-mute">Jumlah Transaksi</span>
                                    <span class="tabular-nums text-sm text-body">{{ $baris['jumlah_transaksi'] }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs text-mute">Selisih Rekon</span>
                                    <span class="tabular-nums text-sm {{ $baris['selisih'] < 0 ? 'text-danger dark:text-dark-danger-text font-medium' : 'text-ink' }}">Rp {{ number_format($baris['selisih'], 0, ',', '.') }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs text-mute">Penarikan Tunai Dibayar</span>
                                    <span class="tabular-nums text-sm text-body">Rp {{ number_format($baris['penarikan_dibayar'], 0, ',', '.') }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs text-mute">Kas di Tangan</span>
                                    <span class="tabular-nums text-sm text-body">Rp {{ number_format($baris['kas_di_tangan'], 0, ',', '.') }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs text-mute">Setor Kantor</span>
                                    <span class="tabular-nums text-sm text-body">Rp {{ number_format($baris['setor_kantor'], 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="px-4 py-10 text-center text-xs text-mute">Belum ada data kolektor yang cocok.</div>
                    @endforelse
                </div>
            </div>
        @elseif ($seksi === 'rekon')
            <div class="flex items-start gap-2.5 rounded-[12px] border border-hairline bg-surface-2/80 px-4 py-3 text-xs text-body">
                <svg class="mt-0.5 size-4 shrink-0 text-mute" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <p class="font-semibold text-ink">Definisi angka</p>
                    <p class="mt-0.5 text-mute leading-relaxed">Seharusnya = total seharusnya disetor kolektor. Diterima = total yang benar-benar diterima kantor. Selisih = Diterima &minus; Seharusnya (lebih = positif, kurang = negatif). Penerima = admin yang menerima/merekonsiliasi pengajuan. Seluruh status pengajuan (pending, cocok, lebih, kurang, dibatalkan) pada periode disertakan agar riwayat tetap terlacak.</p>
                </div>
            </div>

            <div class="overflow-hidden rounded-[14px] border border-hairline bg-surface">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-hairline px-4 py-3.5 bg-surface">
                    <div class="flex items-center gap-2.5">
                        <h3 class="text-sm font-semibold text-ink">Rekap Pengajuan Setor per Kolektor</h3>
                        <span class="text-xs text-mute tabular-nums">{{ count($rekonRows) }} kolektor</span>
                    </div>
                    <a href="{{ route('admin.rekonsiliasi.index') }}" wire:navigate class="text-xs font-medium text-primary hover:underline print:hidden">
                        Buka Rekonsiliasi Kas &rarr;
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="hidden md:table w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-hairline bg-surface-2">
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Kolektor</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute text-center">Pengajuan</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute text-right">Seharusnya</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute text-right">Diterima</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute text-right">Selisih</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-hairline">
                            @forelse ($rekonRows as $baris)
                                <tr class="transition-colors hover:bg-surface-2/40">
                                    <td class="px-4 py-3 text-sm font-medium text-ink">{{ $baris['nama'] }}</td>
                                    <td class="px-4 py-3 tabular-nums text-center text-sm text-ink">{{ $baris['jumlah'] }}</td>
                                    <td class="px-4 py-3 tabular-nums text-right text-sm text-ink">Rp {{ number_format($baris['seharusnya'], 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 tabular-nums text-right text-sm text-ink">Rp {{ number_format($baris['diterima'], 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 tabular-nums text-right text-sm {{ $baris['selisih'] != 0 ? 'text-danger dark:text-dark-danger-text font-medium' : 'text-ink' }}">Rp {{ number_format($baris['selisih'], 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-4 py-10 text-center text-xs text-mute">Belum ada pengajuan setor pada periode ini.</td></tr>
                            @endforelse
                            @if (count($rekonRows) > 0 && $search === '')
                                <tr class="bg-surface-2 font-semibold">
                                    <td class="px-4 py-3 text-sm text-ink">TOTAL</td>
                                    <td class="px-4 py-3 tabular-nums text-center text-sm text-ink">{{ $rekonTotal['jumlah'] }}</td>
                                    <td class="px-4 py-3 tabular-nums text-right text-sm text-ink">Rp {{ number_format($rekonTotal['seharusnya'], 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 tabular-nums text-right text-sm text-ink">Rp {{ number_format($rekonTotal['diterima'], 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 tabular-nums text-right text-sm {{ $rekonTotal['selisih'] != 0 ? 'text-danger dark:text-dark-danger-text' : 'text-ink' }}">Rp {{ number_format($rekonTotal['selisih'], 0, ',', '.') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                <div data-test="kartu-tabel" class="divide-y divide-hairline md:hidden">
                    @forelse ($rekonRows as $baris)
                        <div class="p-4">
                            <p class="text-sm font-medium text-ink">{{ $baris['nama'] }}</p>
                            <div class="mt-2 grid grid-cols-2 gap-x-3 gap-y-1.5">
                                <div>
                                    <span class="block text-xs text-mute">Pengajuan</span>
                                    <span class="tabular-nums text-sm text-body">{{ $baris['jumlah'] }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs text-mute">Seharusnya</span>
                                    <span class="tabular-nums text-sm text-body">Rp {{ number_format($baris['seharusnya'], 0, ',', '.') }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs text-mute">Diterima</span>
                                    <span class="tabular-nums text-sm text-body">Rp {{ number_format($baris['diterima'], 0, ',', '.') }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs text-mute">Selisih</span>
                                    <span class="tabular-nums text-sm {{ $baris['selisih'] != 0 ? 'text-danger dark:text-dark-danger-text font-medium' : 'text-ink' }}">Rp {{ number_format($baris['selisih'], 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="px-4 py-10 text-center text-xs text-mute">Belum ada pengajuan setor pada periode ini.</div>
                    @endforelse
                    @if (count($rekonRows) > 0 && $search === '')
                        <div class="flex flex-wrap items-center justify-between gap-2 px-4 py-3 text-xs font-semibold text-ink bg-surface-2">
                            <span>TOTAL</span>
                            <span class="tabular-nums">{{ $rekonTotal['jumlah'] }} &middot; Rp {{ number_format($rekonTotal['seharusnya'], 0, ',', '.') }} &middot; Rp {{ number_format($rekonTotal['diterima'], 0, ',', '.') }} &middot; <span class="{{ $rekonTotal['selisih'] != 0 ? 'text-danger dark:text-dark-danger-text' : 'text-ink' }}">Rp {{ number_format($rekonTotal['selisih'], 0, ',', '.') }}</span></span>
                        </div>
                    @endif
                </div>
            </div>

            <div class="overflow-hidden rounded-[14px] border border-hairline bg-surface">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-hairline px-4 py-3.5 bg-surface">
                    <h3 class="text-sm font-semibold text-ink">Detail Pengajuan</h3>
                    <span class="text-xs text-mute tabular-nums">{{ count($rekonDetail) }} entri</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="hidden md:table w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-hairline bg-surface-2">
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Tanggal</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Kolektor</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute text-right">Seharusnya</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute text-right">Diterima</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute text-right">Selisih</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Keterangan</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Penerima</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-hairline">
                            @forelse ($rekonDetail as $item)
                                <tr class="transition-colors hover:bg-surface-2/40">
                                    <td class="px-4 py-3 tabular-nums text-sm text-ink whitespace-nowrap">{{ \Carbon\Carbon::parse($item->tanggal_setor)->format('d/m/Y') }}</td>
                                    <td class="px-4 py-3 text-sm font-medium text-ink">{{ $item->kolektor->name ?? '-' }}</td>
                                    <td class="px-4 py-3 tabular-nums text-right text-sm text-ink">Rp {{ number_format((float) $item->total_seharusnya, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 tabular-nums text-right text-sm text-ink">Rp {{ number_format((float) $item->total_diterima, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 tabular-nums text-right text-sm {{ (float) $item->selisih != 0 ? 'text-danger dark:text-dark-danger-text font-medium' : 'text-ink' }}">Rp {{ number_format((float) $item->selisih, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 text-sm text-body">{{ $item->keterangan_selisih ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-ink">{{ $item->diterimaOleh->name ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="px-4 py-10 text-center text-xs text-mute">Belum ada pengajuan setor pada periode ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div data-test="kartu-tabel" class="divide-y divide-hairline md:hidden">
                    @forelse ($rekonDetail as $item)
                        <div class="p-4">
                            <div class="flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-sm font-medium text-ink">{{ $item->kolektor->name ?? '-' }}</p>
                                    <p class="text-xs text-mute tabular-nums">{{ \Carbon\Carbon::parse($item->tanggal_setor)->format('d/m/Y') }}</p>
                                </div>
                            </div>
                            <div class="mt-2 grid grid-cols-2 gap-x-3 gap-y-1.5">
                                <div>
                                    <span class="block text-xs text-mute">Seharusnya</span>
                                    <span class="tabular-nums text-sm text-body">Rp {{ number_format((float) $item->total_seharusnya, 0, ',', '.') }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs text-mute">Diterima</span>
                                    <span class="tabular-nums text-sm text-body">Rp {{ number_format((float) $item->total_diterima, 0, ',', '.') }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs text-mute">Selisih</span>
                                    <span class="tabular-nums text-sm {{ (float) $item->selisih != 0 ? 'text-danger dark:text-dark-danger-text font-medium' : 'text-ink' }}">Rp {{ number_format((float) $item->selisih, 0, ',', '.') }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs text-mute">Keterangan</span>
                                    <span class="text-sm text-body">{{ $item->keterangan_selisih ?? '-' }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs text-mute">Penerima</span>
                                    <span class="text-sm text-body">{{ $item->diterimaOleh->name ?? '-' }}</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="px-4 py-10 text-center text-xs text-mute">Belum ada pengajuan setor pada periode ini.</div>
                    @endforelse
                </div>
            </div>
        @elseif ($seksi === 'umurkas')
            <div class="flex items-start gap-2.5 rounded-[12px] border border-hairline bg-surface-2/80 px-4 py-3 text-xs text-body">
                <svg class="mt-0.5 size-4 shrink-0 text-mute" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <p class="font-semibold text-ink">Definisi angka</p>
                    <p class="mt-0.5 text-mute leading-relaxed">Kas di Tangan = setoran belum disetor kantor &minus; penarikan tunai belum direkonsiliasi (rumus D13, posisi terkini). Umur = hari sejak setoran belum disetor terkoleksi; kelompok 0-1, 2-3, dan lebih dari 3 hari. Lewat Batas = kas melebihi batas kas dan/atau umur melebihi batas hari sesuai pengaturan admin. Laporan ini adalah posisi terkini, bukan periode.</p>
                </div>
            </div>

            <div class="grid gap-3.5 sm:grid-cols-3">
                @foreach ($umurKelompok as $kelompok => $ringkas)
                    <div class="rounded-[14px] border border-hairline bg-surface p-4 flex flex-col justify-between">
                        <p class="text-xs font-medium text-mute">{{ $kelompok }}</p>
                        <p class="mt-2 tabular-nums text-2xl font-semibold tracking-[-0.02em] text-ink">Rp {{ number_format($ringkas['kas'], 0, ',', '.') }}</p>
                        <p class="mt-1.5 text-xs text-mute tabular-nums">{{ $ringkas['jumlah'] }} kolektor</p>
                    </div>
                @endforeach
            </div>

            <div class="overflow-hidden rounded-[14px] border border-hairline bg-surface">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-hairline px-4 py-3.5 bg-surface">
                    <div class="flex items-center gap-2.5">
                        <h3 class="text-sm font-semibold text-ink">Umur Kas Per Kolektor</h3>
                        <span class="text-xs text-mute tabular-nums">{{ count($umurKasRows) }} kolektor</span>
                    </div>
                    <a href="{{ route('admin.kas-kolektor.index') }}" wire:navigate class="text-xs font-medium text-primary hover:underline print:hidden">
                        Pantau Kas di Tangan &rarr;
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="hidden md:table w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-hairline bg-surface-2">
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Kolektor</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute text-right">Kas di Tangan</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Umur Terlama</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Kelompok</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Lewat Batas</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-hairline">
                            @forelse ($umurKasRows as $baris)
                                @php
                                    $kunciUmur = match (true) {
                                        $baris['umur_terlama_hari'] <= 1 => '0-1 hari',
                                        $baris['umur_terlama_hari'] <= 3 => '2-3 hari',
                                        default => '>3 hari',
                                    };
                                @endphp
                                <tr class="transition-colors hover:bg-surface-2/40">
                                    <td class="px-4 py-3 text-sm font-medium text-ink">{{ $baris['nama'] }}</td>
                                    <td class="px-4 py-3 tabular-nums text-right text-sm text-ink">Rp {{ number_format($baris['kas_di_tangan'], 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 tabular-nums text-sm text-ink">{{ $baris['umur_terlama_hari'] }} hari</td>
                                    <td class="px-4 py-3 text-sm text-ink">{{ $kunciUmur }}</td>
                                    <td class="px-4 py-3 text-sm">
                                        @if ($baris['lewat_batas'])
                                            <span class="inline-flex items-center rounded-full bg-danger-soft px-2.5 py-0.5 text-xs font-medium text-danger-deep dark:bg-dark-danger-soft dark:text-dark-danger-text">Ya</span>
                                        @else
                                            <span class="text-xs text-mute">Tidak</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-4 py-10 text-center text-xs text-mute">Belum ada data kolektor yang cocok.</td></tr>
                            @endforelse
                            @if (count($umurKasRows) > 0 && $search === '')
                                <tr class="bg-surface-2 font-semibold">
                                    <td class="px-4 py-3 text-sm text-ink">TOTAL</td>
                                    <td class="px-4 py-3 tabular-nums text-right text-sm text-ink">Rp {{ number_format($umurTotal['kas'], 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 tabular-nums text-sm text-ink">&mdash;</td>
                                    <td class="px-4 py-3 text-sm text-ink">{{ $umurTotal['jumlah'] }} kolektor</td>
                                    <td class="px-4 py-3 text-sm text-ink">{{ $umurTotal['lewat_batas'] }} lewat</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                <div data-test="kartu-tabel" class="divide-y divide-hairline md:hidden">
                    @forelse ($umurKasRows as $baris)
                        @php
                            $kunciUmur = match (true) {
                                $baris['umur_terlama_hari'] <= 1 => '0-1 hari',
                                $baris['umur_terlama_hari'] <= 3 => '2-3 hari',
                                default => '>3 hari',
                            };
                        @endphp
                        <div class="p-4">
                            <div class="flex items-center justify-between gap-3">
                                <p class="text-sm font-medium text-ink">{{ $baris['nama'] }}</p>
                                @if ($baris['lewat_batas'])
                                    <span class="inline-flex items-center rounded-full bg-danger-soft px-2.5 py-0.5 text-xs font-medium text-danger-deep dark:bg-dark-danger-soft dark:text-dark-danger-text">Ya</span>
                                @else
                                    <span class="text-xs text-mute">Tidak</span>
                                @endif
                            </div>
                            <div class="mt-2 grid grid-cols-2 gap-x-3 gap-y-1.5">
                                <div>
                                    <span class="block text-xs text-mute">Kas di Tangan</span>
                                    <span class="tabular-nums text-sm text-body">Rp {{ number_format($baris['kas_di_tangan'], 0, ',', '.') }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs text-mute">Umur Terlama</span>
                                    <span class="tabular-nums text-sm text-body">{{ $baris['umur_terlama_hari'] }} hari</span>
                                </div>
                                <div>
                                    <span class="block text-xs text-mute">Kelompok</span>
                                    <span class="tabular-nums text-sm text-body">{{ $kunciUmur }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs text-mute">Lewat Batas</span>
                                    <span class="text-sm text-body">{{ $baris['lewat_batas'] ? 'Ya' : 'Tidak' }}</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="px-4 py-10 text-center text-xs text-mute">Belum ada data kolektor yang cocok.</div>
                    @endforelse
                    @if (count($umurKasRows) > 0 && $search === '')
                        <div class="flex flex-wrap justify-between gap-2 px-4 py-3 text-xs font-semibold text-ink bg-surface-2">
                            <span>TOTAL</span>
                            <span class="tabular-nums">Rp {{ number_format($umurTotal['kas'], 0, ',', '.') }} &middot; &mdash; &middot; {{ $umurTotal['jumlah'] }} kolektor &middot; {{ $umurTotal['lewat_batas'] }} lewat</span>
                        </div>
                    @endif
                </div>
            </div>
        @elseif ($seksi === 'mutasi')
            <div class="flex items-start gap-2.5 rounded-[12px] border border-hairline bg-surface-2/80 px-4 py-3 text-xs text-body">
                <svg class="mt-0.5 size-4 shrink-0 text-mute" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <p class="font-semibold text-ink">Definisi angka</p>
                    <p class="mt-0.5 text-mute leading-relaxed">Saldo Awal = saldo saat ini dikurangi seluruh mutasi sejak awal periode. Saldo Berjalan = saldo setelah setiap baris. Setoran hanya yang aktif (dibatalkan dikecualikan); penarikan hanya approved/selesai. Cocokkan dengan buku tabungan fisik untuk nasabah offline (D14).</p>
                </div>
            </div>

            @if (! empty($mutasiNasabahTerpilih))
                <div class="flex flex-wrap items-center justify-between gap-3 rounded-[14px] border border-hairline bg-surface px-4 py-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="flex size-9 shrink-0 items-center justify-center rounded-[9px] border border-hairline bg-surface-2 text-xs font-semibold text-ink uppercase">
                            {{ Str::substr($mutasiNasabahTerpilih['nama'], 0, 2) }}
                        </div>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-sm font-semibold text-ink truncate">{{ $mutasiNasabahTerpilih['nama'] }}</span>
                                <span class="rounded-full bg-surface-2 px-2 py-0.5 text-[11px] font-medium text-mute">{{ $mutasiNasabahTerpilih['mode_akses'] }}</span>
                            </div>
                            <p class="text-xs text-mute tabular-nums">{{ $mutasiNasabahTerpilih['no_hp'] }}</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 print:hidden">
                        <a
                            href="{{ route('admin.nasabah.detail', $mutasiNasabahTerpilih['id']) }}"
                            wire:navigate
                            class="min-h-10 md:min-h-0 h-[34px] inline-flex items-center rounded-[9px] border border-hairline bg-surface px-3 text-xs font-medium text-ink hover:bg-surface-2 transition-colors"
                        >
                            Detail Nasabah
                        </a>
                        <a
                            href="{{ route('rekap.nasabah', $mutasiNasabahTerpilih['id']) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="min-h-10 md:min-h-0 h-[34px] inline-flex items-center rounded-[9px] bg-accent px-3 text-xs font-semibold text-accent-foreground hover:opacity-90 transition"
                        >
                            Cetak Rekap
                        </a>
                    </div>
                </div>
            @endif

            <div class="grid gap-3.5 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-[14px] border border-hairline bg-surface p-4 flex flex-col justify-between">
                    <p class="text-xs font-medium text-mute">Saldo Awal</p>
                    <p class="mt-2 tabular-nums text-2xl font-semibold tracking-[-0.02em] text-ink">Rp {{ number_format($mutasiRingkas['saldoAwal'], 0, ',', '.') }}</p>
                </div>
                <div class="rounded-[14px] border border-hairline bg-surface p-4 flex flex-col justify-between">
                    <p class="text-xs font-medium text-mute">Total Setoran</p>
                    <p class="mt-2 tabular-nums text-2xl font-semibold tracking-[-0.02em] text-ink">Rp {{ number_format($mutasiRingkas['totalSetoran'], 0, ',', '.') }}</p>
                </div>
                <div class="rounded-[14px] border border-hairline bg-surface p-4 flex flex-col justify-between">
                    <p class="text-xs font-medium text-mute">Total Penarikan</p>
                    <p class="mt-2 tabular-nums text-2xl font-semibold tracking-[-0.02em] text-ink">Rp {{ number_format($mutasiRingkas['totalPenarikan'], 0, ',', '.') }}</p>
                </div>
                <div class="rounded-[14px] border border-hairline bg-surface p-4 flex flex-col justify-between">
                    <p class="text-xs font-medium text-mute">Saldo Akhir</p>
                    <p class="mt-2 tabular-nums text-2xl font-semibold tracking-[-0.02em] text-ink">Rp {{ number_format($mutasiRingkas['saldoAkhir'], 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="overflow-hidden rounded-[14px] border border-hairline bg-surface">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-hairline px-4 py-3.5 bg-surface">
                    <h3 class="text-sm font-semibold text-ink">Buku Tabungan</h3>
                    <span class="text-xs text-mute tabular-nums">{{ count($mutasiRows) }} mutasi</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="hidden md:table w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-hairline bg-surface-2">
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Tanggal</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Tipe</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Produk</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute text-right">Nominal</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute text-right">Saldo Berjalan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-hairline">
                            @forelse ($mutasiRows as $baris)
                                <tr class="transition-colors hover:bg-surface-2/40">
                                    <td class="px-4 py-3 tabular-nums text-sm text-ink whitespace-nowrap">{{ \Carbon\Carbon::parse($baris['tanggal'])->format('d/m/Y') }}</td>
                                    <td class="px-4 py-3 text-sm font-medium text-ink">{{ $baris['tipe'] }}</td>
                                    <td class="px-4 py-3 text-sm text-body">{{ $baris['produk'] }}</td>
                                    <td class="px-4 py-3 tabular-nums text-right text-sm {{ $baris['arah'] > 0 ? 'text-ink' : 'text-danger dark:text-dark-danger-text font-medium' }}">{{ $baris['arah'] > 0 ? '+' : '-' }} Rp {{ number_format($baris['nominal'], 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 tabular-nums text-right text-sm font-medium text-ink">Rp {{ number_format($baris['saldo'], 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-4 py-10 text-center text-xs text-mute">{{ $mutasiNasabahId > 0 ? 'Belum ada mutasi pada periode ini.' : 'Pilih nasabah untuk menampilkan buku tabungan.' }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div data-test="kartu-tabel" class="divide-y divide-hairline md:hidden">
                    @forelse ($mutasiRows as $baris)
                        <div class="p-4">
                            <div class="flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-sm font-medium text-ink tabular-nums">{{ \Carbon\Carbon::parse($baris['tanggal'])->format('d/m/Y') }}</p>
                                    <p class="text-xs text-mute">{{ $baris['tipe'] }}</p>
                                </div>
                                <span class="tabular-nums text-sm font-semibold {{ $baris['arah'] > 0 ? 'text-ink' : 'text-danger dark:text-dark-danger-text' }}">
                                    {{ $baris['arah'] > 0 ? '+' : '-' }} Rp {{ number_format($baris['nominal'], 0, ',', '.') }}
                                </span>
                            </div>
                            <div class="mt-2 grid grid-cols-2 gap-x-3 gap-y-1.5">
                                <div>
                                    <span class="block text-xs text-mute">Produk</span>
                                    <span class="text-sm text-body">{{ $baris['produk'] }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs text-mute">Saldo Berjalan</span>
                                    <span class="tabular-nums text-sm text-ink font-medium">Rp {{ number_format($baris['saldo'], 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="px-4 py-10 text-center text-xs text-mute">{{ $mutasiNasabahId > 0 ? 'Belum ada mutasi pada periode ini.' : 'Pilih nasabah untuk menampilkan buku tabungan.' }}</div>
                    @endforelse
                </div>
            </div>
        @elseif ($seksi === 'penarikan')
            <div class="flex items-start gap-2.5 rounded-[12px] border border-hairline bg-surface-2/80 px-4 py-3 text-xs text-body">
                <svg class="mt-0.5 size-4 shrink-0 text-mute" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <p class="font-semibold text-ink">Definisi angka</p>
                    <p class="mt-0.5 text-mute leading-relaxed">Periode mengikuti saat pengajuan diajukan (bukan saat diproses). Rekap per status: pending, approved, selesai, ditolak, dibatalkan, kedaluwarsa. Total Diminta = nominal diminta nasabah. Waktu Proses = waktu approval (kosong bila belum diproses). Alasan terisi untuk pengajuan yang dibatalkan/ditolak.</p>
                </div>
            </div>

            <div class="grid gap-3.5 sm:grid-cols-3 lg:grid-cols-6">
                @foreach ($penarikanRekap as $ringkas)
                    <div class="rounded-[14px] border border-hairline bg-surface p-4 flex flex-col justify-between">
                        <p class="text-xs font-medium text-mute">{{ $ringkas['label'] }}</p>
                        <p class="mt-2 tabular-nums text-2xl font-semibold tracking-[-0.02em] {{ in_array($ringkas['status'], ['ditolak', 'dibatalkan'], true) ? 'text-danger dark:text-dark-danger-text' : 'text-ink' }}">{{ $ringkas['jumlah'] }}</p>
                        <p class="mt-1 text-xs text-mute tabular-nums">Rp {{ number_format($ringkas['total'], 0, ',', '.') }}</p>
                    </div>
                @endforeach
            </div>

            <div class="overflow-hidden rounded-[14px] border border-hairline bg-surface">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-hairline px-4 py-3.5 bg-surface">
                    <div class="flex items-center gap-2.5">
                        <h3 class="text-sm font-semibold text-ink">Detail Penarikan</h3>
                        <span class="text-xs text-mute tabular-nums">{{ count($penarikanRows) }} pengajuan</span>
                    </div>
                    <a href="{{ route('admin.penarikan.index') }}" wire:navigate class="text-xs font-medium text-primary hover:underline print:hidden">
                        Buka Approval Penarikan &rarr;
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="hidden md:table w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-hairline bg-surface-2">
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Tanggal</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Nasabah</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Produk</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute text-right">Diminta</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute text-right">Komisi</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute text-right">Diterima</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Status</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Lokasi</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Waktu Proses</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Alasan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-hairline">
                            @forelse ($penarikanRows as $baris)
                                <tr class="transition-colors hover:bg-surface-2/40">
                                    <td class="px-4 py-3 tabular-nums text-sm text-ink whitespace-nowrap">{{ $baris['tanggal'] }}</td>
                                    <td class="px-4 py-3 text-sm font-medium text-ink">{{ $baris['nasabah'] }}</td>
                                    <td class="px-4 py-3 text-sm text-body">{{ $baris['produk'] }}</td>
                                    <td class="px-4 py-3 tabular-nums text-right text-sm text-ink">Rp {{ number_format($baris['diminta'], 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 tabular-nums text-right text-sm text-ink">Rp {{ number_format($baris['komisi'], 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 tabular-nums text-right text-sm text-ink">Rp {{ number_format($baris['diterima'], 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 text-sm">
                                        @php
                                            $statusPenarikanPill = match ($baris['status']) {
                                                'selesai' => 'bg-primary-soft text-on-primary-soft',
                                                'approved' => 'bg-info-soft text-info dark:bg-dark-info-soft dark:text-dark-info-text',
                                                'pending' => 'bg-warning-soft text-warning-deep',
                                                'ditolak' => 'bg-danger-soft text-danger-deep dark:bg-dark-danger-soft dark:text-dark-danger-text',
                                                default => 'bg-surface-2 text-mute',
                                            };
                                        @endphp
                                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $statusPenarikanPill }}">{{ $baris['status'] }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-body">{{ $baris['lokasi'] }}</td>
                                    <td class="px-4 py-3 tabular-nums text-sm text-ink">{{ $baris['waktu_proses'] ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-body">{{ $baris['alasan'] }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="10" class="px-4 py-10 text-center text-xs text-mute">Belum ada penarikan yang cocok pada periode ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div data-test="kartu-tabel" class="divide-y divide-hairline md:hidden">
                    @forelse ($penarikanRows as $baris)
                        <div class="p-4">
                            <div class="flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-sm font-medium text-ink">{{ $baris['nasabah'] }}</p>
                                    <p class="text-xs text-mute tabular-nums">{{ $baris['tanggal'] }}</p>
                                </div>
                                <span class="shrink-0 text-xs font-medium {{ in_array($baris['status'], ['ditolak', 'dibatalkan'], true) ? 'text-danger dark:text-dark-danger-text' : 'text-ink' }}">{{ $baris['status'] }}</span>
                            </div>
                            <div class="mt-2 grid grid-cols-2 gap-x-3 gap-y-1.5">
                                <div>
                                    <span class="block text-xs text-mute">Produk</span>
                                    <span class="text-sm text-body">{{ $baris['produk'] }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs text-mute">Diminta</span>
                                    <span class="tabular-nums text-sm text-body">Rp {{ number_format($baris['diminta'], 0, ',', '.') }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs text-mute">Komisi</span>
                                    <span class="tabular-nums text-sm text-body">Rp {{ number_format($baris['komisi'], 0, ',', '.') }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs text-mute">Diterima</span>
                                    <span class="tabular-nums text-sm text-body">Rp {{ number_format($baris['diterima'], 0, ',', '.') }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs text-mute">Lokasi</span>
                                    <span class="text-sm text-body">{{ $baris['lokasi'] }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs text-mute">Waktu Proses</span>
                                    <span class="tabular-nums text-sm text-body">{{ $baris['waktu_proses'] ?? '-' }}</span>
                                </div>
                                <div class="col-span-2">
                                    <span class="block text-xs text-mute">Alasan</span>
                                    <span class="text-sm text-body">{{ $baris['alasan'] }}</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="px-4 py-10 text-center text-xs text-mute">Belum ada penarikan yang cocok pada periode ini.</div>
                    @endforelse
                </div>
            </div>
        @elseif ($seksi === 'offline')
            <div class="flex items-start gap-2.5 rounded-[12px] border border-hairline bg-surface-2/80 px-4 py-3 text-xs text-body">
                <svg class="mt-0.5 size-4 shrink-0 text-mute" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <p class="font-semibold text-ink">Definisi angka</p>
                    <p class="mt-0.5 text-mute leading-relaxed">Penarikan offline langsung = penarikan tunai yang diselesaikan kolektor tanpa PIN nasabah (verifikasi offline) dan menunggu tinjauan admin. Belum Ditinjau = baris yang hasil tinjauannya masih kosong. Persen Kas = total penarikan langsung kolektor &divide; total seluruh penarikan yang mempengaruhi kas milik kolektor tersebut pada periode ini.</p>
                </div>
            </div>

            <div class="overflow-hidden rounded-[14px] border border-hairline bg-surface">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-hairline px-4 py-3.5 bg-surface">
                    <div class="flex items-center gap-2.5">
                        <h3 class="text-sm font-semibold text-ink">Rekap Per Kolektor</h3>
                        <span class="text-xs text-mute tabular-nums">{{ count($offlineRows) }} kolektor</span>
                    </div>
                    <a href="{{ route('admin.tinjauan-penarikan-offline') }}" wire:navigate class="text-xs font-medium text-primary hover:underline print:hidden">
                        Buka Tinjauan Offline &rarr;
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="hidden md:table w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-hairline bg-surface-2">
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Kolektor</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute text-center">Jumlah</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute text-right">Total Diterima</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute text-right">Persen Kas</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute text-center">Belum Ditinjau</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute text-center">Sesuai</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute text-center">Bermasalah</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-hairline">
                            @forelse ($offlineRows as $baris)
                                <tr class="transition-colors hover:bg-surface-2/40">
                                    <td class="px-4 py-3 text-sm font-medium text-ink">{{ $baris['kolektor'] }}</td>
                                    <td class="px-4 py-3 tabular-nums text-center text-sm text-ink">{{ $baris['jumlah'] }}</td>
                                    <td class="px-4 py-3 tabular-nums text-right text-sm text-ink">Rp {{ number_format($baris['total'], 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 tabular-nums text-right text-sm text-ink">{{ number_format($baris['persen_kas'], 1, ',', '.') }}%</td>
                                    <td class="px-4 py-3 tabular-nums text-center text-sm text-ink">{{ $baris['belum'] }}</td>
                                    <td class="px-4 py-3 tabular-nums text-center text-sm text-ink">{{ $baris['sesuai'] }}</td>
                                    <td class="px-4 py-3 tabular-nums text-center text-sm {{ $baris['bermasalah'] > 0 ? 'text-danger dark:text-dark-danger-text font-medium' : 'text-ink' }}">{{ $baris['bermasalah'] }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="px-4 py-10 text-center text-xs text-mute">Belum ada penarikan offline langsung pada periode ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div data-test="kartu-tabel" class="divide-y divide-hairline md:hidden">
                    @forelse ($offlineRows as $baris)
                        <div class="p-4">
                            <div class="flex items-center justify-between gap-3">
                                <p class="text-sm font-medium text-ink">{{ $baris['kolektor'] }}</p>
                                <span class="shrink-0 tabular-nums text-xs font-medium text-mute">{{ number_format($baris['persen_kas'], 1, ',', '.') }}% kas</span>
                            </div>
                            <div class="mt-2 grid grid-cols-2 gap-x-3 gap-y-1.5">
                                <div>
                                    <span class="block text-xs text-mute">Jumlah</span>
                                    <span class="tabular-nums text-sm text-ink">{{ $baris['jumlah'] }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs text-mute">Total Diterima</span>
                                    <span class="tabular-nums text-sm text-ink">Rp {{ number_format($baris['total'], 0, ',', '.') }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs text-mute">Belum Ditinjau</span>
                                    <span class="tabular-nums text-sm text-ink">{{ $baris['belum'] }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs text-mute">Sesuai</span>
                                    <span class="tabular-nums text-sm text-ink">{{ $baris['sesuai'] }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs text-mute">Bermasalah</span>
                                    <span class="tabular-nums text-sm {{ $baris['bermasalah'] > 0 ? 'text-danger dark:text-dark-danger-text font-medium' : 'text-ink' }}">{{ $baris['bermasalah'] }}</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="px-4 py-10 text-center text-xs text-mute">Belum ada penarikan offline langsung pada periode ini.</div>
                    @endforelse
                </div>
            </div>

            <div class="overflow-hidden rounded-[14px] border border-hairline bg-surface">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-hairline px-4 py-3.5 bg-surface">
                    <h3 class="text-sm font-semibold text-ink">Detail Penarikan Offline</h3>
                    <span class="text-xs text-mute tabular-nums">{{ count($offlineDetail) }} entri</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="hidden md:table w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-hairline bg-surface-2">
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Tanggal</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Nasabah</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Kolektor</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute text-right">Diterima</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Tinjauan</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Bukti</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-hairline">
                            @forelse ($offlineDetail as $baris)
                                <tr class="transition-colors hover:bg-surface-2/40">
                                    <td class="px-4 py-3 tabular-nums text-sm text-ink whitespace-nowrap">{{ $baris['tanggal'] }}</td>
                                    <td class="px-4 py-3 text-sm font-medium text-ink">{{ $baris['nasabah'] }}</td>
                                    <td class="px-4 py-3 text-sm text-body">{{ $baris['kolektor'] }}</td>
                                    <td class="px-4 py-3 tabular-nums text-right text-sm text-ink">Rp {{ number_format($baris['diterima'], 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 text-sm">
                                        @php
                                            $tinjauanPill = match ($baris['tinjauan']) {
                                                'Sesuai' => 'bg-primary-soft text-on-primary-soft',
                                                'Bermasalah' => 'bg-danger-soft text-danger-deep dark:bg-dark-danger-soft dark:text-dark-danger-text',
                                                default => 'bg-warning-soft text-warning-deep',
                                            };
                                        @endphp
                                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $tinjauanPill }}">{{ $baris['tinjauan'] }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-sm">
                                        @if ($baris['bukti'] !== null)
                                            <a href="{{ $baris['bukti'] }}" target="_blank" rel="noopener" class="font-medium text-primary hover:underline">Lihat bukti</a>
                                        @else
                                            <span class="text-mute">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-4 py-10 text-center text-xs text-mute">Belum ada penarikan offline langsung pada periode ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div data-test="kartu-tabel" class="divide-y divide-hairline md:hidden">
                    @forelse ($offlineDetail as $baris)
                        <div class="p-4">
                            <div class="flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-sm font-medium text-ink">{{ $baris['nasabah'] }}</p>
                                    <p class="text-xs text-mute tabular-nums">{{ $baris['tanggal'] }} &middot; {{ $baris['kolektor'] }}</p>
                                </div>
                                <span class="shrink-0 text-xs font-medium {{ $baris['tinjauan'] === 'Bermasalah' ? 'text-danger dark:text-dark-danger-text' : ($baris['tinjauan'] === 'Belum ditinjau' ? 'text-warning-deep' : 'text-body') }}">{{ $baris['tinjauan'] }}</span>
                            </div>
                            <div class="mt-2 flex items-center justify-between gap-3">
                                <span class="tabular-nums text-sm font-medium text-ink">Rp {{ number_format($baris['diterima'], 0, ',', '.') }}</span>
                                @if ($baris['bukti'] !== null)
                                    <a href="{{ $baris['bukti'] }}" target="_blank" rel="noopener" class="min-h-11 inline-flex items-center text-xs font-semibold text-primary hover:underline">Lihat bukti</a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="px-4 py-10 text-center text-xs text-mute">Belum ada penarikan offline langsung pada periode ini.</div>
                    @endforelse
                </div>
            </div>
        @elseif ($seksi === 'tunggakan')
            <div class="flex items-start gap-2.5 rounded-[12px] border border-hairline bg-surface-2/80 px-4 py-3 text-xs text-body">
                <svg class="mt-0.5 size-4 shrink-0 text-mute" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <p class="font-semibold text-ink">Definisi angka</p>
                    <p class="mt-0.5 text-mute leading-relaxed">Tunggakan hari = hari berjalan &minus; hari terbayar (peserta aktif yang belum diserahkan). Tunggakan (Rp) = tunggakan hari &times; harga per hari. Status Alert: peringatan bila menunggak, perlu review bila melewati batas toleransi tanpa penundaan. Keputusan akhir kosong berarti masih berjalan. Posisi terkini, bukan periode.</p>
                </div>
            </div>

            <div class="overflow-hidden rounded-[14px] border border-hairline bg-surface">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-hairline px-4 py-3.5 bg-surface">
                    <div class="flex items-center gap-2.5">
                        <h3 class="text-sm font-semibold text-ink">Nasabah Menunggak</h3>
                        <span class="text-xs text-mute tabular-nums">{{ count($tunggakanRows) }} kepesertaan</span>
                    </div>
                    <a href="{{ route('admin.bermasalah.index') }}" wire:navigate class="text-xs font-medium text-primary hover:underline print:hidden">
                        Kelola Nasabah Bermasalah &rarr;
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="hidden md:table w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-hairline bg-surface-2">
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Nasabah</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Produk</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute text-center">Tunggakan (hari)</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute text-right">Tunggakan (Rp)</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Status Alert</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Keputusan Akhir</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Ditunda Hingga</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-hairline">
                            @forelse ($tunggakanRows as $baris)
                                <tr class="transition-colors hover:bg-surface-2/40">
                                    <td class="px-4 py-3 text-sm font-medium text-ink">{{ $baris['nasabah'] }}</td>
                                    <td class="px-4 py-3 text-sm text-body">{{ $baris['produk'] }}</td>
                                    <td class="px-4 py-3 tabular-nums text-center text-sm text-ink">{{ $baris['tunggakan_hari'] }}</td>
                                    <td class="px-4 py-3 tabular-nums text-right text-sm text-ink">Rp {{ number_format($baris['tunggakan_rupiah'], 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 text-sm">
                                        @php
                                            $alertPill = match ($baris['status_alert']) {
                                                'Perlu Review' => 'bg-danger-soft text-danger-deep dark:bg-dark-danger-soft dark:text-dark-danger-text',
                                                'Peringatan' => 'bg-warning-soft text-warning-deep',
                                                default => 'bg-surface-2 text-mute',
                                            };
                                        @endphp
                                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $alertPill }}">{{ $baris['status_alert'] }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-body">{{ $baris['keputusan_akhir'] }}</td>
                                    <td class="px-4 py-3 tabular-nums text-sm text-body">{{ $baris['ditunda_hingga'] ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="px-4 py-10 text-center text-xs text-mute">Tidak ada nasabah menunggak yang cocok.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div data-test="kartu-tabel" class="divide-y divide-hairline md:hidden">
                    @forelse ($tunggakanRows as $baris)
                        <div class="p-4">
                            <div class="flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-sm font-medium text-ink">{{ $baris['nasabah'] }}</p>
                                    <p class="text-xs text-mute">{{ $baris['produk'] }}</p>
                                </div>
                                <span class="shrink-0 text-xs font-medium {{ $baris['status_alert'] === 'Perlu Review' ? 'text-danger dark:text-dark-danger-text' : 'text-ink' }}">{{ $baris['status_alert'] }}</span>
                            </div>
                            <div class="mt-2 grid grid-cols-2 gap-x-3 gap-y-1.5">
                                <div>
                                    <span class="block text-xs text-mute">Tunggakan (hari)</span>
                                    <span class="tabular-nums text-sm text-body">{{ $baris['tunggakan_hari'] }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs text-mute">Tunggakan (Rp)</span>
                                    <span class="tabular-nums text-sm text-body">Rp {{ number_format($baris['tunggakan_rupiah'], 0, ',', '.') }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs text-mute">Keputusan Akhir</span>
                                    <span class="text-sm text-body">{{ $baris['keputusan_akhir'] }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs text-mute">Ditunda Hingga</span>
                                    <span class="tabular-nums text-sm text-body">{{ $baris['ditunda_hingga'] ?? '-' }}</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="px-4 py-10 text-center text-xs text-mute">Tidak ada nasabah menunggak yang cocok.</div>
                    @endforelse
                </div>
            </div>
        @elseif ($seksi === 'serah')
            <div class="flex items-start gap-2.5 rounded-[12px] border border-hairline bg-surface-2/80 px-4 py-3 text-xs text-body">
                <svg class="mt-0.5 size-4 shrink-0 text-mute" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <p class="font-semibold text-ink">Definisi angka</p>
                    <p class="mt-0.5 text-mute leading-relaxed">Status serah terima: belum (masih berjalan) atau sudah diterima. Metode = cara paket diambil. Penerima = nama yang menandatangani serah terima. Tanggal = tanggal serah terima (kosong bila belum). Foto bukti hanya dapat dilihat oleh admin (D15). Posisi terkini, bukan periode.</p>
                </div>
            </div>

            <div class="grid gap-3.5 sm:grid-cols-2">
                <div class="rounded-[14px] border border-hairline bg-surface p-4 flex flex-col justify-between">
                    <p class="text-xs font-medium text-mute">Sudah Diterima</p>
                    <p class="mt-2 tabular-nums text-2xl font-semibold tracking-[-0.02em] text-ink">{{ collect($serahRows)->where('status_kunci', 'sudah_diterima')->count() }} paket</p>
                </div>
                <div class="rounded-[14px] border border-hairline bg-surface p-4 flex flex-col justify-between">
                    <p class="text-xs font-medium text-mute">Belum</p>
                    <p class="mt-2 tabular-nums text-2xl font-semibold tracking-[-0.02em] text-ink">{{ collect($serahRows)->where('status_kunci', 'belum')->count() }} paket</p>
                </div>
            </div>

            <div class="overflow-hidden rounded-[14px] border border-hairline bg-surface">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-hairline px-4 py-3.5 bg-surface">
                    <div class="flex items-center gap-2.5">
                        <h3 class="text-sm font-semibold text-ink">Detail Serah Terima</h3>
                        <span class="text-xs text-mute tabular-nums">{{ count($serahRows) }} kepesertaan</span>
                    </div>
                    <a href="{{ route('serah-terima.index') }}" wire:navigate class="text-xs font-medium text-primary hover:underline print:hidden">
                        Buka Serah Terima Paket &rarr;
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="hidden md:table w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-hairline bg-surface-2">
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Nasabah</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Produk</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Status</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Metode</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Penerima</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Tanggal</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Foto Bukti</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-hairline">
                            @forelse ($serahRows as $baris)
                                <tr class="transition-colors hover:bg-surface-2/40">
                                    <td class="px-4 py-3 text-sm font-medium text-ink">{{ $baris['nasabah'] }}</td>
                                    <td class="px-4 py-3 text-sm text-body">{{ $baris['produk'] }}</td>
                                    <td class="px-4 py-3 text-sm">
                                        @if ($baris['status_kunci'] === 'sudah_diterima')
                                            <span class="inline-flex items-center rounded-full bg-primary-soft px-2.5 py-0.5 text-xs font-medium text-on-primary-soft">{{ $baris['status'] }}</span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-surface-2 px-2.5 py-0.5 text-xs font-medium text-mute">{{ $baris['status'] }}</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-sm text-body">{{ $baris['metode'] }}</td>
                                    <td class="px-4 py-3 text-sm text-ink">{{ $baris['penerima'] }}</td>
                                    <td class="px-4 py-3 tabular-nums text-sm text-ink whitespace-nowrap">{{ $baris['tanggal'] ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm">
                                        @if ($baris['foto'] !== null)
                                            <a href="{{ $baris['foto'] }}" target="_blank" rel="noopener noreferrer" class="font-medium text-primary underline-offset-2 hover:underline">Lihat</a>
                                        @else
                                            <span class="text-mute">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="px-4 py-10 text-center text-xs text-mute">Belum ada kepesertaan paket yang cocok.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div data-test="kartu-tabel" class="divide-y divide-hairline md:hidden">
                    @forelse ($serahRows as $baris)
                        <div class="p-4">
                            <div class="flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-sm font-medium text-ink">{{ $baris['nasabah'] }}</p>
                                    <p class="text-xs text-mute">{{ $baris['produk'] }}</p>
                                </div>
                                <span class="shrink-0 text-xs font-medium {{ $baris['status_kunci'] === 'sudah_diterima' ? 'text-ink' : 'text-mute' }}">{{ $baris['status'] }}</span>
                            </div>
                            <div class="mt-2 grid grid-cols-2 gap-x-3 gap-y-1.5">
                                <div>
                                    <span class="block text-xs text-mute">Metode</span>
                                    <span class="text-sm text-body">{{ $baris['metode'] }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs text-mute">Penerima</span>
                                    <span class="text-sm text-body">{{ $baris['penerima'] }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs text-mute">Tanggal</span>
                                    <span class="tabular-nums text-sm text-body">{{ $baris['tanggal'] ?? '-' }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs text-mute">Foto Bukti</span>
                                    <span class="text-sm text-body">
                                        @if ($baris['foto'] !== null)
                                            <a href="{{ $baris['foto'] }}" target="_blank" rel="noopener noreferrer" class="min-h-11 inline-flex items-center font-medium text-primary underline-offset-2 hover:underline">Lihat</a>
                                        @else
                                            <span class="text-mute">-</span>
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="px-4 py-10 text-center text-xs text-mute">Belum ada kepesertaan paket yang cocok.</div>
                    @endforelse
                </div>
            </div>
        @elseif ($seksi === 'absensi')
            <div class="flex items-start gap-2.5 rounded-[12px] border border-hairline bg-surface-2/80 px-4 py-3 text-xs text-body">
                <svg class="mt-0.5 size-4 shrink-0 text-mute" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <p class="font-semibold text-ink">Definisi angka</p>
                    <p class="mt-0.5 text-mute leading-relaxed">Hadir = jumlah hari absensi kolektor tercatat (satu baris per tanggal per kolektor) pada periode berjalan. Izin Disetujui dan Izin Pending dihitung dari izin yang tanggalnya tumpang tindih dengan periode. Jam Masuk dan Jam Keluar berasal dari absensi harian kolektor.</p>
                </div>
            </div>

            <div class="grid gap-3.5 sm:grid-cols-3">
                <div class="rounded-[14px] border border-hairline bg-surface p-4 flex flex-col justify-between">
                    <p class="text-xs font-medium text-mute">Hadir</p>
                    <p class="mt-2 tabular-nums text-2xl font-semibold tracking-[-0.02em] text-ink">{{ $absensiRekap['hadir'] }}</p>
                </div>
                <div class="rounded-[14px] border border-hairline bg-surface p-4 flex flex-col justify-between">
                    <p class="text-xs font-medium text-mute">Izin Disetujui</p>
                    <p class="mt-2 tabular-nums text-2xl font-semibold tracking-[-0.02em] text-ink">{{ $absensiRekap['izinDisetujui'] }}</p>
                </div>
                <div class="rounded-[14px] border border-hairline bg-surface p-4 flex flex-col justify-between">
                    <p class="text-xs font-medium text-mute">Izin Pending</p>
                    <p class="mt-2 tabular-nums text-2xl font-semibold tracking-[-0.02em] text-ink">{{ $absensiRekap['izinPending'] }}</p>
                </div>
            </div>

            <div class="overflow-hidden rounded-[14px] border border-hairline bg-surface">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-hairline px-4 py-3.5 bg-surface">
                    <div class="flex items-center gap-2.5">
                        <h3 class="text-sm font-semibold text-ink">Absensi Kolektor</h3>
                        <span class="text-xs text-mute tabular-nums">{{ count($absensiRows) }} entri</span>
                    </div>
                    <a href="{{ route('admin.monitoring-absensi.index') }}" wire:navigate class="text-xs font-medium text-primary hover:underline print:hidden">
                        Buka Monitoring Absensi &rarr;
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="hidden md:table w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-hairline bg-surface-2">
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Tanggal</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Kolektor</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Jam Masuk</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Jam Keluar</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-hairline">
                            @forelse ($absensiRows as $baris)
                                <tr class="transition-colors hover:bg-surface-2/40">
                                    <td class="px-4 py-3 tabular-nums text-sm text-ink whitespace-nowrap">{{ $baris['tanggal'] }}</td>
                                    <td class="px-4 py-3 text-sm font-medium text-ink">{{ $baris['kolektor'] }}</td>
                                    <td class="px-4 py-3 tabular-nums text-sm text-ink">{{ $baris['jam_masuk'] }}</td>
                                    <td class="px-4 py-3 tabular-nums text-sm {{ $baris['jam_keluar'] !== null ? 'text-ink' : 'text-danger dark:text-dark-danger-text' }}">{{ $baris['jam_keluar'] ?? 'Belum keluar' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-4 py-10 text-center text-xs text-mute">Belum ada absensi pada periode ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div data-test="kartu-tabel" class="divide-y divide-hairline md:hidden">
                    @forelse ($absensiRows as $baris)
                        <div class="p-4">
                            <p class="text-sm font-medium text-ink">{{ $baris['kolektor'] }}</p>
                            <p class="text-xs text-mute tabular-nums">{{ $baris['tanggal'] }}</p>
                            <div class="mt-2 grid grid-cols-2 gap-x-3 gap-y-1.5">
                                <div>
                                    <span class="block text-xs text-mute">Jam Masuk</span>
                                    <span class="tabular-nums text-sm text-body">{{ $baris['jam_masuk'] }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs text-mute">Jam Keluar</span>
                                    <span class="tabular-nums text-sm {{ $baris['jam_keluar'] !== null ? 'text-ink' : 'text-danger dark:text-dark-danger-text' }}">{{ $baris['jam_keluar'] ?? 'Belum keluar' }}</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="px-4 py-10 text-center text-xs text-mute">Belum ada absensi pada periode ini.</div>
                    @endforelse
                </div>
            </div>

            <div class="overflow-hidden rounded-[14px] border border-hairline bg-surface">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-hairline px-4 py-3.5 bg-surface">
                    <h3 class="text-sm font-semibold text-ink">Izin Kolektor</h3>
                    <span class="text-xs text-mute tabular-nums">{{ count($izinRows) }} pengajuan</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="hidden md:table w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-hairline bg-surface-2">
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Kolektor</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Dari</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Sampai</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Alasan</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Status</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Diproses Oleh</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Catatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-hairline">
                            @forelse ($izinRows as $baris)
                                <tr class="transition-colors hover:bg-surface-2/40">
                                    <td class="px-4 py-3 text-sm font-medium text-ink">{{ $baris['kolektor'] }}</td>
                                    <td class="px-4 py-3 tabular-nums text-sm text-body whitespace-nowrap">{{ $baris['dari'] }}</td>
                                    <td class="px-4 py-3 tabular-nums text-sm text-body whitespace-nowrap">{{ $baris['sampai'] }}</td>
                                    <td class="px-4 py-3 text-sm text-body">{{ $baris['alasan'] }}</td>
                                    <td class="px-4 py-3 text-sm">
                                        @php
                                            $izinPill = match ($baris['status']) {
                                                'Disetujui' => 'bg-primary-soft text-on-primary-soft',
                                                'Ditolak' => 'bg-danger-soft text-danger-deep dark:bg-dark-danger-soft dark:text-dark-danger-text',
                                                default => 'bg-warning-soft text-warning-deep',
                                            };
                                        @endphp
                                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $izinPill }}">{{ $baris['status'] }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-body">{{ $baris['pemroses'] }}</td>
                                    <td class="px-4 py-3 text-sm text-mute">{{ $baris['catatan'] ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="px-4 py-10 text-center text-xs text-mute">Tidak ada izin pada periode ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div data-test="kartu-tabel" class="divide-y divide-hairline md:hidden">
                    @forelse ($izinRows as $baris)
                        <div class="p-4">
                            <div class="flex items-center justify-between gap-3">
                                <p class="text-sm font-medium text-ink">{{ $baris['kolektor'] }}</p>
                                <span class="shrink-0 text-xs font-medium {{ $baris['status'] === 'Ditolak' ? 'text-danger dark:text-dark-danger-text' : 'text-ink' }}">{{ $baris['status'] }}</span>
                            </div>
                            <div class="mt-2 grid grid-cols-2 gap-x-3 gap-y-1.5">
                                <div>
                                    <span class="block text-xs text-mute">Dari</span>
                                    <span class="tabular-nums text-sm text-body">{{ $baris['dari'] }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs text-mute">Sampai</span>
                                    <span class="tabular-nums text-sm text-body">{{ $baris['sampai'] }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs text-mute">Alasan</span>
                                    <span class="text-sm text-body">{{ $baris['alasan'] }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs text-mute">Diproses Oleh</span>
                                    <span class="text-sm text-body">{{ $baris['pemroses'] }}</span>
                                </div>
                                <div class="col-span-2">
                                    <span class="block text-xs text-mute">Catatan</span>
                                    <span class="text-sm text-body">{{ $baris['catatan'] ?? '-' }}</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="px-4 py-10 text-center text-xs text-mute">Tidak ada izin pada periode ini.</div>
                    @endforelse
                </div>
            </div>
        @elseif ($seksi === 'nasabah')
            <div class="flex items-start gap-2.5 rounded-[12px] border border-hairline bg-surface-2/80 px-4 py-3 text-xs text-body">
                <svg class="mt-0.5 size-4 shrink-0 text-mute" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <p class="font-semibold text-ink">Definisi angka</p>
                    <p class="mt-0.5 text-mute leading-relaxed">Status = status pendaftaran nasabah pada posisi terkini (tanpa filter periode). Mode Akses = Digital atau Offline sesuai akun nasabah. Kolektor = penanggung jawab aktif dari nasabah tersebut; tanda &minus; berarti belum ditangani kolektor mana pun. Rekap Terakhir Dicetak = tanggal terakhir tombol Cetak Rekap ditekan untuk nasabah tersebut (Belum pernah = belum pernah dicetak); baris diurutkan dari yang paling lama agar siklus cetak nasabah offline mudah dipantau. Kolom ini murni informasi, tanpa ambang angka.</p>
                </div>
            </div>

            <div class="grid gap-3.5 sm:grid-cols-3 lg:grid-cols-5">
                <div class="rounded-[14px] border border-hairline bg-surface p-4 flex flex-col justify-between">
                    <p class="text-xs font-medium text-mute">Aktif</p>
                    <p class="mt-2 tabular-nums text-2xl font-semibold tracking-[-0.02em] text-ink">{{ $nasabahRekap['aktif'] }}</p>
                </div>
                <div class="rounded-[14px] border border-hairline bg-surface p-4 flex flex-col justify-between">
                    <p class="text-xs font-medium text-mute">Pending Verifikasi</p>
                    <p class="mt-2 tabular-nums text-2xl font-semibold tracking-[-0.02em] text-ink">{{ $nasabahRekap['pending'] }}</p>
                </div>
                <div class="rounded-[14px] border border-hairline bg-surface p-4 flex flex-col justify-between">
                    <p class="text-xs font-medium text-mute">Ditolak</p>
                    <p class="mt-2 tabular-nums text-2xl font-semibold tracking-[-0.02em] text-ink">{{ $nasabahRekap['ditolak'] }}</p>
                </div>
                <div class="rounded-[14px] border border-hairline bg-surface p-4 flex flex-col justify-between">
                    <p class="text-xs font-medium text-mute">Digital</p>
                    <p class="mt-2 tabular-nums text-2xl font-semibold tracking-[-0.02em] text-ink">{{ $nasabahRekap['digital'] }}</p>
                </div>
                <div class="rounded-[14px] border border-hairline bg-surface p-4 flex flex-col justify-between">
                    <p class="text-xs font-medium text-mute">Offline</p>
                    <p class="mt-2 tabular-nums text-2xl font-semibold tracking-[-0.02em] text-ink">{{ $nasabahRekap['offline'] }}</p>
                </div>
            </div>

            <div class="overflow-hidden rounded-[14px] border border-hairline bg-surface">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-hairline px-4 py-3.5 bg-surface">
                    <div class="flex items-center gap-2.5">
                        <h3 class="text-sm font-semibold text-ink">Daftar Nasabah</h3>
                        <span class="text-xs text-mute tabular-nums">{{ count($nasabahRows) }} nasabah</span>
                    </div>
                    <a href="{{ route('admin.nasabah.index') }}" wire:navigate class="text-xs font-medium text-primary hover:underline print:hidden">
                        Manajemen Nasabah &rarr;
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="hidden md:table w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-hairline bg-surface-2">
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Nama</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">No HP</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Status Pendaftaran</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Mode Akses</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Kolektor</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Rekap Terakhir Dicetak</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute text-right print:hidden">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-hairline">
                            @forelse ($nasabahRows as $baris)
                                <tr class="transition-colors hover:bg-surface-2/40">
                                    <td class="px-4 py-3 text-sm font-medium text-ink">
                                        <a href="{{ route('admin.nasabah.detail', $baris['id']) }}" wire:navigate class="hover:text-primary hover:underline">
                                            {{ $baris['nama'] }}
                                        </a>
                                    </td>
                                    <td class="px-4 py-3 tabular-nums text-sm text-body">{{ $baris['no_hp'] }}</td>
                                    <td class="px-4 py-3 text-sm">
                                        @php
                                            $pendaftaranPill = match ($baris['status_pendaftaran']) {
                                                'Aktif' => 'bg-primary-soft text-on-primary-soft',
                                                'Pending Verifikasi' => 'bg-warning-soft text-warning-deep',
                                                'Ditolak' => 'bg-danger-soft text-danger-deep dark:bg-dark-danger-soft dark:text-dark-danger-text',
                                                default => 'bg-surface-2 text-mute',
                                            };
                                        @endphp
                                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $pendaftaranPill }}">{{ $baris['status_pendaftaran'] }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-sm">
                                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $baris['mode_akses'] === 'Digital' ? 'bg-info-soft text-info dark:bg-dark-info-soft dark:text-dark-info-text' : 'bg-surface-2 text-mute' }}">
                                            {{ $baris['mode_akses'] }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-body">{{ $baris['kolektor'] }}</td>
                                    <td class="px-4 py-3 tabular-nums text-sm text-body">{{ $baris['rekap_terakhir_dicetak'] }}</td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap print:hidden">
                                        <div class="inline-flex items-center justify-end gap-1.5">
                                            <button
                                                type="button"
                                                wire:click="bukaMutasi({{ $baris['id'] }})"
                                                class="h-[30px] rounded-[8px] border border-hairline bg-surface px-2.5 text-xs font-medium text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors cursor-pointer"
                                            >
                                                Mutasi
                                            </button>
                                            <a
                                                href="{{ route('rekap.nasabah', $baris['id']) }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="h-[30px] inline-flex items-center rounded-[8px] border border-hairline bg-surface px-2.5 text-xs font-medium text-body hover:border-hairline-strong hover:bg-surface-2 hover:text-ink transition-colors"
                                            >
                                                Rekap
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="px-4 py-10 text-center text-xs text-mute">Belum ada nasabah terdaftar yang cocok.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div data-test="kartu-tabel" class="divide-y divide-hairline md:hidden">
                    @forelse ($nasabahRows as $baris)
                        <div class="p-4 space-y-2.5">
                            <div class="flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <a href="{{ route('admin.nasabah.detail', $baris['id']) }}" wire:navigate class="text-sm font-medium text-ink hover:text-primary hover:underline">
                                        {{ $baris['nama'] }}
                                    </a>
                                    <p class="text-xs text-mute tabular-nums">{{ $baris['no_hp'] }}</p>
                                </div>
                                <span class="shrink-0 text-xs font-medium {{ in_array($baris['status_pendaftaran'], ['Ditolak'], true) ? 'text-danger dark:text-dark-danger-text' : 'text-ink' }}">{{ $baris['status_pendaftaran'] }}</span>
                            </div>
                            <div class="grid grid-cols-2 gap-x-3 gap-y-1.5">
                                <div>
                                    <span class="block text-xs text-mute">Mode Akses</span>
                                    <span class="text-sm text-body">{{ $baris['mode_akses'] }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs text-mute">Kolektor</span>
                                    <span class="text-sm text-body">{{ $baris['kolektor'] }}</span>
                                </div>
                                <div class="col-span-2">
                                    <span class="block text-xs text-mute">Rekap Dicetak</span>
                                    <span class="tabular-nums text-sm text-body">{{ $baris['rekap_terakhir_dicetak'] }}</span>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-2 pt-1 print:hidden">
                                <button
                                    type="button"
                                    wire:click="bukaMutasi({{ $baris['id'] }})"
                                    class="min-h-11 inline-flex items-center justify-center rounded-[10px] border border-hairline bg-surface px-3 text-xs font-semibold text-ink hover:bg-surface-2 cursor-pointer"
                                >
                                    Lihat Mutasi
                                </button>
                                <a
                                    href="{{ route('rekap.nasabah', $baris['id']) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="min-h-11 inline-flex items-center justify-center rounded-[10px] border border-hairline bg-surface px-3 text-xs font-semibold text-ink hover:bg-surface-2"
                                >
                                    Cetak Rekap
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="px-4 py-10 text-center text-xs text-mute">Belum ada nasabah terdaftar yang cocok.</div>
                    @endforelse
                </div>
            </div>
        @elseif ($seksi === 'paket')
            <div class="flex items-start gap-2.5 rounded-[12px] border border-hairline bg-surface-2/80 px-4 py-3 text-xs text-body">
                <svg class="mt-0.5 size-4 shrink-0 text-mute" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <p class="font-semibold text-ink">Definisi angka</p>
                    <p class="mt-0.5 text-mute leading-relaxed">Peserta Aktif = kepesertaan tanpa keputusan akhir dan belum diserahkan. Total Terkumpul = jumlah total aktual terkumpul seluruh peserta aktif. Total Tunggakan = jumlah tunggakan seluruh peserta aktif.</p>
                </div>
            </div>

            <div class="overflow-hidden rounded-[14px] border border-hairline bg-surface">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-hairline px-4 py-3.5 bg-surface">
                    <div class="flex items-center gap-2.5">
                        <h3 class="text-sm font-semibold text-ink">Rekap Per Paket</h3>
                        <span class="text-xs text-mute tabular-nums">{{ count($paketRows) }} produk paket</span>
                    </div>
                    <a href="{{ route('admin.produk.index') }}" wire:navigate class="text-xs font-medium text-primary hover:underline print:hidden">
                        Kelola Produk Tabungan &rarr;
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="hidden md:table w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-hairline bg-surface-2">
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Paket</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute text-center">Peserta Aktif</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute text-right">Total Terkumpul</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute text-right">Total Tunggakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-hairline">
                            @forelse ($paketRows as $baris)
                                <tr class="transition-colors hover:bg-surface-2/40">
                                    <td class="px-4 py-3 text-sm font-medium text-ink">{{ $baris['produk'] }}</td>
                                    <td class="px-4 py-3 tabular-nums text-center text-sm text-ink">{{ $baris['peserta_aktif'] }}</td>
                                    <td class="px-4 py-3 tabular-nums text-right text-sm text-ink">Rp {{ number_format($baris['total_terkumpul'], 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 tabular-nums text-right text-sm {{ $baris['total_tunggakan'] > 0 ? 'text-danger dark:text-dark-danger-text font-medium' : 'text-ink' }}">Rp {{ number_format($baris['total_tunggakan'], 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-4 py-10 text-center text-xs text-mute">Belum ada produk paket yang cocok.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div data-test="kartu-tabel" class="divide-y divide-hairline md:hidden">
                    @forelse ($paketRows as $baris)
                        <div class="p-4">
                            <p class="text-sm font-medium text-ink">{{ $baris['produk'] }}</p>
                            <div class="mt-2 grid grid-cols-2 gap-x-3 gap-y-1.5">
                                <div>
                                    <span class="block text-xs text-mute">Peserta Aktif</span>
                                    <span class="tabular-nums text-sm text-body">{{ $baris['peserta_aktif'] }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs text-mute">Total Terkumpul</span>
                                    <span class="tabular-nums text-sm text-body">Rp {{ number_format($baris['total_terkumpul'], 0, ',', '.') }}</span>
                                </div>
                                <div class="col-span-2">
                                    <span class="block text-xs text-mute">Total Tunggakan</span>
                                    <span class="tabular-nums text-sm {{ $baris['total_tunggakan'] > 0 ? 'text-danger dark:text-dark-danger-text font-medium' : 'text-ink' }}">Rp {{ number_format($baris['total_tunggakan'], 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="px-4 py-10 text-center text-xs text-mute">Belum ada produk paket yang cocok.</div>
                    @endforelse
                </div>
            </div>
        @else
            <div class="flex items-start gap-2.5 rounded-[12px] border border-hairline bg-surface-2/80 px-4 py-3 text-xs text-body">
                <svg class="mt-0.5 size-4 shrink-0 text-mute" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <p class="font-semibold text-ink">Definisi angka</p>
                    <p class="mt-0.5 text-mute leading-relaxed">Total Kebutuhan = Peserta Aktif x jumlah per orang (teks bebas pada isi paket). Estimasi Biaya = harga per item x Peserta Aktif, hanya untuk item yang punya harga (tanda - berarti tanpa harga). Angka harga hanya tersedia di laporan admin ini (keputusan D15).</p>
                </div>
            </div>

            <div class="overflow-hidden rounded-[14px] border border-hairline bg-surface">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-hairline px-4 py-3.5 bg-surface">
                    <div class="flex items-center gap-2.5">
                        <h3 class="text-sm font-semibold text-ink">Kebutuhan Barang Pengadaan</h3>
                        <span class="text-xs text-mute tabular-nums">{{ count($barangRows) }} item</span>
                    </div>
                    <a href="{{ route('admin.produk.index') }}" wire:navigate class="text-xs font-medium text-primary hover:underline print:hidden">
                        Atur Isi Paket &rarr;
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="hidden md:table w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-hairline bg-surface-2">
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Paket</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Item</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Jumlah per Orang</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute text-center">Peserta Aktif</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute">Total Kebutuhan</th>
                                <th class="px-4 py-3 font-mono text-xs uppercase tracking-wider text-mute text-right">Estimasi Biaya</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-hairline">
                            @forelse ($barangRows as $baris)
                                <tr class="transition-colors hover:bg-surface-2/40">
                                    <td class="px-4 py-3 text-sm font-medium text-ink">{{ $baris['produk'] }}</td>
                                    <td class="px-4 py-3 text-sm text-ink">{{ $baris['item'] }}</td>
                                    <td class="px-4 py-3 tabular-nums text-sm text-body">{{ $baris['jumlah'] }}</td>
                                    <td class="px-4 py-3 tabular-nums text-center text-sm text-ink">{{ $baris['peserta'] }}</td>
                                    <td class="px-4 py-3 tabular-nums text-sm text-ink">
                                        @if ($baris['total'] !== null)
                                            {{ $baris['total'] }}
                                        @else
                                            {{ $baris['peserta'] }} peserta × {{ $baris['jumlah'] }}
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 tabular-nums text-right text-sm {{ $baris['estimasi'] !== null ? 'text-ink' : 'text-mute' }}">
                                        {{ $baris['estimasi'] !== null ? 'Rp ' . number_format($baris['estimasi'], 0, ',', '.') : '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-4 py-10 text-center text-xs text-mute">Belum ada isi paket yang cocok.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div data-test="kartu-tabel" class="divide-y divide-hairline md:hidden">
                    @forelse ($barangRows as $baris)
                        <div class="p-4">
                            <p class="text-sm font-medium text-ink">{{ $baris['produk'] }}</p>
                            <p class="text-xs text-mute">{{ $baris['item'] }}</p>
                            <div class="mt-2 grid grid-cols-2 gap-x-3 gap-y-1.5">
                                <div>
                                    <span class="block text-xs text-mute">Jumlah per Orang</span>
                                    <span class="tabular-nums text-sm text-body">{{ $baris['jumlah'] }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs text-mute">Peserta Aktif</span>
                                    <span class="tabular-nums text-sm text-body">{{ $baris['peserta'] }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs text-mute">Total Kebutuhan</span>
                                    <span class="tabular-nums text-sm text-body">
                                        @if ($baris['total'] !== null)
                                            {{ $baris['total'] }}
                                        @else
                                            {{ $baris['peserta'] }} peserta × {{ $baris['jumlah'] }}
                                        @endif
                                    </span>
                                </div>
                                <div>
                                    <span class="block text-xs text-mute">Estimasi Biaya</span>
                                    <span class="tabular-nums text-sm {{ $baris['estimasi'] !== null ? 'text-ink' : 'text-mute' }}">
                                        {{ $baris['estimasi'] !== null ? 'Rp ' . number_format($baris['estimasi'], 0, ',', '.') : '-' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="px-4 py-10 text-center text-xs text-mute">Belum ada isi paket yang cocok.</div>
                    @endforelse
                </div>
            </div>
        @endif
    </div>
</div>
