<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Temporada;
use App\Models\Torneo;
use Illuminate\Database\Seeder;

class TorneosSeeder extends Seeder
{
    public function run(): void
    {
        $temporada = Temporada::where('anio', 2026)->first();

        $cats = Categoria::pluck('id', 'nombre');

        Torneo::create(['nombre' => 'Liga Regio Infantil',  'temporada_id' => $temporada->id, 'categoria_id' => $cats['Infantil']]);
        Torneo::create(['nombre' => 'Liga Regio Juvenil',   'temporada_id' => $temporada->id, 'categoria_id' => $cats['Juvenil']]);
        Torneo::create(['nombre' => 'Liga Regio Junior',    'temporada_id' => $temporada->id, 'categoria_id' => $cats['Junior']]);
        Torneo::create(['nombre' => 'Copa Americano 2026',  'temporada_id' => $temporada->id, 'categoria_id' => $cats['Varonil']]);
    }
}
