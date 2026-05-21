<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Partido actualizado – {{ $nombreEquipo }}</title>
    <style>
        body { margin:0; padding:0; background:#f0ede6; font-family:'Segoe UI',system-ui,-apple-system,'Helvetica Neue',Arial,sans-serif; -webkit-font-smoothing:antialiased; }
        .wrap { max-width:580px; margin:32px auto; background:#ffffff; border-radius:14px; overflow:hidden; box-shadow:0 4px 24px rgba(0,0,0,.10); }
        table { width:100%; border-collapse:collapse; }
        @media (max-width:600px) { .wrap { margin:0; border-radius:0; } }
    </style>
</head>
<body>
<div class="wrap">

    {{-- Header --}}
    <div style="background:{{ $colorPrimario }}; padding:28px 32px">
        <p style="margin:0 0 5px; font-size:10px; font-weight:700; letter-spacing:.14em; text-transform:uppercase; color:rgba(255,255,255,.55)">Actualización de partido</p>
        <h1 style="margin:0; font-size:22px; font-weight:800; color:#fff; letter-spacing:-.3px">{{ $nombreEquipo }}</h1>
    </div>

    {{-- Body --}}
    <div style="padding:28px 32px">

        <p style="margin:0 0 20px; font-size:14px; color:#6b6963; line-height:1.6">
            Se realizaron cambios en el siguiente partido:
        </p>

        {{-- Partido card --}}
        <div style="border:1px solid #e6e3da; border-radius:10px; overflow:hidden; margin-bottom:24px">

            <div style="background:#f8f6f0; padding:14px 16px; border-bottom:1px solid #e6e3da; border-left:4px solid {{ $colorPrimario }}">
                <p style="margin:0 0 2px; font-size:16px; font-weight:800; color:#0c0c0d; letter-spacing:-.2px">vs {{ $partido->rival }}</p>
                @if($partido->torneo->nombre ?? false)
                    <p style="margin:3px 0 0; font-size:12px; color:#9a9490">🏆 {{ $partido->torneo->nombre }}</p>
                @endif
            </div>

            <table width="100%" cellpadding="0" cellspacing="0">
                <tr>
                    <td style="padding:11px 16px; font-size:12px; color:#9a9490; white-space:nowrap; vertical-align:middle; border-bottom:1px solid #f0ede6">Fecha</td>
                    <td style="padding:11px 16px; font-size:13px; font-weight:600; color:#0c0c0d; text-align:right; vertical-align:middle; border-bottom:1px solid #f0ede6">
                        📅 {{ $partido->fecha->translatedFormat('l d \d\e F \d\e Y') }}
                        @if($partido->hora) · {{ substr($partido->hora, 0, 5) }} hrs @endif
                    </td>
                </tr>
                @if($partido->lugar)
                <tr>
                    <td style="padding:11px 16px; font-size:12px; color:#9a9490; white-space:nowrap; vertical-align:middle">Sede</td>
                    <td style="padding:11px 16px; font-size:13px; font-weight:600; color:#0c0c0d; text-align:right; vertical-align:middle">📍 {{ $partido->lugar }}</td>
                </tr>
                @endif
            </table>

        </div>

        {{-- Changes table --}}
        @if(!empty($cambios))
        <p style="margin:0 0 10px; font-size:12px; font-weight:700; letter-spacing:.1em; text-transform:uppercase; color:#9a9490">Cambios realizados</p>
        <div style="border:1px solid #e6e3da; border-radius:10px; overflow:hidden">
            <table>
                <thead>
                    <tr>
                        <th style="padding:9px 14px; text-align:left; font-size:10px; font-weight:700; letter-spacing:.1em; text-transform:uppercase; color:#9a9490; background:#f8f6f0; border-bottom:1px solid #e6e3da">Campo</th>
                        <th style="padding:9px 14px; text-align:left; font-size:10px; font-weight:700; letter-spacing:.1em; text-transform:uppercase; color:#9a9490; background:#f8f6f0; border-bottom:1px solid #e6e3da">Antes</th>
                        <th style="padding:9px 14px; text-align:left; font-size:10px; font-weight:700; letter-spacing:.1em; text-transform:uppercase; color:#9a9490; background:#f8f6f0; border-bottom:1px solid #e6e3da">Ahora</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cambios as $c)
                    <tr>
                        <td style="padding:11px 14px; font-size:13px; color:#6b6963; border-bottom:1px solid #f0ede6">{{ $c['campo'] }}</td>
                        <td style="padding:11px 14px; font-size:13px; color:#dc2626; text-decoration:line-through; border-bottom:1px solid #f0ede6">{{ $c['antes'] }}</td>
                        <td style="padding:11px 14px; font-size:13px; font-weight:700; color:#16a34a; border-bottom:1px solid #f0ede6">{{ $c['despues'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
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
