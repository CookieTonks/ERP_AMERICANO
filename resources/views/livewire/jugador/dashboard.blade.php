<div>

{{-- ─── TOPBAR ─── --}}
<div class="sd-top">
    <div class="sd-top-l">
        <h1 class="sd-h1">Dashboard</h1>
        <span class="sd-date">{{ now()->isoFormat('dddd, D [de] MMMM [de] YYYY') }}</span>
    </div>
    <div class="sd-top-r">
        @if($totalPendiente > 0)
            <a href="{{ route('jugador.estado-cuenta') }}"
               style="display:flex;align-items:center;gap:7px;background:var(--sd-danger-bg);border:1px solid var(--sd-danger-line);border-radius:8px;padding:7px 13px">
                <span style="width:6px;height:6px;border-radius:50%;background:var(--sd-status-lost);flex-shrink:0"></span>
                <span style="font-size:12px;font-weight:600;color:var(--sd-danger-fg)">Saldo pendiente · ${{ number_format($totalPendiente, 0) }}</span>
            </a>
        @else
            <div style="display:flex;align-items:center;gap:7px;background:var(--sd-panel);border:1px solid var(--sd-line);border-radius:8px;padding:7px 13px">
                <span style="width:6px;height:6px;border-radius:50%;background:var(--sd-status-won);flex-shrink:0"></span>
                <span style="font-size:12px;font-weight:600;color:var(--sd-fg)">Al corriente</span>
            </div>
        @endif
    </div>
</div>

{{-- ─── CONTENT GRID ─── --}}
@php
    $jugados = $statsPartidos['ganados'] + $statsPartidos['perdidos'] + $statsPartidos['empates'];
    $record  = $jugados > 0
        ? "{$statsPartidos['ganados']}–{$statsPartidos['perdidos']}–{$statsPartidos['empates']}"
        : '—';
@endphp

<div class="sd-content">

    {{-- ─── KPIs ─── --}}
    <div class="sd-kpis">

        <div class="sd-kpi">
            <div class="sd-kpi-side"></div>
            <div class="sd-kpi-label">Total cargado</div>
            <div class="sd-kpi-value" style="font-size:26px">${{ number_format($totalCargado, 0) }}</div>
            <div class="sd-kpi-meta">cargos totales</div>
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

        <div class="sd-kpi">
            <div class="sd-kpi-side" style="background:var(--sd-status-won);opacity:1"></div>
            <div class="sd-kpi-label">Victorias</div>
            <div class="sd-kpi-value" style="color:#4ade80">{{ $statsPartidos['ganados'] }}</div>
            <div class="sd-kpi-meta">partidos ganados</div>
        </div>

        <div class="sd-kpi">
            <div class="sd-kpi-side" style="background:var(--sd-status-lost);opacity:1"></div>
            <div class="sd-kpi-label">Derrotas</div>
            <div class="sd-kpi-value" style="color:#f87171">{{ $statsPartidos['perdidos'] }}</div>
            <div class="sd-kpi-meta">partidos perdidos</div>
        </div>

        <div class="sd-kpi">
            <div class="sd-kpi-side"></div>
            <div class="sd-kpi-label">Récord</div>
            <div class="sd-kpi-value" style="font-size:28px">{{ $record }}</div>
            <div class="sd-kpi-meta">
                @if($jugados > 0)
                    {{ $statsPartidos['pct'] }}% victorias
                    <span class="sd-kpi-delta">{{ $statsPartidos['pct'] >= 50 ? '+' : '' }}{{ $statsPartidos['pct'] }}%</span>
                @else
                    sin partidos jugados
                @endif
            </div>
        </div>

    </div>

    {{-- ─── MIS JUGADORES / MI CUENTA ─── --}}
    <div class="sd-card">
        <div class="sd-card-h">
            <div class="sd-card-title">{{ auth()->user()->isTutor() ? 'Mis jugadores' : 'Mi cuenta' }}</div>
            <a href="{{ route('jugador.estado-cuenta') }}" class="sd-card-link">Ver detalle →</a>
        </div>

        @forelse($jugadores as $j)
            @php
                $cargado = $j->cargos->sum('monto');
                $pagado  = $j->cargos->sum('pagos_sum_monto');
                $saldo   = max(0, $cargado - $pagado);
                $pct     = $cargado > 0 ? min(100, round($pagado / $cargado * 100)) : 100;
            @endphp
            <div class="sd-pay">
                <div>
                    <div class="sd-pay-name">{{ $j->nombre }}</div>
                    <div class="sd-pay-sub">
                        {{ $j->temporadaActual?->categoria?->nombre ?? 'Sin categoría' }}
                        · {{ $pct }}% pagado
                    </div>
                </div>
                <div style="text-align:right">
                    <div class="sd-pay-amt" style="{{ $saldo > 0 ? 'color:#f87171' : 'color:#4ade80' }}">
                        ${{ number_format($saldo, 0) }}
                    </div>
                    <div class="sd-pay-when">{{ $saldo > 0 ? 'pendiente' : 'al corriente' }}</div>
                </div>
            </div>
        @empty
            <div style="padding:24px 0;text-align:center">
                <p style="font-size:12px;color:var(--sd-muted)">Sin jugadores registrados</p>
            </div>
        @endforelse
    </div>

    {{-- ─── PRÓXIMOS PARTIDOS (span 2) ─── --}}
    <div class="sd-card" style="grid-column:span 2">
        <div class="sd-card-h">
            <div class="sd-card-title">Próximos partidos</div>
            <a href="{{ route('jugador.partidos') }}" class="sd-card-link">Ver todos →</a>
        </div>

        @forelse($proximos as $p)
            <div class="sd-match">
                <div>
                    <div class="sd-match-date">{{ $p->fecha->isoFormat('D MMM') }}</div>
                    <div class="sd-match-time">{{ $p->hora ? \Illuminate\Support\Carbon::parse($p->hora)->format('H:i') : '—' }}</div>
                </div>
                <div>
                    <div class="sd-match-opp">vs. {{ $p->rival }}</div>
                    <div class="sd-match-meta">{{ $p->lugar ?? 'Por definir' }}</div>
                </div>
                <div class="sd-match-cat">{{ $p->torneo->nombre ?? '—' }}</div>
            </div>
        @empty
            <div style="padding:24px 0;text-align:center">
                <p style="font-size:12px;color:var(--sd-muted)">Sin partidos próximos programados</p>
            </div>
        @endforelse
    </div>

    {{-- ─── CARGOS PENDIENTES ─── --}}
    @php
        $cargosPendientes = $jugadores->flatMap(function ($j) {
            return $j->cargos
                ->filter(fn ($c) => max(0, $c->monto - ($c->pagos_sum_monto ?? 0)) > 0.01)
                ->map(fn ($c) => (object)[
                    'jugador'     => $j->nombre,
                    'concepto'    => $c->conceptoPago->nombre ?? $c->descripcion ?? '—',
                    'saldo'       => max(0, $c->monto - ($c->pagos_sum_monto ?? 0)),
                    'vencimiento' => $c->fecha_vencimiento,
                ]);
        });
    @endphp

    @if($cargosPendientes->isNotEmpty())
    <div class="sd-card sd-overdue-card" style="grid-column:span 3">
        <div class="sd-card-h">
            <div class="sd-card-title">Cargos pendientes · {{ $cargosPendientes->count() }}</div>
            <a href="{{ route('jugador.estado-cuenta') }}" class="sd-card-link">Ver estado →</a>
        </div>

        @foreach($cargosPendientes as $item)
        <div class="sd-overdue">
            <div>
                <div class="sd-overdue-name">
                    {{ auth()->user()->isTutor() ? $item->jugador . ' — ' : '' }}{{ $item->concepto }}
                </div>
            </div>
            <div class="sd-overdue-amt">${{ number_format($item->saldo, 0) }}</div>
            <div class="sd-overdue-due">
                {{ $item->vencimiento ? 'venció ' . $item->vencimiento->isoFormat('D MMM') : 'sin fecha límite' }}
            </div>
        </div>
        @endforeach
    </div>
    @endif

</div>{{-- sd-content --}}
</div>{{-- flex wrapper --}}
