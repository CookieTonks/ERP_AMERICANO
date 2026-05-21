<?php

namespace App\Livewire\Jugador;

use App\Models\Equipo;
use App\Models\Jugador;
use App\Models\Tutor;
use Livewire\Component;

class EstadoCuenta extends Component
{
    public function render()
    {
        $user   = auth()->user();
        $equipo = Equipo::actual();

        if ($user->isTutor()) {
            $tutor    = Tutor::where('user_id', $user->id)->first();
            $jugadores = $tutor
                ? Jugador::with([
                    'cargos.conceptoPago',
                    'cargos.cargoGrupo',
                    'cargos' => fn ($q) => $q->withSum('pagos', 'monto')->with(['conceptoPago', 'cargoGrupo', 'pagos']),
                  ])->where('tutor_id', $tutor->id)->get()
                : collect();
        } else {
            $jugador  = Jugador::with([
                'cargos' => fn ($q) => $q->withSum('pagos', 'monto')->with(['conceptoPago', 'cargoGrupo', 'pagos']),
            ])->where('user_id', $user->id)->first();
            $jugadores = $jugador ? collect([$jugador]) : collect();
        }

        return view('livewire.jugador.estado-cuenta', compact('jugadores'))
            ->layout('layouts.jugador', ['equipo' => $equipo]);
    }
}
