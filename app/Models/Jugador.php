<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Jugador extends Model
{
    protected $table = 'jugadores';

    protected $fillable = [
        'nombre', 'fecha_nacimiento', 'foto', 'tutor_id', 'user_id',
    ];

    protected function casts(): array
    {
        return ['fecha_nacimiento' => 'date'];
    }

    public function tutor(): BelongsTo
    {
        return $this->belongsTo(Tutor::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function temporadas(): HasMany
    {
        return $this->hasMany(JugadorTemporada::class);
    }

    public function cargos(): HasMany
    {
        return $this->hasMany(Cargo::class);
    }

    public function temporadaActual(): HasOne
    {
        $temporadaId = Configuracion::get('temporada_activa_id');
        return $this->hasOne(JugadorTemporada::class)
            ->where('temporada_id', $temporadaId);
    }

    public function edad(): ?int
    {
        return $this->fecha_nacimiento?->age;
    }
}
