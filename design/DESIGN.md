---
name: "Universitas Pendidikan Banua Design System"
description: "Sistem desain akademik modern untuk portal Universitas Pendidikan Banua dengan warna Deep Navy, Warm Gold, tipografi Plus Jakarta Sans & Inter, dan sudut membulat 12px."
---

## Overview

Sistem desain portal **Universitas Pendidikan Banua (UPB)** dirancang untuk menghadirkan pengalaman akademik yang modern, bersih, tepercaya, dan lega bagi tiga audiens utama: calon mahasiswa, mahasiswa aktif, serta dosen atau guru yang mencari perangkat ajar. Pendekatan visual memadukan kejelasan struktur editorial dengan keterbacaan tinggi, ruang napas yang luas, dan hierarki informasi yang tegas agar pengunjung dapat memahami profil institusi dengan cepat sekaligus langsung menuju Program Studi maupun repositori Perangkat Ajar.

## Colors

Palet warna berakar pada identitas akademik **Deep Navy** (`#0F172A`) sebagai warna utama yang berwibawa dan **Warm Gold** (`#D97706`) sebagai aksen kehormatan dan penarik perhatian. Permukaan utama menggunakan putih bersih (`#FFFFFF`) dan abu lembut (`#F8FAFC`) untuk menciptakan kontras tinggi (WCAG AA) dan keterbacaan nyaman pada layar desktop 1366 px.

- **Primary (`#0F172A`):** Deep Navy untuk elemen identitas utama, tombol primer, header gelap, dan footer.
- **Accent (`#D97706`):** Warm Gold untuk penekanan CTA utama, indikator penting, dan elemen sorotan akademik. Dipasangkan dengan teks gelap (`#0F172A`) pada tombol/badge berisi Warm Gold agar rasio kontras memenuhi WCAG AA (>= 4.5:1), serta `accent-text` (`#904D00`) untuk teks aksen di atas latar terang.
- **Surface (`#FFFFFF` & `#F8FAFC`):** Latar halaman putih bersih diselingi bagian abu lembut untuk memisahkan ritme antar-seksi tanpa garis pemisah yang berat.

```yaml
colors:
  deep-navy: "#0F172A"
  warm-gold: "#D97706"
  primary: "#0F172A"
  on-primary: "#FFFFFF"
  primary-container: "#EEF0FF"
  on-primary-container: "#0F172A"
  accent: "#D97706"
  on-accent: "#0F172A"
  accent-container: "#FFEDE3"
  on-accent-container: "#4D2600"
  accent-text: "#904D00"
  surface: "#FFFFFF"
  on-surface: "#0F172A"
  surface-container-low: "#F8FAFC"
  surface-container: "#F1F5F9"
  surface-container-high: "#E2E8F0"
  on-surface-variant: "#38485D"
  outline: "#68788F"
  outline-variant: "#CBD5E1"
  error: "#BF0715"
  on-error: "#FFFFFF"
  error-container: "#FFEDEA"
  on-error-container: "#690005"
  success: "#006E2D"
  on-success: "#FFFFFF"
  success-container: "#C5FFC8"
  on-success-container: "#003914"
  inverse-surface: "#0F172A"
  inverse-on-surface: "#FFFFFF"
```

## Typography

Sistem tipografi memadukan **Plus Jakarta Sans** untuk seluruh judul (heading dan angka statistik besar) dengan **Inter** untuk teks isi, navigasi, dan label antarmuka. Ukuran teks isi standar ditetapkan minimal **16 px** (`body-md`) untuk menjamin kenyamanan membaca di desktop 1366 px dan memenuhi standar aksesibilitas.

```yaml
typography:
  display-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 48px
    fontWeight: 700
    lineHeight: 58px
    letterSpacing: -0.75px
  display-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 40px
    letterSpacing: -0.5px
  headline-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 44px
    letterSpacing: -0.5px
  headline-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 36px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 36px
    letterSpacing: -0.25px
  headline-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: -0.1px
  title-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Inter"
    fontSize: 18px
    fontWeight: 400
    lineHeight: 28px
    letterSpacing: 0px
  body-md:
    fontFamily: "Inter"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Inter"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  label-md:
    fontFamily: "Inter"
    fontSize: 14px
    fontWeight: 500
    lineHeight: 20px
    letterSpacing: 0.1px
  label-sm:
    fontFamily: "Inter"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
```

## Layout & Spacing

Tata letak dirancang untuk viewport desktop **1366 px** dengan kontainer konten terpusat maksimal **1240 px** dan margin tepi yang lega (`64 px` di setiap sisi pada 1366 px, sehingga grid tetap bernapas). Sistem grid menggunakan 12 kolom dengan jarak antar-kolom `24 px` (`gutter-lg`) dan jarak antar-seksi vertikal `64 px`–`80 px` agar halaman terasa lega dan terstruktur.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 64px
  section-lg: 80px
  page-margin: 64px
```

## Elevation & Depth

Hierarki kedalaman dibangun secara halus melalui perbedaan nada permukaan (`surface` `#FFFFFF` vs `surface-container-low` `#F8FAFC`), dipadukan dengan border tipis `1px` (`outline-variant`) dan bayangan ambient yang sangat lembut (`0 4px 16px rgba(15, 23, 42, 0.06)`). Hindari bayangan tebal atau efek blur berlebihan.

## Shapes

Seluruh kartu, tombol utama, input, dan wadah konten menggunakan sudut membulat **12 px** (`rounded-md` / `rounded`) sebagai ciri khas visual yang ramah namun tetap profesional. Badge atau chip kecil menggunakan sudut `9999px` (`rounded-full`) atau `8px` (`rounded-sm`) saat berada di dalam kartu dengan padding `24px`.

```yaml
rounded:
  sm: 8px
  DEFAULT: 12px
  md: 12px
  lg: 16px
  full: 9999px
```

## Motion & Micro-interaction

Transisi bersifat cepat, presisi, dan tidak mengganggu fokus membaca. Perubahan warna tombol, hover kartu, dan fokus tautan berlangsung dalam `150ms` dengan kurva `ease-out`. Pergerakan hover kartu dibatasi pada translasi vertikal halus (`-2px`) tanpa mengubah tata letak.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 250ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
```

## Voice & Content Strategy

Seluruh salinan antarmuka ditulis dalam **Bahasa Indonesia** baku yang ramah, akademis, dan lugas.
- **Nada bicara:** Profesional, hangat, dan informatif—menghindari jargon pemasaran yang berlebihan.
- **Kapitalisasi:** *Title Case* untuk nama menu, judul bagian utama, dan label tombol; *Sentence case* untuk sub-judul, deskripsi kartu, berita, dan pengumuman.
- **Label aksi:** Gunakan frasa kata kerja yang jelas tujuannya, seperti *Cari Perangkat Ajar*, *Jelajahi Program Studi*, *Lihat Semua*, dan *Unduh*.
- **Angka & tanggal:** Gunakan pemisah ribuan titik untuk angka statistik (contoh: `12.450`), dan format tanggal Indonesia lengkap (contoh: `24 Desember 2026`).

## Components

Component implementations from the Stitch Design System (`assets/canvas_node_node_12796853779508357509`):

- **Badge** (`components/badge.html`) — `badge-status`, `badge-warning`, `badge-numeric`, `badge-dot`
- **Button** (`components/button.html`) — `button-primary`, `button-accent`, `button-secondary`, `button-primary-disabled`, `button-icon`, `button-with-icon`
- **Card** (`components/card.html`) — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Typography** (`components/typography.html`) — `typography-display`, `typography-headline`, `typography-body`, `typography-label`

### Badge

```html
<!-- Status & Warning -->
<div class="flex flex-wrap items-center gap-gutter-md">
  <!-- COMPONENT: badge-status -->
  <span
    data-component-id="badge-status"
    data-component-type="badge"
    data-component-variant="status"
    role="status"
    class="inline-flex items-center px-3 py-1 rounded-full bg-surface-container text-on-surface font-label text-label-sm"
  >
    <span data-design-text-token="label-sm">Modul</span>
  </span>

  <!-- COMPONENT: badge-warning -->
  <span
    data-component-id="badge-warning"
    data-component-type="badge"
    data-component-variant="warning"
    role="status"
    class="inline-flex items-center px-3 py-1 rounded-full bg-accent-container text-on-accent-container font-label text-label-sm"
  >
    <span data-design-text-token="label-sm">Penting</span>
  </span>

  <!-- COMPONENT: badge-numeric -->
  <span
    data-component-id="badge-numeric"
    data-component-type="badge"
    data-component-variant="numeric"
    role="status"
    class="inline-flex items-center justify-center min-w-6 h-6 px-2 rounded-full bg-primary text-on-primary font-label text-label-sm tabular-nums"
  >
    <span data-design-text-token="label-sm">3</span>
  </span>
</div>

<!-- Dot -->
<div class="flex flex-wrap items-center gap-gutter-md">
  <!-- COMPONENT: badge-dot -->
  <span
    data-component-id="badge-dot"
    data-component-type="badge"
    data-component-variant="dot"
    role="status"
    aria-label="Pembaruan tersedia"
    class="inline-block w-2.5 h-2.5 rounded-full bg-accent"
  >
  </span>
</div>
```

### Button

```html
<!-- Primary & Accent -->
<div class="flex flex-wrap items-center gap-gutter-md">
  <div class="flex flex-col items-start gap-gutter-xs">
    <span class="text-label-sm text-on-surface-variant">Primary</span>
    <!-- COMPONENT: button-primary -->
    <button
      data-component-id="button-primary"
      data-component-type="button"
      data-component-variant="primary"
      type="button"
      class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-md bg-primary text-on-primary font-label text-label-lg shadow-sm hover:opacity-90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary transition-opacity duration-state-change ease-state-change"
    >
      <span data-design-text-token="label-lg">Lihat Semua</span>
    </button>
  </div>

  <div class="flex flex-col items-start gap-gutter-xs">
    <span class="text-label-sm text-on-surface-variant">Accent (Hero CTA)</span>
    <!-- COMPONENT: button-accent -->
    <button
      data-component-id="button-accent"
      data-component-type="button"
      data-component-variant="primary"
      type="button"
      class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3.5 rounded-md bg-accent text-on-accent font-label text-label-lg shadow-sm hover:opacity-95 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent transition-opacity duration-state-change ease-state-change"
    >
      <span data-design-text-token="label-lg">Cari Perangkat Ajar</span>
    </button>
  </div>

  <div class="flex flex-col items-start gap-gutter-xs">
    <span class="text-label-sm text-on-surface-variant">Secondary (Outlined)</span>
    <!-- COMPONENT: button-secondary -->
    <button
      data-component-id="button-secondary"
      data-component-type="button"
      data-component-variant="secondary"
      type="button"
      class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-md bg-surface text-primary border border-outline-variant font-label text-label-lg hover:bg-surface-container-low focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary transition-colors duration-state-change ease-state-change"
    >
      <span data-design-text-token="label-lg">Jelajahi Program Studi</span>
    </button>
  </div>

  <div class="flex flex-col items-start gap-gutter-xs">
    <span class="text-label-sm text-on-surface-variant">Disabled</span>
    <!-- COMPONENT: button-primary-disabled -->
    <button
      data-component-id="button-primary-disabled"
      data-component-type="button"
      data-component-variant="primary"
      type="button"
      disabled
      class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-md bg-surface-container-high text-on-surface-variant font-label text-label-lg opacity-60 cursor-not-allowed"
    >
      <span data-design-text-token="label-lg">Tidak Tersedia</span>
    </button>
  </div>
</div>

<!-- Icon -->
<div class="flex flex-wrap items-center gap-gutter-md">
  <!-- COMPONENT: button-icon -->
  <button
    data-component-id="button-icon"
    data-component-type="button"
    data-component-variant="icon"
    type="button"
    aria-label="Tutup dialog"
    class="inline-flex items-center justify-center w-11 h-11 rounded-md bg-surface-container-low text-on-surface border border-outline-variant hover:bg-surface-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary transition-colors duration-state-change ease-state-change"
  >
    <span class="material-symbols-outlined text-on-surface" aria-hidden="true">close</span>
  </button>
</div>

<!-- With Icon -->
<div class="flex flex-wrap items-center gap-gutter-md">
  <!-- COMPONENT: button-with-icon -->
  <button
    data-component-id="button-with-icon"
    data-component-type="button"
    data-component-variant="with-icon"
    type="button"
    class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded-md bg-primary text-on-primary font-label text-label-lg hover:opacity-90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary transition-opacity duration-state-change ease-state-change"
  >
    <span class="material-symbols-outlined text-on-primary" aria-hidden="true">download</span>
    <span data-design-text-token="label-lg">Unduh</span>
  </button>
</div>
```

### Card

```html
<!-- Elevated -->
<div class="grid grid-cols-2 gap-gutter-lg">
  <!-- COMPONENT: card-elevated -->
  <article
    data-component-id="card-elevated"
    data-component-type="card"
    data-component-variant="elevated"
    class="bg-surface rounded-md border border-outline-variant shadow-sm overflow-hidden flex flex-col"
  >
    <div class="p-gutter-lg flex flex-col gap-gutter-sm">
      <header>
        <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-on-surface">Judul Kartu Berita</h3>
        <p data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">24 Desember 2026</p>
      </header>
      <div>
        <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Ringkasan berita akademik dengan teks isi minimal 16 px agar nyaman dibaca.</p>
      </div>
    </div>
  </article>
</div>

<!-- Action -->
<div class="grid grid-cols-2 gap-gutter-lg">
  <!-- COMPONENT: card-action -->
  <article
    data-component-id="card-action"
    data-component-type="card"
    data-component-variant="action"
    class="bg-surface rounded-md border border-outline-variant shadow-sm p-gutter-lg flex flex-col justify-between gap-gutter-md"
  >
    <header class="flex flex-col gap-gutter-xs">
      <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-on-surface">Modul Ajar Literasi Numerasi</h3>
      <p data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">Pendidikan Matematika</p>
    </header>
    <div>
      <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Panduan terstruktur untuk pembelajaran kontekstual tingkat sekolah menengah.</p>
    </div>
    <footer class="pt-gutter-sm">
      <button
        data-component-id="button-with-icon"
        data-component-type="button"
        data-component-variant="with-icon"
        type="button"
        class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded-md bg-primary text-on-primary font-label text-label-lg hover:opacity-90 transition-opacity duration-state-change ease-state-change"
      >
        <span class="material-symbols-outlined text-on-primary" aria-hidden="true">download</span>
        <span data-design-text-token="label-lg">Unduh</span>
      </button>
    </footer>
  </article>
</div>

<!-- Interactive -->
<div class="grid grid-cols-2 gap-gutter-lg">
  <!-- COMPONENT: card-interactive -->
  <a
    href="#program-studi"
    data-component-id="card-interactive"
    data-component-type="card"
    data-component-variant="interactive"
    class="bg-surface rounded-md border border-outline-variant shadow-sm p-gutter-lg flex flex-col gap-gutter-sm hover:border-primary hover:-translate-y-0.5 transition-all duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
  >
    <header>
      <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-on-surface">Pendidikan Teknologi Informasi</h3>
      <p data-design-text-token="label-md" class="font-label text-label-md text-accent-text">S1 • Akreditasi Unggul</p>
    </header>
    <div>
      <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Mempersiapkan pendidik adaptif di bidang rekayasa perangkat lunak dan media ajar digital.</p>
    </div>
  </a>

  <!-- COMPONENT: card-interactive-2 -->
  <div
    role="button"
    tabindex="0"
    data-component-id="card-interactive-2"
    data-component-type="card"
    data-component-variant="interactive"
    class="bg-surface rounded-md border border-outline-variant shadow-sm p-gutter-lg flex flex-col gap-gutter-sm hover:border-accent hover:-translate-y-0.5 transition-all duration-state-change ease-state-change cursor-pointer focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
  >
    <header>
      <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-on-surface">Modul Ajar</h3>
      <p data-design-text-token="label-md" class="font-label text-label-md text-on-surface-variant">420+ Dokumen</p>
    </header>
    <div>
      <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">Bahan ajar lengkap siap pakai untuk perkuliahan dan sekolah.</p>
    </div>
  </div>
</div>
```

### Typography

```html
<!-- Display & Headline -->
<div class="flex flex-col gap-gutter-md">
  <!-- COMPONENT: typography-display -->
  <h1
    data-component-id="typography-display"
    data-component-type="typography"
    data-component-variant="display"
    data-design-text-token="display-lg"
    class="font-display text-display-lg text-on-surface text-balance"
  >Mencetak Pendidik Unggul &amp; Inovatif</h1>

  <!-- COMPONENT: typography-headline -->
  <h2
    data-component-id="typography-headline"
    data-component-type="typography"
    data-component-variant="headline"
    data-design-text-token="headline-lg"
    class="font-headline text-headline-lg text-on-surface text-balance"
  >Program Studi Unggulan</h2>
</div>

<!-- Body -->
<div class="flex flex-col gap-gutter-md max-w-prose">
  <!-- COMPONENT: typography-body -->
  <p
    data-component-id="typography-body"
    data-component-type="typography"
    data-component-variant="body"
    data-design-text-token="body-md"
    class="font-body text-body-md text-on-surface-variant text-pretty"
  >Universitas Pendidikan Banua menyediakan layanan pendidikan tinggi keguruan serta repositori perangkat ajar terbuka bagi guru dan dosen di seluruh Indonesia.</p>
</div>

<!-- Label -->
<div class="flex flex-wrap items-center gap-gutter-md">
  <!-- COMPONENT: typography-label -->
  <span
    data-component-id="typography-label"
    data-component-type="typography"
    data-component-variant="label"
    data-design-text-token="label-md"
    class="font-label text-label-md text-on-surface-variant"
  >Fakultas Keguruan &amp; Ilmu Pendidikan</span>
</div>
```
