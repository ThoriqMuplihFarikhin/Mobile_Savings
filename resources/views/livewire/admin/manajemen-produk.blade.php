<div class="space-y-5" data-portal="admin">
    {{-- Header Halaman --}}
    <x-admin.page-header
        breadcrumb="Keuangan"
        title="Kelola Produk Tabungan"
        subtitle="Atur skema produk tabungan bebas maupun paket, periode, serta margin pengadaan."
    >
        <x-slot:actions>
            <a
                href="{{ route('serah-terima.index') }}"
                wire:navigate
                class="min-h-11 md:min-h-0 h-[38px] inline-flex items-center justify-center rounded-[10px] border border-hairline bg-surface px-3.5 text-xs font-semibold text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors"
            >
                Serah Terima Paket
            </a>
            <button
                type="button"
                wire:click="toggleForm"
                class="min-h-11 md:min-h-0 h-[38px] inline-flex items-center justify-center gap-1.5 rounded-[10px] bg-accent px-4 text-xs font-semibold text-accent-foreground hover:opacity-90 active:scale-[0.98] transition cursor-pointer"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.25" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                <span>Tambah Produk</span>
            </button>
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
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- Tabel & Kartu Produk Tabungan --}}
    <x-admin.table :count="$produk->count()" :total="$produk->total()" :pagination="$produk->links()">
        <x-slot:toolbar>
            <x-admin.toolbar>
                <div class="flex flex-wrap items-center justify-between gap-2 w-full">
                    <div>
                        <h2 class="text-sm font-semibold text-ink">Daftar Produk Tabungan</h2>
                        <p class="text-xs text-mute mt-0.5">Klik Edit pada baris produk untuk mengubah skema cicilan, barang, atau tarif komisi.</p>
                    </div>
                    <span class="text-xs text-mute tabular-nums">{{ number_format($produk->total(), 0, ',', '.') }} produk terdaftar</span>
                </div>
            </x-admin.toolbar>
        </x-slot:toolbar>

        <x-slot:head>
            <th class="px-4 py-2.5 text-xs font-medium">Nama Produk</th>
            <th class="px-4 py-2.5 text-xs font-medium">Tipe</th>
            <th class="px-4 py-2.5 text-xs font-medium">Komisi</th>
            <th class="px-4 py-2.5 text-right text-xs font-medium">Setoran / Hari</th>
            <th class="px-4 py-2.5 text-center text-xs font-medium">Status</th>
            <th class="px-4 py-2.5 text-right text-xs font-medium">Aksi</th>
        </x-slot:head>

        <x-slot:body>
            @forelse ($produk as $item)
                <tr wire:key="produk-row-{{ $item->id }}" class="hover:bg-surface-2/40 transition-colors">
                    <td class="px-4 py-3">
                        <div class="text-sm font-medium text-ink">{{ $item->nama }}</div>
                        @if ($item->isPaket())
                            <div class="mt-0.5 flex flex-wrap items-center gap-x-2 gap-y-0.5 text-xs text-mute tabular-nums">
                                <span>
                                    {{ $item->periode_mulai ? $item->periode_mulai->format('d/m/Y') : '-' }}
                                    &ndash;
                                    {{ $item->periode_selesai ? $item->periode_selesai->format('d/m/Y') : '-' }}
                                </span>
                                @if ($item->tanggal_boleh_cair)
                                    <span>&middot;</span>
                                    <span class="font-medium text-body">Cair {{ $item->tanggal_boleh_cair->format('d/m/Y') }}</span>
                                @endif
                            </div>
                        @elseif ($item->minimal_setor)
                            <div class="mt-0.5 text-xs text-mute tabular-nums">
                                Min. setor Rp {{ number_format((float) $item->minimal_setor, 0, ',', '.') }}
                            </div>
                        @endif
                    </td>

                    <td class="px-4 py-3 whitespace-nowrap">
                        <span @class([
                            'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium leading-4',
                            'bg-primary-soft text-on-primary-soft' => $item->isPaket(),
                            'bg-info-soft text-info' => !$item->isPaket(),
                        ])>
                            {{ $item->isPaket() ? 'Paket' : 'Bebas' }}
                        </span>
                    </td>

                    <td class="px-4 py-3 text-xs text-body whitespace-nowrap tabular-nums">
                        @if ($item->isPaket())
                            <span class="text-mute">Tanpa komisi</span>
                        @else
                            <span class="font-medium text-ink">{{ rtrim(rtrim(number_format((float) $item->persen_komisi, 2, ',', '.'), '0'), ',') }}%</span>
                        @endif
                    </td>

                    <td class="px-4 py-3 text-right text-sm font-semibold tabular-nums text-ink whitespace-nowrap">
                        {{ $item->harga_per_hari ? 'Rp ' . number_format((float) $item->harga_per_hari, 0, ',', '.') : '-' }}
                    </td>

                    <td class="px-4 py-3 text-center whitespace-nowrap">
                        <x-admin.status-chip domain="produk" :status="$item->status" />
                    </td>

                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <div class="inline-flex items-center justify-end gap-1.5">
                            <button
                                type="button"
                                wire:click="edit({{ $item->id }})"
                                class="h-8 inline-flex items-center justify-center rounded-[8px] border border-hairline bg-surface px-3 text-xs font-medium text-ink transition hover:border-hairline-strong hover:bg-surface-2 cursor-pointer"
                            >
                                Edit
                            </button>
                            <button
                                type="button"
                                wire:click="toggleStatus({{ $item->id }})"
                                class="h-8 inline-flex items-center justify-center rounded-[8px] border border-hairline bg-surface px-3 text-xs font-medium text-ink transition hover:border-hairline-strong hover:bg-surface-2 cursor-pointer"
                            >
                                {{ $item->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                            <button
                                type="button"
                                wire:click="confirmDelete({{ $item->id }})"
                                title="Hapus produk"
                                aria-label="Hapus {{ $item->nama }}"
                                class="flex size-8 items-center justify-center rounded-[8px] border border-hairline bg-surface text-mute transition hover:border-danger/30 hover:bg-danger-soft hover:text-danger-deep dark:hover:bg-dark-danger-soft dark:hover:text-dark-danger-text cursor-pointer"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="p-0">
                        <x-admin.empty-state
                            title="Belum ada produk tabungan"
                            description="Tambahkan produk tabungan bebas atau paket untuk mulai menerima pendaftaran nasabah."
                        >
                            <button
                                type="button"
                                wire:click="toggleForm"
                                class="h-9 inline-flex items-center justify-center rounded-[8px] bg-accent px-4 text-xs font-semibold text-accent-foreground hover:opacity-90 transition cursor-pointer"
                            >
                                Tambah Produk
                            </button>
                        </x-admin.empty-state>
                    </td>
                </tr>
            @endforelse
        </x-slot:body>

        <x-slot:cards>
            @forelse ($produk as $item)
                <div wire:key="produk-card-{{ $item->id }}" class="p-4 space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-ink">{{ $item->nama }}</p>
                            <div class="mt-1 flex flex-wrap items-center gap-1.5">
                                <span @class([
                                    'inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-medium',
                                    'bg-primary-soft text-on-primary-soft' => $item->isPaket(),
                                    'bg-info-soft text-info' => !$item->isPaket(),
                                ])>
                                    {{ $item->isPaket() ? 'Paket' : 'Bebas' }}
                                </span>
                                @if ($item->isPaket())
                                    <span class="text-xs text-mute tabular-nums">
                                        {{ $item->periode_mulai ? $item->periode_mulai->format('d/m/Y') : '-' }} &ndash; {{ $item->periode_selesai ? $item->periode_selesai->format('d/m/Y') : '-' }}
                                    </span>
                                @endif
                            </div>
                        </div>
                        <x-admin.status-chip domain="produk" :status="$item->status" />
                    </div>

                    <div class="grid grid-cols-2 gap-2.5 rounded-[10px] border border-hairline bg-surface-2/60 p-3 text-xs">
                        <div>
                            <span class="block text-mute">Komisi</span>
                            <span class="mt-0.5 block font-medium text-ink tabular-nums">
                                {{ $item->isPaket() ? 'Tanpa komisi' : rtrim(rtrim(number_format((float) $item->persen_komisi, 2, ',', '.'), '0'), ',') . '%' }}
                            </span>
                        </div>
                        <div>
                            <span class="block text-mute">Setoran / Hari</span>
                            <span class="mt-0.5 block font-semibold text-ink tabular-nums">
                                {{ $item->harga_per_hari ? 'Rp ' . number_format((float) $item->harga_per_hari, 0, ',', '.') : '-' }}
                            </span>
                        </div>
                        @if ($item->isPaket() && $item->tanggal_boleh_cair)
                            <div class="col-span-2 flex items-center justify-between border-t border-hairline pt-2">
                                <span class="text-mute">Tanggal boleh cair</span>
                                <span class="font-medium text-ink tabular-nums">{{ $item->tanggal_boleh_cair->format('d/m/Y') }}</span>
                            </div>
                        @elseif ($item->minimal_setor)
                            <div class="col-span-2 flex items-center justify-between border-t border-hairline pt-2">
                                <span class="text-mute">Minimal setor</span>
                                <span class="font-medium text-ink tabular-nums">Rp {{ number_format((float) $item->minimal_setor, 0, ',', '.') }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="flex items-center gap-2 pt-1">
                        <button
                            type="button"
                            wire:click="edit({{ $item->id }})"
                            class="min-h-11 flex-1 inline-flex items-center justify-center rounded-[10px] border border-hairline bg-surface px-3 text-xs font-semibold text-ink transition hover:border-hairline-strong hover:bg-surface-2 cursor-pointer"
                        >
                            Edit
                        </button>
                        <button
                            type="button"
                            wire:click="toggleStatus({{ $item->id }})"
                            class="min-h-11 flex-1 inline-flex items-center justify-center rounded-[10px] border border-hairline bg-surface px-3 text-xs font-semibold text-ink transition hover:border-hairline-strong hover:bg-surface-2 cursor-pointer"
                        >
                            {{ $item->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                        </button>
                        <button
                            type="button"
                            wire:click="confirmDelete({{ $item->id }})"
                            title="Hapus"
                            aria-label="Hapus {{ $item->nama }}"
                            class="min-h-11 flex size-11 shrink-0 items-center justify-center rounded-[10px] border border-hairline bg-surface text-danger transition hover:border-danger/30 hover:bg-danger-soft cursor-pointer"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>
                </div>
            @empty
                <x-admin.empty-state
                    title="Belum ada produk tabungan"
                    description="Tambahkan produk tabungan bebas atau paket untuk mulai menerima pendaftaran nasabah."
                />
            @endforelse
        </x-slot:cards>
    </x-admin.table>

    {{-- Drawer Slide-over: Tambah & Edit Produk --}}
    @if ($showForm)
        <div
            class="fixed inset-0 z-50 flex justify-end"
            role="dialog"
            aria-modal="true"
            aria-label="{{ $editId ? 'Edit Produk Tabungan' : 'Tambah Produk Tabungan Baru' }}"
        >
            <div class="fixed inset-0 bg-black/40 transition-opacity cursor-pointer" wire:click="toggleForm"></div>

            <aside class="relative z-10 flex h-full w-full max-w-2xl flex-col border-l border-hairline bg-surface shadow-lg">
                {{-- Header Drawer --}}
                <div class="flex items-start justify-between gap-3 border-b border-hairline bg-surface px-5 py-4 shrink-0">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-base font-semibold text-ink">
                                {{ $editId ? 'Edit Produk Tabungan' : 'Tambah Produk Tabungan Baru' }}
                            </h3>
                            <span @class([
                                'rounded-full px-2.5 py-0.5 text-xs font-medium',
                                'bg-primary-soft text-on-primary-soft' => $tipe === 'paket',
                                'bg-info-soft text-info' => $tipe !== 'paket',
                            ])>
                                {{ $tipe === 'paket' ? 'Tabungan Paket' : 'Tabungan Bebas' }}
                            </span>
                        </div>
                        <p class="mt-0.5 text-xs text-mute">
                            Atur identitas, skema cicilan, barang paket, dan estimasi margin.
                        </p>
                    </div>
                    <button
                        type="button"
                        wire:click="toggleForm"
                        class="flex size-8 shrink-0 items-center justify-center rounded-[8px] border border-hairline text-mute transition hover:bg-surface-2 hover:text-ink cursor-pointer"
                        aria-label="Tutup drawer"
                    >
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Body Drawer --}}
                <form wire:submit="save" wire:key="form-produk-{{ $editId ?? 'baru' }}" class="flex flex-col flex-1 overflow-hidden">
                    <div class="flex-1 overflow-y-auto p-5 space-y-4">
                        @if ($errors->any())
                            <div role="alert" class="rounded-[12px] border border-danger/30 bg-danger-soft px-4 py-3 text-xs text-danger-deep dark:bg-dark-danger-soft dark:text-dark-danger-text" data-test="ringkasan-galat-produk">
                                <p class="font-semibold">Produk belum dapat disimpan. Periksa kembali isian berikut:</p>
                                <ul class="mt-1 list-disc space-y-0.5 pl-4">
                                    @foreach ($errors->all() as $err)
                                        <li>{{ $err }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- 1. Identitas Produk --}}
                        <section class="rounded-[12px] border border-hairline bg-canvas/50 p-4 space-y-3">
                            <h4 class="text-xs font-semibold text-ink">1. Identitas produk</h4>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div class="sm:col-span-2">
                                    <label class="mb-1 block text-xs font-medium text-ink">Tipe produk</label>
                                    <select
                                        wire:model.live="tipe"
                                        class="h-10 w-full rounded-[10px] border border-hairline bg-surface px-3 text-xs font-medium text-ink focus:border-ink focus:outline-none focus:ring-1 focus:ring-accent cursor-pointer"
                                    >
                                        <option value="paket">Tabungan Paket (harian tetap, hasil sembako/uang)</option>
                                        <option value="bebas">Tabungan Bebas (fleksibel, komisi %)</option>
                                    </select>
                                    @error('tipe') <p class="mt-1 text-xs font-medium text-danger">{{ $message }}</p> @enderror
                                </div>

                                <div class="sm:col-span-2">
                                    <label class="mb-1 block text-xs font-medium text-ink">Nama produk</label>
                                    <input
                                        type="text"
                                        wire:model="nama"
                                        class="h-10 w-full rounded-[10px] border border-hairline bg-surface px-3 text-xs text-ink placeholder:text-mute focus:border-ink focus:outline-none focus:ring-1 focus:ring-accent"
                                        placeholder="Contoh: Paket Lebaran A"
                                    />
                                    @error('nama') <p class="mt-1 text-xs font-medium text-danger">{{ $message }}</p> @enderror
                                </div>

                                @if ($tipe === 'bebas')
                                    <div>
                                        <label class="mb-1 block text-xs font-medium text-ink">Komisi penarikan (%)</label>
                                        <input
                                            type="number"
                                            wire:model="persen_komisi"
                                            step="any"
                                            min="0"
                                            max="100"
                                            class="h-10 w-full rounded-[10px] border border-hairline bg-surface px-3 text-xs text-ink tabular-nums placeholder:text-mute focus:border-ink focus:outline-none focus:ring-1 focus:ring-accent"
                                            placeholder="5.00"
                                        />
                                        @error('persen_komisi') <p class="mt-1 text-xs font-medium text-danger">{{ $message }}</p> @enderror
                                    </div>

                                    <div>
                                        <label class="mb-1 block text-xs font-medium text-ink">Minimal Setor (Rp)</label>
                                        <input
                                            type="number"
                                            wire:model="minimal_setor"
                                            step="any"
                                            min="0"
                                            class="h-10 w-full rounded-[10px] border border-hairline bg-surface px-3 text-xs text-ink tabular-nums placeholder:text-mute focus:border-ink focus:outline-none focus:ring-1 focus:ring-accent"
                                            placeholder="10000"
                                        />
                                        @error('minimal_setor') <p class="mt-1 text-xs font-medium text-danger">{{ $message }}</p> @enderror
                                    </div>
                                @endif
                            </div>

                            @if ($tipe === 'paket' && $editId && $jumlahPesertaEdit > 0)
                                <div class="rounded-[10px] border border-warning/25 bg-warning-soft p-3 text-xs text-warning-deep">
                                    <span class="font-semibold">Perhatian:</span> Produk ini sudah diikuti {{ $jumlahPesertaEdit }} nasabah aktif. Mengubah harga per hari atau periode akan menghitung ulang jadwal peserta.
                                </div>
                            @endif
                        </section>

                        @if ($tipe === 'paket')
                            <div wire:key="seksi-paket-{{ $editId ?? 'baru' }}" class="space-y-4">
                            {{-- 2. Skema Cicilan & Kalender Periode --}}
                            <section class="rounded-[12px] border border-hairline bg-canvas/50 p-4 space-y-3">
                                <div class="flex items-center justify-between gap-2">
                                    <h4 class="text-xs font-semibold text-ink">2. Skema cicilan &amp; kalender periode</h4>
                                    @if ($ringkasHarga['totalHari'])
                                        <span class="rounded-full bg-primary-soft px-2.5 py-0.5 text-xs font-medium text-on-primary-soft tabular-nums">
                                            Durasi: {{ $ringkasHarga['totalHari'] }} Hari
                                        </span>
                                    @endif
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="mb-1 block text-xs font-medium text-ink">Setoran per hari (Rp)</label>
                                        <input
                                            type="number"
                                            wire:model.live="harga_per_hari"
                                            step="any"
                                            min="1"
                                            class="h-10 w-full rounded-[10px] border border-hairline bg-surface px-3 text-xs font-semibold tabular-nums text-ink placeholder:text-mute focus:border-ink focus:outline-none focus:ring-1 focus:ring-accent"
                                            placeholder="5500"
                                        />
                                        @error('harga_per_hari') <p class="mt-1 text-xs font-medium text-danger">{{ $message }}</p> @enderror
                                    </div>

                                    <div>
                                        <label class="mb-1 block text-xs font-medium text-ink">Toleransi tunggakan (hari)</label>
                                        <input
                                            type="number"
                                            wire:model="batas_toleransi"
                                            min="0"
                                            class="h-10 w-full rounded-[10px] border border-hairline bg-surface px-3 text-xs text-ink tabular-nums placeholder:text-mute focus:border-ink focus:outline-none focus:ring-1 focus:ring-accent"
                                            placeholder="3"
                                        />
                                        @error('batas_toleransi') <p class="mt-1 text-xs font-medium text-danger">{{ $message }}</p> @enderror
                                    </div>
                                </div>

                                {{-- Rentang Periode Tabungan --}}
                                <div class="rounded-[10px] border border-hairline bg-surface p-3 space-y-2.5">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="text-xs font-medium text-mute">Rentang periode setoran</span>
                                        <div class="flex flex-wrap items-center gap-1">
                                            @foreach ([30 => '30 hr', 90 => '90 hr', 180 => '180 hr', 365 => '1 thn'] as $hariPreset => $labelPreset)
                                                <button
                                                    type="button"
                                                    wire:click="terapkanDurasiPaket({{ $hariPreset }})"
                                                    @class([
                                                        'rounded-md border px-2 py-0.5 text-[11px] font-medium transition cursor-pointer',
                                                        'border-primary/40 bg-primary-soft text-on-primary-soft' => $ringkasHarga['totalHari'] === $hariPreset,
                                                        'border-hairline bg-canvas text-mute hover:border-hairline-strong hover:text-ink' => $ringkasHarga['totalHari'] !== $hariPreset,
                                                    ])
                                                >
                                                    {{ $labelPreset }}
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div wire:key="tgl-wrap-periode-mulai">
                                            <label class="mb-1 block text-xs font-medium text-ink">Periode mulai</label>
                                            <x-ui.tanggal
                                                wire:model.live="periode_mulai"
                                                :nilai="$periode_mulai"
                                                class="h-10 rounded-[10px] border-hairline bg-surface px-3 pr-9 text-xs font-medium tabular-nums shadow-none focus:border-ink focus:ring-1 focus:ring-accent"
                                            />
                                            @error('periode_mulai') <p class="mt-1 text-xs font-medium text-danger">{{ $message }}</p> @enderror
                                        </div>

                                        <div wire:key="tgl-wrap-periode-selesai">
                                            <label class="mb-1 block text-xs font-medium text-ink">Periode selesai</label>
                                            <x-ui.tanggal
                                                wire:model.live="periode_selesai"
                                                :nilai="$periode_selesai"
                                                :min="$periode_mulai"
                                                class="h-10 rounded-[10px] border-hairline bg-surface px-3 pr-9 text-xs font-medium tabular-nums shadow-none focus:border-ink focus:ring-1 focus:ring-accent"
                                            />
                                            @error('periode_selesai') <p class="mt-1 text-xs font-medium text-danger">{{ $message }}</p> @enderror
                                        </div>
                                    </div>
                                </div>

                                {{-- Jatuh Tempo & Batas Pendaftaran --}}
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div wire:key="tgl-wrap-boleh-cair">
                                        <div class="mb-1 flex items-center justify-between gap-2">
                                            <label class="text-xs font-medium text-ink">Tanggal boleh cair</label>
                                            <span class="text-[11px] text-mute">Jatuh tempo</span>
                                        </div>
                                        <x-ui.tanggal
                                            wire:model="tanggal_boleh_cair"
                                            :nilai="$tanggal_boleh_cair"
                                            :min="$periode_selesai ?: $periode_mulai"
                                            class="h-10 rounded-[10px] border-hairline bg-surface px-3 pr-9 text-xs font-medium tabular-nums shadow-none focus:border-ink focus:ring-1 focus:ring-accent"
                                        />
                                        @error('tanggal_boleh_cair') <p class="mt-1 text-xs font-medium text-danger">{{ $message }}</p> @enderror
                                    </div>

                                    <div wire:key="tgl-wrap-batas-daftar">
                                        <div class="mb-1 flex items-center justify-between gap-2">
                                            <label class="text-xs font-medium text-ink">Batas daftar hingga</label>
                                            <span class="text-[11px] text-mute">Opsional</span>
                                        </div>
                                        <x-ui.tanggal
                                            wire:model="batas_daftar_hingga"
                                            :nilai="$batas_daftar_hingga"
                                            :max="now()->addYears(5)->toDateString()"
                                            placeholder="Tanpa batas"
                                            class="h-10 rounded-[10px] border-hairline bg-surface px-3 pr-9 text-xs font-medium tabular-nums shadow-none focus:border-ink focus:ring-1 focus:ring-accent"
                                        />
                                        @error('batas_daftar_hingga') <p class="mt-1 text-xs font-medium text-danger">{{ $message }}</p> @enderror
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 gap-2 border-t border-hairline pt-3">
                                    <label class="flex items-center gap-2.5 rounded-[10px] border border-hairline bg-surface px-3 py-2 text-xs text-ink transition hover:border-hairline-strong cursor-pointer">
                                        <input type="checkbox" wire:model="boleh_cair_saat_target" class="size-4 shrink-0 rounded border-hairline accent-primary" />
                                        <span>Boleh cair lebih awal bila target tabungan sudah tercapai 100%</span>
                                    </label>
                                    <label class="flex items-center gap-2.5 rounded-[10px] border border-hairline bg-surface px-3 py-2 text-xs text-ink transition hover:border-hairline-strong cursor-pointer">
                                        <input type="checkbox" wire:model="tampilkan_harga_ke_nasabah" class="size-4 shrink-0 rounded border-hairline accent-primary" />
                                        <span>Tampilkan estimasi harga barang ke nasabah (bawaan: dirahasiakan)</span>
                                    </label>
                                </div>
                            </section>

                            {{-- 3. Hadiah Uang Tunai & Barang Sembako --}}
                            <section class="rounded-[12px] border border-hairline bg-canvas/50 p-4 space-y-3">
                                <h4 class="text-xs font-semibold text-ink">3. Hadiah uang tunai &amp; barang sembako</h4>

                                <div>
                                    <label class="mb-1 block text-xs font-medium text-ink">Uang tunai saat pencairan (Rp)</label>
                                    <input
                                        type="number"
                                        wire:model.live="uang_tunai"
                                        step="any"
                                        min="0"
                                        class="h-10 w-full rounded-[10px] border border-hairline bg-surface px-3 text-xs font-semibold tabular-nums text-ink placeholder:text-mute focus:border-ink focus:outline-none focus:ring-1 focus:ring-accent"
                                        placeholder="500000"
                                    />
                                    @error('uang_tunai') <p class="mt-1 text-xs font-medium text-danger">{{ $message }}</p> @enderror
                                </div>

                                <div class="space-y-2 pt-1">
                                    <div class="hidden sm:grid sm:grid-cols-12 gap-2 text-[11px] font-medium text-mute">
                                        <span class="col-span-5">Nama barang</span>
                                        <span class="col-span-2">Takaran</span>
                                        <span class="col-span-3">Harga modal (Rp)</span>
                                        <span class="col-span-2 text-right">Urutan</span>
                                    </div>
                                    <label class="block sm:hidden text-xs font-medium text-ink">Daftar barang sembako</label>

                                    @foreach ($isiPaketItems as $index => $item)
                                        <div wire:key="item-paket-{{ $index }}" class="grid grid-cols-12 gap-2 items-start">
                                            <div class="col-span-12 sm:col-span-5">
                                                <input
                                                    type="text"
                                                    wire:model="isiPaketItems.{{ $index }}.nama"
                                                    class="h-9 w-full rounded-[8px] border border-hairline bg-surface px-2.5 text-xs text-ink placeholder:text-mute focus:border-ink focus:outline-none focus:ring-1 focus:ring-accent"
                                                    placeholder="Nama barang"
                                                    aria-label="Nama barang"
                                                />
                                                @error('isiPaketItems.'.$index.'.nama') <p class="mt-1 text-xs font-medium text-danger">{{ $message }}</p> @enderror
                                            </div>
                                            <div class="col-span-5 sm:col-span-2">
                                                <input
                                                    type="text"
                                                    wire:model="isiPaketItems.{{ $index }}.jumlah"
                                                    class="h-9 w-full rounded-[8px] border border-hairline bg-surface px-2.5 text-xs text-ink placeholder:text-mute focus:border-ink focus:outline-none focus:ring-1 focus:ring-accent"
                                                    placeholder="5 kg"
                                                    aria-label="Takaran"
                                                />
                                                @error('isiPaketItems.'.$index.'.jumlah') <p class="mt-1 text-xs font-medium text-danger">{{ $message }}</p> @enderror
                                            </div>
                                            <div class="col-span-4 sm:col-span-3">
                                                <input
                                                    type="number"
                                                    step="any"
                                                    min="0"
                                                    wire:model.live="isiPaketItems.{{ $index }}.harga"
                                                    class="h-9 w-full rounded-[8px] border border-hairline bg-surface px-2.5 text-xs tabular-nums text-ink placeholder:text-mute focus:border-ink focus:outline-none focus:ring-1 focus:ring-accent"
                                                    placeholder="Harga modal"
                                                    aria-label="Harga modal"
                                                />
                                                @error('isiPaketItems.'.$index.'.harga') <p class="mt-1 text-xs font-medium text-danger">{{ $message }}</p> @enderror
                                            </div>
                                            <div class="col-span-3 sm:col-span-2 flex items-center justify-end gap-1 pt-1">
                                                <button
                                                    type="button"
                                                    wire:click="naikkanItemPaket({{ $index }})"
                                                    aria-label="Naikkan urutan"
                                                    class="flex size-7 items-center justify-center rounded-[6px] border border-hairline bg-surface text-mute transition hover:bg-surface-2 hover:text-ink disabled:opacity-30 cursor-pointer"
                                                    {{ $index === 0 ? 'disabled' : '' }}
                                                >
                                                    &uarr;
                                                </button>
                                                <button
                                                    type="button"
                                                    wire:click="turunkanItemPaket({{ $index }})"
                                                    aria-label="Turunkan urutan"
                                                    class="flex size-7 items-center justify-center rounded-[6px] border border-hairline bg-surface text-mute transition hover:bg-surface-2 hover:text-ink disabled:opacity-30 cursor-pointer"
                                                    {{ $index === count($isiPaketItems) - 1 ? 'disabled' : '' }}
                                                >
                                                    &darr;
                                                </button>
                                                <button
                                                    type="button"
                                                    wire:click="hapusItemPaket({{ $index }})"
                                                    title="Hapus barang"
                                                    aria-label="Hapus barang"
                                                    class="flex size-7 items-center justify-center rounded-[6px] border border-hairline bg-surface text-danger transition hover:border-danger/30 hover:bg-danger-soft cursor-pointer"
                                                >
                                                    &times;
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach

                                    <div class="pt-1">
                                        <button
                                            type="button"
                                            wire:click="tambahItemPaket"
                                            class="h-8 inline-flex items-center gap-1.5 rounded-[8px] border border-hairline bg-surface px-3 text-xs font-semibold text-ink transition hover:border-hairline-strong hover:bg-surface-2 cursor-pointer"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                            </svg>
                                            <span>Tambah barang</span>
                                        </button>
                                    </div>
                                </div>
                            </section>

                            {{-- 4. Analisis Finansial & Margin --}}
                            <section class="rounded-[12px] border border-hairline bg-canvas/50 p-4 space-y-1.5">
                                <h4 class="text-xs font-semibold text-ink mb-1">4. Analisis finansial &amp; margin</h4>
                                <div class="flex items-center justify-between py-1.5 text-xs border-b border-hairline">
                                    <span class="text-mute">Durasi komitmen</span>
                                    <b class="font-medium text-ink tabular-nums text-right">
                                        {{ $ringkasHarga['totalHari'] ? $ringkasHarga['totalHari'] . ' hari' : '-' }}
                                        @if ($periode_mulai && $periode_selesai)
                                            <span class="font-normal text-mute">({{ \Carbon\Carbon::parse($periode_mulai)->isoFormat('D MMM Y') }} &ndash; {{ \Carbon\Carbon::parse($periode_selesai)->isoFormat('D MMM Y') }})</span>
                                        @endif
                                    </b>
                                </div>
                                <div class="flex items-center justify-between py-1.5 text-xs border-b border-hairline">
                                    <span class="text-mute">Target tabungan nasabah</span>
                                    <b class="font-medium text-ink tabular-nums">
                                        {{ $ringkasHarga['target'] !== null ? 'Rp ' . number_format($ringkasHarga['target'], 0, ',', '.') : '-' }}
                                    </b>
                                </div>
                                <div class="flex items-center justify-between py-1.5 text-xs">
                                    <span class="text-mute">Total modal sembako + uang</span>
                                    <b class="font-medium text-ink tabular-nums">
                                        Rp {{ number_format($ringkasHarga['totalHarga'], 0, ',', '.') }}
                                    </b>
                                </div>
                                <div class="flex items-center justify-between rounded-[8px] bg-surface-2 px-3 py-2 text-xs">
                                    <span class="font-medium text-ink">Estimasi margin / laba bersih</span>
                                    <b class="font-semibold tabular-nums {{ ($ringkasHarga['selisih'] ?? 0) >= 0 ? 'text-primary' : 'text-danger' }}">
                                        {{ $ringkasHarga['selisih'] !== null ? 'Rp ' . number_format($ringkasHarga['selisih'], 0, ',', '.') : '-' }}
                                    </b>
                                </div>
                            </section>
                            </div>
                        @endif
                    </div>

                    {{-- Footer Drawer --}}
                    @if ($errors->any())
                        <div class="border-t border-danger/25 bg-danger-soft px-5 py-2 text-xs font-medium text-danger-deep dark:bg-dark-danger-soft dark:text-dark-danger-text shrink-0">
                            Terdapat {{ $errors->count() }} isian yang belum valid &mdash; gulir ke atas untuk melihat rinciannya.
                        </div>
                    @endif
                    <div class="flex items-center justify-end gap-2 border-t border-hairline bg-surface px-5 py-3.5 shrink-0">
                        <button
                            type="button"
                            wire:click="toggleForm"
                            class="min-h-11 md:min-h-0 h-9 rounded-[8px] border border-hairline bg-surface px-4 text-xs font-medium text-ink hover:border-hairline-strong hover:bg-surface-2 transition cursor-pointer"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            class="min-h-11 md:min-h-0 h-9 inline-flex items-center justify-center rounded-[8px] bg-accent px-5 text-xs font-semibold text-accent-foreground hover:opacity-90 active:scale-[0.98] disabled:opacity-50 transition cursor-pointer"
                        >
                            <span wire:loading.remove wire:target="save">{{ $editId ? 'Simpan Perubahan Produk' : 'Simpan & Terbitkan Produk' }}</span>
                            <span wire:loading wire:target="save">Menyimpan...</span>
                        </button>
                    </div>
                </form>
            </aside>
        </div>
    @endif

    {{-- Modal Konfirmasi Hapus Produk --}}
    @if ($tampilKonfirmasiHapus)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="modal-hapus-produk-title">
            <div wire:click="$set('tampilKonfirmasiHapus', false)" class="fixed inset-0 bg-black/45 transition-opacity cursor-pointer" aria-hidden="true"></div>
            <div class="relative z-10 w-full max-w-md overflow-hidden rounded-[14px] border border-hairline bg-surface shadow-lg">
                <div class="flex items-start justify-between gap-3 border-b border-hairline px-5 py-4">
                    <div>
                        <h3 id="modal-hapus-produk-title" class="text-base font-semibold text-ink">Hapus Produk?</h3>
                        <p class="mt-0.5 text-xs text-mute">Produk akan dihapus secara permanen dari daftar.</p>
                    </div>
                    <button
                        type="button"
                        wire:click="$set('tampilKonfirmasiHapus', false)"
                        class="flex size-8 shrink-0 items-center justify-center rounded-[8px] border border-hairline text-mute hover:bg-surface-2 hover:text-ink transition cursor-pointer"
                        aria-label="Tutup modal"
                    >
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="p-5">
                    <p class="text-xs leading-relaxed text-body">
                        Jika produk ini sudah pernah digunakan nasabah, penghapusan akan dicegah secara otomatis &mdash; Anda dapat menonaktifkannya alih-alih menghapusnya.
                    </p>
                </div>

                <div class="flex justify-end gap-2 border-t border-hairline bg-surface px-5 py-3.5">
                    <button
                        type="button"
                        wire:click="$set('tampilKonfirmasiHapus', false)"
                        class="min-h-11 md:min-h-0 h-9 rounded-[8px] border border-hairline bg-surface px-4 text-xs font-medium text-ink hover:border-hairline-strong hover:bg-surface-2 transition cursor-pointer"
                    >
                        Batal
                    </button>
                    <button
                        type="button"
                        wire:click="delete"
                        class="min-h-11 md:min-h-0 h-9 rounded-[8px] bg-danger px-4 text-xs font-semibold text-white hover:opacity-90 transition cursor-pointer"
                    >
                        Hapus
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
