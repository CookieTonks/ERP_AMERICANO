@if ($paginator->hasPages())
@php $pageName = $paginator->getPageName(); @endphp
<nav style="display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap" aria-label="Paginación">

    {{-- Contador izquierdo --}}
    <span style="display:inline-flex;align-items:center;gap:6px;font:500 12px var(--sd-font-ui,'Manrope',sans-serif);color:var(--sd-muted,#6b6963);white-space:nowrap;background:var(--sd-surface,#f5f4f0);padding:5px 12px;border-radius:8px;border:1px solid var(--sd-line,#e6e3da)">
        <svg width="13" height="13" viewBox="0 0 16 16" fill="none" style="flex-shrink:0;opacity:.55"><rect x="1" y="1" width="14" height="14" rx="3" stroke="currentColor" stroke-width="1.5"/><path d="M4 5.5h8M4 8h6M4 10.5h4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
        @if ($paginator->firstItem())
            <strong style="font-weight:700;color:var(--sd-fg,#0c0c0d)">{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</strong>
            <span>de {{ $paginator->total() }}</span>
        @else
            <strong style="font-weight:700;color:var(--sd-fg,#0c0c0d)">{{ $paginator->count() }}</strong>
            <span>resultados</span>
        @endif
    </span>

    {{-- Grupo de botones derecho --}}
    <div style="display:inline-flex;align-items:center;border:1px solid var(--sd-line,#e6e3da);border-radius:10px;overflow:hidden;background:#fff">

        {{-- Anterior --}}
        @if ($paginator->onFirstPage())
            <span style="display:grid;place-items:center;width:38px;height:36px;font-size:16px;color:var(--sd-line,#e6e3da);cursor:not-allowed;border-right:1px solid var(--sd-line,#e6e3da)" aria-disabled="true">‹</span>
        @else
            <button type="button"
                    wire:click="previousPage('{{ $pageName }}')"
                    style="display:grid;place-items:center;width:38px;height:36px;font-size:17px;font-weight:600;color:var(--sd-muted,#6b6963);background:transparent;border:none;border-right:1px solid var(--sd-line,#e6e3da);cursor:pointer;transition:background .12s,color .12s"
                    onmouseover="this.style.background='var(--sd-surface,#f5f4f0)';this.style.color='var(--sd-fg,#0c0c0d)'"
                    onmouseout="this.style.background='transparent';this.style.color='var(--sd-muted,#6b6963)'"
                    aria-label="Página anterior">‹</button>
        @endif

        {{-- Números --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span style="display:grid;place-items:center;min-width:38px;height:36px;font:500 12px var(--sd-font-ui,'Manrope',sans-serif);color:var(--sd-line,#e6e3da);border-right:1px solid var(--sd-line,#e6e3da)">···</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page"
                              style="display:grid;place-items:center;min-width:38px;height:36px;padding:0 6px;font:700 13px var(--sd-font-ui,'Manrope',sans-serif);color:#fff;background:var(--sd-primary,#dc2626);border-right:1px solid color-mix(in srgb,var(--sd-primary,#dc2626) 60%,transparent)">{{ $page }}</span>
                    @else
                        <button type="button"
                                wire:click="gotoPage({{ $page }}, '{{ $pageName }}')"
                                style="display:grid;place-items:center;min-width:38px;height:36px;padding:0 6px;font:500 13px var(--sd-font-ui,'Manrope',sans-serif);color:var(--sd-muted,#6b6963);background:transparent;border:none;border-right:1px solid var(--sd-line,#e6e3da);cursor:pointer;transition:background .12s,color .12s"
                                onmouseover="this.style.background='var(--sd-surface,#f5f4f0)';this.style.color='var(--sd-fg,#0c0c0d)'"
                                onmouseout="this.style.background='transparent';this.style.color='var(--sd-muted,#6b6963)'"
                                aria-label="Página {{ $page }}">{{ $page }}</button>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Siguiente --}}
        @if ($paginator->hasMorePages())
            <button type="button"
                    wire:click="nextPage('{{ $pageName }}')"
                    style="display:grid;place-items:center;width:38px;height:36px;font-size:17px;font-weight:600;color:var(--sd-muted,#6b6963);background:transparent;border:none;cursor:pointer;transition:background .12s,color .12s"
                    onmouseover="this.style.background='var(--sd-surface,#f5f4f0)';this.style.color='var(--sd-fg,#0c0c0d)'"
                    onmouseout="this.style.background='transparent';this.style.color='var(--sd-muted,#6b6963)'"
                    aria-label="Página siguiente">›</button>
        @else
            <span style="display:grid;place-items:center;width:38px;height:36px;font-size:16px;color:var(--sd-line,#e6e3da);cursor:not-allowed" aria-disabled="true">›</span>
        @endif

    </div>
</nav>
@endif
