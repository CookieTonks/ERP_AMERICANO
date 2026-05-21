<div class="sd-legacy">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Conceptos de Pago</h1>
        <button wire:click="abrirCrear"
            class="px-4 py-2 rounded-lg text-sm font-semibold text-white transition hover:opacity-90"
            style="background-color: var(--color-primario)">
            + Nuevo concepto
        </button>
    </div>

    {{-- Buscador --}}
    <div style="margin-bottom:16px">
        <input wire:model.live.debounce.300ms="buscar" type="text" placeholder="Buscar concepto…"
            style="width:100%; max-width:320px"
            class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none">
    </div>

    @if($mostrarForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm mx-4" wire:click.stop>
                <div class="px-6 py-5 border-b border-gray-100">
                    <h2 class="text-base font-semibold text-gray-800">
                        {{ $editandoId ? 'Editar concepto' : 'Nuevo concepto' }}
                    </h2>
                </div>
                <form wire:submit="guardar" class="px-6 py-5 space-y-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Nombre *</label>
                        <input wire:model="nombre" type="text" placeholder="Ej. Inscripción, Mensualidad…" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none
                                      @error('nombre') border-red-400 @enderror">
                        @error('nombre') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Monto ($)</label>
                        <input wire:model="monto_sugerido" type="number" step="0.01" min="0" placeholder="0.00" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none
                                      @error('monto_sugerido') border-red-400 @enderror">
                        @error('monto_sugerido') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex justify-end gap-2 pt-1">
                        <button type="button" wire:click="cancelar"
                            class="px-4 py-2 rounded-lg text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 transition">
                            Cancelar
                        </button>
                        <button type="submit"
                            class="px-5 py-2 rounded-lg text-sm font-semibold text-white transition hover:opacity-90"
                            style="background-color: var(--color-primario)">
                            Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        @if($conceptos->isEmpty())
            <p class="text-center text-gray-400 py-10 text-sm">Sin conceptos registrados.</p>
        @else
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="text-left px-6 py-3 font-semibold text-gray-600">Nombre</th>
                        <th class="text-right px-6 py-3 font-semibold text-gray-600">Monto sugerido</th>
                        <th class="text-center px-6 py-3 font-semibold text-gray-600">Estado</th>
                        <th class="text-right px-6 py-3 font-semibold text-gray-600">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($conceptos as $concepto)
                            <tr class="hover:bg-gray-50 transition {{ !$concepto->activo ? 'opacity-50' : '' }}">
                                <td class="px-6 py-4 font-medium text-gray-800">{{ $concepto->nombre }}</td>
                                <td class="px-6 py-4 text-right text-gray-700">
                                    ${{ number_format($concepto->monto_sugerido, 2) }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span wire:click="toggleActivo({{ $concepto->id }})"
                                        style="display:inline-block; padding:3px 10px; border-radius:999px; font-size:11px; font-weight:600; white-space:nowrap; cursor:pointer;
                                                 {{ $concepto->activo
                        ? 'background-color:color-mix(in srgb,var(--sd-status-won) 15%,var(--sd-line));color:var(--sd-status-won)'
                        : 'background-color:color-mix(in srgb,var(--sd-muted) 15%,var(--sd-line));color:var(--sd-muted)' }}">
                                        {{ $concepto->activo ? 'Activo' : 'Inactivo' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <button wire:click="editar({{ $concepto->id }})"
                                        class="text-xs font-medium px-3 py-1.5 rounded-lg transition hover:opacity-80"
                                        style="color: var(--color-primario)">
                                        Editar
                                    </button>
                                </td>
                            </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>