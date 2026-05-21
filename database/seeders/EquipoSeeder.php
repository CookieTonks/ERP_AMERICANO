<?php

namespace Database\Seeders;

use App\Models\Equipo;
use Illuminate\Database\Seeder;

class EquipoSeeder extends Seeder
{
    public function run(): void
    {
        Equipo::create([
            'nombre' => 'Americano Cookie',
            'color_primario' => '#0c0c0d',
            'color_secundario' => '#702218',
            'color_acento' => '#ffffff',
        ]);
    }
}
