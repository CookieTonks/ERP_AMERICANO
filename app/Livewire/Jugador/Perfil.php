<?php

namespace App\Livewire\Jugador;

use App\Models\Equipo;
use App\Models\Jugador;
use App\Models\Tutor;
use Livewire\Component;

class Perfil extends Component
{
    public function render()
    {
        $user   = auth()->user();
        $equipo = Equipo::actual();

        if ($user->isTutor()) {
            $tutor    = Tutor::with('jugadores.temporadaActual.categoria')
                ->where('user_id', $user->id)->first();
            $jugadores = $tutor?->jugadores ?? collect();
            return view('livewire.jugador.perfil', compact('tutor', 'jugadores'))
                ->layout('layouts.jugador', ['equipo' => $equipo]);
        }

        $jugador = Jugador::with(['tutor', 'temporadaActual.categoria'])
            ->where('user_id', $user->id)->first();

        return view('livewire.jugador.perfil', ['tutor' => null, 'jugadores' => collect(), 'jugador' => $jugador ?? null])
            ->layout('layouts.jugador', ['equipo' => $equipo]);
    }
}
