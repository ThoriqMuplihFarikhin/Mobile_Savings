<div class="space-y-5">
    {{-- Header Halaman --}}
    <x-admin.page-header
        title="Registrasi Nasabah"
        subtitle="Daftarkan nasabah baru secara langsung oleh admin kantor."
        breadcrumb="Nasabah"
    >
        <x-slot:actions>
            <a href="{{ route('admin.nasabah.index') }}" wire:navigate
               class="inline-flex h-[38px] items-center justify-center gap-1.5 rounded-[10px] border border-hairline bg-surface px-3.5 text-xs font-semibold text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors">
                <span>Daftar Nasabah</span>
                <svg class="size-3.5 text-mute" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                </svg>
            </a>
        </x-slot:actions>
    </x-admin.page-header>

    {{-- Banner Notifikasi Flash --}}
    @if (session('success'))
        <div class="flex items-start gap-2.5 rounded-[10px] bg-primary-soft px-4 py-3 text-xs font-medium text-on-primary-soft border border-primary/20">
            <svg class="size-4 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            <span class="leading-relaxed">{{ session('success') }}</span>
        </div>
    @endif

    {{-- 2-Kolom: Form Registrasi (Kiri) & Terdaftar Terbaru (Kanan) --}}
    <div class="grid grid-cols-1 lg:grid-cols-[1.45fr_1fr] gap-5 items-start">
        {{-- Kolom Kiri: Form Registrasi Nasabah --}}
        <div class="rounded-[14px] border border-hairline bg-surface p-5 sm:p-6">
            <div class="border-b border-hairline pb-4 mb-5">
                <h2 class="text-base font-semibold text-ink">Form Registrasi Nasabah</h2>
                <p class="text-xs text-mute mt-0.5">Isi identitas calon nasabah untuk membuka rekening dan akses tabungan.</p>
            </div>

            <form wire:submit="submit" class="space-y-5">
                {{-- Pilihan Mode Akses di Awal Form --}}
                <label class="flex items-start gap-3 rounded-[10px] border px-3.5 py-3 text-xs cursor-pointer select-none transition-colors {{ $modeOffline ? 'border-hairline-strong bg-surface-2/80' : 'border-hairline bg-canvas/60 hover:border-hairline-strong' }}">
                    <input
                        type="checkbox"
                        wire:model.live="modeOffline"
                        class="size-4 mt-0.5 rounded border-hairline-strong text-accent focus:ring-accent cursor-pointer shrink-0"
                    />
                    <span class="leading-relaxed text-mute">
                        <strong class="block text-ink font-semibold">Nasabah tanpa aplikasi (Mode Offline)</strong>
                        <span>Nomor HP dan PIN awal tidak diperlukan. Kolektor mencatat transaksi melalui buku tabungan fisik.</span>
                    </span>
                </label>

                {{-- Kelompok 1: Identitas & Kontak --}}
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="{{ $modeOffline ? 'sm:col-span-2' : '' }}">
                        <label for="reg_nama" class="mb-1.5 block text-xs font-medium text-ink">
                            Nama Lengkap <span class="text-danger">*</span>
                        </label>
                        <input
                            id="reg_nama"
                            type="text"
                            wire:model="nama"
                            placeholder="Nama lengkap sesuai identitas"
                            class="h-[38px] w-full rounded-[10px] border border-hairline bg-surface px-3 text-sm text-ink placeholder-mute focus:border-ink focus:outline-none focus:ring-1 focus:ring-accent transition-colors"
                        />
                        @error('nama') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
                    </div>

                    @if(! $modeOffline)
                        <div>
                            <label for="reg_no_hp" class="mb-1.5 block text-xs font-medium text-ink">
                                No. HP <span class="text-danger">*</span>
                            </label>
                            <input
                                id="reg_no_hp"
                                type="tel"
                                wire:model="noHp"
                                inputmode="numeric"
                                placeholder="08xxxxxxxxxx"
                                class="h-[38px] w-full rounded-[10px] border border-hairline bg-surface px-3 text-sm tabular-nums text-ink placeholder-mute focus:border-ink focus:outline-none focus:ring-1 focus:ring-accent transition-colors"
                            />
                            @error('noHp') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
                        </div>
                    @endif
                </div>

                {{-- Kelompok 2: Alamat --}}
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="reg_alamat" class="mb-1.5 block text-xs font-medium text-ink">
                            Alamat Lengkap <span class="text-danger">*</span>
                        </label>
                        <textarea
                            id="reg_alamat"
                            wire:model="alamat"
                            rows="2"
                            placeholder="Nama jalan, RT/RW, atau patokan lokasi rumah/warung"
                            class="w-full rounded-[10px] border border-hairline bg-surface px-3 py-2 text-sm text-ink placeholder-mute focus:border-ink focus:outline-none focus:ring-1 focus:ring-accent transition-colors"
                        ></textarea>
                        @error('alamat') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Aksi Formulir --}}
                <div class="flex flex-wrap items-center justify-between gap-3 pt-4 border-t border-hairline">
                    <p class="text-xs text-mute">
                        {{ $modeOffline ? 'Akun langsung aktif dalam mode offline.' : 'PIN acak awal dibuat otomatis untuk login pertama.' }}
                    </p>
                    <button
                        type="submit"
                        wire:loading.attr="disabled"
                        class="btn-primary min-h-11 sm:min-h-0 gap-2 px-5 text-xs font-semibold cursor-pointer disabled:opacity-50"
                    >
                        <svg wire:loading wire:target="submit" class="size-3.5 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>Daftarkan</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- Kolom Kanan: Terdaftar Terbaru --}}
        <div class="rounded-[14px] border border-hairline bg-surface overflow-hidden">
            <div class="px-5 py-4 border-b border-hairline flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-semibold text-ink">Terdaftar Terbaru</h2>
                    <p class="text-xs text-mute mt-0.5">Nasabah yang baru saja didaftarkan.</p>
                </div>
                <a href="{{ route('admin.nasabah.index') }}" wire:navigate
                   class="text-xs font-semibold text-primary hover:underline whitespace-nowrap">
                    Semua &rarr;
                </a>
            </div>

            @if($nasabah->isNotEmpty())
                <div class="divide-y divide-hairline">
                    @foreach($nasabah as $item)
                        <div class="flex items-center gap-3 px-5 py-3.5 hover:bg-surface-2/60 transition-colors">
                            <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-surface-2 border border-hairline text-xs font-semibold text-ink select-none">
                                {{ $item->initials() }}
                            </span>
                            <div class="min-w-0 flex-1">
                                <a
                                    href="{{ route('admin.nasabah.index', ['detail' => $item->id]) }}"
                                    wire:navigate
                                    class="truncate text-sm font-semibold text-ink hover:text-primary transition-colors block"
                                    title="Lihat detail nasabah"
                                >
                                    {{ $item->name }}
                                </a>
                                <span class="block text-xs text-mute truncate mt-0.5">
                                    <span class="tabular-nums">{{ $item->no_hp ?? 'Tanpa no. HP' }}</span>
                                    @if($item->nasabahProfil?->alamat)
                                        &middot; {{ $item->nasabahProfil->alamat }}
                                    @endif
                                </span>
                            </div>
                            <div class="flex items-center gap-1.5 shrink-0">
                                @if($item->mode_akses === 'offline')
                                    <x-admin.status-chip domain="mode_akses" status="offline" teks="Offline" />
                                @endif
                                <x-admin.status-chip :status="$item->status_akun === 'aktif' ? 'Aktif' : ($item->status_akun === 'terkunci' ? 'Terkunci' : 'Pending')" />
                            </div>
                        </div>
                    @endforeach
                </div>
                @if($nasabah->hasPages())
                    <div class="p-3 border-t border-hairline bg-surface-2/50">
                        {{ $nasabah->links() }}
                    </div>
                @endif
            @else
                <div class="p-4">
                    <x-admin.empty-state
                        title="Belum ada nasabah"
                        description="Nasabah yang didaftarkan akan muncul di sini."
                    />
                </div>
            @endif
        </div>
    </div>
</div>