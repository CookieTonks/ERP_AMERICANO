<div class="sd-legacy">
    {{-- Encabezado --}}
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Torneos</h1>
        <button wire:click="abrirCrear"
                class="px-4 py-2 rounded-lg text-sm font-semibold text-white transition hover:opacity-90"
                style="background-color: var(--color-primario)">
            + Nuevo torneo
        </button>
    </div>

    {{-- Filtros --}}
    <div style="display:flex; gap:10px; margin-bottom:16px; flex-wrap:wrap; align-items:center">
        <input wire:model.live.debounce.300ms="buscar" type="text"
               placeholder="Buscar por nombre…"
               style="flex:1; min-width:220px"
               class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none">
        <select wire:model.live="filtroCategoria"
                style="min-width:160px"
                class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none bg-white">
            <option value="">Todas las categorías</option>
            @foreach($categorias as $c)
                <option value="{{ $c->id }}">{{ $c->nombre }}</option>
            @endforeach
        </select>
        <select wire:model.live="filtroTemporada"
                style="min-width:160px"
                class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none bg-white">
            <option value="">Todas las temporadas</option>
            @foreach($temporadas as $t)
                <option value="{{ $t->id }}">{{ $t->nombre }}</option>
            @endforeach
        </select>
    </div>

    {{-- Formulario modal --}}
    @if($mostrarForm)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg mx-4" wire:click.stop>
            <div class="px-6 py-5 border-b border-gray-100">
                <h2 class="text-base font-semibold text-gray-800">
                    {{ $editandoId ? 'Editar torneo' : 'Nuevo torneo' }}
                </h2>
            </div>
            <form wire:submit="guardar" class="px-6 py-5 space-y-4">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Nombre del torneo *</label>
                    <input wire:model="nombre" type="text"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none @error('nombre') border-red-400 @enderror">
                    @error('nombre') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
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
                        <label class="block text-xs font-medium text-gray-600 mb-1">Categoría *</label>
                        <select wire:model="categoria_id"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none bg-white @error('categoria_id') border-red-400 @enderror">
                            <option value="">Seleccionar…</option>
                            @foreach($categorias as $c)
                                <option value="{{ $c->id }}">{{ $c->nombre }}</option>
                            @endforeach
                        </select>
                        @error('categoria_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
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
        @if($torneos->isEmpty())
            <p class="text-center text-gray-400 py-12 text-sm">Sin torneos registrados.</p>
        @else
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                @php
                    $si = fn($col) => $sortBy === $col ? ($sortDir === 'asc' ? '▲' : '▼') : '⇅';
                    $sc = fn($col) => $sortBy === $col ? 'var(--color-primario)' : '#d1d5db';
                    $btn = 'display:inline-flex;align-items:center;gap:4px;font:600 13px inherit;background:none;border:none;cursor:pointer;color:inherit;padding:0;white-space:nowrap';
                @endphp
                <tr>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">
                        <button wire:click="sort('nombre')" style="{{ $btn }}">Nombre <span style="font-size:9px;color:{{ $sc('nombre') }}">{{ $si('nombre') }}</span></button>
                    </th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">
                        <button wire:click="sort('temporada')" style="{{ $btn }}">Temporada <span style="font-size:9px;color:{{ $sc('temporada') }}">{{ $si('temporada') }}</span></button>
                    </th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">
                        <button wire:click="sort('categoria')" style="{{ $btn }}">Categoría <span style="font-size:9px;color:{{ $sc('categoria') }}">{{ $si('categoria') }}</span></button>
                    </th>
                    <th class="text-center px-5 py-3 font-semibold text-gray-600">
                        <button wire:click="sort('partidos_count')" style="{{ $btn }}">Partidos <span style="font-size:9px;color:{{ $sc('partidos_count') }}">{{ $si('partidos_count') }}</span></button>
                    </th>
                    <th class="text-right px-5 py-3 font-semibold text-gray-600">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($torneos as $torneo)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-5 py-3 font-medium text-gray-800">{{ $torneo->nombre }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $torneo->temporada->nombre ?? '—' }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $torneo->categoria->nombre ?? '—' }}</td>
                    <td class="px-5 py-3 text-center">
                        <span class="inline-flex items-center justify-center h-6 w-6 rounded-full text-xs font-semibold text-white"
                              style="background-color: var(--color-primario)">
                            {{ $torneo->partidos_count }}
                        </span>
                    </td>
                    <td class="px-5 py-3 text-right flex items-center justify-end gap-1">
                        <button wire:click="editar({{ $torneo->id }})"
                                class="text-xs font-medium px-3 py-1.5 rounded-lg transition hover:opacity-80"
                                style="color: var(--color-primario)">
                            Editar
                        </button>
                        @if($torneo->partidos_count === 0)
                        <button wire:click="eliminar({{ $torneo->id }})"
                                wire:confirm="¿Eliminar este torneo?"
                                class="text-xs text-red-400 hover:text-red-600 px-2 py-1 rounded transition">
                            ✕
                        </button>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $torneos->links('vendor.pagination.sd') }}
        </div>
        @endif
    </div>
</div>
