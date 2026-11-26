<div class="space-y-5" data-portal="admin">
    {{-- Header Halaman --}}
    <x-admin.page-header
        breadcrumb="Sistem"
        title="Pengaturan Sistem"
        subtitle="Kelola kebijakan transaksi, batas kas lapangan, integrasi WhatsApp, keamanan data, dan akun admin."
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
                href="{{ route('admin.log.index') }}"
                wire:navigate
                class="min-h-11 md:min-h-0 h-[38px] inline-flex items-center justify-center rounded-[10px] border border-hairline bg-surface px-3.5 text-xs font-semibold text-ink hover:border-hairline-strong hover:bg-surface-2 transition-colors"
            >
                Log Aktivitas
            </a>
        </x-slot:actions>
    </x-admin.page-header>

    {{-- Banner Notifikasi Flash --}}
    @if (session('status'))
        <div class="flex items-center gap-2.5 rounded-[10px] border border-primary/20 bg-primary-soft px-4 py-3 text-xs font-medium text-on-primary-soft" data-test="flash-status">
            <flux:icon.check-circle class="size-4 shrink-0" />
            <span>{{ session('status') }}</span>
        </div>
    @endif
    @if (session('success'))
        <div class="flex items-center gap-2.5 rounded-[10px] border border-primary/20 bg-primary-soft px-4 py-3 text-xs font-medium text-on-primary-soft" data-test="flash-sukses">
            <flux:icon.check-circle class="size-4 shrink-0" />
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="flex items-center gap-2.5 rounded-[10px] border border-danger/20 bg-danger-soft px-4 py-3 text-xs font-medium text-danger-deep dark:bg-dark-danger-soft dark:text-dark-danger-text" data-test="flash-error">
            <flux:icon.exclamation-circle class="size-4 shrink-0" />
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- Navigasi Tab Pengaturan --}}
    @php
        $tabOptions = [
            'umum' => 'Umum',
            'admin' => 'Admin & Peran',
            'whatsapp' => 'WhatsApp',
            'backup' => 'Backup & Keamanan',
            'akun' => 'Akun Saya',
        ];
    @endphp
    <div class="overflow-x-auto pb-0.5" role="tablist" aria-label="Bagian Pengaturan">
        <div class="inline-flex flex-wrap gap-1 rounded-[12px] border border-hairline bg-surface-2 p-1">
            @foreach ($tabOptions as $key => $label)
                <button
                    type="button"
                    wire:click="setTab('{{ $key }}')"
                    role="tab"
                    aria-selected="{{ $activeTab === $key ? 'true' : 'false' }}"
                    @class([
                        'min-h-10 md:min-h-0 h-[34px] rounded-[9px] px-3.5 text-xs whitespace-nowrap transition-colors cursor-pointer select-none',
                        'bg-surface font-semibold text-ink shadow-xs' => $activeTab === $key,
                        'font-medium text-mute hover:text-ink' => $activeTab !== $key,
                    ])
                >
                    {{ $label }}
                </button>
            @endforeach
        </div>
    </div>

    {{-- Tab 1: Umum --}}
    @if ($activeTab === 'umum')
        <form wire:submit="simpanKonfigurasi" class="space-y-4">
            {{-- Seksi 1: Identitas & Kontak --}}
            <div class="overflow-hidden rounded-[14px] border border-hairline bg-surface">
                <div class="border-b border-hairline px-5 py-3.5">
                    <h2 class="text-sm font-semibold text-ink">Identitas &amp; Bantuan Layanan</h2>
                    <p class="text-xs text-mute mt-0.5">Informasi utama instansi dan kontak resmi yang ditampilkan kepada nasabah.</p>
                </div>
                <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-x-6">
                    <div>
                        <label class="block text-xs font-medium text-ink mb-1.5">Nama Koperasi / Instansi</label>
                        <input
                            type="text"
                            wire:model="namaProdukDefault"
                            placeholder="Koperasi Sejahtera Bersama"
                            class="h-[38px] w-full rounded-[10px] border border-hairline bg-surface-2 px-3 text-xs text-ink placeholder:text-mute focus:border-ink focus:bg-surface focus:outline-none focus:ring-1 focus:ring-accent transition-colors"
                        />
                        @error('namaProdukDefault') <p class="mt-1 text-xs text-danger dark:text-dark-danger-text">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-ink mb-1.5">Nomor WhatsApp bantuan</label>
                        <input
                            type="text"
                            wire:model="nomorWaBantuan"
                            placeholder="6281234567890"
                            class="h-[38px] w-full rounded-[10px] border border-hairline bg-surface-2 px-3 text-xs text-ink placeholder:text-mute tabular-nums focus:border-ink focus:bg-surface focus:outline-none focus:ring-1 focus:ring-accent transition-colors"
                        />
                        @error('nomorWaBantuan') <p class="mt-1 text-xs text-danger dark:text-dark-danger-text">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            {{-- Seksi 2: Aturan Penarikan & Toleransi --}}
            <div class="overflow-hidden rounded-[14px] border border-hairline bg-surface">
                <div class="border-b border-hairline px-5 py-3.5">
                    <h2 class="text-sm font-semibold text-ink">Aturan Penarikan &amp; Toleransi Setoran</h2>
                    <p class="text-xs text-mute mt-0.5">Ambang batas minimum penarikan, persetujuan ganda, serta toleransi keterlambatan paket.</p>
                </div>
                <div class="p-5 grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-x-6">
                    <div>
                        <label class="block text-xs font-medium text-ink mb-1.5">Nominal penarikan minimal (Rp)</label>
                        <input
                            type="number"
                            wire:model="penarikanMinimal"
                            placeholder="10000"
                            class="h-[38px] w-full rounded-[10px] border border-hairline bg-surface-2 px-3 text-xs text-ink placeholder:text-mute tabular-nums focus:border-ink focus:bg-surface focus:outline-none focus:ring-1 focus:ring-accent transition-colors"
                        />
                        @error('penarikanMinimal') <p class="mt-1 text-xs text-danger dark:text-dark-danger-text">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-ink mb-1.5">Batas Persetujuan Ganda Penarikan (Rp, 0 = nonaktif)</label>
                        <input
                            type="number"
                            wire:model="penarikanBatasDuaApprover"
                            placeholder="400000"
                            class="h-[38px] w-full rounded-[10px] border border-hairline bg-surface-2 px-3 text-xs text-ink placeholder:text-mute tabular-nums focus:border-ink focus:bg-surface focus:outline-none focus:ring-1 focus:ring-accent transition-colors"
                        />
                        @error('penarikanBatasDuaApprover') <p class="mt-1 text-xs text-danger dark:text-dark-danger-text">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-ink mb-1.5">Batas toleransi keterlambatan setoran (hari)</label>
                        <input
                            type="number"
                            wire:model="batasToleransiHari"
                            placeholder="3"
                            class="h-[38px] w-full rounded-[10px] border border-hairline bg-surface-2 px-3 text-xs text-ink placeholder:text-mute tabular-nums focus:border-ink focus:bg-surface focus:outline-none focus:ring-1 focus:ring-accent transition-colors"
                        />
                        @error('batasToleransiHari') <p class="mt-1 text-xs text-danger dark:text-dark-danger-text">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-ink mb-1.5">Batas jam masuk terlambat (absen kolektor)</label>
                        <input
                            type="time"
                            wire:model="batasJamTerlambatAbsen"
                            class="h-[38px] w-full rounded-[10px] border border-hairline bg-surface-2 px-3 text-xs text-ink placeholder:text-mute tabular-nums focus:border-ink focus:bg-surface focus:outline-none focus:ring-1 focus:ring-accent transition-colors"
                        />
                        <p class="mt-1 text-[11px] text-mute">Kolektor yang absen masuk setelah jam ini ditandai terlambat.</p>
                        @error('batasJamTerlambatAbsen') <p class="mt-1 text-xs text-danger dark:text-dark-danger-text">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-ink mb-1.5">Batas maksimal absen keluar otomatis</label>
                        <input
                            type="time"
                            wire:model="absenJamCheckoutOtomatis"
                            class="h-[38px] w-full rounded-[10px] border border-hairline bg-surface-2 px-3 text-xs text-ink placeholder:text-mute tabular-nums focus:border-ink focus:bg-surface focus:outline-none focus:ring-1 focus:ring-accent transition-colors"
                        />
                        <p class="mt-1 text-[11px] text-mute">Jika kolektor lupa absen keluar, sistem menutup absen pada jam ini.</p>
                        @error('absenJamCheckoutOtomatis') <p class="mt-1 text-xs text-danger dark:text-dark-danger-text">{{ $message }}</p> @enderror
                    </div>

                    @if ($peringatanDuaApprover)
                        <div class="sm:col-span-3 flex items-start gap-2.5 rounded-[12px] border border-warning/30 bg-warning-soft px-4 py-3 text-xs text-warning-deep">
                            <flux:icon.exclamation-triangle class="size-4 shrink-0 mt-0.5" />
                            <span>Fitur persetujuan ganda tidak berlaku karena jumlah admin aktif belum memenuhi syarat. Minimal {{ \App\Livewire\Admin\ApprovalPenarikan::MINIMAL_ADMIN_PERSETUJUAN_GANDA }} admin diperlukan agar persetujuan ganda dapat berjalan.</span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Seksi 3: Pengawasan Kas & Penarikan Offline Kolektor --}}
            <div class="overflow-hidden rounded-[14px] border border-hairline bg-surface">
                <div class="border-b border-hairline px-5 py-3.5">
                    <h2 class="text-sm font-semibold text-ink">Pengawasan Kas &amp; Penarikan Offline Kolektor</h2>
                    <p class="text-xs text-mute mt-0.5">Pengendalian limit uang tunai kolektor di lapangan dan batas verifikasi offline.</p>
                </div>
                <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-x-6">
                    <div>
                        <label class="block text-xs font-medium text-ink mb-1.5">Batas kas kolektor (Rp, 0 = nonaktif)</label>
                        <input
                            type="number"
                            wire:model="batasKasKolektor"
                            placeholder="5000000"
                            class="h-[38px] w-full rounded-[10px] border border-hairline bg-surface-2 px-3 text-xs text-ink placeholder:text-mute tabular-nums focus:border-ink focus:bg-surface focus:outline-none focus:ring-1 focus:ring-accent transition-colors"
                        />
                        @error('batasKasKolektor') <p class="mt-1 text-xs text-danger dark:text-dark-danger-text">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-ink mb-1.5">Batas umur kas kolektor (hari, 0 = nonaktif)</label>
                        <input
                            type="number"
                            wire:model="batasHariKas"
                            placeholder="7"
                            class="h-[38px] w-full rounded-[10px] border border-hairline bg-surface-2 px-3 text-xs text-ink placeholder:text-mute tabular-nums focus:border-ink focus:bg-surface focus:outline-none focus:ring-1 focus:ring-accent transition-colors"
                        />
                        @error('batasHariKas') <p class="mt-1 text-xs text-danger dark:text-dark-danger-text">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium text-ink mb-1.5">Izinkan kas kolektor minus (D13)</label>
                        <select
                            wire:model="izinkanKasMinus"
                            class="h-[38px] w-full rounded-[10px] border border-hairline bg-surface-2 px-3 text-xs text-ink focus:border-ink focus:bg-surface focus:outline-none focus:ring-1 focus:ring-accent transition-colors"
                        >
                            <option value="false">Tidak, penarikan tunai ditolak bila kas kurang</option>
                            <option value="true">Ya, penarikan tunai tetap boleh meski kas minus</option>
                        </select>
                        @error('izinkanKasMinus') <p class="mt-1 text-xs text-danger dark:text-dark-danger-text">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-ink mb-1.5">Batas penarikan offline langsung per transaksi (Rp)</label>
                        <input
                            type="number"
                            wire:model="offlineBatasLangsung"
                            placeholder="1000000"
                            class="h-[38px] w-full rounded-[10px] border border-hairline bg-surface-2 px-3 text-xs text-ink placeholder:text-mute tabular-nums focus:border-ink focus:bg-surface focus:outline-none focus:ring-1 focus:ring-accent transition-colors"
                        />
                        @error('offlineBatasLangsung') <p class="mt-1 text-xs text-danger dark:text-dark-danger-text">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-ink mb-1.5">Batas penarikan offline langsung per hari per kolektor (Rp)</label>
                        <input
                            type="number"
                            wire:model="offlineBatasHarian"
                            placeholder="3000000"
                            class="h-[38px] w-full rounded-[10px] border border-hairline bg-surface-2 px-3 text-xs text-ink placeholder:text-mute tabular-nums focus:border-ink focus:bg-surface focus:outline-none focus:ring-1 focus:ring-accent transition-colors"
                        />
                        @error('offlineBatasHarian') <p class="mt-1 text-xs text-danger dark:text-dark-danger-text">{{ $message }}</p> @enderror
                    </div>

                    @if ($peringatanOfflineLangsung)
                        <div class="sm:col-span-2 flex items-start gap-2.5 rounded-[12px] border border-warning/30 bg-warning-soft px-4 py-3 text-xs text-warning-deep">
                            <flux:icon.exclamation-triangle class="size-4 shrink-0 mt-0.5" />
                            <span>Penarikan offline langsung aktif, tetapi batas persetujuan ganda nonaktif atau jumlah admin kurang dari {{ \App\Livewire\Admin\ApprovalPenarikan::MINIMAL_ADMIN_PERSETUJUAN_GANDA }}. Penarikan besar bisa selesai tanpa pengawasan ganda.</span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Footer Simpan Konfigurasi --}}
            <div class="flex flex-wrap items-center justify-between gap-3 rounded-[14px] border border-hairline bg-surface px-5 py-3.5">
                <span class="text-xs text-mute">Perubahan langsung diterapkan untuk transaksi dan pengajuan baru.</span>
                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    wire:target="simpanKonfigurasi"
                    class="min-h-11 md:min-h-0 h-[38px] inline-flex items-center justify-center rounded-[10px] bg-accent px-5 text-xs font-semibold text-accent-foreground hover:opacity-90 active:scale-[0.98] transition cursor-pointer disabled:opacity-60"
                >
                    Simpan Konfigurasi
                </button>
            </div>
        </form>
    @endif

    {{-- Tab 2: Admin & Peran --}}
    @if ($activeTab === 'admin')
        @php
            $minimalAdminGanda = \App\Livewire\Admin\ApprovalPenarikan::MINIMAL_ADMIN_PERSETUJUAN_GANDA;
            $jumlahAdmin = $daftarAdmin->count();
        @endphp
        <div class="overflow-hidden rounded-[14px] border border-hairline bg-surface">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-hairline px-5 py-3.5">
                <div>
                    <h2 class="text-sm font-semibold text-ink">Akun Admin</h2>
                    <p class="text-xs text-mute mt-0.5">Daftar pengguna dengan peran admin di sistem ini.</p>
                </div>
                <span @class([
                    'rounded-full px-2.5 py-0.5 text-xs font-medium tabular-nums',
                    'bg-primary-soft text-on-primary-soft' => $jumlahAdmin >= $minimalAdminGanda,
                    'bg-warning-soft text-warning-deep' => $jumlahAdmin < $minimalAdminGanda,
                ])>
                    {{ $jumlahAdmin }} admin terdaftar
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="hidden md:table w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-hairline bg-surface-2">
                            <th class="px-4 py-2.5 text-xs font-medium text-mute">Nama</th>
                            <th class="px-4 py-2.5 text-xs font-medium text-mute">No. HP</th>
                            <th class="px-4 py-2.5 text-xs font-medium text-mute">Peran</th>
                            <th class="px-4 py-2.5 text-right text-xs font-medium text-mute">Sesi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-hairline">
                        @foreach ($daftarAdmin as $admin)
                            <tr wire:key="admin-row-{{ $admin->id }}" class="transition-colors hover:bg-surface-2/40">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="flex size-8 shrink-0 items-center justify-center rounded-[8px] border border-hairline bg-surface-2 text-xs font-semibold text-ink uppercase">
                                            {{ Str::substr($admin->name ?? 'A', 0, 2) }}
                                        </div>
                                        <span class="text-sm font-medium text-ink">{{ $admin->name }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-xs text-body font-mono tabular-nums">{{ $admin->no_hp ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center rounded-full bg-surface-2 px-2.5 py-0.5 text-xs font-medium text-ink">Admin</span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    @if ($admin->id === auth()->id())
                                        <span class="inline-flex items-center rounded-full bg-primary-soft px-2.5 py-0.5 text-xs font-semibold text-on-primary-soft">Anda</span>
                                    @else
                                        <span class="text-xs text-mute">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div data-test="kartu-tabel" class="divide-y divide-hairline md:hidden">
                @foreach ($daftarAdmin as $admin)
                    <div wire:key="admin-card-{{ $admin->id }}" class="p-4 flex items-center justify-between gap-3">
                        <div class="flex min-w-0 items-center gap-3">
                            <div class="flex size-8 shrink-0 items-center justify-center rounded-[8px] border border-hairline bg-surface-2 text-xs font-semibold text-ink uppercase">
                                {{ Str::substr($admin->name ?? 'A', 0, 2) }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-ink truncate">{{ $admin->name }}</p>
                                <p class="text-xs font-mono text-mute tabular-nums">{{ $admin->no_hp ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="flex shrink-0 items-center gap-1.5">
                            @if ($admin->id === auth()->id())
                                <span class="inline-flex items-center rounded-full bg-primary-soft px-2.5 py-0.5 text-xs font-semibold text-on-primary-soft">Anda</span>
                            @endif
                            <span class="inline-flex items-center rounded-full bg-surface-2 px-2.5 py-0.5 text-xs font-medium text-ink">Admin</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Tab 3: Integrasi WhatsApp --}}
    @if ($activeTab === 'whatsapp')
        <div class="space-y-4">
            <form wire:submit="simpanWhatsApp" class="overflow-hidden rounded-[14px] border border-hairline bg-surface">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-hairline px-5 py-3.5">
                    <div>
                        <h2 class="text-sm font-semibold text-ink">Konfigurasi WhatsApp</h2>
                        <p class="text-xs text-mute mt-0.5">Pengaturan gateway notifikasi otomatis untuk pesan transaksi dan pengingat.</p>
                    </div>
                    @if (! $waApiKeyTersimpan)
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-warning-soft px-2.5 py-0.5 text-xs font-medium text-warning-deep">
                            <span class="size-1.5 rounded-full bg-warning inline-block"></span>
                            Belum terhubung
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-primary-soft px-2.5 py-0.5 text-xs font-medium text-on-primary-soft">
                            <span class="size-1.5 rounded-full bg-primary inline-block"></span>
                            WhatsApp terhubung
                        </span>
                    @endif
                </div>

                <div class="p-5 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-ink mb-1.5">Provider WhatsApp</label>
                            <select
                                wire:model="waProvider"
                                class="h-[38px] w-full rounded-[10px] border border-hairline bg-surface-2 px-3 text-xs text-ink focus:border-ink focus:bg-surface focus:outline-none focus:ring-1 focus:ring-accent transition-colors"
                            >
                                <option value="">Pilih provider...</option>
                                <option value="fonnte">Fonnte</option>
                                <option value="wablas">Wablas</option>
                                <option value="official">WhatsApp Business API (Official)</option>
                            </select>
                            @error('waProvider') <p class="mt-1 text-xs text-danger dark:text-dark-danger-text">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-ink mb-1.5">API Key</label>
                            <input
                                type="password"
                                wire:model="waApiKey"
                                placeholder="{{ $waApiKeyTersimpan ? '•••••••• (isi untuk mengganti)' : 'Masukkan API Key dari provider Anda' }}"
                                class="h-[38px] w-full rounded-[10px] border border-hairline bg-surface-2 px-3 text-xs text-ink placeholder:text-mute focus:border-ink focus:bg-surface focus:outline-none focus:ring-1 focus:ring-accent transition-colors"
                            />
                            @error('waApiKey') <p class="mt-1 text-xs text-danger dark:text-dark-danger-text">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="flex justify-end pt-1">
                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            wire:target="simpanWhatsApp"
                            class="min-h-11 md:min-h-0 h-[38px] inline-flex items-center justify-center rounded-[10px] bg-accent px-5 text-xs font-semibold text-accent-foreground hover:opacity-90 active:scale-[0.98] transition cursor-pointer disabled:opacity-60"
                        >
                            Simpan Konfigurasi WhatsApp
                        </button>
                    </div>
                </div>
            </form>

            <div class="overflow-hidden rounded-[14px] border border-hairline bg-surface">
                <div class="border-b border-hairline px-5 py-3.5">
                    <h2 class="text-sm font-semibold text-ink">Uji Coba Pengiriman</h2>
                    <p class="text-xs text-mute mt-0.5">Kirim pesan uji coba untuk memastikan integrasi berjalan dengan baik.</p>
                </div>

                <div class="p-5 flex flex-col sm:flex-row items-stretch sm:items-end gap-3">
                    <div class="flex-1">
                        <label class="block text-xs font-medium text-ink mb-1.5">Nomor WhatsApp tujuan</label>
                        <input
                            type="text"
                            wire:model="waTestNumber"
                            placeholder="628xxxxxxxxxx"
                            class="h-[38px] w-full rounded-[10px] border border-hairline bg-surface-2 px-3 text-xs text-ink placeholder:text-mute tabular-nums focus:border-ink focus:bg-surface focus:outline-none focus:ring-1 focus:ring-accent transition-colors"
                        />
                        @error('waTestNumber') <p class="mt-1 text-xs text-danger dark:text-dark-danger-text">{{ $message }}</p> @enderror
                    </div>
                    <button
                        type="button"
                        wire:click="kirimPesanUjiCoba"
                        wire:loading.attr="disabled"
                        wire:target="kirimPesanUjiCoba"
                        class="min-h-11 md:min-h-0 h-[38px] inline-flex items-center justify-center rounded-[10px] border border-hairline bg-surface px-4 text-xs font-semibold text-ink hover:border-hairline-strong hover:bg-surface-2 active:scale-[0.98] transition cursor-pointer disabled:opacity-60"
                    >
                        Kirim pesan uji coba
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- Tab 4: Backup & Keamanan --}}
    @if ($activeTab === 'backup')
        <div class="grid gap-4 md:grid-cols-2">
            <div class="overflow-hidden rounded-[14px] border border-hairline bg-surface flex flex-col justify-between">
                <div>
                    <div class="border-b border-hairline px-5 py-3.5">
                        <h2 class="text-sm font-semibold text-ink">Backup Database</h2>
                        <p class="text-xs text-mute mt-0.5">Unduh salinan cadangan basis data secara instan.</p>
                    </div>
                    <div class="p-5 space-y-4">
                        <div class="rounded-[10px] border border-hairline bg-surface-2 px-3.5 py-2.5 text-xs text-mute">
                            @if ($backupTerakhir)
                                Backup terakhir: <span class="font-semibold text-ink tabular-nums">{{ $backupTerakhir }}</span>
                            @else
                                Belum pernah backup
                            @endif
                        </div>

                        <button
                            type="button"
                            wire:click="backupSekarang"
                            wire:loading.attr="disabled"
                            wire:target="backupSekarang"
                            class="min-h-11 md:min-h-0 h-[38px] inline-flex items-center justify-center rounded-[10px] bg-accent px-5 text-xs font-semibold text-accent-foreground hover:opacity-90 active:scale-[0.98] transition cursor-pointer disabled:opacity-60"
                        >
                            Backup sekarang
                        </button>

                        <p class="text-xs text-mute leading-relaxed">
                            File backup akan diunduh dalam format <code class="font-mono text-ink">.sql</code>. Pastikan utilitas <code class="font-mono text-ink">mysqldump</code> tersedia di server.
                        </p>
                    </div>
                </div>
            </div>

            <div class="overflow-hidden rounded-[14px] border border-hairline bg-surface flex flex-col justify-between">
                <div>
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-hairline px-5 py-3.5">
                        <div>
                            <h2 class="text-sm font-semibold text-ink">Retensi Log Aktivitas</h2>
                            <p class="text-xs text-mute mt-0.5">Log yang lebih lama dari periode ini dibersihkan otomatis.</p>
                        </div>
                        <a href="{{ route('admin.log.index') }}" wire:navigate class="text-xs font-medium text-primary hover:underline">
                            Lihat Log &rarr;
                        </a>
                    </div>
                    <form wire:submit="simpanRetensiLog" class="p-5 flex flex-col sm:flex-row items-stretch sm:items-end gap-3">
                        <div class="flex-1">
                            <label class="block text-xs font-medium text-ink mb-1.5">Retensi log</label>
                            <select
                                wire:model="retensiLogBulan"
                                class="h-[38px] w-full rounded-[10px] border border-hairline bg-surface-2 px-3 text-xs text-ink focus:border-ink focus:bg-surface focus:outline-none focus:ring-1 focus:ring-accent transition-colors"
                            >
                                <option value="3">3 bulan</option>
                                <option value="6">6 bulan</option>
                                <option value="12">12 bulan</option>
                                <option value="24">24 bulan</option>
                            </select>
                        </div>
                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            wire:target="simpanRetensiLog"
                            class="min-h-11 md:min-h-0 h-[38px] inline-flex items-center justify-center rounded-[10px] border border-hairline bg-surface px-5 text-xs font-semibold text-ink hover:border-hairline-strong hover:bg-surface-2 active:scale-[0.98] transition cursor-pointer disabled:opacity-60"
                        >
                            Simpan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- Tab 5: Akun Saya --}}
    @if ($activeTab === 'akun')
        <div class="overflow-hidden rounded-[14px] border border-hairline bg-surface">
            {{-- Ringkasan Profil Aktif --}}
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-hairline px-5 py-4 bg-surface-2/40">
                <div class="flex items-center gap-3.5 min-w-0">
                    @if (auth()->user()->foto_profil_path)
                        <img
                            src="{{ asset('storage/' . auth()->user()->foto_profil_path) }}"
                            alt="Foto Profil"
                            class="size-11 rounded-[10px] object-cover border border-hairline shrink-0"
                        />
                    @else
                        <div class="flex size-11 shrink-0 items-center justify-center rounded-[10px] border border-hairline bg-surface text-sm font-semibold text-ink uppercase">
                            {{ auth()->user()->initials() }}
                        </div>
                    @endif
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-ink truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs font-mono text-mute tabular-nums">{{ auth()->user()->no_hp ?? '-' }}</p>
                    </div>
                </div>
                <span class="inline-flex items-center rounded-full bg-primary-soft px-2.5 py-0.5 text-xs font-semibold text-on-primary-soft">
                    Admin Aktif
                </span>
            </div>

            <div class="divide-y divide-hairline">
                <button
                    type="button"
                    wire:click="bukaModalProfil"
                    class="min-h-11 flex w-full items-center justify-between px-5 py-4 text-left transition-colors hover:bg-surface-2/50 cursor-pointer"
                >
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-semibold text-ink">Edit Profil Saya</p>
                        <span class="block text-xs text-mute mt-0.5">Ubah nama dan foto profil akun admin Anda</span>
                    </div>
                    <flux:icon.chevron-right class="size-4 text-mute shrink-0" />
                </button>

                <button
                    type="button"
                    wire:click="bukaModalPin"
                    class="min-h-11 flex w-full items-center justify-between px-5 py-4 text-left transition-colors hover:bg-surface-2/50 cursor-pointer"
                >
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-semibold text-ink">Ganti PIN Saya</p>
                        <span class="block text-xs text-mute mt-0.5">Perbarui PIN keamanan 6 digit akun Anda</span>
                    </div>
                    <flux:icon.chevron-right class="size-4 text-mute shrink-0" />
                </button>

                <button
                    type="button"
                    wire:click="bukaModalTema"
                    class="min-h-11 flex w-full items-center justify-between px-5 py-4 text-left transition-colors hover:bg-surface-2/50 cursor-pointer"
                >
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-semibold text-ink">Tampilan (Terang/Gelap)</p>
                        <span class="block text-xs text-mute mt-0.5">Ubah preferensi tema tampilan aplikasi</span>
                    </div>
                    <flux:icon.chevron-right class="size-4 text-mute shrink-0" />
                </button>

                <button
                    type="button"
                    wire:click="logout"
                    class="min-h-11 flex w-full items-center justify-between px-5 py-4 text-left transition-colors hover:bg-surface-2/50 cursor-pointer"
                >
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-semibold text-ink">Keluar akun</p>
                        <span class="block text-xs text-mute mt-0.5">Akhiri sesi admin Anda pada perangkat ini</span>
                    </div>
                    <flux:icon.arrow-right-start-on-rectangle class="size-4 text-mute shrink-0" />
                </button>
            </div>
        </div>
    @endif

    {{-- Modal Edit Profil Saya --}}
    @if ($showModalProfil)
        <x-admin.dialog
            title="Edit Profil Saya"
            message="Perbarui nama dan foto profil akun admin Anda."
            confirm-text="Simpan"
            cancel-text="Batal"
            confirm-action="simpanProfil"
            cancel-action="tutupModalProfil"
        >
            <form wire:submit.prevent="simpanProfil" class="space-y-3.5 text-left">
                <div class="flex items-center gap-3.5 pb-3 border-b border-hairline">
                    @if ($profilFoto)
                        <img src="{{ $profilFoto->temporaryUrl() }}" alt="Preview Foto" class="size-14 rounded-full object-cover border border-hairline shrink-0">
                    @elseif (auth()->user()->foto_profil_path)
                        <img src="{{ asset('storage/'.auth()->user()->foto_profil_path) }}" alt="Foto Profil" class="size-14 rounded-full object-cover border border-hairline shrink-0">
                    @else
                        <div class="flex size-14 shrink-0 items-center justify-center rounded-full bg-primary-soft text-on-primary-soft font-semibold text-base border border-primary/20">
                            {{ auth()->user()->initials() }}
                        </div>
                    @endif
                    <div>
                        <label class="inline-flex items-center justify-center rounded-[8px] border border-hairline bg-surface px-3 py-1.5 text-xs font-medium text-ink hover:bg-surface-2 cursor-pointer transition">
                            Ganti Foto
                            <input type="file" wire:model="profilFoto" accept="image/*" class="hidden">
                        </label>
                        <p class="text-xs text-mute mt-1">Format JPG, PNG, atau WEBP maks. 2MB</p>
                        @error('profilFoto') <p class="text-xs text-danger dark:text-dark-danger-text mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-ink mb-1">Nama Lengkap</label>
                    <input
                        type="text"
                        wire:model="profilNama"
                        placeholder="Nama Admin"
                        class="h-[38px] w-full rounded-[10px] border border-hairline bg-surface-2 px-3 text-xs text-ink placeholder:text-mute focus:border-ink focus:bg-surface focus:outline-none focus:ring-1 focus:ring-accent"
                    />
                    @error('profilNama') <p class="mt-1 text-xs text-danger dark:text-dark-danger-text">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-ink mb-1">No. HP (Login)</label>
                    <input
                        type="text"
                        value="{{ $profilNoHp }}"
                        disabled
                        readonly
                        class="h-[38px] w-full rounded-[10px] border border-hairline bg-surface-2 px-3 text-xs text-mute cursor-not-allowed"
                    />
                    <p class="mt-1 text-xs text-mute">No. HP tidak dapat diubah karena digunakan untuk login.</p>
                </div>
            </form>
        </x-admin.dialog>
    @endif

    {{-- Modal Ganti PIN Saya --}}
    @if ($showModalPin)
        <x-admin.dialog
            title="Ganti PIN Saya"
            message="Pastikan PIN Anda aman dan mudah diingat (6 digit angka)."
            confirm-text="Simpan PIN"
            cancel-text="Batal"
            confirm-action="simpanPin"
            cancel-action="tutupModalPin"
        >
            <form wire:submit.prevent="simpanPin" class="space-y-3.5 text-left">
                <div>
                    <label class="block text-xs font-medium text-ink mb-1">PIN Saat Ini</label>
                    <input
                        type="password"
                        wire:model="current_pin"
                        maxlength="6"
                        inputmode="numeric"
                        placeholder="••••••"
                        class="h-[38px] w-full rounded-[10px] border border-hairline bg-surface-2 px-3 text-xs text-ink placeholder:text-mute tracking-widest focus:border-ink focus:bg-surface focus:outline-none focus:ring-1 focus:ring-accent"
                    />
                    @error('current_pin') <p class="mt-1 text-xs text-danger dark:text-dark-danger-text">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-ink mb-1">PIN Baru (6 angka)</label>
                    <input
                        type="password"
                        wire:model="pin"
                        maxlength="6"
                        inputmode="numeric"
                        placeholder="••••••"
                        class="h-[38px] w-full rounded-[10px] border border-hairline bg-surface-2 px-3 text-xs text-ink placeholder:text-mute tracking-widest focus:border-ink focus:bg-surface focus:outline-none focus:ring-1 focus:ring-accent"
                    />
                    @error('pin') <p class="mt-1 text-xs text-danger dark:text-dark-danger-text">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-ink mb-1">Konfirmasi PIN Baru</label>
                    <input
                        type="password"
                        wire:model="pin_confirmation"
                        maxlength="6"
                        inputmode="numeric"
                        placeholder="••••••"
                        class="h-[38px] w-full rounded-[10px] border border-hairline bg-surface-2 px-3 text-xs text-ink placeholder:text-mute tracking-widest focus:border-ink focus:bg-surface focus:outline-none focus:ring-1 focus:ring-accent"
                    />
                    @error('pin_confirmation') <p class="mt-1 text-xs text-danger dark:text-dark-danger-text">{{ $message }}</p> @enderror
                </div>
            </form>
        </x-admin.dialog>
    @endif

    {{-- Modal Tampilan (Terang/Gelap) --}}
    @if ($showModalTema)
        <x-admin.dialog
            title="Tampilan (Terang/Gelap)"
            message="Pilih preferensi tema tampilan aplikasi."
            confirm-text="Selesai"
            cancel-text="Tutup"
            confirm-action="tutupModalTema"
            cancel-action="tutupModalTema"
        >
            <div x-data class="space-y-2.5 text-left">
                <button
                    type="button"
                    @click="$flux.appearance = 'light'"
                    class="flex w-full items-center justify-between rounded-[10px] border p-3 transition cursor-pointer"
                    :class="$flux.appearance === 'light' ? 'border-primary bg-primary-soft/30 text-ink' : 'border-hairline bg-surface text-ink hover:bg-surface-2'"
                >
                    <div class="flex items-center gap-3">
                        <flux:icon.sun class="size-4.5 text-warning-deep" />
                        <div class="text-left">
                            <p class="text-xs font-semibold">Mode Terang</p>
                            <p class="text-xs text-mute">Tampilan bersih berlatar terang</p>
                        </div>
                    </div>
                    <template x-if="$flux.appearance === 'light'">
                        <flux:icon.check class="size-4 text-primary" />
                    </template>
                </button>

                <button
                    type="button"
                    @click="$flux.appearance = 'dark'"
                    class="flex w-full items-center justify-between rounded-[10px] border p-3 transition cursor-pointer"
                    :class="$flux.appearance === 'dark' ? 'border-primary bg-primary-soft/30 text-ink' : 'border-hairline bg-surface text-ink hover:bg-surface-2'"
                >
                    <div class="flex items-center gap-3">
                        <flux:icon.moon class="size-4.5 text-ink" />
                        <div class="text-left">
                            <p class="text-xs font-semibold">Mode Gelap</p>
                            <p class="text-xs text-mute">Tampilan nyaman di mata saat minim cahaya</p>
                        </div>
                    </div>
                    <template x-if="$flux.appearance === 'dark'">
                        <flux:icon.check class="size-4 text-primary" />
                    </template>
                </button>

                <button
                    type="button"
                    @click="$flux.appearance = 'system'"
                    class="flex w-full items-center justify-between rounded-[10px] border p-3 transition cursor-pointer"
                    :class="$flux.appearance === 'system' ? 'border-primary bg-primary-soft/30 text-ink' : 'border-hairline bg-surface text-ink hover:bg-surface-2'"
                >
                    <div class="flex items-center gap-3">
                        <flux:icon.computer-desktop class="size-4.5 text-mute" />
                        <div class="text-left">
                            <p class="text-xs font-semibold">Ikuti Sistem</p>
                            <p class="text-xs text-mute">Menyesuaikan dengan pengaturan sistem perangkat</p>
                        </div>
                    </div>
                    <template x-if="$flux.appearance === 'system'">
                        <flux:icon.check class="size-4 text-primary" />
                    </template>
                </button>
            </div>
        </x-admin.dialog>
    @endif

    <p class="pt-3 text-center text-xs text-mute">KawalDuit · versi alpha</p>
</div>
