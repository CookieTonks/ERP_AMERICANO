<?php

namespace Database\Seeders;

use App\Models\ConceptoPago;
use Illuminate\Database\Seeder;

class ConceptosPagoSeeder extends Seeder
{
    public function run(): void
    {
        $conceptos = [
            ['nombre' => 'Inscripción',   'monto_sugerido' => 500.00],
            ['nombre' => 'Mensualidad',   'monto_sugerido' => 350.00],
            ['nombre' => 'Uniforme',      'monto_sugerido' => 800.00],
            ['nombre' => 'Equipamiento',  'monto_sugerido' => 1200.00],
            ['nombre' => 'Torneo',        'monto_sugerido' => 200.00],
        ];

        foreach ($conceptos as $c) {
            ConceptoPago::create([...$c, 'activo' => true]);
        }
    }
}
