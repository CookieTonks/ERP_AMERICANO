<div class="sd-legacy">

    {{-- Encabezado --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Equipo & Colores</h1>
            <p class="text-sm text-gray-500 mt-1">Identidad visual del sistema.</p>
        </div>
        <button form="form-equipo" type="submit"
                class="px-4 py-2 rounded-lg text-sm font-semibold text-white transition hover:opacity-90"
                style="background-color: var(--color-primario)">
            <span wire:loading.remove wire:target="guardar">Guardar cambios</span>
            <span wire:loading wire:target="guardar">Guardando…</span>
        </button>
    </div>

    <form id="form-equipo" wire:submit="guardar" style="padding-bottom:40px">
        <div style="display:grid; grid-template-columns:1fr 2fr; gap:24px; align-items:start">

            {{-- ── Columna izquierda: Identidad ── --}}
            <div style="display:flex; flex-direction:column; gap:20px">

                {{-- Logo --}}
                <div class="bg-white rounded-xl border border-gray-200" style="padding:32px">
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-5">Logo</p>

                    {{-- Preview grande centrado --}}
                    <div style="display:flex; justify-content:center; margin-bottom:16px">
                        <div style="position:relative; width:96px; height:96px; border-radius:16px; overflow:hidden;
                                    border:2px solid var(--sd-line);
                                    background:color-mix(in srgb,var(--sd-fg) 5%,var(--sd-panel));
                                    display:flex; align-items:center; justify-content:center">
                            @if($logo)
                                <img src="{{ $logo->temporaryUrl() }}" style="width:100%;height:100%;object-fit:contain">
                            @elseif($logoActual)
                                <img src="{{ Storage::url($logoActual) }}" style="width:100%;height:100%;object-fit:contain">
                            @else
                                <svg style="width:32px;height:32px;color:var(--sd-muted)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                          d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            @endif
                            <div wire:loading wire:target="logo"
                                 style="position:absolute;inset:0;background:rgba(0,0,0,.55);display:flex;align-items:center;justify-content:center">
                                <div style="width:20px;height:20px;border-radius:50%;border:2.5px solid rgba(255,255,255,.3);border-top-color:#fff;animation:sd-spin .7s linear infinite"></div>
                            </div>
                        </div>
                    </div>

                    {{-- Drop zone --}}
                    <label style="display:block; padding:12px; border:1.5px dashed var(--sd-line);
                                  border-radius:10px; cursor:pointer; text-align:center;
                                  transition:border-color .15s, background .15s;
                                  background:color-mix(in srgb,var(--sd-fg) 3%,var(--sd-panel))"
                           onmouseover="this.style.borderColor='var(--color-primario)';this.style.background='color-mix(in srgb,var(--color-primario) 7%,var(--sd-panel))'"
                           onmouseout="this.style.borderColor='var(--sd-line)';this.style.background='color-mix(in srgb,var(--sd-fg) 3%,var(--sd-panel))'">
                        <input wire:model="logo" type="file" accept="image/*" style="display:none">
                        <p style="font-size:12px;font-weight:600;color:var(--sd-fg)">
                            {{ $logo ? 'Imagen seleccionada ✓' : ($logoActual ? 'Cambiar logo' : 'Subir logo') }}
                        </p>
                        <p style="font-size:11px;color:var(--sd-muted);margin-top:2px">PNG, JPG · máx 2 MB</p>
                    </label>
                    @error('logo') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror
                </div>

                {{-- Nombre --}}
                <div class="bg-white rounded-xl border border-gray-200" style="padding:32px">
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-5">Nombre</p>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Nombre del equipo *</label>
                    <input wire:model="nombre" type="text"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none
                                  @error('nombre') border-red-400 @enderror">
                    @error('nombre') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

            </div>

            {{-- ── Columna derecha: Colores ── --}}
            <div style="display:flex; flex-direction:column; gap:20px">

                {{-- Paleta --}}
                <div class="bg-white rounded-xl border border-gray-200" style="padding:32px">
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-5">Paleta de colores</p>

                    <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:20px">

                        {{-- Primario --}}
                        <div>
                            <label style="display:block; font-size:11px; font-weight:600; color:var(--sd-muted); text-transform:uppercase; letter-spacing:.06em; margin-bottom:10px">
                                Primario
                            </label>
                            <label style="display:block; cursor:pointer; position:relative">
                                <div style="width:100%; height:72px; border-radius:12px; border:2px solid var(--sd-line);
                                            background:{{ $color_primario }}; transition:border-color .15s"
                                     onmouseover="this.style.borderColor='var(--sd-fg)'"
                                     onmouseout="this.style.borderColor='var(--sd-line)'"></div>
                                <input wire:model.live="color_primario" type="color"
                                       style="position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%">
                            </label>
                            <input wire:model.live="color_primario" type="text" maxlength="7"
                                   class="w-full mt-2 px-3 py-2 border border-gray-300 rounded-lg text-sm font-mono focus:outline-none
                                          @error('color_primario') border-red-400 @enderror">
                            <p style="font-size:11px;color:var(--sd-muted);margin-top:4px">Sidebar · botones</p>
                            @error('color_primario') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Secundario --}}
                        <div>
                            <label style="display:block; font-size:11px; font-weight:600; color:var(--sd-muted); text-transform:uppercase; letter-spacing:.06em; margin-bottom:10px">
                                Secundario
                            </label>
                            <label style="display:block; cursor:pointer; position:relative">
                                <div style="width:100%; height:72px; border-radius:12px; border:2px solid var(--sd-line);
                                            background:{{ $color_secundario }}; transition:border-color .15s"
                                     onmouseover="this.style.borderColor='var(--sd-fg)'"
                                     onmouseout="this.style.borderColor='var(--sd-line)'"></div>
                                <input wire:model.live="color_secundario" type="color"
                                       style="position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%">
                            </label>
                            <input wire:model.live="color_secundario" type="text" maxlength="7"
                                   class="w-full mt-2 px-3 py-2 border border-gray-300 rounded-lg text-sm font-mono focus:outline-none
                                          @error('color_secundario') border-red-400 @enderror">
                            <p style="font-size:11px;color:var(--sd-muted);margin-top:4px">Acentos · badges</p>
                            @error('color_secundario') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Acento --}}
                        <div>
                            <label style="display:block; font-size:11px; font-weight:600; color:var(--sd-muted); text-transform:uppercase; letter-spacing:.06em; margin-bottom:10px">
                                Acento
                            </label>
                            <label style="display:block; cursor:pointer; position:relative">
                                <div style="width:100%; height:72px; border-radius:12px; border:2px solid var(--sd-line);
                                            background:{{ $color_acento }}; transition:border-color .15s"
                                     onmouseover="this.style.borderColor='var(--sd-fg)'"
                                     onmouseout="this.style.borderColor='var(--sd-line)'"></div>
                                <input wire:model.live="color_acento" type="color"
                                       style="position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%">
                            </label>
                            <input wire:model.live="color_acento" type="text" maxlength="7"
                                   class="w-full mt-2 px-3 py-2 border border-gray-300 rounded-lg text-sm font-mono focus:outline-none
                                          @error('color_acento') border-red-400 @enderror">
                            <p style="font-size:11px;color:var(--sd-muted);margin-top:4px">Texto sobre oscuro</p>
                            @error('color_acento') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                    </div>
                </div>

                {{-- Vista previa --}}
                <div class="bg-white rounded-xl border border-gray-200" style="padding:32px">
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-5">Vista previa</p>

                    {{-- Mini sidebar mockup --}}
                    <div style="display:flex; gap:12px; align-items:stretch; height:130px; border-radius:12px; overflow:hidden; border:1px solid var(--sd-line)">

                        {{-- Sidebar fake --}}
                        <div style="width:110px; flex-shrink:0; background:{{ $color_primario }}; padding:12px 10px; display:flex; flex-direction:column; gap:6px">
                            <div style="height:8px; border-radius:4px; background:{{ $color_acento }}; opacity:.9; width:70%"></div>
                            <div style="height:6px; border-radius:4px; background:{{ $color_acento }}; opacity:.35; width:90%; margin-top:4px"></div>
                            <div style="height:6px; border-radius:4px; background:{{ $color_acento }}; opacity:.35; width:75%"></div>
                            <div style="height:6px; border-radius:4px; background:{{ $color_secundario }}; opacity:.9; width:85%; margin-top:2px"></div>
                            <div style="height:6px; border-radius:4px; background:{{ $color_acento }}; opacity:.35; width:70%"></div>
                        </div>

                        {{-- Content fake --}}
                        <div style="flex:1; background:var(--sd-bg); padding:14px 12px; display:flex; flex-direction:column; gap:8px">
                            <div style="display:flex; gap:8px; align-items:center">
                                <div style="height:22px; padding:0 10px; border-radius:6px; background:{{ $color_primario }}; display:flex; align-items:center">
                                    <div style="height:6px; width:40px; border-radius:3px; background:{{ $color_acento }}; opacity:.9"></div>
                                </div>
                                <div style="height:22px; padding:0 10px; border-radius:6px; background:{{ $color_secundario }}; display:flex; align-items:center">
                                    <div style="height:6px; width:28px; border-radius:3px; background:{{ $color_primario }}; opacity:.9"></div>
                                </div>
                            </div>
                            <div style="flex:1; border-radius:8px; background:var(--sd-panel); border:1px solid var(--sd-line); padding:8px 10px; display:flex; flex-direction:column; gap:5px">
                                <div style="height:5px; border-radius:3px; background:var(--sd-line); width:60%"></div>
                                <div style="height:5px; border-radius:3px; background:var(--sd-line); width:85%"></div>
                                <div style="height:5px; border-radius:3px; background:var(--sd-line); width:45%"></div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </form>

</div>
