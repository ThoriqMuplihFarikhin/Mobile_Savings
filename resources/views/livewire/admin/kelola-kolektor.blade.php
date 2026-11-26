<div class="space-y-5" data-portal="admin">
    {{-- Header Halaman --}}
    <x-admin.page-header
        breadcrumb="Operasional"
        title="Kelola Kolektor"
        subtitle="Manajemen akun petugas lapangan, izin penarikan, dan penugasan nasabah."
    >
        <x-slot:actions>
            <a
                href="{{ route('admin.kas-kolektor.index') }}"
                wire:navigate
                class="min-h-11 md:min-h-0 h-[38px] inline-flex items-center justify-center rounded-[10px] border border-hairline bg-surface px-3.5 text-xs font-semibold text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors"
            >
                Kas Kolektor
            </a>
            <a
                href="{{ route('admin.handover.index') }}"
                wire:navigate
                class="min-h-11 md:min-h-0 h-[38px] inline-flex items-center justify-center rounded-[10px] border border-hairline bg-surface px-3.5 text-xs font-semibold text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors"
            >
                Handover Kolektor
            </a>
            <button
                type="button"
                wire:click="toggleForm"
                class="min-h-11 md:min-h-0 h-[38px] inline-flex items-center justify-center gap-1.5 rounded-[10px] bg-accent px-4 text-xs font-semibold text-accent-foreground hover:opacity-90 active:scale-[0.98] transition cursor-pointer"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.25" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                <span>Tambah Kolektor</span>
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
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- Kontainer Utama (overflow-visible di desktop agar dropdown aksi tidak terpotong) --}}
    <div class="overflow-visible rounded-[14px] border border-hairline bg-surface transition-colors">
        {{-- Toolbar Pencarian --}}
        <x-admin.toolbar class="rounded-t-[14px]">
            <div class="relative w-full sm:w-72">
                <svg class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-mute" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
                <input
                    type="text"
                    wire:model.live.debounce.300ms="search"
                    placeholder="Cari nama atau no. HP..."
                    aria-label="Cari kolektor berdasarkan nama atau nomor HP"
                    class="h-[36px] w-full rounded-[10px] border border-hairline bg-surface-2 pl-9 pr-8 text-xs text-ink placeholder:text-mute focus:border-ink focus:bg-surface focus:outline-none focus:ring-1 focus:ring-accent transition-colors"
                />
                @if (!empty($search))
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

            <span class="text-xs text-mute tabular-nums">
                {{ number_format($kolektor->total(), 0, ',', '.') }} kolektor terdaftar
            </span>
        </x-admin.toolbar>

        {{-- Tabel Desktop --}}
        <div class="overflow-x-auto md:overflow-visible">
            <table class="hidden md:table w-full text-left text-sm border-collapse">
                <thead>
                    <tr class="bg-surface-2 text-mute border-b border-hairline">
                        <th class="px-4 py-2.5 text-xs font-medium">Kolektor</th>
                        <th class="px-4 py-2.5 text-xs font-medium">No. HP</th>
                        <th class="px-4 py-2.5 text-center text-xs font-medium">Nasabah Aktif</th>
                        <th class="px-4 py-2.5 text-center text-xs font-medium">Status</th>
                        <th class="px-4 py-2.5 text-center text-xs font-medium">Penarikan Langsung</th>
                        <th class="px-4 py-2.5 text-right text-xs font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-hairline">
                    @forelse ($kolektor as $item)
                        <tr wire:key="kolektor-row-{{ $item->id }}" class="hover:bg-surface-2/40 transition-colors">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="flex size-8 shrink-0 items-center justify-center rounded-[8px] border border-hairline bg-surface-2 text-xs font-semibold text-ink uppercase">
                                        {{ Str::substr($item->name ?? 'K', 0, 2) }}
                                    </div>
                                    <span class="text-sm font-medium text-ink">{{ $item->name }}</span>
                                </div>
                            </td>

                            <td class="px-4 py-3 text-xs text-body tabular-nums whitespace-nowrap">
                                {{ $item->no_hp }}
                            </td>

                            <td class="px-4 py-3 text-center text-sm font-medium text-ink tabular-nums whitespace-nowrap">
                                {{ number_format((int) $item->nasabah_aktif_count, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-3 text-center whitespace-nowrap">
                                @if ($item->status_akun === 'aktif')
                                    <x-admin.status-chip status="Aktif" />
                                @elseif ($item->status_akun === 'terkunci')
                                    <x-admin.status-chip status="Terkunci" />
                                @else
                                    <x-admin.status-chip status="Nonaktif" />
                                @endif
                            </td>

                            <td class="px-4 py-3 text-center whitespace-nowrap">
                                <x-admin.status-chip :status="$item->izin_penarikan_langsung ? 'Diizinkan' : 'Diblokir'" />
                            </td>

                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <button
                                        type="button"
                                        wire:click="toggleAssign({{ $item->id }})"
                                        class="h-8 inline-flex items-center justify-center rounded-[8px] border border-hairline bg-surface px-3 text-xs font-medium text-ink transition hover:border-hairline-strong hover:bg-surface-2 cursor-pointer"
                                    >
                                        Atur nasabah
                                    </button>
                                    <button
                                        type="button"
                                        wire:click="edit({{ $item->id }})"
                                        class="h-8 inline-flex items-center justify-center rounded-[8px] border border-hairline bg-surface px-3 text-xs font-medium text-ink transition hover:border-hairline-strong hover:bg-surface-2 cursor-pointer"
                                    >
                                        Edit
                                    </button>
                                    <div x-data="{ open: false }" class="relative inline-block text-left">
                                        <button
                                            type="button"
                                            @click="open = !open"
                                            @click.outside="open = false"
                                            class="inline-flex size-8 items-center justify-center rounded-[8px] border border-hairline bg-surface text-mute hover:border-hairline-strong hover:bg-surface-2 hover:text-ink transition cursor-pointer"
                                            aria-label="Aksi lainnya"
                                        >
                                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75a1 1 0 110-2 1 1 0 010 2zm0 6a1 1 0 110-2 1 1 0 010 2zm0 6a1 1 0 110-2 1 1 0 010 2z" />
                                            </svg>
                                        </button>
                                        <div
                                            x-show="open"
                                            x-cloak
                                            class="absolute right-0 top-full mt-1.5 w-52 z-30 rounded-[10px] border border-hairline bg-surface p-1 shadow-lg"
                                        >
                                            <button
                                                type="button"
                                                wire:click="toggleStatus({{ $item->id }})"
                                                @click="open = false"
                                                @if ($item->status_akun === 'aktif') wire:confirm="Yakin menonaktifkan kolektor ini? Akun dikunci dan kas yang belum disetor tetap dipantau di dashboard kas." @endif
                                                class="flex w-full items-center rounded-[8px] px-3 py-2 text-xs font-medium text-ink hover:bg-surface-2 transition text-left cursor-pointer"
                                            >
                                                {{ $item->status_akun === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>

                                            <button
                                                type="button"
                                                wire:click="toggleIzinPenarikanLangsung({{ $item->id }})"
                                                @click="open = false"
                                                class="flex w-full items-center rounded-[8px] px-3 py-2 text-xs font-medium text-ink hover:bg-surface-2 transition text-left cursor-pointer"
                                            >
                                                {{ $item->izin_penarikan_langsung ? 'Blokir penarikan langsung' : 'Izinkan penarikan langsung' }}
                                            </button>

                                            @if ($item->status_akun === 'terkunci' || ($item->login_terkunci_hingga && $item->login_terkunci_hingga->isFuture()))
                                                <button
                                                    type="button"
                                                    wire:click="bukaKunci({{ $item->id }})"
                                                    @click="open = false"
                                                    class="flex w-full items-center rounded-[8px] px-3 py-2 text-xs font-medium text-primary hover:bg-primary-soft transition text-left cursor-pointer"
                                                >
                                                    Buka kunci
                                                </button>
                                            @endif

                                            <div class="my-1 border-t border-hairline"></div>

                                            <button
                                                type="button"
                                                wire:click="confirmResetPin({{ $item->id }})"
                                                @click="open = false"
                                                class="flex w-full items-center rounded-[8px] px-3 py-2 text-xs font-medium text-danger-deep dark:text-dark-danger-text hover:bg-danger-soft dark:hover:bg-dark-danger-soft transition text-left cursor-pointer"
                                            >
                                                Reset PIN
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-0">
                                <x-admin.empty-state
                                    title="Tidak ada data kolektor"
                                    :description="!empty($search) ? 'Tidak ada kolektor yang cocok dengan kata kunci pencarian.' : 'Belum ada petugas kolektor terdaftar.'"
                                >
                                    @if (!empty($search))
                                        <button
                                            type="button"
                                            wire:click="$set('search', '')"
                                            class="h-9 inline-flex items-center justify-center rounded-[8px] border border-hairline bg-surface px-4 text-xs font-medium text-ink hover:border-hairline-strong hover:bg-surface-2 transition cursor-pointer"
                                        >
                                            Reset pencarian
                                        </button>
                                    @endif
                                </x-admin.empty-state>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Kartu Mobile (< md) --}}
        <div data-test="kartu-tabel" class="divide-y divide-hairline md:hidden">
            @forelse ($kolektor as $item)
                <div wire:key="kolektor-card-{{ $item->id }}" class="p-4 space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <div class="flex size-9 shrink-0 items-center justify-center rounded-[8px] border border-hairline bg-surface-2 text-xs font-semibold text-ink uppercase">
                                {{ Str::substr($item->name ?? 'K', 0, 2) }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-ink truncate">{{ $item->name }}</p>
                                <p class="text-xs text-mute tabular-nums">{{ $item->no_hp }}</p>
                            </div>
                        </div>
                        <x-admin.status-chip :status="$item->status_akun === 'aktif' ? 'Aktif' : ($item->status_akun === 'terkunci' ? 'Terkunci' : 'Nonaktif')" />
                    </div>

                    <div class="grid grid-cols-2 gap-2.5 rounded-[10px] border border-hairline bg-surface-2/60 p-3 text-xs">
                        <div>
                            <span class="block text-mute">Nasabah Aktif</span>
                            <span class="mt-0.5 block font-semibold text-ink tabular-nums">{{ $item->nasabah_aktif_count }} nasabah</span>
                        </div>
                        <div>
                            <span class="block text-mute">Penarikan Langsung</span>
                            <div class="mt-0.5">
                                <x-admin.status-chip :status="$item->izin_penarikan_langsung ? 'Diizinkan' : 'Diblokir'" />
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 pt-1">
                        <button
                            type="button"
                            wire:click="toggleAssign({{ $item->id }})"
                            class="min-h-11 flex-1 inline-flex items-center justify-center rounded-[10px] border border-hairline bg-surface px-3 text-xs font-semibold text-ink transition hover:border-hairline-strong hover:bg-surface-2 cursor-pointer"
                        >
                            Atur nasabah
                        </button>
                        <button
                            type="button"
                            wire:click="edit({{ $item->id }})"
                            class="min-h-11 flex-1 inline-flex items-center justify-center rounded-[10px] border border-hairline bg-surface px-3 text-xs font-semibold text-ink transition hover:border-hairline-strong hover:bg-surface-2 cursor-pointer"
                        >
                            Edit
                        </button>
                        <div x-data="{ open: false }" class="relative">
                            <button
                                type="button"
                                @click="open = !open"
                                @click.outside="open = false"
                                class="min-h-11 size-11 inline-flex items-center justify-center rounded-[10px] border border-hairline bg-surface text-mute hover:border-hairline-strong hover:bg-surface-2 hover:text-ink transition cursor-pointer"
                                aria-label="Aksi lainnya"
                            >
                                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75a1 1 0 110-2 1 1 0 010 2zm0 6a1 1 0 110-2 1 1 0 010 2zm0 6a1 1 0 110-2 1 1 0 010 2z" />
                                </svg>
                            </button>
                            <div
                                x-show="open"
                                x-cloak
                                class="absolute right-0 bottom-full mb-1.5 w-56 z-30 rounded-[10px] border border-hairline bg-surface p-1 shadow-lg"
                            >
                                <button
                                    type="button"
                                    wire:click="toggleStatus({{ $item->id }})"
                                    @click="open = false"
                                    @if ($item->status_akun === 'aktif') wire:confirm="Yakin menonaktifkan kolektor ini? Akun dikunci dan kas yang belum disetor tetap dipantau di dashboard kas." @endif
                                    class="flex w-full items-center rounded-[8px] px-3 py-2.5 text-xs font-medium text-ink hover:bg-surface-2 transition text-left cursor-pointer"
                                >
                                    {{ $item->status_akun === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                                <button
                                    type="button"
                                    wire:click="toggleIzinPenarikanLangsung({{ $item->id }})"
                                    @click="open = false"
                                    class="flex w-full items-center rounded-[8px] px-3 py-2.5 text-xs font-medium text-ink hover:bg-surface-2 transition text-left cursor-pointer"
                                >
                                    {{ $item->izin_penarikan_langsung ? 'Blokir penarikan langsung' : 'Izinkan penarikan langsung' }}
                                </button>
                                @if ($item->status_akun === 'terkunci' || ($item->login_terkunci_hingga && $item->login_terkunci_hingga->isFuture()))
                                    <button
                                        type="button"
                                        wire:click="bukaKunci({{ $item->id }})"
                                        @click="open = false"
                                        class="flex w-full items-center rounded-[8px] px-3 py-2.5 text-xs font-medium text-primary hover:bg-primary-soft transition text-left cursor-pointer"
                                    >
                                        Buka kunci
                                    </button>
                                @endif
                                <div class="my-1 border-t border-hairline"></div>
                                <button
                                    type="button"
                                    wire:click="confirmResetPin({{ $item->id }})"
                                    @click="open = false"
                                    class="flex w-full items-center rounded-[8px] px-3 py-2.5 text-xs font-medium text-danger-deep dark:text-dark-danger-text hover:bg-danger-soft dark:hover:bg-dark-danger-soft transition text-left cursor-pointer"
                                >
                                    Reset PIN
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <x-admin.empty-state
                    title="Tidak ada data kolektor"
                    :description="!empty($search) ? 'Tidak ada kolektor yang cocok dengan kata kunci pencarian.' : 'Belum ada petugas kolektor terdaftar.'"
                />
            @endforelse
        </div>

        {{-- Footer & Paginasi --}}
        <div class="flex flex-wrap items-center justify-between gap-2 rounded-b-[14px] border-t border-hairline bg-surface px-4 py-2.5 text-xs text-mute">
            <span class="tabular-nums">Menampilkan {{ $kolektor->count() }} dari {{ $kolektor->total() }} data</span>
            @if ($kolektor->hasPages())
                <div>{{ $kolektor->links() }}</div>
            @else
                <span>Halaman 1 dari 1</span>
            @endif
        </div>
    </div>

    {{-- Modal Tambah / Edit Kolektor --}}
    @if ($showForm)
        <div
            class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
            role="dialog"
            aria-modal="true"
            aria-labelledby="modal-form-kolektor-title"
        >
            <div wire:click="toggleForm" class="fixed inset-0 bg-black/45 transition-opacity cursor-pointer" aria-hidden="true"></div>
            <div class="relative z-10 my-auto w-full max-w-lg overflow-hidden rounded-[14px] border border-hairline bg-surface shadow-lg">
                <div class="flex items-start justify-between gap-3 border-b border-hairline px-5 py-4">
                    <div>
                        <h3 id="modal-form-kolektor-title" class="text-base font-semibold text-ink">
                            {{ $editId ? 'Edit Kolektor' : 'Tambah Kolektor Baru' }}
                        </h3>
                        <p class="mt-0.5 text-xs text-mute">Masukkan data akun petugas kolektor penanggung jawab.</p>
                    </div>
                    <button
                        type="button"
                        wire:click="toggleForm"
                        class="flex size-8 shrink-0 items-center justify-center rounded-[8px] border border-hairline text-mute transition hover:bg-surface-2 hover:text-ink cursor-pointer"
                        aria-label="Tutup modal"
                    >
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit="save">
                    <div class="p-5 space-y-4">
                        <div>
                            <label class="mb-1.5 block text-xs font-medium text-ink">Nama Lengkap</label>
                            <input
                                type="text"
                                wire:model="name"
                                class="h-10 w-full rounded-[10px] border border-hairline bg-surface px-3.5 text-xs text-ink placeholder:text-mute focus:border-ink focus:outline-none focus:ring-1 focus:ring-accent"
                                placeholder="Nama kolektor"
                            />
                            @error('name') <p class="mt-1 text-xs font-medium text-danger">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-medium text-ink">No. HP</label>
                            <input
                                type="text"
                                wire:model="noHp"
                                class="h-10 w-full rounded-[10px] border border-hairline bg-surface px-3.5 text-xs text-ink tabular-nums placeholder:text-mute focus:border-ink focus:outline-none focus:ring-1 focus:ring-accent"
                                placeholder="08xxxxxxxxxx"
                            />
                            @error('noHp') <p class="mt-1 text-xs font-medium text-danger">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-medium text-ink">
                                PIN awal (6 angka)
                                @if ($editId)
                                    <span class="text-mute font-normal">(Kosongkan bila tidak ingin diubah)</span>
                                @endif
                            </label>
                            <input
                                type="password"
                                wire:model="pin"
                                maxlength="6"
                                class="h-10 w-full rounded-[10px] border border-hairline bg-surface px-3.5 text-xs text-ink tabular-nums placeholder:text-mute focus:border-ink focus:outline-none focus:ring-1 focus:ring-accent"
                                placeholder="123456"
                            />
                            @error('pin') <p class="mt-1 text-xs font-medium text-danger">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2 border-t border-hairline bg-surface px-5 py-3.5">
                        <button
                            type="button"
                            wire:click="toggleForm"
                            class="min-h-11 md:min-h-0 h-9 rounded-[8px] border border-hairline bg-surface px-4 text-xs font-medium text-ink transition hover:border-hairline-strong hover:bg-surface-2 cursor-pointer"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            class="min-h-11 md:min-h-0 h-9 inline-flex items-center justify-center rounded-[8px] bg-accent px-5 text-xs font-semibold text-accent-foreground transition hover:opacity-90 disabled:opacity-50 cursor-pointer"
                        >
                            {{ $editId ? 'Simpan Perubahan' : 'Tambah Kolektor' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Modal Atur Nasabah Binaan --}}
    @if ($showAssign && $selectedKolektor)
        <div
            class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
            role="dialog"
            aria-modal="true"
            aria-labelledby="modal-assign-nasabah-title"
        >
            <div wire:click="$set('showAssign', false)" class="fixed inset-0 bg-black/45 transition-opacity cursor-pointer" aria-hidden="true"></div>
            <div class="relative z-10 my-auto w-full max-w-lg overflow-hidden rounded-[14px] border border-hairline bg-surface shadow-lg">
                <div class="flex items-start justify-between gap-3 border-b border-hairline px-5 py-4">
                    <div class="min-w-0">
                        <h3 id="modal-assign-nasabah-title" class="text-base font-semibold text-ink truncate">
                            Atur Nasabah: {{ $selectedKolektor->name }}
                        </h3>
                        <p class="mt-0.5 text-xs text-mute">Kelola daftar nasabah binaan aktif untuk kolektor ini.</p>
                    </div>
                    <button
                        type="button"
                        wire:click="$set('showAssign', false)"
                        class="flex size-8 shrink-0 items-center justify-center rounded-[8px] border border-hairline text-mute transition hover:bg-surface-2 hover:text-ink cursor-pointer"
                        aria-label="Tutup modal"
                    >
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                @php
                    $assignedList = $selectedKolektor->kolektorNasabahs()->where('status', 'aktif')->with('nasabah')->get();
                @endphp

                <div class="p-5 space-y-4 max-h-[75vh] overflow-y-auto">
                    {{-- Seksi 1: Nasabah yang Ditugaskan --}}
                    <section class="rounded-[12px] border border-hairline bg-canvas/50 p-4 space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <h4 class="text-xs font-semibold text-ink">Nasabah yang Ditugaskan</h4>
                            <span class="text-xs text-mute tabular-nums">{{ $assignedList->count() }} aktif</span>
                        </div>

                        <div class="max-h-52 space-y-2 overflow-y-auto pr-0.5">
                            @forelse ($assignedList as $assign)
                                <div class="flex items-center justify-between gap-3 rounded-[10px] border border-hairline bg-surface px-3.5 py-2.5">
                                    <div class="min-w-0">
                                        <b class="block text-xs font-semibold text-ink truncate">{{ $assign->nasabah->name ?? '-' }}</b>
                                        @if (isset($assign->nasabah->no_hp))
                                            <span class="block text-xs text-mute tabular-nums">{{ $assign->nasabah->no_hp }}</span>
                                        @endif
                                    </div>
                                    <button
                                        type="button"
                                        wire:click="removeAssign({{ $assign->id }})"
                                        class="h-7 shrink-0 rounded-[6px] border border-danger/30 bg-surface px-2.5 text-xs font-medium text-danger-deep dark:text-dark-danger-text hover:bg-danger-soft dark:hover:bg-dark-danger-soft transition cursor-pointer"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            @empty
                                <div class="rounded-[10px] border border-dashed border-hairline bg-surface p-4 text-center">
                                    <p class="text-xs text-mute">Belum ada nasabah yang ditugaskan.</p>
                                </div>
                            @endforelse
                        </div>
                    </section>

                    {{-- Seksi 2: Tambah Penugasan --}}
                    <section class="rounded-[12px] border border-hairline bg-canvas/50 p-4 space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <h4 class="text-xs font-semibold text-ink">Tambah Penugasan</h4>
                            <span class="text-xs text-mute tabular-nums">{{ count($availableNasabah) }} tersedia</span>
                        </div>

                        <div class="relative">
                            <svg class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-mute" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                            </svg>
                            <input
                                type="text"
                                wire:model.live.debounce.250ms="assignSearch"
                                placeholder="Cari nama atau no. HP nasabah..."
                                aria-label="Cari nama atau nomor HP nasabah"
                                class="h-10 w-full rounded-[10px] border border-hairline bg-surface pl-9 pr-8 text-xs text-ink placeholder:text-mute focus:border-ink focus:outline-none focus:ring-1 focus:ring-accent transition-colors"
                            />
                            @if (!empty($assignSearch))
                                <button
                                    type="button"
                                    wire:click="$set('assignSearch', '')"
                                    class="absolute right-2.5 top-1/2 -translate-y-1/2 text-mute hover:text-ink cursor-pointer"
                                    aria-label="Hapus pencarian nasabah"
                                >
                                    <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            @endif
                        </div>

                        <div class="max-h-44 overflow-y-auto divide-y divide-hairline rounded-[10px] border border-hairline bg-surface">
                            @forelse ($availableNasabah as $nasabah)
                                @php
                                    $isSelected = (string) $assignNasabahId === (string) $nasabah->user_id;
                                @endphp
                                <button
                                    type="button"
                                    wire:key="assign-option-{{ $nasabah->user_id }}"
                                    wire:click="$set('assignNasabahId', '{{ $nasabah->user_id }}')"
                                    @class([
                                        'flex w-full items-center justify-between gap-3 px-3.5 py-2.5 text-left text-xs transition-colors cursor-pointer',
                                        'bg-primary-soft/35' => $isSelected,
                                        'hover:bg-surface-2/60' => !$isSelected,
                                    ])
                                >
                                    <div class="min-w-0">
                                        <span class="block font-medium text-ink truncate">{{ $nasabah->nama }}</span>
                                        <span class="block text-mute tabular-nums">{{ $nasabah->user->no_hp ?? '-' }}</span>
                                    </div>
                                    <span @class([
                                        'shrink-0 rounded-full px-2.5 py-0.5 text-[11px] font-medium',
                                        'bg-primary-soft text-on-primary-soft' => $isSelected,
                                        'border border-hairline bg-surface-2 text-mute' => !$isSelected,
                                    ])>
                                        {{ $isSelected ? 'Dipilih' : 'Pilih' }}
                                    </span>
                                </button>
                            @empty
                                <div class="p-4 text-center text-xs text-mute space-y-2">
                                    <p>
                                        {{ !empty($assignSearch)
                                            ? 'Tidak ada nasabah aktif yang cocok dengan "' . $assignSearch . '".'
                                            : 'Semua nasabah aktif sudah ditugaskan ke kolektor ini.' }}
                                    </p>
                                    @if (!empty($assignSearch))
                                        <button
                                            type="button"
                                            wire:click="$set('assignSearch', '')"
                                            class="inline-flex h-7 items-center rounded-[6px] border border-hairline bg-surface-2 px-2.5 text-xs font-medium text-ink hover:bg-surface cursor-pointer"
                                        >
                                            Reset pencarian
                                        </button>
                                    @endif
                                </div>
                            @endforelse
                        </div>

                        @error('assignNasabahId') <p class="text-xs font-medium text-danger">{{ $message }}</p> @enderror

                        <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                            @php
                                $selectedNasabah = collect($availableNasabah)->first(fn ($n) => (string) $n->user_id === (string) $assignNasabahId);
                            @endphp
                            <span class="text-xs text-mute truncate">
                                @if ($selectedNasabah)
                                    Terpilih: <b class="font-medium text-ink">{{ $selectedNasabah->nama }}</b>
                                @else
                                    Pilih salah satu nasabah di atas
                                @endif
                            </span>
                            <button
                                type="button"
                                wire:click="assignNasabah"
                                {{ empty($assignNasabahId) ? 'disabled' : '' }}
                                class="min-h-11 sm:min-h-0 sm:h-9 inline-flex items-center justify-center rounded-[8px] bg-accent px-4 text-xs font-semibold text-accent-foreground transition hover:opacity-90 disabled:opacity-50 cursor-pointer shrink-0"
                            >
                                Tugaskan
                            </button>
                        </div>
                    </section>
                </div>

                <div class="flex justify-end border-t border-hairline bg-surface px-5 py-3.5">
                    <button
                        type="button"
                        wire:click="$set('showAssign', false)"
                        class="min-h-11 md:min-h-0 h-9 rounded-[8px] border border-hairline bg-surface px-4 text-xs font-medium text-ink transition hover:border-hairline-strong hover:bg-surface-2 cursor-pointer"
                    >
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- Modal Konfirmasi Reset PIN --}}
    @if ($tampilKonfirmasiResetPin)
        <div
            class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
            role="dialog"
            aria-modal="true"
            aria-labelledby="modal-reset-pin-kolektor-title"
        >
            <div wire:click="$set('tampilKonfirmasiResetPin', false)" class="fixed inset-0 bg-black/45 transition-opacity cursor-pointer" aria-hidden="true"></div>
            <div class="relative z-10 my-auto w-full max-w-md overflow-hidden rounded-[14px] border border-hairline bg-surface shadow-lg">
                <div class="flex items-start justify-between gap-3 border-b border-hairline px-5 py-4">
                    <div>
                        <h3 id="modal-reset-pin-kolektor-title" class="text-base font-semibold text-ink">Reset PIN?</h3>
                        <p class="mt-0.5 text-xs text-mute">Tindakan ini memerlukan konfirmasi admin.</p>
                    </div>
                    <button
                        type="button"
                        wire:click="$set('tampilKonfirmasiResetPin', false)"
                        class="flex size-8 shrink-0 items-center justify-center rounded-[8px] border border-hairline text-mute transition hover:bg-surface-2 hover:text-ink cursor-pointer"
                        aria-label="Tutup modal"
                    >
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="p-5 space-y-2">
                    <p class="text-xs leading-relaxed text-body">
                        PIN pengguna akan diganti menjadi PIN acak baru dan seluruh sesi aktifnya dihentikan. Pengguna wajib mengganti PIN setelah login berikutnya.
                    </p>
                    @error('reset_pin') <p class="text-xs font-medium text-danger">{{ $message }}</p> @enderror
                </div>

                <div class="flex justify-end gap-2 border-t border-hairline bg-surface px-5 py-3.5">
                    <button
                        type="button"
                        wire:click="$set('tampilKonfirmasiResetPin', false)"
                        class="min-h-11 md:min-h-0 h-9 rounded-[8px] border border-hairline bg-surface px-4 text-xs font-medium text-ink transition hover:border-hairline-strong hover:bg-surface-2 cursor-pointer"
                    >
                        Batal
                    </button>
                    <button
                        type="button"
                        wire:click="resetPin"
                        class="min-h-11 md:min-h-0 h-9 rounded-[8px] bg-danger px-4 text-xs font-semibold text-white transition hover:opacity-90 cursor-pointer"
                    >
                        Reset PIN
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
