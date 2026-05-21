<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pago próximo a vencer – {{ $nombreEquipo }}</title>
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
        <p style="margin:0 0 5px; font-size:10px; font-weight:700; letter-spacing:.14em; text-transform:uppercase; color:rgba(255,255,255,.55)">Recordatorio de pago</p>
        <h1 style="margin:0; font-size:22px; font-weight:800; color:#fff; letter-spacing:-.3px">{{ $nombreEquipo }}</h1>
    </div>

    {{-- Warning alert --}}
    <div style="margin:24px 32px 0; background:#fffbeb; border:1px solid #fde68a; border-radius:10px; padding:14px 18px; display:flex; align-items:flex-start; gap:12px">
        <span style="font-size:22px; flex-shrink:0; line-height:1.3">⚠️</span>
        <div>
            <p style="margin:0 0 3px; font-size:14px; font-weight:700; color:#78350f">¡Faltan 7 días para el vencimiento!</p>
            <p style="margin:0; font-size:13px; color:#92400e; line-height:1.5">
                Recuerde que los siguientes cargos vencen el
                <strong>{{ $cargos->first()->fecha_vencimiento->format('d/m/Y') }}</strong>.
            </p>
        </div>
    </div>

    {{-- Body --}}
    <div style="padding:20px 32px 28px">

        <p style="margin:0 0 5px; font-size:15px; font-weight:600; color:#0c0c0d">
            Estimado/a <strong>{{ $tutor->nombre }}</strong>,
        </p>
        <p style="margin:0 0 20px; font-size:13.5px; color:#6b6963; line-height:1.6">
            Le informamos que los siguientes cargos están próximos a vencer:
        </p>

        @php $totalPendiente = 0; @endphp

        @foreach($cargos as $cargo)
        @php $saldo = $cargo->saldoPendiente(); $totalPendiente += $saldo; @endphp
        <div style="border:1px solid #e6e3da; border-radius:10px; overflow:hidden; margin-bottom:12px">

            <div style="background:#f8f6f0; padding:12px 16px; border-bottom:1px solid #e6e3da">
                <p style="margin:0 0 2px; font-size:13px; font-weight:700; color:#0c0c0d">{{ $cargo->jugador->nombre ?? '—' }}</p>
                <p style="margin:0; font-size:12px; color:#9a9490">{{ $cargo->conceptoPago->nombre ?? '—' }}</p>
            </div>

            <div style="display:flex; justify-content:space-between; align-items:center; padding:13px 16px">
                <div>
                    <p style="margin:0 0 2px; font-size:11px; color:#9a9490; text-transform:uppercase; letter-spacing:.08em; font-weight:700">Vence el</p>
                    <p style="margin:0; font-size:13px; font-weight:700; color:#dc2626">{{ $cargo->fecha_vencimiento->format('d/m/Y') }}</p>
                </div>
                <div style="text-align:right">
                    <p style="margin:0 0 2px; font-size:11px; color:#9a9490; text-transform:uppercase; letter-spacing:.08em; font-weight:700">Saldo pendiente</p>
                    <p style="margin:0; font-size:18px; font-weight:800; color:{{ $colorPrimario }}">${{ number_format($saldo, 2) }}</p>
                </div>
            </div>

        </div>
        @endforeach

        @if($cargos->count() > 1)
        <div style="background:#f8f6f0; border:1px solid #e6e3da; border-radius:10px; padding:14px 18px; display:flex; justify-content:space-between; align-items:center; margin-top:16px">
            <span style="font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:.08em; color:#9a9490">Total a pagar</span>
            <span style="font-size:20px; font-weight:800; color:#16a34a">${{ number_format($totalPendiente, 2) }}</span>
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
