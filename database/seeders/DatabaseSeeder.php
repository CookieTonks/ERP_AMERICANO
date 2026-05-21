<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        foreach ([
            'pagos', 'cargos', 'cargo_grupos', 'jugador_temporada',
            'jugadores', 'tutores', 'partidos', 'torneos',
            'temporadas', 'categorias', 'conceptos_pago',
            'users', 'equipo', 'configuracion',
        ] as $tabla) {
            DB::table($tabla)->truncate();
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->call([
            EquipoSeeder::class,
            UsersSeeder::class,
            CategoriasSeeder::class,
            TemporadasSeeder::class,
            TorneosSeeder::class,
            TutoresSeeder::class,
            JugadoresSeeder::class,
            ConceptosPagoSeeder::class,
            CargosYPagosSeeder::class,
            PartidosSeeder::class,
        ]);
    }
}
