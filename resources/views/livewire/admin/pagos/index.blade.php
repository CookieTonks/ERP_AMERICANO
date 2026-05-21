<div class="sd-legacy">
    {{-- Encabezado --}}
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Historial de pagos</h1>
        <div style="background:var(--sd-panel); border:1px solid var(--sd-line); border-radius:10px; padding:10px 20px; text-align:right">
            <p style="font-size:10px; font-weight:700; letter-spacing:.1em; text-transform:uppercase; color:var(--sd-muted)">Total en este filtro</p>
            <p style="font-size:20px; font-weight:800; color:var(--color-primario); margin-top:2px">${{ number_format($totalFiltrado, 2) }}</p>
        </div>
    </div>

    {{-- Filtros --}}
    <div style="display:flex; gap:10px; margin-bottom:16px; flex-wrap:wrap; align-items:center">
        <input wire:model.live.debounce.300ms="buscarJugador" type="text"
               placeholder="Buscar jugador…"
               style="flex:1; min-width:220px"
               class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none">
        <select wire:model.live="filtroMetodo"
                style="min-width:160px"
                class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none bg-white">
            <option value="">Todos los métodos</option>
            <option value="efectivo">Efectivo</option>
            <option value="transferencia">Transferencia</option>
            <option value="tarjeta">Tarjeta</option>
            <option value="otro">Otro</option>
        </select>
        <input wire:model.live="fechaDesde" type="date"
               style="min-width:150px"
               class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none"
               title="Desde">
        <input wire:model.live="fechaHasta" type="date"
               style="min-width:150px"
               class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none"
               title="Hasta">
    </div>

    {{-- Tabla --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        @if($pagos->isEmpty())
            <p class="text-center text-gray-400 py-12 text-sm">Sin pagos registrados con los filtros actuales.</p>
        @else
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Fecha</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Jugador</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Concepto</th>
                    <th class="text-center px-5 py-3 font-semibold text-gray-600">Método</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Referencia</th>
                    <th class="text-right px-5 py-3 font-semibold text-gray-600">Monto</th>
                    <th class="text-right px-5 py-3 font-semibold text-gray-600"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($pagos as $pago)
                @php
                    $metodoStyle = match($pago->metodo ?? '') {
                        'efectivo'      => 'background:color-mix(in srgb,var(--sd-status-won) 15%,transparent); color:var(--sd-status-won)',
                        'transferencia' => 'background:color-mix(in srgb,var(--sd-status-pending) 15%,transparent); color:var(--sd-status-pending)',
                        'tarjeta'       => 'background:color-mix(in srgb,#a855f7 15%,transparent); color:#a855f7',
                        default         => 'background:color-mix(in srgb,var(--sd-muted) 15%,transparent); color:var(--sd-muted)',
                    };
                @endphp
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-5 py-3 text-gray-600 whitespace-nowrap">
                        {{ $pago->fecha->format('d/m/Y') }}
                    </td>
                    <td class="px-5 py-3 font-medium text-gray-800">
                        {{ $pago->cargo->jugador->nombre ?? '—' }}
                    </td>
                    <td class="px-5 py-3 text-gray-500">
                        {{ $pago->cargo->conceptoPago->nombre ?? '—' }}
                    </td>
                    <td class="px-5 py-3 text-center">
                        @if($pago->metodo)
                            <span style="display:inline-block; padding:3px 10px; border-radius:999px; font-size:11px; font-weight:600; white-space:nowrap; {{ $metodoStyle }}">
                                {{ ucfirst($pago->metodo) }}
                            </span>
                        @else
                            <span class="text-gray-300 text-xs">—</span>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-gray-400 text-xs">
                        {{ $pago->referencia ?? '—' }}
                    </td>
                    <td class="px-5 py-3 text-right font-bold" style="color:var(--sd-status-won)">
                        ${{ number_format($pago->monto, 2) }}
                    </td>
                    <td class="px-5 py-3 text-right">
                        <button wire:click="eliminar({{ $pago->id }})"
                                wire:confirm="¿Eliminar este pago? El saldo del cargo se actualizará."
                                class="text-xs text-red-400 hover:text-red-600 px-2 py-1 rounded transition">
                            ✕
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="px-5 py-3 border-t border-gray-100">
            {{ $pagos->links() }}
        </div>
        @endif
    </div>
</div>
