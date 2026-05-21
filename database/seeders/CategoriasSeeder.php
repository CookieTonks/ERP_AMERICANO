<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriasSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Infantil', 'Juvenil', 'Junior', 'Femenil', 'Varonil'] as $nombre) {
            Categoria::create(['nombre' => $nombre, 'activa' => true]);
        }
    }
}
