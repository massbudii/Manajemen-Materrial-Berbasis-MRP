---
name: "Medina Aqsa Arthatama Design System"
description: "Sistem desain korporat modern untuk aplikasi monitoring material proyek & MRP PT. Medina Aqsa Arthatama dengan palet Biru Royal dan Merah Marun."
---

## Overview

Sistem desain ini dirancang untuk aplikasi web manajemen properti, monitoring material proyek, dan perencanaan kebutuhan material (MRP) milik **PT. Medina Aqsa Arthatama**. Kepribadian merek memadukan ketegasan korporat, akurasi teknis lapangan, dan keterbacaan data yang tinggi bagi tiga peran utama: Admin Proyek, Mandor Lapangan, dan Owner.

Gaya visual mengusung **Corporate / Modern** dengan latar terang bersih (`#F8FAFC`), kartu putih kontras tinggi, hierarki tipografi geometris yang tegas, serta penggunaan aksen **Biru Royal (`#0B4DA2`)** untuk aksi utama dan **Merah Marun (`#9B1B20`)** untuk peringatan stok kritis dan indikator prioritas tinggi.

## Colors

Palet warna berakar pada identitas logo PT. Medina Aqsa Arthatama: Biru Royal sebagai warna primer dan Merah Marun sebagai aksen sekunder yang juga berfungsi sebagai penanda status kritis pada MRP.

- **Primary (`#0B4DA2`):** Biru Royal untuk tombol aksi utama, status aktif navigasi, garis progres positif, dan elemen fokus.
- **Secondary (`#9B1B20`):** Merah Marun untuk peringatan stok kritis, indikator deviasi RAB, dan aksen identitas perusahaan.
- **Surface (`#F8FAFC`):** Latar kanvas terang bersih (`slate-50`) yang menjaga fokus pada tabel data, grafik, dan kartu metrik.

```yaml
colors:
  royal-blue: "#0B4DA2"
  maroon-red: "#9B1B20"
  success: "#15803D"
  on-success: "#FFFFFF"
  success-container: "#DCFCE7"
  on-success-container: "#14532D"
  warning: "#B45309"
  on-warning: "#FFFFFF"
  warning-container: "#FEF3C7"
  on-warning-container: "#78350F"
  light:
    primary: "#0B4DA2"
    on-primary: "#FFFFFF"
    primary-container: "#D8E2FF"
    on-primary-container: "#001A41"
    secondary: "#9B1B20"
    on-secondary: "#FFFFFF"
    secondary-container: "#FFDAD7"
    on-secondary-container: "#410004"
    tertiary: "#255CB1"
    on-tertiary: "#FFFFFF"
    tertiary-container: "#EDF0FF"
    on-tertiary-container: "#002E69"
    error: "#9B1B20"
    on-error: "#FFFFFF"
    error-container: "#FFDAD7"
    on-error-container: "#410004"
    background: "#F8FAFC"
    on-background: "#0F172A"
    surface: "#F8FAFC"
    surface-dim: "#E2E8F0"
    surface-bright: "#FFFFFF"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F1F5F9"
    surface-container: "#E2E8F0"
    surface-container-high: "#CBD5E1"
    surface-container-highest: "#94A3B8"
    on-surface: "#0F172A"
    surface-variant: "#E2E8F0"
    on-surface-variant: "#475569"
    outline: "#64748B"
    outline-variant: "#CBD5E1"
    inverse-surface: "#1E293B"
    inverse-on-surface: "#F8FAFC"
    inverse-primary: "#ADC6FF"
    shadow: "#0F172A"
    scrim: "#0F172A"
  dark:
    primary: "#ADC6FF"
    on-primary: "#002E69"
    primary-container: "#0B4DA2"
    on-primary-container: "#D8E2FF"
    secondary: "#FFB3AE"
    on-secondary: "#68000B"
    secondary-container: "#8F1019"
    on-secondary-container: "#FFDAD7"
    tertiary: "#80ABFF"
    on-tertiary: "#001A41"
    tertiary-container: "#004494"
    on-tertiary-container: "#EDF0FF"
    error: "#FFB4AB"
    on-error: "#690005"
    error-container: "#93000A"
    on-error-container: "#FFDAD6"
    background: "#0F172A"
    on-background: "#F1F5F9"
    surface: "#0F172A"
    surface-dim: "#0B1120"
    surface-bright: "#1E293B"
    surface-container-lowest: "#0B1120"
    surface-container-low: "#1E293B"
    surface-container: "#334155"
    surface-container-high: "#475569"
    surface-container-highest: "#64748B"
    on-surface: "#F1F5F9"
    surface-variant: "#334155"
    on-surface-variant: "#CBD5E1"
    outline: "#94A3B8"
    outline-variant: "#475569"
    inverse-surface: "#F1F5F9"
    inverse-on-surface: "#0F172A"
    inverse-primary: "#0B4DA2"
    shadow: "#000000"
    scrim: "#000000"
```

## Typography

Sistem tipografi memadukan **Wix Madefor Display** untuk judul yang tegas dan modern, **Instrument Sans** untuk teks antarmuka, tabel, serta formulir yang sangat mudah dipindai, dan **Red Hat Mono** untuk kode material, angka RAB, dan metrik tabular.

```yaml
typography:
  display-lg:
    fontFamily: "Wix Madefor Display"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 44px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Wix Madefor Display"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 36px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Wix Madefor Display"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 36px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Wix Madefor Display"
    fontSize: 22px
    fontWeight: 700
    lineHeight: 28px
    letterSpacing: 0px
  headline-sm:
    fontFamily: "Wix Madefor Display"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  title-md:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  body-lg:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0px
  body-md:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 400
    lineHeight: 16px
    letterSpacing: 0.1px
  label-lg:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.25px
  label-sm:
    fontFamily: "Instrument Sans"
    fontSize: 11px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.4px
  mono-md:
    fontFamily: "Red Hat Mono"
    fontSize: 13px
    fontWeight: 500
    lineHeight: 18px
    letterSpacing: 0px
```

## Layout & Spacing

Tata letak menggunakan **Fluid Grid 12 kolom** dengan sidebar navigasi tetap selebar `260px` pada layar desktop (`>= 1024px`) dan laci navigasi lipat pada layar lebih kecil. Skala spasi berbasis kelipatan `4px` dan `8px` menjaga ritme visual yang konsisten antara area konten, kartu KPI, grafik, dan tabel data.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 40px
  page-margin: 24px
```

## Elevation & Depth

Hierarki visual dibangun melalui kontras permukaan (**tonal layers**) antara latar `#F8FAFC` dan kartu `#FFFFFF`, diperkuat oleh garis tepi halus (`1px solid #CBD5E1` / `outline-variant`) dan bayangan sangat lembut (`shadow-sm`) tanpa efek blur atau bayangan berat.

## Shapes

Sudut membulat yang terukur memberi kesan modern dan rapi: sudut `8px` untuk tombol dan input formulir, `12px` untuk kartu KPI dan panel grafik, serta `9999px` untuk tombol pill pilihan peran dan badge status.

```yaml
rounded:
  sm: 6px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 20px
  full: 9999px
```

## Motion & Micro-interaction

Transisi bersifat cepat dan presisi. Perubahan status hover dan fokus tombol berlangsung dalam `120ms` menggunakan `ease-out`, sementara panel atau dropdown muncul dalam `200ms` dengan kurva perlambatan yang halus. Tidak ada animasi dekoratif yang berulang.

```yaml
motion:
  state-change:
    duration: 120ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 200ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Nada bicara:** Profesional, ringkas, dan berorientasi tindakan dalam Bahasa Indonesia baku untuk manajemen konstruksi dan properti.
- **Kapitalisasi:** *Title Case* untuk judul halaman, item menu, dan nama metrik; *Sentence case* untuk subjudul dan pesan status.
- **Terminologi konsisten:** Gunakan "RAB", "MRP", "Kawasan & Blok", "Stok Kritis", dan "Unit Rumah" secara seragam di seluruh layar.
- **Format angka & satuan:** Gunakan pemisah ribuan titik untuk Rupiah/kuantitas (mis. `48 Unit`, `Rp 145.000.000`, `92%`) dengan `tabular-nums`.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
