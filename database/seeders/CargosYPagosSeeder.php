<?php

namespace Database\Seeders;

use App\Models\Cargo;
use App\Models\CargoGrupo;
use App\Models\ConceptoPago;
use App\Models\Jugador;
use App\Models\Pago;
use App\Models\Temporada;
use Illuminate\Database\Seeder;

class CargosYPagosSeeder extends Seeder
{
    public function run(): void
    {
        $temporada  = Temporada::where('anio', 2026)->first();
        $jugadores  = Jugador::with('temporadaActual')->get();
        $inscripcion = ConceptoPago::where('nombre', 'Inscripción')->first();
        $mensualidad = ConceptoPago::where('nombre', 'Mensualidad')->first();
        $uniforme    = ConceptoPago::where('nombre', 'Uniforme')->first();

        // Cargo grupal de inscripción para todos
        $grupo = CargoGrupo::create([
            'nombre'           => 'Inscripción Temporada 2026',
            'concepto_pago_id' => $inscripcion->id,
            'temporada_id'     => $temporada->id,
            'categoria_id'     => null,
            'monto'            => $inscripcion->monto_sugerido,
            'fecha_vencimiento'=> '2026-02-28',
        ]);

        foreach ($jugadores as $jugador) {
            // Cargo inscripción (grupal)
            $cargoInsc = Cargo::create([
                'jugador_id'       => $jugador->id,
                'cargo_grupo_id'   => $grupo->id,
                'concepto_pago_id' => $inscripcion->id,
                'monto'            => $inscripcion->monto_sugerido,
                'fecha_vencimiento'=> '2026-02-28',
            ]);

            // Pago completo de inscripción para la mitad
            if ($jugador->id % 2 === 0) {
                Pago::create([
                    'cargo_id' => $cargoInsc->id,
                    'monto'    => $inscripcion->monto_sugerido,
                    'fecha'    => '2026-01-15',
                    'metodo'   => 'transferencia',
                ]);
            }

            // Cargo mensualidad individual
            $cargoMens = Cargo::create([
                'jugador_id'       => $jugador->id,
                'concepto_pago_id' => $mensualidad->id,
                'monto'            => $mensualidad->monto_sugerido,
                'fecha_vencimiento'=> '2026-05-31',
            ]);

            // Pago parcial para algunos
            if ($jugador->id % 3 === 0) {
                Pago::create([
                    'cargo_id' => $cargoMens->id,
                    'monto'    => 200.00,
                    'fecha'    => '2026-05-01',
                    'metodo'   => 'efectivo',
                ]);
            }

            // Cargo uniforme solo para primeros 4
            if ($jugador->id <= 4) {
                $cargoUni = Cargo::create([
                    'jugador_id'       => $jugador->id,
                    'concepto_pago_id' => $uniforme->id,
                    'monto'            => $uniforme->monto_sugerido,
                    'fecha_vencimiento'=> '2026-03-15',
                ]);

                Pago::create([
                    'cargo_id' => $cargoUni->id,
                    'monto'    => $uniforme->monto_sugerido,
                    'fecha'    => '2026-03-10',
                    'metodo'   => 'tarjeta',
                ]);
            }
        }
    }
}
