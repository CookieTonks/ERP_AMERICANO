<div>

{{-- ─── TOPBAR ─── --}}
@php
    $ganados    = $partidos->where('resultado', 'ganado')->count();
    $perdidos   = $partidos->where('resultado', 'perdido')->count();
    $empates    = $partidos->where('resultado', 'empate')->count();
    $pendientes = $partidos->where('resultado', 'pendiente')->count();
    $cancelados = $partidos->where('resultado', 'cancelado')->count();
    $jugados    = $ganados + $perdidos + $empates;
@endphp

<div class="sd-top">
    <div class="sd-top-l">
        <h1 class="sd-h1">Partidos</h1>
        @if($jugados > 0)
            <span class="sd-date">{{ $ganados }}–{{ $perdidos }}–{{ $empates }} · {{ $jugados > 0 ? round($ganados / $jugados * 100) : 0 }}% victorias</span>
        @endif
    </div>
    <div class="sd-top-r">
        <select wire:model.live="filtroResultado"
                style="background:var(--sd-panel);border:1px solid var(--sd-line);border-radius:8px;color:var(--sd-fg);font:500 12.5px var(--sd-font-ui);padding:7px 12px;outline:none;cursor:pointer">
            <option value="">Todos los partidos</option>
            <option value="pendiente">Pendientes</option>
            <option value="ganado">Ganados</option>
            <option value="perdido">Perdidos</option>
            <option value="empate">Empates</option>
            <option value="cancelado">Cancelados</option>
        </select>
    </div>
</div>

{{-- ─── CONTENT ─── --}}
<div style="padding:18px 24px 40px;display:flex;flex-direction:column;gap:14px">

    {{-- ─── KPIs ─── --}}
    <div class="sd-kpis">
        <div class="sd-kpi">
            <div class="sd-kpi-side"></div>
            <div class="sd-kpi-label">Total</div>
            <div class="sd-kpi-value">{{ $partidos->count() }}</div>
            <div class="sd-kpi-meta">partidos registrados</div>
        </div>
        <div class="sd-kpi">
            <div class="sd-kpi-side" style="opacity:.4"></div>
            <div class="sd-kpi-label">Jugados</div>
            <div class="sd-kpi-value">{{ $jugados }}</div>
            <div class="sd-kpi-meta">{{ $pendientes }} pendiente(s)</div>
        </div>
        <div class="sd-kpi">
            <div class="sd-kpi-side" style="background:var(--sd-status-won);opacity:1"></div>
            <div class="sd-kpi-label">Victorias</div>
            <div class="sd-kpi-value" style="color:#4ade80">{{ $ganados }}</div>
            <div class="sd-kpi-meta">partidos ganados</div>
        </div>
        <div class="sd-kpi">
            <div class="sd-kpi-side" style="background:var(--sd-status-lost);opacity:1"></div>
            <div class="sd-kpi-label">Derrotas</div>
            <div class="sd-kpi-value" style="color:#f87171">{{ $perdidos }}</div>
            <div class="sd-kpi-meta">partidos perdidos</div>
        </div>
        <div class="sd-kpi">
            <div class="sd-kpi-side" style="background:var(--sd-status-draw);opacity:1"></div>
            <div class="sd-kpi-label">Empates</div>
            <div class="sd-kpi-value" style="color:#fbbf24">{{ $empates }}</div>
            <div class="sd-kpi-meta">partidos empatados</div>
        </div>
        <div class="sd-kpi">
            <div class="sd-kpi-side"></div>
            <div class="sd-kpi-label">Récord</div>
            <div class="sd-kpi-value" style="font-size:28px">
                {{ $jugados > 0 ? "{$ganados}–{$perdidos}–{$empates}" : '—' }}
            </div>
            <div class="sd-kpi-meta">
                @if($jugados > 0)
                    {{ round($ganados / $jugados * 100) }}% victorias
                    <span class="sd-kpi-delta">{{ round($ganados / $jugados * 100) }}%</span>
                @else
                    sin partidos jugados
                @endif
            </div>
        </div>
    </div>

    {{-- ─── LISTA DE PARTIDOS ─── --}}
    <div class="sd-card">
        <div class="sd-card-h">
            <div class="sd-card-title">
                {{ $filtroResultado ? ucfirst($filtroResultado) . 's' : 'Todos los partidos' }}
                <span style="font-weight:400;color:var(--sd-muted)"> · {{ $partidos->count() }}</span>
            </div>
        </div>

        @if($partidos->isEmpty())
            <div style="padding:32px 0;text-align:center">
                <p style="font-size:12px;color:var(--sd-muted)">No hay partidos con el filtro seleccionado.</p>
            </div>
        @else
            @foreach($partidos as $partido)
            @php
                $res = $partido->resultado ?? 'pendiente';
                $badgeClass = match($res) {
                    'ganado'    => 'sd-badge--won',
                    'perdido'   => 'sd-badge--lost',
                    'empate'    => 'sd-badge--draw',
                    'cancelado' => 'sd-badge--cancelled',
                    default     => 'sd-badge--pending',
                };
                $label = match($res) {
                    'ganado'    => 'Ganado',
                    'perdido'   => 'Perdido',
                    'empate'    => 'Empate',
                    'cancelado' => 'Cancelado',
                    default     => 'Pendiente',
                };
            @endphp
            <div class="sd-match">
                <div>
                    <div class="sd-match-date">{{ $partido->fecha->isoFormat('D MMM') }}</div>
                    <div class="sd-match-time">
                        {{ $partido->hora ? \Illuminate\Support\Carbon::parse($partido->hora)->format('H:i') : '—' }}
                    </div>
                </div>
                <div>
                    <div class="sd-match-opp">vs. {{ $partido->rival }}</div>
                    <div class="sd-match-meta">
                        {{ $partido->torneo->nombre ?? '—' }}
                        @if($partido->lugar) · {{ $partido->lugar }} @endif
                    </div>
                </div>
                <span class="sd-badge {{ $badgeClass }}">{{ $label }}</span>
            </div>
            @endforeach
        @endif
    </div>

</div>{{-- sd-content --}}
</div>{{-- flex wrapper --}}
