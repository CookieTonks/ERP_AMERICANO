<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comprobante de pago – {{ $nombreEquipo }}</title>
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
        <p style="margin:0 0 5px; font-size:10px; font-weight:700; letter-spacing:.14em; text-transform:uppercase; color:rgba(255,255,255,.55)">Comprobante de pago</p>
        <h1 style="margin:0; font-size:22px; font-weight:800; color:#fff; letter-spacing:-.3px; line-height:1.2">{{ $nombreEquipo }}</h1>
    </div>

    {{-- Amount hero --}}
    <div style="padding:32px 32px 24px; text-align:center; border-bottom:1px solid #e6e3da">
        <p style="margin:0 0 10px; font-size:40px">✅</p>
        <p style="margin:0 0 4px; font-size:36px; font-weight:800; color:{{ $colorPrimario }}; letter-spacing:-.5px; line-height:1">
            ${{ number_format($pago->monto, 2) }}
        </p>
        <p style="margin:0; font-size:12px; color:#9a9490; letter-spacing:.04em">
            Pago registrado el {{ $pago->fecha->format('d \d\e F \d\e Y') }}
        </p>
    </div>

    {{-- Details --}}
    <div style="padding:24px 32px">

        <div style="border:1px solid #e6e3da; border-radius:10px; overflow:hidden; margin-bottom:20px">

            <div style="display:flex; justify-content:space-between; padding:11px 16px; border-bottom:1px solid #f0ede6">
                <span style="font-size:12px; color:#9a9490">Jugador</span>
                <span style="font-size:13px; font-weight:600; color:#0c0c0d">{{ $pago->cargo->jugador->nombre ?? '—' }}</span>
            </div>

            <div style="display:flex; justify-content:space-between; padding:11px 16px; border-bottom:1px solid #f0ede6">
                <span style="font-size:12px; color:#9a9490">Concepto</span>
                <span style="font-size:13px; font-weight:600; color:#0c0c0d">{{ $pago->cargo->conceptoPago->nombre ?? '—' }}</span>
            </div>

            <div style="display:flex; justify-content:space-between; padding:11px 16px; border-bottom:1px solid #f0ede6">
                <span style="font-size:12px; color:#9a9490">Fecha</span>
                <span style="font-size:13px; font-weight:600; color:#0c0c0d">{{ $pago->fecha->format('d/m/Y') }}</span>
            </div>

            @if($pago->metodo)
            <div style="display:flex; justify-content:space-between; padding:11px 16px; border-bottom:1px solid #f0ede6">
                <span style="font-size:12px; color:#9a9490">Método</span>
                <span style="font-size:13px; font-weight:600; color:#0c0c0d">{{ ucfirst($pago->metodo) }}</span>
            </div>
            @endif

            @if($pago->referencia)
            <div style="display:flex; justify-content:space-between; padding:11px 16px; border-bottom:1px solid #f0ede6">
                <span style="font-size:12px; color:#9a9490">Referencia</span>
                <span style="font-size:13px; font-weight:600; color:#0c0c0d">{{ $pago->referencia }}</span>
            </div>
            @endif

            @if($pago->recibidoPor)
            <div style="display:flex; justify-content:space-between; padding:11px 16px; border-bottom:1px solid #f0ede6">
                <span style="font-size:12px; color:#9a9490">Recibido por</span>
                <span style="font-size:13px; font-weight:600; color:#0c0c0d">{{ $pago->recibidoPor->nombre }}</span>
            </div>
            @endif

            @if($pago->notas)
            <div style="padding:11px 16px">
                <span style="font-size:12px; color:#9a9490; display:block; margin-bottom:3px">Notas</span>
                <span style="font-size:13px; color:#0c0c0d">{{ $pago->notas }}</span>
            </div>
            @endif
        </div>

        {{-- Balance summary --}}
        @php $totalCargo = (float) $pago->cargo->monto; @endphp
        <div style="background:{{ $saldoNuevo < 0.01 ? '#f0fdf4' : '#fffbeb' }}; border:1px solid {{ $saldoNuevo < 0.01 ? '#bbf7d0' : '#fde68a' }}; border-radius:10px; padding:16px 18px">

            <div style="display:flex; justify-content:space-between; margin-bottom:8px">
                <span style="font-size:12px; color:#6b6963">Total del cargo</span>
                <span style="font-size:13px; font-weight:600; color:#0c0c0d">${{ number_format($totalCargo, 2) }}</span>
            </div>

            <div style="display:flex; justify-content:space-between; margin-bottom:10px; padding-bottom:10px; border-bottom:1px dashed {{ $saldoNuevo < 0.01 ? '#bbf7d0' : '#fde68a' }}">
                <span style="font-size:12px; color:#6b6963">Este pago</span>
                <span style="font-size:13px; font-weight:600; color:#16a34a">− ${{ number_format($pago->monto, 2) }}</span>
            </div>

            <div style="display:flex; justify-content:space-between; align-items:center">
                <span style="font-size:12px; font-weight:700; color:#6b6963; text-transform:uppercase; letter-spacing:.06em">Saldo restante</span>
                <span style="font-size:16px; font-weight:800; color:{{ $saldoNuevo < 0.01 ? '#16a34a' : '#ca8a04' }}">
                    @if($saldoNuevo < 0.01)
                        ✔ Pagado
                    @else
                        ${{ number_format($saldoNuevo, 2) }}
                    @endif
                </span>
            </div>
        </div>

    </div>

    {{-- Footer --}}
    <div style="background:#f0ede6; padding:14px 32px; border-top:1px solid #e6e3da">
        <p style="margin:0; font-size:11px; color:#9a9490; text-align:center; line-height:1.6">
            Este comprobante fue generado automáticamente por <strong>{{ $nombreEquipo }}</strong>.<br>Consérvelo como referencia.
        </p>
    </div>

</div>
</body>
</html>
