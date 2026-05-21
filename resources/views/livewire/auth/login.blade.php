<div class="lg lg--split">

    {{-- ─── BRAND PANEL ─────────────────────────────────────────── --}}
    <aside class="lg-brand">
        <div class="lg-brand-top">
            @if($equipo->logo ?? false)
                <img src="{{ Storage::url($equipo->logo) }}" alt="Logo"
                    style="width:48px;height:48px;object-fit:contain;border-radius:8px;background:rgba(255,255,255,.1);padding:4px;flex-shrink:0">
            @else
                <div class="lg-brand-crest">{{ strtoupper(substr($equipo->nombre ?? 'E', 0, 2)) }}</div>
            @endif
            <div>
                <div class="lg-brand-wordmark">
                    {{ $equipo->nombre ?? 'ERP Americano' }}
                    <small>Panel de gestión · est. {{ date('Y') }}</small>
                </div>
            </div>
        </div>

        <div class="lg-brand-headline">
            <div class="lg-brand-eyebrow">// Temporada {{ date('Y') }}</div>
            <h2 class="lg-brand-h1">
                Todo el <span class="accent">equipo</span><br>
                en <span class="stroke">una</span> jugada.
            </h2>
            <p class="lg-brand-blurb">
                Jugadores, tutores, cargos, torneos y partidos en un solo sistema.
                Diseñado para tutores y administradores!
            </p>
        </div>

        <div class="lg-brand-foot">
            <span>ERP Americano · {{ strtoupper(date('M Y')) }}</span>
        </div>

        <div class="lg-brand-corner" aria-hidden="true"></div>
    </aside>

    {{-- ─── FORM SIDE ───────────────────────────────────────────── --}}
    <section class="lg-form-side">
        <div class="lg-form-top">
            <div class="lg-form-mini-crest">
                <span class="dot">{{ strtoupper(substr($equipo->nombre ?? 'E', 0, 2)) }}</span>
                ERP Americano
            </div>
            <span class="lg-form-mini-meta">PANEL · ADMIN</span>
        </div>

        <form class="lg-form" wire:submit="login" novalidate>

            <div>
                <div class="lg-eyebrow">Acceso · ERP</div>
                <h1 class="lg-title">Bienvenido</h1>
                <p class="lg-subtitle">Inicia sesión para entrar al panel del equipo.</p>
            </div>

            @if($errors->any())
                <div class="lg-error" role="alert">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;margin-top:2px">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 8v4M12 16h.01" />
                    </svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            {{-- Email --}}
            <div class="lg-field">
                <label class="lg-label" for="lg-email">Correo electrónico</label>
                <div class="lg-input-wrap">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2.5" y="5" width="19" height="14" rx="2" />
                        <path d="m3 7 9 6 9-6" />
                    </svg>
                    <input id="lg-email" wire:model="email" type="email" placeholder="coach@equipo.mx"
                        autocomplete="email">
                </div>
            </div>

            {{-- Password con toggle show/hide --}}
            <div class="lg-field" x-data="{ show: false }">
                <label class="lg-label" for="lg-pw">Contraseña</label>
                <div class="lg-input-wrap">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <rect x="4" y="10.5" width="16" height="10" rx="2" />
                        <path d="M8 10.5V7a4 4 0 0 1 8 0v3.5" />
                    </svg>
                    <input id="lg-pw" wire:model="password" :type="show ? 'text' : 'password'" placeholder="••••••••"
                        autocomplete="current-password">
                    <button type="button" class="lg-eye" @click="show = !show"
                        :aria-label="show ? 'Ocultar contraseña' : 'Mostrar contraseña'">
                        <template x-if="!show">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                        </template>
                        <template x-if="show">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c6.5 0 10 7 10 7a13.13 13.13 0 0 1-2.5 3.4" />
                                <path d="M14.12 14.12a3 3 0 1 1-4.24-4.24" />
                                <path d="M1 1l22 22" />
                                <path d="M6.6 6.6A13.13 13.13 0 0 0 2 11s3.5 7 10 7a9.12 9.12 0 0 0 5.4-1.6" />
                            </svg>
                        </template>
                    </button>
                </div>
            </div>

            {{-- Recordarme --}}
            <label class="lg-checkbox-row">
                <input type="checkbox" class="lg-checkbox" wire:model="remember">
                <span class="lg-checkbox-label">Recordarme en este dispositivo</span>
            </label>

            {{-- Submit --}}
            <button type="submit" class="lg-submit" wire:loading.class="is-loading">
                <span wire:loading.remove class="lg-submit-inner">
                    Entrar al panel <span class="lg-submit-arrow">→</span>
                </span>
                <span wire:loading class="lg-submit-inner">
                    <span class="lg-spinner"></span> Verificando…
                </span>
            </button>

        </form>

        <div class="lg-form-foot">
            <span>© {{ date('Y') }} · ERP Americano</span>
        </div>
    </section>

</div>