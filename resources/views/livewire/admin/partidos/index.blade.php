<div class="sd-legacy">
    {{-- Encabezado --}}
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Partidos</h1>
        <button wire:click="abrirCrear"
                class="px-4 py-2 rounded-lg text-sm font-semibold text-white transition hover:opacity-90"
                style="background-color: var(--color-primario)">
            + Nuevo partido
        </button>
    </div>

    {{-- Filtros --}}
    <div style="display:flex; gap:10px; margin-bottom:16px; flex-wrap:wrap; align-items:center">
        <input wire:model.live.debounce.300ms="buscarRival" type="text"
               placeholder="Buscar rival…"
               style="flex:1; min-width:220px"
               class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none">
        <select wire:model.live="filtroTorneo"
                style="min-width:180px"
                class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none bg-white">
            <option value="">Todos los torneos</option>
            @foreach($torneos as $t)
                <option value="{{ $t->id }}">{{ $t->nombre }}</option>
            @endforeach
        </select>
        <select wire:model.live="filtroResultado"
                style="min-width:160px"
                class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none bg-white">
            <option value="">Todos los resultados</option>
            <option value="pendiente">Pendiente</option>
            <option value="ganado">Ganado</option>
            <option value="perdido">Perdido</option>
            <option value="empate">Empate</option>
            <option value="cancelado">Cancelado</option>
        </select>
    </div>

    {{-- Formulario modal --}}
    @if($mostrarForm)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg mx-4" wire:click.stop>
            <div class="px-6 py-5 border-b border-gray-100">
                <h2 class="text-base font-semibold text-gray-800">
                    {{ $editandoId ? 'Editar partido' : 'Nuevo partido' }}
                </h2>
            </div>
            <form wire:submit="guardar" class="px-6 py-5 space-y-4">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Torneo *</label>
                    <select wire:model="torneo_id"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none bg-white @error('torneo_id') border-red-400 @enderror">
                        <option value="">Seleccionar…</option>
                        @foreach($torneos as $t)
                            <option value="{{ $t->id }}">{{ $t->nombre }}</option>
                        @endforeach
                    </select>
                    @error('torneo_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Fecha *</label>
                        <input wire:model="fecha" type="date"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none @error('fecha') border-red-400 @enderror">
                        @error('fecha') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Hora</label>
                        <input wire:model="hora" type="time"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none @error('hora') border-red-400 @enderror">
                        @error('hora') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Rival *</label>
                    <input wire:model="rival" type="text"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none @error('rival') border-red-400 @enderror">
                    @error('rival') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Lugar / Sede</label>
                    <input wire:model="lugar" type="text"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Resultado</label>
                    <select wire:model="resultado"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none bg-white">
                        <option value="pendiente">Pendiente</option>
                        <option value="ganado">Ganado</option>
                        <option value="perdido">Perdido</option>
                        <option value="empate">Empate</option>
                        <option value="cancelado">Cancelado</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" wire:click="cancelar"
                            class="px-4 py-2 rounded-lg text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 transition">
                        Cancelar
                    </button>
                    <button type="submit"
                            class="px-5 py-2 rounded-lg text-sm font-semibold text-white transition hover:opacity-90"
                            style="background-color: var(--color-primario)">
                        <span wire:loading.remove wire:target="guardar">Guardar</span>
                        <span wire:loading wire:target="guardar">Guardando…</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    {{-- Tabla --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        @if($partidos->isEmpty())
            <p class="text-center text-gray-400 py-12 text-sm">Sin partidos registrados.</p>
        @else
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Fecha</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Torneo</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Rival</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Lugar</th>
                    <th class="text-center px-5 py-3 font-semibold text-gray-600">Resultado</th>
                    <th class="text-right px-5 py-3 font-semibold text-gray-600">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($partidos as $partido)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-5 py-3 text-gray-700 whitespace-nowrap">
                        {{ $partido->fecha->format('d/m/Y') }}
                        @if($partido->hora)
                            <span class="text-gray-400 text-xs ml-1">{{ substr($partido->hora, 0, 5) }}</span>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-gray-500">{{ $partido->torneo->nombre ?? '—' }}</td>
                    <td class="px-5 py-3 font-medium text-gray-800">{{ $partido->rival }}</td>
                    <td class="px-5 py-3 text-gray-400 text-xs">{{ $partido->lugar ?? '—' }}</td>
                    <td class="px-5 py-3 text-center">
                        @php
                            $badgeStyle = match($partido->resultado) {
                                'ganado'    => 'background:color-mix(in srgb,var(--sd-status-won) 15%,transparent); color:var(--sd-status-won)',
                                'perdido'   => 'background:color-mix(in srgb,var(--sd-status-lost) 15%,transparent); color:var(--sd-status-lost)',
                                'empate'    => 'background:color-mix(in srgb,var(--sd-status-draw) 15%,transparent); color:var(--sd-status-draw)',
                                'cancelado' => 'background:color-mix(in srgb,var(--sd-muted) 15%,transparent); color:var(--sd-muted)',
                                default     => 'background:color-mix(in srgb,var(--sd-status-pending) 15%,transparent); color:var(--sd-status-pending)',
                            };
                            $badgeLabel = match($partido->resultado) {
                                'ganado'    => 'Ganado',
                                'perdido'   => 'Perdido',
                                'empate'    => 'Empate',
                                'cancelado' => 'Cancelado',
                                default     => 'Pendiente',
                            };
                        @endphp
                        <span style="display:inline-block; padding:3px 10px; border-radius:999px; font-size:11px; font-weight:600; white-space:nowrap; {{ $badgeStyle }}">
                            {{ $badgeLabel }}
                        </span>
                    </td>
                    <td class="px-5 py-3 text-right">
                        <button wire:click="editar({{ $partido->id }})"
                                class="text-xs font-medium px-3 py-1.5 rounded-lg transition hover:opacity-80"
                                style="color: var(--color-primario)">
                            Editar
                        </button>
                        <button wire:click="eliminar({{ $partido->id }})"
                                wire:confirm="¿Eliminar este partido?"
                                class="text-xs text-red-400 hover:text-red-600 px-2 py-1 rounded transition">
                            ✕
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="px-5 py-3 border-t border-gray-100">
            {{ $partidos->links() }}
        </div>
        @endif
    </div>
</div>
