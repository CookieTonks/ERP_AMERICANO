<?php

namespace App\Console\Commands;

use App\Mail\RecordatorioPagoProximo;
use App\Models\Cargo;
use App\Models\Equipo;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class NotificarPagosProximos extends Command
{
    protected $signature   = 'pagos:notificar-proximos';
    protected $description = 'Envía recordatorio a tutores cuyos cargos vencen en 7 días';

    public function handle(): int
    {
        $fechaObjetivo = now()->addDays(7)->toDateString();

        // Cargos que vencen exactamente en 7 días con saldo pendiente
        $cargos = Cargo::with(['jugador.tutor', 'conceptoPago'])
            ->withSum('pagos', 'monto')
            ->whereDate('fecha_vencimiento', $fechaObjetivo)
            ->whereHas('jugador.tutor')
            ->get()
            ->filter(fn ($cargo) => $cargo->saldoPendiente() > 0);

        if ($cargos->isEmpty()) {
            $this->info('Sin pagos próximos a vencer en 7 días.');
            return self::SUCCESS;
        }

        $equipo        = Equipo::actual();
        $nombreEquipo  = $equipo->nombre ?? 'ERP Americano';
        $colorPrimario = $equipo->color_primario ?? '#1a3a5c';

        // Agrupar por tutor para enviar un solo correo por tutor
        $porTutor = $cargos->groupBy(fn ($c) => $c->jugador->tutor_id);

        $enviados = 0;

        foreach ($porTutor as $tutorId => $cargosTutor) {
            $tutor = $cargosTutor->first()->jugador->tutor;

            if (!$tutor?->email) {
                $this->warn("  — {$tutor?->nombre}: sin email registrado.");
                continue;
            }

            try {
                Mail::to($tutor->email)->send(
                    new RecordatorioPagoProximo($tutor, $cargosTutor, $nombreEquipo, $colorPrimario)
                );
                $enviados++;
                $this->line("  ✓ {$tutor->email} ({$cargosTutor->count()} cargo(s))");
            } catch (\Throwable $e) {
                $this->warn("  ✗ {$tutor->email}: {$e->getMessage()}");
            }
        }

        $this->info("Recordatorios enviados: {$enviados}");
        return self::SUCCESS;
    }
}
