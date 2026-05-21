<?php

namespace App\Livewire\Jugador;

use App\Models\Configuracion;
use App\Models\Equipo;
use App\Models\Jugador;
use App\Models\Partido;
use App\Models\Torneo;
use App\Models\Tutor;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $user   = auth()->user();
        $equipo = Equipo::actual();
        $tempId = (int) Configuracion::get('temporada_activa_id');

        if ($user->isTutor()) {
            $tutor     = Tutor::where('user_id', $user->id)->first();
            $jugadores = $tutor
                ? Jugador::with(['cargos' => fn ($q) => $q->withSum('pagos', 'monto'), 'temporadaActual.categoria'])
                    ->where('tutor_id', $tutor->id)->get()
                : collect();
        } else {
            $jugador   = Jugador::with(['cargos' => fn ($q) => $q->withSum('pagos', 'monto'), 'temporadaActual.categoria'])
                ->where('user_id', $user->id)->first();
            $jugadores = $jugador ? collect([$jugador]) : collect();
        }

        $totalCargado   = $jugadores->flatMap->cargos->sum('monto');
        $totalPagado    = $jugadores->flatMap->cargos->sum('pagos_sum_monto');
        $totalPendiente = max(0, $totalCargado - $totalPagado);

        // ── Próximos partidos ─────────────────────────────────────────────────
        $proximos = Partido::with('torneo')
            ->where('resultado', 'pendiente')
            ->whereDate('fecha', '>=', now())
            ->orderBy('fecha')->orderBy('hora')
            ->limit(3)->get();

        // ── Estadísticas de partidos ──────────────────────────────────────────
        // Obtener torneos relevantes para los jugadores de este usuario
        $categoriaIds = $jugadores
            ->map(fn ($j) => $j->temporadaActual?->categoria_id)
            ->filter()
            ->unique()
            ->values();

        $torneoIds = $tempId
            ? Torneo::where('temporada_id', $tempId)
                ->when($categoriaIds->isNotEmpty(), fn ($q) => $q->whereIn('categoria_id', $categoriaIds))
                ->pluck('id')
            : collect();

        $statsPartidos = [
            'ganados'    => Partido::whereIn('torneo_id', $torneoIds)->where('resultado', 'ganado')->count(),
            'perdidos'   => Partido::whereIn('torneo_id', $torneoIds)->where('resultado', 'perdido')->count(),
            'empates'    => Partido::whereIn('torneo_id', $torneoIds)->where('resultado', 'empate')->count(),
            'pendientes' => Partido::whereIn('torneo_id', $torneoIds)->where('resultado', 'pendiente')->count(),
        ];

        $jugados = $statsPartidos['ganados'] + $statsPartidos['perdidos'] + $statsPartidos['empates'];
        $statsPartidos['pct'] = $jugados > 0 ? round($statsPartidos['ganados'] / $jugados * 100) : 0;

        return view('livewire.jugador.dashboard',
            compact('jugadores', 'totalCargado', 'totalPagado', 'totalPendiente', 'proximos', 'statsPartidos'))
            ->layout('layouts.jugador', ['equipo' => $equipo]);
    }
}
