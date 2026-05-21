<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tutor extends Model
{
    protected $table = 'tutores';

    protected $fillable = [
        'nombre', 'telefono', 'email', 'parentesco', 'notas', 'user_id',
    ];

    public function jugadores(): HasMany
    {
        return $this->hasMany(Jugador::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
