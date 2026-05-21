<?php

namespace App\Console\Commands;

use App\Mail\RecordatorioPartido;
use App\Models\Equipo;
use App\Models\JugadorTemporada;
use App\Models\Partido;
use App\Models\Tutor;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class NotificarPartidosManana extends Command
{
    protected $signature   = 'partidos:notificar-manana';
    protected $description = 'Envía recordatorio por email a tutores de partidos programados para mañana';

    public function handle(): int
    {
        $manana = now()->addDay()->toDateString();

        $partidos = Partido::with('torneo')
            ->whereDate('fecha', $manana)
            ->where('resultado', 'pendiente')
            ->get();

        if ($partidos->isEmpty()) {
            $this->info('Sin partidos pendientes para mañana.');
            return self::SUCCESS;
        }

        $equipo        = Equipo::actual();
        $nombreEquipo  = $equipo->nombre ?? 'ERP Americano';
        $colorPrimario = $equipo->color_primario ?? '#1a3a5c';
        $totalEnviados = 0;

        foreach ($partidos as $partido) {
            $torneo = $partido->torneo;
            if (!$torneo) continue;

            $jugadorIds = JugadorTemporada::where('temporada_id', $torneo->temporada_id)
                ->where('activo', true)
                ->when($torneo->categoria_id, fn ($q) => $q->where('categoria_id', $torneo->categoria_id))
                ->pluck('jugador_id');

            if ($jugadorIds->isEmpty()) continue;

            $tutores = Tutor::whereHas('jugadores', fn ($q) => $q->whereIn('id', $jugadorIds))
                ->whereNotNull('email')
                ->where('email', '!=', '')
                ->get();

            foreach ($tutores as $tutor) {
                try {
                    Mail::to($tutor->email)->send(
                        new RecordatorioPartido($partido, $nombreEquipo, $colorPrimario)
                    );
                    $totalEnviados++;
                    $this->line("  ✓ {$tutor->email} — vs {$partido->rival}");
                } catch (\Throwable $e) {
                    $this->warn("  ✗ {$tutor->email}: {$e->getMessage()}");
                }
            }
        }

        $this->info("Recordatorios enviados: {$totalEnviados}");
        return self::SUCCESS;
    }
}
