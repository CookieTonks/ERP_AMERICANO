<?php

namespace Database\Seeders;

use App\Models\Configuracion;
use App\Models\Temporada;
use Illuminate\Database\Seeder;

class TemporadasSeeder extends Seeder
{
    public function run(): void
    {
        $t2025 = Temporada::create(['nombre' => 'Temporada', 'anio' => 2025]);
        $t2026 = Temporada::create(['nombre' => 'Temporada', 'anio' => 2026]);

        Configuracion::set('temporada_activa_id', $t2026->id);
    }
}
