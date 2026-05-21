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

    public function updatingBuscarJugador(): void { $this->resetPage(); }
    public function updatingFiltroMetodo(): void  { $this->resetPage(); }
    public function updatingFechaDesde(): void    { $this->resetPage(); }
    public function updatingFechaHasta(): void    { $this->resetPage(); }

    public function eliminar(int $id): void
    {
        Pago::findOrFail($id)->delete();
    }

    public function render()
    {
        $pagos = Pago::with(['cargo.jugador', 'cargo.conceptoPago'])
            ->when($this->buscarJugador, fn ($q) =>
                $q->whereHas('cargo.jugador', fn ($j) =>
                    $j->where('nombre', 'like', "%{$this->buscarJugador}%")
                )
            )
            ->when($this->filtroMetodo, fn ($q) => $q->where('metodo', $this->filtroMetodo))
            ->when($this->fechaDesde, fn ($q) => $q->whereDate('fecha', '>=', $this->fechaDesde))
            ->when($this->fechaHasta, fn ($q) => $q->whereDate('fecha', '<=', $this->fechaHasta))
            ->orderByDesc('fecha')
            ->orderByDesc('id')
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
