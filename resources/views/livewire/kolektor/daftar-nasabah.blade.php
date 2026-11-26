<div class="mx-auto max-w-4xl space-y-6 pb-24">
    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div class="min-w-0">
            <h1 class="text-2xl font-semibold tracking-tight text-ink">Daftarkan nasabah</h1>
            <p class="mt-1 text-sm text-mute">Catat nasabah baru di lapangan. Admin akan memverifikasi sebelum akun aktif.</p>
        </div>
        <button type="button" wire:click="toggleForm"
            class="inline-flex min-h-11 shrink-0 items-center justify-center gap-2 rounded-full px-5 py-2.5 text-sm font-medium transition active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/30 {{ $showForm ? 'border border-hairline-strong bg-surface text-ink hover:bg-surface-inset' : 'bg-primary text-on-primary hover:bg-primary-hover' }}">
            <flux:icon.plus class="size-4 transition-transform {{ $showForm ? 'rotate-45' : '' }}" aria-hidden="true" />
            {{ $showForm ? 'Tutup form' : 'Daftar nasabah baru' }}
        </button>
    </div>

    {{-- Alerts --}}
    @if (session('success'))
        <div class="flex items-start gap-3 rounded-2xl border border-hairline bg-primary-soft px-4 py-3 text-sm font-medium text-on-primary-soft" role="status">
            <flux:icon.check-circle class="mt-0.5 size-5 shrink-0" aria-hidden="true" />
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="flex items-start gap-3 rounded-2xl border border-danger-soft bg-danger-soft px-4 py-3 text-sm font-medium text-danger-deep dark:border-dark-danger-soft dark:bg-dark-danger-soft dark:text-dark-danger-text" role="alert">
            <flux:icon.x-circle class="mt-0.5 size-5 shrink-0" aria-hidden="true" />
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- Form --}}
    @if ($showForm)
        <section class="overflow-hidden rounded-2xl border border-hairline bg-surface shadow-xs" aria-label="Form pendaftaran nasabah">
            <div class="flex items-start gap-3 border-b border-hairline bg-surface-inset px-5 py-4">
                <div class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-primary-soft text-on-primary-soft" aria-hidden="true">
                    <flux:icon.user-plus class="size-5" />
                </div>
                <div class="min-w-0">
                    <h2 class="text-base font-semibold text-ink">Data nasabah baru</h2>
                    <p class="mt-0.5 text-sm text-mute">Isi data yang diperlukan. Nomor HP hanya untuk nasabah digital.</p>
                </div>
            </div>

            <form wire:submit="submit" class="space-y-5 p-5">
                <fieldset>
                    <legend class="mb-2 block text-sm font-medium text-body">Mode akses nasabah</legend>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <button type="button" wire:click="$set('modeOffline', false)"
                            class="flex min-h-11 items-start gap-3 rounded-xl border px-4 py-3 text-left transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/30 {{ ! $modeOffline ? 'border-primary bg-primary-soft/40' : 'border-hairline bg-surface hover:bg-surface-inset' }}"
                            aria-pressed="{{ ! $modeOffline ? 'true' : 'false' }}">
                            <span class="mt-0.5 flex size-5 shrink-0 items-center justify-center rounded-full border {{ ! $modeOffline ? 'border-primary bg-primary text-on-primary' : 'border-hairline-strong bg-surface' }}" aria-hidden="true">
                                @if (! $modeOffline)
                                    <span class="size-2 rounded-full bg-current"></span>
                                @endif
                            </span>
                            <span class="min-w-0">
                                <span class="block text-sm font-medium text-ink">Digital</span>
                                <span class="mt-0.5 block text-xs text-mute">Punya HP/WhatsApp. PIN awal dikirim saat admin memverifikasi.</span>
                            </span>
                        </button>

                        <button type="button" wire:click="$set('modeOffline', true)"
                            class="flex min-h-11 items-start gap-3 rounded-xl border px-4 py-3 text-left transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/30 {{ $modeOffline ? 'border-primary bg-primary-soft/40' : 'border-hairline bg-surface hover:bg-surface-inset' }}"
                            aria-pressed="{{ $modeOffline ? 'true' : 'false' }}">
                            <span class="mt-0.5 flex size-5 shrink-0 items-center justify-center rounded-full border {{ $modeOffline ? 'border-primary bg-primary text-on-primary' : 'border-hairline-strong bg-surface' }}" aria-hidden="true">
                                @if ($modeOffline)
                                    <span class="size-2 rounded-full bg-current"></span>
                                @endif
                            </span>
                            <span class="min-w-0">
                                <span class="block text-sm font-medium text-ink">Mode Offline</span>
                                <span class="mt-0.5 block text-xs text-mute">Tidak pakai HP/aplikasi. Nomor HP dikosongkan.</span>
                            </span>
                        </button>
                    </div>
                </fieldset>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="mb-1.5 block text-sm font-medium text-body" for="nama-lengkap">Nama lengkap</label>
                        <input type="text" wire:model="nama" id="nama-lengkap" autocomplete="name" placeholder="Contoh: Budi Santoso"
                            class="h-12 w-full rounded-xl border border-hairline-strong bg-surface px-4 text-base text-ink placeholder:text-subtle focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20" />
                        @error('nama')
                            <p class="mt-1.5 flex items-center gap-1 text-sm text-danger"><flux:icon.exclamation-circle class="size-4 shrink-0" aria-hidden="true" />{{ $message }}</p>
                        @enderror
                    </div>

                    @if (! $modeOffline)
                        <div class="sm:col-span-2">
                            <label class="mb-1.5 block text-sm font-medium text-body" for="no-hp">No. HP WhatsApp</label>
                            <input type="tel" wire:model="noHp" id="no-hp" autocomplete="tel" inputmode="tel" placeholder="08xxxxxxxxxx"
                                class="h-12 w-full rounded-xl border border-hairline-strong bg-surface px-4 text-base tabular-nums text-ink placeholder:text-subtle focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20" />
                            @error('noHp')
                                <p class="mt-1.5 flex items-center gap-1 text-sm text-danger"><flux:icon.exclamation-circle class="size-4 shrink-0" aria-hidden="true" />{{ $message }}</p>
                            @enderror
                        </div>
                    @endif

                    <div class="sm:col-span-2">
                        <label class="mb-1.5 block text-sm font-medium text-body" for="alamat-lengkap">Alamat lengkap</label>
                        <textarea wire:model="alamat" id="alamat-lengkap" rows="3" autocomplete="street-address" placeholder="Jl. Raya No. 123, RT 01/RW 02"
                            class="w-full rounded-xl border border-hairline-strong bg-surface px-4 py-3 text-base text-ink placeholder:text-subtle focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"></textarea>
                        @error('alamat')
                            <p class="mt-1.5 flex items-center gap-1 text-sm text-danger"><flux:icon.exclamation-circle class="size-4 shrink-0" aria-hidden="true" />{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-3 pt-1 sm:flex-row sm:items-center">
                    <button type="button" wire:click="toggleForm"
                        class="inline-flex min-h-11 items-center justify-center rounded-full border border-hairline-strong bg-surface px-5 text-sm font-medium text-ink transition hover:bg-surface-inset focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/30">
                        Batal
                    </button>
                    <button type="submit" wire:loading.attr="disabled" wire:target="submit"
                        class="inline-flex min-h-11 flex-1 items-center justify-center gap-2 rounded-full bg-primary px-5 text-sm font-medium text-on-primary transition hover:bg-primary-hover active:scale-[0.98] disabled:cursor-not-allowed disabled:opacity-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/30">
                        <span wire:loading.remove wire:target="submit">Simpan pendaftaran</span>
                        <span wire:loading wire:target="submit">Menyimpan...</span>
                    </button>
                </div>

                <p class="flex items-start gap-2 text-xs text-mute">
                    <flux:icon.information-circle class="mt-0.5 size-4 shrink-0" aria-hidden="true" />
                    <span>Data akan diverifikasi admin. Kolektor tidak melihat PIN awal nasabah digital.</span>
                </p>
            </form>
        </section>
    @endif

    {{-- List --}}
    <section class="overflow-hidden rounded-2xl border border-hairline bg-surface shadow-xs" aria-label="Nasabah yang Anda daftarkan">
        <div class="flex items-center justify-between gap-3 border-b border-hairline px-5 py-4">
            <div>
                <h2 class="text-sm font-semibold text-ink">Riwayat pendaftaran Anda</h2>
                <p class="mt-0.5 text-xs text-mute">Nasabah yang Anda daftarkan dan status verifikasinya.</p>
            </div>
            <span class="shrink-0 rounded-full bg-surface-inset px-2.5 py-1 text-xs font-medium text-body">{{ $nasabahList->total() }} nasabah</span>
        </div>

        <div class="divide-y divide-hairline">
            @forelse ($nasabahList as $item)
                <article class="flex min-h-16 items-start justify-between gap-3 px-4 py-4 sm:px-5">
                    <div class="flex min-w-0 items-start gap-3">
                        <div class="flex size-10 shrink-0 items-center justify-center rounded-full bg-primary-soft text-xs font-semibold text-on-primary-soft" aria-hidden="true">
                            {{ strtoupper(mb_substr((string) $item->nama, 0, 2)) }}
                        </div>
                        <div class="min-w-0">
                            <p class="truncate text-base font-medium text-ink">{{ $item->nama }}</p>
                            <p class="mt-0.5 line-clamp-2 text-sm text-mute">{{ $item->alamat }}</p>
                            <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-mute">
                                <span class="inline-flex items-center gap-1">
                                    <flux:icon.phone class="size-3.5 shrink-0" aria-hidden="true" />
                                    {{ $item->user?->no_hp ?? 'Tanpa nomor HP' }}
                                </span>
                                <span>{{ $item->created_at->translatedFormat('d M Y') }}</span>
                            </div>
                            @if ($item->user?->isOffline())
                                <span class="mt-2 inline-flex items-center gap-1 rounded-full bg-surface-inset px-2 py-1 text-xs font-medium text-body">
                                    <flux:icon.signal-slash class="size-3.5" aria-hidden="true" />
                                    Mode Offline
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="shrink-0 pt-0.5 text-right">
                        <x-ui.status-chip domain="pendaftaran" status="{{ $item->status_pendaftaran }}" />
                    </div>
                </article>
            @empty
                <div class="flex flex-col items-center justify-center gap-3 px-5 py-14 text-center">
                    <div class="flex size-12 items-center justify-center rounded-full bg-surface-inset text-mute" aria-hidden="true">
                        <flux:icon.users class="size-6" />
                    </div>
                    <div>
                        <p class="text-sm font-medium text-ink">Belum ada nasabah yang Anda daftarkan</p>
                        <p class="mt-1 text-sm text-mute">Pendaftaran baru akan muncul di sini setelah Anda simpan.</p>
                    </div>
                    @if (! $showForm)
                        <button type="button" wire:click="toggleForm"
                            class="inline-flex min-h-11 items-center justify-center gap-2 rounded-full bg-primary px-5 text-sm font-medium text-on-primary transition hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/30">
                            <flux:icon.plus class="size-4" aria-hidden="true" />
                            Daftar nasabah baru
                        </button>
                    @endif
                </div>
            @endforelse
        </div>

        @if ($nasabahList->hasPages())
            <div class="border-t border-hairline px-4 py-3 sm:px-5">
                {{ $nasabahList->links() }}
            </div>
        @endif
    </section>
</div>
