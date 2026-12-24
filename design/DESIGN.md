# Design System — Politeknik Pariwisata Indonesia

> Diekstrak dari proyek Stitch **Politeknik Pariwisata Indonesia** (`projects/14014958546554329551`, design system: `Politeknik Pariwisata Indonesia — Design System`).

## Overview

Sistem desain ini dirancang untuk Portal Web Resmi **Politeknik Pariwisata Indonesia** dan ekosistem digitalnya (termasuk portal Wisata Edukasi, Galeri Kegiatan, serta Dashboard Admin CMS). Pendekatan visualnya menggabungkan **Corporate / Modern** dengan sentuhan **Editorial Hospitality** ala hotel bintang 5 dan institusi vokasi pariwisata bertaraf global: kredibel, hangat, bersih, dan terstruktur dengan ruang kosong (*whitespace*) yang lega.

Target pengguna mencakup calon mahasiswa & orang tua (pendaftar PMB), sekolah & instansi (pemesan paket wisata edukasi), mitra industri perhotelan/penerbangan, serta pengelola konten internal kampus.

### Daftar Halaman di Proyek Stitch

| Halaman | Screen ID | Dimensi | Device |
| --- | --- | --- | --- |
| Beranda — Politeknik Pariwisata Indonesia | `node_8421565366401758148` | `1280 × 3795 px` | Desktop |
| Wisata Edukasi — Politeknik Pariwisata Indonesia | `node_2705277728844218385` | `1280 × 1890 px` | Desktop |
| Galeri Kegiatan — Politeknik Pariwisata Indonesia | `node_1768063437098006134` | `1280 × 1395 px` | Desktop |
| Admin CMS — Dashboard | `node_14493789942990086644` | `1280 × 1024 px` | Desktop |

---

## Colors (Warna)

Palet warna berakar pada identitas akademik **Deep Navy Blue** (`#0F2A44`) yang berwibawa, dipadukan dengan **Warm Gold / Amber** (`#C89B3C` dan `#D4AF37`) sebagai aksen kehangatan dan prestasi, di atas kanvas terang **Off-white** (`#F8FAFC`) dan **Pure White** (`#FFFFFF`).

- **Deep Navy (`primary`):** Warna utama untuk navigasi, footer, header sidebar admin, serta penekanan kredibilitas institusi.
- **Warm Gold (`secondary` / `warm-gold`):** Digunakan terukur untuk tombol CTA utama ("Daftar PMB"), badge akreditasi "Unggul", dan sorotan paket wisata.
- **Surface & Text:** Latar Off-white (`#F8FAFC`) dengan kartu Pure White (`#FFFFFF`), teks utama Charcoal (`#1E293B`), dan teks pendukung Slate Gray (`#64748B` / `#505F76`).

### Warna Brand & Semantik

| Token | Hex | Peran / Kegunaan |
| --- | --- | --- |
| `deep-navy` | `#0F2A44` | Brand utama, navbar, footer, sidebar admin |
| `warm-gold` | `#C89B3C` | Aksen sekunder, CTA utama, highlight |
| `champagne-gold` | `#D4AF37` | Hover tombol primary / aksen emas terang |
| `slate-gray` | `#64748B` | Outline & teks pendukung |
| `success` | `#15803D` | Status sukses / aktif |
| `on-success` | `#FFFFFF` | Teks di atas `success` |
| `success-container` | `#DCFCE7` | Latar badge status "Aktif" |
| `on-success-container` | `#14532D` | Teks badge status "Aktif" |
| `warning` | `#B45309` | Status peringatan |
| `on-warning` | `#FFFFFF` | Teks di atas `warning` |
| `warning-container` | `#FEF3C7` | Latar badge "Baik Sekali" / peringatan |
| `on-warning-container` | `#78350F` | Teks badge peringatan |

### Light Mode Tokens

| Token | Hex | Kegunaan |
| --- | --- | --- |
| `light.primary` | `#0F2A44` | Elemen utama, tombol sekunder, tab aktif |
| `light.on-primary` | `#FFFFFF` | Teks/ikon di atas `primary` |
| `light.primary-container` | `#E9F1FF` | Hover ikon edit, container primer lembut |
| `light.on-primary-container` | `#001D36` | Teks di atas `primary-container` |
| `light.secondary` | `#C89B3C` | Tombol CTA utama, badge numerik & dot |
| `light.on-secondary` | `#0F2A44` | Teks di atas `secondary` |
| `light.secondary-container` | `#FFEFD6` | Latar badge "D4 · Unggul" |
| `light.on-secondary-container` | `#261900` | Teks badge "D4 · Unggul" |
| `light.surface` | `#F8FAFC` | Latar halaman (canvas) |
| `light.on-surface` | `#1E293B` | Teks utama (judul/isi) |
| `light.surface-container-lowest` | `#FFFFFF` | Latar kartu, modal, input putih |
| `light.surface-container-low` | `#F1F5F9` | Header tabel, hover baris & tombol tersier |
| `light.surface-container` | `#EEF1F8` | Surface bertingkat netral |
| `light.surface-container-high` | `#E0E2EA` | Surface penekanan lembut |
| `light.on-surface-variant` | `#505F76` | Teks pendukung, header tabel, placeholder |
| `light.outline` | `#64748B` | Garis batas kuat |
| `light.outline-variant` | `#CBD5E1` | Garis batas tipis kartu/input/divider |
| `light.error` | `#BA1A1A` | Aksi hapus / error |
| `light.on-error` | `#FFFFFF` | Teks di atas `error` |
| `light.error-container` | `#FFDAD6` | Latar badge "Nonaktif" / hover hapus |
| `light.on-error-container` | `#410002` | Teks badge "Nonaktif" |

### Dark Mode Tokens

| Token | Hex |
| --- | --- |
| `dark.primary` | `#B0C9EA` |
| `dark.on-primary` | `#001D36` |
| `dark.primary-container` | `#18324C` |
| `dark.on-primary-container` | `#D1E4FF` |
| `dark.secondary` | `#F0BF5C` |
| `dark.on-secondary` | `#261900` |
| `dark.secondary-container` | `#5D4200` |
| `dark.on-secondary-container` | `#FFEFD6` |
| `dark.surface` | `#0B1C30` |
| `dark.on-surface` | `#E9F1FF` |
| `dark.surface-container-lowest` | `#061220` |
| `dark.surface-container-low` | `#13263B` |
| `dark.surface-container` | `#18324C` |
| `dark.surface-container-high` | `#213145` |
| `dark.on-surface-variant` | `#9CACC5` |
| `dark.outline` | `#8292AA` |
| `dark.outline-variant` | `#38485D` |
| `dark.error` | `#FFB4AB` |
| `dark.on-error` | `#690005` |
| `dark.error-container` | `#93000A` |
| `dark.on-error-container` | `#FFDAD6` |

---

## Typography (Font)

Sistem tipografi menggunakan **Poppins** secara konsisten untuk judul besar, headline, navigasi, dan teks isi agar tampil bersih, modern, dan mudah dibaca di desktop maupun mobile, serta **Source Code Pro** untuk angka teknis, kode, atau metrik tabel (dipadukan dengan `tabular-nums`).

Ikon menggunakan **Material Symbols Outlined**.

| Token | Font Family | Size | Weight | Line Height | Letter Spacing |
| --- | --- | --- | --- | --- | --- |
| `display-lg` | Poppins | `48px` | `700` | `56px` | `-0.5px` |
| `display-lg-mobile` | Poppins | `32px` | `700` | `40px` | `-0.25px` |
| `headline-lg` | Poppins | `36px` | `700` | `44px` | `-0.25px` |
| `headline-lg-mobile` | Poppins | `28px` | `700` | `36px` | `-0.25px` |
| `headline-md` | Poppins | `24px` | `600` | `32px` | `0px` |
| `title-lg` | Poppins | `20px` | `600` | `28px` | `0px` |
| `title-md` | Poppins | `16px` | `600` | `24px` | `0px` |
| `body-lg` | Poppins | `16px` | `400` | `26px` | `0px` |
| `body-md` | Poppins | `14px` | `400` | `22px` | `0px` |
| `label-lg` | Poppins | `14px` | `600` | `20px` | `0.1px` |
| `label-md` | Poppins | `12px` | `600` | `16px` | `0.2px` |
| `label-sm` | Poppins | `12px` | `500` | `16px` | `0.3px` |
| `mono-md` | Source Code Pro | `14px` | `500` | `20px` | `0px` |

---

## Layout & Spacing (Jarak)

Tata letak portal publik menggunakan **Fixed-Max-Width Grid** (maksimal `1280px` / `max-w-7xl`, `12` kolom di desktop dan `1` kolom di mobile) dengan ritme spasi kelipatan `4px` / `8px`. Halaman Admin CMS menggunakan layout sidebar tetap (`256px`) di kiri dan area konten utama yang lega di kanan.

| Token | Nilai | Kegunaan |
| --- | --- | --- |
| `gutter-xs` | `4px` | Jarak mikro antar ikon dan teks dalam badge |
| `gutter-sm` | `8px` | Jarak rapat antar tombol aksi / tab / elemen kartu |
| `gutter-md` | `16px` | Padding toolbar, cell tabel, jarak konten sedang |
| `gutter-lg` | `24px` | Padding kartu, grid gap utama, horizontal button padding |
| `gutter-xl` | `32px` | Jarak besar antar blok dalam section |
| `section` | `64px` | Jarak vertikal antar section standar |
| `section-lg` | `80px` | Jarak vertikal antar section besar (hero / fitur utama) |
| `page-margin` | `24px` | Margin horizontal minimum halaman |

### Shapes (Border Radius)

Sudut membulat dirancang ramah namun tetap tegas: tombol CTA utama dan tab filter menggunakan bentuk *pill* (`9999px`), kartu program studi/galeri/tabel menggunakan `rounded-lg` (`16px`) atau `rounded-md` (`12px`), dan input/tombol aksi menggunakan `DEFAULT` (`8px`).

| Token | Nilai |
| --- | --- |
| `rounded.sm` | `4px` |
| `rounded.DEFAULT` | `8px` |
| `rounded.md` | `12px` |
| `rounded.lg` | `16px` |
| `rounded.xl` | `24px` |
| `rounded.full` | `9999px` |

### Elevation & Depth

Hierarki visual mengandalkan pemisahan permukaan tonal (`surface` `#F8FAFC` dengan kartu `surface-container-lowest` `#FFFFFF`), garis batas tipis beropasitas rendah (`outline-variant` / `border-light-outline-variant/60`), serta bayangan ambient yang sangat lembut (`shadow-sm`) untuk kartu mengambang (*floating stats card*) dan modal lightbox. Hindari bayangan tebal yang berat.

### Motion & Micro-interaction

Hanya properti `transform`, `opacity`, dan warna yang dianimasikan.

| Token | Duration | Delay | Timing Function | Kegunaan |
| --- | --- | --- | --- | --- |
| `state-change` | `150ms` | `0ms` | `ease-out` | Hover tombol, tab, baris tabel, link |
| `surface-enter` | `250ms` | `0ms` | `cubic-bezier(0.2, 0, 0, 1)` | Kemunculan modal lightbox / panel |
| `media-zoom` | `350ms` | `0ms` | `cubic-bezier(0.2, 0, 0, 1)` | Zoom halus gambar galeri & kartu |

---

## Voice & Content Strategy

- **Nada bicara:** Profesional, hangat, mengundang, dan informatif dalam Bahasa Indonesia baku yang modern.
- **Kapitalisasi:** *Title Case* untuk judul halaman, nama program studi, dan nama paket wisata; *Sentence case* untuk deskripsi, FAQ, dan pengumuman.
- **Label aksi:** Gunakan kata kerja yang jelas dan spesifik hasil, seperti `"Daftar PMB Sekarang"`, `"Pesan via WhatsApp"`, `"Lihat Detail"`, `"Baca Selengkapnya"`.
- **Format angka & harga:** Gunakan format Rupiah Indonesia (`Rp 250.000`, `Rp 185.000`, `Rp 650.000`) dengan kelas `tabular-nums` pada harga, metrik statistik, dan kolom tabel admin.

---

## Components (Komponen)

Berikut spesifikasi dan implementasi kanonik HTML/Tailwind dari 5 komponen inti pada design system Stitch:

1. **Badge** (`components/badge.html`) — Feedback
   - Varian: `badge-numeric`, `badge-status`, `badge-success`, `badge-warning`, `badge-error`, `badge-dot`
2. **Button** (`components/button.html`) — Actions
   - Varian: `button-primary`, `button-secondary`, `button-tertiary`, `button-icon`, `button-with-icon`
3. **Card** (`components/card.html`) — Containment
   - Varian: `card-elevated`, `card-action`, `card-interactive`
4. **Table** (`components/table.html`) — Navigation / Data Display
   - Varian: `table-interactive`
5. **Tabs** (`components/tabs.html`) — Navigation
   - Varian: `tabs-horizontal`

### 1. Badge

```html
<!-- COMPONENT: badge-numeric -->
<span
  data-component-id="badge-numeric"
  data-component-type="badge"
  data-component-variant="numeric"
  role="status"
  class="inline-flex items-center justify-center min-w-6 h-6 px-gutter-sm rounded-full bg-light-secondary text-light-on-secondary font-label text-label-sm tabular-nums"
>
  <span data-design-text-token="label-sm">12</span>
</span>

<!-- COMPONENT: badge-status -->
<span
  data-component-id="badge-status"
  data-component-type="badge"
  data-component-variant="status"
  role="status"
  class="inline-flex items-center gap-gutter-xs px-gutter-md py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-md"
>
  <span data-design-text-token="label-md">D4 &middot; Unggul</span>
</span>

<!-- COMPONENT: badge-success -->
<span
  data-component-id="badge-success"
  data-component-type="badge"
  data-component-variant="success"
  role="status"
  class="inline-flex items-center gap-gutter-xs px-gutter-md py-1 rounded-full bg-success-container text-on-success-container font-label text-label-md"
>
  <span data-design-text-token="label-md">Aktif</span>
</span>

<!-- COMPONENT: badge-warning -->
<span
  data-component-id="badge-warning"
  data-component-type="badge"
  data-component-variant="warning"
  role="status"
  class="inline-flex items-center gap-gutter-xs px-gutter-md py-1 rounded-full bg-warning-container text-on-warning-container font-label text-label-md"
>
  <span data-design-text-token="label-md">D4 &middot; Baik Sekali</span>
</span>

<!-- COMPONENT: badge-error -->
<span
  data-component-id="badge-error"
  data-component-type="badge"
  data-component-variant="error"
  role="status"
  class="inline-flex items-center gap-gutter-xs px-gutter-md py-1 rounded-full bg-light-error-container text-light-on-error-container font-label text-label-md"
>
  <span data-design-text-token="label-md">Nonaktif</span>
</span>

<!-- COMPONENT: badge-dot -->
<span
  data-component-id="badge-dot"
  data-component-type="badge"
  data-component-variant="dot"
  role="status"
  aria-label="Notifikasi baru"
  class="inline-block w-2.5 h-2.5 rounded-full bg-light-secondary"
></span>
```

### 2. Button

```html
<!-- COMPONENT: button-primary -->
<button
  data-component-id="button-primary"
  data-component-type="button"
  data-component-variant="primary"
  type="button"
  class="inline-flex items-center justify-center gap-gutter-sm rounded-full bg-light-secondary text-light-on-secondary px-gutter-lg py-3 font-label text-label-lg shadow-sm hover:bg-champagne-gold focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-state-change ease-state-change disabled:opacity-50 disabled:cursor-not-allowed"
>
  <span data-design-text-token="label-lg">Daftar PMB Sekarang</span>
</button>

<!-- COMPONENT: button-secondary -->
<button
  data-component-id="button-secondary"
  data-component-type="button"
  data-component-variant="secondary"
  type="button"
  class="inline-flex items-center justify-center gap-gutter-sm rounded-full bg-light-primary text-light-on-primary px-gutter-lg py-3 font-label text-label-lg hover:bg-deep-navy/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-state-change ease-state-change disabled:opacity-50 disabled:cursor-not-allowed"
>
  <span data-design-text-token="label-lg">Lihat Detail</span>
</button>

<!-- COMPONENT: button-tertiary -->
<button
  data-component-id="button-tertiary"
  data-component-type="button"
  data-component-variant="tertiary"
  type="button"
  class="inline-flex items-center justify-center gap-gutter-sm rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-primary px-gutter-lg py-3 font-label text-label-lg hover:bg-light-surface-container-low focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-state-change ease-state-change"
>
  <span data-design-text-token="label-lg">Detail Paket</span>
</button>

<!-- COMPONENT: button-icon -->
<button
  data-component-id="button-icon"
  data-component-type="button"
  data-component-variant="icon"
  type="button"
  aria-label="Tutup dialog"
  class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface hover:bg-light-surface-container-low focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-state-change ease-state-change"
>
  <span class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span>
</button>

<!-- COMPONENT: button-with-icon -->
<button
  data-component-id="button-with-icon"
  data-component-type="button"
  data-component-variant="with-icon"
  type="button"
  class="inline-flex items-center justify-center gap-gutter-sm rounded-full bg-light-primary text-light-on-primary px-gutter-lg py-3 font-label text-label-lg hover:bg-deep-navy/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-state-change ease-state-change"
>
  <span class="material-symbols-outlined text-title-md" aria-hidden="true">chat</span>
  <span data-design-text-token="label-lg">Pesan via WhatsApp</span>
</button>
```

### 3. Card

```html
<!-- COMPONENT: card-elevated -->
<article
  data-component-id="card-elevated"
  data-component-type="card"
  data-component-variant="elevated"
  class="bg-light-surface-container-lowest border border-light-outline-variant/60 rounded-lg p-gutter-lg shadow-sm flex flex-col gap-gutter-sm"
>
  <header class="flex items-center justify-between gap-gutter-sm">
    <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-light-primary">92% Lulusan Terserap Kerja</h3>
    <span class="material-symbols-outlined text-warm-gold text-headline-md" aria-hidden="true">workspace_premium</span>
  </header>
  <div>
    <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant">Lulusan bekerja di jaringan hotel bintang 5 dan maskapai internasional dalam 6 bulan.</p>
  </div>
</article>

<!-- COMPONENT: card-action -->
<article
  data-component-id="card-action"
  data-component-type="card"
  data-component-variant="action"
  class="bg-light-surface-container-lowest border border-light-outline-variant/60 rounded-lg p-gutter-lg shadow-sm flex flex-col justify-between gap-gutter-md"
>
  <div class="flex flex-col gap-gutter-sm">
    <header>
      <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-light-primary">Table Manner &amp; Teaching Hotel Tour</h3>
      <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant">Durasi 1 Hari &middot; Min. 20 Peserta</p>
    </header>
    <div>
      <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant">Pelatihan etika jamuan internasional dan tur fasilitas hotel praktik standar bintang 5.</p>
    </div>
  </div>
  <footer class="pt-gutter-sm border-t border-light-outline-variant/50 flex items-center justify-between gap-gutter-md">
    <span data-design-text-token="title-md" class="font-title text-title-md text-light-primary tabular-nums">Rp 250.000</span>
    <button type="button" class="inline-flex items-center justify-center rounded-full bg-light-primary text-light-on-primary px-gutter-md py-2 font-label text-label-md hover:bg-deep-navy/90 transition-colors duration-state-change">
      <span data-design-text-token="label-md">Pesan via WhatsApp</span>
    </button>
  </footer>
</article>

<!-- COMPONENT: card-interactive -->
<a
  href="#detail-berita"
  data-component-id="card-interactive"
  data-component-type="card"
  data-component-variant="interactive"
  class="group bg-light-surface-container-lowest border border-light-outline-variant/60 rounded-lg p-gutter-lg shadow-sm hover:border-light-secondary transition-colors duration-state-change flex flex-col gap-gutter-sm"
>
  <header>
    <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-light-primary group-hover:text-warm-gold transition-colors duration-state-change">Wisuda Angkatan XXIV Politeknik Pariwisata</h3>
    <p data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface-variant">18 Desember 2026</p>
  </header>
  <div>
    <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant">Sebanyak 420 lulusan vokasi pariwisata resmi dikukuhkan dan siap berkarya di industri global.</p>
  </div>
</a>
```

### 4. Table

```html
<!-- COMPONENT: table-interactive -->
<div
  data-component-id="table-interactive"
  data-component-type="table"
  data-component-variant="interactive"
  class="bg-light-surface-container-lowest border border-light-outline-variant/60 rounded-lg shadow-sm overflow-hidden"
>
  <div class="p-gutter-md border-b border-light-outline-variant/60 flex flex-wrap items-center justify-between gap-gutter-md">
    <div class="relative w-full sm:w-72">
      <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-light-on-surface-variant text-title-md" aria-hidden="true">search</span>
      <input
        type="search"
        placeholder="Cari judul atau kategori..."
        class="w-full pl-10 pr-gutter-md py-2 rounded-md border border-light-outline-variant bg-light-surface text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary"
      />
    </div>
  </div>
  <div class="overflow-x-auto">
    <table class="w-full text-left border-collapse">
      <thead class="bg-light-surface-container-low border-b border-light-outline-variant/60">
        <tr>
          <th scope="col" class="px-gutter-lg py-3 font-label text-label-md text-light-on-surface-variant">
            <span data-design-text-token="label-md">Konten / Paket</span>
          </th>
          <th scope="col" class="px-gutter-lg py-3 font-label text-label-md text-light-on-surface-variant">
            <span data-design-text-token="label-md">Kategori</span>
          </th>
          <th scope="col" class="px-gutter-lg py-3 font-label text-label-md text-light-on-surface-variant">
            <span data-design-text-token="label-md">Status</span>
          </th>
          <th scope="col" class="px-gutter-lg py-3 font-label text-label-md text-light-on-surface-variant text-right">
            <span data-design-text-token="label-md">Aksi</span>
          </th>
        </tr>
      </thead>
      <tbody class="divide-y divide-light-outline-variant/50">
        <tr class="hover:bg-light-surface-container-low/60 transition-colors duration-state-change">
          <td class="px-gutter-lg py-gutter-md">
            <span data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface font-medium">Table Manner &amp; Teaching Hotel Tour</span>
          </td>
          <td class="px-gutter-lg py-gutter-md">
            <span data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant">Paket Wisata</span>
          </td>
          <td class="px-gutter-lg py-gutter-md">
            <span class="inline-flex items-center px-gutter-md py-1 rounded-full bg-success-container text-on-success-container font-label text-label-sm">
              <span data-design-text-token="label-sm">Aktif</span>
            </span>
          </td>
          <td class="px-gutter-lg py-gutter-md text-right">
            <div class="inline-flex items-center gap-gutter-sm">
              <button type="button" aria-label="Edit item" class="p-1.5 rounded-md text-light-primary hover:bg-light-primary-container transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
              </button>
              <button type="button" aria-label="Hapus item" class="p-1.5 rounded-md text-light-error hover:bg-light-error-container transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
              </button>
            </div>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>
```

### 5. Tabs

```html
<!-- COMPONENT: tabs-horizontal -->
<div
  data-component-id="tabs-horizontal"
  data-component-type="tabs"
  data-component-variant="horizontal"
>
  <div role="tablist" aria-label="Filter kategori galeri" class="flex flex-wrap items-center gap-gutter-sm">
    <button
      role="tab"
      id="tab-semua"
      aria-selected="true"
      aria-controls="panel-semua"
      tabindex="0"
      class="px-gutter-lg py-2 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg transition-colors duration-state-change"
    >
      <span data-design-text-token="label-lg">Semua</span>
    </button>
    <button
      role="tab"
      id="tab-fasilitas"
      aria-selected="false"
      aria-controls="panel-fasilitas"
      tabindex="-1"
      class="px-gutter-lg py-2 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface-variant hover:bg-light-surface-container-low font-label text-label-lg transition-colors duration-state-change"
    >
      <span data-design-text-token="label-lg">Fasilitas</span>
    </button>
    <button
      role="tab"
      id="tab-praktik"
      aria-selected="false"
      aria-controls="panel-praktik"
      tabindex="-1"
      class="px-gutter-lg py-2 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface-variant hover:bg-light-surface-container-low font-label text-label-lg transition-colors duration-state-change"
    >
      <span data-design-text-token="label-lg">Praktik</span>
    </button>
  </div>

  <div
    role="tabpanel"
    id="panel-semua"
    aria-labelledby="tab-semua"
    tabindex="0"
    class="mt-gutter-md p-gutter-md bg-light-surface-container-lowest rounded-lg border border-light-outline-variant/60"
  >
    <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant">Menampilkan seluruh dokumentasi fasilitas dan kegiatan mahasiswa.</p>
  </div>
</div>
```
