<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'nombre' => 'Developer',
            'email' => 'developer@cookiecodes.com',
            'password' => bcrypt('Developer26.'),
            'role' => 'developer',
        ]);

        User::create([
            'nombre' => 'Admin',
            'email' => 'admin@cookiecodes.com',
            'password' => bcrypt('Admin26.'),
            'role' => 'admin',
        ]);

        User::create([
            'nombre' => 'Tutor Demo',
            'email' => 'tutor@cookiecodes.com',
            'password' => bcrypt('Tutor26.'),
            'role' => 'tutor',
        ]);

        User::create([
            'nombre' => 'Jugador Demo',
            'email' => 'jugador@cookiecodes.com',
            'password' => bcrypt('Jugador26.'),
            'role' => 'jugador',
        ]);
    }
}
