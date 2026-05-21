<?php

namespace Database\Seeders;

use App\Models\Partido;
use App\Models\Torneo;
use Illuminate\Database\Seeder;

class PartidosSeeder extends Seeder
{
    public function run(): void
    {
        $torneos = Torneo::pluck('id', 'nombre');

        $partidos = [
            // Infantil
            ['torneo' => 'Liga Regio Infantil', 'fecha' => '2026-02-08', 'hora' => '10:00', 'rival' => 'Tigres Infantil',    'lugar' => 'Campo Norte',    'resultado' => 'ganado'],
            ['torneo' => 'Liga Regio Infantil', 'fecha' => '2026-02-22', 'hora' => '10:00', 'rival' => 'Rayados Infantil',  'lugar' => 'Campo Sur',      'resultado' => 'empate'],
            ['torneo' => 'Liga Regio Infantil', 'fecha' => '2026-03-08', 'hora' => '11:00', 'rival' => 'Bravos Infantil',   'lugar' => 'Campo Norte',    'resultado' => 'ganado'],
            ['torneo' => 'Liga Regio Infantil', 'fecha' => '2026-03-22', 'hora' => '10:00', 'rival' => 'Leones Infantil',   'lugar' => 'Campo Central',  'resultado' => 'perdido'],
            ['torneo' => 'Liga Regio Infantil', 'fecha' => '2026-06-14', 'hora' => '10:00', 'rival' => 'Halcones Infantil', 'lugar' => 'Campo Norte',    'resultado' => 'pendiente'],

            // Juvenil
            ['torneo' => 'Liga Regio Juvenil',  'fecha' => '2026-02-08', 'hora' => '12:00', 'rival' => 'Tigres Juvenil',    'lugar' => 'Campo Norte',    'resultado' => 'ganado'],
            ['torneo' => 'Liga Regio Juvenil',  'fecha' => '2026-02-22', 'hora' => '12:00', 'rival' => 'Pumas Juvenil',     'lugar' => 'Estadio UANL',   'resultado' => 'perdido'],
            ['torneo' => 'Liga Regio Juvenil',  'fecha' => '2026-03-15', 'hora' => '12:00', 'rival' => 'Bravos Juvenil',    'lugar' => 'Campo Sur',      'resultado' => 'ganado'],
            ['torneo' => 'Liga Regio Juvenil',  'fecha' => '2026-06-21', 'hora' => '12:00', 'rival' => 'Coyotes Juvenil',   'lugar' => 'Campo Norte',    'resultado' => 'pendiente'],

            // Junior
            ['torneo' => 'Liga Regio Junior',   'fecha' => '2026-02-15', 'hora' => '14:00', 'rival' => 'Acereros Junior',   'lugar' => 'Campo Central',  'resultado' => 'perdido'],
            ['torneo' => 'Liga Regio Junior',   'fecha' => '2026-03-01', 'hora' => '14:00', 'rival' => 'Vikingos Junior',   'lugar' => 'Campo Norte',    'resultado' => 'ganado'],
            ['torneo' => 'Liga Regio Junior',   'fecha' => '2026-03-29', 'hora' => '14:00', 'rival' => 'Condores Junior',   'lugar' => 'Campo Sur',      'resultado' => 'empate'],
            ['torneo' => 'Liga Regio Junior',   'fecha' => '2026-06-28', 'hora' => '14:00', 'rival' => 'Lobos Junior',      'lugar' => 'Campo Central',  'resultado' => 'pendiente'],

            // Varonil / Copa
            ['torneo' => 'Copa Americano 2026', 'fecha' => '2026-04-05', 'hora' => '16:00', 'rival' => 'Toros Varonil',     'lugar' => 'Estadio Regio',  'resultado' => 'ganado'],
            ['torneo' => 'Copa Americano 2026', 'fecha' => '2026-04-19', 'hora' => '16:00', 'rival' => 'Piratas Varonil',   'lugar' => 'Estadio Regio',  'resultado' => 'ganado'],
            ['torneo' => 'Copa Americano 2026', 'fecha' => '2026-05-03', 'hora' => '16:00', 'rival' => 'Guerreros Varonil', 'lugar' => 'Campo Central',  'resultado' => 'perdido'],
            ['torneo' => 'Copa Americano 2026', 'fecha' => '2026-07-05', 'hora' => '16:00', 'rival' => 'Diablos Varonil',   'lugar' => 'Estadio Regio',  'resultado' => 'pendiente'],
        ];

        foreach ($partidos as $p) {
            Partido::create([
                'torneo_id' => $torneos[$p['torneo']],
                'fecha'     => $p['fecha'],
                'hora'      => $p['hora'],
                'rival'     => $p['rival'],
                'lugar'     => $p['lugar'],
                'resultado' => $p['resultado'],
            ]);
        }
    }
}
