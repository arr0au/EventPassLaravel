<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Str;

class Convidat extends Model
{
    protected $table = 'convidat';

    protected $fillable = ['DNI_NIE', 'Nom', 'Cognom', 'Correu', 'QR_Personal', 'alumne_id'];

    protected static function booted(): void
    {
        static::creating(function (Convidat $convidat) {
            if (! filled($convidat->QR_Personal)) {
                $convidat->QR_Personal = Str::random(64);
            }
        });
    }

    // Un convidat pertany a un alumne
    public function alumne(): BelongsTo
    {
        return $this->belongsTo(Alumne::class, 'alumne_id', 'id');
    }

    // Relació polimòrfica amb matriculacio (connectada per DNI_NIE)
    public function matriculacions(): MorphMany
    {
        return $this->morphMany(Matriculacio::class, 'persona', 'Tipus_Persona', 'persona_id', 'DNI_NIE');
    }
}
