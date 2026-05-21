<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Partido extends Model
{
    protected $fillable = ['torneo_id', 'fecha', 'hora', 'rival', 'lugar', 'resultado'];

    protected function casts(): array
    {
        return ['fecha' => 'date'];
    }

    public function torneo(): BelongsTo
    {
        return $this->belongsTo(Torneo::class);
    }
}
