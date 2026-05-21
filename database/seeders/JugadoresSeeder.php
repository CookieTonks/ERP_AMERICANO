<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Jugador;
use App\Models\Temporada;
use App\Models\Tutor;
use App\Models\User;
use Illuminate\Database\Seeder;

class JugadoresSeeder extends Seeder
{
    public function run(): void
    {
        $temporada = Temporada::where('anio', 2026)->first();
        $cats = Categoria::pluck('id', 'nombre');
        $tutores = Tutor::pluck('id', 'nombre');
        $userJugador = User::where('email', 'jugador@cookiecodes.com')->first();

        $data = [
            ['nombre' => 'Diego García', 'nacimiento' => '2014-03-15', 'tutor' => 'María García', 'categoria' => 'Infantil', 'user_id' => $userJugador->id],
            ['nombre' => 'Sebastián García', 'nacimiento' => '2013-07-22', 'tutor' => 'María García', 'categoria' => 'Infantil'],
            ['nombre' => 'Andrés Rodríguez', 'nacimiento' => '2011-11-08', 'tutor' => 'Carlos Rodríguez', 'categoria' => 'Juvenil'],
            ['nombre' => 'Luis Rodríguez', 'nacimiento' => '2010-05-30', 'tutor' => 'Carlos Rodríguez', 'categoria' => 'Juvenil'],
            ['nombre' => 'Emilio Martínez', 'nacimiento' => '2008-09-14', 'tutor' => 'Ana Martínez', 'categoria' => 'Junior'],
            ['nombre' => 'Pablo Martínez', 'nacimiento' => '2009-02-19', 'tutor' => 'Ana Martínez', 'categoria' => 'Junior'],
            ['nombre' => 'Fernando López', 'nacimiento' => '2006-12-03', 'tutor' => 'Roberto López', 'categoria' => 'Varonil'],
            ['nombre' => 'Miguel Sánchez', 'nacimiento' => '2007-04-27', 'tutor' => 'Laura Sánchez', 'categoria' => 'Varonil'],
        ];

        foreach ($data as $d) {
            $jugador = Jugador::create([
                'nombre' => $d['nombre'],
                'fecha_nacimiento' => $d['nacimiento'],
                'tutor_id' => $tutores[$d['tutor']],
                'user_id' => $d['user_id'] ?? null,
            ]);

            $jugador->temporadas()->create([
                'temporada_id' => $temporada->id,
                'categoria_id' => $cats[$d['categoria']],
                'activo' => true,
            ]);
        }
    }
}
