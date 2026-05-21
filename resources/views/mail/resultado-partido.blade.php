<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado del partido – {{ $nombreEquipo }}</title>
    @php
        $cfg = match ($partido->resultado) {
            'ganado'  => ['emoji' => '🏆', 'titulo' => '¡VICTORIA!',  'color' => '#16a34a', 'bg' => '#f0fdf4', 'border' => '#bbf7d0'],
            'perdido' => ['emoji' => '💪', 'titulo' => 'DERROTA',     'color' => '#dc2626', 'bg' => '#fef2f2', 'border' => '#fecaca'],
            'empate'  => ['emoji' => '🤝', 'titulo' => 'EMPATE',      'color' => '#ca8a04', 'bg' => '#fffbeb', 'border' => '#fde68a'],
            default   => ['emoji' => '🏈', 'titulo' => 'RESULTADO',   'color' => '#6b6963', 'bg' => '#f8f6f0', 'border' => '#e6e3da'],
        };
    @endphp
    <style>
        body { margin:0; padding:0; background:#f0ede6; font-family:'Segoe UI',system-ui,-apple-system,'Helvetica Neue',Arial,sans-serif; -webkit-font-smoothing:antialiased; }
        .wrap { max-width:560px; margin:32px auto; background:#ffffff; border-radius:14px; overflow:hidden; box-shadow:0 4px 24px rgba(0,0,0,.10); }
        @media (max-width:600px) { .wrap { margin:0; border-radius:0; } }
    </style>
</head>
<body>
<div class="wrap">

    {{-- Header --}}
    <div style="background:{{ $colorPrimario }}; padding:28px 32px">
        <p style="margin:0 0 5px; font-size:10px; font-weight:700; letter-spacing:.14em; text-transform:uppercase; color:rgba(255,255,255,.55)">Resultado del partido</p>
        <h1 style="margin:0; font-size:22px; font-weight:800; color:#fff; letter-spacing:-.3px">{{ $nombreEquipo }}</h1>
    </div>

    {{-- Result hero --}}
    <div style="padding:32px 32px 24px; text-align:center; border-bottom:1px solid #e6e3da">
        <p style="margin:0 0 10px; font-size:56px; line-height:1">{{ $cfg['emoji'] }}</p>
        <p style="margin:0 0 6px; font-size:32px; font-weight:900; letter-spacing:1.5px; color:{{ $cfg['color'] }}">{{ $cfg['titulo'] }}</p>
        <p style="margin:0; font-size:14px; color:#6b6963">vs <strong style="color:#0c0c0d">{{ $partido->rival }}</strong></p>
    </div>

    {{-- Details --}}
    <div style="padding:24px 32px">
        <div style="border:1px solid #e6e3da; border-radius:10px; overflow:hidden; margin-bottom:20px">

            <table width="100%" cellpadding="0" cellspacing="0">
                @if($partido->torneo->nombre ?? false)
                <tr>
                    <td style="padding:11px 16px; font-size:12px; color:#9a9490; white-space:nowrap; vertical-align:middle; border-bottom:1px solid #f0ede6">Torneo</td>
                    <td style="padding:11px 16px; font-size:13px; font-weight:600; color:#0c0c0d; text-align:right; vertical-align:middle; border-bottom:1px solid #f0ede6">{{ $partido->torneo->nombre }}</td>
                </tr>
                @endif
                <tr>
                    <td style="padding:11px 16px; font-size:12px; color:#9a9490; white-space:nowrap; vertical-align:middle; border-bottom:1px solid #f0ede6">Fecha</td>
                    <td style="padding:11px 16px; font-size:13px; font-weight:600; color:#0c0c0d; text-align:right; vertical-align:middle; border-bottom:1px solid #f0ede6">{{ $partido->fecha->translatedFormat('l d \d\e F \d\e Y') }}</td>
                </tr>
                @if($partido->lugar)
                <tr>
                    <td style="padding:11px 16px; font-size:12px; color:#9a9490; white-space:nowrap; vertical-align:middle">Sede</td>
                    <td style="padding:11px 16px; font-size:13px; font-weight:600; color:#0c0c0d; text-align:right; vertical-align:middle">{{ $partido->lugar }}</td>
                </tr>
                @endif
            </table>

        </div>

        {{-- Score / resultado callout --}}
        <div style="background:{{ $cfg['bg'] }}; border:1px solid {{ $cfg['border'] }}; border-radius:10px; padding:14px 18px; text-align:center">
            @if(($partido->puntos_favor ?? null) !== null)
                <p style="margin:0; font-size:28px; font-weight:800; color:{{ $cfg['color'] }}; letter-spacing:-.5px">
                    {{ $partido->puntos_favor }} – {{ $partido->puntos_contra }}
                </p>
            @else
                <p style="margin:0; font-size:14px; font-weight:600; color:{{ $cfg['color'] }}">{{ $cfg['titulo'] }}</p>
            @endif
        </div>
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
