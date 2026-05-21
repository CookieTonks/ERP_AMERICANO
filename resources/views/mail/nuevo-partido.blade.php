<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo partido! – {{ $nombreEquipo }}</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #f0ede6;
            font-family: 'Segoe UI', system-ui, -apple-system, 'Helvetica Neue', Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        .wrap {
            max-width: 560px;
            margin: 32px auto;
            background: #ffffff;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 24px rgba(0, 0, 0, .10);
        }

        @media (max-width:600px) {
            .wrap {
                margin: 0;
                border-radius: 0;
            }
        }
    </style>
</head>

<body>
    <div class="wrap">

        {{-- Header --}}
        <div style="background:{{ $colorPrimario }}; padding:28px 32px">
            <p
                style="margin:0 0 5px; font-size:10px; font-weight:700; letter-spacing:.14em; text-transform:uppercase; color:rgba(255,255,255,.55)">
                Nuevo partido programado</p>
            <h1 style="margin:0; font-size:22px; font-weight:800; color:#fff; letter-spacing:-.3px">{{ $nombreEquipo }}
            </h1>
        </div>

        {{-- Body --}}
        <div style="padding:28px 32px">

            {{-- Badge + intro --}}
            <div style="margin-bottom:20px">
                <span
                    style="display:inline-block; background:{{ $colorPrimario }}; color:#fff; font-size:10px; font-weight:700; letter-spacing:.12em; text-transform:uppercase; padding:4px 12px; border-radius:999px; margin-bottom:14px">Nuevo
                    partido</span>
                @if($partido->torneo->categoria->nombre ?? false)
                    <p
                        style="margin:0 0 6px; font-size:11px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:#9a9490">
                        {{ $partido->torneo->categoria->nombre }}</p>
                @endif
                <p style="margin:0; font-size:14px; color:#6b6963; line-height:1.6">
                    Se ha programado un nuevo partido. Toma nota de los detalles:
                </p>
            </div>

            {{-- Partido card --}}
            <div style="border:1px solid #e6e3da; border-radius:10px; overflow:hidden; margin-bottom:20px">

                <div style="background:#f8f6f0; padding:14px 16px; border-bottom:1px solid #e6e3da">
                    <p
                        style="margin:0 0 2px; font-size:10px; font-weight:700; letter-spacing:.1em; text-transform:uppercase; color:#9a9490">
                        Rival</p>
                    <p style="margin:0; font-size:18px; font-weight:800; color:#0c0c0d; letter-spacing:-.3px">vs
                        {{ $partido->rival }}</p>
                </div>

                <table width="100%" cellpadding="0" cellspacing="0">
                    @if($partido->torneo->nombre ?? false)
                        <tr>
                            <td
                                style="padding:11px 16px; font-size:12px; color:#9a9490; white-space:nowrap; vertical-align:middle; border-bottom:1px solid #f0ede6">
                                Torneo</td>
                            <td
                                style="padding:11px 16px; font-size:13px; font-weight:600; color:#0c0c0d; text-align:right; vertical-align:middle; border-bottom:1px solid #f0ede6">
                                🏆 {{ $partido->torneo->nombre }}</td>
                        </tr>
                    @endif
                    <tr>
                        <td
                            style="padding:11px 16px; font-size:12px; color:#9a9490; white-space:nowrap; vertical-align:middle; border-bottom:1px solid #f0ede6">
                            Fecha</td>
                        <td
                            style="padding:11px 16px; font-size:13px; font-weight:600; color:#0c0c0d; text-align:right; vertical-align:middle; border-bottom:1px solid #f0ede6">
                            📅 {{ $partido->fecha->translatedFormat('l d \d\e F \d\e Y') }}
                            @if($partido->hora) · {{ substr($partido->hora, 0, 5) }} hrs @endif
                        </td>
                    </tr>
                    @if($partido->lugar)
                        <tr>
                            <td
                                style="padding:11px 16px; font-size:12px; color:#9a9490; white-space:nowrap; vertical-align:middle">
                                Sede</td>
                            <td
                                style="padding:11px 16px; font-size:13px; font-weight:600; color:#0c0c0d; text-align:right; vertical-align:middle">
                                📍 {{ $partido->lugar }}</td>
                        </tr>
                    @endif
                </table>

            </div>

            <p style="margin:0; font-size:13px; color:#9a9490; line-height:1.6">
                Si tienes alguna duda, comunícate con el equipo administrativo.
            </p>

        </div>

        {{-- Footer --}}
        <div style="background:#f0ede6; padding:14px 32px; border-top:1px solid #e6e3da">
            <p style="margin:0; font-size:11px; color:#9a9490; text-align:center; line-height:1.6">
                Este mensaje fue enviado automáticamente por el sistema de <strong>{{ $nombreEquipo }}</strong>.<br>No
                respondas a este correo.
            </p>
        </div>

    </div>
</body>

</html>