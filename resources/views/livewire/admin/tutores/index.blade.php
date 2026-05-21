<div class="sd-legacy">
    {{-- Encabezado --}}
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Tutores</h1>
        <button wire:click="abrirCrear"
                class="px-4 py-2 rounded-lg text-sm font-semibold text-white transition hover:opacity-90"
                style="background-color: var(--color-primario)">
            + Nuevo tutor
        </button>
    </div>

    {{-- Filtros --}}
    <div style="display:flex; gap:10px; margin-bottom:16px; flex-wrap:wrap; align-items:center">
        <input wire:model.live.debounce.300ms="buscar" type="text"
               placeholder="Buscar por nombre…"
               style="flex:1; min-width:220px"
               class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none">
    </div>

    {{-- Formulario modal --}}
    @if($mostrarForm)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg mx-4" wire:click.stop>
            <div class="px-6 py-5 border-b border-gray-100">
                <h2 class="text-base font-semibold text-gray-800">
                    {{ $editandoId ? 'Editar tutor' : 'Nuevo tutor' }}
                </h2>
            </div>
            <form wire:submit="guardar" class="px-6 py-5 space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium text-gray-600 mb-1">Nombre completo *</label>
                        <input wire:model="nombre" type="text"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none @error('nombre') border-red-400 @enderror">
                        @error('nombre') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Teléfono / WhatsApp</label>
                        <input wire:model="telefono" type="tel"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Parentesco</label>
                        <select wire:model="parentesco"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none bg-white">
                            <option value="">Seleccionar…</option>
                            @foreach(['Papá','Mamá','Tutor legal','Abuelo/a','Tío/a','Otro'] as $p)
                                <option value="{{ $p }}">{{ $p }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium text-gray-600 mb-1">Correo electrónico</label>
                        <input wire:model="email" type="email"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none @error('email') border-red-400 @enderror">
                        @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div style="grid-column: 1 / -1">
                        <label class="block text-xs font-medium text-gray-600 mb-1">Notas</label>
                        <textarea wire:model="notas" rows="2"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none resize-none"></textarea>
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
        @if($tutores->isEmpty())
            <p class="text-center text-gray-400 py-12 text-sm">Sin tutores registrados.</p>
        @else
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Nombre</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Parentesco</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Teléfono</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Correo</th>
                    <th class="text-center px-5 py-3 font-semibold text-gray-600">Jugadores</th>
                    <th class="text-right px-5 py-3 font-semibold text-gray-600">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($tutores as $tutor)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-5 py-3 font-medium text-gray-800">{{ $tutor->nombre }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $tutor->parentesco ?? '—' }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $tutor->telefono ?? '—' }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $tutor->email ?? '—' }}</td>
                    <td class="px-5 py-3 text-center">
                        <span class="inline-flex items-center justify-center h-6 w-6 rounded-full text-xs font-semibold text-white"
                              style="background-color: var(--color-primario)">
                            {{ $tutor->jugadores_count }}
                        </span>
                    </td>
                    <td class="px-5 py-3 text-right">
                        <button wire:click="editar({{ $tutor->id }})"
                                class="text-xs font-medium px-3 py-1.5 rounded-lg transition hover:opacity-80"
                                style="color: var(--color-primario)">
                            Editar
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="px-5 py-3 border-t border-gray-100">
            {{ $tutores->links() }}
        </div>
        @endif
    </div>
</div>
