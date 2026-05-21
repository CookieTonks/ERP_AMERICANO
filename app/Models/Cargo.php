<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cargo extends Model
{
    protected $fillable = [
        'jugador_id', 'cargo_grupo_id', 'concepto_pago_id',
        'descripcion', 'monto', 'fecha_vencimiento',
    ];

    protected function casts(): array
    {
        return [
            'monto'             => 'decimal:2',
            'fecha_vencimiento' => 'date',
        ];
    }

    public function jugador(): BelongsTo
    {
        return $this->belongsTo(Jugador::class);
    }

    public function conceptoPago(): BelongsTo
    {
        return $this->belongsTo(ConceptoPago::class);
    }

    public function cargoGrupo(): BelongsTo
    {
        return $this->belongsTo(CargoGrupo::class);
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class);
    }

    // Requiere withSum('pagos','monto') en la query
    public function saldoPendiente(): float
    {
        return max(0, (float) $this->monto - (float) ($this->pagos_sum_monto ?? 0));
    }

    public function estatus(): string
    {
        $pagado = (float) ($this->pagos_sum_monto ?? 0);
        if ($pagado <= 0)                         return 'pendiente';
        if ($pagado >= (float) $this->monto)      return 'pagado';
        return 'parcial';
    }
}
