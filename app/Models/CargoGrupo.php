<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CargoGrupo extends Model
{
    protected $table = 'cargo_grupos';

    protected $fillable = [
        'nombre', 'concepto_pago_id', 'temporada_id', 'categoria_id',
        'monto', 'fecha_vencimiento',
    ];

    protected function casts(): array
    {
        return [
            'monto'             => 'decimal:2',
            'fecha_vencimiento' => 'date',
        ];
    }

    public function conceptoPago(): BelongsTo
    {
        return $this->belongsTo(ConceptoPago::class);
    }

    public function temporada(): BelongsTo
    {
        return $this->belongsTo(Temporada::class);
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function cargos(): HasMany
    {
        return $this->hasMany(Cargo::class);
    }
}
