<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $equipo->nombre ?? 'ERP Americano' }} – Admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=JetBrains+Mono:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
    /* ═══════════════════════════════════════════════════════
       STADIUM · TOKENS
    ═══════════════════════════════════════════════════════ */
    :root {
        /* Tenant (desde DB) */
        --color-primario:   {{ $equipo->color_primario   ?? '#111111' }};
        --color-secundario: {{ $equipo->color_secundario ?? '#dc2626' }};
        --color-acento:     {{ $equipo->color_acento     ?? '#ffffff' }};

        /* SD brand → mapeado desde tenant */
        --sd-primary:   var(--color-secundario);
        --sd-secondary: var(--color-primario);

        /* Tipografía */
        --sd-font-display: 'Anton', sans-serif;
        --sd-font-ui:      'Manrope', sans-serif;
        --sd-font-mono:    'JetBrains Mono', monospace;

        /* Status — semánticos */
        --sd-status-pending:   #2563eb;
        --sd-status-won:       #16a34a;
        --sd-status-lost:      #dc2626;
        --sd-status-draw:      #ca8a04;
        --sd-status-cancelled: #71717a;

        /* Superficies — light */
        --sd-fg:       #0c0c0d;
        --sd-bg:       #f5f4f0;
        --sd-panel:    #ffffff;
        --sd-line:     #e6e3da;
        --sd-muted:    #6b6963;
        --sd-bar-loss: #d4d0c6;

        /* Sidebar — siempre oscuro */
        --sd-side-bg:    #0c0c0d;
        --sd-side-fg:    #e5e5e5;
        --sd-side-fg-2:  #b8b8c0;
        --sd-side-line:  #1a1a1c;
        --sd-side-hover: #16161a;
        --sd-side-grp:   #555560;

        /* Delta pill */
        --sd-delta-bg: #dcfce7;
        --sd-delta-fg: #15803d;

        /* Danger (overdue card) */
        --sd-danger-bg:          #fef2f2;
        --sd-danger-line:        #fecaca;
        --sd-danger-fg:          #b91c1c;
        --sd-danger-line-dashed: #fecaca;

        /* Botones de acción en tabla (adaptativos) */
        --sd-tdbtn-bg:       rgba(0,0,0,.05);
        --sd-tdbtn-border:   rgba(0,0,0,.12);
        --sd-tdbtn-bg-hover: rgba(0,0,0,.09);
        --sd-row-hover:      rgba(0,0,0,.03);
    }

    [data-theme="dark"] {
        --sd-fg:       #f5f5f4;
        --sd-bg:       #0a0a0b;
        --sd-panel:    #111113;
        --sd-line:     #1d1d20;
        --sd-muted:    #7a7a82;
        --sd-bar-loss: #3a3a40;

        --sd-side-bg:   #070708;
        --sd-side-line: #1a1a1c;

        --sd-delta-bg: #1a3a25;
        --sd-delta-fg: #86efac;

        --sd-danger-bg:          #1a0e0e;
        --sd-danger-line:        #4a1d1d;
        --sd-danger-fg:          #fca5a5;
        --sd-danger-line-dashed: #3a1818;

        /* Botones de acción en tabla (adaptativos) */
        --sd-tdbtn-bg:       rgba(255,255,255,.06);
        --sd-tdbtn-border:   rgba(255,255,255,.12);
        --sd-tdbtn-bg-hover: rgba(255,255,255,.11);
        --sd-row-hover:      rgba(255,255,255,.03);
    }

    /* ═══════════════════════════════════════════════════════
       RESET + BASE
    ═══════════════════════════════════════════════════════ */
    @keyframes sd-spin { to { transform: rotate(360deg); } }

    /* ═══════════════════════════════════════════════════════
       TOAST NOTIFICATIONS
    ═══════════════════════════════════════════════════════ */
    #sd-toasts {
        position: fixed;
        bottom: 24px;
        right: 24px;
        z-index: 999999;
        display: flex;
        flex-direction: column-reverse;
        gap: 10px;
        pointer-events: none;
    }
    .sd-toast {
        pointer-events: all;
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        gap: 12px;
        background: var(--sd-panel);
        border: 1px solid var(--sd-line);
        border-radius: 14px;
        box-shadow: 0 8px 32px rgba(0,0,0,.18), 0 2px 8px rgba(0,0,0,.10);
        padding: 13px 16px 13px 14px;
        min-width: 260px;
        max-width: 380px;
        animation: sd-toast-in .28s cubic-bezier(.2,.8,.4,1) both;
    }
    .sd-toast.sd-toast--out {
        animation: sd-toast-out .22s cubic-bezier(.4,0,1,1) both;
    }
    .sd-toast-icon {
        width: 30px; height: 30px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
        font-size: 13px; font-weight: 800;
    }
    .sd-toast--exito .sd-toast-icon {
        background: color-mix(in srgb, var(--sd-status-won) 16%, transparent);
        color: var(--sd-status-won);
    }
    .sd-toast--error .sd-toast-icon {
        background: color-mix(in srgb, var(--sd-status-lost) 16%, transparent);
        color: var(--sd-status-lost);
    }
    .sd-toast--info .sd-toast-icon {
        background: color-mix(in srgb, var(--sd-status-pending) 16%, transparent);
        color: var(--sd-status-pending);
    }
    .sd-toast-body { flex: 1; min-width: 0; }
    .sd-toast-msg {
        font: 600 12.5px var(--sd-font-ui);
        color: var(--sd-fg);
        line-height: 1.45;
        word-break: break-word;
    }
    .sd-toast-close {
        background: none; border: none; padding: 0;
        color: var(--sd-muted); font-size: 16px; line-height: 1;
        cursor: pointer; opacity: .55; flex-shrink: 0;
        transition: opacity .15s; margin-left: 2px;
    }
    .sd-toast-close:hover { opacity: 1; }
    .sd-toast-bar {
        position: absolute; bottom: 0; left: 0;
        height: 3px; border-radius: 0 0 14px 14px;
        animation: sd-toast-bar 4.2s linear both;
    }
    .sd-toast--exito .sd-toast-bar { background: var(--sd-status-won); }
    .sd-toast--error  .sd-toast-bar { background: var(--sd-status-lost); }
    .sd-toast--info   .sd-toast-bar { background: var(--sd-status-pending); }
    @keyframes sd-toast-in  { from { opacity:0; transform:translateY(12px) scale(.95); } to { opacity:1; transform:none; } }
    @keyframes sd-toast-out { from { opacity:1; transform:none; } to { opacity:0; transform:translateY(8px) scale(.96); } }
    @keyframes sd-toast-bar { from { width:100%; } to { width:0%; } }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
        background: var(--sd-bg);
        color: var(--sd-fg);
        font-family: var(--sd-font-ui);
        font-size: 13px;
        font-weight: 400;
        letter-spacing: -.005em;
        line-height: 1.5;
        min-height: 100vh;
        -webkit-font-smoothing: antialiased;
    }

    a { text-decoration: none; color: inherit; }
    button { font-family: var(--sd-font-ui); cursor: pointer; }

    ::-webkit-scrollbar       { width: 3px; height: 3px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: var(--sd-line); border-radius: 99px; }
    * { scrollbar-width: thin; scrollbar-color: var(--sd-line) transparent; }

    /* ═══════════════════════════════════════════════════════
       LAYOUT RAÍZ
    ═══════════════════════════════════════════════════════ */
    .sd-layout {
        display: grid;
        grid-template-columns: 220px 1fr;
        min-height: 100vh;
    }

    /* ═══════════════════════════════════════════════════════
       SIDEBAR
    ═══════════════════════════════════════════════════════ */
    .sd-side {
        background: var(--sd-side-bg);
        color: var(--sd-side-fg);
        display: flex;
        flex-direction: column;
        border-right: 1px solid var(--sd-side-line);
        height: 100vh;
        position: sticky;
        top: 0;
    }

    /* Brand */
    .sd-brand {
        display: flex; flex-direction: column; align-items: center;
        gap: 10px; padding: 20px 18px 16px;
        border-bottom: 1px solid var(--sd-side-line);
        flex-shrink: 0; text-align: center;
    }
    .sd-crest {
        width: 64px; height: 64px; flex-shrink: 0;
        border-radius: 12px;
        background: var(--sd-primary);
        display: grid; place-items: center;
        font: 800 22px var(--sd-font-ui);
        letter-spacing: .05em;
        color: #fff;
        position: relative;
    }
    .sd-crest::after {
        content: '';
        position: absolute;
        inset: 6px;
        border: 1.5px solid rgba(255,255,255,.35);
        border-radius: 6px;
    }
    .sd-brand-name {
        font-family: var(--sd-font-display);
        font-size: 13px; letter-spacing: .06em;
        text-transform: uppercase; color: var(--sd-side-fg);
        line-height: 1.2;
    }
    .sd-brand-sub {
        font-size: 9.5px; color: #8a8a92;
        letter-spacing: .12em; text-transform: uppercase; margin-top: 1px;
    }

    /* Nav */
    .sd-nav {
        flex: 1; overflow-y: auto;
        padding: 10px 8px;
    }
    .sd-grp {
        font: 700 9.5px var(--sd-font-ui);
        letter-spacing: .14em; text-transform: uppercase;
        color: var(--sd-side-grp);
        padding: 14px 10px 6px;
    }
    .sd-nav-item {
        display: flex; align-items: center; gap: 10px;
        padding: 7px 10px;
        border-radius: 6px;
        border-left: 2px solid transparent;
        margin-left: -2px;
        color: var(--sd-side-fg-2);
        font: 500 12.5px var(--sd-font-ui);
        transition: color .15s, background .15s, border-color .15s;
    }
    .sd-nav-item:hover {
        background: var(--sd-side-hover);
        color: #fff;
    }
    .sd-nav-item.active {
        background: color-mix(in srgb, var(--sd-primary) 12%, transparent);
        color: #fff;
        border-left-color: var(--sd-primary);
    }
    .sd-nav-dot {
        width: 5px; height: 5px; border-radius: 50%; flex-shrink: 0;
        background: currentColor; opacity: .5;
        transition: opacity .15s;
    }
    .sd-nav-item.active .sd-nav-dot { opacity: 1; background: var(--sd-primary); }
    .sd-nav-item:hover  .sd-nav-dot { opacity: .7; }

    /* User */
    .sd-user {
        display: flex; align-items: center; gap: 10px;
        padding: 12px 14px;
        border-top: 1px solid var(--sd-side-line);
        flex-shrink: 0;
    }
    .sd-avatar {
        width: 30px; height: 30px; flex-shrink: 0; border-radius: 50%;
        background: var(--sd-secondary);
        display: grid; place-items: center;
        font: 700 11px var(--sd-font-ui);
        color: #fff;
    }
    .sd-user-name { font: 600 12px var(--sd-font-ui); color: var(--sd-side-fg); line-height: 1.3; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .sd-user-sub  { font-size: 10.5px; color: #7a7a82; margin-top: 1px; }
    .sd-user-sub button {
        background: none; border: none; padding: 0;
        font-family: var(--sd-font-ui); font-size: 10.5px;
        color: #7a7a82; cursor: pointer; transition: color .15s;
    }
    .sd-user-sub button:hover { color: rgba(255,255,255,.65); }

    /* ═══════════════════════════════════════════════════════
       MAIN — contenedor derecho (flex column)
    ═══════════════════════════════════════════════════════ */
    .sd-main {
        min-width: 0;
    }

    /* ═══════════════════════════════════════════════════════
       TOPBAR (renderiza cada vista)
    ═══════════════════════════════════════════════════════ */
    .sd-top {
        display: flex; align-items: center; justify-content: space-between;
        padding: 14px 24px;
        border-bottom: 1px solid var(--sd-line);
        background: var(--sd-bg);
        gap: 16px;
        position: sticky; top: 0; z-index: 10;
    }
    .sd-top-l {
        display: flex; align-items: baseline; gap: 16px; min-width: 0;
    }
    .sd-h1 {
        font-family: var(--sd-font-display);
        font-size: 26px; letter-spacing: .04em;
        text-transform: uppercase; line-height: 1;
        color: var(--sd-fg); white-space: nowrap;
    }
    .sd-date {
        font-size: 11px; font-weight: 600; letter-spacing: .08em;
        text-transform: uppercase; color: var(--sd-muted);
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    .sd-top-r { display: flex; align-items: center; gap: 10px; flex-shrink: 0; }

    .sd-search {
        display: flex; align-items: center; gap: 8px;
        background: var(--sd-panel); border: 1px solid var(--sd-line);
        border-radius: 8px; padding: 7px 12px; width: 280px;
    }
    .sd-search svg { width: 14px; height: 14px; color: var(--sd-muted); flex-shrink: 0; }
    .sd-search input {
        background: transparent; border: none; outline: none; flex: 1; min-width: 0;
        font-family: var(--sd-font-ui); font-size: 13px; color: var(--sd-fg);
    }
    .sd-search input::placeholder { color: var(--sd-muted); }

    .sd-top-btn {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 7px 14px; border-radius: 8px; border: none;
        background: var(--sd-primary); color: #fff;
        font: 600 12px var(--sd-font-ui); letter-spacing: .03em; text-transform: uppercase;
        cursor: pointer; white-space: nowrap; flex-shrink: 0;
        transition: opacity .15s, transform .1s;
    }
    .sd-top-btn:hover  { opacity: .88; }
    .sd-top-btn:active { transform: scale(.97); }

    /* ═══════════════════════════════════════════════════════
       CONTENT GRID (renderiza cada vista)
    ═══════════════════════════════════════════════════════ */
    .sd-content {
        padding: 18px 24px 40px;
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 14px;
        align-content: start;
    }

    /* Vistas heredadas (Tailwind) */
    .sd-legacy {
        padding: 28px 30px;
    }

    /* ═══════════════════════════════════════════════════════
       KPI CARDS
    ═══════════════════════════════════════════════════════ */
    .sd-kpis {
        grid-column: 1 / -1;
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 12px;
    }
    .sd-kpi {
        background: var(--sd-panel); border: 1px solid var(--sd-line);
        border-radius: 10px; padding: 14px 16px;
        position: relative; overflow: hidden; min-width: 0;
    }
    .sd-kpi-side {
        position: absolute; left: 0; top: 0; bottom: 0;
        width: 3px; background: var(--sd-primary); opacity: .6;
        border-radius: 10px 0 0 10px;
    }
    .sd-kpi-label {
        font: 700 9.5px var(--sd-font-ui);
        letter-spacing: .14em; text-transform: uppercase;
        color: var(--sd-muted);
    }
    .sd-kpi-value {
        font-family: var(--sd-font-display);
        font-size: 34px; line-height: 1.1; letter-spacing: .02em;
        margin-top: 6px; color: var(--sd-fg);
    }
    .sd-kpi-meta {
        font-size: 10.5px; color: var(--sd-muted);
        margin-top: 2px; display: flex; align-items: center; gap: 6px;
    }
    .sd-kpi-delta {
        font: 600 10.5px var(--sd-font-mono);
        padding: 1px 6px; border-radius: 4px;
        background: var(--sd-delta-bg); color: var(--sd-delta-fg);
        font-variant-numeric: tabular-nums;
    }

    /* ═══════════════════════════════════════════════════════
       CARD GENÉRICA
    ═══════════════════════════════════════════════════════ */
    .sd-card {
        background: var(--sd-panel); border: 1px solid var(--sd-line);
        border-radius: 10px; padding: 16px; min-width: 0;
    }
    .sd-card-h {
        display: flex; align-items: center; justify-content: space-between;
        margin-bottom: 12px;
    }
    .sd-card-title {
        font: 700 10.5px var(--sd-font-ui);
        letter-spacing: .12em; text-transform: uppercase;
        color: var(--sd-muted);
    }
    .sd-card-link {
        font: 600 11px var(--sd-font-ui);
        color: var(--sd-primary); letter-spacing: .04em;
        text-transform: uppercase; transition: opacity .15s;
    }
    .sd-card-link:hover { opacity: .75; }

    /* ═══════════════════════════════════════════════════════
       BAR CHART — barras apiladas CSS puro
    ═══════════════════════════════════════════════════════ */
    .sd-chart-wrap { grid-column: span 2; }
    .sd-chart {
        display: grid;
        grid-template-columns: 64px 1fr;
        gap: 14px;
        align-items: stretch;
        min-height: 220px;
    }
    .sd-chart-y {
        display: flex; flex-direction: column; justify-content: space-between;
        padding: 6px 0;
        font: 500 10px var(--sd-font-mono); color: var(--sd-muted);
        text-align: right;
    }
    .sd-chart-bars {
        display: grid; grid-auto-columns: 1fr; grid-auto-flow: column;
        gap: 18px; align-items: end;
        padding: 6px 0 6px 14px;
        border-left: 1px solid var(--sd-line);
        position: relative;
    }
    .sd-chart-bars::before {
        content: '';
        position: absolute; left: 14px; right: 0; top: 50%;
        height: 1px; background: color-mix(in srgb, var(--sd-line) 60%, transparent);
    }
    .sd-bar-col {
        display: flex; flex-direction: column; align-items: center;
        gap: 6px; height: 100%;
    }
    .sd-bar-stack {
        width: 100%; max-width: 38px;
        display: flex; flex-direction: column-reverse;
        height: 180px; gap: 2px;
    }
    .sd-bar { width: 100%; min-height: 3px; border-radius: 2px 2px 0 0; transition: opacity .15s; }
    .sd-bar:hover { opacity: .8; }
    .sd-bar-w { background: var(--sd-status-won); }
    .sd-bar-d { background: var(--sd-status-draw); }
    .sd-bar-l { background: var(--sd-status-lost); }
    .sd-bar-label {
        font: 700 10px var(--sd-font-ui);
        letter-spacing: .06em; text-transform: uppercase;
        color: var(--sd-muted); text-align: center;
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis; width: 100%;
    }

    /* Leyenda */
    .sd-chart-legend {
        display: flex; gap: 14px;
        margin-top: 10px; font-size: 11px; color: var(--sd-muted);
    }
    .sd-legend-sw {
        width: 10px; height: 10px; border-radius: 2px;
        display: inline-block; margin-right: 6px; vertical-align: middle;
    }

    /* ═══════════════════════════════════════════════════════
       QUICK CONFIG
    ═══════════════════════════════════════════════════════ */
    .sd-qc-row {
        display: flex; justify-content: space-between; align-items: center;
        padding: 10px 0;
        border-bottom: 1px dashed var(--sd-line);
        cursor: pointer; transition: none;
    }
    .sd-qc-row:last-child { border-bottom: 0; }
    .sd-qc-row:hover .sd-qc-label { color: var(--sd-primary); }
    .sd-qc-label { font: 600 13px var(--sd-font-ui); transition: color .15s; }
    .sd-qc-meta  { font: 500 11px var(--sd-font-mono); color: var(--sd-muted); font-variant-numeric: tabular-nums; }
    .sd-qc-arrow { color: var(--sd-muted); }

    /* ═══════════════════════════════════════════════════════
       MATCH ROW
    ═══════════════════════════════════════════════════════ */
    .sd-match {
        display: grid; grid-template-columns: 56px 1fr auto;
        gap: 12px; padding: 10px 0;
        border-bottom: 1px solid var(--sd-line); align-items: center;
    }
    .sd-match:last-child { border-bottom: 0; }
    .sd-match-date {
        font: 700 14px var(--sd-font-display);
        letter-spacing: .04em; color: var(--sd-primary); line-height: 1.1;
    }
    .sd-match-time { font: 500 10.5px var(--sd-font-mono); color: var(--sd-muted); }
    .sd-match-opp  { font: 700 13px var(--sd-font-ui); }
    .sd-match-meta { font-size: 11px; color: var(--sd-muted); margin-top: 1px; }
    .sd-match-cat  {
        font: 700 9.5px var(--sd-font-ui); letter-spacing: .1em; text-transform: uppercase;
        background: color-mix(in srgb, var(--sd-line) 70%, transparent);
        padding: 3px 7px; border-radius: 4px; color: var(--sd-fg);
    }

    /* ═══════════════════════════════════════════════════════
       PAY ROW
    ═══════════════════════════════════════════════════════ */
    .sd-pay {
        display: grid; grid-template-columns: 1fr auto;
        gap: 8px; padding: 9px 0;
        border-bottom: 1px solid var(--sd-line); align-items: center;
    }
    .sd-pay:last-child { border-bottom: 0; }
    .sd-pay-name { font: 600 12.5px var(--sd-font-ui); }
    .sd-pay-sub  { font-size: 10.5px; color: var(--sd-muted); margin-top: 1px; }
    .sd-pay-amt  { font: 700 13px var(--sd-font-mono); color: var(--sd-fg); font-variant-numeric: tabular-nums; }
    .sd-pay-when { font-size: 10px; color: var(--sd-muted); text-align: right; margin-top: 1px; }

    /* ═══════════════════════════════════════════════════════
       OVERDUE CARD (superficie danger)
    ═══════════════════════════════════════════════════════ */
    .sd-overdue-card {
        background: var(--sd-danger-bg);
        border-color: var(--sd-danger-line);
    }
    .sd-overdue-card .sd-card-title,
    .sd-overdue-card .sd-card-link { color: var(--sd-danger-fg); }
    .sd-overdue {
        display: grid; grid-template-columns: 1fr auto auto;
        gap: 10px; padding: 8px 0; align-items: center;
        border-bottom: 1px dashed var(--sd-danger-line-dashed);
    }
    .sd-overdue:last-child { border-bottom: 0; }
    .sd-overdue-name { font: 600 12.5px var(--sd-font-ui); }
    .sd-overdue-sub  { font-size: 10.5px; color: var(--sd-muted); }
    .sd-overdue-amt  { font: 700 12.5px var(--sd-font-mono); color: var(--sd-danger-fg); font-variant-numeric: tabular-nums; }
    .sd-overdue-due  { font: 600 10px var(--sd-font-mono); color: var(--sd-muted); }

    /* ═══════════════════════════════════════════════════════
       BADGES SEMÁNTICOS
    ═══════════════════════════════════════════════════════ */
    .sd-badge {
        display: inline-block;
        font: 700 10px var(--sd-font-ui);
        padding: 2px 8px; border-radius: 999px;
        letter-spacing: .06em; text-transform: uppercase;
        color: #fff; white-space: nowrap;
    }
    .sd-badge--pending   { background: var(--sd-status-pending); }
    .sd-badge--won       { background: var(--sd-status-won); }
    .sd-badge--lost      { background: var(--sd-status-lost); }
    .sd-badge--draw      { background: var(--sd-status-draw); color: #1f1607; }
    .sd-badge--cancelled { background: var(--sd-status-cancelled); }
    .sd-badge--paid      { background: var(--sd-status-won); }
    .sd-badge--partial   { background: var(--sd-status-draw); color: #1f1607; }
    .sd-badge--due       { background: var(--sd-status-pending); }

    /* ═══════════════════════════════════════════════════════
       TAILWIND OVERRIDES (vistas legacy .sd-legacy)
    ═══════════════════════════════════════════════════════ */

    /* Spacing utilities que Tailwind v4 no siempre genera para Livewire components */
    .sd-legacy .mb-1 { margin-bottom:  4px !important; }
    .sd-legacy .mb-2 { margin-bottom:  8px !important; }
    .sd-legacy .mb-3 { margin-bottom: 12px !important; }
    .sd-legacy .mb-4 { margin-bottom: 16px !important; }
    .sd-legacy .mb-5 { margin-bottom: 20px !important; }
    .sd-legacy .mb-6 { margin-bottom: 24px !important; }
    .sd-legacy .mb-8 { margin-bottom: 32px !important; }
    .sd-legacy .mt-1 { margin-top:  4px !important; }
    .sd-legacy .mt-2 { margin-top:  8px !important; }
    .sd-legacy .mt-4 { margin-top: 16px !important; }
    .sd-legacy .mt-6 { margin-top: 24px !important; }
    .sd-legacy .gap-4 { gap: 16px !important; }
    .sd-legacy .gap-2 { gap:  8px !important; }
    .sd-legacy table { width: 100%; border-collapse: collapse; }
    .sd-legacy .bg-white, .sd-legacy .bg-gray-50 { background: var(--sd-panel) !important; }
    .sd-legacy .border-gray-100, .sd-legacy .border-gray-200 { border-color: var(--sd-line) !important; }
    .sd-legacy .rounded-xl, .sd-legacy .rounded-2xl { border-radius: 10px !important; }
    .sd-legacy thead tr  { background: var(--color-primario) !important; }
    .sd-legacy thead th  {
        padding: 11px 18px !important; background: transparent !important;
        font-family: var(--sd-font-ui) !important;
        font-size: 10px !important; font-weight: 700 !important;
        letter-spacing: .1em !important; text-transform: uppercase !important;
        color: #fff !important; border-color: rgba(255,255,255,.15) !important;
    }
    /* Sube especificidad para ganar a .text-gray-* con !important */
    .sd-legacy thead th[class*="text-"] { color: #fff !important; }
    .sd-legacy tbody tr { border-color: var(--sd-line) !important; transition: background .12s; }
    .sd-legacy tbody tr:hover { background: var(--sd-row-hover) !important; }
    .sd-legacy tbody td { padding: 13px 18px !important; color: var(--sd-fg) !important; vertical-align: middle; }
    .sd-legacy .divide-y > * { border-color: var(--sd-line) !important; }
    .sd-legacy .text-gray-800, .sd-legacy .text-gray-700 { color: var(--sd-fg)    !important; }
    .sd-legacy .text-gray-600, .sd-legacy .text-gray-500 { color: var(--sd-muted) !important; }
    .sd-legacy .text-gray-400, .sd-legacy .text-gray-300 { color: var(--sd-muted) !important; opacity: .7; }
    .sd-legacy .text-green-600, .sd-legacy .text-green-700 { color: #4ade80 !important; }
    .sd-legacy .text-red-400, .sd-legacy .text-red-500, .sd-legacy .text-red-600 { color: #f87171 !important; }
    .sd-legacy .text-amber-500, .sd-legacy .text-amber-600 { color: #fbbf24 !important; }
    .sd-legacy .bg-green-100  { background: color-mix(in srgb, var(--sd-status-won)     20%, transparent) !important; }
    .sd-legacy .bg-blue-50, .sd-legacy .bg-blue-100 { background: color-mix(in srgb, var(--sd-status-pending) 20%, transparent) !important; }
    .sd-legacy .bg-amber-100  { background: color-mix(in srgb, var(--sd-status-draw)    20%, transparent) !important; }
    .sd-legacy .bg-red-100    { background: color-mix(in srgb, var(--sd-status-lost)    20%, transparent) !important; }
    .sd-legacy .bg-gray-100   { background: rgba(255,255,255,.06) !important; }
    .sd-legacy .text-blue-500, .sd-legacy .text-blue-600 { color: #60a5fa !important; }
    .sd-legacy .text-purple-700 { color: #c4b5fd !important; }
    .sd-legacy .bg-purple-100   { background: rgba(168,85,247,.18) !important; }
    .sd-legacy input[type="text"], .sd-legacy input[type="email"],
    .sd-legacy input[type="date"], .sd-legacy input[type="password"],
    .sd-legacy input[type="number"], .sd-legacy input[type="time"],
    .sd-legacy select, .sd-legacy textarea {
        background: rgba(255,255,255,.05) !important;
        border: 1px solid var(--sd-line) !important;
        border-radius: 9px !important; color: var(--sd-fg) !important;
        font-family: var(--sd-font-ui) !important; font-size: 13px !important;
        outline: none !important;
        padding: 9px 13px !important;
        min-height: 38px !important;
    }
    .sd-legacy input:focus, .sd-legacy select:focus, .sd-legacy textarea:focus {
        border-color: var(--sd-primary) !important;
        box-shadow: 0 0 0 3px color-mix(in srgb, var(--sd-primary) 15%, transparent) !important;
    }
    .sd-legacy input::placeholder { color: var(--sd-muted) !important; }
    [data-theme="dark"] .sd-legacy select option { background: #1e1e25; color: #f5f5f4; }
    /* ═══════════════════════════════════════════════════════
       MODAL OVERLAY + CARD
    ═══════════════════════════════════════════════════════ */
    .sd-legacy .fixed.inset-0 {
        position: fixed !important;
        top: 0 !important; left: 0 !important;
        right: 0 !important; bottom: 0 !important;
        z-index: 9999 !important;
        background: rgba(10,10,14,.55) !important;
        backdrop-filter: blur(8px) !important;
        -webkit-backdrop-filter: blur(8px) !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 24px !important;
    }

    /* Garantizar max-width de las cards */
    .sd-legacy .max-w-sm  { max-width: 24rem !important; }
    .sd-legacy .max-w-md  { max-width: 28rem !important; }
    .sd-legacy .max-w-lg  { max-width: 32rem !important; }
    .sd-legacy .max-w-xl  { max-width: 36rem !important; }
    .sd-legacy .max-w-2xl { max-width: 42rem !important; }

    /* Card del modal */
    .sd-legacy .fixed.inset-0 > div {
        background: var(--sd-panel) !important;
        border: 1px solid var(--sd-line) !important;
        border-radius: 16px !important;
        box-shadow: 0 32px 64px rgba(0,0,0,.22), 0 0 0 1px rgba(0,0,0,.06) !important;
        width: 100% !important;
        max-height: 90vh;
        overflow-y: auto;
    }

    /* Header del modal */
    .sd-legacy .fixed.inset-0 > div > div:first-child {
        padding: 20px 24px 16px !important;
        border-bottom: 1px solid var(--sd-line) !important;
    }
    .sd-legacy .fixed.inset-0 h2 {
        font-family: var(--sd-font-ui) !important;
        font-size: 15px !important;
        font-weight: 700 !important;
        letter-spacing: -.01em !important;
        color: var(--sd-fg) !important;
    }
    .sd-legacy .fixed.inset-0 h2 + p,
    .sd-legacy .fixed.inset-0 h2 ~ p {
        font-size: 12px !important;
        color: var(--sd-muted) !important;
        margin-top: 3px !important;
    }

    /* Formulario */
    .sd-legacy .fixed.inset-0 form,
    .sd-legacy .fixed.inset-0 .px-6.py-5 {
        padding: 20px 24px !important;
    }

    /* Labels */
    .sd-legacy .fixed.inset-0 label {
        font-size: 11px !important;
        font-weight: 700 !important;
        letter-spacing: .06em !important;
        text-transform: uppercase !important;
        color: var(--sd-muted) !important;
        margin-bottom: 6px !important;
        display: block !important;
    }

    /* Inputs, selects, textareas dentro del modal */
    .sd-legacy .fixed.inset-0 input[type="text"],
    .sd-legacy .fixed.inset-0 input[type="email"],
    .sd-legacy .fixed.inset-0 input[type="date"],
    .sd-legacy .fixed.inset-0 input[type="password"],
    .sd-legacy .fixed.inset-0 input[type="number"],
    .sd-legacy .fixed.inset-0 input[type="time"],
    .sd-legacy .fixed.inset-0 input[type="tel"],
    .sd-legacy .fixed.inset-0 select,
    .sd-legacy .fixed.inset-0 textarea {
        background: color-mix(in srgb, var(--sd-fg) 5%, var(--sd-panel)) !important;
        border: 1.5px solid var(--sd-line) !important;
        border-radius: 10px !important;
        color: var(--sd-fg) !important;
        font-family: var(--sd-font-ui) !important;
        font-size: 13.5px !important;
        padding: 10px 14px !important;
        min-height: 40px !important;
        width: 100% !important;
        outline: none !important;
        transition: border-color .15s, box-shadow .15s !important;
    }
    .sd-legacy .fixed.inset-0 input:focus,
    .sd-legacy .fixed.inset-0 select:focus,
    .sd-legacy .fixed.inset-0 textarea:focus {
        border-color: var(--color-primario) !important;
        box-shadow: 0 0 0 3px color-mix(in srgb, var(--color-primario) 18%, transparent) !important;
        background: var(--sd-panel) !important;
    }
    .sd-legacy .fixed.inset-0 input::placeholder { color: var(--sd-muted) !important; opacity: .7 !important; }

    /* Fila de botones — separación del formulario */
    .sd-legacy .fixed.inset-0 form .flex.justify-end {
        padding-top: 20px !important;
        margin-top: 8px !important;
        border-top: 1px solid var(--sd-line) !important;
    }

    /* Botón Cancelar del modal */
    .sd-legacy .fixed.inset-0 button[type="button"] {
        background: color-mix(in srgb, var(--sd-fg) 8%, var(--sd-panel)) !important;
        border: 1.5px solid var(--sd-line) !important;
        border-radius: 10px !important;
        color: var(--sd-muted) !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        padding: 9px 18px !important;
        text-transform: none !important;
        letter-spacing: 0 !important;
        transition: background .15s, border-color .15s !important;
    }
    .sd-legacy .fixed.inset-0 button[type="button"]:hover {
        background: color-mix(in srgb, var(--sd-fg) 12%, var(--sd-panel)) !important;
        border-color: color-mix(in srgb, var(--sd-fg) 20%, transparent) !important;
        color: var(--sd-fg) !important;
    }

    /* Botón Submit del modal */
    .sd-legacy .fixed.inset-0 button[type="submit"] {
        border-radius: 10px !important;
        font-size: 13px !important;
        font-weight: 700 !important;
        padding: 9px 22px !important;
        text-transform: none !important;
        letter-spacing: 0 !important;
        border: none !important;
        transition: opacity .15s !important;
    }

    /* Secciones con fondo de resumen (abonar) */
    .sd-legacy .fixed.inset-0 .bg-gray-50 {
        background: color-mix(in srgb, var(--sd-fg) 4%, var(--sd-panel)) !important;
        border-radius: 12px !important;
    }
    .sd-legacy .fixed.inset-0 .bg-green-50 {
        background: color-mix(in srgb, var(--sd-status-won) 10%, var(--sd-panel)) !important;
        border-radius: 12px !important;
    }
    .sd-legacy .fixed.inset-0 .bg-amber-50 {
        background: color-mix(in srgb, var(--sd-status-draw) 10%, var(--sd-panel)) !important;
        border-radius: 12px !important;
    }

    /* Espaciado entre secciones del form (space-y-4 / space-y-5) */
    .sd-legacy .fixed.inset-0 .space-y-4 > * + * { margin-top: 16px !important; }
    .sd-legacy .fixed.inset-0 .space-y-5 > * + * { margin-top: 20px !important; }

    /* Sección con borde genérica dentro de modal */
    .sd-legacy .fixed.inset-0 .border.border-gray-200.rounded-xl {
        border-color: var(--sd-line) !important;
        border-radius: 12px !important;
    }
    .sd-legacy .bg-white.rounded-2xl, .sd-legacy .bg-white.rounded-xl {
        background: var(--sd-panel) !important; border: 1px solid var(--sd-line) !important;
        box-shadow: 0 32px 80px rgba(0,0,0,.6) !important;
    }
    .sd-legacy .bg-gray-100.hover\:bg-gray-200 { background: rgba(255,255,255,.08) !important; color: var(--sd-fg) !important; }
    .sd-legacy .bg-green-50 { background: color-mix(in srgb,var(--sd-status-won) 10%,var(--sd-panel)) !important; border-color: color-mix(in srgb,var(--sd-status-won) 25%,var(--sd-line)) !important; border-radius: 10px !important; }
    .sd-legacy .bg-red-50   { background: color-mix(in srgb,var(--sd-status-lost) 10%,var(--sd-panel)) !important; border-color: color-mix(in srgb,var(--sd-status-lost) 25%,var(--sd-line)) !important; border-radius: 10px !important; }
    .sd-legacy nav[role="navigation"] span,
    .sd-legacy nav[role="navigation"] a {
        background: var(--sd-panel) !important; border-color: var(--sd-line) !important;
        color: var(--sd-muted) !important; border-radius: 8px !important;
    }
    .sd-legacy nav[role="navigation"] [aria-current="page"] span {
        background: var(--sd-primary) !important; color: #fff !important; border-color: transparent !important;
    }
    .sd-legacy button[style*="background-color"], .sd-legacy a[style*="background-color"] {
        border-radius: 9px !important; font-family: var(--sd-font-ui) !important;
        font-size: 12px !important; font-weight: 600 !important;
        letter-spacing: .03em !important; text-transform: uppercase !important;
        border: none !important; transition: opacity .15s !important;
        padding: 9px 18px !important;
        white-space: nowrap !important;
        display: inline-flex !important; align-items: center !important; gap: 6px !important;
    }
    .sd-legacy button[style*="background-color"]:hover { opacity: .85 !important; }

    /* Botones con background dentro de tabla — tamaño compacto igual que Editar */
    .sd-legacy td button[style*="background-color"] {
        padding: 5px 12px !important;
        font-size: 11px !important;
        text-transform: none !important;
        letter-spacing: 0 !important;
    }

    /* Botones de acción en tabla (Editar, Ver, etc.) — sin background propio */
    .sd-legacy td button:not([style*="background-color"]) {
        background: var(--sd-tdbtn-bg) !important;
        border: 1px solid var(--sd-tdbtn-border) !important;
        border-radius: 6px !important;
        padding: 5px 12px !important;
        font-size: 11px !important;
        font-weight: 600 !important;
        white-space: nowrap !important;
        cursor: pointer !important;
        transition: background .15s, border-color .15s !important;
    }
    .sd-legacy td button:not([style*="background-color"]):hover {
        background: var(--sd-tdbtn-bg-hover) !important;
        border-color: currentColor !important;
    }

    /* ═══════════════════════════════════════════════════════
       MOBILE HEADER + OVERLAY
    ═══════════════════════════════════════════════════════ */
    .sd-mobile-header {
        display: none;
        position: fixed; top: 0; left: 0; right: 0;
        height: 52px; z-index: 997;
        background: var(--sd-side-bg);
        border-bottom: 1px solid var(--sd-side-line);
        align-items: center; gap: 12px;
        padding: 0 16px;
    }
    .sd-mobile-brand {
        font-family: var(--sd-font-display);
        font-size: 14px; letter-spacing: .06em;
        text-transform: uppercase; color: var(--sd-side-fg);
    }
    .sd-hamburger {
        background: rgba(255,255,255,.07);
        border: 1px solid rgba(255,255,255,.1);
        border-radius: 7px; width: 34px; height: 34px; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center;
        color: rgba(255,255,255,.75); cursor: pointer;
        transition: background .15s;
    }
    .sd-hamburger:hover { background: rgba(255,255,255,.13); }

    .sd-side-overlay {
        display: none;
        position: fixed; inset: 0;
        background: rgba(0,0,0,.55);
        z-index: 998;
        backdrop-filter: blur(3px);
        -webkit-backdrop-filter: blur(3px);
    }
    .sd-side-overlay.sd-open { display: block; }

    /* ═══════════════════════════════════════════════════════
       RESPONSIVE — MOBILE (≤768px)
    ═══════════════════════════════════════════════════════ */
    @media (max-width: 768px) {
        .sd-mobile-header { display: flex; }

        .sd-layout {
            grid-template-columns: 1fr;
            padding-top: 52px;
        }

        .sd-side {
            position: fixed; top: 0; left: 0; bottom: 0;
            width: 260px; height: 100vh; z-index: 999;
            transform: translateX(-260px);
            transition: transform .25s cubic-bezier(.4,0,.2,1);
        }
        .sd-side.sd-open { transform: translateX(0); }

        .sd-kpis { grid-template-columns: repeat(2, 1fr); }

        .sd-content {
            grid-template-columns: 1fr;
            padding: 12px 14px 30px;
        }

        .sd-chart-wrap { grid-column: span 1; }

        .sd-top { padding: 10px 14px; gap: 10px; }

        .sd-h1 { font-size: 18px; }

        .sd-date { display: none; }

        .sd-search { display: none; }

        .sd-legacy { padding: 14px 16px; }

        .sd-legacy table {
            display: block;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            white-space: nowrap;
        }

        .sd-legacy td, .sd-legacy th { white-space: nowrap; }

        #sd-toasts { right: 12px; bottom: 16px; left: 12px; }
        .sd-toast { min-width: unset; max-width: 100%; }
    }
    </style>
</head>
<body>

{{-- Mobile top bar --}}
<div class="sd-mobile-header">
    <button class="sd-hamburger" onclick="sdToggleSidebar()" aria-label="Menú">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
        </svg>
    </button>
    <span class="sd-mobile-brand">{{ $equipo->nombre ?? 'ERP Americano' }}</span>
</div>
<div id="sd-overlay" class="sd-side-overlay" onclick="sdCloseSidebar()"></div>

<div class="sd-layout">

    {{-- ─── SIDEBAR ─── --}}
    <aside class="sd-side">

        <div class="sd-brand">
            @if($equipo->logo ?? false)
                <img src="{{ Storage::url($equipo->logo) }}" alt="Logo"
                     style="width:72px;height:72px;border-radius:12px;object-fit:contain;background:rgba(255,255,255,.08);padding:4px;flex-shrink:0">
            @else
                <div class="sd-crest">{{ strtoupper(substr($equipo->nombre ?? 'E', 0, 2)) }}</div>
            @endif
            <div>
                <div class="sd-brand-name">{{ $equipo->nombre ?? 'ERP Americano' }}</div>
                <div class="sd-brand-sub">Panel de gestión</div>
            </div>
        </div>

        <nav class="sd-nav">
            <a href="{{ route('admin.dashboard') }}" class="sd-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="sd-nav-dot"></span> Dashboard
            </a>

            <div class="sd-grp">— EQUIPO —</div>
            <a href="{{ route('admin.tutores') }}" class="sd-nav-item {{ request()->routeIs('admin.tutores') ? 'active' : '' }}">
                <span class="sd-nav-dot"></span> Tutores
            </a>
            <a href="{{ route('admin.jugadores') }}" class="sd-nav-item {{ request()->routeIs('admin.jugadores') ? 'active' : '' }}">
                <span class="sd-nav-dot"></span> Jugadores
            </a>

            <div class="sd-grp">— FINANZAS —</div>
            <a href="{{ route('admin.cargos') }}" class="sd-nav-item {{ request()->routeIs('admin.cargos') ? 'active' : '' }}">
                <span class="sd-nav-dot"></span> Cargos
            </a>
            <a href="{{ route('admin.pagos') }}" class="sd-nav-item {{ request()->routeIs('admin.pagos') ? 'active' : '' }}">
                <span class="sd-nav-dot"></span> Historial de pagos
            </a>
            <a href="{{ route('admin.reportes') }}" class="sd-nav-item {{ request()->routeIs('admin.reportes') ? 'active' : '' }}">
                <span class="sd-nav-dot"></span> Reportes
            </a>
            <a href="{{ route('admin.notificaciones') }}" class="sd-nav-item {{ request()->routeIs('admin.notificaciones') ? 'active' : '' }}">
                <span class="sd-nav-dot"></span> Notificaciones
            </a>

            <div class="sd-grp">— COMPETENCIA —</div>
            <a href="{{ route('admin.torneos') }}" class="sd-nav-item {{ request()->routeIs('admin.torneos') ? 'active' : '' }}">
                <span class="sd-nav-dot"></span> Torneos
            </a>
            <a href="{{ route('admin.partidos') }}" class="sd-nav-item {{ request()->routeIs('admin.partidos') ? 'active' : '' }}">
                <span class="sd-nav-dot"></span> Partidos
            </a>

            <div class="sd-grp">— CATÁLOGOS —</div>
            <a href="{{ route('admin.categorias') }}" class="sd-nav-item {{ request()->routeIs('admin.categorias') ? 'active' : '' }}">
                <span class="sd-nav-dot"></span> Categorías
            </a>
            <a href="{{ route('admin.temporadas') }}" class="sd-nav-item {{ request()->routeIs('admin.temporadas') ? 'active' : '' }}">
                <span class="sd-nav-dot"></span> Temporadas
            </a>
            <a href="{{ route('admin.conceptos-pago') }}" class="sd-nav-item {{ request()->routeIs('admin.conceptos-pago') ? 'active' : '' }}">
                <span class="sd-nav-dot"></span> Conceptos de Pago
            </a>

            @if(auth()->user()->isDeveloper())
            <div class="sd-grp">— SISTEMA —</div>
            <a href="{{ route('admin.equipo') }}" class="sd-nav-item {{ request()->routeIs('admin.equipo') ? 'active' : '' }}">
                <span class="sd-nav-dot"></span> Equipo & Colores
            </a>
            @endif
        </nav>

        <div style="border-top:1px solid var(--sd-side-line); flex-shrink:0">

            {{-- Usuario --}}
            <div style="display:flex;align-items:center;gap:10px;padding:12px 14px 8px">
                <div class="sd-avatar">{{ strtoupper(substr(auth()->user()->nombre ?? auth()->user()->name ?? 'U', 0, 2)) }}</div>
                <div style="min-width:0;flex:1">
                    <div class="sd-user-name">{{ auth()->user()->nombre ?? auth()->user()->name }}</div>
                    <div style="font-size:10px;color:var(--sd-side-grp);margin-top:1px;text-transform:capitalize;letter-spacing:.04em">
                        {{ auth()->user()->role }}
                    </div>
                </div>
                {{-- Toggle tema --}}
                <button id="theme-toggle" title="Cambiar tema"
                        style="background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.1);border-radius:7px;width:30px;height:30px;flex-shrink:0;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:background .15s,border-color .15s"
                        onmouseover="this.style.background='rgba(255,255,255,.13)'"
                        onmouseout="this.style.background='rgba(255,255,255,.07)'">
                    <svg id="icon-dark" style="width:14px;height:14px;color:rgba(255,255,255,.6)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                    <svg id="icon-light" style="width:14px;height:14px;color:rgba(255,255,255,.6);display:none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m8.66-9H21M3 12H2m15.364-6.364l-.707.707M6.343 17.657l-.707.707M17.657 17.657l-.707.707M6.343 6.343l-.707.707M12 5a7 7 0 100 14A7 7 0 0012 5z"/>
                    </svg>
                </button>
            </div>

            {{-- Cerrar sesión --}}
            <div style="padding:0 10px 12px">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            style="width:100%;display:flex;align-items:center;gap:8px;padding:7px 10px;border-radius:6px;border:none;background:transparent;color:var(--sd-side-fg-2);font:500 12px var(--sd-font-ui);cursor:pointer;transition:background .15s,color .15s;text-align:left"
                            onmouseover="this.style.background='rgba(220,38,38,.15)';this.style.color='#fca5a5'"
                            onmouseout="this.style.background='transparent';this.style.color='var(--sd-side-fg-2)'">
                        <svg style="width:14px;height:14px;flex-shrink:0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Cerrar sesión
                    </button>
                </form>
            </div>

        </div>
    </aside>

    {{-- ─── MAIN ─── --}}
    <div class="sd-main">
        {{ $slot }}
    </div>
</div>

{{-- Toast container --}}
<div id="sd-toasts"></div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
@livewireScripts
<script>
(function () {
    const html    = document.documentElement;
    const btn     = document.getElementById('theme-toggle');
    const iconDk  = document.getElementById('icon-dark');
    const iconLt  = document.getElementById('icon-light');

    function applyTheme(theme) {
        html.dataset.theme = theme;
        if (theme === 'dark') {
            iconDk.style.display = '';
            iconLt.style.display = 'none';
        } else {
            iconDk.style.display = 'none';
            iconLt.style.display = '';
        }
    }

    // Aplica el tema guardado o dark por defecto
    applyTheme(localStorage.getItem('sd-theme') || 'dark');

    btn.addEventListener('click', function () {
        const next = html.dataset.theme === 'dark' ? 'light' : 'dark';
        localStorage.setItem('sd-theme', next);
        applyTheme(next);
    });
})();
</script>

<script>
(function () {
    const container = document.getElementById('sd-toasts');
    const ICONS = {
        exito: '✓',
        error: '✕',
        info:  'ℹ',
    };

    window.sdToast = function (type, message) {
        const el = document.createElement('div');
        el.className = 'sd-toast sd-toast--' + type;
        el.innerHTML =
            '<div class="sd-toast-icon">' + (ICONS[type] || 'ℹ') + '</div>' +
            '<div class="sd-toast-body"><div class="sd-toast-msg">' + message + '</div></div>' +
            '<button class="sd-toast-close" aria-label="Cerrar">×</button>' +
            '<div class="sd-toast-bar"></div>';

        el.querySelector('.sd-toast-close').addEventListener('click', function () { dismiss(el); });
        container.appendChild(el);

        const timer = setTimeout(function () { dismiss(el); }, 4200);
        el._sdTimer = timer;
    };

    function dismiss(el) {
        clearTimeout(el._sdTimer);
        el.classList.add('sd-toast--out');
        el.addEventListener('animationend', function () { el.remove(); }, { once: true });
    }

    window.addEventListener('toast', function (e) {
        window.sdToast(e.detail.type || 'info', e.detail.message || '');
    });
})();
</script>

<script>
function sdToggleSidebar() {
    document.querySelector('.sd-side').classList.toggle('sd-open');
    document.getElementById('sd-overlay').classList.toggle('sd-open');
}
function sdCloseSidebar() {
    document.querySelector('.sd-side').classList.remove('sd-open');
    document.getElementById('sd-overlay').classList.remove('sd-open');
}
document.querySelectorAll('.sd-nav-item').forEach(function(el) {
    el.addEventListener('click', sdCloseSidebar);
});
</script>
</body>
</html>
