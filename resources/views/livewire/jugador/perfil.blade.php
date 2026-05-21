<div>

{{-- ─── TOPBAR ─── --}}
<div class="sd-top">
    <div class="sd-top-l">
        <h1 class="sd-h1">Mi perfil</h1>
    </div>
</div>

{{-- ─── CONTENT ─── --}}
<div style="padding:18px 24px 40px">

    @if(auth()->user()->isTutor() && $tutor)
    {{-- ════════════════════════ VISTA TUTOR ════════════════════════ --}}
    <div style="display:grid;grid-template-columns:1fr 2fr;gap:14px;align-items:start">

        {{-- Datos personales --}}
        <div class="sd-card">
            <div class="sd-card-h">
                <div class="sd-card-title">Mis datos</div>
            </div>

            <div style="display:flex;align-items:center;gap:14px;padding-bottom:16px;border-bottom:1px solid var(--sd-line);margin-bottom:16px">
                <div style="width:48px;height:48px;border-radius:50%;background:var(--sd-primary);display:grid;place-items:center;font:700 18px var(--sd-font-ui);color:#fff;flex-shrink:0">
                    {{ strtoupper(substr($tutor->nombre, 0, 1)) }}
                </div>
                <div style="min-width:0">
                    <div style="font:700 15px var(--sd-font-ui);color:var(--sd-fg);line-height:1.3">{{ $tutor->nombre }}</div>
                    <div style="font-size:11px;color:var(--sd-muted);margin-top:2px;text-transform:capitalize">Tutor</div>
                </div>
            </div>

            @foreach([
                ['label' => 'Correo',              'value' => $tutor->email      ?? null],
                ['label' => 'Teléfono / WhatsApp', 'value' => $tutor->telefono   ?? null],
                ['label' => 'Parentesco',           'value' => $tutor->parentesco ?? null],
            ] as $campo)
                @if($campo['value'])
                <div style="padding:9px 0;border-bottom:1px solid var(--sd-line)">
                    <div style="font:700 9.5px var(--sd-font-ui);letter-spacing:.12em;text-transform:uppercase;color:var(--sd-muted);margin-bottom:3px">
                        {{ $campo['label'] }}
                    </div>
                    <div style="font:500 13px var(--sd-font-ui);color:var(--sd-fg)">{{ $campo['value'] }}</div>
                </div>
                @endif
            @endforeach
        </div>

        {{-- Mis jugadores --}}
        <div class="sd-card">
            <div class="sd-card-h">
                <div class="sd-card-title">Mis jugadores · {{ $jugadores->count() }}</div>
            </div>

            @forelse($jugadores as $j)
            <div class="sd-match">
                <div style="display:flex;align-items:center;justify-content:center">
                    @if($j->foto)
                        <img src="{{ Storage::url($j->foto) }}"
                             style="width:36px;height:36px;border-radius:50%;object-fit:cover;flex-shrink:0">
                    @else
                        <div style="width:36px;height:36px;border-radius:50%;background:var(--sd-primary);display:grid;place-items:center;font:700 13px var(--sd-font-ui);color:#fff;flex-shrink:0">
                            {{ strtoupper(substr($j->nombre, 0, 1)) }}
                        </div>
                    @endif
                </div>
                <div>
                    <div class="sd-match-opp">{{ $j->nombre }}</div>
                    <div class="sd-match-meta">
                        {{ $j->temporadaActual?->categoria?->nombre ?? 'Sin categoría' }}
                        @if($j->edad()) · {{ $j->edad() }} años @endif
                    </div>
                </div>
                <div class="sd-match-cat">{{ $j->temporadaActual?->categoria?->nombre ?? '—' }}</div>
            </div>
            @empty
                <div style="padding:24px 0;text-align:center">
                    <p style="font-size:12px;color:var(--sd-muted)">Sin jugadores registrados.</p>
                </div>
            @endforelse
        </div>

    </div>

    @elseif(!auth()->user()->isTutor() && isset($jugador) && $jugador)
    {{-- ════════════════════════ VISTA JUGADOR ════════════════════════ --}}
    <div style="display:grid;grid-template-columns:2fr 1fr;gap:14px;align-items:start">

        {{-- Datos del jugador --}}
        <div class="sd-card">
            <div class="sd-card-h">
                <div class="sd-card-title">Mis datos</div>
            </div>

            <div style="display:flex;align-items:center;gap:16px;padding-bottom:18px;border-bottom:1px solid var(--sd-line);margin-bottom:16px">
                @if($jugador->foto)
                    <img src="{{ Storage::url($jugador->foto) }}"
                         style="width:64px;height:64px;border-radius:50%;object-fit:cover;flex-shrink:0;border:2px solid var(--sd-primary)">
                @else
                    <div style="width:64px;height:64px;border-radius:50%;background:var(--sd-primary);display:grid;place-items:center;font:700 24px var(--sd-font-ui);color:#fff;flex-shrink:0">
                        {{ strtoupper(substr($jugador->nombre, 0, 1)) }}
                    </div>
                @endif
                <div style="min-width:0">
                    <div style="font-family:var(--sd-font-display);font-size:22px;letter-spacing:.04em;text-transform:uppercase;color:var(--sd-fg);line-height:1.1">
                        {{ $jugador->nombre }}
                    </div>
                    <div style="font-size:12px;color:var(--sd-muted);margin-top:4px">
                        {{ $jugador->temporadaActual?->categoria?->nombre ?? 'Sin categoría asignada' }}
                    </div>
                </div>
            </div>

            @foreach([
                ['label' => 'Fecha de nacimiento', 'value' => $jugador->fecha_nacimiento
                    ? $jugador->fecha_nacimiento->format('d/m/Y') . ' (' . $jugador->edad() . ' años)'
                    : null],
            ] as $campo)
                @if($campo['value'])
                <div style="padding:9px 0;border-bottom:1px solid var(--sd-line)">
                    <div style="font:700 9.5px var(--sd-font-ui);letter-spacing:.12em;text-transform:uppercase;color:var(--sd-muted);margin-bottom:3px">
                        {{ $campo['label'] }}
                    </div>
                    <div style="font:500 13px var(--sd-font-ui);color:var(--sd-fg)">{{ $campo['value'] }}</div>
                </div>
                @endif
            @endforeach
        </div>

        {{-- Tutor --}}
        @if($jugador->tutor)
        <div class="sd-card">
            <div class="sd-card-h">
                <div class="sd-card-title">Mi tutor</div>
            </div>

            <div style="display:flex;align-items:center;gap:12px;padding-bottom:14px;border-bottom:1px solid var(--sd-line);margin-bottom:14px">
                <div style="width:40px;height:40px;border-radius:50%;background:var(--sd-secondary);display:grid;place-items:center;font:700 14px var(--sd-font-ui);color:#fff;flex-shrink:0">
                    {{ strtoupper(substr($jugador->tutor->nombre, 0, 1)) }}
                </div>
                <div style="min-width:0">
                    <div style="font:600 13px var(--sd-font-ui);color:var(--sd-fg)">{{ $jugador->tutor->nombre }}</div>
                    @if($jugador->tutor->parentesco)
                        <div style="font-size:11px;color:var(--sd-muted);margin-top:1px;text-transform:capitalize">{{ $jugador->tutor->parentesco }}</div>
                    @endif
                </div>
            </div>

            @foreach([
                ['label' => 'Teléfono', 'value' => $jugador->tutor->telefono ?? null],
                ['label' => 'Correo',   'value' => $jugador->tutor->email    ?? null],
            ] as $campo)
                @if($campo['value'])
                <div style="padding:9px 0;border-bottom:1px solid var(--sd-line)">
                    <div style="font:700 9.5px var(--sd-font-ui);letter-spacing:.12em;text-transform:uppercase;color:var(--sd-muted);margin-bottom:3px">
                        {{ $campo['label'] }}
                    </div>
                    <div style="font:500 13px var(--sd-font-ui);color:var(--sd-fg)">{{ $campo['value'] }}</div>
                </div>
                @endif
            @endforeach
        </div>
        @endif

    </div>

    @else
    <div class="sd-card" style="padding:48px;text-align:center">
        <p style="font-size:12px;color:var(--sd-muted)">No se encontró información de perfil.</p>
    </div>
    @endif

</div>{{-- scrollable --}}
</div>{{-- flex wrapper --}}
