<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConceptoPago extends Model
{
    protected $table = 'conceptos_pago';

    protected $fillable = ['nombre', 'monto_sugerido', 'activo'];

    protected function casts(): array
    {
        return [
            'monto_sugerido' => 'decimal:2',
            'activo'         => 'boolean',
        ];
    }
}
