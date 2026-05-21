<!DOCTYPE html>
<html lang="es" style="height:100%">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $equipo->nombre ?? 'ERP Americano' }} – Acceso</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Anton&family=Manrope:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        /* ── TOKENS ─────────────────────────────────── */
        :root {
            --color-primario:
                {{ $equipo->color_primario ?? '#111111' }}
            ;
            --color-secundario:
                {{ $equipo->color_secundario ?? '#dc2626' }}
            ;
            --color-acento:
                {{ $equipo->color_acento ?? '#ffffff' }}
            ;

            --sd-primary: var(--color-secundario);
            --sd-secondary: var(--color-primario);

            --sd-font-display: 'Anton', sans-serif;
            --sd-font-ui: 'Manrope', ui-sans-serif, system-ui, sans-serif;
            --sd-font-mono: 'JetBrains Mono', monospace;

            --sd-fg: #0c0c0d;
            --sd-bg: #f5f4f0;
            --sd-panel: #ffffff;
            --sd-line: #e6e3da;
            --sd-muted: #6b6963;

            --sd-danger-bg: #fef2f2;
            --sd-danger-line: #fecaca;
            --sd-danger-fg: #b91c1c;
        }

        [data-theme="dark"] {
            --sd-fg: #f5f5f4;
            --sd-bg: #0a0a0b;
            --sd-panel: #111113;
            --sd-line: #1d1d20;
            --sd-muted: #7a7a82;

            --sd-danger-bg: #1a0e0e;
            --sd-danger-line: #4a1d1d;
            --sd-danger-fg: #fca5a5;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html,
        body {
            height: 100%;
            font-family: var(--sd-font-ui);
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* ── LAYOUT SHELLS ──────────────────────────── */
        .lg {
            height: 100%;
            display: grid;
            background: var(--sd-bg);
            color: var(--sd-fg);
        }

        .lg--split {
            grid-template-columns: minmax(0, 1.05fr) minmax(0, 1fr);
        }

        @media (max-width: 860px) {
            .lg--split {
                grid-template-columns: 1fr;
            }

            .lg-brand {
                display: none;
            }
        }

        /* ── BRAND PANEL ────────────────────────────── */
        .lg-brand {
            background: #0c0c0d;
            color: #f5f5f4;
            position: relative;
            overflow: hidden;
            padding: 48px 56px;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .lg-brand::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                repeating-linear-gradient(115deg,
                    transparent 0 80px,
                    rgba(255, 255, 255, 0.025) 80px 81px,
                    transparent 81px 160px),
                radial-gradient(800px 500px at 90% 110%,
                    color-mix(in srgb, var(--sd-primary) 50%, transparent),
                    transparent 60%);
            pointer-events: none;
        }

        .lg-brand>* {
            position: relative;
            z-index: 1;
        }

        .lg-brand-top {
            display: flex;
            align-items: center;
            gap: 14px;
            padding-bottom: 28px;
            border-bottom: 1px solid #1a1a1c;
        }

        .lg-brand-crest {
            width: 48px;
            height: 48px;
            border-radius: 8px;
            flex-shrink: 0;
            background: var(--sd-primary);
            display: grid;
            place-items: center;
            color: #fff;
            font: 800 16px var(--sd-font-ui);
            letter-spacing: 0.06em;
            position: relative;
        }

        .lg-brand-crest::after {
            content: '';
            position: absolute;
            inset: 6px;
            border: 2px solid rgba(255, 255, 255, .4);
            border-radius: 4px;
        }

        .lg-brand-wordmark {
            font: 400 22px var(--sd-font-display);
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .lg-brand-wordmark small {
            display: block;
            font: 500 10px var(--sd-font-mono);
            color: #8a8a92;
            letter-spacing: 0.18em;
            margin-top: 2px;
        }

        .lg-brand-headline {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            max-width: 480px;
        }

        .lg-brand-eyebrow {
            font: 700 10.5px var(--sd-font-mono);
            letter-spacing: 0.22em;
            color: var(--sd-primary);
            text-transform: uppercase;
        }

        .lg-brand-h1 {
            font-family: var(--sd-font-display);
            font-size: clamp(48px, 5.6vw, 84px);
            line-height: 0.92;
            letter-spacing: 0.01em;
            text-transform: uppercase;
            margin: 16px 0 24px;
        }

        .lg-brand-h1 .accent {
            color: var(--sd-primary);
        }

        .lg-brand-h1 .stroke {
            -webkit-text-stroke: 1.5px #f5f5f4;
            color: transparent;
        }

        .lg-brand-blurb {
            font-size: 15px;
            line-height: 1.5;
            color: #b8b8c0;
            max-width: 44ch;
        }

        .lg-brand-foot {
            margin-top: 32px;
            display: flex;
            justify-content: space-between;
            align-items: end;
            font: 500 11px var(--sd-font-mono);
            color: #7a7a82;
            letter-spacing: 0.08em;
        }

        /* Bracket de esquina rojo (referencia a marcas de campo) */
        .lg-brand-corner {
            position: absolute;
            bottom: 44px;
            right: 52px;
            width: 18px;
            height: 18px;
            border-right: 2px solid #dc2626;
            border-bottom: 2px solid #dc2626;
            opacity: .55;
        }

        /* ── FORM SIDE ──────────────────────────────── */
        .lg-form-side {
            background: var(--sd-bg);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 48px 56px;
            min-width: 0;
            position: relative;
        }

        /* Franja roja superior del panel de formulario */
        .lg-form-side::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(to right, #dc2626 55%, transparent 100%);
        }

        .lg-form-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 56px;
        }

        .lg-form-mini-crest {
            display: flex;
            align-items: center;
            gap: 10px;
            font: 400 14px var(--sd-font-display);
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .lg-form-mini-crest .dot {
            width: 28px;
            height: 28px;
            border-radius: 6px;
            flex-shrink: 0;
            background: var(--sd-primary);
            display: grid;
            place-items: center;
            color: #fff;
            font: 800 11px var(--sd-font-ui);
            letter-spacing: 0.04em;
            position: relative;
        }

        .lg-form-mini-crest .dot::after {
            content: '';
            position: absolute;
            inset: 4px;
            border: 1.5px solid rgba(255, 255, 255, .4);
            border-radius: 3px;
        }

        .lg-form-mini-meta {
            font: 500 11px var(--sd-font-mono);
            color: var(--sd-muted);
            letter-spacing: 0.08em;
        }

        .lg-form {
            width: 100%;
            max-width: 380px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .lg-eyebrow {
            font: 700 10.5px var(--sd-font-mono);
            letter-spacing: 0.2em;
            color: var(--sd-primary);
            text-transform: uppercase;
        }

        .lg-title {
            font: 400 38px var(--sd-font-display);
            letter-spacing: 0.02em;
            line-height: 1;
            text-transform: uppercase;
            margin: 6px 0 4px;
        }

        /* Subrayado rojo corto bajo el título */
        .lg-title::after {
            content: '';
            display: block;
            width: 32px;
            height: 3px;
            background: #dc2626;
            border-radius: 2px;
            margin-top: 10px;
        }

        .lg-subtitle {
            font-size: 13.5px;
            color: var(--sd-muted);
            line-height: 1.5;
        }

        .lg-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .lg-label {
            font: 700 10.5px var(--sd-font-ui);
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--sd-muted);
            display: flex;
            justify-content: space-between;
            align-items: baseline;
        }

        .lg-input-wrap {
            position: relative;
            display: flex;
            align-items: center;
            background: var(--sd-panel);
            border: 1px solid var(--sd-line);
            border-radius: 8px;
            padding: 0 12px;
            transition: border-color .15s, box-shadow .15s;
        }

        .lg-input-wrap:focus-within {
            border-color: var(--sd-primary);
            box-shadow: 0 0 0 3px color-mix(in srgb, var(--sd-primary) 18%, transparent);
        }

        .lg-input-wrap>svg {
            flex: 0 0 16px;
            color: var(--sd-muted);
        }

        .lg-input-wrap input {
            flex: 1;
            min-width: 0;
            padding: 11px 10px;
            background: transparent;
            border: 0;
            outline: 0;
            font: 500 14px var(--sd-font-ui);
            color: var(--sd-fg);
        }

        .lg-input-wrap input::placeholder {
            color: var(--sd-muted);
        }

        .lg-eye {
            appearance: none;
            border: 0;
            background: transparent;
            color: var(--sd-muted);
            cursor: pointer;
            padding: 4px;
            display: grid;
            place-items: center;
        }

        .lg-eye:hover {
            color: var(--sd-fg);
        }

        .lg-checkbox-row {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: -2px;
            cursor: pointer;
            user-select: none;
        }

        .lg-checkbox {
            appearance: none;
            width: 16px;
            height: 16px;
            flex-shrink: 0;
            border: 1.5px solid var(--sd-line);
            border-radius: 4px;
            background: var(--sd-panel);
            cursor: pointer;
            display: grid;
            place-items: center;
            transition: background .15s, border-color .15s;
        }

        .lg-checkbox:checked {
            background: var(--sd-primary);
            border-color: var(--sd-primary);
        }

        .lg-checkbox:checked::after {
            content: '';
            width: 4px;
            height: 8px;
            border: solid #fff;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg) translate(-1px, -1px);
        }

        .lg-checkbox-label {
            font: 500 13px var(--sd-font-ui);
            color: var(--sd-fg);
        }

        .lg-submit {
            margin-top: 8px;
            appearance: none;
            border: 0;
            cursor: pointer;
            background: #8d3039;
            color: #fff;
            padding: 14px 16px;
            border-radius: 8px;
            font: 700 13px var(--sd-font-ui);
            letter-spacing: 0.12em;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: filter .15s, transform .04s;
        }

        .lg-submit:hover {
            filter: brightness(1.08);
        }

        .lg-submit:active {
            transform: translateY(1px);
        }

        .lg-submit.is-loading {
            pointer-events: none;
            opacity: .8;
        }

        .lg-submit-inner {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .lg-submit-arrow {
            font-size: 16px;
            line-height: 0;
        }

        .lg-spinner {
            width: 14px;
            height: 14px;
            border-radius: 50%;
            flex-shrink: 0;
            border: 2px solid rgba(255, 255, 255, .35);
            border-top-color: #fff;
            animation: lg-spin .7s linear infinite;
        }

        @keyframes lg-spin {
            to {
                transform: rotate(360deg);
            }
        }

        .lg-error {
            background: var(--sd-danger-bg);
            border: 1px solid var(--sd-danger-line);
            border-left: 3px solid var(--sd-danger-fg);
            color: var(--sd-danger-fg);
            padding: 10px 12px;
            border-radius: 6px;
            font: 500 12.5px var(--sd-font-ui);
            line-height: 1.4;
            display: flex;
            align-items: start;
            gap: 8px;
        }

        .lg-form-foot {
            margin-top: auto;
            padding-top: 36px;
            font: 500 11px var(--sd-font-mono);
            color: var(--sd-muted);
            letter-spacing: 0.08em;
        }
    </style>
</head>

<body>
    {{ $slot }}
    @livewireScripts
</body>

</html>