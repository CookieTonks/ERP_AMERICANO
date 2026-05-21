<?php

namespace App\Livewire\Admin\Reportes;

use App\Models\Cargo;
use App\Models\Categoria;
use App\Models\Configuracion;
use App\Models\Equipo;
use App\Models\Jugador;
use App\Models\Temporada;
use Livewire\Component;

class Index extends Component
{
    public string $filtroTemporada = '';
    public string $filtroCategoria = '';
    public bool   $soloDeudores    = false;

    public ?int   $detalleJugadorId = null;
    public string $detalleNombre    = '';

    public function mount(): void
    {
        $this->filtroTemporada = (string) (Configuracion::get('temporada_activa_id') ?? '');
    }

    public function verDetalle(int $id): void
    {
        $this->detalleJugadorId = $id;
        $this->detalleNombre    = Jugador::find($id)?->nombre ?? '';
    }

    public function cerrarDetalle(): void
    {
        $this->detalleJugadorId = null;
        $this->detalleNombre    = '';
    }

    public function render()
    {
        $temporadaId = $this->filtroTemporada ?: null;

        // IDs de jugadores con al menos un cargo vencido sin pagar (1 query)
        $vencidosIds = Cargo::whereNotNull('fecha_vencimiento')
            ->whereDate('fecha_vencimiento', '<', now())
            ->whereRaw('monto > COALESCE((
                SELECT SUM(p.monto) FROM pagos p WHERE p.cargo_id = cargos.id
            ), 0)')
            ->pluck('jugador_id')
            ->unique()
            ->flip()
            ->all();

        $jugadores = Jugador::with(['temporadaActual.categoria'])
            ->withSum('cargos', 'monto')
            ->selectRaw('jugadores.*, COALESCE((
                SELECT SUM(p.monto)
                FROM pagos p
                INNER JOIN cargos c ON p.cargo_id = c.id
                WHERE c.jugador_id = jugadores.id
            ), 0) as total_pagado')
            ->when($temporadaId, fn ($q) =>
                $q->whereHas('temporadas', fn ($q2) =>
                    $q2->where('temporada_id', $temporadaId)->where('activo', true)
                )
            )
            ->when($this->filtroCategoria, fn ($q) =>
                $q->whereHas('temporadas', fn ($q2) =>
                    $q2->where('categoria_id', $this->filtroCategoria)
                )
            )
            ->orderBy('nombre')
            ->get()
            ->map(fn ($j) => [
                'id'            => $j->id,
                'nombre'        => $j->nombre,
                'categoria'     => $j->temporadaActual?->categoria?->nombre ?? '—',
                'total_cargado' => (float) ($j->cargos_sum_monto ?? 0),
                'total_pagado'  => (float) $j->total_pagado,
                'saldo'         => max(0, (float) ($j->cargos_sum_monto ?? 0) - (float) $j->total_pagado),
                'vencido'       => isset($vencidosIds[$j->id]),
            ]);

        if ($this->soloDeudores) {
            $jugadores = $jugadores->filter(fn ($j) => $j['saldo'] > 0.009)->values();
        }

        $totalCargado   = $jugadores->sum('total_cargado');
        $totalPagado    = $jugadores->sum('total_pagado');
        $totalPendiente = max(0, $totalCargado - $totalPagado);
        $porcentaje     = $totalCargado > 0 ? round(($totalPagado / $totalCargado) * 100, 1) : 0;

        $detalleCargos = $this->detalleJugadorId
            ? Cargo::with(['conceptoPago', 'pagos', 'cargoGrupo'])
                ->withSum('pagos', 'monto')
                ->where('jugador_id', $this->detalleJugadorId)
                ->orderByDesc('created_at')
                ->get()
            : collect();

        return view('livewire.admin.reportes.index', [
            'jugadores'      => $jugadores,
            'totalCargado'   => $totalCargado,
            'totalPagado'    => $totalPagado,
            'totalPendiente' => $totalPendiente,
            'porcentaje'     => $porcentaje,
            'detalleCargos'  => $detalleCargos,
            'temporadas'     => Temporada::orderByDesc('anio')->get(),
            'categorias'     => Categoria::where('activa', true)->orderBy('nombre')->get(),
        ])->layout('layouts.admin', ['equipo' => Equipo::actual()]);
    }
}
