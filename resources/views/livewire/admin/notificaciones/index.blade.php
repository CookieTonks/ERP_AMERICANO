<div class="sd-legacy">
    {{-- Escucha el evento para abrir WhatsApp --}}
    @script
    <script>
        $wire.on('abrir-url', ({ url }) => window.open(url, '_blank'));
    </script>
    @endscript

    {{-- Encabezado --}}
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:20px">
        <h1 class="text-2xl font-bold text-gray-800">Notificaciones</h1>
        @if($tab === 'enviar' && $tutoresData->isNotEmpty())
            <button wire:click="enviarEmailTodos"
                    wire:confirm="¿Enviar correo recordatorio a TODOS los tutores con saldo pendiente?"
                    wire:loading.attr="disabled"
                    style="padding:8px 18px; border-radius:9px; font-family:var(--sd-font-ui); font-size:12px; font-weight:700;
                           background:var(--color-primario); color:#fff; border:none; cursor:pointer;
                           transition:opacity .15s; white-space:nowrap"
                    onmouseover="this.style.opacity='.85'" onmouseout="this.style.opacity='1'">
                <span wire:loading.remove wire:target="enviarEmailTodos">Notificar a todos por email</span>
                <span wire:loading wire:target="enviarEmailTodos">Enviando…</span>
            </button>
        @endif
    </div>

    {{-- Tabs --}}
    <div style="display:flex; gap:2px; margin-bottom:20px; border-bottom:1px solid var(--sd-line)">
        <button wire:click="switchTab('enviar')"
                style="padding:9px 18px; font-size:13px; font-weight:600; border-radius:8px 8px 0 0; border:none; cursor:pointer; transition:background .15s, color .15s;
                       {{ $tab === 'enviar'
                            ? 'background:var(--sd-panel); color:var(--sd-fg); box-shadow:inset 0 -2px 0 var(--color-primario)'
                            : 'background:transparent; color:var(--sd-muted)' }}">
            Enviar recordatorios
            @if($tutoresData->isNotEmpty())
                <span style="margin-left:6px; display:inline-flex; align-items:center; justify-content:center;
                             min-width:18px; height:18px; padding:0 5px; border-radius:999px; font-size:10px;
                             font-weight:700; background:var(--color-primario); color:#fff">
                    {{ $tutoresData->count() }}
                </span>
            @endif
        </button>
        <button wire:click="switchTab('historial')"
                style="padding:9px 18px; font-size:13px; font-weight:600; border-radius:8px 8px 0 0; border:none; cursor:pointer; transition:background .15s, color .15s;
                       {{ $tab === 'historial'
                            ? 'background:var(--sd-panel); color:var(--sd-fg); box-shadow:inset 0 -2px 0 var(--color-primario)'
                            : 'background:transparent; color:var(--sd-muted)' }}">
            Historial
        </button>
    </div>

    {{-- ═══ TAB ENVIAR ═══ --}}
    @if($tab === 'enviar')
        @if($tutoresData->isEmpty())
            <div style="background:var(--sd-panel); border:1px solid var(--sd-line); border-radius:12px; padding:48px; text-align:center">
                <p style="font-size:32px; margin-bottom:10px">✅</p>
                <p style="font-size:14px; font-weight:700; color:var(--sd-fg)">Todos los jugadores están al corriente</p>
                <p style="font-size:12px; color:var(--sd-muted); margin-top:4px">No hay saldos pendientes que notificar.</p>
            </div>
        @else
            <div style="display:flex; flex-direction:column; gap:12px">
                @foreach($tutoresData as $datos)
                    @php
                        $tutor     = $datos['tutor'];
                        $jugadores = $datos['jugadores'];
                        $totalSaldo = $jugadores->sum('saldo');
                    @endphp
                    <div style="background:var(--sd-panel); border:1px solid var(--sd-line); border-radius:12px; overflow:hidden">

                        {{-- Tutor header --}}
                        <div style="display:flex; align-items:center; justify-content:space-between; padding:14px 18px; border-bottom:1px solid var(--sd-line); flex-wrap:wrap; gap:10px">
                            <div>
                                <p style="font-size:13.5px; font-weight:700; color:var(--sd-fg)">{{ $tutor->nombre }}</p>
                                <div style="display:flex; flex-wrap:wrap; gap:12px; margin-top:3px">
                                    @if($tutor->email)
                                        <span style="font-size:11.5px; color:var(--sd-muted)">✉ {{ $tutor->email }}</span>
                                    @else
                                        <span style="font-size:11.5px; color:var(--sd-status-lost)">Sin correo registrado</span>
                                    @endif
                                    @if($tutor->telefono)
                                        <span style="font-size:11.5px; color:var(--sd-muted)">📱 {{ $tutor->telefono }}</span>
                                    @endif
                                </div>
                            </div>
                            <div style="display:flex; align-items:center; gap:8px">
                                <span style="font-size:14px; font-weight:800; color:var(--sd-status-draw)">${{ number_format($totalSaldo, 2) }}</span>

                                {{-- WhatsApp --}}
                                @if($tutor->telefono)
                                    <button wire:click="abrirWhatsApp({{ $tutor->id }})" wire:loading.attr="disabled"
                                            style="display:inline-flex; align-items:center; gap:6px; padding:7px 13px;
                                                   border-radius:8px; border:none; cursor:pointer; font-size:12px; font-weight:600;
                                                   background:#22c55e; color:#fff; transition:opacity .15s"
                                            onmouseover="this.style.opacity='.85'" onmouseout="this.style.opacity='1'">
                                        <svg style="width:13px; height:13px; flex-shrink:0" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                                        </svg>
                                        WhatsApp
                                    </button>
                                @else
                                    <span style="font-size:12px; color:var(--sd-muted); padding:7px 13px">Sin teléfono</span>
                                @endif

                                {{-- Email --}}
                                @if($tutor->email)
                                    <button wire:click="enviarEmail({{ $tutor->id }})" wire:loading.attr="disabled"
                                            style="display:inline-flex; align-items:center; gap:6px; padding:7px 13px;
                                                   border-radius:8px; border:none; cursor:pointer; font-size:12px; font-weight:600;
                                                   background:var(--color-primario); color:#fff; transition:opacity .15s"
                                            onmouseover="this.style.opacity='.85'" onmouseout="this.style.opacity='1'">
                                        <span wire:loading.remove wire:target="enviarEmail({{ $tutor->id }})">✉ Enviar email</span>
                                        <span wire:loading wire:target="enviarEmail({{ $tutor->id }})">Enviando…</span>
                                    </button>
                                @else
                                    <span style="font-size:12px; color:var(--sd-muted); padding:7px 13px">Sin correo</span>
                                @endif
                            </div>
                        </div>

                        {{-- Jugadores del tutor --}}
                        @foreach($jugadores as $j)
                        <div style="display:flex; align-items:center; justify-content:space-between; padding:10px 18px;
                                    border-bottom:1px solid color-mix(in srgb,var(--sd-line) 50%,transparent); font-size:13px">
                            <span style="color:var(--sd-fg)">🏈 {{ $j['nombre'] }}</span>
                            <div style="display:flex; align-items:center; gap:16px">
                                <span style="font-size:11.5px; color:var(--sd-muted)">{{ $j['cargos_pendientes']->count() }} cargo(s) pendiente(s)</span>
                                <span style="font-size:12px; font-weight:700; color:var(--sd-status-draw)">${{ number_format($j['saldo'], 2) }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        @endif
    @endif

    {{-- ═══ TAB HISTORIAL ═══ --}}
    @if($tab === 'historial')

        {{-- Filtros --}}
        <div style="display:flex; gap:10px; margin-bottom:16px; flex-wrap:wrap; align-items:center">
            <input wire:model.live.debounce.300ms="buscarHistorial" type="text"
                   placeholder="Buscar tutor…"
                   style="flex:1; min-width:220px"
                   class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none">
            <select wire:model.live="filtroTipo"
                    style="min-width:160px"
                    class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none bg-white">
                <option value="">Todos los canales</option>
                <option value="email">Email</option>
                <option value="whatsapp">WhatsApp</option>
            </select>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            @if($historial->isEmpty())
                <p class="text-center text-gray-400 py-12 text-sm">Sin notificaciones enviadas aún.</p>
            @else
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="text-left px-5 py-3 font-semibold text-gray-600">Fecha</th>
                            <th class="text-left px-5 py-3 font-semibold text-gray-600">Tutor</th>
                            <th class="text-center px-5 py-3 font-semibold text-gray-600">Canal</th>
                            <th class="text-left px-5 py-3 font-semibold text-gray-600">Resumen</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($historial as $noti)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-5 py-3 text-gray-500 whitespace-nowrap text-xs">
                                {{ $noti->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-5 py-3 font-medium text-gray-800">
                                {{ $noti->tutor->nombre ?? '—' }}
                            </td>
                            <td class="px-5 py-3 text-center">
                                @if($noti->tipo === 'email')
                                    <span style="display:inline-block; padding:3px 10px; border-radius:999px; font-size:11px; font-weight:600; white-space:nowrap;
                                                 background:color-mix(in srgb,var(--sd-status-pending) 15%,transparent); color:var(--sd-status-pending)">
                                        Email
                                    </span>
                                @else
                                    <span style="display:inline-block; padding:3px 10px; border-radius:999px; font-size:11px; font-weight:600; white-space:nowrap;
                                                 background:color-mix(in srgb,#22c55e 15%,transparent); color:#22c55e">
                                        WhatsApp
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-gray-400 text-xs">{{ $noti->resumen }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="px-5 py-3 border-t border-gray-100">
                    {{ $historial->links() }}
                </div>
            @endif
        </div>
    @endif
</div>
