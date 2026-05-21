<div>

{{-- ─── TOPBAR ─── --}}
<div class="sd-top">
    <div class="sd-top-l">
        <h1 class="sd-h1">Dashboard</h1>
        <span class="sd-date">{{ now()->isoFormat('dddd, D [de] MMMM [de] YYYY') }}</span>
    </div>
    <div class="sd-top-r">
        @if($temporadaActiva)
            <div style="display:flex;align-items:center;gap:7px;background:var(--sd-panel);border:1px solid var(--sd-line);border-radius:8px;padding:7px 13px">
                <span style="width:6px;height:6px;border-radius:50%;background:var(--sd-status-won);flex-shrink:0"></span>
                <span style="font-size:12px;font-weight:600;color:var(--sd-fg)">{{ $temporadaActiva->nombre }} {{ $temporadaActiva->anio }}</span>
            </div>
        @else
            <a href="{{ route('admin.temporadas') }}"
               style="display:flex;align-items:center;gap:7px;background:var(--sd-danger-bg);border:1px solid var(--sd-danger-line);border-radius:8px;padding:7px 13px">
                <span style="width:6px;height:6px;border-radius:50%;background:var(--sd-status-lost);flex-shrink:0"></span>
                <span style="font-size:12px;font-weight:600;color:var(--sd-danger-fg)">Sin temporada activa — configurar</span>
            </a>
        @endif
    </div>
</div>

{{-- ─── CONTENT GRID ─── --}}
@php
    $jugados   = $totalGanados + $totalPerdidos + $totalEmpates;
    $record    = $jugados > 0 ? "{$totalGanados}–{$totalPerdidos}–{$totalEmpates}" : '—';
    $pct       = $pctVictorias;
@endphp

<div class="sd-content">

    {{-- ─── KPIs ─── --}}
    <div class="sd-kpis">

        <div class="sd-kpi">
            <div class="sd-kpi-side"></div>
            <div class="sd-kpi-label">Jugadores activos</div>
            <div class="sd-kpi-value">{{ $jugadoresActivos }}</div>
            <div class="sd-kpi-meta">en temporada actual</div>
        </div>

        <div class="sd-kpi">
            <div class="sd-kpi-side" style="opacity:.4"></div>
            <div class="sd-kpi-label">Programados</div>
            <div class="sd-kpi-value">{{ $totalPartidos }}</div>
            <div class="sd-kpi-meta">{{ $jugados }} jugados</div>
        </div>

        <div class="sd-kpi">
            <div class="sd-kpi-side" style="background:var(--sd-status-won);opacity:1"></div>
            <div class="sd-kpi-label">Victorias</div>
            <div class="sd-kpi-value" style="color:#4ade80">{{ $totalGanados }}</div>
            <div class="sd-kpi-meta">partidos ganados</div>
        </div>

        <div class="sd-kpi">
            <div class="sd-kpi-side" style="background:var(--sd-status-lost);opacity:1"></div>
            <div class="sd-kpi-label">Derrotas</div>
            <div class="sd-kpi-value" style="color:#f87171">{{ $totalPerdidos }}</div>
            <div class="sd-kpi-meta">partidos perdidos</div>
        </div>

        <div class="sd-kpi">
            <div class="sd-kpi-side" style="background:var(--sd-status-draw);opacity:1"></div>
            <div class="sd-kpi-label">Empates</div>
            <div class="sd-kpi-value" style="color:#fbbf24">{{ $totalEmpates }}</div>
            <div class="sd-kpi-meta">partidos empatados</div>
        </div>

        <div class="sd-kpi">
            <div class="sd-kpi-side"></div>
            <div class="sd-kpi-label">Récord temporada</div>
            <div class="sd-kpi-value" style="font-size:28px">{{ $record }}</div>
            <div class="sd-kpi-meta">
                @if($jugados > 0)
                    {{ $pct }}% victorias
                    <span class="sd-kpi-delta">{{ $pct >= 50 ? '+' : '' }}{{ $pct }}%</span>
                @else
                    sin partidos
                @endif
            </div>
        </div>
    </div>

    {{-- ─── GRÁFICA (span 2) ─── --}}
    <div class="sd-card sd-chart-wrap">
        <div class="sd-card-h">
            <div class="sd-card-title">Récord por categoría</div>
            <a href="{{ route('admin.partidos') }}" class="sd-card-link">Ver partidos →</a>
        </div>

        @if(!empty($chartData['labels']))
            @php
                $maxVal = 1;
                foreach ($chartData['labels'] as $i => $lbl) {
                    $tot = ($chartData['ganados'][$i] ?? 0) + ($chartData['perdidos'][$i] ?? 0) + ($chartData['empates'][$i] ?? 0);
                    if ($tot > $maxVal) $maxVal = $tot;
                }
                $H  = 180;
                $px = $H / $maxVal;
            @endphp

            <div class="sd-chart-legend">
                <span><span class="sd-legend-sw" style="background:var(--sd-status-won)"></span> Ganados</span>
                <span><span class="sd-legend-sw" style="background:var(--sd-status-draw)"></span> Empates</span>
                <span><span class="sd-legend-sw" style="background:var(--sd-status-lost)"></span> Perdidos</span>
            </div>

            <div class="sd-chart">
                <div class="sd-chart-y">
                    <span>{{ $maxVal }}</span>
                    <span>{{ round($maxVal / 2) }}</span>
                    <span>0</span>
                </div>
                <div class="sd-chart-bars">
                    @foreach($chartData['labels'] as $i => $label)
                        @php
                            $g = $chartData['ganados'][$i]  ?? 0;
                            $e = $chartData['empates'][$i]  ?? 0;
                            $l = $chartData['perdidos'][$i] ?? 0;
                        @endphp
                        <div class="sd-bar-col">
                            <div class="sd-bar-stack">
                                {{-- column-reverse: DOM order L→E→G apila visual G arriba, L abajo --}}
                                @if($l > 0)<div class="sd-bar sd-bar-l" style="height:{{ round($l*$px) }}px" title="{{ $l }} perd."></div>@endif
                                @if($e > 0)<div class="sd-bar sd-bar-d" style="height:{{ round($e*$px) }}px" title="{{ $e }} emp."></div>@endif
                                @if($g > 0)<div class="sd-bar sd-bar-w" style="height:{{ round($g*$px) }}px" title="{{ $g }} gan."></div>@endif
                            </div>
                            <div class="sd-bar-label">{{ $label }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div style="display:flex;align-items:center;justify-content:center;height:220px">
                <div style="text-align:center">
                    <div style="font:400 32px var(--sd-font-display);color:var(--sd-line);letter-spacing:.04em">SIN DATOS</div>
                    <p style="font-size:12px;color:var(--sd-muted);margin-top:6px">Registra partidos para ver estadísticas</p>
                </div>
            </div>
        @endif
    </div>

    {{-- ─── CONFIGURACIÓN RÁPIDA (span 1) ─── --}}
    <div class="sd-card">
        <div class="sd-card-h">
            <div class="sd-card-title">Configuración rápida</div>
        </div>

        @foreach([
            ['titulo' => 'Categorías',        'desc' => 'Divisiones del equipo',    'ruta' => 'admin.categorias'],
            ['titulo' => 'Temporadas',         'desc' => 'Periodos de competencia',  'ruta' => 'admin.temporadas'],
            ['titulo' => 'Conceptos de pago',  'desc' => 'Inscripciones y cuotas',   'ruta' => 'admin.conceptos-pago'],
            ['titulo' => 'Equipo & colores',   'desc' => 'Logo y paleta visual',     'ruta' => 'admin.equipo'],
        ] as $item)
        <a href="{{ route($item['ruta']) }}" class="sd-qc-row" style="text-decoration:none">
            <div>
                <div class="sd-qc-label">{{ $item['titulo'] }}</div>
                <div class="sd-qc-meta">{{ $item['desc'] }}</div>
            </div>
            <span class="sd-qc-arrow">→</span>
        </a>
        @endforeach
    </div>

    {{-- ─── PRÓXIMOS PARTIDOS ─── --}}
    <div class="sd-card">
        <div class="sd-card-h">
            <div class="sd-card-title">Próximos partidos</div>
            <a href="{{ route('admin.partidos') }}" class="sd-card-link">Ver todos →</a>
        </div>

        @forelse($proximosPartidos as $p)
            <div class="sd-match">
                <div>
                    <div class="sd-match-date">{{ $p->fecha->isoFormat('D MMM') }}</div>
                    <div class="sd-match-time">{{ $p->hora ? \Illuminate\Support\Carbon::parse($p->hora)->format('H:i') : '—' }}</div>
                </div>
                <div>
                    <div class="sd-match-opp">vs. {{ $p->rival }}</div>
                    <div class="sd-match-meta">{{ $p->lugar ?? 'Por definir' }}</div>
                </div>
                <div class="sd-match-cat">{{ $p->torneo->categoria->nombre ?? '—' }}</div>
            </div>
        @empty
            <div style="padding:24px 0; text-align:center">
                <p style="font-size:12px; color:var(--sd-muted)">Sin partidos próximos</p>
            </div>
        @endforelse
    </div>

    {{-- ─── PAGOS RECIENTES ─── --}}
    <div class="sd-card">
        <div class="sd-card-h">
            <div class="sd-card-title">Pagos recientes</div>
            <a href="{{ route('admin.pagos') }}" class="sd-card-link">Historial →</a>
        </div>

        @forelse($pagosRecientes as $pago)
            <div class="sd-pay">
                <div>
                    <div class="sd-pay-name">{{ $pago->cargo->jugador->nombre ?? '—' }}</div>
                    <div class="sd-pay-sub">
                        {{ $pago->cargo->conceptoPago->nombre ?? $pago->cargo->descripcion ?? '—' }}
                        @if($pago->metodo) · {{ $pago->metodo }} @endif
                    </div>
                </div>
                <div style="text-align:right">
                    <div class="sd-pay-amt">${{ number_format($pago->monto, 0) }}</div>
                    <div class="sd-pay-when">{{ $pago->fecha->diffForHumans() }}</div>
                </div>
            </div>
        @empty
            <div style="padding:24px 0; text-align:center">
                <p style="font-size:12px; color:var(--sd-muted)">Sin pagos registrados</p>
            </div>
        @endforelse
    </div>

    {{-- ─── SALDOS VENCIDOS ─── --}}
    @if($saldosVencidos->isNotEmpty())
    <div class="sd-card sd-overdue-card">
        <div class="sd-card-h">
            <div class="sd-card-title">Saldos vencidos · {{ $saldosVencidos->count() }}</div>
            <a href="{{ route('admin.cargos') }}" class="sd-card-link">Cobrar →</a>
        </div>

        @foreach($saldosVencidos as $cargo)
            <div class="sd-overdue">
                <div>
                    <div class="sd-overdue-name">{{ $cargo->jugador->nombre ?? '—' }}</div>
                    <div class="sd-overdue-sub">{{ $cargo->conceptoPago->nombre ?? $cargo->descripcion ?? '—' }}</div>
                </div>
                <div class="sd-overdue-amt">${{ number_format($cargo->saldoPendiente(), 0) }}</div>
                <div class="sd-overdue-due">venció {{ $cargo->fecha_vencimiento->isoFormat('D MMM') }}</div>
            </div>
        @endforeach
    </div>
    @endif

</div>{{-- sd-content --}}
</div>{{-- flex wrapper --}}
