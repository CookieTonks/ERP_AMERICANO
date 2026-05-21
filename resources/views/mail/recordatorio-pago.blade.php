<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recordatorio de pago – {{ $nombreEquipo }}</title>
    <style>
        body { margin:0; padding:0; background:#f0ede6; font-family:'Segoe UI',system-ui,-apple-system,'Helvetica Neue',Arial,sans-serif; -webkit-font-smoothing:antialiased; }
        .wrap { max-width:600px; margin:32px auto; background:#ffffff; border-radius:14px; overflow:hidden; box-shadow:0 4px 24px rgba(0,0,0,.10); }
        table { width:100%; border-collapse:collapse; }
        @media (max-width:640px) { .wrap { margin:0; border-radius:0; } }
    </style>
</head>
<body>
<div class="wrap">

    {{-- Header --}}
    <div style="background:{{ $colorPrimario }}; padding:28px 32px">
        <p style="margin:0 0 5px; font-size:10px; font-weight:700; letter-spacing:.14em; text-transform:uppercase; color:rgba(255,255,255,.55)">Recordatorio de pago</p>
        <h1 style="margin:0; font-size:22px; font-weight:800; color:#fff; letter-spacing:-.3px; line-height:1.2">{{ $nombreEquipo }}</h1>
    </div>

    {{-- Body --}}
    <div style="padding:28px 32px">
        <p style="margin:0 0 5px; font-size:15px; font-weight:600; color:#0c0c0d">
            Estimado/a <strong>{{ $tutor->nombre }}</strong>,
        </p>
        <p style="margin:0 0 24px; font-size:13.5px; color:#6b6963; line-height:1.6">
            Le informamos que los siguientes jugadores a su cargo tienen saldos pendientes de pago:
        </p>

        @foreach($jugadores as $jugador)
        <div style="margin-bottom:20px; border:1px solid #e6e3da; border-radius:10px; overflow:hidden">

            <div style="background:#f8f6f0; padding:11px 16px; border-bottom:1px solid #e6e3da">
                <span style="font-size:13px; font-weight:700; color:#0c0c0d">🏈 {{ $jugador['nombre'] }}</span>
            </div>

            <table>
                <thead>
                    <tr>
                        <th style="padding:9px 16px; text-align:left; font-size:10px; font-weight:700; letter-spacing:.1em; text-transform:uppercase; color:#9a9490; background:#faf9f6; border-bottom:1px solid #e6e3da">Concepto</th>
                        <th style="padding:9px 16px; text-align:left; font-size:10px; font-weight:700; letter-spacing:.1em; text-transform:uppercase; color:#9a9490; background:#faf9f6; border-bottom:1px solid #e6e3da">Vencimiento</th>
                        <th style="padding:9px 16px; text-align:right; font-size:10px; font-weight:700; letter-spacing:.1em; text-transform:uppercase; color:#9a9490; background:#faf9f6; border-bottom:1px solid #e6e3da">Saldo</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($jugador['cargos_pendientes'] as $cargo)
                    <tr>
                        <td style="padding:11px 16px; font-size:13px; color:#0c0c0d; border-bottom:1px solid #f0ede6">
                            {{ $cargo->conceptoPago->nombre ?? '—' }}
                        </td>
                        <td style="padding:11px 16px; font-size:12px; color:#6b6963; border-bottom:1px solid #f0ede6">
                            @if($cargo->fecha_vencimiento)
                                @if($cargo->fecha_vencimiento->isPast())
                                    <span style="display:inline-block; background:#fee2e2; color:#dc2626; border-radius:999px; padding:2px 9px; font-size:11px; font-weight:700; white-space:nowrap">
                                        Vencido {{ $cargo->fecha_vencimiento->format('d/m/Y') }}
                                    </span>
                                @else
                                    {{ $cargo->fecha_vencimiento->format('d/m/Y') }}
                                @endif
                            @else
                                —
                            @endif
                        </td>
                        <td style="padding:11px 16px; font-size:13px; font-weight:700; color:#ca8a04; text-align:right; border-bottom:1px solid #f0ede6">
                            ${{ number_format(max(0, (float)$cargo->monto - (float)($cargo->pagos_sum_monto ?? 0)), 2) }}
                        </td>
                    </tr>
                    @endforeach
                    <tr>
                        <td colspan="2" style="padding:12px 16px; font-size:11px; font-weight:700; letter-spacing:.06em; text-transform:uppercase; color:#9a9490; background:#f8f6f0">Total pendiente</td>
                        <td style="padding:12px 16px; font-size:15px; font-weight:800; color:#ca8a04; text-align:right; background:#f8f6f0">
                            ${{ number_format($jugador['cargos_pendientes']->sum(fn($c) => max(0, (float)$c->monto - (float)($c->pagos_sum_monto ?? 0))), 2) }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        @endforeach

        <p style="margin:16px 0 0; font-size:12.5px; color:#9a9490; line-height:1.6">
            Si ya realizó algún pago recientemente, por favor ignore este mensaje o comuníquese con nosotros para aclarar su estado de cuenta.
        </p>
    </div>

    {{-- Footer --}}
    <div style="background:#f0ede6; padding:14px 32px; border-top:1px solid #e6e3da">
        <p style="margin:0; font-size:11px; color:#9a9490; text-align:center; line-height:1.6">
            Este mensaje fue generado automáticamente por el sistema de <strong>{{ $nombreEquipo }}</strong>.<br>Por favor no responda a este correo.
        </p>
    </div>

</div>
</body>
</html>
