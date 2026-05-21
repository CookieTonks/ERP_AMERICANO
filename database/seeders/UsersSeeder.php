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
            'role' => 'developer',
        ]);

        User::create([
            'nombre' => 'Admin',
            'email' => 'admin@cookiecodes.com',
            'role' => 'admin',
        ]);

        User::create([
            'nombre' => 'Tutor Demo',
            'email' => 'tutor@cookiecodes.com',
            'role' => 'tutor',
        ]);

        User::create([
            'nombre' => 'Jugador Demo',
            'email' => 'jugador@cookiecodes.com',
            'role' => 'jugador',
        ]);
    }
}
