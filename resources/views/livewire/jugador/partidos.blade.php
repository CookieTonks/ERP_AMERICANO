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
    <div class="sd-top-r" style="display:flex;align-items:center;gap:10px">
        <select wire:model.live="filtroResultado"
                style="background:var(--sd-panel);border:1px solid var(--sd-line);border-radius:8px;color:var(--sd-fg);font:500 12.5px var(--sd-font-ui);padding:7px 12px;outline:none;cursor:pointer">
            <option value="">Todos los partidos</option>
            <option value="pendiente">Pendientes</option>
            <option value="ganado">Ganados</option>
            <option value="perdido">Perdidos</option>
            <option value="empate">Empates</option>
            <option value="cancelado">Cancelados</option>
        </select>
        {{-- Toggle vista --}}
        <div style="display:inline-flex;border:1px solid var(--sd-line);border-radius:8px;overflow:hidden">
            <button wire:click="$set('vista','lista')"
                    style="display:inline-flex;align-items:center;gap:5px;padding:6px 13px;font:600 12px var(--sd-font-ui);border:none;cursor:pointer;transition:background .12s,color .12s;{{ $vista==='lista' ? 'background:var(--color-primario);color:#fff' : 'background:var(--sd-panel);color:var(--sd-muted)' }}">
                <svg width="12" height="12" viewBox="0 0 16 16" fill="none"><rect x="1" y="1" width="14" height="5" rx="1.5" stroke="currentColor" stroke-width="1.5"/><rect x="1" y="8" width="14" height="5" rx="1.5" stroke="currentColor" stroke-width="1.5"/></svg>
                Lista
            </button>
            <button wire:click="$set('vista','calendario')"
                    style="display:inline-flex;align-items:center;gap:5px;padding:6px 13px;font:600 12px var(--sd-font-ui);border:none;border-left:1px solid var(--sd-line);cursor:pointer;transition:background .12s,color .12s;{{ $vista==='calendario' ? 'background:var(--color-primario);color:#fff' : 'background:var(--sd-panel);color:var(--sd-muted)' }}">
                <svg width="12" height="12" viewBox="0 0 16 16" fill="none"><rect x="1" y="2" width="14" height="13" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M1 6h14" stroke="currentColor" stroke-width="1.5"/><path d="M5 1v2M11 1v2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                Calendario
            </button>
        </div>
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

    @if($vista === 'lista')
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

    @else
    {{-- ─── CALENDARIO ─── --}}
    @php
        $mesDate   = \Carbon\Carbon::createFromFormat('Y-m', $calMes);
        $meses     = ['','Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
        $mesNombre = $meses[(int)$mesDate->format('m')] . ' ' . $mesDate->format('Y');
        $cursor    = $mesDate->copy()->startOfMonth()->startOfWeek(\Carbon\Carbon::MONDAY);
        $fin       = $mesDate->copy()->endOfMonth()->endOfWeek(\Carbon\Carbon::SUNDAY);
        $hoy       = now()->format('Y-m-d');
        $diasSem   = ['Lu','Ma','Mi','Ju','Vi','Sá','Do'];
        $colores   = [
            'ganado'    => ['bg'=>'color-mix(in srgb,var(--sd-status-won) 20%,var(--sd-panel))',    'fg'=>'var(--sd-status-won)'],
            'perdido'   => ['bg'=>'color-mix(in srgb,var(--sd-status-lost) 20%,var(--sd-panel))',   'fg'=>'var(--sd-status-lost)'],
            'empate'    => ['bg'=>'color-mix(in srgb,var(--sd-status-draw) 20%,var(--sd-panel))',   'fg'=>'var(--sd-status-draw)'],
            'cancelado' => ['bg'=>'color-mix(in srgb,var(--sd-muted) 20%,var(--sd-panel))',         'fg'=>'var(--sd-muted)'],
            'pendiente' => ['bg'=>'color-mix(in srgb,var(--sd-status-pending) 20%,var(--sd-panel))','fg'=>'var(--sd-status-pending)'],
        ];
    @endphp
    <div style="background:var(--sd-panel);border:1px solid var(--sd-line);border-radius:12px;overflow:hidden">

        {{-- Nav mes --}}
        <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 20px;border-bottom:1px solid var(--sd-line)">
            <button wire:click="calAnterior"
                    style="display:grid;place-items:center;width:32px;height:32px;border-radius:8px;border:1px solid var(--sd-line);background:transparent;cursor:pointer;font-size:18px;font-weight:600;color:var(--sd-muted);transition:background .12s"
                    onmouseover="this.style.background='var(--sd-line)'" onmouseout="this.style.background='transparent'">‹</button>
            <span style="font:700 15px var(--sd-font-ui,'Manrope',sans-serif);color:var(--sd-fg);letter-spacing:-.01em">{{ $mesNombre }}</span>
            <button wire:click="calSiguiente"
                    style="display:grid;place-items:center;width:32px;height:32px;border-radius:8px;border:1px solid var(--sd-line);background:transparent;cursor:pointer;font-size:18px;font-weight:600;color:var(--sd-muted);transition:background .12s"
                    onmouseover="this.style.background='var(--sd-line)'" onmouseout="this.style.background='transparent'">›</button>
        </div>

        {{-- Cabecera días --}}
        <div style="display:grid;grid-template-columns:repeat(7,1fr);border-bottom:1px solid var(--sd-line)">
            @foreach($diasSem as $d)
                <div style="padding:8px 4px;text-align:center;font:700 10.5px var(--sd-font-ui,'Manrope',sans-serif);color:var(--sd-muted);letter-spacing:.06em;text-transform:uppercase">{{ $d }}</div>
            @endforeach
        </div>

        {{-- Grid días --}}
        <div style="display:grid;grid-template-columns:repeat(7,1fr)">
            @while($cursor->lte($fin))
            @php
                $key     = $cursor->format('Y-m-d');
                $esMes   = (int)$cursor->format('m') === (int)$mesDate->format('m');
                $esHoy   = $key === $hoy;
                $psDia   = $partidosCal->get($key, collect());
                $bgOp    = $esMes ? '' : 'opacity:.4;';
            @endphp
            <div style="min-height:115px;padding:8px 10px;border-right:1px solid var(--sd-line);border-bottom:1px solid var(--sd-line);{{ $bgOp }}{{ $esHoy ? 'background:color-mix(in srgb,var(--color-primario) 8%,var(--sd-panel))' : '' }}">
                <span style="display:inline-flex;align-items:center;justify-content:center;width:24px;height:24px;border-radius:50%;font:{{ $esHoy?'700':'500' }} 12px var(--sd-font-ui,'Manrope',sans-serif);{{ $esHoy ? 'background:var(--color-primario);color:#fff' : 'color:var(--sd-fg)' }}">
                    {{ $cursor->day }}
                </span>
                @foreach($psDia as $p)
                @php $c = $colores[$p->resultado] ?? $colores['pendiente']; @endphp
                <div style="margin-top:3px;padding:2px 5px;border-radius:4px;font-size:10px;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;background:{{ $c['bg'] }};color:{{ $c['fg'] }}"
                     title="{{ $p->rival }}{{ $p->hora ? ' · '.substr($p->hora,0,5) : '' }} — {{ ucfirst($p->resultado) }}">
                    {{ $p->hora ? substr($p->hora,0,5).' ' : '' }}{{ $p->rival }}
                </div>
                @endforeach
            </div>
            @php $cursor->addDay(); @endphp
            @endwhile
        </div>

    </div>
    @endif

</div>{{-- sd-content --}}
</div>{{-- flex wrapper --}}
