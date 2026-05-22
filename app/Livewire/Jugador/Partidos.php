<?php

namespace App\Livewire\Jugador;

use App\Models\Configuracion;
use App\Models\Equipo;
use App\Models\Partido;
use Carbon\Carbon;
use Livewire\Component;

class Partidos extends Component
{
    public string $filtroResultado = '';
    public string $vista           = 'lista';
    public string $calMes          = '';

    public function mount(): void
    {
        $this->calMes = now()->format('Y-m');
    }

    public function calAnterior(): void
    {
        $this->calMes = Carbon::createFromFormat('Y-m', $this->calMes)->subMonth()->format('Y-m');
    }

    public function calSiguiente(): void
    {
        $this->calMes = Carbon::createFromFormat('Y-m', $this->calMes)->addMonth()->format('Y-m');
    }

    public function render()
    {
        $equipo = Equipo::actual();

        $partidos = Partido::with('torneo.temporada')
            ->when($this->filtroResultado, fn ($q) => $q->where('resultado', $this->filtroResultado))
            ->orderByDesc('fecha')
            ->orderByDesc('hora')
            ->get();

        [$year, $month] = explode('-', $this->calMes);
        $partidosCal = $partidos
            ->filter(fn ($p) => $p->fecha->year == $year && $p->fecha->month == $month)
            ->groupBy(fn ($p) => $p->fecha->format('Y-m-d'));

        return view('livewire.jugador.partidos', compact('partidos', 'partidosCal'))
            ->layout('layouts.jugador', ['equipo' => $equipo]);
    }
}
