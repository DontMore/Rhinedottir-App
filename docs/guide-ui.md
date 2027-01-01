# Design System & UI Guidelines (`design.md`)

Panduan ini digunakan oleh AI Agent untuk membangun antarmuka web dengan gaya **Modern Clean SaaS Dashboard** (Soft Pill UI, Elevasi Halus, dan Dark Sidebar) seperti pada halaman *Management Stock / Reagent Inventory*.

---

## 1. Layout & Shell Architecture

Aplikasi menggunakan struktur 3 bagian utama:
1. **Left Sidebar (Collapsed/Minimal by default)**:
   - Lebar: `64px` – `72px` (`w-16` atau `w-[68px]`).
   - Background: Gelap pekat (`#0F172A` / `slate-900` atau `#111827`).
   - Ikon navigasi: Vertikal di tengah dengan ukuran `20px`, warna non-aktif `#94A3B8`.
   - Item Aktif: Latar belakang *rounded-lg* semi-transparan (`rgba(255, 255, 255, 0.12)` atau `#1E293B`), ikon berwarna putih terang.
2. **Top Header Bar**:
   - Tinggi: `64px` (`h-16`), menempel di atas (`sticky top-0`).
   - Background: Putih solid (`#FFFFFF`) dengan garis bawah tipis (`border-b border-slate-100`).
   - Kiri: Tombol *hamburger menu* (toggle sidebar) + Judul Halaman (`16px`–`18px`, `font-semibold`, `#0F172A`).
   - Kanan: Avatar inisial pengguna berbentuk lingkaran (`36px x 36px`, contoh background `#EA580C` / oranye, teks putih tebal `WA`).
3. **Main Content Area**:
   - Background: Putih kebiruan sangat lembut (`#F8FAFC`).
   - Padding: `24px` – `32px`.
   - Semua komponen utama (Filter Bar, Tabel Data) dibungkus dalam **Floating White Card** terpisah dengan jarak antar kartu `20px` – `24px`.

---

## 2. Color Palette & Design Tokens

### Backgrounds & Surfaces
- **Sidebar Background**: `#0F172A`
- **Page Canvas**: `#F8FAFC`
- **Card Surface**: `#FFFFFF`
- **Input / Control Surface**: `#F1F5F9` (atau `#F8FAFC` dengan border `#E2E8F0`)

### Typography Colors
- **Primary Text / Headings**: `#0F172A`
- **Secondary / Subtitle Text**: `#64748B`
- **Table Header Text**: `#94A3B8` (Uppercase, tracking lebar)

### Action & Semantic Colors
- **Primary (Apply Filter)**: `#2563EB` (Hover: `#1D4ED8`)
- **Action `+ Group` (Indigo)**: `#5B5CE6` / `#4F46E5`
- **Action `+ Category` (Purple)**: `#9333EA` / `#A855F7`
- **Action `+ Stock In` (Emerald)**: `#10B981`
- **Action `- Stock Out` (Amber/Orange)**: `#D97706` / `#F59E0B`

### Soft Badge & Table Action Colors (Pastel Pill)
- **Active / OK / `+ Stock` (Green Soft)**: Background `#DCFCE7`, Text `#15803D`, Border (opsional) `#86EFAC`
- **View (Blue Soft)**: Background `#DBEAFE`, Text `#1D4ED8`
- **Edit (Indigo Soft)**: Background `#E0E7FF`, Text `#4338CA`
- **Warning / Disable Icon (Amber Soft)**: Background `#FEF3C7`, Text `#B45309`
- **Delete Icon (Red Soft)**: Background `#FEE2E2`, Text `#DC2626`

---

## 3. Typography

- **Font Family**: `Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif`
- **Page Heading (`Reagent Inventory`)**: `22px` – `24px`, `font-bold` (`700`), color `#0F172A`, `letter-spacing: -0.02em`.
- **Page Subtitle**: `13px`, `font-normal` (`400`), color `#64748B`.
- **Table Header**: `11px`, `font-bold` (`700`), `uppercase`, `letter-spacing: 0.06em`, color `#94A3B8`.
- **Table Cell Data**: `13px` – `14px`, color `#1E293B` (kolom nama utama & stok menggunakan `font-bold` / `font-semibold`).

---

## 4. Elevations & Border Radius

Gaya visual ini sangat mengandalkan **bentuk kapsul (*pill*)** dan **kartu dengan sudut membulat besar**.

- **Main Card (Filter & Table Container)**:
  - `border-radius: 20px` (`rounded-[20px]` atau `rounded-2xl`).
  - `box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04), 0 1px 3px rgba(15, 23, 42, 0.02)`.
  - `border: 1px solid rgba(226, 232, 240, 0.6)` (sangat tipis atau tanpa border keras).
- **Buttons, Inputs, Selects, Badges**:
  - **Wajib menggunakan `border-radius: 9999px` (`rounded-full`)** untuk semua tombol aksi, *dropdown filter*, kolom pencarian, dan *badge* status.
- **Icon-Only Action Buttons**:
  - Lingkaran penuh `32px x 32px` (`rounded-full`).

---

## 5. Component Specifications

### 5.1 Page Header & Action Bar
- Diletakkan langsung di atas area canvas (bukan di dalam kartu putih).
- **Kiri**: Judul utama (`h1`) dan deskripsi singkat 1 baris di bawahnya.
- **Kanan**: Deretan tombol aksi utama berbentuk *pill* (`gap-2.5` atau `gap-3`), dengan ikon `+` / `-` di sebelah kiri teks (`px-4 py-2 text-sm font-semibold text-white rounded-full shadow-sm`).

### 5.2 Filter Card
- Dibungkus dalam kartu putih (`rounded-2xl p-5 mb-6`).
- **Baris 1 (Grid 4 Kolom / Flex Wrap)**:
  - Kolom pencarian dengan ikon kaca pembesar di kiri (`bg-slate-50 border border-slate-200 rounded-full px-4 py-2.5 text-sm`).
  - Dropdown `All Groups`, `All Categories`, dan `Active Only` (gaya kapsul serupa dengan ikon panah chevron di kanan).
- **Baris 2**:
  - Tombol `Apply Filter` (Biru solid `#2563EB`, teks putih, ikon kaca pembesar).
  - Tombol `Reset` (Abu-abu sangat muda `#F1F5F9`, teks `#334155`, ikon putar/refresh).

### 5.3 Data Table Card
- Dibungkus dalam kartu putih terpisah (`rounded-2xl overflow-hidden px-6 py-4`).
- **Header (`thead`)**: Tanpa background abu-abu gelap, cukup teks `uppercase` abu-abu dengan garis bawah tipis (`border-b border-slate-100`).
- **Baris (`tbody tr`)**:
  - Padding vertikal lega (`py-4`).
  - Garis pemisah antar baris sangat halus (`border-b border-slate-100`, baris terakhir tanpa border).
  - Efek hover lembut (`hover:bg-slate-50/70 transition-colors`).
- **Status & MSDS Badge**:
  - `Active`: Pill hijau lembut dengan titik indikator (`• Active`).
  - `OK`: Pill hijau lembut dengan border tipis hijau dan ikon centang (`✓ OK`).
- **Kolom Actions (Rata Kanan)**:
  - Deretan tombol *pill* mini dan tombol ikon bulat (`gap-2 justify-end`):
    - Ikon Disable (Lingkaran kuning lembut)
    - `View` (Pill biru lembut + ikon mata)
    - `Edit` (Pill indigo lembut + ikon pensil)
    - `+ Stock` (Pill hijau lembut)
    - Ikon Delete (Lingkaran merah lembut + ikon tempat sampah)

---

## 6. AI Implementation Checklist

Saat membuat atau memodifikasi halaman menggunakan panduan ini, pastikan:
- [ ] Semua tombol, input, dropdown, dan badge menggunakan `rounded-full` (*pill shape*).
- [ ] Filter dan Tabel berada di dua kartu putih terpisah di atas latar belakang `#F8FAFC`.
- [ ] Hindari border hitam/abu-abu tebal; gunakan *soft drop shadow* dan `border-slate-100`.
- [ ] Gunakan warna *pastel soft* untuk tombol aksi di dalam baris tabel agar tidak menyaingi tombol aksi utama di pojok kanan atas.
- [ ] Pastikan spasi antar elemen konsisten (`gap-2` untuk aksi tabel, `gap-3` untuk tombol header, `gap-4` untuk grid filter).