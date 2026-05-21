<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Temporada extends Model
{
    protected $fillable = ['nombre', 'anio'];

    public function esActiva(): bool
    {
        return Configuracion::get('temporada_activa_id') == $this->id;
    }
}
