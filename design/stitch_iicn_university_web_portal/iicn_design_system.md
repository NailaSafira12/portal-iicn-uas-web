---
name: "IICN Nusantara Tech Academic"
description: "Sistem desain modern, bersih, dan terpercaya untuk portal resmi dan panel admin Institut Informatika Cerdas Nusantara (IICN)."
---

## Overview

**Institut Informatika Cerdas Nusantara (IICN)** memadukan wibawa akademik dengan presisi rekayasa perangkat lunak modern. Antarmuka dirancang dalam mode terang yang bersih, lapang, dan terstruktur—mengutamakan kejelasan informasi bagi calon mahasiswa, sivitas akademika, serta pengelola konten kampus.

Gaya visual **Corporate / Modern Tech Academic** ini menghindari dekorasi berlebihan dan berfokus pada hierarki tipografi yang tegas, kartu konten berbatas tipis, serta aksen warna teknologi yang terukur.

## Colors

Palet warna mengusung tema **Soft Pink** yang hangat, modern, dan tetap profesional:

- **Plum Tua (`navy`, `on-surface`):** Warna jangkar `#4A1D34` untuk judul, teks utama, footer, dan elemen otoritatif kampus.
- **Rose Pink (`primary`):** Warna aksi utama `#BE185D` dengan teks putih untuk tombol CTA, tautan aktif, dan penanda navigasi.
- **Soft Pink (`cyan`, `cyan-soft`):** Aksen `#F9A8D4` untuk sorotan dan ilustrasi, serta latar `#FCE7F3` dengan teks `#9D174D` untuk tag dan badge.
- **Permukaan Lembut (`surface`, `surface-slate`, `border-subtle`):** Latar halaman `#FFF7FA`, kartu putih `#FFFFFF`, dan garis tepi tipis `#F5DCE6`.

```yaml
colors:
  primary: "#BE185D"
  on-primary: "#FFFFFF"
  primary-hover: "#9D174D"
  primary-soft: "#FCE7F3"
  on-primary-soft: "#9D174D"
  navy: "#4A1D34"
  on-navy: "#FFFFFF"
  navy-muted: "#612745"
  on-navy-muted: "#FFF7FA"
  cyan: "#F9A8D4"
  on-cyan: "#4A1D34"
  cyan-soft: "#FCE7F3"
  on-cyan-soft: "#9D174D"
  surface: "#FFFFFF"
  on-surface: "#4A1D34"
  surface-slate: "#FFF7FA"
  on-surface-slate: "#4A1D34"
  surface-muted: "#FCE7F3"
  on-surface-muted: "#6B3852"
  border-subtle: "#F5DCE6"
  border-strong: "#E8BFD0"
  text-secondary: "#6B3852"
  text-muted: "#7D4460"
  success: "#059669"
  on-success: "#1C1C1C"
  success-soft: "#ECFDF5"
  on-success-soft: "#065F46"
  warning: "#D97706"
  on-warning: "#2A2A2A"
  warning-soft: "#FFFBEB"
  on-warning-soft: "#92400E"
  error: "#DC2626"
  on-error: "#FFFFFF"
  error-soft: "#FEF2F2"
  on-error-soft: "#991B1B"
```

## Typography

Sistem tipografi memadukan **Plus Jakarta Sans** untuk judul dan penekanan editorial dengan **Inter** untuk teks isi, tabel data, dan antarmuka kontrol, serta **JetBrains Mono** untuk NIM, kode proyek, dan angka tabular.

```yaml
typography:
  display-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 44px
    fontWeight: 800
    lineHeight: 52px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 30px
    fontWeight: 800
    lineHeight: 38px
    letterSpacing: -0.3px
  headline-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 40px
    letterSpacing: -0.3px
  headline-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.2px
  headline-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.2px
  headline-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: -0.1px
  title-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Inter"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "Inter"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Inter"
    fontSize: 13px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Inter"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0px
  label-md:
    fontFamily: "Inter"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
  label-sm:
    fontFamily: "Inter"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.3px
  mono-sm:
    fontFamily: "JetBrains Mono"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 18px
    letterSpacing: 0px
```

## Layout & Spacing

Portal publik menggunakan **Fixed-Max-Width Grid** (`max-w-7xl` / ~1280px pada viewport desktop `1366px`) dengan padding horizontal `24px` pada desktop dan `16px` pada mobile (`360px`). Panel admin menggunakan tata letak **Sidebar + Fluid Main Workspace** dengan sidebar kiri yang dapat diciutkan. Skala spasi berbasis kelipatan `4px` dan `8px`.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 64px
  section-mobile: 40px
  page-margin: 24px
  page-margin-mobile: 16px
```

## Elevation & Depth

Hierarki kedalaman mengandalkan **Low-Contrast Outlines** (`1px solid #E2E8F0`) dan perbedaan permukaan (`surface` `#FFFFFF` di atas `surface-slate` `#F8FAFC`). Bayangan digunakan secara sangat halus hanya pada kartu interaktif saat hover atau dropdown/popover agar tampilan tetap tajam dan ringan.

## Shapes

Sudut membulat yang presisi memberikan kesan modern dan ramah tanpa terasa kekanak-kanakan: `8px` untuk tombol dan input, `12px` untuk kartu standar, `16px` untuk kartu sorotan/hero, dan `9999px` untuk pil filter tag serta lencana status.

```yaml
rounded:
  sm: 6px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Transisi berlangsung cepat dan fungsional—tanpa animasi dekoratif yang mengganggu pembacaan konten akademik.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 220ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
```

## Voice & Content Strategy

- **Nada bicara:** Profesional, inspiratif, dan lugas dalam Bahasa Indonesia baku yang modern.
- **Kapitalisasi:** *Title Case* untuk judul bagian utama, nama program studi, dan menu navigasi; *Sentence case* untuk subjudul, paragraf deskripsi, dan pesan status.
- **Label aksi:** Gunakan kata kerja yang jelas hasil akhirnya (*Jelajahi Portofolio*, *Lihat Program Studi*, *Tambah Proyek*, *Simpan Perubahan*).
- **Format data:** Tanggal menggunakan format Indonesia (`22 Des 2026`), NIM dan statistik menggunakan angka tabular (`tabular-nums`).

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Chip** → `@components/chip.html` — `chip-action`, `chip-input`, `chip-with-icon`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
