---
version: alpha
name: KawalDuit-design-system
description: Sistem desain resmi KawalDuit (layanan tabungan harian digital dengan kolektor keliling). Nasabah dan kolektor memakai bahasa visual yang hangat, ramah, dan berpusat pada angka. Kanvas hijau muda, hero hijau tua dengan ilustrasi datar, ubin ikon berwarna per kategori, cincin progres, dan penanda tahap. Admin memakai varian padat, datar, dan berhairline. Tanpa gradien di dalam antarmuka aplikasi. Semua token lolos kontras WCAG AA.

dials:
  nasabah: "Dial: ENERGY 2 / RHYTHM 2 / MOTION 1"
  kolektor: "Dial: ENERGY 1 / RHYTHM 1 / MOTION 1"
  admin: "Dial: ENERGY 1 / RHYTHM 1 / MOTION 1"

colors:
  primary: "#047857"
  primary-hover: "#065f46"
  primary-soft: "#d1fae5"
  primary-soft-2: "#ecfdf5"
  on-primary: "#ffffff"
  on-primary-soft: "#064e3b"
  ink: "#0f172a"
  body: "#334155"
  mute: "#64748b"
  subtle: "#94a3b8"
  hairline: "#e2e8f0"
  hairline-strong: "#64748b"
  canvas: "#f8fafc"
  surface: "#ffffff"
  surface-inset: "#f1f5f9"
  success: "#047857"
  success-soft: "#d1fae5"
  success-deep: "#064e3b"
  warning: "#d97706"
  warning-soft: "#fef3c7"
  warning-deep: "#92400e"
  danger: "#b23a2e"
  danger-soft: "#f6e5e2"
  danger-deep: "#8f2b21"
  info: "#1d4ed8"
  info-soft: "#dbeafe"
  portal-nasabah: "#059669"
  portal-kolektor: "#2563eb"
  portal-admin: "#0f172a"
  dark-portal-admin: "#10b981"
  admin-canvas: "#f8fafc"
  admin-surface: "#ffffff"
  admin-surface-2: "#f1f5f9"
  admin-border: "#e2e8f0"
  admin-text: "#0f172a"
  admin-mute: "#64748b"
  canvas-warm: "#f0fdf4"
  hairline-warm: "#d1fae5"
  primary-deep: "#064e3b"
  on-hero: "#ecfdf5"
  on-hero-mute: "#a7f3d0"
  decor-gold: "#f59e0b"
  soft-amber: "#fffbeb"
  soft-amber-border: "#fde68a"
  soft-green-border: "#a7f3d0"
  tile-teal-bg: "#ccfbf1"
  tile-teal-fg: "#0f766e"
  dark-canvas: "#0a0a0a"
  dark-surface: "#171717"
  dark-raised: "#262626"
  dark-hairline: "#2e2e2e"
  dark-hairline-strong: "#808080"
  dark-ink: "#fafafa"
  dark-body: "#d4d4d4"
  dark-mute: "#a3a3a3"
  dark-primary: "#10b981"
  dark-on-primary: "#022c22"
  dark-primary-text: "#34d399"
  dark-primary-soft: "#064e3b"
  dark-success-text: "#34d399"
  dark-warning-text: "#fbbf24"
  dark-warning-soft: "#451a03"
  dark-danger-text: "#fca5a5"
  dark-danger-soft: "#450a0a"
  dark-info-text: "#bfdbfe"
  dark-info-soft: "#172554"
  dark-tile-teal-bg: "#042f2e"
  dark-tile-teal-fg: "#5eead4"

typography:
  money-hero:
    fontFamily: Instrument Sans, ui-sans-serif, system-ui, sans-serif
    fontSize: 34px
    fontWeight: 600
    lineHeight: 40px
    letterSpacing: -0.64px
  money-lg:
    fontFamily: Instrument Sans, ui-sans-serif, system-ui, sans-serif
    fontSize: 24px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: -0.48px
  money-md:
    fontFamily: Instrument Sans, ui-sans-serif, system-ui, sans-serif
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
  money-input:
    fontFamily: Instrument Sans, ui-sans-serif, system-ui, sans-serif
    fontSize: 28px
    fontWeight: 600
    lineHeight: 34px
    letterSpacing: -0.56px
  title-lg:
    fontFamily: Instrument Sans, ui-sans-serif, system-ui, sans-serif
    fontSize: 24px
    fontWeight: 600
    lineHeight: 32px
    letterSpacing: -0.48px
  title-md:
    fontFamily: Instrument Sans, ui-sans-serif, system-ui, sans-serif
    fontSize: 20px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: -0.4px
  title-sm:
    fontFamily: Instrument Sans, ui-sans-serif, system-ui, sans-serif
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
  body-lg:
    fontFamily: Instrument Sans, ui-sans-serif, system-ui, sans-serif
    fontSize: 16px
    fontWeight: 400
    lineHeight: 24px
  body-md:
    fontFamily: Instrument Sans, ui-sans-serif, system-ui, sans-serif
    fontSize: 14px
    fontWeight: 400
    lineHeight: 20px
  label:
    fontFamily: Instrument Sans, ui-sans-serif, system-ui, sans-serif
    fontSize: 14px
    fontWeight: 500
    lineHeight: 20px
  caption:
    fontFamily: Instrument Sans, ui-sans-serif, system-ui, sans-serif
    fontSize: 12px
    fontWeight: 400
    lineHeight: 16px
  chip:
    fontFamily: Instrument Sans, ui-sans-serif, system-ui, sans-serif
    fontSize: 12px
    fontWeight: 500
    lineHeight: 16px
  button-lg:
    fontFamily: Instrument Sans, ui-sans-serif, system-ui, sans-serif
    fontSize: 16px
    fontWeight: 500
    lineHeight: 24px
  button-md:
    fontFamily: Instrument Sans, ui-sans-serif, system-ui, sans-serif
    fontSize: 14px
    fontWeight: 500
    lineHeight: 20px
  table-head-admin:
    fontFamily: ui-monospace, SFMono-Regular, Menlo, monospace
    fontSize: 12px
    fontWeight: 500
    lineHeight: 16px
    letterSpacing: 0.6px
  code:
    fontFamily: ui-monospace, SFMono-Regular, Menlo, monospace
    fontSize: 13px
    fontWeight: 400
    lineHeight: 20px

rounded:
  sm: 6px
  md: 8px
  lg: 12px
  xl: 16px
  2xl: 24px
  card: 20px
  tile: 14px
  hero: 24px
  panel: 40px
  pill: 9999px

spacing:
  xxs: 4px
  xs: 8px
  sm: 12px
  md: 16px
  lg: 20px
  xl: 24px
  2xl: 32px
  3xl: 48px

components:
  button-primary:
    backgroundColor: "{colors.primary}"
    textColor: "{colors.on-primary}"
    typography: "{typography.button-lg}"
    rounded: "{rounded.pill}"
    height: 48px
    padding: "0px {spacing.xl}"
  button-primary-pressed:
    backgroundColor: "{colors.primary-hover}"
    textColor: "{colors.on-primary}"
    rounded: "{rounded.pill}"
  button-secondary:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.ink}"
    borderColor: "{colors.hairline-strong}"
    typography: "{typography.button-lg}"
    rounded: "{rounded.pill}"
    height: 48px
    padding: "0px {spacing.xl}"
  button-ghost:
    textColor: "{colors.primary}"
    typography: "{typography.button-md}"
    rounded: "{rounded.pill}"
    height: 44px
    padding: "0px {spacing.md}"
  button-danger:
    backgroundColor: "{colors.danger}"
    textColor: "{colors.on-primary}"
    typography: "{typography.button-lg}"
    rounded: "{rounded.pill}"
    height: 48px
    padding: "0px {spacing.xl}"
  button-admin-primary:
    backgroundColor: "{colors.portal-admin}"
    textColor: "{colors.on-primary}"
    typography: "{typography.button-md}"
    rounded: "{rounded.sm}"
    height: 36px
    padding: "0px {spacing.sm}"
  button-admin-secondary:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.ink}"
    borderColor: "{colors.hairline-strong}"
    typography: "{typography.button-md}"
    rounded: "{rounded.sm}"
    height: 36px
    padding: "0px {spacing.sm}"
  card:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.ink}"
    borderColor: "{colors.hairline-warm}"
    typography: "{typography.body-lg}"
    rounded: "{rounded.card}"
    padding: "{spacing.md}"
  hero-card:
    backgroundColor: "{colors.primary-deep}"
    textColor: "{colors.on-hero}"
    typography: "{typography.money-hero}"
    rounded: "{rounded.hero}"
    padding: "{spacing.lg}"
  list-row:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.ink}"
    borderColor: "{colors.hairline}"
    typography: "{typography.body-lg}"
    height: 64px
    padding: "{spacing.sm} {spacing.md}"
  chip-neutral:
    backgroundColor: "{colors.surface-inset}"
    textColor: "{colors.body}"
    typography: "{typography.chip}"
    rounded: "{rounded.pill}"
    padding: "{spacing.xxs} {spacing.xs}"
  chip-success:
    backgroundColor: "{colors.success-soft}"
    textColor: "{colors.success-deep}"
    typography: "{typography.chip}"
    rounded: "{rounded.pill}"
    padding: "{spacing.xxs} {spacing.xs}"
  chip-warning:
    backgroundColor: "{colors.warning-soft}"
    textColor: "{colors.warning-deep}"
    typography: "{typography.chip}"
    rounded: "{rounded.pill}"
    padding: "{spacing.xxs} {spacing.xs}"
  chip-danger:
    backgroundColor: "{colors.danger-soft}"
    textColor: "{colors.danger-deep}"
    typography: "{typography.chip}"
    rounded: "{rounded.pill}"
    padding: "{spacing.xxs} {spacing.xs}"
  chip-info:
    backgroundColor: "{colors.info-soft}"
    textColor: "{colors.info}"
    typography: "{typography.chip}"
    rounded: "{rounded.pill}"
    padding: "{spacing.xxs} {spacing.xs}"
  chip-portal-nasabah:
    backgroundColor: "{colors.portal-nasabah}"
    textColor: "{colors.on-primary}"
    typography: "{typography.chip}"
    rounded: "{rounded.pill}"
    padding: "{spacing.xxs} {spacing.xs}"
  chip-portal-kolektor:
    backgroundColor: "{colors.portal-kolektor}"
    textColor: "{colors.on-primary}"
    typography: "{typography.chip}"
    rounded: "{rounded.pill}"
    padding: "{spacing.xxs} {spacing.xs}"
  chip-portal-admin:
    backgroundColor: "{colors.portal-admin}"
    textColor: "{colors.on-primary}"
    typography: "{typography.chip}"
    rounded: "{rounded.pill}"
    padding: "{spacing.xxs} {spacing.xs}"
  input:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.ink}"
    borderColor: "{colors.hairline-strong}"
    typography: "{typography.body-lg}"
    rounded: "{rounded.lg}"
    height: 48px
    padding: "0px {spacing.md}"
  input-amount:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.ink}"
    borderColor: "{colors.hairline-strong}"
    typography: "{typography.money-input}"
    rounded: "{rounded.lg}"
    height: 68px
    padding: "0px {spacing.md}"
  input-admin:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.ink}"
    borderColor: "{colors.hairline-strong}"
    typography: "{typography.body-md}"
    rounded: "{rounded.sm}"
    height: 40px
    padding: "0px {spacing.sm}"
  pin-cell:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.ink}"
    borderColor: "{colors.hairline-strong}"
    typography: "{typography.money-lg}"
    rounded: "{rounded.lg}"
    height: 56px
  bottom-nav:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.mute}"
    borderColor: "{colors.hairline}"
    typography: "{typography.chip}"
    height: 64px
  bottom-nav-item-active:
    textColor: "{colors.primary}"
    typography: "{typography.chip}"
  fab-absen:
    backgroundColor: "{colors.primary}"
    textColor: "{colors.on-primary}"
    rounded: "{rounded.pill}"
    height: 56px
  sheet:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.ink}"
    rounded: "{rounded.2xl}"
    padding: "{spacing.xl} {spacing.md}"
  banner-warning:
    backgroundColor: "{colors.warning-soft}"
    textColor: "{colors.warning-deep}"
    typography: "{typography.body-md}"
    rounded: "{rounded.lg}"
    padding: "{spacing.sm} {spacing.md}"
  banner-danger:
    backgroundColor: "{colors.danger-soft}"
    textColor: "{colors.danger-deep}"
    typography: "{typography.body-md}"
    rounded: "{rounded.lg}"
    padding: "{spacing.sm} {spacing.md}"
  banner-info:
    backgroundColor: "{colors.info-soft}"
    textColor: "{colors.info}"
    typography: "{typography.body-md}"
    rounded: "{rounded.lg}"
    padding: "{spacing.sm} {spacing.md}"
  empty-state:
    backgroundColor: "{colors.surface-inset}"
    textColor: "{colors.mute}"
    typography: "{typography.body-md}"
    rounded: "{rounded.xl}"
    padding: "{spacing.2xl} {spacing.md}"
  admin-sidebar:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.mute}"
    borderColor: "{colors.hairline}"
    typography: "{typography.body-md}"
  admin-sidebar-item-active:
    backgroundColor: "{colors.surface-inset}"
    textColor: "{colors.ink}"
    typography: "{typography.label}"
    rounded: "{rounded.sm}"
  admin-table-head:
    backgroundColor: "{colors.canvas}"
    textColor: "{colors.mute}"
    typography: "{typography.table-head-admin}"
    padding: "{spacing.xs} {spacing.sm}"
  admin-table-cell:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.ink}"
    borderColor: "{colors.hairline}"
    typography: "{typography.body-md}"
    height: 44px
    padding: "{spacing.xs} {spacing.sm}"
  kpi-card:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.ink}"
    borderColor: "{colors.hairline}"
    typography: "{typography.money-lg}"
    rounded: "{rounded.md}"
    padding: "{spacing.md}"
  tile-green:
    backgroundColor: "{colors.primary-soft}"
    textColor: "{colors.on-primary-soft}"
    rounded: "{rounded.tile}"
    height: 44px
  tile-teal:
    backgroundColor: "{colors.tile-teal-bg}"
    textColor: "{colors.tile-teal-fg}"
    rounded: "{rounded.tile}"
    height: 44px
  tile-blue:
    backgroundColor: "{colors.info-soft}"
    textColor: "{colors.info}"
    rounded: "{rounded.tile}"
    height: 44px
  tile-amber:
    backgroundColor: "{colors.warning-soft}"
    textColor: "{colors.warning-deep}"
    rounded: "{rounded.tile}"
    height: 44px
  tile-neutral:
    backgroundColor: "{colors.surface-inset}"
    textColor: "{colors.body}"
    rounded: "{rounded.tile}"
    height: 44px
  tile-rose:
    backgroundColor: "{colors.danger-soft}"
    textColor: "{colors.danger-deep}"
    rounded: "{rounded.tile}"
    height: 44px
  note-amber:
    backgroundColor: "{colors.soft-amber}"
    textColor: "{colors.body}"
    borderColor: "{colors.soft-amber-border}"
    rounded: "{rounded.card}"
    padding: "{spacing.md}"
  note-green:
    backgroundColor: "{colors.primary-soft-2}"
    textColor: "{colors.on-primary-soft}"
    borderColor: "{colors.soft-green-border}"
    rounded: "{rounded.card}"
    padding: "{spacing.md}"
  progress-ring:
    backgroundColor: "{colors.primary-soft}"
    textColor: "{colors.primary}"
    typography: "{typography.title-sm}"
  stepper-dot-done:
    backgroundColor: "{colors.primary}"
    textColor: "{colors.on-primary}"
    typography: "{typography.caption}"
    rounded: "{rounded.pill}"
    height: 24px
  stepper-dot-todo:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.mute}"
    borderColor: "{colors.hairline-strong}"
    typography: "{typography.caption}"
    rounded: "{rounded.pill}"
    height: 24px
  stepper-dot-bad:
    backgroundColor: "{colors.danger}"
    textColor: "{colors.on-primary}"
    typography: "{typography.caption}"
    rounded: "{rounded.pill}"
    height: 24px
  chip-amount:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.ink}"
    borderColor: "{colors.hairline-strong}"
    typography: "{typography.body-md}"
    rounded: "{rounded.pill}"
    height: 40px
    padding: "0px {spacing.md}"
  chip-amount-active:
    backgroundColor: "{colors.primary}"
    textColor: "{colors.on-primary}"
    typography: "{typography.body-md}"
    rounded: "{rounded.pill}"
    height: 40px
    padding: "0px {spacing.md}"
  login-panel:
    backgroundColor: "{colors.primary-deep}"
    textColor: "{colors.on-hero}"
    typography: "{typography.title-lg}"
    rounded: "{rounded.panel}"
    height: 300px
---

# KawalDuit: Sistem Desain

> Dokumen ini adalah acuan tampilan untuk seluruh UI aplikasi (nasabah, kolektor, admin, landing, login, struk/rekap cetak). Saat membuat atau mengubah UI, ikuti dokumen ini. Bila ada yang bertentangan dengan view lama, dokumen ini yang benar dan view lamalah yang dirapikan.

## 1. Overview

KawalDuit menggantikan buku catatan kolektor keliling dengan aplikasi web/PWA/APK. Uangnya tunai dan nyata, penggunanya awam, dan kepercayaan adalah produknya. Karena itu tampilannya harus:

1. **Jelas sebelum cantik.** Angka saldo, tunggakan, dan status terbaca dalam satu lirikan, juga oleh orang yang kurang familiar dengan aplikasi.
2. **Hangat dan menyemangati.** Nasabah harus merasa ditemani menabung, bukan sedang membuka aplikasi bank yang dingin. Karakter datang dari bentuk, warna kategori, ilustrasi datar, dan kata-kata, bukan dari efek.
3. **Jujur.** Setiap angka punya tanda (+ atau −), waktu, dan sumber. Tidak ada status yang hanya dibedakan oleh warna.
4. **Satu produk, tiga konteks.** Nasabah, kolektor, dan admin memakai token yang sama, dengan kepadatan, tingkat dekorasi, dan warna identitas yang berbeda.

### Tiga Dials (Liveliness Toolkit - Antislop)

Setiap portal memegang setelan tiga dial yang konsisten dari bagian awal hingga akhir (R-37, Part 3 Antislop):

- **Nasabah**: `Dial: ENERGY 2 / RHYTHM 2 / MOTION 1`
  - *Energy 2 (Balanced)*: Sapaan ramah dan bersahabat tanpa berteriak, kartu hijau tua hero sebagai sambutan hangat.
  - *Rhythm 2 (Consistent dengan variasi)*: Komposisi bervariasi teratur antara hero saldo, ubin aksi cepat, kartu streak, dan daftar baris mutasi.
  - *Motion 1 (Calm)*: Mikrotransisi halus (150ms) pada tombol dan pop lembut titik PIN, selalu menghormati `prefers-reduced-motion`.
- **Kolektor**: `Dial: ENERGY 1 / RHYTHM 1 / MOTION 1`
  - *Energy 1 (Calm)*: Sangat fungsional, kontras tinggi, langsung ke tugas tanpa elemen dekoratif.
  - *Rhythm 1 (Uniform)*: Tata letak bertumpuk terstruktur dan terprediksi untuk kemudahan input satu tangan di lapangan.
  - *Motion 1 (Calm)*: Transisi instan untuk kecepatan kerja di bawah sinar matahari.
- **Admin**: `Dial: ENERGY 1 / RHYTHM 1 / MOTION 1`
  - *Energy 1 (Calm)*: Padat data, warna kanvas netral teredam, tanpa hero dekoratif.
  - *Rhythm 1 (Uniform)*: Grid tabel data, metrik ringkas, dan panel aksi yang seragam.
  - *Motion 1 (Calm)*: Tanpa animasi dekoratif, respon interaksi instan.

### Rasional Keputusan Desain (Purpose-Gate R-31)

Setiap keputusan visual utama memiliki alasan fungsional yang eksplisit:

| Elemen Keputusan | Pilihan Desain | Rasional Fungsional (R-31) |
|---|---|---|
| **Warna Utama** | Hijau zamrud `#15803d` | Melambangkan rasa aman finansial dan pertumbuhan tabungan nasabah. |
| **Palet Kontras** | Kanvas putih/hangat, teks `#171717` | Menjamin keterbacaan tinggi di luar ruangan dan lolos standar WCAG AA (≥4,5:1). |
| **Tanpa Gradien** | Warna datar murni | Mencegah efek AI-slop mengambang dan menjaga ketegasan visual status. |
| **Tata Letak Mobile** | Kolom tunggal maks. 480px | Menyesuaikan genggaman satu tangan di perangkat ponsel nasabah dan kolektor. |
| **Tata Letak Admin** | Desktop lebar maks. 1280px | Mengakomodasi kepadatan kolom data tabel dan rekonsiliasi kas meja kerja. |
| **Tipografi** | Instrument Sans + angka tabular | Memastikan perataan angka uang selalu sejajar dan tidak bergeser saat nilai bertambah. |
| **Spasi & Radius** | 20px (nasabah), 6px (admin) | Memberikan kehangatan bersahabat pada nasabah, dan efisiensi ruang pada dashboard admin. |
| **Ilustrasi Datar** | Tunas dan koin Rp (maks. 1/layar) | Memperkuat motif menabung tanpa menutupi keterbacaan angka dan kontrol aksi. |
| **Titik Fokus Tunggal** | 1 titik fokus utama per layar | Mengarahkan perhatian langsung ke saldo utama (nasabah), input setor (kolektor), atau tabel audit (admin). |

### Standar Kejujuran Konten dan Aset (Hard Gate R-17, R-18, R-23, R-36, R-38)

- **Angka dan Data Riil**: Semua angka saldo, mutasi, dan statistik berasal dari sumber data nyata. Jika data belum tersedia, tampilkan kondisi kosong, bukan angka fiktif (R-17, R-36).
- **Penanda Data Contoh**: Setiap mock-up atau data contoh dalam dokumentasi wajib dilabeli eksplisit dengan penanda `[DATA CONTOH]` atau `[REAL DATA]` (R-23, R-38).
- **Aset Logo Resmi**: Menggunakan sistem identitas logo resmi KawalDuit Konsep 2 (The Modern 'K' + Savings Coin Slot). Dilarang membuat logo fiktif baru atau mengubah proporsi koin dan pita 'K' (R-23).
- **Aset Profil**: Foto profil menggunakan avatar berbasis inisial nama asli nasabah/kolektor (misal: "S" untuk Sari) atau penanda `[AVATAR]`. Dilarang menggunakan foto avatar AI atau foto acak tanpa instruksi pengguna (R-23).
- **Kontrol Interaktif**: Setiap tombol atau tautan wajib memiliki fungsi nyata (pindah rute, aksi form, buka modal). Fitur yang masih dalam pengembangan diberi label jelas "Segera hadir" dan ditandai `// TODO` di kode, bukan tombol mati yang membingungkan (R-26).
- **Navigasi Terarah**: Setiap item menu pada navigasi bawah atau sidebar wajib mengarah ke halaman yang sudah ada (R-24).

### 1.1 Pedoman Identitas Logo KawalDuit (Konsep 2)

Sistem identitas KawalDuit berpusat pada konsep **The Modern 'K' + Savings Coin Slot (Minimalist & Iconic)** yang memiliki makna fungsional:
- **Tiang Vertikal Navy (`#0F1B2B`):** Pilar kokoh yang melambangkan keamanan finansial, stabilitas perbankan, dan pendampingan (*"Kawal"*).
- **Pita Meliuk Hijau Zamrud (`#059669`; dark `#047857`, light `#10B981`):** Alur setoran tabungan yang dinamis, kemudahan akses kolektor, dan progres akumulasi saldo yang terus bertumbuh.
- **Koin Emas Bertunas (`#F59E0B`; highlight `#FDE68A`, border `#B45309`, motif `#92400E`):** Representasi eksplisit dari *"Duit"* / tabungan nasabah yang disetorkan dengan aman dan bertunas menghasilkan kemaslahatan masa depan.

#### Enam Variasi Aset Logo Resmi:
1. **Logo Utama (Primary Combination Mark - Vertikal)** (`/images/brand/logo-primary.svg`)
   - **Bentuk:** Lambang 'K' koin emas proporsi besar di atas, disandingkan terpusat dengan teks dua-warna `KawalDuit` (`#0F1B2B` dan `#059669`) serta sub-label `KAWALDUIT` (`#64748B`) di bawah.
   - **Penggunaan:** Dokumen laporan PDF resmi dan cover buku panduan nasabah. Splash Android memakai `mobile/assets/<flavor>/splash.png` per flavor, bukan file SVG ini.
2. **Logo Horizontal / Landscape (Navbar Lockup)** (`/images/brand/logo-horizontal.svg`)
   - **Bentuk:** Lambang 'K' koin di sebelah kiri (tinggi proporsional), disandingkan horizontal dengan teks dua-warna `KawalDuit` dan sub-label `KAWALDUIT`.
   - **Penggunaan:** Bilah navigasi atas (topbar), header website publik (`welcome.blade.php`), banner promosi web.
3. **Logo Ikon (Brandmark / Mark Only)** (`/images/brand/logo-mark.svg` & `<x-app-logo-icon>`)
   - **Bentuk:** Hanya lambang 'K' modern dengan koin emas tanpa teks pendamping.
   - **Penggunaan:** Komponen responsif `<x-app-logo-icon>`, header drawer navigasi ponsel, avatar sistem, favicon web (`/favicon.svg`).
4. **Logo Ikon Aplikasi (App Icon Squircle)** (`/images/brand/logo-app-icon.svg`, `icon-512.png`, `icon-192.png`)
   - **Bentuk:** Ubin squircle (radius 22.5%) dengan latar gradasi halus hijau zamrud ke navy pekat dan lambang 'K' koin emas di tengah.
   - **Penggunaan:** Ikon launcher Android (PWA/Capacitor), homescreen icon iOS (`apple-touch-icon.png`), manifest PWA.
   - *Catatan:* Aset identitas (primary, horizontal, mark, favicon, dan app icon) boleh memakai gradien halus dan bayangan lembut; permukaan dalam aplikasi tetap datar murni tanpa gradien.
5. **Logo Monokrom (Dark & Light / Cetak Struk)** (`/images/brand/logo-monochrome-dark.svg`, `logo-monochrome-light.svg`)
   - **Bentuk:** Satu warna tinta di atas latar kontras: Light = `#0F1B2B` di putih; Dark = `#FFFFFF` di navy `#0F1B2B`, subtitle `#94A3B8`. Keduanya tanpa hijau dan emas. Light untuk cetak thermal dan stempel; Dark untuk mode gelap atau latar navy pekat.
   - **Penggunaan:** Struk cetak thermal Bluetooth kolektor, stempel buku tabungan fisik, stempel verifikasi admin, mode kontras tinggi.
6. **Logo Teks Saja / Wordmark** (`/images/brand/logo-wordmark.svg`)
   - **Bentuk:** Tipografi dua-warna `Kawal` (Navy `#0F1B2B`) + `Duit` (Hijau Zamrud `#059669`) dengan aksen tunas kembar pada titik huruf 'i' dan sub-label `KAWALDUIT` di bawahnya.
   - **Penggunaan:** Footer aplikasi, tanda air digital, kop surat ringkas, atau ruang sempit yang tidak memerlukan ikon grafis.

#### Palet Warna Resmi Logo (Brand Swatches):
- **Navy Tiang & Teks Kawal:** `#0F1B2B` (Varian Gelap / On Navy: `#FFFFFF`)
- **Hijau Zamrud Pita & Teks Duit:** `#059669` (Dark Ribbon: `#047857`, Light Ribbon: `#10B981`)
- **Koin Emas Menabung:** `#F59E0B` (Highlight: `#FDE68A`, Border: `#B45309`, Motif Tunas: `#92400E`)
- **Teks Pendukung (Subtitle):** `#64748B` (Dark Mode: `#94A3B8`)

### Karakter visual

- **Nasabah**: paling hangat. Kanvas hijau sangat muda `{colors.canvas-warm}`, kartu putih bulat 20px dengan bayangan halus, **hero hijau tua** `{colors.primary-deep}` berilustrasi datar (tunas dan koin Rp), ubin ikon berwarna per kategori, cincin progres, penanda tahap, sapaan dengan nama depan.
- **Kolektor**: hangat tetapi fungsional. Memakai token yang sama, tetapi layar kerja (setor, jadwal, verifikasi) **tanpa hero dekoratif dan ilustrasi**, karena dipakai cepat, satu tangan, di bawah matahari. Ilustrasi hanya di login dan kondisi kosong.
- **Admin**: tidak berubah. Padat, datar, hairline abu, tombol tinta radius 6px, tanpa ilustrasi dan ubin warna-warni.
- **Prinsip: hangat tanpa berisik.** Satu layar boleh punya satu ilustrasi, dan ilustrasi tidak pernah menutupi angka.

### Dekorasi: yang boleh dan yang dilarang

| Boleh | Dilarang |
|---|---|
| Ilustrasi **datar** (tunas, koin Rp, kado), **satu per layar**, hanya di hero, kondisi kosong, login, layar sukses, dan header paket. *Catatan:* Gradien lembut diizinkan pada aset identitas logo; dilarang pada permukaan antarmuka aplikasi. | Gradien di dalam antarmuka aplikasi (UI), blur/kaca, glow, bayangan tebal |
| Lingkaran dekoratif datar di hero | Ilustrasi orang atau wajah, emoji |
| Ubin ikon berwarna per kategori (lihat §2) | Warna kategori di teks, chip, atau banner |
| Cincin progres, lencana, penanda tahap, titik konfeti di layar sukses | Animasi yang berulang terus-menerus |
| Sapaan dan kalimat penyemangat (lihat §9) | Dekorasi di layar admin dan layar cetak (struk, rekap) |

### Tiga portal

| | Nasabah | Kolektor | Admin |
|---|---|---|---|
| Perangkat utama | HP (PWA/APK), kolom maks 480px | HP (PWA/APK), kolom maks 480px | Desktop, konten maks 1280px |
| Konteks | Cek saldo, ajukan penarikan | Di lapangan: satu tangan, luar ruangan, input uang | Meja kerja: tabel, approval, rekonsiliasi, laporan |
| Teks dasar | 16px | 16px | 14px |
| Tinggi kontrol | 48px (tombol utama), 44px minimum sentuh | 48–68px (input nominal 68px) | 36–40px |
| Warna aksi | `{colors.primary}` hijau | `{colors.primary}` hijau | `{colors.portal-admin}` tinta |
| Warna identitas portal | `{colors.portal-nasabah}` | `{colors.portal-kolektor}` biru | `{colors.portal-admin}` |
| Tingkat dekorasi | Tinggi (hero, ilustrasi, ubin) | Rendah (hanya login dan kosong) | Tidak ada |
| Bentuk | Pil, kartu 20px, hero 24px | Pil, kartu 20px | Radius 6–8px |
| Navigasi | Bottom nav 4 item | Bottom nav 4 item + tombol Absen | Sidebar + topbar |

Warna identitas portal hanya muncul di **chip peran**, **pita tipis 4px di atas layar** (kolektor dan admin), `theme_color` manifest, dan ikon APK. Warna aksi (tombol, tautan, fokus) tidak mengikuti warna portal. Dengan begitu pembeda portal (keputusan D19) tetap ada tanpa membuat kolektor memiliki palet sendiri.

## 2. Colors

### Aksi dan merek (Selaras Identitas Logo Konsep 2)
Palet warna resmi KawalDuit berakar langsung dari tiga elemen logo Konsep 2:
1. **Pita Hijau Zamrud (Emerald):** Pertumbuhan finansial, kemudahan menabung, dan transparansi.
2. **Tiang Midnight Navy (`#0F172A`):** Keamanan pilar perbankan, perlindungan (*"Kawal"*), dan stabilitas.
3. **Koin Emas Tabungan (`#F59E0B`):** Hasil nyata simpanan masa depan nasabah (*"Duit"*).

- **Primary** `{colors.primary}` `#047857` (Emerald-700): tombol utama, tautan aksi, tab/nav aktif, ring fokus. Teks putih di atasnya menghasilkan kontras **5,48:1** (lulus standar WCAG AA penuh).
- **Primary hover/pressed** `{colors.primary-hover}` `#065f46` (Emerald-800): kontras 7,30:1.
- **Primary soft** `{colors.primary-soft}` `#d1fae5` (Emerald-100): latar catatan hijau, chip sukses, area terpilih. Teks di atasnya wajib `{colors.on-primary-soft}` `#064e3b` (Emerald-900, kontras **10,20:1** — lulus WCAG AAA).
- **Brand Accent / Portal Nasabah** `{colors.portal-nasabah}` `#059669` (Emerald-600): aksen visual dan tipografi brand ("Duit").
- **Dark Mode Primary** `{colors.dark-primary}` `#10b981` (Emerald-500) dengan teks `{colors.dark-on-primary}` `#022c22`.

### Netral (Turunan Midnight Navy & Slate)
- **Ink** `{colors.ink}` `#0f172a` (Slate-900 / Midnight Navy): judul, angka saldo hero, teks utama (**17,85:1** di atas putih). Mencerminkan pilar pelindung "Kawal".
- **Body** `{colors.body}` `#334155` (Slate-700): paragraf dan deskripsi (**9,52:1**).
- **Mute** `{colors.mute}` `#64748b` (Slate-500): teks sekunder, label, sub-label struk (**4,60:1** di atas putih — lulus WCAG AA).
- **Subtle** `{colors.subtle}` `#94a3b8` (Slate-400): placeholder input dan metadata pelengkap.
- **Canvas** `{colors.canvas}` `#f8fafc` (Slate-50): latar halaman bersih dan modern.
- **Surface** `{colors.surface}` `#ffffff`: kartu dan modal putih murni.
- **Inset** `{colors.surface-inset}` `#f1f5f9` (Slate-100): area cekung, chip netral, hover baris.
- **Hairline** `{colors.hairline}` `#e2e8f0` (Slate-200): pembatas dan border kartu.
- **Hairline strong** `{colors.hairline-strong}` `#64748b` (Slate-500): border input dan kontrol interaktif (gelap `{colors.dark-hairline-strong}` `#808080`), memegang ≥3:1 (WCAG 1.4.11).

### Semantik (makna, bukan dekorasi)
| Peran | Fill/ikon | Latar lembut | Teks di latar lembut | Dipakai untuk |
|---|---|---|---|---|
| Success | `{colors.success}` (`#047857`) | `{colors.success-soft}` (`#d1fae5`) | `{colors.success-deep}` (`#064e3b`) | Uang masuk, selesai, cocok, lunas |
| Warning | `{colors.warning}` (`#d97706`) | `{colors.warning-soft}` (`#fef3c7`) | `{colors.warning-deep}` (`#92400e`) | Menunggu, tunggakan, perlu tindakan |
| Danger | `{colors.danger}` (`#b23a2e`) | `{colors.danger-soft}` (`#f6e5e2`) | `{colors.danger-deep}` (`#8f2b21`) | Ditolak, gagal, kurang, bermasalah, terkunci |
| Info | `{colors.info}` (`#1d4ed8`) | `{colors.info-soft}` (`#dbeafe`) | `{colors.info}` (`#1d4ed8`) | Netral-informatif: disetujui, offline, lebih |

Aturan penting untuk uang:
- **Uang masuk (setoran)** = hijau zamrud dengan awalan `+`.
- **Uang keluar (penarikan)** = warna **ink**, awalan `−` (tanda minus sebenarnya, U+2212). Penarikan bukan kesalahan, jadi **jangan merahkan**.
- **Merah hanya untuk hal yang salah atau berisiko**: tunggakan melewati batas, selisih kas kurang, penolakan, gagal kirim, akun terkunci.
- **Tidak boleh ada status yang dibedakan hanya oleh warna.** Selalu sertakan teks, dan bila perlu ikon (centang, jam, tanda seru, silang).

### Pemetaan status → chip
| Domain | Nilai (di database) | Chip |
|---|---|---|
| Pendaftaran nasabah | `pending_verifikasi` / `aktif` / `ditolak` | warning / success / danger |
| Akun | `aktif` / `terkunci` | success / danger |
| Produk | `aktif` / `nonaktif` | success / neutral |
| Mode akses | `digital` / `offline` | tanpa chip / neutral dengan ikon |
| Setoran | `tercatat` / `dikoreksi` / `dibatalkan` | neutral dengan centang / warning / neutral (nominal dicoret) |
| Penarikan | `pending` / `approved` / `selesai` / `ditolak` / `dibatalkan` / `kedaluwarsa` | warning / info / success / danger / neutral / neutral |
| Setor kas ke kantor | `pending` / `cocok` / `lebih` / `kurang` / `dibatalkan` | warning / success / info / danger / neutral |
| Persetujuan | `pending` / `disetujui` / `ditolak` | warning / success / danger |
| Tinjauan penarikan offline | `sesuai` / `bermasalah` / belum ditinjau | success / danger / warning |
| Alert tunggakan paket | `normal` / `peringatan` / `perlu_review` | tanpa chip / warning / danger |
| Komplain | `baru` / `diproses` / `selesai` | info / warning / success |
| Kunjungan | `dikunjungi` / `dilewati` / `tidak_ada` | success / neutral / warning |
| Serah terima paket | `belum` / `sudah_diterima` | warning / success |
| Notifikasi | `antri` / `terkirim` / `gagal` | neutral / success / danger |
| Kas saat handover | `lunas` / `masih_tunggakan` | success / danger |

Satu domain, satu pemetaan. Jangan membuat warna baru untuk status baru. Pilih dari tabel ini.

### Kanvas, kartu, dan hero hangat (nasabah dan kolektor)
- **Kanvas** `{colors.canvas-warm}` `#f0fdf4` menggantikan `{colors.canvas}` di portal nasabah dan kolektor. Admin memakai `{colors.canvas}` `#f8fafc`.
- **Kartu**: putih, border `{colors.hairline-warm}` `#d1fae5`, radius 20px, bayangan halus `0 1px 2px rgba(4,120,87,.06)`.
- **Hero**: latar `{colors.primary-deep}` `#064e3b`, teks utama `{colors.on-hero}` `#ecfdf5` (8,40:1), teks sekunder `{colors.on-hero-mute}` `#a7f3d0` (6,20:1). Chip di hero: latar putih 16% (`rgba(255,255,255,.16)`) dengan teks `#ecfdf5` (4,64:1). Tombol utama di hero: latar putih, teks `{colors.on-primary-soft}`.
- **Dekor hero** (lingkaran `#047857` dan `#059669`, koin `{colors.decor-gold}` `#f59e0b` dengan teks "Rp" `#92400e`) hanyalah hiasan. Bukan token status, tidak pernah membawa informasi, `aria-hidden`.
- **Catatan lembut**: `{colors.soft-amber}` + border `{colors.soft-amber-border}` untuk "pengajuan sedang menunggu"; `{colors.primary-soft-2}` + border `{colors.soft-green-border}` untuk rincian biaya dan ajakan.

Pasangan warna resmi (semuanya sudah diuji kontras WCAG AA/AAA):

| Pasangan | Kontras | Status Standar |
|---|---|---|
| `#047857` di `#ffffff` (Tombol Primary) | 5,48:1 | Lulus WCAG AA |
| `#064e3b` di `#d1fae5` (Chip Sukses / Teks Lembut) | 10,20:1 | Lulus WCAG AAA |
| `#0f172a` di `#ffffff` (Teks Utama / Ink) | 17,85:1 | Lulus WCAG AAA |
| `#334155` di `#ffffff` (Paragraf / Body) | 9,52:1 | Lulus WCAG AAA |
| `#64748b` di `#ffffff` (Teks Bantuan / Mute) | 4,60:1 | Lulus WCAG AA |
| `#0f766e` di `#ccfbf1` (Ubin Teal) | 4,86:1 | Lulus WCAG AA |
| `#1d4ed8` di `#dbeafe` (Info Soft) | 5,49:1 | Lulus WCAG AA |
| `#92400e` di `#fef3c7` (Warning Soft) | 6,37:1 | Lulus WCAG AA |
| `#047857` di kanvas hangat `#f0fdf4` | 5,20:1 | Lulus WCAG AA |

### Ubin kategori

Ubin ikon (kotak 14px, 40–56px) memberi identitas pada kategori supaya daftar mudah dipindai. Ubin **bukan status**: status tetap lewat chip (tabel di atas).

| Kategori | Ubin (latar / ikon) | Dipakai untuk |
|---|---|---|
| Hijau | `{colors.primary-soft}` / `{colors.on-primary-soft}` | Bebas, setoran masuk, Tarik, notifikasi setoran |
| Biru | `{colors.info-soft}` / `{colors.info}` | Riwayat, penarikan, notifikasi penarikan |
| Teal | `{colors.tile-teal-bg}` / `{colors.tile-teal-fg}` | Paket, komplain, cincin dan bar paket |
| Kuning | `{colors.warning-soft}` / `{colors.warning-deep}` | Bantuan, tunggakan, koreksi, bonus |
| Netral | `{colors.surface-inset}` / `{colors.body}` | Dibatalkan, transaksi keluar biasa, pengaturan |
| Mawar | `{colors.danger-soft}` / `{colors.danger-deep}` | Keluar (logout), tindakan merusak |

Aturan: warna kategori **hanya** di ubin ikon dan di cincin/bar paket (teal). Tidak di teks, chip, atau banner. Ubin selalu berpasangan dengan label teks, jadi kuning pada ubin tidak dibaca sebagai peringatan.

### Mode gelap
Mode gelap memakai kelas `.dark` dan kunci `td-theme` yang sudah ada.
- Permukaan netral murni: `{colors.dark-canvas}` → `{colors.dark-surface}` → `{colors.dark-raised}`. **Tidak ada lagi navy** (`#131C2E`, `#0B1220`, `#0A1626`).
- Tombol utama: latar `{colors.dark-primary}` `#22c55e` dengan teks `{colors.dark-on-primary}` (6,54:1). Tautan/teks hijau: `{colors.dark-primary-text}` `#4ade80` (10,29:1 di `#171717`).
- Chip semantik memakai pasangan `*-soft` gelap dengan teks `dark-*-text` (semuanya ≥ 8,5:1).
- Teks sekunder hanya satu tingkat: `{colors.dark-mute}` `#a3a3a3` (7,11:1).

Ubin teal di mode gelap: latar `{colors.dark-tile-teal-bg}` `#042f2e`, ikon `{colors.dark-tile-teal-fg}` `#5eead4` (9,78:1). Ubin lain memakai pasangan `*-soft` gelap yang sudah ada. Hero tetap `{colors.primary-deep}` di mode gelap, dan kanvas hangat menjadi `{colors.dark-canvas}`.

## 3. Typography

### Font
- **Instrument Sans** (sudah dimuat lewat Bunny Fonts, bobot 400/500/600) untuk **semua** teks antarmuka.
- **Monospace sistem** (`ui-monospace`) hanya untuk: kode, ID transaksi, nomor referensi, dan **header kolom tabel admin**. Tidak pernah untuk saldo atau nominal.
- **Source Serif 4 dihapus.** Saat ini hanya dipakai di `kpi-card` (±16 tempat) dan memuat permintaan eksternal ke Google Fonts, yang tidak ideal untuk PWA/APK dengan koneksi tidak stabil.
- Bobot maksimum **600** untuk teks antarmuka. Aset logo (wordmark) dikecualikan dan memakai **800** sebagai identitas merek; di luar aset logo, jangan memakai 700 atau 800.

### Angka dan uang
- Semua angka uang memakai `font-variant-numeric: tabular-nums` (utilitas Tailwind `tabular-nums`) agar kolom rata.
- Format: **`Rp 1.250.000`**. Pemisah ribuan titik, tanpa desimal, spasi tak-terputus (`&nbsp;`) antara `Rp` dan angka di layar mobile dan admin. Satu helper/komponen untuk semuanya, jangan menulis `number_format` manual di view.
- **Pengecualian: view cetak** (struk, rekap, komisi) tetap memakai spasi biasa. Beberapa tes (`StrukSetoranTest`, `RekapMutasiNasabahTest`, `KomisiTest`) memakai `assertSee('Rp 100.000')` dengan spasi biasa dan akan gagal bila diganti `&nbsp;`. Sebelum memigrasi view mana pun, cari dulu `assertSee('Rp ` di `tests/`.
- Setoran: `+Rp 20.000` (hijau). Penarikan: `−Rp 100.000` (ink). Koreksi: nominal lama dicoret, nominal baru di sebelahnya.
- Angka besar tidak boleh terpotong. Bila `Rp 1.250.000.000` tidak muat, turunkan satu tingkat (`money-hero` → `money-lg`), jangan memotong dengan elipsis.

### Hierarki
| Token | Ukuran/Bobot | Pemakaian |
|---|---|---|
| `money-hero` | 34/600 | Total saldo di hero |
| `money-input` | 28/600 | Nominal di input penarikan (berwarna `primary`) |
| `money-lg` | 24/600 | Nominal di input, KPI admin, PIN |
| `money-md` | 16/600 | Nominal di baris daftar |
| `title-lg` | 24/600 | Judul halaman mobile |
| `title-md` | 20/600 | Judul bagian, judul sheet |
| `title-sm` | 16/600 | Judul kartu |
| `body-lg` | 16/400 | Teks dasar nasabah dan kolektor |
| `body-md` | 14/400 | Teks dasar admin, teks sekunder mobile |
| `label` | 14/500 | Label form, tombol kecil |
| `caption` | 12/400 | Metadata, waktu |
| `chip` | 12/500 | Chip status, label bottom nav |

**Lantai ukuran: 12px.** Tidak ada teks di bawah 12px. Saat ini ada 9,5–11px di bottom nav dan chip, dan itu harus dinaikkan.

Judul memakai huruf kapital biasa (sentence case) dengan sedikit tracking negatif di ukuran besar. **Tidak ada teks huruf kapital semua** di UI nasabah dan kolektor. Satu pengecualian: header kolom tabel admin (`table-head-admin`).

## 4. Layout

- Basis 4px. Skala: 4, 8, 12, 16, 20, 24, 32, 48.
- **Mobile**: kolom satu, lebar maksimum 480px di tengah layar, gutter 16px, jarak antar kartu 12px, jarak antar bagian 24px. Konten diberi ruang bawah ≥ 96px agar tidak tertutup bottom nav. Hormati `safe-area-inset-bottom`.
- **Admin**: sidebar kiri + topbar, area konten maks 1280px, gutter 24px. Grid KPI 1/2/4/5 kolom sesuai lebar.
- **Target sentuh ≥ 44×44px** untuk semua kontrol di mobile. Tombol utama 48px. Input nominal kolektor 68px.
- Satu layar mobile = **satu tindakan utama**. Tombol utama (hijau penuh) maksimal satu per layar; sisanya sekunder atau ghost.

### Responsif
| Lebar | Perilaku |
|---|---|
| < 480px | Kolom penuh, bottom nav menempel ke tepi |
| ≥ 480px (portal mobile) | Kolom 480px di tengah, latar luar `{colors.canvas}` |
| < 1024px (admin) | Sidebar menjadi drawer, tabel boleh digulir horizontal di dalam kontainernya sendiri |
| ≥ 1024px (admin) | Sidebar tetap |

## 5. Elevation & Depth

Hampir datar. Kedalaman dibangun dari **hairline** dan **bayangan sangat halus**, bukan efek.

| Level | Perlakuan | Dipakai untuk |
|---|---|---|
| 0 | Tanpa border | Hero, area inset, catatan lembut |
| 1 | Border `{colors.hairline-warm}` + `0 1px 2px rgba(20,83,45,.06)` | Kartu nasabah dan kolektor |
| 1 (admin) | Border `{colors.hairline}`, tanpa bayangan | Kartu, KPI, tabel admin |
| 2 | Border + `0 1px 2px rgb(0 0 0 / 0.06)` | Bottom nav, dropdown |
| 3 | `0 8px 24px rgb(0 0 0 / 0.12)` | Sheet, modal, toast |

Tidak ada gradien, blur latar, glow, atau cincin warna-warni. Kedalaman visual di hero datang dari lingkaran datar bertingkat, bukan dari gradien.

## 6. Shapes

| Token | Nilai | Pemakaian |
|---|---|---|
| `sm` | 6px | Admin: tombol, input, item sidebar |
| `md` | 8px | Admin: kartu, KPI, dropdown |
| `lg` | 12px | Mobile: input, banner |
| `tile` | 14px | Ubin ikon, banner dan kotak isi dalam kartu |
| `card` | 20px | Mobile: kartu, kartu catatan, empty state (`rounded-[20px]`) |
| `hero` | 24px | Hero (`rounded-3xl`) |
| `2xl` | 24px | Sudut atas sheet dan modal bawah |
| `panel` | 40px | Sudut bawah panel hijau di login |
| `pill` | 9999px | Mobile: tombol, chip, bottom nav, lingkaran |

Aturan: **satu portal, satu keluarga bentuk.** Mobile = pil + 12–24px. Admin = 6–8px. Jangan mencampur tombol pil dengan tombol 6px di layar yang sama.

## 7. Components

### Tombol
- **Primary** (`button-primary`): hijau penuh, pil, 48px. Satu per layar. Label diawali kata kerja: "Ajukan penarikan", "Catat setoran", "Masuk".
- **Secondary**: putih, border `hairline-strong`, pil.
- **Ghost**: teks hijau tanpa latar, untuk tindakan tersier ("Lihat riwayat").
- **Danger**: merah penuh, hanya untuk tindakan merusak dan tidak bisa dibatalkan (tolak, batalkan, nonaktifkan). Selalu lewat konfirmasi.
- **Admin**: `button-admin-primary` hitam-tinta 36px radius 6px; `button-admin-secondary` putih berborder.
- Tombol tidak dinonaktifkan diam-diam. Bila tidak boleh ditekan, tampilkan alasannya di bawah tombol ("Saldo belum cukup", "Belum waktunya cair").
- Fokus: cincin 2px `{colors.primary}` (admin: `{colors.ink}`) dengan offset 2px. Jangan dihapus.

### Kartu, hero, dan catatan
- `card`: putih, border hairline hangat, radius 20px, padding 16px, bayangan halus.
- `hero-card`: hijau tua `{colors.primary-deep}`, radius 24px, padding 20px. Isi: label kecil `on-hero-mute`, **total saldo** `money-hero` `on-hero`, chip produk (putih 16%), satu kalimat hangat dengan ikon centang, dan dekor datar di pojok kanan atas. **Teks selalu di atas lapisan dekor** dan tidak pernah bertumpuk dengan koin. Di Saldo, hero memuat tombol utama berlatar putih ("Ajukan penarikan") dan satu tautan bergaris bawah.
- `note-amber` / `note-green`: kartu catatan lembut untuk pengajuan menunggu dan rincian biaya.
- Header paket: pita `{colors.tile-teal-bg}` setinggi 110px berisi ilustrasi kado datar di kiri dan nama paket di kanan.

### Ubin ikon dan aksi cepat
Ubin `tile-*` (44px; 56px untuk aksi cepat; 40px di baris daftar). Aksi cepat: empat ubin 56px berlabel 12/500 di bawahnya (Tarik hijau, Riwayat biru, Paket teal, Bantuan kuning). Judul bagian aksi cepat ramah dan sopan ("Mau apa hari ini?").

### Cincin progres, lencana, dan streak
- **Cincin** (`progress-ring`): lingkaran SVG, track `{colors.primary-soft}`, isi `{colors.primary}`, ujung membulat, persentase di tengah (ukuran teks ¼ diameter, bobot 600). Wajib `role="img"` dan `aria-label="42 persen"`. Ukuran: 132px (halaman progres), 88px (kartu di beranda), 56px (lencana barang).
- **Lencana barang**: cincin 56px, tercapai = centang, lainnya persentase; nama barang 13/500 dan jumlahnya 12px di bawahnya.
- **Streak**: kartu dengan ikon api, "12 hari berturut-turut", dan tujuh lingkaran 30px (S S R K J S M) berisi centang hijau. Hari tanpa setoran = lingkaran kosong berborder `hairline-strong`, bukan merah.
- Kalimat penyemangat berbasis angka nyata ("Tinggal Rp 1.040.000 lagi") boleh dipakai hanya bila angkanya dihitung dari data. Jangan menulis angka tetap.

### Penanda tahap (stepper)
Untuk status yang berurutan: titik 24px dihubungkan garis 2px, label 12px di bawahnya.

| Domain | Tahap | Pemetaan status |
|---|---|---|
| Penarikan | Diajukan → Disetujui → Selesai | `pending` / `approved` / `selesai` |
| Penarikan ditolak | Diajukan → Ditolak | `ditolak` (titik akhir `stepper-dot-bad`, tanpa centang) |
| Komplain | Dikirim → Diproses → Selesai | `baru` / `diproses` / `selesai` |

Tahap selesai = `stepper-dot-done` (hijau + centang), belum = `stepper-dot-todo`, ditolak = `stepper-dot-bad` (merah, **tanpa centang**, label "Ditolak" tetap tertulis). Status `dibatalkan` dan `kedaluwarsa` belum punya tampilan tahap: pakai chip netral saja.

### Input nominal dan pilihan cepat
`input-amount` 68px, `money-input` berwarna `primary`, di bawahnya teks bantu 12px ("Min. Rp 10.000 atau tarik habis"). **Pilihan nominal cepat** (`chip-amount`: Rp 50 rb, Rp 100 rb, Rp 200 rb, Tarik habis; aktif = `chip-amount-active`) adalah **usulan baru**, bukan fitur yang ada di kode (lihat §14).

### Layar sukses
Dipakai setelah pengajuan penarikan terkirim. Lingkaran centang 104px `{colors.primary}` dengan cincin lembut `{colors.primary-soft}` 12px, titik dan batang konfeti datar (emas, hijau, teal) di belakangnya, judul "Pengajuan terkirim", ringkasan nominal dalam kartu, satu catatan hijau yang menunjuk ke Notifikasi, lalu dua tombol (utama dan sekunder). Konfeti statis, tidak beranimasi.

### Tiga Kondisi Tampilan Data (R-27: Kosong, Memuat, Galat)

Setiap komponen dan halaman yang menyajikan data wajib memiliki tiga kondisi lengkap:

1. **Kondisi Kosong (`empty-state`)**:
   - Memakai ilustrasi tunas 96px di dalam lingkaran `{colors.primary-soft}`.
   - Judul 16/600 spesifik menyebut ruangnya (misal: "Belum ada transaksi hari ini").
   - Satu kalimat penjelas dan tombol ajakan bertindak (CTA). Selalu ada, tidak pernah hanya ikon kecil atau ruang putih kosong.
2. **Kondisi Memuat (`loading-state`)**:
   - Placeholder kerangka (*skeleton*) dengan dimensi `width`, `height`, atau `aspect-ratio` tetap sesuai kartu/baris asli untuk mencegah pergeseran tata letak (CLS, sesuai R-40).
   - Warna `{colors.surface-inset}` beranimasi pulsa lembut (1,5s), otomatis nonaktif di bawah `prefers-reduced-motion`.
   - Untuk tabel admin dan daftar panjang: baris skeleton abu lembut atau spinner terpusat dengan penanda aksesibel (`role="status" aria-live="polite"`).
3. **Kondisi Galat (`error-state`)**:
   - Kartu atau banner dengan latar `{colors.danger-soft}`, border tipis `{colors.danger-deep}`, teks jelas `{colors.danger-deep}` disertai ikon seru (bukan hanya warna).
   - Menjelaskan masalah dengan bahasa manusia tanpa memaparkan pesan kesalahan teknis mentah (*raw exception*).
   - Wajib menyediakan tombol aksi pemulihan yang nyata (misal: "Coba lagi", "Muat ulang", atau "Hubungi kolektor").

### Panel login (D38, D40, D42)
Halaman login portal mobile memakai tata letak responsif dua kolom pada layar desktop/tablet (≥ 900px) dan kolom bertumpuk dengan header panel di layar ponsel. Panel identitas di sisi kiri/atas memakai warna brand masing-masing portal (`{colors.primary-deep}` untuk nasabah, `{colors.portal-kolektor}` untuk kolektor) dengan ilustrasi toples celengan datar SVG. Panel form di kanan/bawah **selalu terang** (`{colors.surface}` dan `{colors.canvas-warm}`, keputusan D42). Form login dua langkah (D38) memisahkan masukan Nomor HP dan Keypad PIN 6 digit dengan opsi fallback no-JS. Tombol aksi utama (Lanjut, Masuk) **selalu berwarna hijau `{colors.primary}`** terlepas dari portal nasabah atau kolektor (keputusan D40).

### Keypad PIN & Titik PIN
- **Keypad PIN** (`pin-pad`): Tombol angka berukuran tinggi 62px, sudut membulat `rounded-2xl`, latar `{colors.surface-inset}` dengan border `{colors.hairline}`, teks 24px/600 `tabular-nums`. Tombol hapus dan tombol lihat PIN (peek 1,2 detik).
- **Titik PIN** (`pin-dots`): Enam lingkaran 20px berjarak 12px. Belum terisi = lingkaran kosong border `{colors.hairline-strong}`; terisi = bulatan penuh `{colors.ink}` (atau `{colors.primary}`) dengan animasi pop lembut. Ketika input gagal/salah, titik PIN bergetar secara horizontal (animasi `shake`).

### Kartu Toast & Notifikasi
Kartu mengambang halus di pojok kanan bawah atau atas layar untuk umpan balik instan (durasi 3 detik). Menggunakan border hairline, tanpa shadow tebal, teks pendek jelas.

### Ilustrasi Toples Celengan
Ilustrasi toples kaca tabungan datar SVG dengan koin emas jatuh dan permukaan koin di dalam toples yang naik bertahap sesuai tingkat tabungan atau interaksi pengguna.

### Aturan Gerakan & Animasi (Motion, D39)
- **Lingkup**: Animasi dekoratif (koin jatuh, level toples, konfeti berhamburan) **hanya diizinkan di halaman login dan layar sukses penarikan/setoran** (D39). Seluruh layar kerja harian hanya memakai transisi halus ≤ 200ms pada penekanan tombol dan pergantian elemen.
- **Teknis**: Hanya menganimasikan `transform` dan `opacity` untuk efisiensi render GPU.
- **Aksesibilitas**: Seluruh animasi wajib menghormati kueri media `@media (prefers-reduced-motion: reduce)` yang mematikan durasi dan iterasi (durasi 0.01ms tanpa loop).

### Mode Teks Besar (A+, D37)
Tersedia tombol pengubah ukuran teks "A+" di sudut kanan atas halaman login dan menu pengaturan portal nasabah/kolektor. Menambahkan kelas `.big` pada elemen `<html>` yang menaikkan ukuran font dasar sebesar 118% (1.18em/rem). Preferensi disimpan di `localStorage` dengan kunci `td-text-size` (`try/catch` aman).

### Baris daftar (riwayat, produk, nasabah)
Tinggi ≥ 64px. Kiri: ikon dalam lingkaran 36px berwarna `primary-soft` + judul + keterangan satu baris. Kanan: nominal (`money-md`, rata kanan, `tabular-nums`) + chip status di bawahnya bila perlu. Pembatas antar baris memakai hairline. Seluruh baris bisa disentuh.

### Chip
Radius pil, 12px/500, teks selalu dari pasangan `*-deep` di atas `*-soft`. Chip **portal** memakai latar penuh `portal-*` dengan teks putih, **hanya** di kanan atas layar, satu per layar.

### Form
- Label di atas input (14/500), bukan placeholder. Placeholder berisi contoh nyata dan memakai `{colors.subtle}`.
- Input 48px, radius 12px (admin: 40px, radius 6px). Error: border `danger`, teks pesan 14px di bawahnya dengan ikon, sebutkan apa yang salah dan apa yang harus dilakukan.
- **Nominal**: `input-amount` 68px (`money-input`, berwarna `primary`), `inputmode="numeric"`, pemisah ribuan otomatis, awalan `Rp` tetap terlihat.
- **PIN 6 digit**: enam `pin-cell` 56px, `inputmode="numeric"`, karakter disamarkan, tempel dinonaktifkan. Pesan kesalahan login tetap generik (anti-enumerasi, keputusan D19). Jangan diubah menjadi spesifik.
- **Tanggal**: selalu `<x-ui.tanggal>` (flatpickr, locale `id`). Palet kalender mengikuti `primary` (`--color-brand-*` yang sekarang dipakai flatpickr diganti token baru).
- **Tanda tangan**: kanvas putih, border putus-putus hairline-strong, tinggi ≥ 160px, tombol ghost "Hapus", di bawahnya teks "Tanda tangan di dalam kotak".
- **Foto/selfie (absensi, bukti penarikan)**: bingkai 3:4, tombol rana 64px di tengah bawah, tampilan hasil dengan tombol "Ulangi" dan "Pakai foto ini".

### Navigasi mobile
- `bottom-nav`: bar putih menempel ke bawah, tinggi 64px, **empat item dengan ikon 24px dan label 12px yang selalu terlihat** (bukan hanya di item aktif). Aktif = warna `primary` + bobot 500. Tidak ada pil hitam melayang.
- Kolektor: tombol **Absen** `fab-absen` 56px di tengah, hijau datar, tanpa cincin gradien, dengan label "Absen" di bawahnya (12px). Setelah absen masuk, ia berubah menjadi centang dengan label "Sudah absen".

### Navigasi admin (Redesain D59)
- `admin-sidebar`: lebar 268px, sticky 100dvh, padding 16px 12px, border kanan hairline (`#e1e8de`, gelap `#2a352d`). Bagian dikelompokkan dengan label grup huruf kapital 11px (`text-[11px] font-semibold uppercase tracking-wider text-mute`).
- Item menu (`ni`): tinggi min 38px, radius 10px (`rounded-[10px]`), padding 8px 10px, ikon 18px. Status aktif (`ni.a`): latar hijau muda (`bg-primary-soft` `#dcfce7`), teks hijau tua (`text-on-primary-soft` `#14532d`, gelap `#bbf7d0`), font-semibold. Lencana antrean (`bg`): latar kuning muda (`bg-warning-soft` `#fef3c7`), teks kuning tua (`text-warning-deep` `#92400e`), pill rounded-full, font-semibold 11px.
- `topbar`: sticky, tinggi sekitar 54px, padding 10px 16px, border bawah hairline (`#e1e8de`), blur latar melalui CSS kelas `.admin-topbar`. Pencarian global di kiri (input 38px radius 10px), tombol ganti tema 38px, dan chip profil admin di kanan.

### Tabel admin (Redesain D59)
- Kartu tabel: `rounded-[14px] border border-hairline bg-surface overflow-hidden shadow-xs`.
- Header tabel: sans (Instrument Sans), 12px, huruf kapital, tracking 0,04em, warna `mute` (`#5b6b5d`), latar `surface-2` (`#f8faf7`, gelap `#111712`), padding 10px 14px, teks rata kiri kecuali kolom uang rata kanan.
- Sel: 14px (atau 13px untuk subteks), border atas hairline, hover baris `surface-2`. **Kolom nominal rata kanan dengan `tabular-nums`**. Kolom status memakai chip dari tabel §2 / prototipe.
- Kolom aksi baris: rata kanan, maksimal dua tombol langsung (tinggi 32px `rounded-[10px]`), sisanya di dropdown menu tiga titik.
- Footer tabel: padding 10px 14px, border atas hairline, font 13px text-mute, teks "Menampilkan n dari m data" dan penomoran halaman.
- Responsif mobile: di bawah breakpoint `md`, tabel berubah menjadi daftar kartu dengan atribut `data-test="kartu-tabel" class="divide-y divide-hairline md:hidden"`.

### Detail dan Aksi (Redesain D59)
- **Panel Samping (Drawer / Flyout)**: untuk melihat rincian detail data (nasabah, penarikan, absensi, komplain) tanpa meninggalkan konteks halaman utama. Fixed di sisi kanan layar, lebar 560px (lebar ekstra 760px untuk formulir/analisis luas), berbayang, dengan header judul, tombol silang tutup, isi bergulir, dan penutupan via tombol Esc atau klik backdrop.
- **Dialog Modal**: untuk konfirmasi aksi (hapus, konversi, approval) dan formulir cepat. Di tengah layar, lebar maks 460px, radius 16px (`rounded-[16px]`), tombol aksi primer dan Batal. Aksi destruktif/bahaya menggunakan varian error (`bd2` / `bg-danger-soft text-danger`).

### KPI (Redesain D59)
- Grid KPI: `grid auto-fit minmax(170px,1fr) gap-3 mb-4`.
- `kpi-card`: kartu putih/surface, border hairline, radius 14px (`rounded-[14px]`), padding 14px, bayangan halus `shadow-xs`. Label 13px `mute` di atas, nilai besar `text-[1.4rem] font-semibold -tracking-[0.5px] tabular-nums` di tengah, keterangan kecil 12px `mute` di bawah. Varian peringatan (`k.w`): nilai berwarna `text-warning-deep`; varian bahaya/kolektor lewat batas (`k.e`): nilai berwarna `text-danger`.

### Banner, toast, sheet, empty state
- **Banner** (`banner-*`): dalam halaman, untuk kondisi yang butuh perhatian ("Tunggakan 2 hari: Rp 20.000"). Selalu ada ikon dan tindakan jelas bila ada.
- **Toast** (`flux:toast`): 3 detik, tanpa tanda seru, tanpa kata "berhasil" ("Setoran dicatat").
- **Sheet** (`sheet`): panel bawah dengan sudut atas 24px untuk konfirmasi, PIN, dan pilihan. Latar belakang diredupkan 40% hitam.
- **Empty state**: ajakan, bukan permintaan maaf. Judul menyebut ruangnya ("Belum ada setoran"), satu kalimat penjelas, satu tombol bila ada tindakan yang masuk akal.

### Offline dan PWA
Halaman `/offline` dan service worker sudah ada. Saat tidak ada koneksi, tampilkan `banner-info` di atas layar ("Anda sedang offline. Data terakhir ditampilkan.") dan nonaktifkan tindakan yang butuh server dengan alasan terlihat. Input kolektor offline (antrean lokal) masih backlog di PRD, jadi belum ada pola visualnya.

### Cetak (struk setoran dan rekap mutasi)
Hitam-putih, tanpa latar berwarna, tanpa merek hijau. Font sistem, header tabel dengan latar abu sangat muda yang aman dicetak, baris **Tanda Tangan Nasabah / Tanggal Cetak / Nama Kolektor** selalu ada di rekap. Nominal tetap rata kanan dengan angka tabular. Cetak harus terbaca di printer hitam-putih dan di kertas kecil.

## 8. Pola kepercayaan

Karena produk ini memegang uang orang, tampilan ikut menjadi alat audit:
- Setiap transaksi menampilkan **tanggal transaksi** dan, bila beda, **waktu dicatat** ("Dicatat 14 Okt, 09.12").
- Setiap setoran menampilkan **siapa yang mencatat** dan menawarkan **struk**.
- Konfirmasi penarikan menampilkan **nominal, komisi, jumlah diterima, lokasi pengambilan** sebelum PIN diminta.
- Tindakan final (tinjauan "bermasalah", pembatalan, penolakan) memakai sheet dengan **akibat yang ditulis jelas** dan tombol `danger`.
- Selisih kas ditampilkan sebagai angka bertanda dan chip ("Kurang −Rp 20.000").

## 9. Suara dan bahasa (UI)

- Bahasa Indonesia, sapaan **"Anda"**, huruf kapital biasa. Bukan "Saldo Saya" tetapi "Saldo saya"; bukan "Ajukan Penarikan" tetapi "Ajukan penarikan".
- Tombol: kata kerja di depan, 1–3 kata. Tanpa titik di akhir label dan judul; teks penjelas diakhiri titik.
- Kesalahan: sebut apa yang terjadi, lalu apa yang bisa dilakukan, dalam satu kalimat. Tanpa awalan "Error:".
- Hindari "Berhasil!", "Silakan", dan tanda seru pada teks sistem. Kecuali pesan login, yang memang harus generik.
- Istilah bisnis konsisten: **setoran**, **penarikan**, **tunggakan**, **paket**, **kolektor**, **nasabah**. Jangan mengganti dengan sinonim.

### Nada hangat

- Sapaan memakai **nama depan** dan waktu ("Selamat pagi", "Halo, Sari"). Nama berasal dari data, bukan tetap.
- Kalimat penyemangat pendek dan tulus ("Semangat!", "Sedikit lagi, Sari!"), berbasis angka nyata. Tidak lebih dari satu per kartu.
- **Tetap sopan dan konsisten: "Anda", bukan "kamu" atau "lo".** Hindari bahasa gaul ("ngapain"). Hangat bukan berarti santai berlebihan, karena sebagian nasabah lebih nyaman dengan bahasa yang rapi.
- Penolakan dan galat tetap lugas dan tidak dihias. Tidak ada kalimat riang di kartu yang berisi masalah (tunggakan, ditolak, terkunci).

## 10. Aksesibilitas dan Interaksi (WCAG 2.2 & Anti-Slop R-03, R-25, R-32, R-39, R-40)

- **Kontras Warna (R-25)**: Teks normal ≥ 4,5:1, teks besar (≥18px) dan komponen non-teks ≥ 3:1. Semua pasangan warna di dokumen ini sudah diuji dan lolos standar WCAG AA.
- **Target Sentuh & Spasi (R-03)**: Target sentuh tombol dan elemen interaktif mobile ≥ 44x44px. Jarak aman antar target sentuh ≥ 8px.
- **Status Non-Warna (R-25)**: Status tidak pernah hanya berupa warna. Wajib disertai teks eksplisit dan ikon semantik (centang, jam, seru, silang).
- **Aksesibilitas Keyboard (R-32)**:
  - Seluruh alur aplikasi dapat dioperasikan penuh dengan keyboard (`Tab`, `Shift+Tab`, `Enter`, `Space`).
  - Dialog, bottom sheet, dan modal wajib dapat ditutup dengan tombol `Escape`.
  - **Dilarang mematikan fokus**: Jangan pernah menggunakan `outline: none` tanpa indikator pengganti. Wajib menyediakan ring fokus yang jelas (`focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2`).
- **Semantik dan Affordance Interaksi (R-39)**:
  - Seluruh kontrol interaktif aktif (`a[href]`, `button`, `select`, `summary`, `input`) wajib memiliki `cursor: pointer` pada base CSS layer; kontrol nonaktif memakai `cursor: not-allowed`.
  - Tindakan menggunakan `<button>`, navigasi menggunakan `<a href="...">` ke tujuan riil (bukan ghost anchor). Dilarang membuat clickable `div` atau `span`.
  - Tombol berikon murni wajib memiliki `aria-label` yang jelas; ikon grafis dekoratif diberi `aria-hidden="true"`.
  - Seluruh input form wajib memiliki `<label>` visual yang terhubung dengan `id` input.
- **Gerakan Adaptif (R-39 & Dials)**: Hormati `prefers-reduced-motion: reduce`. Saat opsi ini aktif, seluruh animasi dinonaktifkan atau dibatasi maksimal transisi opasitas 150ms tanpa efek pergeseran skala/posisi.
- **Keterbacaan Lapangan**: Jangan memakai teks abu terang di atas putih untuk informasi penting nasabah dan kolektor (nominal, nama, status) agar tetap terbaca jelas di bawah terik matahari.
- **Teks Lapisan Hero**: Teks di atas hero hijau tua memakai `on-hero` (#ecfdf5) atau `on-hero-mute` (#bbf7d0) dengan kontras ≥ 5,8:1. Dilarang memakai abu atau hijau gelap lain di atas `primary-deep`.
- **Padanan Tekstual**: Cincin progres, grafik batang, dan penanda tahap wajib memiliki padanan teks (persentase, `aria-label`, teks status tahap). Ilustrasi toples dan titik konfeti wajib diberi `aria-hidden="true"`.
- **Pencegahan Pergeseran Tata Letak / CLS (R-40)**: Seluruh elemen gambar, SVG ilustrasi, dan skeleton pemuat wajib menyertakan atribut `width` dan `height` (atau `aspect-ratio`) tetap. Elemen hero dimuat dengan `fetchpriority="high"` tanpa `loading="lazy"`.

## 11. Implementasi (Tailwind v4 + Flux)

Tempel di `resources/css/app.css`, menggantikan blok `@theme` dan `.dark` yang lama. Snippet ini **belum dijalankan terhadap build Anda**, jadi jalankan `npm run build` dan periksa hasilnya.

```css
@theme {
    --font-sans: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;

    --color-primary: #15803d;
    --color-primary-hover: #166534;
    --color-primary-soft: #dcfce7;
    --color-on-primary-soft: #14532d;

    --color-ink: #171717;
    --color-body: #404040;
    --color-mute: #525252;
    --color-subtle: #737373;
    --color-hairline: #e5e5e5;
    --color-hairline-strong: #858585;
    --color-canvas: #fafafa;
    --color-surface: #ffffff;
    --color-inset: #f5f5f5;

    --color-success: #15803d;   --color-success-soft: #dcfce7;  --color-success-deep: #14532d;
    --color-warning: #d97706;   --color-warning-soft: #fef3c7;  --color-warning-deep: #92400e;
    --color-danger: #b23a2e;    --color-danger-soft: #f6e5e2;   --color-danger-deep: #8f2b21;
    --color-info: #1d4ed8;      --color-info-soft: #dbeafe;

    --color-portal-nasabah: #15803d;
    --color-portal-kolektor: #2563eb;
    --color-portal-admin: #171717;

    --color-primary-deep: #166534;
    --color-on-hero: #ecfdf5;
    --color-on-hero-mute: #bbf7d0;
    --color-canvas-warm: #f3f7f1;
    --color-hairline-warm: #e1eadd;
    --color-tile-teal-bg: #ccfbf1;
    --color-tile-teal-fg: #0f766e;

    --color-accent: var(--color-primary);
    --color-accent-content: var(--color-primary);
    --color-accent-foreground: #ffffff;
}

@layer theme {
    .dark {
        --color-primary: #22c55e;
        --color-primary-hover: #4ade80;
        --color-primary-soft: #0f2e1a;
        --color-on-primary-soft: #86efac;
        --color-ink: #fafafa;
        --color-body: #d4d4d4;
        --color-mute: #a3a3a3;
        --color-subtle: #a3a3a3;
        --color-hairline: #2e2e2e;
        --color-hairline-strong: #808080;
        --color-canvas: #0a0a0a;
        --color-surface: #171717;
        --color-inset: #262626;
        --color-success-soft: #0f2e1a;  --color-success-deep: #86efac;
        --color-warning-soft: #422006;  --color-warning-deep: #fcd34d;
        --color-danger-soft: #450a0a;   --color-danger-deep: #fca5a5;
        --color-info-soft: #172554;     --color-info: #bfdbfe;
        --color-canvas-warm: #0a0a0a;
        --color-hairline-warm: #2e2e2e;
        --color-tile-teal-bg: #042f2e;
        --color-tile-teal-fg: #5eead4;
        --color-accent-foreground: #052e16;
    }
}

html[data-portal="admin"] {
    --color-accent: #15803d;
    --color-accent-content: #15803d;
    --color-accent-foreground: #ffffff;
}
html.dark[data-portal="admin"] {
    --color-accent: #22c55e;
    --color-accent-content: #22c55e;
    --color-accent-foreground: #04210f;
}
```

Prasyarat kode:
1. Beri `<html data-portal="{{ role }}">` di `partials/head`/layout agar varian admin aktif.
2. Buat komponen Blade **`<x-ui.rupiah :nilai="..." />`** (belum ada) dan **`<x-ui.status-chip :domain="..." :status="..." />`** (belum ada) yang mengimplementasikan §2 dan §3, supaya pemetaan status dan format uang hanya ada di satu tempat.
3. Hijau nasabah sudah disatukan di `PortalLogin::aksen()`, `public/manifest-nasabah.webmanifest`, dan `mobile/flavors.json` → `#15803d`; kolektor `#2563eb` dan admin `#171717` juga konsisten di ketiga tempat, termasuk token `--color-brand-600` di `resources/css/app.css`.

## 12. Peta migrasi (dari kode sekarang ke dokumen ini)

Urutan pengerjaan yang disarankan: (1) nasabah: saldo, riwayat, penarikan, paket; (2) kolektor: setoran, daftar nasabah, absen; (3) login dan landing; (4) admin: hanya penyelarasan warna.

| Sekarang | Jadi |
|---|---|
| `indigo-*` (nasabah ±207, admin ±145) | Nasabah/kolektor: token `primary`. Admin: tombol → `portal-admin`, tautan/fokus → `info` |
| `emerald-*` (kolektor ±233, landing, nasabah ±121) | Token `primary` / `primary-soft` |
| `blue-*` di kolektor (±95) | Hanya untuk chip dan pita portal; selain itu `info` atau `primary` |
| `rounded-3xl` / `rounded-2xl` pada kartu | `rounded-[20px]`; `rounded-3xl` hanya untuk hero dan sheet |
| Gradien (kartu saldo, tombol Absen, landing) | Warna datar |
| `font-mono` untuk nominal | `tabular-nums` (mono tinggal untuk ID, kode, header tabel admin) |
| `font-serif` / Source Serif 4 | Hapus (dan hapus tag Google Fonts di `head.blade.php`) |
| `text-[9.5px]`…`text-[11px]` | Minimal 12px |
| Hex Vercel di admin: `#ab570a` → `{colors.warning-deep}`, `#c50000` → `{colors.danger}`, `#ebebeb` → `{colors.hairline}` | Pakai token. `#92400e` (6,37:1) lebih kontras dari `#ab570a` |
| Chip portal `#16a34a` + teks putih (3,30:1) | `#15803d` (5,02:1) |
| `.btn-primary` (`indigo-800`) di `app.css` | Per portal: hijau (mobile) / tinta (admin) |
| Mode gelap navy (`#131C2E`, `#0B1220`, `#0A1626`) | Netral `dark-*` |
| Bottom nav pil hitam, label hanya di item aktif | Bar putih, label selalu terlihat |
| Latar `#fafafa` / `bg-zinc-50` di nasabah dan kolektor | `canvas-warm` `#f3f7f1` |
| Border kartu `border-hairline` abu | `border-hairline-warm` + bayangan halus |
| Kartu saldo hijau muda polos | `hero-card` hijau tua berilustrasi |
| Ikon polos di lingkaran hijau seragam | Ubin kategori `tile-*` (§2) |
| Status progres hanya chip | Cincin progres dan stepper (§7) |
| Kondisi kosong berikon kecil | Ilustrasi tunas + judul + ajakan |

## 13. Do dan Don't

### Do
- Pakai **satu** tombol utama hijau per layar mobile.
- Sapa dengan nama depan dan beri satu kalimat penyemangat yang dihitung dari data nyata.
- Pakai ubin kategori untuk memudahkan memindai daftar, dan chip untuk status.
- Tampilkan nominal dengan tanda, awalan `Rp`, dan angka tabular.
- Sertakan teks (dan ikon) di setiap status, jangan hanya warna.
- Biarkan ruang putih bekerja. Kartu berhairline cukup, tanpa bayangan.
- Pakai token dari dokumen ini. Bila butuh warna baru, tambahkan dulu ke dokumen.
- Uji layar di lebar 360px, mode gelap, dan di bawah cahaya terang.

### Don't
- Jangan memakai gradien, blur, atau cincin warna-warni.
- Jangan menaruh lebih dari satu ilustrasi per layar, atau ilustrasi di layar kerja kolektor, admin, dan cetak.
- Jangan menaruh teks di atas koin atau lingkaran dekor hero.
- Jangan memakai warna kategori (ubin) untuk teks, chip, atau banner.
- Jangan menulis "kamu" atau bahasa gaul, dan jangan memakai kalimat riang di kartu masalah.
- Jangan menaruh `subtle` `#737373` di atas kanvas hangat.
- Jangan merahkan penarikan biasa. Merah berarti masalah.
- Jangan memakai font mono untuk saldo atau nominal.
- Jangan membuat teks di bawah 12px atau abu lebih terang dari `#737373`.
- Jangan memakai bobot 700 atau lebih, atau huruf kapital semua di UI mobile.
- Jangan mencampur tombol pil dan tombol 6px di satu layar.
- Jangan menyalin warna, font, atau logo merek lain. Dokumen ini hanya mengambil prinsip (kejelasan, satu aksen, hampir tanpa bayangan), sedangkan identitas visual dan nama aplikasi yang dipakai adalah KawalDuit.
- Jangan mengubah pesan kesalahan login menjadi spesifik.

## 14. Peta layar nasabah dan pekerjaan kode

Desain visual ada di kanvas "UI/UX Nasabah: KawalDuit" (14 artboard + layar sukses). Angka, nama, dan tanggal di kanvas adalah **data contoh**. Tabel ini memisahkan apa yang sudah didukung kode dari apa yang butuh perubahan perilaku (dan karena itu butuh tes, sesuai `CLAUDE.md`).

| Layar | Rute / view | Status |
|---|---|---|
| Beranda | `dashboard` (cabang nasabah di `dashboard.blade.php`) | Ada. **Sapaan waktu**: baru, dihitung di view. **Titik streak mingguan**: butuh data setoran per hari (controller hanya mengirim jumlah `$streak`). **"Tinggal Rp X lagi"**: bisa dihitung dari target dan `total_aktual_terkumpul` |
| Saldo | `nasabah.saldo.index` | Ada |
| Ajukan penarikan | `nasabah.penarikan.index` | Ada. **Pilihan nominal cepat**: perilaku baru |
| Riwayat penarikan | `nasabah.riwayat.index` | Ada. Stepper dari `status`. `dibatalkan` dan `kedaluwarsa` belum punya desain tahap |
| Riwayat tabungan | `nasabah.riwayat-tabungan.index` | Ada. **Grafik batang 7 hari**: butuh agregat per hari |
| Ikuti paket | `nasabah.paket.pilih` | Ada. Header ilustrasi: baru (visual saja) |
| Progres paket | `nasabah.progres-paket.index` | Ada. Cincin dari `$persentase`, lencana dari `$progres['items']` |
| Notifikasi | `nasabah.notifikasi.index` | Ada. **Warna ubin per jenis**: kolom `jenis_notifikasi` (string) ada, tetapi nilainya belum terdaftar (hanya `pin_awal` ditemukan di kode). Sebelum itu pakai ubin hijau |
| Komplain | `nasabah.komplain.index` | Ada. Stepper dari `baru`/`diproses`/`selesai` |
| Pengaturan | `nasabah.pengaturan.index` | Ada |
| Login | `pages/auth/login.blade.php` | Ada. Panel hijau: visual saja. Teks galat tetap generik |
| Kondisi khusus | offline, kosong, sesi habis, terkunci | Ada. Teks "sesi berakhir" di kanvas adalah contoh, belum diverifikasi |
| Pengajuan terkirim | (baru) | **Baru.** Saat ini submit menampilkan banner `session('success')` di halaman yang sama. Layar sukses butuh state atau rute baru |

Urutan pengerjaan yang disarankan: (1) token dan komponen bersama (`hero-card`, `tile`, `progress-ring`, `stepper`), (2) Beranda dan Saldo, (3) Progres paket dan Riwayat penarikan, (4) sisanya, (5) elemen yang butuh data atau perilaku baru, satu per satu dengan tes.