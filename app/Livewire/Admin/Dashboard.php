<?php

namespace App\Livewire\Admin;

use App\Models\Cargo;
use App\Models\Categoria;
use App\Models\Configuracion;
use App\Models\Equipo;
use App\Models\JugadorTemporada;
use App\Models\Pago;
use App\Models\Partido;
use App\Models\Torneo;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $temporadaActiva = Configuracion::temporadaActiva();
        $tempId          = $temporadaActiva?->id;

        // ── Métricas generales ────────────────────────────────────────────────
        $jugadoresActivos = $tempId
            ? JugadorTemporada::where('temporada_id', $tempId)->where('activo', true)->count()
            : 0;

        $torneoIds = $tempId
            ? Torneo::where('temporada_id', $tempId)->pluck('id')
            : collect();

        $totalPartidos = Partido::whereIn('torneo_id', $torneoIds)->count();
        $totalGanados  = Partido::whereIn('torneo_id', $torneoIds)->where('resultado', 'ganado')->count();
        $totalPerdidos = Partido::whereIn('torneo_id', $torneoIds)->where('resultado', 'perdido')->count();
        $totalEmpates  = Partido::whereIn('torneo_id', $torneoIds)->where('resultado', 'empate')->count();
        $pctVictorias  = $totalPartidos > 0 ? round($totalGanados / $totalPartidos * 100) : 0;

        // ── Datos para gráfica por categoría ─────────────────────────────────
        $chartData = ['labels' => [], 'ganados' => [], 'perdidos' => [], 'empates' => []];

        if ($tempId) {
            $categorias = Categoria::where('activa', true)->orderBy('nombre')->get();

            foreach ($categorias as $cat) {
                $catTorneoIds = Torneo::where('temporada_id', $tempId)
                    ->where('categoria_id', $cat->id)
                    ->pluck('id');

                if ($catTorneoIds->isEmpty()) continue;

                $partidos = Partido::whereIn('torneo_id', $catTorneoIds)
                    ->whereIn('resultado', ['ganado', 'perdido', 'empate'])
                    ->get();

                if ($partidos->isEmpty()) continue;

                $chartData['labels'][]   = $cat->nombre;
                $chartData['ganados'][]  = $partidos->where('resultado', 'ganado')->count();
                $chartData['perdidos'][] = $partidos->where('resultado', 'perdido')->count();
                $chartData['empates'][]  = $partidos->where('resultado', 'empate')->count();
            }
        }

        // ── Próximos partidos ─────────────────────────────────────────────────
        $proximosPartidos = Partido::whereIn('torneo_id', $torneoIds)
            ->whereNull('resultado')
            ->where('fecha', '>=', now()->toDateString())
            ->with(['torneo.categoria'])
            ->orderBy('fecha')
            ->orderBy('hora')
            ->limit(4)
            ->get();

        // ── Pagos recientes ───────────────────────────────────────────────────
        $pagosRecientes = Pago::with(['cargo.jugador', 'cargo.conceptoPago'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // ── Saldos vencidos ───────────────────────────────────────────────────
        $saldosVencidos = Cargo::with(['jugador', 'conceptoPago'])
            ->withSum('pagos', 'monto')
            ->where('fecha_vencimiento', '<', now()->toDateString())
            ->orderBy('fecha_vencimiento')
            ->get()
            ->filter(fn($c) => $c->saldoPendiente() > 0)
            ->take(5)
            ->values();

        return view('livewire.admin.dashboard', compact(
            'temporadaActiva',
            'jugadoresActivos',
            'totalPartidos', 'totalGanados', 'totalPerdidos', 'totalEmpates', 'pctVictorias',
            'chartData',
            'proximosPartidos',
            'pagosRecientes',
            'saldosVencidos',
        ))->layout('layouts.admin', ['equipo' => Equipo::actual()]);
    }
}
