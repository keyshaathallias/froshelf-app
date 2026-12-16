---
name: "Frozen Shelly — Ice-Crisp Catalog Design System"
description: "Crisp royal-blue, cobalt, and ice-blue design system on cool neutral surfaces for Frozen Shelly's local frozen food catalog, self-order checkout, and WhatsApp ordering experience in FroShelf."
---

## Overview

Frozen Shelly is a local frozen food store serving both retail households and resellers. The interface pairs an ice-crisp cool neutral canvas (`#F7F8FC`) with energetic royal and cobalt blues (`#2563EB` / `#1D4ED8`) to evoke cold-chain freshness, trust, and speed. Clean white product cards, tabular pricing (`tabular-nums`), and clear real-time stock badges keep browsing effortless across mobile (`390px`) and desktop widescreen viewports (`1440px`), leading smoothly into a slide-over cart drawer with both direct self-order proof (`Pick-Up QR` / `GoSend`) and formatted WhatsApp ordering.

**Design Style:** Modern e-commerce catalog with clean tonal layering, soft ambient elevation, and crisp blue brand accents derived from the Frozen Shelly snowflake mark.

**Strict Brand & Color Rules:**
- **DO** use strictly royal blue (`#2563EB` / `#1D4ED8`), cobalt/sky-blue (`#3B82F6` / `#5CE1E6`), soft ice-blue (`#DBEAFE` / `#EFF6FF`), and cool slate neutrals (`#F7F8FC`, `#FFFFFF`, `#0F172A`, `#CBD5E1`).
- **DO NOT** use orange, warm amber, or terracotta/brown anywhere in UI surfaces, badges, dividers, or illustrations.
- **DO NOT** display `"Sejak 2017"` or founding-year text anywhere in the navbar or brand header—show strictly the logo and `"Frozen Shelly"`.
- **DO** keep all product photography appetizing and authentic, set against cool, clean card surfaces.
- **DO** keep emerald green (`#25D366`) reserved strictly for the WhatsApp ordering channel.

## Colors

The palette anchors on vibrant electric blue (`#2563EB` / `#1D4ED8`) paired with crisp cool neutrals (`#F7F8FC` canvas, `#FFFFFF` surfaces, `#0F172A` ink, `#CBD5E1` borders) and soft ice-blue containers (`#DBEAFE`, `#EFF6FF`) that tie naturally to the Frozen Shelly snowflake logo.

- **Primary:** Vibrant electric blue (`#2563EB`) for primary buttons, active category pills, hero/section banners, and brand emphasis.
- **Secondary:** Royal/cobalt blue (`#1D4ED8` / `#3B82F6` / `#5CE1E6`) for hover states, reseller pricing highlights, and cold-chain glow accents.
- **Tertiary:** Soft light-blue (`#DBEAFE`) for real-time stock availability badges.
- **WhatsApp:** Fresh emerald green (`#25D366`) reserved strictly for WhatsApp CTA buttons (`Pesan di WhatsApp`, `Chat WhatsApp`).

```yaml
colors:
  whatsapp: "#25D366"
  on-whatsapp: "#FFFFFF"
  whatsapp-container: "#DCFCE7"
  on-whatsapp-container: "#14532D"
  ice-glow: "#5CE1E6"
  ice-tint: "#EFF6FF"
  periwinkle: "#3B82F6"
  light:
    primary: "#2563EB"
    on-primary: "#FFFFFF"
    primary-container: "#1D4ED8"
    on-primary-container: "#FFFFFF"
    secondary: "#1D4ED8"
    on-secondary: "#FFFFFF"
    secondary-container: "#3B82F6"
    on-secondary-container: "#1E1E1E"
    tertiary: "#0284C7"
    on-tertiary: "#131313"
    tertiary-container: "#DBEAFE"
    on-tertiary-container: "#1E3A8A"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FFDAD6"
    on-error-container: "#93000A"
    background: "#F7F8FC"
    on-background: "#0F172A"
    surface: "#F7F8FC"
    surface-dim: "#E2E8F0"
    surface-bright: "#FFFFFF"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F1F5F9"
    surface-container: "#EFF6FF"
    surface-container-high: "#DBEAFE"
    surface-container-highest: "#BFDBFE"
    on-surface: "#0F172A"
    surface-variant: "#E2E8F0"
    on-surface-variant: "#475569"
    outline: "#64748B"
    outline-variant: "#CBD5E1"
    inverse-surface: "#0F172A"
    inverse-on-surface: "#F7F8FC"
    inverse-primary: "#93C5FD"
    shadow: "#0F172A"
    scrim: "#0F172A"
```

## Typography

**Plus Jakarta Sans** brings crisp, modern geometric legibility across Indonesian headlines, section banners, product cards, prices (`tabular-nums`), and filter controls.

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
    lineHeight: 36px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 32px
    fontWeight: 800
    lineHeight: 40px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.15px
  headline-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 18px
    fontWeight: 700
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0px
  body-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 400
    lineHeight: 16px
    letterSpacing: 0.1px
  label-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
```

## Layout & Spacing

Designed mobile-first (`390px`) scaling cleanly up to a desktop widescreen `1440px` viewport with a `1280px` (`max-w-7xl`) centered content container (`16px`–`32px` side padding) and a responsive `1 / 2 / 4`-column product grid (`16px`–`24px` gutters). A consistent `4px`/`8px` spacing scale maintains visual rhythm across the floating rounded navbar, hero banner, centered search bar, category strip, product grids, section divider banner, location banner, and footer.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 48px
  page-margin: 32px
```

## Elevation & Depth

Cards sit on pure white (`#FFFFFF`) over the cool neutral canvas (`#F7F8FC`) with subtle cool-tinted borders (`#CBD5E1`) and soft ambient shadows. The floating top navbar uses a white rounded pill-bar container (`rounded-2xl` / `rounded-full` on desktop) with a crisp soft shadow. Featured **Produk Terlaris** cards use slightly stronger elevation (`shadow-md` + `border-2 border-[#2563EB]`) and a top-left blue ribbon pill (`Terlaris`) so they stand out cleanly without visual clutter.

## Shapes

Friendly, modern rounded geometry: `rounded-2xl` (`16px`–`24px`) for the floating navbar, hero banner, section divider banner, and location banner; `rounded-xl` (`12px`–`20px`) for product cards, inner imagery, and drawer inputs; `rounded-full` for category filter chips, stock badges, CTA buttons, and the floating WhatsApp button.

```yaml
rounded:
  sm: 6px
  DEFAULT: 10px
  md: 12px
  lg: 16px
  xl: 20px
  2xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Interactions feel crisp and responsive—button hovers and card lifts settle in `150ms` (`ease-out`), while the slide-over Cart & Checkout drawer enters smoothly in `250ms` (`cubic-bezier(0.2, 0, 0, 1)`). Only `transform`, `opacity`, and color properties animate, respecting `prefers-reduced-motion`.

## Voice & Content Strategy

- **Tone of voice:** Warm, practical, and trustworthy Indonesian retail copy (`"Cek Stok Real-Time, Pesan Kilat via WhatsApp!"`). Clear and direct, no buzzwords.
- **Capitalisation:** Title Case for navigation items, section titles, and product names; sentence case for descriptions and helper text.
- **Pricing & Numbers:** Indonesian Rupiah format (`Rp 25.000` normal, `Rp 22.000` Reseller) using `tabular-nums`, paired with clear real-time inventory (`Tersedia: 28` / storage location).
- **Action Labels:** Clear verb/outcome phrases (`+ Keranjang`, `Pesan di WhatsApp`, `Buat Pesanan & Dapatkan Kode Bukti`, `Masuk Staf`, `Cek Pesanan`).

## Storefront Component Architecture (FroShelf Implementation)

Implemented in `resources/views/customer/order.blade.php` (referencing tokens in `resources/css/app.css` and assets in `public/images/storefront/`):

1. **Floating Rounded White Navbar:**
   - **Left:** Frozen Shelly snowflake logo (`public/images/storefront/logo_snowflake.png` / `logo-shelly-icon.png`) + `"Frozen Shelly"` (strictly NO `"Sejak 2017"`).
   - **Center:** `"Beranda"`, `"Terlaris"`, optional `"Cek Pesanan"`, and button-styled `"Keranjang"` trigger pill with live item count badge.
   - **Right:** `"Masuk Staf"` button linking to `route('login')` (or `"Kasir"` / dashboard link when staff is logged in).
2. **Hero Banner with Swappable Custom Image Slot:**
   - Deep electric-blue gradient card (`#2563EB -> #1D4ED8`) with subtle radial rays, frost dots, snowflake accents, clear copywriting (cek stok real-time di web, masukkan ke keranjang, pesan via WhatsApp), primary CTA (`Lihat Katalog Stok`), and dedicated swappable visual slot (`public/images/storefront/hero_promo_nobg.png`).
3. **Centered Search Bar & Cutout Category Filter Chips:**
   - Pill-shaped search bar centered below the hero + horizontal/wrapped category chips (`Semua`, `Nugget & Sosis`, `Bakso & Olahan Ikan`, `Kentang & Camilan`, `Saus & Bumbu`) with cutout visuals (`cat_*.png`).
4. **Real-Time Product Catalog Grid + Product Detail Modal:**
   - 4-column desktop / 2-column tablet / 1-column mobile cards showing authentic frozen food photography, real-time stock badge (`Tersedia: X`), retail + reseller pricing, location/expiry metadata, and `+ Keranjang` / live quantity stepper. Clicking the card body opens a Product Detail Modal with quantity selector, live Eceran/Reseller subtotal calculation, `+ Keranjang`, and direct WhatsApp order action.
5. **Dynamic Section Divider & Pop-Out `Produk Terlaris` Grid:**
   - Blue banner divider (`Lagi Banyak Dicari!`) with `terlaris_cluster_nobg.png`, followed by 4 slightly popped-out featured cards (`border-2 border-[#2563EB]`, `shadow-md`, `Terlaris` corner ribbon).
6. **Store Location Banner, Out-of-Stock Section, Footer & Floating WhatsApp Button:**
   - Store pick-up info & interactive Google Maps card (`scooter_rider_heading_nobg.png`, `store_location_map.jpg`), conditional out-of-stock shelf (`Stok Sedang Habis`), 4-column footer (`Frozen Shelly`, `Kategori Barang`, `Merek`, `Lokasi Tempat`), and fixed bottom-right `Chat WhatsApp` button.
7. **Slide-Over Cart & Checkout Drawer (Closed by Default):**
   - Opens from the navbar `"Keranjang"` button (or floating mobile bar / `Chat WhatsApp`), allowing quantity edits, automatic WhatsApp number Reseller tier detection (`/order/cek-reseller`), **Ambil di Toko (Pick-Up)** vs **Kirim GoSend / Kurir** toggle, formatted **WhatsApp order message preview + `Pesan di WhatsApp`** button, AND **`Buat Pesanan & Dapatkan Kode Bukti`** form submission (`POST /order`) generating FroShelf order tracking & Pick-Up QR code.
