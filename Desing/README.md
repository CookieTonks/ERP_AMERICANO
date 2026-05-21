# Handoff: Stadium · ERP Futbol Americano Dashboard

## Overview

The "Stadium" dashboard is the home screen of a multi-tenant American Football ERP system. Each tenant is a football team, identified by a primary + secondary color pair. The dashboard surfaces operational health at a glance: active players, financial status, season record, and upcoming matches.

The aesthetic is **bold/sport** — dark sidebar, display typography for numbers (jersey-style), tabular monospace for money, and team color as a single confident accent. Density is **compact admin** — info-dense, designed for daily operator use.

## About the Design Files

The files in this bundle are **design references created in HTML** — prototypes showing intended look and behavior, not production code to copy directly.

Your task is to **recreate this design in the target codebase's existing environment** (Tailwind + shadcn was mentioned in the design conversation) using its established patterns. Don't ship the prototype HTML.

- `stadium.css` is hand-authored, framework-agnostic CSS using CSS custom properties. You **can** drop it in directly if it fits your codebase — it's namespaced (`.sd-*`) and small (~14KB).
- `index.html` is the full React prototype rendering 3 variants in a design canvas. Variant A (`StadiumDashboard`) is what we're shipping; B and C are alternates we explored.
- `variants/stadium.jsx` is the prototype React component — useful as a structure/layout reference but not as production code (styles live in template-literal CSS strings).
- `stadium-handoff.html` is a visual design reference page showing every component rendered with its HTML markup beside it. Open it in a browser as you implement.

## Fidelity

**High-fidelity.** All colors, typography, spacing, and layout are final. Recreate pixel-perfectly using your codebase's patterns.

## Tech Context

- **Stack mentioned by designer**: Tailwind + shadcn-style or generic
- **Multi-tenant**: each team has its own primary + secondary color, applied via CSS custom properties (no rebuild required)
- **Theme**: both light and dark, toggled via `[data-theme="dark"]` attribute on `<html>` or `<body>`
- **Scope of this handoff**: Dashboard screen only. Other modules (Tutores, Jugadores, Cargos, Pagos, Torneos, Partidos, Equipo & Colores) are scaffolded in the sidebar but not designed yet.

## Screens / Views

### Dashboard (only screen in scope)

**Purpose**: Coach/administrator's daily operational view. Shows team roster size, finances, season record, upcoming matches, and quick links to configuration.

**Layout**: 2-column grid
- **Left column** (sidebar): fixed 220px wide, dark surface, vertical nav
- **Right column** (main): flex column with topbar (fixed height) + scrollable content area

**Main content** is a 3-column CSS grid with `gap: 14px`. Specific blocks span varying columns:
- KPI strip: `grid-column: 1 / -1` (full width), 6-column inner grid
- Bar chart card: `grid-column: span 2`
- Quick config card: `grid-column: span 1`
- Upcoming matches card: `grid-column: span 1`
- Recent payments card: `grid-column: span 1`
- Overdue card: `grid-column: span 1`

#### Components

**Sidebar** (`.sd-side`, width 220px)
- Brand block at top: crest (32×32, rounded 6px, primary color background, double inner border) + team name (Anton, 16px, .06em letter-spacing, uppercase) + city/founded line (10px muted, uppercase, .12em letter-spacing). Bottom border `1px solid var(--sd-side-line)`.
- Nav (`.sd-nav`): vertical list of items with optional group headers (`.sd-grp`, "— EQUIPO —" style, 9.5px uppercase). Each item is 7px×10px padding, 6px border-radius, with a 2px transparent left border that turns primary color on active state. Active background is `color-mix(var(--sd-primary) 12%, transparent)`. Items also include a small 5px dot at left.
- User block at bottom: 30px avatar (secondary color background) + name (12px 600) + "Cerrar sesión" sublabel (10.5px muted). Top border same as brand.

**Topbar** (`.sd-top`, padding 14px 24px, bottom-bordered)
- Left: H1 "Dashboard" (Anton 26px uppercase) + current date (11px uppercase, .08em letter-spacing). Both `white-space: nowrap`.
- Right: Search input (280px, panel bg, 8px radius, leading icon) + primary CTA button (`+ Nuevo cargo`, primary bg, white text, 12px 600 uppercase, 8px radius). Right group is `flex: 0 0 auto`.

**KPI cards** (`.sd-kpi`, 6 per row at full dashboard width)
- 14×16px padding, 10px radius, 1px solid line border
- Left 3px-wide bar (`.sd-kpi-side`) of primary color at 60% opacity
- Label (9.5px 700 uppercase muted, .14em letter-spacing)
- Value (Anton 34px, line-height 1.1, .02em letter-spacing) — render numbers with the display font, currency too
- Meta line (10.5px muted) with inline `.sd-kpi-delta` pill (10.5px mono, padding 1px 6px, 4px radius, green tinted bg + fg)

**Card base** (`.sd-card`)
- Panel background, 1px line border, 10px radius, 16px padding
- Header row (`.sd-card-h`): title left (10.5px 700 uppercase muted, .12em letter-spacing) + optional link right (11px 600 uppercase primary color, .04em letter-spacing). 12px bottom margin.

**Bar chart** (`.sd-chart`, in card with `.sd-chart-wrap`)
- Grid: 64px Y-axis labels column + 1fr bars column
- Y-axis: vertical flex, space-between, max value at top / mid / 0 at bottom. 10px JetBrains Mono.
- Bars container: horizontal grid with 18px gap, items aligned end, left-bordered. A faint horizontal line at 50% via pseudo-element.
- Each column: `.sd-bar-stack` (180px tall, `flex-direction: column-reverse`, 2px gap) — stacking order bottom-to-top: losses, draws, wins. Each bar height is `(count / maxGames) * 180px`. Don't render zero-count bars (keeps the chart clean).
- Below stack: 10px 700 uppercase category label (Sub-8, Sub-10, etc.)
- Bar colors: `.sd-bar-w` → primary; `.sd-bar-d` → secondary; `.sd-bar-l` → muted gray (`--sd-bar-loss`)
- Legend below: 14px gap, 10×10 color swatches.

**Match list row** (`.sd-match`)
- 3-column grid: 56px date column + 1fr opponent column + auto category badge
- Date: Anton 14px uppercase primary-colored ("23 MAY") + time (10.5px mono muted, "10:00")
- Opponent: "vs. Toros FC" (13px 700) + venue (11px muted)
- Category badge: 9.5px 700 uppercase, padding 3px 7px, 4px radius, subtle bg

**Payment row** (`.sd-pay`)
- 2-column grid: 1fr left content + auto right content
- Left: player name (12.5px 600) + concept · method (10.5px muted)
- Right: amount (13px 700 mono) + when (10px muted, right-aligned)

**Overdue card** (`.sd-card.sd-overdue-card`)
- Same as card base but with danger surface: light red bg, red border. Title and link text both red.
- Rows (`.sd-overdue`): 3-column grid (1fr / auto / auto). Player name + concept on left, amount middle (red mono), due date right (10px mono muted, "venció 15 may"). Dashed bottom border between rows.

**Quick config row** (`.sd-qc-row`)
- Flex row, space-between, padding 10px 0, dashed bottom border (last child no border)
- Label (13px 600) + meta (11px mono muted) on left, "→" arrow on right
- On hover, label turns primary color

**Status badges** (`.sd-badge`)
- Filled pills, white text, 10px 700 uppercase, .06em letter-spacing, padding 2px 8px, 999px radius
- Variants: `--pending` (blue), `--won` (green), `--lost` (red), `--draw` (yellow + dark text), `--cancelled` (gray)
- These are **semantic system colors**, NOT team colors. Don't recolor them per tenant.

## Interactions & Behavior

- **Sidebar nav items**: clicking sets `.active` class on the item. In React, manage with `useState`. In a real app, this becomes route navigation.
- **Search input**: client-side filter at minimum. The mocked search filters the dashboard's data lists (matches, payments) in real time as you type.
- **Primary CTA "+ Nuevo cargo"**: opens the "Nuevo cargo" modal (modal not designed yet — out of scope).
- **KPI cards**: not clickable in the mock. Could become drill-downs in a follow-up.
- **Card "Ver todos/Historial/Cobrar →" links**: navigate to the corresponding module (Pagos, Cargos, etc.).
- **Quick config rows**: clicking navigates to the corresponding settings page (Categorías, Temporadas, Conceptos, Equipo & Colores).
- **Hover states**: nav items get `var(--sd-side-hover)` bg; quick config label turns primary; rows in tables get subtle bg highlight.
- **No animations specified** beyond standard hover transitions. Keep it snappy.

## State Management

For the dashboard, the only client-side state needed is:
- `activeNav` — which sidebar item is currently selected (in a real app this is derived from the router)
- `searchQuery` — value of the topbar search input (debounced filter as user types)

Server state needed to render the dashboard:
- Team identity (name, abbrev, city, founded year, primary color, secondary color)
- Current user (name, initials for avatar, role)
- KPIs: active players count, tutors count, overdue total amount, paid this month, upcoming matches count, season record
- Record by category: array of `{cat, w, l, d}` objects
- Upcoming matches: array of `{date, time, cat, opp, venue, status}`
- Recent payments: array of `{player, concept, amount, method, when}`
- Overdue charges: array of `{player, concept, amount, due}`
- Quick config metadata: counts for categories, current season, concept count, team name

## Design Tokens

### Team colors (override per tenant)

| Token | Default | Use |
|---|---|---|
| `--sd-primary` | `#dc2626` | CTAs, links, "won" bars, crest, kpi side, active nav border |
| `--sd-secondary` | `#1e293b` | "draw" bars, user avatar background |

### Surfaces — Light theme (default)

| Token | Hex | Use |
|---|---|---|
| `--sd-fg` | `#0c0c0d` | Body text |
| `--sd-bg` | `#f5f4f0` | App background |
| `--sd-panel` | `#ffffff` | Card / search / KPI background |
| `--sd-line` | `#e6e3da` | Borders, dividers |
| `--sd-muted` | `#6b6963` | Labels, meta, secondary text |
| `--sd-bar-loss` | `#d4d0c6` | "Lost" bars in chart |
| `--sd-side-bg` | `#0c0c0d` | Sidebar background |
| `--sd-side-fg` | `#e5e5e5` | Sidebar primary text |
| `--sd-side-fg-2` | `#b8b8c0` | Sidebar nav item text |
| `--sd-side-line` | `#1a1a1c` | Sidebar dividers |
| `--sd-side-hover` | `#16161a` | Sidebar nav hover background |
| `--sd-side-grp` | `#555560` | Sidebar group label color |

### Surfaces — Dark theme (`[data-theme="dark"]`)

| Token | Hex |
|---|---|
| `--sd-fg` | `#f5f5f4` |
| `--sd-bg` | `#0a0a0b` |
| `--sd-panel` | `#111113` |
| `--sd-line` | `#1d1d20` |
| `--sd-muted` | `#7a7a82` |
| `--sd-bar-loss` | `#3a3a40` |
| `--sd-side-bg` | `#070708` |

(Other sidebar tokens unchanged in dark mode — sidebar is always dark.)

### Status colors (semantic, not team-specific)

| Token | Hex | Maps to |
|---|---|---|
| `--sd-status-pending` | `#2563eb` | Pending matches/charges |
| `--sd-status-won` | `#16a34a` | Won matches |
| `--sd-status-lost` | `#dc2626` | Lost matches |
| `--sd-status-draw` | `#ca8a04` | Drawn matches |
| `--sd-status-cancelled` | `#71717a` | Cancelled matches |

### Danger surfaces (for overdue card)

| Token | Light | Dark |
|---|---|---|
| `--sd-danger-bg` | `#fef2f2` | `#1a0e0e` |
| `--sd-danger-line` | `#fecaca` | `#4a1d1d` |
| `--sd-danger-fg` | `#b91c1c` | `#fca5a5` |
| `--sd-danger-line-dashed` | `#fecaca` | `#3a1818` |

### Delta pill (positive KPI deltas)

| Token | Light | Dark |
|---|---|---|
| `--sd-delta-bg` | `#dcfce7` | `#1a3a25` |
| `--sd-delta-fg` | `#15803d` | `#86efac` |

### Typography

| Token | Family | Use |
|---|---|---|
| `--sd-font-display` | Anton | H1, KPI values, match dates, brand name, big numbers |
| `--sd-font-ui` | Manrope | All UI text, body, labels, buttons |
| `--sd-font-mono` | JetBrains Mono | Money, tabular numbers, IDs, deltas |

Load from Google Fonts:
```
https://fonts.googleapis.com/css2?family=Anton&family=Manrope:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap
```

#### Type scale

| Class | Spec | Used for |
|---|---|---|
| `.sd-h1` | Anton 26px / .04em uppercase / 1.0 | Page title |
| `.sd-kpi-value` | Anton 34px / .02em / 1.1 | KPI hero number |
| `.sd-match-date` | Anton 14px / .04em uppercase / 1.1 | "23 MAY" |
| `.sd-brand-name` | Anton 16px / .06em uppercase | Team name |
| `.sd-card-title` | Manrope 10.5px 700 / .12em uppercase | Eyebrow |
| `.sd-nav-item` | Manrope 12.5px 500 | Sidebar item |
| (body) | Manrope 13px 400 / -0.005em | Default |
| `.sd-qc-label` | Manrope 13px 600 | List row label |
| `.sd-top-btn` | Manrope 12px 600 / .03em uppercase | CTA |
| `.sd-pay-amt` | JetBrains Mono 13px 700 tabular | Money |
| `.sd-kpi-delta` | JetBrains Mono 10.5px 600 tabular | "+22%" |
| `.sd-qc-meta` | JetBrains Mono 11px 500 tabular | "9 conceptos" |

### Spacing & radii

- Border radius: cards 10px, search 8px, button 8px, nav items 6px, crest 6px, badges/delta pills 4px (status badges 999px)
- Card padding: 16px
- Topbar padding: 14px 24px
- Content area padding: 18px 24px
- Sidebar padding: 10px 8px (nav), 16px 18px 18px (brand)
- Content grid gap: 14px
- KPI grid gap: 12px

## Recreating in Tailwind + shadcn

Map tokens to your Tailwind config so utilities reference the same CSS vars:

```js
// tailwind.config.js
module.exports = {
  darkMode: ['class', '[data-theme="dark"]'],
  theme: {
    extend: {
      colors: {
        sd: {
          primary:   'var(--sd-primary)',
          secondary: 'var(--sd-secondary)',
          fg:        'var(--sd-fg)',
          bg:        'var(--sd-bg)',
          panel:     'var(--sd-panel)',
          line:      'var(--sd-line)',
          muted:     'var(--sd-muted)',
          side: {
            DEFAULT: 'var(--sd-side-bg)',
            fg:      'var(--sd-side-fg)',
            line:    'var(--sd-side-line)',
          },
          status: {
            pending:   'var(--sd-status-pending)',
            won:       'var(--sd-status-won)',
            lost:      'var(--sd-status-lost)',
            draw:      'var(--sd-status-draw)',
            cancelled: 'var(--sd-status-cancelled)',
          },
        },
      },
      fontFamily: {
        display: ['Anton', 'sans-serif'],
        ui:      ['Manrope', 'sans-serif'],
        mono:    ['JetBrains Mono', 'monospace'],
      },
    },
  },
};
```

Define the CSS variables themselves in `app/globals.css`:

```css
:root {
  --sd-primary: #dc2626;
  --sd-secondary: #1e293b;
  /* ... full token list from stadium.css ... */
}
[data-theme="dark"] {
  --sd-fg: #f5f5f4;
  /* ... */
}
```

For multi-tenant theming, set primary/secondary at the layout root from the tenant context:

```jsx
// app/(team)/[teamSlug]/layout.tsx
export default async function TeamLayout({ params, children }) {
  const team = await getTeam(params.teamSlug);
  return (
    <div style={{
      '--sd-primary': team.primaryColor,
      '--sd-secondary': team.secondaryColor,
    }}>
      {children}
    </div>
  );
}
```

### Use shadcn primitives for interactive parts

The prototype uses plain `<input>`, `<button>`, etc. In your app:
- Replace search with shadcn `Input` styled to match (panel bg, 8px radius)
- Replace CTA with shadcn `Button` with a `stadium-primary` variant
- Use `Sheet` or your routing for sidebar nav (the sidebar itself stays as static layout)
- Use shadcn `Dialog` for the "Nuevo cargo" modal when you build it
- Use `Badge` (extended with the 5 status variants) for status pills

Keep the `.sd-*` classes only for layout primitives that don't have a shadcn equivalent (KPI cards, the chart bars, the match/payment row layouts). Don't double-style.

## Assets

No image assets. Icons used:
- Search icon (lucide `search` / heroicons `magnifying-glass`) — 14×14 in topbar, 13×13 in sidebar
- Nav dot — pure CSS 5×5 circle, no asset
- Status indicators — pure CSS badges, no asset

Fonts loaded from Google Fonts (see Typography section).

The team crest is text-only (`{TEAM.abbrev.slice(0,2)}` over team primary background with a thin inner border). Real teams should be able to upload a logo via the Equipo & Colores module (out of scope for this handoff).

## Files Included

- `README.md` — this document
- `stadium.css` — production-ready CSS with all tokens and component styles (you can use directly or as reference)
- `stadium.prototype.jsx` — the React prototype component (reference only — styles are inline template literals here)
- `data.example.jsx` — mock data shape — use as a contract for your API
- `stadium-handoff.html` — visual reference page showing every component in isolation with its markup. Open in a browser as you build.

## What's Out of Scope

This handoff covers only the Dashboard screen. The full ERP spec includes:
- Tutores (CRUD + modal)
- Jugadores (CRUD + foto upload + inscribir-a-temporada modal)
- Cargos (individual + grupal + abonar modal)
- Pagos (historial con filtros y total)
- Torneos (CRUD)
- Partidos (CRUD + estatus de resultado)
- Equipo & Colores (settings page)

Sidebar links to these are present and the styling system is designed to extend — but the screens themselves need to be designed in a follow-up.
