<div class="sd-legacy">
    {{-- Encabezado --}}
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Cargos</h1>
        <div style="display:flex; gap:8px">
            <button wire:click="abrirGrupal" style="padding:8px 16px; border-radius:9px; font-family:var(--sd-font-ui); font-size:12px; font-weight:600;
                           border:2px solid var(--color-primario); color:var(--color-primario); background:transparent;
                           cursor:pointer; transition:opacity .15s; white-space:nowrap"
                onmouseover="this.style.opacity='.75'" onmouseout="this.style.opacity='1'">
                + Cargo grupal
            </button>
            <button wire:click="abrirIndividual" style="padding:8px 16px; border-radius:9px; font-family:var(--sd-font-ui); font-size:12px; font-weight:600;
                           background:var(--color-primario); color:#fff; border:none;
                           cursor:pointer; transition:opacity .15s; white-space:nowrap"
                onmouseover="this.style.opacity='.85'" onmouseout="this.style.opacity='1'">
                + Cargo individual
            </button>
        </div>
    </div>

    {{-- Filtros --}}
    <div style="display:flex; gap:10px; margin-bottom:16px; flex-wrap:wrap; align-items:center">
        <input wire:model.live.debounce.300ms="buscarJugador" type="text" placeholder="Buscar jugador…"
            style="flex:1; min-width:220px"
            class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none">
        <select wire:model.live="filtroConcepto" style="min-width:170px"
            class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none bg-white">
            <option value="">Todos los conceptos</option>
            @foreach($conceptos as $c)
                <option value="{{ $c->id }}">{{ $c->nombre }}</option>
            @endforeach
        </select>
        <select wire:model.live="filtroEstatus" style="min-width:150px"
            class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none bg-white">
            <option value="">Todos los estatus</option>
            <option value="pendiente">Pendiente</option>
            <option value="parcial">Parcial</option>
            <option value="pagado">Pagado</option>
        </select>
    </div>

    {{-- ═══ MODAL CARGO INDIVIDUAL ═══ --}}
    @if($mostrarForm && $tipoForm === 'individual')
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg mx-4" wire:click.stop>
                <div class="px-6 py-5 border-b border-gray-100">
                    <h2 class="text-base font-semibold text-gray-800">
                        {{ $editandoId ? 'Editar cargo' : 'Nuevo cargo individual' }}
                    </h2>
                </div>
                <form wire:submit="guardarIndividual" class="px-6 py-5 space-y-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Jugador *</label>
                        <select wire:model="jugador_id"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none bg-white @error('jugador_id') border-red-400 @enderror"
                            {{ $editandoId ? 'disabled' : '' }}>
                            <option value="">Seleccionar jugador…</option>
                            @foreach($jugadores as $j)
                                <option value="{{ $j->id }}">{{ $j->nombre }}</option>
                            @endforeach
                        </select>
                        @error('jugador_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Concepto *</label>
                        <select wire:model.live="concepto_pago_id"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none bg-white @error('concepto_pago_id') border-red-400 @enderror">
                            <option value="">Seleccionar concepto…</option>
                            @foreach($conceptos as $c)
                                <option value="{{ $c->id }}">{{ $c->nombre }}</option>
                            @endforeach
                        </select>
                        @error('concepto_pago_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Monto *</label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">$</span>
                                <input wire:model="monto" type="number" step="0.01" min="0"
                                    class="w-full pl-7 pr-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none @error('monto') border-red-400 @enderror">
                            </div>
                            @error('monto') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Vence</label>
                            <input wire:model="fecha_vencimiento" type="date"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Descripción / nota</label>
                        <input wire:model="descripcion" type="text"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none">
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" wire:click="cancelar"
                            class="px-4 py-2 rounded-lg text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 transition">
                            Cancelar
                        </button>
                        <button type="submit"
                            class="px-5 py-2 rounded-lg text-sm font-semibold text-white transition hover:opacity-90"
                            style="background-color: var(--color-primario)">
                            <span wire:loading.remove wire:target="guardarIndividual">Guardar</span>
                            <span wire:loading wire:target="guardarIndividual">Guardando…</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- ═══ MODAL CARGO GRUPAL ═══ --}}
    @if($mostrarForm && $tipoForm === 'grupal')
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg mx-4" wire:click.stop>
                <div class="px-6 py-5 border-b border-gray-100">
                    <h2 class="text-base font-semibold text-gray-800">Cargo grupal</h2>
                    <p class="text-xs text-gray-400 mt-0.5">Genera un cargo a todos los jugadores activos de la categoría
                        seleccionada.</p>
                </div>
                <form wire:submit="guardarGrupal" class="px-6 py-5 space-y-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Nombre del grupo *</label>
                        <input wire:model="nombre_grupo" type="text" placeholder="Ej. Cuota Marzo 2026 – Infantil"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none @error('nombre_grupo') border-red-400 @enderror">
                        @error('nombre_grupo') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Concepto *</label>
                        <select wire:model.live="concepto_pago_id"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none bg-white @error('concepto_pago_id') border-red-400 @enderror">
                            <option value="">Seleccionar concepto…</option>
                            @foreach($conceptos as $c)
                                <option value="{{ $c->id }}">{{ $c->nombre }}</option>
                            @endforeach
                        </select>
                        @error('concepto_pago_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Temporada *</label>
                            <select wire:model="temporada_id"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none bg-white @error('temporada_id') border-red-400 @enderror">
                                <option value="">Seleccionar…</option>
                                @foreach($temporadas as $t)
                                    <option value="{{ $t->id }}">{{ $t->nombre }}</option>
                                @endforeach
                            </select>
                            @error('temporada_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Categoría</label>
                            <select wire:model="categoria_id"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none bg-white @error('categoria_id') border-red-400 @enderror">
                                <option value="">Todas las categorías</option>
                                @foreach($categorias as $c)
                                    <option value="{{ $c->id }}">{{ $c->nombre }}</option>
                                @endforeach
                            </select>
                            @error('categoria_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Monto *</label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">$</span>
                                <input wire:model="monto" type="number" step="0.01" min="0"
                                    class="w-full pl-7 pr-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none @error('monto') border-red-400 @enderror">
                            </div>
                            @error('monto') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Vence</label>
                            <input wire:model="fecha_vencimiento" type="date"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none">
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" wire:click="cancelar"
                            class="px-4 py-2 rounded-lg text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 transition">
                            Cancelar
                        </button>
                        <button type="submit"
                            class="px-5 py-2 rounded-lg text-sm font-semibold text-white transition hover:opacity-90"
                            style="background-color: var(--color-primario)">
                            <span wire:loading.remove wire:target="guardarGrupal">Generar cargos</span>
                            <span wire:loading wire:target="guardarGrupal">Generando…</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- ═══ MODAL ABONAR ═══ --}}
    @if($mostrarAbonar)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-md mx-4" wire:click.stop>
                <div class="px-6 py-5 border-b border-gray-100">
                    <h2 class="text-base font-semibold text-gray-800">Registrar pago</h2>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $cargoJugador }} · {{ $cargoConcepto }}</p>
                </div>

                {{-- Resumen del cargo --}}
                <div class="px-6 pt-4 grid grid-cols-3 gap-3 text-center">
                    <div class="bg-gray-50 rounded-xl py-3">
                        <p class="text-xs text-gray-400 mb-1">Total cargo</p>
                        <p class="text-base font-bold text-gray-800">${{ number_format($cargoMontoTotal, 2) }}</p>
                    </div>
                    <div class="bg-green-50 rounded-xl py-3">
                        <p class="text-xs text-gray-400 mb-1">Ya pagado</p>
                        <p class="text-base font-bold text-green-600">${{ number_format($cargoYaPagado, 2) }}</p>
                    </div>
                    <div class="bg-amber-50 rounded-xl py-3">
                        <p class="text-xs text-gray-400 mb-1">Saldo</p>
                        <p class="text-base font-bold text-amber-600">
                            ${{ number_format($cargoMontoTotal - $cargoYaPagado, 2) }}</p>
                    </div>
                </div>

                <form wire:submit="guardarAbono" class="px-6 py-5 space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Monto a pagar *</label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">$</span>
                                <input wire:model="ab_monto" type="number" step="0.01" min="0.01"
                                    class="w-full pl-7 pr-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none @error('ab_monto') border-red-400 @enderror">
                            </div>
                            @error('ab_monto') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Fecha *</label>
                            <input wire:model="ab_fecha" type="date"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none @error('ab_fecha') border-red-400 @enderror">
                            @error('ab_fecha') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Método de pago</label>
                        <select wire:model="ab_metodo"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none bg-white">
                            <option value="">Sin especificar</option>
                            <option value="efectivo">Efectivo</option>
                            <option value="transferencia">Transferencia</option>
                            <option value="tarjeta">Tarjeta</option>
                            <option value="otro">Otro</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Referencia / folio</label>
                        <input wire:model="ab_referencia" type="text" placeholder="Ej. TRF-20250515"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Notas</label>
                        <input wire:model="ab_notas" type="text"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none">
                    </div>
                    <div class="flex justify-end gap-2 pt-1">
                        <button type="button" wire:click="cancelarAbono"
                            class="px-4 py-2 rounded-lg text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 transition">
                            Cancelar
                        </button>
                        <button type="submit"
                            class="px-5 py-2 rounded-lg text-sm font-semibold text-white transition hover:opacity-90"
                            style="background-color: var(--color-primario)">
                            <span wire:loading.remove wire:target="guardarAbono">Registrar pago</span>
                            <span wire:loading wire:target="guardarAbono">Guardando…</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Tabla --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        @if($cargos->isEmpty())
            <p class="text-center text-gray-400 py-12 text-sm">Sin cargos registrados.</p>
        @else
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                    @php
                        $si = fn($col) => $sortBy === $col
                            ? ($sortDir === 'asc' ? '▲' : '▼')
                            : '⇅';
                        $sc = fn($col) => $sortBy === $col
                            ? 'var(--color-primario)'
                            : '#d1d5db';
                        $btn = 'display:inline-flex;align-items:center;gap:4px;font:600 13px inherit;background:none;border:none;cursor:pointer;color:inherit;padding:0;white-space:nowrap';
                    @endphp
                    <tr>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">
                            <button wire:click="sort('jugador')" style="{{ $btn }}">Jugador <span style="font-size:9px;color:{{ $sc('jugador') }}">{{ $si('jugador') }}</span></button>
                        </th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">
                            <button wire:click="sort('concepto')" style="{{ $btn }}">Concepto <span style="font-size:9px;color:{{ $sc('concepto') }}">{{ $si('concepto') }}</span></button>
                        </th>
                        <th class="text-right px-4 py-3 font-semibold text-gray-600">
                            <button wire:click="sort('monto')" style="{{ $btn }}">Cargo <span style="font-size:9px;color:{{ $sc('monto') }}">{{ $si('monto') }}</span></button>
                        </th>
                        <th class="text-right px-4 py-3 font-semibold text-gray-600">
                            <button wire:click="sort('saldo')" style="{{ $btn }}">Saldo <span style="font-size:9px;color:{{ $sc('saldo') }}">{{ $si('saldo') }}</span></button>
                        </th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600">
                            <button wire:click="sort('estatus')" style="{{ $btn }}">Estatus <span style="font-size:9px;color:{{ $sc('estatus') }}">{{ $si('estatus') }}</span></button>
                        </th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600">
                            <button wire:click="sort('fecha_vencimiento')" style="{{ $btn }}">Vence <span style="font-size:9px;color:{{ $sc('fecha_vencimiento') }}">{{ $si('fecha_vencimiento') }}</span></button>
                        </th>
                        <th class="text-right px-4 py-3 font-semibold text-gray-600">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($cargos as $cargo)
                        @php
                            $estatus = $cargo->estatus();
                            $saldo = $cargo->saldoPendiente();
                            $badgeStyle = match ($estatus) {
                                'pagado' => 'background:color-mix(in srgb,var(--sd-status-won) 15%,transparent); color:var(--sd-status-won)',
                                'parcial' => 'background:color-mix(in srgb,var(--sd-status-draw) 15%,transparent); color:var(--sd-status-draw)',
                                default => 'background:color-mix(in srgb,var(--sd-status-pending) 15%,transparent); color:var(--sd-status-pending)',
                            };
                            $label = match ($estatus) {
                                'pagado' => 'Pagado',
                                'parcial' => 'Parcial',
                                default => 'Pendiente',
                            };
                        @endphp
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 font-medium text-gray-800">{{ $cargo->jugador->nombre ?? '—' }}</td>
                            <td class="px-4 py-3 text-gray-600">
                                {{ $cargo->conceptoPago->nombre ?? '—' }}
                                @if($cargo->cargoGrupo)
                                    <span class="block text-xs text-gray-400">{{ $cargo->cargoGrupo->nombre }}</span>
                                @elseif($cargo->descripcion)
                                    <span class="block text-xs text-gray-400">{{ $cargo->descripcion }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right text-gray-700 font-medium">
                                ${{ number_format($cargo->monto, 2) }}
                            </td>
                            <td
                                class="px-4 py-3 text-right font-semibold {{ $saldo > 0 ? 'text-amber-600' : 'text-green-600' }}">
                                ${{ number_format($saldo, 2) }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span
                                    style="display:inline-block; padding:3px 10px; border-radius:999px; font-size:11px; font-weight:600; white-space:nowrap; {{ $badgeStyle }}">
                                    {{ $label }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center text-xs">
                                @if($cargo->fecha_vencimiento)
                                    <span
                                        class="{{ $cargo->fecha_vencimiento->isPast() && $estatus !== 'pagado' ? 'text-red-500 font-semibold' : 'text-gray-500' }}">
                                        {{ $cargo->fecha_vencimiento->format('d/m/Y') }}
                                    </span>
                                @else
                                    <span class="text-gray-300">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                @if($estatus !== 'pagado')
                                    <button wire:click="abrirAbonar({{ $cargo->id }})"
                                        class="text-xs font-medium px-3 py-1.5 rounded-lg transition hover:opacity-80"
                                        style="color: var(--color-primario)">
                                        Abonar
                                    </button>
                                @endif
                                <button wire:click="editar({{ $cargo->id }})"
                                    class="text-xs font-medium px-3 py-1.5 rounded-lg transition hover:opacity-80"
                                    style="color: var(--color-primario)">
                                    Editar
                                </button>
                                <button wire:click="eliminar({{ $cargo->id }})" wire:confirm="¿Eliminar este cargo?"
                                    class="text-xs font-medium px-2 py-1.5 rounded-lg text-red-400 hover:bg-red-50 transition">
                                    ✕
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $cargos->links('vendor.pagination.sd') }}
            </div>
        @endif
    </div>
</div>