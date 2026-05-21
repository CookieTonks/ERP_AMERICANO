<div class="sd-legacy">
    {{-- Encabezado --}}
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Jugadores</h1>
        <button wire:click="abrirCrear"
                class="px-4 py-2 rounded-lg text-sm font-semibold text-white transition hover:opacity-90"
                style="background-color: var(--color-primario)">
            + Nuevo jugador
        </button>
    </div>

    {{-- Filtros --}}
    <div style="display:flex; gap:10px; margin-bottom:16px; flex-wrap:wrap; align-items:center">
        <input wire:model.live.debounce.300ms="buscar" type="text"
               placeholder="Buscar por nombre…"
               style="flex:1; min-width:220px"
               class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none">
        <select wire:model.live="filtroCategoria"
                style="min-width:170px"
                class="px-4 py-2 border border-gray-300 rounded-lg text-sm bg-white focus:outline-none">
            <option value="">Todas las categorías</option>
            @foreach($categorias as $cat)
                <option value="{{ $cat->id }}">{{ $cat->nombre }}</option>
            @endforeach
        </select>
    </div>

    {{-- Modal formulario --}}
    @if($mostrarForm)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 overflow-y-auto py-6">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl mx-4" wire:click.stop>
            <div class="px-6 py-5 border-b border-gray-100">
                <h2 class="text-base font-semibold text-gray-800">
                    {{ $editandoId ? 'Editar jugador' : 'Nuevo jugador' }}
                </h2>
            </div>
            <form wire:submit="guardar" class="px-6 py-5 space-y-5">

                {{-- Datos personales --}}
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-3">Datos personales</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-medium text-gray-600 mb-1">Nombre completo *</label>
                            <input wire:model="nombre" type="text"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none @error('nombre') border-red-400 @enderror">
                            @error('nombre') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Fecha de nacimiento</label>
                            <input wire:model="fecha_nacimiento" type="date"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none @error('fecha_nacimiento') border-red-400 @enderror">
                            @error('fecha_nacimiento') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <p style="font-size:11px; font-weight:700; letter-spacing:.06em; text-transform:uppercase; color:var(--sd-muted); margin-bottom:10px">Foto del jugador</p>
                            <div style="display:flex; align-items:center; gap:14px">

                                {{-- Avatar preview --}}
                                <div style="position:relative; width:68px; height:68px; border-radius:50%; overflow:hidden;
                                            flex-shrink:0; border:2px solid var(--sd-line);
                                            background:color-mix(in srgb,var(--sd-fg) 8%,var(--sd-panel));
                                            display:flex; align-items:center; justify-content:center">
                                    @if($foto)
                                        <img src="{{ $foto->temporaryUrl() }}" style="width:100%;height:100%;object-fit:cover">
                                    @elseif($fotoActual)
                                        <img src="{{ Storage::url($fotoActual) }}" style="width:100%;height:100%;object-fit:cover">
                                    @else
                                        <svg style="width:28px;height:28px;color:var(--sd-muted)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                    @endif
                                    {{-- Loading spinner --}}
                                    <div wire:loading wire:target="foto"
                                         style="position:absolute;inset:0;background:rgba(0,0,0,.55);display:flex;align-items:center;justify-content:center">
                                        <div style="width:20px;height:20px;border-radius:50%;border:2.5px solid rgba(255,255,255,.3);border-top-color:#fff;animation:sd-spin .7s linear infinite"></div>
                                    </div>
                                </div>

                                {{-- Drop zone --}}
                                <label style="flex:1; display:block; padding:12px 14px; border:1.5px dashed var(--sd-line);
                                              border-radius:12px; cursor:pointer; text-align:center;
                                              transition:border-color .15s, background .15s;
                                              background:color-mix(in srgb,var(--sd-fg) 3%,var(--sd-panel))"
                                       onmouseover="this.style.borderColor='var(--color-primario)';this.style.background='color-mix(in srgb,var(--color-primario) 7%,var(--sd-panel))'"
                                       onmouseout="this.style.borderColor='var(--sd-line)';this.style.background='color-mix(in srgb,var(--sd-fg) 3%,var(--sd-panel))'">
                                    <input wire:model="foto" type="file" accept="image/*" style="display:none">
                                    <svg style="width:18px;height:18px;color:var(--sd-muted);margin:0 auto 5px" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                              d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                    </svg>
                                    <p style="font-size:12px;font-weight:600;color:var(--sd-fg)">
                                        {{ $foto ? 'Foto seleccionada ✓' : ($fotoActual ? 'Cambiar foto' : 'Subir foto') }}
                                    </p>
                                    <p style="font-size:11px;color:var(--sd-muted);margin-top:2px">JPG, PNG · máx 2 MB</p>
                                </label>
                            </div>
                            @error('foto') <p style="font-size:11px;color:var(--sd-status-lost);margin-top:6px">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                {{-- Asignación --}}
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-3">Asignación</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Tutor responsable *</label>
                            <select wire:model="tutor_id"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white focus:outline-none @error('tutor_id') border-red-400 @enderror">
                                <option value="0">Seleccionar tutor…</option>
                                @foreach($tutores as $tutor)
                                    <option value="{{ $tutor->id }}">{{ $tutor->nombre }}</option>
                                @endforeach
                            </select>
                            @error('tutor_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Categoría (temporada activa) *</label>
                            <select wire:model="categoria_id"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white focus:outline-none @error('categoria_id') border-red-400 @enderror">
                                <option value="0">Seleccionar categoría…</option>
                                @foreach($categorias as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->nombre }}</option>
                                @endforeach
                            </select>
                            @error('categoria_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                {{-- Acceso (opcional) --}}
                {{-- ── Acceso al portal ── --}}
                <div style="border: 1.5px solid var(--sd-line); border-radius: 14px; overflow: hidden">
                    {{-- Toggle row --}}
                    <label style="display:flex; align-items:center; justify-content:space-between; padding:14px 16px; cursor:pointer; gap:12px; user-select:none">
                        <div>
                            <p style="font-size:13.5px; font-weight:700; color:var(--sd-fg); line-height:1.2">Acceso al portal</p>
                            <p style="font-size:11.5px; color:var(--sd-muted); margin-top:3px">Genera usuario y contraseña para jugador / tutor</p>
                        </div>
                        {{-- Toggle visual --}}
                        <div style="position:relative; flex-shrink:0; width:44px; height:26px">
                            <input wire:model.live="crearAcceso" type="checkbox"
                                   style="position:absolute; inset:0; opacity:0; width:100%; height:100%; margin:0; cursor:pointer; z-index:1">
                            <div style="position:absolute; inset:0; border-radius:999px; transition:background .2s;
                                        background:{{ $crearAcceso ? 'var(--color-primario)' : 'var(--sd-line)' }}">
                                <div style="position:absolute; top:3px; width:20px; height:20px; border-radius:50%;
                                            background:#fff; box-shadow:0 1px 4px rgba(0,0,0,.25); transition:left .2s;
                                            left:{{ $crearAcceso ? '21px' : '3px' }}"></div>
                            </div>
                        </div>
                    </label>
                    {{-- Campos expandibles --}}
                    @if($crearAcceso)
                    <div style="padding:16px; border-top:1px solid var(--sd-line); display:grid; grid-template-columns:1fr 1fr; gap:14px">
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Correo de acceso *</label>
                            <input wire:model="acceso_email" type="email"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none @error('acceso_email') border-red-400 @enderror">
                            @error('acceso_email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">
                                Contraseña {{ $editandoId ? '(dejar vacío para no cambiar)' : '*' }}
                            </label>
                            <input wire:model="acceso_password" type="password"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none @error('acceso_password') border-red-400 @enderror">
                            @error('acceso_password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    @endif
                </div>

                <div class="flex justify-end gap-2 pt-1">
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

    {{-- Modal inscripción --}}
    @if($mostrarInscripcion)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm mx-4" wire:click.stop>
            <div class="px-6 py-5 border-b border-gray-100">
                <h2 class="text-base font-semibold text-gray-800">Inscribir a temporada</h2>
                <p class="text-xs text-gray-400 mt-0.5">{{ $inscribiendoNombre }}</p>
            </div>
            <form wire:submit="guardarInscripcion" class="px-6 py-5 space-y-4">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Temporada *</label>
                    <select wire:model="ins_temporada_id"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none bg-white @error('ins_temporada_id') border-red-400 @enderror">
                        <option value="">Seleccionar…</option>
                        @foreach($temporadas as $t)
                            <option value="{{ $t->id }}">{{ $t->nombre }}</option>
                        @endforeach
                    </select>
                    @error('ins_temporada_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Categoría *</label>
                    <select wire:model="ins_categoria_id"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none bg-white @error('ins_categoria_id') border-red-400 @enderror">
                        <option value="">Seleccionar…</option>
                        @foreach($categorias as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->nombre }}</option>
                        @endforeach
                    </select>
                    @error('ins_categoria_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="flex justify-end gap-2 pt-1">
                    <button type="button" wire:click="cancelarInscripcion"
                            class="px-4 py-2 rounded-lg text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 transition">
                        Cancelar
                    </button>
                    <button type="submit"
                            class="px-5 py-2 rounded-lg text-sm font-semibold text-white transition hover:opacity-90"
                            style="background-color: var(--color-primario)">
                        <span wire:loading.remove wire:target="guardarInscripcion">Inscribir</span>
                        <span wire:loading wire:target="guardarInscripcion">Guardando…</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    {{-- Tabla --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        @if($jugadores->isEmpty())
            <p class="text-center text-gray-400 py-12 text-sm">Sin jugadores registrados.</p>
        @else
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Jugador</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Categoría</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Tutor</th>
                    <th class="text-center px-5 py-3 font-semibold text-gray-600">Edad</th>
                    <th class="text-center px-5 py-3 font-semibold text-gray-600">Acceso</th>
                    <th class="text-right px-5 py-3 font-semibold text-gray-600">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($jugadores as $jugador)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-3">
                            @if($jugador->foto)
                                <img src="{{ Storage::url($jugador->foto) }}"
                                     class="h-8 w-8 rounded-full object-cover border border-gray-200">
                            @else
                                <div class="h-8 w-8 rounded-full flex items-center justify-center text-xs font-bold text-white flex-shrink-0"
                                     style="background-color: var(--color-primario)">
                                    {{ strtoupper(substr($jugador->nombre, 0, 1)) }}
                                </div>
                            @endif
                            <span class="font-medium text-gray-800">{{ $jugador->nombre }}</span>
                        </div>
                    </td>
                    <td class="px-5 py-3">
                        @if($jugador->temporadaActual)
                            <span style="display:inline-block; padding:3px 10px; border-radius:999px; font-size:11px; font-weight:600; white-space:nowrap; background-color: color-mix(in srgb, var(--color-primario) 14%, var(--sd-line)); color: var(--color-primario)">
                                {{ $jugador->temporadaActual->categoria->nombre }}
                            </span>
                        @else
                            <span class="text-gray-400 text-xs">Sin asignar</span>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-gray-600">{{ $jugador->tutor->nombre }}</td>
                    <td class="px-5 py-3 text-center text-gray-600">
                        {{ $jugador->edad() !== null ? $jugador->edad() . ' años' : '—' }}
                    </td>
                    <td class="px-5 py-3 text-center">
                        @if($jugador->user_id)
                            <span style="display:inline-block; padding:3px 10px; border-radius:999px; font-size:11px; font-weight:600; white-space:nowrap; background-color:color-mix(in srgb, var(--sd-status-won) 15%, var(--sd-line)); color:var(--sd-status-won)">Sí</span>
                        @else
                            <span class="text-gray-300 text-xs">—</span>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-right whitespace-nowrap">
                        <button wire:click="abrirInscripcion({{ $jugador->id }})"
                                class="text-xs font-medium px-3 py-1.5 rounded-lg transition hover:opacity-80"
                                style="background-color: var(--color-primario); color: var(--color-acento)">
                            {{ $jugador->temporadaActual ? 'Reinscribir' : 'Inscribir' }}
                        </button>
                        <button wire:click="editar({{ $jugador->id }})"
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
            {{ $jugadores->links() }}
        </div>
        @endif
    </div>
</div>
