<?php

namespace App\Livewire\Admin\Pagos;

use App\Models\Equipo;
use App\Models\Pago;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $buscarJugador = '';
    public string $filtroMetodo  = '';
    public string $fechaDesde    = '';
    public string $fechaHasta    = '';

    public string $sortBy  = 'fecha';
    public string $sortDir = 'desc';

    public function updatingBuscarJugador(): void { $this->resetPage(); }
    public function updatingFiltroMetodo(): void  { $this->resetPage(); }
    public function updatingFechaDesde(): void    { $this->resetPage(); }
    public function updatingFechaHasta(): void    { $this->resetPage(); }

    public function sort(string $column): void
    {
        if (!in_array($column, ['fecha', 'jugador', 'concepto', 'metodo', 'referencia', 'monto'])) {
            return;
        }
        $this->sortDir = ($this->sortBy === $column && $this->sortDir === 'asc') ? 'desc' : 'asc';
        $this->sortBy  = $column;
        $this->resetPage();
    }

    public function eliminar(int $id): void
    {
        Pago::findOrFail($id)->delete();
    }

    public function render()
    {
        $dir = $this->sortDir === 'asc' ? 'asc' : 'desc';

        $pagos = Pago::with(['cargo.jugador', 'cargo.conceptoPago'])
            ->when($this->buscarJugador, fn ($q) =>
                $q->whereHas('cargo.jugador', fn ($j) =>
                    $j->where('nombre', 'like', "%{$this->buscarJugador}%")
                )
            )
            ->when($this->filtroMetodo, fn ($q) => $q->where('metodo', $this->filtroMetodo))
            ->when($this->fechaDesde, fn ($q) => $q->whereDate('fecha', '>=', $this->fechaDesde))
            ->when($this->fechaHasta, fn ($q) => $q->whereDate('fecha', '<=', $this->fechaHasta))
            ->when($this->sortBy === 'jugador', fn ($q) =>
                $q->select('pagos.*')
                  ->leftJoin('cargos as cj', 'pagos.cargo_id', '=', 'cj.id')
                  ->leftJoin('jugadores', 'cj.jugador_id', '=', 'jugadores.id')
                  ->orderBy('jugadores.nombre', $dir)
            )
            ->when($this->sortBy === 'concepto', fn ($q) =>
                $q->select('pagos.*')
                  ->leftJoin('cargos as cc', 'pagos.cargo_id', '=', 'cc.id')
                  ->leftJoin('conceptos_pago', 'cc.concepto_pago_id', '=', 'conceptos_pago.id')
                  ->orderBy('conceptos_pago.nombre', $dir)
            )
            ->when(!in_array($this->sortBy, ['jugador', 'concepto']), fn ($q) =>
                $q->orderBy('pagos.' . $this->sortBy, $dir)
            )
            ->when($this->sortBy === 'fecha', fn ($q) => $q->orderByDesc('pagos.id'))
            ->paginate(20);

        $totalFiltrado = Pago::with('cargo')
            ->when($this->buscarJugador, fn ($q) =>
                $q->whereHas('cargo.jugador', fn ($j) =>
                    $j->where('nombre', 'like', "%{$this->buscarJugador}%")
                )
            )
            ->when($this->filtroMetodo, fn ($q) => $q->where('metodo', $this->filtroMetodo))
            ->when($this->fechaDesde, fn ($q) => $q->whereDate('fecha', '>=', $this->fechaDesde))
            ->when($this->fechaHasta, fn ($q) => $q->whereDate('fecha', '<=', $this->fechaHasta))
            ->sum('monto');

        return view('livewire.admin.pagos.index', compact('pagos', 'totalFiltrado'))
            ->layout('layouts.admin', ['equipo' => Equipo::actual()]);
    }
}
