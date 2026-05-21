<div>

{{-- ─── TOPBAR ─── --}}
@php
    $globalCargado   = $jugadores->flatMap->cargos->sum('monto');
    $globalPagado    = $jugadores->flatMap->cargos->sum('pagos_sum_monto');
    $globalPendiente = max(0, $globalCargado - $globalPagado);
@endphp

<div class="sd-top">
    <div class="sd-top-l">
        <h1 class="sd-h1">Estado de cuenta</h1>
    </div>
    <div class="sd-top-r">
        @if($globalPendiente > 0)
            <div style="display:flex;align-items:center;gap:7px;background:var(--sd-danger-bg);border:1px solid var(--sd-danger-line);border-radius:8px;padding:7px 13px">
                <span style="width:6px;height:6px;border-radius:50%;background:var(--sd-status-lost);flex-shrink:0"></span>
                <span style="font-size:12px;font-weight:600;color:var(--sd-danger-fg)">Pendiente · ${{ number_format($globalPendiente, 0) }}</span>
            </div>
        @else
            <div style="display:flex;align-items:center;gap:7px;background:var(--sd-panel);border:1px solid var(--sd-line);border-radius:8px;padding:7px 13px">
                <span style="width:6px;height:6px;border-radius:50%;background:var(--sd-status-won);flex-shrink:0"></span>
                <span style="font-size:12px;font-weight:600;color:var(--sd-fg)">Al corriente</span>
            </div>
        @endif
    </div>
</div>

{{-- ─── CONTENT ─── --}}
<div style="padding:18px 24px 40px;display:flex;flex-direction:column;gap:14px">

    @forelse($jugadores as $jugador)
    @php
        $totalCargado   = $jugador->cargos->sum('monto');
        $totalPagado    = $jugador->cargos->sum('pagos_sum_monto');
        $totalPendiente = max(0, $totalCargado - $totalPagado);
    @endphp

    {{-- Encabezado jugador (solo tutor con múltiples) --}}
    @if(auth()->user()->isTutor())
    <div style="display:flex;align-items:center;gap:12px;{{ !$loop->first ? 'margin-top:12px' : '' }}">
        @if($jugador->foto)
            <img src="{{ Storage::url($jugador->foto) }}"
                 style="width:32px;height:32px;min-width:32px;border-radius:50%;object-fit:cover;flex-shrink:0">
        @else
            <div style="width:32px;height:32px;min-width:32px;border-radius:50%;background:var(--sd-primary);display:grid;place-items:center;font:700 12px var(--sd-font-ui);color:#fff;flex-shrink:0">
                {{ strtoupper(substr($jugador->nombre, 0, 1)) }}
            </div>
        @endif
        <span style="font:700 14px var(--sd-font-display);letter-spacing:.04em;text-transform:uppercase;color:var(--sd-fg)">
            {{ $jugador->nombre }}
        </span>
        <span style="font-size:11px;color:var(--sd-muted)">
            {{ $jugador->temporadaActual?->categoria?->nombre ?? 'Sin categoría' }}
        </span>
    </div>
    @endif

    {{-- ─── KPIs de este jugador ─── --}}
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px">

        <div class="sd-kpi">
            <div class="sd-kpi-side"></div>
            <div class="sd-kpi-label">Total cargado</div>
            <div class="sd-kpi-value" style="font-size:26px">${{ number_format($totalCargado, 0) }}</div>
            <div class="sd-kpi-meta">{{ $jugador->cargos->count() }} cargo(s)</div>
        </div>

        <div class="sd-kpi">
            <div class="sd-kpi-side" style="background:var(--sd-status-won);opacity:1"></div>
            <div class="sd-kpi-label">Total pagado</div>
            <div class="sd-kpi-value" style="font-size:26px;color:#4ade80">${{ number_format($totalPagado, 0) }}</div>
            <div class="sd-kpi-meta">pagos registrados</div>
        </div>

        <div class="sd-kpi">
            <div class="sd-kpi-side" style="background:{{ $totalPendiente > 0 ? 'var(--sd-status-lost)' : 'var(--sd-status-won)' }};opacity:1"></div>
            <div class="sd-kpi-label">Saldo pendiente</div>
            <div class="sd-kpi-value" style="font-size:26px;color:{{ $totalPendiente > 0 ? '#f87171' : '#4ade80' }}">${{ number_format($totalPendiente, 0) }}</div>
            <div class="sd-kpi-meta">{{ $totalPendiente > 0 ? 'por liquidar' : 'al corriente' }}</div>
        </div>

    </div>

    {{-- ─── CARGOS ─── --}}
    @forelse($jugador->cargos as $cargo)
    @php
        $pagado = (float)($cargo->pagos_sum_monto ?? 0);
        $saldo  = max(0, (float)$cargo->monto - $pagado);
        $est    = $saldo < 0.01 ? 'paid' : ($pagado > 0 ? 'partial' : 'due');
        $vencido = $cargo->fecha_vencimiento && $cargo->fecha_vencimiento->isPast() && $est !== 'paid';
    @endphp

    <div class="{{ $vencido ? 'sd-card sd-overdue-card' : 'sd-card' }}">

        {{-- Cabecera del cargo --}}
        <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:16px;padding-bottom:12px;border-bottom:1px solid var(--sd-line);margin-bottom:12px">
            <div style="min-width:0">
                <div style="font:600 13.5px var(--sd-font-ui);color:var(--sd-fg)">
                    {{ $cargo->conceptoPago->nombre ?? '—' }}
                </div>
                @if($cargo->cargoGrupo)
                    <div style="font-size:11px;color:var(--sd-muted);margin-top:2px">{{ $cargo->cargoGrupo->nombre }}</div>
                @elseif($cargo->descripcion)
                    <div style="font-size:11px;color:var(--sd-muted);margin-top:2px">{{ $cargo->descripcion }}</div>
                @endif
                @if($cargo->fecha_vencimiento)
                    <div style="font:500 10.5px var(--sd-font-mono);margin-top:4px;color:{{ $vencido ? 'var(--sd-danger-fg)' : 'var(--sd-muted)' }}">
                        Vence: {{ $cargo->fecha_vencimiento->format('d/m/Y') }}
                        @if($vencido) · <span style="font-weight:700">VENCIDO</span> @endif
                    </div>
                @endif
            </div>
            <div style="text-align:right;flex-shrink:0">
                <div style="font:700 16px var(--sd-font-mono);color:var(--sd-fg);font-variant-numeric:tabular-nums">
                    ${{ number_format($cargo->monto, 2) }}
                </div>
                <span class="sd-badge sd-badge--{{ $est }}" style="margin-top:4px;display:inline-block">
                    {{ match($est) { 'paid' => 'Pagado', 'partial' => 'Parcial', default => 'Pendiente' } }}
                </span>
            </div>
        </div>

        {{-- Pagos registrados --}}
        @if($cargo->pagos->isNotEmpty())
            @foreach($cargo->pagos as $pago)
            <div class="sd-pay" style="padding:7px 0">
                <div>
                    <div class="sd-pay-name" style="font-weight:500">
                        {{ $pago->fecha->format('d/m/Y') }}
                        @if($pago->metodo) · {{ ucfirst($pago->metodo) }} @endif
                    </div>
                    @if($pago->referencia)
                        <div class="sd-pay-sub">Ref: {{ $pago->referencia }}</div>
                    @endif
                </div>
                <div style="text-align:right">
                    <div style="font:700 13px var(--sd-font-mono);color:#4ade80;font-variant-numeric:tabular-nums">
                        +${{ number_format($pago->monto, 2) }}
                    </div>
                </div>
            </div>
            @endforeach

            {{-- Saldo si es parcial --}}
            @if($saldo > 0.01)
            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:8px;padding:8px 12px;border-radius:8px;background:color-mix(in srgb,var(--sd-status-draw) 12%,var(--sd-panel))">
                <span style="font:600 11.5px var(--sd-font-ui);color:var(--sd-muted)">Saldo pendiente</span>
                <span style="font:700 13px var(--sd-font-mono);color:#fbbf24;font-variant-numeric:tabular-nums">${{ number_format($saldo, 2) }}</span>
            </div>
            @endif

        @else
            <p style="font-size:12px;color:var(--sd-muted);padding:4px 0">Sin pagos registrados aún.</p>
        @endif

    </div>
    @empty
        <div class="sd-card" style="grid-column:1/-1;padding:32px;text-align:center">
            <p style="font-size:12px;color:var(--sd-muted)">Sin cargos registrados.</p>
        </div>
    @endforelse

    @empty
    <div class="sd-card" style="grid-column:1/-1;padding:48px;text-align:center">
        <p style="font-size:12px;color:var(--sd-muted)">No hay información disponible.</p>
    </div>
    @endforelse

</div>{{-- sd-content --}}
</div>{{-- flex wrapper --}}
