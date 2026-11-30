<div class="space-y-5">
    {{-- Header Top-Level Tab (konsisten dengan Nasabah Binaan Kolektor) --}}
    <div>
        <h1 class="text-2xl font-semibold tracking-tight text-ink">Paket Tabungan</h1>
        <p class="mt-0.5 text-xs text-mute">Pantau perkembangan kepesertaan paket tabungan Anda.</p>
    </div>

    {{-- Pesan sistem --}}
    @if (session('success'))
        <div class="flex items-start gap-2 rounded-2xl bg-primary-soft p-3 text-xs text-on-primary-soft">
            <flux:icon.check-circle class="mt-0.5 size-4 shrink-0" aria-hidden="true" />
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="flex items-start gap-2 rounded-2xl bg-danger-soft p-3 text-xs text-danger-deep dark:bg-dark-danger-soft dark:text-dark-danger-text">
            <flux:icon.exclamation-triangle class="mt-0.5 size-4 shrink-0" aria-hidden="true" />
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- Daftar kartu paket --}}
    <div class="space-y-4">
        @forelse($kepesertaan as $item)
            @php
                $targetAkhir = $item->targetKepesertaan();
                $persentase = $targetAkhir ? min(100, (int) round(($item->total_aktual_terkumpul / $targetAkhir) * 100)) : 0;
                $alertStatus = $item->status_alert ?? 'normal';
                $sisaTerkumpul = $targetAkhir ? max(0, $targetAkhir - $item->total_aktual_terkumpul) : null;
                $isSudahDiterima = $item->status_serah_terima === 'sudah_diterima';

                $infoPencairan = $pencairan[(int) $item->id] ?? null;
                $bolehCair = $infoPencairan['boleh'] ?? false;
                $kodeCair = $isSudahDiterima ? 'sudah_diterima' : ($bolehCair ? 'boleh' : ($infoPencairan['kode'] ?? 'belum_waktunya'));
                $teksCair = $isSudahDiterima ? 'Sudah Diterima' : ($bolehCair ? 'Sudah Bisa Dicairkan' : 'Sedang Menabung');

                $progresPerKepesertaan = collect($progres)->keyBy('kepesertaan_id');
                $progresMilik = $progresPerKepesertaan->get((int) $item->id);

                $bolehPilihMetode = ($pencairan[(int) $item->id]['boleh'] ?? false) && !$isSudahDiterima;

                $tahapList = ['Menabung', 'Boleh Cair', 'Pengambilan', 'Diterima'];
                $saatIniTahap = match (true) {
                    $isSudahDiterima => 3,
                    !empty($item->metode_pengambilan) => 2,
                    $bolehCair => 1,
                    default => 0,
                };
            @endphp
            <article
                class="rounded-[20px] border border-hairline bg-white p-5 shadow-xs dark:bg-surface"
                data-test="kartu-progres-paket"
                x-data="{ buka: {{ $bolehPilihMetode ? 'true' : 'false' }} }"
            >
                {{-- Ringkasan utama (selalu terlihat) --}}
                <div class="flex items-start gap-3.5">
                    <div class="shrink-0 pt-0.5">
                        <x-ui.progress-ring :persen="$persentase" :ukuran="72" :lebar="8" :label="'Capaian paket '.$persentase.' persen'" />
                    </div>
                    <div class="min-w-0 flex-1">
                        <h2 class="truncate text-base font-semibold leading-tight text-ink">{{ $item->produk->nama ?? '-' }}</h2>
                        <p class="mt-1 text-xs text-mute">
                            Terkumpul <span class="font-semibold text-ink"><x-ui.rupiah :nilai="$item->total_aktual_terkumpul" /></span>
                            @if ($targetAkhir)
                                dari <x-ui.rupiah :nilai="$targetAkhir" />
                            @endif
                        </p>
                        @if ($targetAkhir && $sisaTerkumpul > 0 && !$isSudahDiterima)
                            <p class="mt-0.5 text-xs font-semibold text-primary">
                                Tinggal <x-ui.rupiah :nilai="$sisaTerkumpul" /> lagi
                            </p>
                        @endif

                        <div class="mt-2 flex flex-wrap items-center gap-1.5">
                            <span class="rounded-full bg-tile-teal-bg px-2 py-0.5 text-xs font-semibold text-tile-teal-fg">
                                Paket
                            </span>
                            <x-ui.status-chip domain="pencairan" :status="$kodeCair" :teks="$teksCair" />
                            @if($alertStatus !== 'normal' && !$isSudahDiterima)
                                <x-ui.status-chip domain="alert_paket" status="{{ $alertStatus }}" />
                            @endif
                        </div>
                    </div>
                </div>

                <button
                    type="button"
                    class="mt-4 inline-flex min-h-11 w-full items-center justify-between rounded-xl border border-hairline bg-inset/40 px-3.5 text-xs font-medium text-ink transition hover:bg-inset focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                    @click="buka = !buka"
                    :aria-expanded="buka.toString()"
                    aria-controls="detail-paket-{{ $item->id }}"
                >
                    <span x-text="buka ? 'Sembunyikan detail paket' : 'Lihat detail paket'">Lihat detail paket</span>
                    <flux:icon.chevron-down class="size-4 text-mute transition-transform duration-200" ::class="buka ? 'rotate-180' : ''" aria-hidden="true" />
                </button>

                <div
                    id="detail-paket-{{ $item->id }}"
                    x-show="buka"
                    x-transition.opacity.duration.150ms
                    class="mt-3.5 space-y-3.5"
                >
                    {{-- Tahapan Paket --}}
                    <div class="rounded-xl bg-inset/50 px-3.5 py-3">
                        <p class="mb-2.5 text-xs font-medium text-mute">Tahapan paket</p>
                        <x-ui.stepper :tahap="$tahapList" :saat-ini="$saatIniTahap" />
                    </div>

                    {{-- Komitmen notice hanya untuk paket yang masih berjalan --}}
                    @if (!$isSudahDiterima && $item->keputusan_akhir === null)
                        <div class="flex items-start gap-2 rounded-xl bg-inset/50 px-3.5 py-3 text-xs text-body">
                            <flux:icon.information-circle class="mt-0.5 size-4 shrink-0 text-primary" aria-hidden="true" />
                            <div>
                                <p class="font-medium text-ink">Anda terikat komitmen paket ini.</p>
                                <p class="mt-0.5 text-mute">Pengambilan diproses setelah jatuh tempo.</p>
                            </div>
                        </div>
                    @endif

                    {{-- Tunggakan hanya jika ada masalah --}}
                    @if ($item->tunggakan > 0)
                        <div class="flex items-start gap-2 rounded-xl bg-danger-soft px-3.5 py-3 text-xs text-danger-deep dark:bg-dark-danger-soft dark:text-dark-danger-text">
                            <flux:icon.exclamation-triangle class="mt-0.5 size-4 shrink-0" aria-hidden="true" />
                            <span>Tunggakan setoran {{ (int) $item->tunggakan }} hari.</span>
                        </div>
                    @endif

                    {{-- Isi paket --}}
                    @if ($item->produk && $item->produk->isPaket() && ($item->produk->isi_paket || $item->produk->uang_tunai))
                        <div class="rounded-xl bg-inset/50 px-3.5 py-3 text-xs">
                            <div class="mb-2 flex items-center justify-between gap-3">
                                <span class="font-semibold text-ink">Isi paket</span>
                                @if ($progresMilik !== null && $progresMilik['persenKeseluruhan'] !== null && !$isSudahDiterima)
                                    <span class="text-xs font-normal text-mute">Pemenuhan {{ (int) round($progresMilik['persenKeseluruhan']) }}%</span>
                                @endif
                            </div>
                            <div class="divide-y divide-hairline">
                                @if ($progresMilik !== null && count($progresMilik['items']) > 0)
                                    @foreach ($progresMilik['items'] as $barang)
                                        <div class="flex items-center justify-between gap-3 py-1.5">
                                            <span class="truncate text-mute">{{ $barang['nama'] }}</span>
                                            <span class="shrink-0 font-semibold text-ink">&times; {{ $barang['jumlah'] }}</span>
                                        </div>
                                    @endforeach
                                @elseif ($item->produk->isi_paket)
                                    @foreach ($item->produk->isi_paket as $barang)
                                        <div class="flex items-center justify-between gap-3 py-1.5">
                                            <span class="truncate text-mute">{{ $barang['nama'] ?? '-' }}</span>
                                            <span class="shrink-0 font-semibold text-ink">&times; {{ $barang['jumlah'] ?? '-' }}</span>
                                        </div>
                                    @endforeach
                                @endif

                                @php
                                    $adaItemUangTunai = isset($progresMilik['items']) && collect($progresMilik['items'])->contains(fn($b) => stripos($b['nama'], 'uang tunai') !== false);
                                @endphp
                                @if ($item->produk->uang_tunai && !$adaItemUangTunai)
                                    <div class="flex items-center justify-between gap-3 py-1.5">
                                        <span class="text-mute">Bonus uang tunai</span>
                                        <span class="shrink-0 font-semibold text-primary">
                                            <x-ui.rupiah :nilai="$item->produk->uang_tunai" tanda="+" />
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    {{-- Metode pengambilan hanya saat boleh cair dan belum diterima --}}
                    @if ($bolehPilihMetode)
                        <div class="rounded-xl bg-inset/50 px-3.5 py-3">
                            <p class="text-xs font-semibold text-ink">Metode pengambilan</p>
                            <p class="mt-0.5 mb-2.5 text-xs text-mute">Pilih bagaimana Anda ingin menerima paket ini.</p>
                            <div class="space-y-2">
                                <button type="button" wire:click="pilihMetodePengambilan({{ $item->id }}, 'ambil_sendiri')"
                                    class="flex min-h-11 w-full items-center gap-3 rounded-2xl border p-3 text-left transition {{ $item->metode_pengambilan === 'ambil_sendiri' ? 'border-primary bg-primary-soft/30 text-ink' : 'border-hairline bg-white text-ink hover:bg-inset dark:bg-surface' }}">
                                    <span class="flex size-5 shrink-0 items-center justify-center rounded-full border-2 {{ $item->metode_pengambilan === 'ambil_sendiri' ? 'border-primary' : 'border-hairline-strong bg-white dark:bg-surface' }}">
                                        @if($item->metode_pengambilan === 'ambil_sendiri')
                                            <span class="size-2.5 rounded-full bg-primary"></span>
                                        @endif
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block text-xs font-semibold text-ink">Ambil sendiri di kantor</span>
                                        <span class="block text-xs text-mute">Ambil langsung ke kantor utama</span>
                                    </span>
                                </button>
                                <button type="button" wire:click="pilihMetodePengambilan({{ $item->id }}, 'diantar_kolektor')"
                                    class="flex min-h-11 w-full items-center gap-3 rounded-2xl border p-3 text-left transition {{ $item->metode_pengambilan === 'diantar_kolektor' ? 'border-primary bg-primary-soft/30 text-ink' : 'border-hairline bg-white text-ink hover:bg-inset dark:bg-surface' }}">
                                    <span class="flex size-5 shrink-0 items-center justify-center rounded-full border-2 {{ $item->metode_pengambilan === 'diantar_kolektor' ? 'border-primary' : 'border-hairline-strong bg-white dark:bg-surface' }}">
                                        @if($item->metode_pengambilan === 'diantar_kolektor')
                                            <span class="size-2.5 rounded-full bg-primary"></span>
                                        @endif
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block text-xs font-semibold text-ink">Diantar kolektor ke rumah</span>
                                        <span class="block text-xs text-mute">Diserahkan saat kunjungan kolektor</span>
                                    </span>
                                </button>
                            </div>
                        </div>
                    @endif

                    {{-- Rincian spesifikasi & jadwal --}}
                    <div class="rounded-xl bg-inset/50 px-3.5 py-3 text-xs">
                        <p class="mb-2 font-semibold text-ink">Rincian paket</p>
                        <div class="divide-y divide-hairline">
                            @if ($item->komitmen_disetujui_pada)
                                <div class="flex items-center justify-between gap-3 py-1.5">
                                    <span class="text-mute">Komitmen</span>
                                    <span class="text-right font-medium text-ink">
                                        {{ \Carbon\Carbon::parse($item->komitmen_disetujui_pada)->translatedFormat('d M Y') }}
                                        @if($item->komitmen_via)
                                            &middot; {{ ucfirst($item->komitmen_via) }}
                                        @endif
                                    </span>
                                </div>
                            @endif
                            @if ($item->produk && $item->produk->tanggal_boleh_cair)
                                <div class="flex items-center justify-between gap-3 py-1.5">
                                    <span class="text-mute">Tanggal boleh cair</span>
                                    <span class="text-right font-medium text-ink">
                                        {{ \Carbon\Carbon::parse($item->produk->tanggal_boleh_cair)->translatedFormat('d M Y') }}
                                    </span>
                                </div>
                            @endif
                            @if ($item->metode_pengambilan && !$bolehPilihMetode)
                                <div class="flex items-center justify-between gap-3 py-1.5">
                                    <span class="text-mute">Pengambilan</span>
                                    <span class="text-right font-medium text-ink">
                                        {{ $item->metode_pengambilan === 'ambil_sendiri' ? 'Ambil sendiri di kantor' : 'Diantar kolektor ke rumah' }}
                                    </span>
                                </div>
                            @endif
                            @if ($item->status_serah_terima)
                                <div class="flex items-center justify-between gap-3 py-1.5">
                                    <span class="text-mute">Serah terima</span>
                                    <span class="text-right font-medium text-ink">
                                        {{ $isSudahDiterima ? 'Sudah diterima' : 'Belum diterima' }}
                                    </span>
                                </div>
                            @endif
                            @if ($item->keputusan_akhir)
                                <div class="flex items-center justify-between gap-3 py-1.5">
                                    <span class="text-mute">Keputusan</span>
                                    <span class="text-right font-medium text-ink">
                                        {{ ucfirst(str_replace('_', ' ', $item->keputusan_akhir)) }}
                                    </span>
                                </div>
                            @endif
                            @if ($isSudahDiterima && $item->bukti_foto_url)
                                <div class="flex items-center justify-between gap-3 py-1.5">
                                    <span class="text-mute">Bukti penyerahan</span>
                                    <a href="{{ route('serah-terima.bukti', $item) }}"
                                       @click.prevent="$dispatch('buka-foto-bukti', { url: '{{ route('serah-terima.bukti', $item) }}', judul: 'Foto Bukti Serah Terima', keterangan: '{{ $item->produk?->nama }} · Diterima oleh {{ $item->diterima_oleh }}' })"
                                       class="inline-flex min-h-11 items-center gap-1.5 font-semibold text-primary hover:underline">
                                        <flux:icon.camera class="size-3.5" />
                                        <span>Lihat foto</span>
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Catatan admin --}}
                    @if ($item->catatan_admin)
                        <div class="rounded-xl bg-inset/50 px-3.5 py-3 text-xs text-mute">
                            <span class="font-medium text-ink">Catatan admin:</span> {{ $item->catatan_admin }}
                        </div>
                    @endif
                </div>
            </article>
        @empty
            <div class="rounded-[20px] border border-hairline bg-white px-5 py-10 text-center shadow-xs dark:bg-surface">
                <span class="mx-auto flex size-14 items-center justify-center rounded-full bg-inset text-mute" aria-hidden="true">
                    <flux:icon.gift class="size-6" />
                </span>
                <p class="mt-3 text-sm font-semibold text-ink">Belum ada paket tabungan</p>
                <p class="mt-1 text-xs text-mute">Pendaftaran paket dilakukan oleh admin atau kolektor Anda.</p>
            </div>
        @endforelse

        @if($kepesertaan->isNotEmpty())
            <div class="rounded-2xl border border-hairline bg-inset p-3.5 text-xs text-mute dark:bg-surface">
                Pendaftaran paket baru dilakukan oleh admin atau kolektor.
            </div>
        @endif
    </div>
</div>

