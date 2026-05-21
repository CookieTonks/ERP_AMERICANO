<?php

namespace Database\Seeders;

use App\Models\Tutor;
use App\Models\User;
use Illuminate\Database\Seeder;

class TutoresSeeder extends Seeder
{
    public function run(): void
    {
        $userTutor = User::where('email', 'tutor@cookiecodes.com')->first();

        Tutor::create([
            'nombre'      => 'María García',
            'telefono'    => '8112345678',
            'email'       => 'tutor@cookiecodes.com',
            'parentesco'  => 'Mamá',
            'user_id'     => $userTutor->id,
        ]);

        Tutor::create([
            'nombre'     => 'Carlos Rodríguez',
            'telefono'   => '8198765432',
            'email'      => 'carlos.rodriguez@gmail.com',
            'parentesco' => 'Papá',
        ]);

        Tutor::create([
            'nombre'     => 'Ana Martínez',
            'telefono'   => '8187654321',
            'email'      => 'ana.martinez@gmail.com',
            'parentesco' => 'Mamá',
        ]);

        Tutor::create([
            'nombre'     => 'Roberto López',
            'telefono'   => '8156789012',
            'email'      => 'roberto.lopez@gmail.com',
            'parentesco' => 'Papá',
        ]);

        Tutor::create([
            'nombre'     => 'Laura Sánchez',
            'telefono'   => '8143218765',
            'email'      => 'laura.sanchez@gmail.com',
            'parentesco' => 'Mamá',
        ]);
    }
}
