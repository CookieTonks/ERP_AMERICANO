<?php

namespace App\Livewire\Jugador;

use App\Models\Configuracion;
use App\Models\Equipo;
use App\Models\Partido;
use Livewire\Component;

class Partidos extends Component
{
    public string $filtroResultado = '';

    public function render()
    {
        $equipo = Equipo::actual();

        $partidos = Partido::with('torneo.temporada')
            ->when($this->filtroResultado, fn ($q) => $q->where('resultado', $this->filtroResultado))
            ->orderByDesc('fecha')
            ->orderByDesc('hora')
            ->get();

        return view('livewire.jugador.partidos', compact('partidos'))
            ->layout('layouts.jugador', ['equipo' => $equipo]);
    }
}
