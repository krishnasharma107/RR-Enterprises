---
name: "RR Enterprises — Defence Uniform Accessories"
description: "A regal, heritage-inspired light-mode e-commerce design system pairing Ivory White surfaces, Charcoal Black navigation bars, and Muted Gold accents with Playfair Display serif headings and Raleway sans-serif UI typography."
---

## Overview

RR Enterprises is an e-commerce storefront for genuine defence uniform accessories serving Indian Navy, Indian Army, and Merchant Navy personnel. The design system conveys institutional prestige, discipline, and craftsmanship through a warm Ivory White canvas (`#F5F3EF`), crisp Pure White product cards (`#FFFFFF`), deep Charcoal Black utility bands (`#24211D`), and Muted Gold (`#B59B65`) accents.

The aesthetic is **Corporate / Heritage Modern**: clean, structured, and trustworthy, with zero visual clutter, generous card breathing room, and tactile pill and chip controls sized for reliable mobile and desktop interaction.

## Colors

The palette preserves RR Enterprises' exact brand colors—Muted Gold (`#B59B65`), Ivory White (`#F5F3EF`), Charcoal Black (`#24211D`), and Pure White (`#FFFFFF`)—supported by tonal neutrals and an accessible primary gold (`#8B7442`) for white-text buttons and discount badges.

- **Muted Gold (`#B59B65`):** Brand signature used for hero CTAs, active navigation highlights, and decorative rules, paired with Charcoal Black (`#24211D`) text.
- **Primary (`#715B2C`):** Deeper antique gold from the tonal spread used for filled action buttons and discount badges carrying Pure White (`#FFFFFF`) text.
- **Ivory White (`#F5F3EF`):** Primary page background providing warm, glare-free contrast behind Pure White (`#FFFFFF`) product and category cards.
- **Charcoal Black (`#24211D`):** Used for the top announcement strip, fixed mobile bottom navigation, footer, and primary headings/body text.

```yaml
colors:
  muted-gold: "#B59B65"
  on-muted-gold: "#24211D"
  primary: "#715B2C"
  on-primary: "#FFFFFF"
  gold-container: "#F1E1C4"
  on-gold-container: "#24211D"
  ivory-white: "#F5F3EF"
  on-ivory-white: "#24211D"
  charcoal-black: "#24211D"
  on-charcoal-black: "#F5F3EF"
  surface: "#F5F3EF"
  on-surface: "#24211D"
  on-surface-variant: "#4C463A"
  surface-container-lowest: "#FFFFFF"
  on-surface-container-lowest: "#24211D"
  surface-container-low: "#FAF8F4"
  on-surface-container-low: "#24211D"
  surface-container: "#EDE7DC"
  on-surface-container: "#24211D"
  outline: "#7E7669"
  outline-variant: "#D6CFC2"
  star-gold: "#C88A1E"
  whatsapp: "#15803D"
  on-whatsapp: "#FFFFFF"
  error: "#BA1A1A"
  on-error: "#FFFFFF"
```

## Typography

Headings use **Playfair Display** for authoritative editorial presence, paired with **Raleway** for crisp, legible product titles, prices, size chips, and navigation labels, and **Source Code Pro** for SKUs or order codes.

```yaml
typography:
  display-lg:
    fontFamily: "Playfair Display"
    fontSize: 40px
    fontWeight: 700
    lineHeight: 46px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Playfair Display"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 34px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Playfair Display"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 36px
    letterSpacing: -0.25px
  headline-lg-mobile:
    fontFamily: "Playfair Display"
    fontSize: 22px
    fontWeight: 700
    lineHeight: 28px
    letterSpacing: -0.2px
  headline-md:
    fontFamily: "Playfair Display"
    fontSize: 20px
    fontWeight: 700
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "Raleway"
    fontSize: 16px
    fontWeight: 700
    lineHeight: 22px
    letterSpacing: 0px
  title-sm:
    fontFamily: "Raleway"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  body-md:
    fontFamily: "Raleway"
    fontSize: 15px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Raleway"
    fontSize: 13px
    fontWeight: 400
    lineHeight: 18px
    letterSpacing: 0.1px
  label-lg:
    fontFamily: "Raleway"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 18px
    letterSpacing: 0.2px
  label-md:
    fontFamily: "Raleway"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.3px
  label-sm:
    fontFamily: "Raleway"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 16px
    letterSpacing: 0.3px
  mono-sm:
    fontFamily: "Source Code Pro"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 16px
    letterSpacing: 0px
```

## Layout & Spacing

Mobile screens use a fluid edge-to-edge layout with `12px`–`16px` horizontal page padding, a 4-column category grid (`2x4`), and a 2-column featured product grid. Desktop screens use a centered max-width container (`1280px`) with `32px` horizontal padding, an 8-column category strip (or 4x2 balanced grid), and a 4-column product grid. A `4px` base unit governs all spacing.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 12px
  gutter-lg: 16px
  gutter-xl: 24px
  section: 32px
  page-margin: 16px
```

## Elevation & Depth

Hierarchy relies on tonal contrast between the Ivory White (`#F5F3EF`) page ground and Pure White (`#FFFFFF`) cards, reinforced by subtle `1px` `outline-variant` (`#D6CFC2`) borders and soft ambient shadows (`0 2px 8px rgba(36, 33, 29, 0.06)`). Floating elements (WhatsApp support button, fixed mobile bottom navigation) use elevated shadows and explicit `z-index` layering.

## Shapes

Cards and search inputs use crisp, approachable radii: `12px` for product and category cards, `8px` for primary action buttons and size chips, and `9999px` (full pill) for the search bar, hero CTA, and carousel indicators.

```yaml
rounded:
  sm: 6px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  full: 9999px
```

## Motion & Micro-interaction

Transitions are crisp and purposeful: button hovers, wishlist toggles, and size-chip selections respond in `150ms` using `ease-out`, while hero carousel slides transition smoothly in `300ms`. Respect `prefers-reduced-motion`.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  slide-transition:
    duration: 300ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
```

## Voice & Content Strategy

- **Tone of voice:** Authoritative, respectful, and transparent. Avoid hyperbolic marketing claims; present pricing, MRP, discount percentages, and shipping policies clearly.
- **Capitalisation:** Title Case for section headings (`Shop By Category`, `Featured Products`), product titles, and navigation labels; uppercase tracking for the brand wordmark (`RR ENTERPRISES`) and hero eyebrow (`PREMIUM COLLECTION`).
- **Numbers & Currency:** Format Indian Rupee prices with `₹` and comma grouping (`₹1,279`, `₹1,599`) using `tabular-nums`.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Chip** → `@components/chip.html` — `chip-action`, `chip-input`, `chip-with-icon`
- **Searchbar** → `@components/searchbar.html` — `searchbar-standard`, `searchbar-with-suggestions`
