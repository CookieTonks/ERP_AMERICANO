<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Configuracion extends Model
{
    protected $table = 'configuracion';
    protected $primaryKey = 'clave';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['clave', 'valor'];

    public static function get(string $clave, mixed $default = null): mixed
    {
        return Cache::remember("config.{$clave}", 3600, function () use ($clave, $default) {
            $registro = static::find($clave);
            return $registro ? $registro->valor : $default;
        });
    }

    public static function set(string $clave, mixed $valor): void
    {
        static::updateOrCreate(['clave' => $clave], ['valor' => $valor]);
        Cache::forget("config.{$clave}");
    }

    public static function temporadaActiva(): ?Temporada
    {
        $id = static::get('temporada_activa_id');
        return $id ? Temporada::find($id) : null;
    }
}
