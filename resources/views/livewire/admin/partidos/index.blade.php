<div class="sd-legacy">
    {{-- Encabezado --}}
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Partidos</h1>
        <div style="display:flex;gap:8px;align-items:center">
            {{-- Toggle vista --}}
            <div style="display:inline-flex;border:1px solid var(--sd-line,#e6e3da);border-radius:8px;overflow:hidden;background:#fff">
                <button wire:click="$set('vista','tabla')"
                        style="display:inline-flex;align-items:center;gap:5px;padding:6px 14px;font:600 12px var(--sd-font-ui,'Manrope',sans-serif);border:none;cursor:pointer;transition:background .12s,color .12s;{{ $vista==='tabla' ? 'background:var(--color-primario);color:#fff' : 'background:transparent;color:#6b6963' }}">
                    <svg width="13" height="13" viewBox="0 0 16 16" fill="none"><rect x="1" y="1" width="14" height="6" rx="1.5" stroke="currentColor" stroke-width="1.5"/><rect x="1" y="9" width="14" height="6" rx="1.5" stroke="currentColor" stroke-width="1.5"/></svg>
                    Tabla
                </button>
                <button wire:click="$set('vista','calendario')"
                        style="display:inline-flex;align-items:center;gap:5px;padding:6px 14px;font:600 12px var(--sd-font-ui,'Manrope',sans-serif);border:none;border-left:1px solid var(--sd-line,#e6e3da);cursor:pointer;transition:background .12s,color .12s;{{ $vista==='calendario' ? 'background:var(--color-primario);color:#fff' : 'background:transparent;color:#6b6963' }}">
                    <svg width="13" height="13" viewBox="0 0 16 16" fill="none"><rect x="1" y="2" width="14" height="13" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M1 6h14" stroke="currentColor" stroke-width="1.5"/><path d="M5 1v2M11 1v2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                    Calendario
                </button>
            </div>
            <button wire:click="abrirCrear"
                    class="px-4 py-2 rounded-lg text-sm font-semibold text-white transition hover:opacity-90"
                    style="background-color: var(--color-primario)">
                + Nuevo partido
            </button>
        </div>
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
    @if($vista === 'tabla')
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        @if($partidos->isEmpty())
            <p class="text-center text-gray-400 py-12 text-sm">Sin partidos registrados.</p>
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
                        <button wire:click="sort('fecha')" style="{{ $btn }}">Fecha <span style="font-size:9px;color:{{ $sc('fecha') }}">{{ $si('fecha') }}</span></button>
                    </th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">
                        <button wire:click="sort('torneo')" style="{{ $btn }}">Torneo <span style="font-size:9px;color:{{ $sc('torneo') }}">{{ $si('torneo') }}</span></button>
                    </th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">
                        <button wire:click="sort('rival')" style="{{ $btn }}">Rival <span style="font-size:9px;color:{{ $sc('rival') }}">{{ $si('rival') }}</span></button>
                    </th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">
                        <button wire:click="sort('lugar')" style="{{ $btn }}">Lugar <span style="font-size:9px;color:{{ $sc('lugar') }}">{{ $si('lugar') }}</span></button>
                    </th>
                    <th class="text-center px-5 py-3 font-semibold text-gray-600">
                        <button wire:click="sort('resultado')" style="{{ $btn }}">Resultado <span style="font-size:9px;color:{{ $sc('resultado') }}">{{ $si('resultado') }}</span></button>
                    </th>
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
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $partidos->links('vendor.pagination.sd') }}
        </div>
        @endif
    </div>

    @else
    {{-- Calendario --}}
    @php
        $mesDate   = \Carbon\Carbon::createFromFormat('Y-m', $calMes);
        $meses     = ['','Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
        $mesNombre = $meses[(int)$mesDate->format('m')] . ' ' . $mesDate->format('Y');
        $cursor    = $mesDate->copy()->startOfMonth()->startOfWeek(\Carbon\Carbon::MONDAY);
        $fin       = $mesDate->copy()->endOfMonth()->endOfWeek(\Carbon\Carbon::SUNDAY);
        $hoy       = now()->format('Y-m-d');
        $diasSem   = ['Lu','Ma','Mi','Ju','Vi','Sá','Do'];
        $colores   = [
            'ganado'    => ['bg'=>'#dcfce7','fg'=>'#16a34a'],
            'perdido'   => ['bg'=>'#fee2e2','fg'=>'#dc2626'],
            'empate'    => ['bg'=>'#fef9c3','fg'=>'#ca8a04'],
            'cancelado' => ['bg'=>'#f4f4f5','fg'=>'#71717a'],
            'pendiente' => ['bg'=>'#dbeafe','fg'=>'#2563eb'],
        ];
    @endphp
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

        {{-- Nav mes --}}
        <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 20px;border-bottom:1px solid #e6e3da">
            <button wire:click="calAnterior"
                    style="display:grid;place-items:center;width:32px;height:32px;border-radius:8px;border:1px solid #e6e3da;background:#fff;cursor:pointer;font-size:18px;font-weight:600;color:#6b6963;transition:background .12s"
                    onmouseover="this.style.background='#f5f4f0'" onmouseout="this.style.background='#fff'">‹</button>
            <span style="font:700 15px var(--sd-font-ui,'Manrope',sans-serif);color:#0c0c0d;letter-spacing:-.01em">{{ $mesNombre }}</span>
            <button wire:click="calSiguiente"
                    style="display:grid;place-items:center;width:32px;height:32px;border-radius:8px;border:1px solid #e6e3da;background:#fff;cursor:pointer;font-size:18px;font-weight:600;color:#6b6963;transition:background .12s"
                    onmouseover="this.style.background='#f5f4f0'" onmouseout="this.style.background='#fff'">›</button>
        </div>

        {{-- Cabecera días --}}
        <div style="display:grid;grid-template-columns:repeat(7,1fr);background:#f9fafb;border-bottom:1px solid #e6e3da">
            @foreach($diasSem as $d)
                <div style="padding:8px 4px;text-align:center;font:700 10.5px var(--sd-font-ui,'Manrope',sans-serif);color:#9ca3af;letter-spacing:.06em;text-transform:uppercase">{{ $d }}</div>
            @endforeach
        </div>

        {{-- Grid días --}}
        <div style="display:grid;grid-template-columns:repeat(7,1fr)">
            @while($cursor->lte($fin))
            @php
                $key      = $cursor->format('Y-m-d');
                $esMes    = (int)$cursor->format('m') === (int)$mesDate->format('m');
                $esHoy    = $key === $hoy;
                $psDia    = $partidosCal->get($key, collect());
                $bgCelda  = !$esMes ? '#fafafa' : ($esHoy ? 'color-mix(in srgb,var(--color-primario) 6%,white)' : '#fff');
            @endphp
            <div style="min-height:115px;padding:8px 10px;border-right:1px solid #f0ede6;border-bottom:1px solid #f0ede6;background:{{ $bgCelda }}">
                <span style="display:inline-flex;align-items:center;justify-content:center;width:24px;height:24px;border-radius:50%;font:{{ $esHoy?'700':'500' }} 12px var(--sd-font-ui,'Manrope',sans-serif);{{ $esHoy ? 'background:var(--color-primario);color:#fff' : 'color:'.($esMes?'#374151':'#d1d5db') }}">
                    {{ $cursor->day }}
                </span>
                @foreach($psDia as $p)
                @php $c = $colores[$p->resultado] ?? $colores['pendiente']; @endphp
                <div style="margin-top:3px;padding:2px 5px;border-radius:4px;font-size:10px;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;background:{{ $c['bg'] }};color:{{ $c['fg'] }};cursor:default"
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
</div>
