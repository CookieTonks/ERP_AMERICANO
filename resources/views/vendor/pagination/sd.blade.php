@if ($paginator->hasPages())
<nav style="display:flex;align-items:center;justify-content:space-between;padding:10px 0 2px;gap:12px;flex-wrap:wrap" aria-label="Paginación">

    {{-- Texto "X – Y de Z" --}}
    <span style="font:500 11.5px var(--sd-font-mono,monospace);color:var(--sd-muted,#6b6963);letter-spacing:.02em;white-space:nowrap">
        @if ($paginator->firstItem())
            {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} de {{ $paginator->total() }}
        @else
            {{ $paginator->count() }} resultados
        @endif
    </span>

    {{-- Botones de página --}}
    <div style="display:flex;align-items:center;gap:4px">

        {{-- Anterior --}}
        @if ($paginator->onFirstPage())
            <span style="display:grid;place-items:center;width:28px;height:28px;border-radius:6px;font-size:13px;color:var(--sd-line,#e6e3da);cursor:not-allowed;background:transparent" aria-disabled="true">‹</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
               wire:navigate
               style="display:grid;place-items:center;width:28px;height:28px;border-radius:6px;font-size:14px;font-weight:600;color:var(--sd-muted,#6b6963);background:transparent;text-decoration:none;transition:background .12s"
               onmouseover="this.style.background='var(--sd-line,#e6e3da)'"
               onmouseout="this.style.background='transparent'"
               aria-label="Página anterior">‹</a>
        @endif

        {{-- Números --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span style="display:grid;place-items:center;width:28px;height:28px;font:500 11px var(--sd-font-ui,'Manrope',sans-serif);color:var(--sd-muted,#6b6963)">···</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page"
                              style="display:grid;place-items:center;width:28px;height:28px;border-radius:6px;font:700 12px var(--sd-font-ui,'Manrope',sans-serif);color:#fff;background:var(--sd-primary,#dc2626)">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}"
                           wire:navigate
                           style="display:grid;place-items:center;width:28px;height:28px;border-radius:6px;font:500 12px var(--sd-font-ui,'Manrope',sans-serif);color:var(--sd-muted,#6b6963);background:transparent;text-decoration:none;transition:background .12s"
                           onmouseover="this.style.background='var(--sd-line,#e6e3da)';this.style.color='var(--sd-fg,#0c0c0d)'"
                           onmouseout="this.style.background='transparent';this.style.color='var(--sd-muted,#6b6963)'"
                           aria-label="Página {{ $page }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Siguiente --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next"
               wire:navigate
               style="display:grid;place-items:center;width:28px;height:28px;border-radius:6px;font-size:14px;font-weight:600;color:var(--sd-muted,#6b6963);background:transparent;text-decoration:none;transition:background .12s"
               onmouseover="this.style.background='var(--sd-line,#e6e3da)'"
               onmouseout="this.style.background='transparent'"
               aria-label="Página siguiente">›</a>
        @else
            <span style="display:grid;place-items:center;width:28px;height:28px;border-radius:6px;font-size:13px;color:var(--sd-line,#e6e3da);cursor:not-allowed;background:transparent" aria-disabled="true">›</span>
        @endif

    </div>
</nav>
@endif
