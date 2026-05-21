<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>¡Partido mañana! – {{ $nombreEquipo }}</title>
    <style>
        body { margin:0; padding:0; background:#f0ede6; font-family:'Segoe UI',system-ui,-apple-system,'Helvetica Neue',Arial,sans-serif; -webkit-font-smoothing:antialiased; }
        .wrap { max-width:560px; margin:32px auto; background:#ffffff; border-radius:14px; overflow:hidden; box-shadow:0 4px 24px rgba(0,0,0,.10); }
        @media (max-width:600px) { .wrap { margin:0; border-radius:0; } }
    </style>
</head>
<body>
<div class="wrap">

    {{-- Header --}}
    <div style="background:{{ $colorPrimario }}; padding:32px 32px 28px; text-align:center">
        <p style="margin:0 0 10px; font-size:48px; line-height:1">🏈</p>
        <h1 style="margin:0 0 5px; font-size:24px; font-weight:800; color:#fff; letter-spacing:-.3px">¡Partido mañana!</h1>
        <p style="margin:0; font-size:13px; color:rgba(255,255,255,.65)">{{ $nombreEquipo }}</p>
    </div>

    {{-- VS block --}}
    <div style="padding:28px 32px 20px; text-align:center; border-bottom:1px solid #e6e3da">
        <p style="margin:0 0 2px; font-size:11px; font-weight:700; letter-spacing:.12em; text-transform:uppercase; color:#9a9490">{{ $nombreEquipo }}</p>
        <p style="margin:4px 0; font-size:11px; font-weight:700; letter-spacing:.1em; color:#c5c1b8">VS</p>
        <p style="margin:0; font-size:28px; font-weight:800; color:#0c0c0d; letter-spacing:-.4px">{{ $partido->rival }}</p>
    </div>

    {{-- Info cards --}}
    <div style="padding:20px 32px 24px">

        <div style="display:flex; gap:12px; margin-bottom:12px">
            <div style="flex:1; background:#f8f6f0; border:1px solid #e6e3da; border-radius:10px; padding:14px 16px; text-align:center">
                <p style="margin:0 0 4px; font-size:10px; font-weight:700; letter-spacing:.1em; text-transform:uppercase; color:#9a9490">Fecha</p>
                <p style="margin:0; font-size:15px; font-weight:700; color:#0c0c0d">{{ $partido->fecha->format('d/m/Y') }}</p>
                <p style="margin:2px 0 0; font-size:11px; color:#6b6963">{{ $partido->fecha->translatedFormat('l') }}</p>
            </div>
            <div style="flex:1; background:#f8f6f0; border:1px solid #e6e3da; border-radius:10px; padding:14px 16px; text-align:center">
                <p style="margin:0 0 4px; font-size:10px; font-weight:700; letter-spacing:.1em; text-transform:uppercase; color:#9a9490">Hora</p>
                @if($partido->hora)
                    <p style="margin:0; font-size:15px; font-weight:700; color:#0c0c0d">{{ substr($partido->hora, 0, 5) }}</p>
                    <p style="margin:2px 0 0; font-size:11px; color:#6b6963">hrs</p>
                @else
                    <p style="margin:0; font-size:15px; font-weight:700; color:#0c0c0d">—</p>
                    <p style="margin:2px 0 0; font-size:11px; color:#9a9490">Por confirmar</p>
                @endif
            </div>
        </div>

        @if($partido->lugar)
        <div style="background:#f8f6f0; border:1px solid #e6e3da; border-radius:10px; padding:14px 16px; text-align:center; margin-bottom:12px">
            <p style="margin:0 0 4px; font-size:10px; font-weight:700; letter-spacing:.1em; text-transform:uppercase; color:#9a9490">Sede</p>
            <p style="margin:0; font-size:14px; font-weight:600; color:#0c0c0d">📍 {{ $partido->lugar }}</p>
        </div>
        @endif

        @if($partido->torneo->nombre ?? false)
        <div style="background:#f8f6f0; border:1px solid #e6e3da; border-radius:10px; padding:12px 16px; text-align:center">
            <p style="margin:0; font-size:13px; color:#6b6963">🏆 {{ $partido->torneo->nombre }}</p>
        </div>
        @endif

    </div>

    {{-- Footer --}}
    <div style="background:#f0ede6; padding:14px 32px; border-top:1px solid #e6e3da">
        <p style="margin:0; font-size:11px; color:#9a9490; text-align:center; line-height:1.6">
            Este mensaje fue enviado automáticamente por el sistema de <strong>{{ $nombreEquipo }}</strong>.<br>No respondas a este correo.
        </p>
    </div>

</div>
</body>
</html>
