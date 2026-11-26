<x-layouts::admin title="Hub Persetujuan">
    @php
        $daftarAntrean = [
            ['kode' => 'penarikan', 'label' => 'Penarikan Menunggu', 'ket' => 'Permintaan penarikan saldo menunggu persetujuan admin', 'url' => route('admin.penarikan.index'), 'ikon' => 'cash'],
            ['kode' => 'tinjauan', 'label' => 'Penarikan Offline Belum Ditinjau', 'ket' => 'Penarikan tunai langsung kolektor menunggu tinjauan pasca-fakta', 'url' => route('admin.tinjauan-penarikan-offline'), 'ikon' => 'shield'],
            ['kode' => 'setoran_kantor', 'label' => 'Setoran Kantor', 'ket' => 'Setoran kas kolektor ke kantor menunggu rekonsiliasi', 'url' => route('admin.rekonsiliasi.index'), 'ikon' => 'scale'],
            ['kode' => 'verifikasi', 'label' => 'Verifikasi Nasabah Baru', 'ket' => 'Pendaftaran nasabah dari kolektor menunggu aktivasi', 'url' => route('admin.verifikasi.index'), 'ikon' => 'check'],
            ['kode' => 'komplain', 'label' => 'Komplain Baru', 'ket' => 'Keluhan nasabah yang belum ditangani admin', 'url' => route('admin.komplain.index'), 'ikon' => 'chat'],
            ['kode' => 'izin', 'label' => 'Izin Kolektor', 'ket' => 'Pengajuan izin petugas menunggu keputusan', 'url' => route('admin.monitoring-absensi.index'), 'ikon' => 'cal'],
            ['kode' => 'bermasalah', 'label' => 'Nasabah Bermasalah', 'ket' => 'Kepesertaan paket dengan tunggakan perlu peninjauan', 'url' => route('admin.bermasalah.index'), 'ikon' => 'alert'],
        ];

        $totalMenunggu = array_sum($antrean);
        $kategoriAktif = collect($daftarAntrean)->filter(fn (array $item): bool => ($antrean[$item['kode']] ?? 0) > 0)->count();

        // Urutkan antrean yang memiliki item menunggu ke paling atas
        $kartuTerurut = collect($daftarAntrean)
            ->sortByDesc(fn (array $item): int => ($antrean[$item['kode']] ?? 0) > 0 ? (100000 + ($antrean[$item['kode']] ?? 0)) : 0)
            ->values();
    @endphp

    <div class="space-y-5">
        {{-- Header Halaman --}}
        <x-admin.page-header title="Hub Persetujuan" subtitle="Semua antrean yang menunggu tindakan Anda di satu tempat.">
            <x-slot:actions>
                <a href="{{ route('dashboard') }}" wire:navigate
                   class="inline-flex h-[38px] items-center justify-center gap-1.5 rounded-[10px] border border-hairline bg-surface px-3.5 text-xs font-semibold text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors">
                    &larr; Kembali ke Dashboard
                </a>
            </x-slot:actions>
        </x-admin.page-header>

        {{-- Ringkasan Status Antrean (Lebar Penuh, Tanpa Kartu Yatim) --}}
        <div class="rounded-[14px] border border-hairline bg-surface p-4 sm:px-5 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <div class="flex size-11 shrink-0 items-center justify-center rounded-[12px] {{ $totalMenunggu > 0 ? 'bg-warning-soft text-warning-deep' : 'bg-primary-soft text-on-primary-soft' }}">
                    @if($totalMenunggu > 0)
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    @else
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    @endif
                </div>
                <div>
                    <div class="flex items-baseline gap-2">
                        <span class="text-2xl font-semibold tracking-[-0.02em] tabular-nums {{ $totalMenunggu > 0 ? 'text-warning-deep' : 'text-ink' }}">
                            {{ number_format($totalMenunggu, 0, ',', '.') }}
                        </span>
                        <span class="text-sm font-medium text-ink">total item menunggu</span>
                    </div>
                    <p class="text-xs text-mute mt-0.5">
                        @if($totalMenunggu > 0)
                            Tersebar di {{ $kategoriAktif }} dari {{ count($daftarAntrean) }} kategori. Mulai dari antrean teratas.
                        @else
                            Semua antrean saat ini sudah bersih dan tertangani.
                        @endif
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2 text-xs">
                <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 font-medium {{ $totalMenunggu > 0 ? 'bg-warning-soft text-warning-deep' : 'bg-primary-soft text-on-primary-soft' }}">
                    {{ $totalMenunggu > 0 ? $kategoriAktif . ' kategori aktif' : 'Semua selesai' }}
                </span>
            </div>
        </div>

        {{-- Daftar Antrean Terstruktur (Terurut Prioritas, Tanpa Pemotongan Teks) --}}
        <div class="rounded-[14px] border border-hairline bg-surface overflow-hidden divide-y divide-hairline">
            @foreach ($kartuTerurut as $k)
                @php
                    $hitung = $antrean[$k['kode']] ?? 0;
                    $adaPending = $hitung > 0;
                @endphp
                <a href="{{ $k['url'] }}" wire:navigate data-test="kartu-antrean-{{ $k['kode'] }}"
                   class="group flex items-center justify-between gap-4 px-4 py-4 sm:px-5 hover:bg-surface-2/60 transition-colors focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-primary {{ $adaPending ? '' : 'opacity-80 hover:opacity-100' }}">
                    <div class="flex items-start sm:items-center gap-3.5 min-w-0 flex-1">
                        <div class="flex size-10 shrink-0 items-center justify-center rounded-[10px] {{ $adaPending ? 'bg-warning-soft text-warning-deep' : 'bg-surface-2 text-mute border border-hairline' }}">
                            @if($k['ikon'] === 'cash')
                                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                    <rect x="2" y="6" width="20" height="12" rx="2" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                            @elseif($k['ikon'] === 'check')
                                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            @elseif($k['ikon'] === 'scale')
                                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18M5 7h14M5 7l-3 7a4 4 0 006 0zM19 7l-3 7a4 4 0 006 0z" />
                                </svg>
                            @elseif($k['ikon'] === 'chat')
                                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a8 8 0 01-11.5 7.2L3 21l1.8-6A8 8 0 1121 12z" />
                                </svg>
                            @elseif($k['ikon'] === 'cal')
                                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                    <rect x="3" y="5" width="18" height="16" rx="2" /><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M8 3v4M16 3v4" />
                                </svg>
                            @elseif($k['ikon'] === 'alert')
                                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                </svg>
                            @elseif($k['ikon'] === 'shield')
                                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                                </svg>
                            @endif
                        </div>

                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold text-ink group-hover:text-primary transition-colors">
                                {{ $k['label'] }}
                            </p>
                            <p class="text-xs text-mute mt-0.5 leading-relaxed">
                                {{ $k['ket'] }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 shrink-0">
                        <span class="inline-flex min-w-[2.25rem] items-center justify-center rounded-full px-2.5 py-1 text-sm font-semibold tabular-nums {{ $adaPending ? 'bg-warning-soft text-warning-deep' : 'bg-surface-2 text-mute' }}"
                              data-test="hitung-{{ $k['kode'] }}">
                            {{ $hitung }}
                        </span>
                        <span class="hidden sm:inline-flex items-center gap-1 text-xs font-medium {{ $adaPending ? 'text-ink' : 'text-mute' }}">
                            <span>{{ $adaPending ? 'Tinjau' : 'Buka' }}</span>
                            <svg class="size-4 text-mute group-hover:text-ink group-hover:translate-x-0.5 transition-all" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                            </svg>
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</x-layouts::admin>
