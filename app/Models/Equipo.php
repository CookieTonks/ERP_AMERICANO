<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Equipo extends Model
{
    protected $table = 'equipo';

    protected $fillable = [
        'nombre',
        'logo',
        'color_primario',
        'color_secundario',
        'color_acento',
    ];

    public static function actual(): self
    {
        return Cache::remember('equipo.actual', 3600, function () {
            return static::firstOrCreate([], [
                'nombre'           => 'Mi Equipo',
                'color_primario'   => '#1a3a5c',
                'color_secundario' => '#e8b400',
                'color_acento'     => '#ffffff',
            ]);
        });
    }

    public static function limpiarCache(): void
    {
        Cache::forget('equipo.actual');
    }
}
