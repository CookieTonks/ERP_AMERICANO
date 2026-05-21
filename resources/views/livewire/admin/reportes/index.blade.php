<div class="sd-legacy">
    {{-- Encabezado --}}
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Reporte de cobranza</h1>
    </div>

    {{-- Filtros --}}
    <div style="display:flex; gap:10px; margin-bottom:16px; flex-wrap:wrap; align-items:center; justify-content:flex-end">
        <select wire:model.live="filtroTemporada"
                style="min-width:170px"
                class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none bg-white">
            <option value="">Todas las temporadas</option>
            @foreach($temporadas as $t)
                <option value="{{ $t->id }}">{{ $t->nombre }}</option>
            @endforeach
        </select>
        <select wire:model.live="filtroCategoria"
                style="min-width:170px"
                class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none bg-white">
            <option value="">Todas las categorías</option>
            @foreach($categorias as $c)
                <option value="{{ $c->id }}">{{ $c->nombre }}</option>
            @endforeach
        </select>
        <label style="display:flex; align-items:center; gap:8px; padding:9px 14px;
                      border:1px solid var(--sd-line); border-radius:9px; cursor:pointer;
                      background:color-mix(in srgb,var(--sd-fg) 4%,var(--sd-panel));
                      font-size:13px; color:var(--sd-fg); white-space:nowrap">
            <input wire:model.live="soloDeudores" type="checkbox" class="rounded border-gray-300">
            Solo deudores
        </label>
    </div>

    {{-- KPI cards --}}
    <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:12px; margin-bottom:20px">
        <div style="background:var(--sd-panel); border:1px solid var(--sd-line); border-radius:10px; padding:16px 18px">
            <p style="font-size:10px; font-weight:700; letter-spacing:.1em; text-transform:uppercase; color:var(--sd-muted); margin-bottom:6px">Total cargado</p>
            <p style="font-size:22px; font-weight:800; color:var(--sd-fg)">${{ number_format($totalCargado, 2) }}</p>
        </div>
        <div style="background:var(--sd-panel); border:1px solid var(--sd-line); border-radius:10px; padding:16px 18px">
            <p style="font-size:10px; font-weight:700; letter-spacing:.1em; text-transform:uppercase; color:var(--sd-muted); margin-bottom:6px">Total cobrado</p>
            <p style="font-size:22px; font-weight:800; color:var(--sd-status-won)">${{ number_format($totalPagado, 2) }}</p>
        </div>
        <div style="background:var(--sd-panel); border:1px solid var(--sd-line); border-radius:10px; padding:16px 18px">
            <p style="font-size:10px; font-weight:700; letter-spacing:.1em; text-transform:uppercase; color:var(--sd-muted); margin-bottom:6px">Saldo pendiente</p>
            <p style="font-size:22px; font-weight:800; color:var(--sd-status-draw)">${{ number_format($totalPendiente, 2) }}</p>
        </div>
        <div style="background:var(--sd-panel); border:1px solid var(--sd-line); border-radius:10px; padding:16px 18px">
            <p style="font-size:10px; font-weight:700; letter-spacing:.1em; text-transform:uppercase; color:var(--sd-muted); margin-bottom:6px">% Cobranza</p>
            <p style="font-size:22px; font-weight:800; color:var(--color-primario)">{{ $porcentaje }}%</p>
            <div style="margin-top:8px; height:4px; background:color-mix(in srgb,var(--sd-fg) 8%,var(--sd-panel)); border-radius:999px; overflow:hidden">
                <div style="height:100%; border-radius:999px; background:var(--color-primario); width:{{ $porcentaje }}%; transition:width .4s"></div>
            </div>
        </div>
    </div>

    {{-- Tabla por jugador --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        @if($jugadores->isEmpty())
            <p class="text-center text-gray-400 py-12 text-sm">No hay jugadores con el filtro seleccionado.</p>
        @else
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Jugador</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Categoría</th>
                    <th class="text-right px-5 py-3 font-semibold text-gray-600">Cargado</th>
                    <th class="text-right px-5 py-3 font-semibold text-gray-600">Pagado</th>
                    <th class="text-right px-5 py-3 font-semibold text-gray-600">Saldo</th>
                    <th class="text-center px-5 py-3 font-semibold text-gray-600">Estatus</th>
                    <th class="text-right px-5 py-3 font-semibold text-gray-600"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($jugadores as $j)
                @php
                    $pagPct = $j['total_cargado'] > 0
                        ? min(100, round(($j['total_pagado'] / $j['total_cargado']) * 100))
                        : 0;

                    if ($j['total_cargado'] == 0)       { $estatus = 'Sin cargos';    $badgeStyle = 'background:color-mix(in srgb,var(--sd-muted) 15%,transparent); color:var(--sd-muted)'; }
                    elseif ($j['saldo'] < 0.01)          { $estatus = 'Al corriente';  $badgeStyle = 'background:color-mix(in srgb,var(--sd-status-won) 15%,transparent); color:var(--sd-status-won)'; }
                    elseif ($j['vencido'])                { $estatus = 'Vencido';       $badgeStyle = 'background:color-mix(in srgb,var(--sd-status-lost) 15%,transparent); color:var(--sd-status-lost)'; }
                    elseif ($j['total_pagado'] > 0)       { $estatus = 'Parcial';       $badgeStyle = 'background:color-mix(in srgb,var(--sd-status-draw) 15%,transparent); color:var(--sd-status-draw)'; }
                    else                                  { $estatus = 'Pendiente';     $badgeStyle = 'background:color-mix(in srgb,var(--sd-status-pending) 15%,transparent); color:var(--sd-status-pending)'; }

                @endphp
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-5 py-3 font-medium text-gray-800">{{ $j['nombre'] }}</td>
                    <td class="px-5 py-3 text-gray-500 text-xs">{{ $j['categoria'] }}</td>
                    <td class="px-5 py-3 text-right text-gray-700">${{ number_format($j['total_cargado'], 2) }}</td>
                    <td class="px-5 py-3 text-right font-medium" style="color:var(--sd-status-won)">${{ number_format($j['total_pagado'], 2) }}</td>
                    <td class="px-5 py-3 text-right font-bold" style="color:{{ $j['saldo'] > 0 ? 'var(--sd-status-draw)' : 'var(--sd-status-won)' }}">
                        ${{ number_format($j['saldo'], 2) }}
                    </td>
                    <td class="px-5 py-3 text-center">
                        <div style="display:flex; flex-direction:column; align-items:center; gap:5px">
                            <span style="display:inline-block; padding:3px 10px; border-radius:999px; font-size:11px; font-weight:600; white-space:nowrap; {{ $badgeStyle }}">
                                {{ $estatus }}
                            </span>
                            @if($j['total_cargado'] > 0)
                            <div style="width:56px; height:3px; background:color-mix(in srgb,var(--sd-fg) 8%,var(--sd-panel)); border-radius:999px; overflow:hidden">
                                <div style="height:100%; border-radius:999px; background:var(--sd-status-won); width:{{ $pagPct }}%"></div>
                            </div>
                            @endif
                        </div>
                    </td>
                    <td class="px-5 py-3 text-right">
                        <button wire:click="verDetalle({{ $j['id'] }})"
                                class="text-xs font-medium px-3 py-1.5 rounded-lg transition hover:opacity-80"
                                style="color: var(--color-primario)">
                            Ver detalle
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr style="background:color-mix(in srgb,var(--sd-fg) 4%,var(--sd-panel)); border-top:2px solid var(--sd-line)">
                    <td colspan="2" style="padding:13px 18px; font-size:12px; font-weight:700; color:var(--sd-muted)">
                        {{ $jugadores->count() }} jugador{{ $jugadores->count() !== 1 ? 'es' : '' }}
                    </td>
                    <td style="padding:13px 18px; text-align:right; font-weight:800; color:var(--sd-fg)">${{ number_format($totalCargado, 2) }}</td>
                    <td style="padding:13px 18px; text-align:right; font-weight:800; color:var(--sd-status-won)">${{ number_format($totalPagado, 2) }}</td>
                    <td style="padding:13px 18px; text-align:right; font-weight:800; color:var(--sd-status-draw)">${{ number_format($totalPendiente, 2) }}</td>
                    <td colspan="2"></td>
                </tr>
            </tfoot>
        </table>
        @endif
    </div>

    {{-- ═══ MODAL DETALLE JUGADOR ═══ --}}
    @if($detalleJugadorId)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 py-6">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl mx-4 max-h-[85vh] flex flex-col" wire:click.stop>
            <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between flex-shrink-0">
                <div>
                    <h2 class="text-base font-semibold text-gray-800">Estado de cuenta</h2>
                    <p class="text-sm text-gray-500">{{ $detalleNombre }}</p>
                </div>
                <button wire:click="cerrarDetalle"
                        style="background:none; border:none; cursor:pointer; font-size:18px; color:var(--sd-muted); line-height:1; padding:4px 8px; border-radius:6px"
                        onmouseover="this.style.color='var(--sd-fg)'" onmouseout="this.style.color='var(--sd-muted)'">✕</button>
            </div>

            <div class="overflow-y-auto flex-1 px-6 py-4 space-y-3">
                @forelse($detalleCargos as $cargo)
                @php
                    $pagado  = (float)($cargo->pagos_sum_monto ?? 0);
                    $saldo   = max(0, (float)$cargo->monto - $pagado);
                    $est     = $saldo < 0.01 ? 'pagado' : ($pagado > 0 ? 'parcial' : 'pendiente');
                    $estStyle = match($est) {
                        'pagado'  => 'background:color-mix(in srgb,var(--sd-status-won) 15%,transparent); color:var(--sd-status-won)',
                        'parcial' => 'background:color-mix(in srgb,var(--sd-status-draw) 15%,transparent); color:var(--sd-status-draw)',
                        default   => 'background:color-mix(in srgb,var(--sd-status-pending) 15%,transparent); color:var(--sd-status-pending)',
                    };
                @endphp
                <div style="border:1px solid var(--sd-line); border-radius:10px; overflow:hidden">
                    <div style="display:flex; align-items:center; justify-content:space-between; padding:12px 16px; background:color-mix(in srgb,var(--sd-fg) 4%,var(--sd-panel))">
                        <div>
                            <span style="font-size:13px; font-weight:600; color:var(--sd-fg)">{{ $cargo->conceptoPago->nombre ?? '—' }}</span>
                            @if($cargo->cargoGrupo)
                                <span style="font-size:11px; color:var(--sd-muted); margin-left:8px">{{ $cargo->cargoGrupo->nombre }}</span>
                            @elseif($cargo->descripcion)
                                <span style="font-size:11px; color:var(--sd-muted); margin-left:8px">{{ $cargo->descripcion }}</span>
                            @endif
                            @if($cargo->fecha_vencimiento)
                                <p style="font-size:11px; color:{{ $cargo->fecha_vencimiento->isPast() && $est !== 'pagado' ? 'var(--sd-status-lost)' : 'var(--sd-muted)' }}; margin-top:2px">
                                    Vence: {{ $cargo->fecha_vencimiento->format('d/m/Y') }}
                                </p>
                            @endif
                        </div>
                        <div style="text-align:right">
                            <p style="font-size:14px; font-weight:700; color:var(--sd-fg)">${{ number_format($cargo->monto, 2) }}</p>
                            <span style="display:inline-block; padding:2px 9px; border-radius:999px; font-size:11px; font-weight:600; white-space:nowrap; margin-top:4px; {{ $estStyle }}">
                                {{ ucfirst($est) }}
                            </span>
                        </div>
                    </div>
                    @if($cargo->pagos->isNotEmpty())
                    <div style="border-top:1px solid var(--sd-line)">
                        @foreach($cargo->pagos as $pago)
                        <div style="display:flex; align-items:center; justify-content:space-between; padding:8px 16px; font-size:12px; border-bottom:1px solid var(--sd-line)">
                            <span style="color:var(--sd-muted)">{{ $pago->fecha->format('d/m/Y') }}
                                @if($pago->metodo) · {{ ucfirst($pago->metodo) }} @endif
                                @if($pago->referencia) · {{ $pago->referencia }} @endif
                            </span>
                            <span style="font-weight:600; color:var(--sd-status-won)">+${{ number_format($pago->monto, 2) }}</span>
                        </div>
                        @endforeach
                        @if($saldo > 0)
                        <div style="display:flex; justify-content:space-between; padding:8px 16px; font-size:12px; font-weight:600">
                            <span style="color:var(--sd-muted)">Saldo pendiente</span>
                            <span style="color:var(--sd-status-draw)">${{ number_format($saldo, 2) }}</span>
                        </div>
                        @endif
                    </div>
                    @else
                    <p style="padding:10px 16px; font-size:12px; color:var(--sd-muted)">Sin pagos registrados.</p>
                    @endif
                </div>
                @empty
                <p class="text-center text-gray-400 py-8 text-sm">Este jugador no tiene cargos registrados.</p>
                @endforelse
            </div>

            @if($detalleCargos->isNotEmpty())
            @php
                $detTotal  = $detalleCargos->sum('monto');
                $detPagado = $detalleCargos->sum('pagos_sum_monto');
                $detSaldo  = max(0, $detTotal - $detPagado);
            @endphp
            <div style="flex-shrink:0; border-top:1px solid var(--sd-line); padding:16px 24px;
                        display:grid; grid-template-columns:1fr 1fr 1fr; gap:16px; text-align:center;
                        background:color-mix(in srgb,var(--sd-fg) 4%,var(--sd-panel)); border-radius:0 0 16px 16px">
                <div>
                    <p style="font-size:10px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:var(--sd-muted); margin-bottom:4px">Total cargado</p>
                    <p style="font-size:15px; font-weight:800; color:var(--sd-fg)">${{ number_format($detTotal, 2) }}</p>
                </div>
                <div>
                    <p style="font-size:10px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:var(--sd-muted); margin-bottom:4px">Pagado</p>
                    <p style="font-size:15px; font-weight:800; color:var(--sd-status-won)">${{ number_format($detPagado, 2) }}</p>
                </div>
                <div>
                    <p style="font-size:10px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:var(--sd-muted); margin-bottom:4px">Saldo</p>
                    <p style="font-size:15px; font-weight:800; color:var(--sd-status-draw)">${{ number_format($detSaldo, 2) }}</p>
                </div>
            </div>
            @endif
        </div>
    </div>
    @endif
</div>
