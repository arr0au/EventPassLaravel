<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Str;

class Alumne extends Model
{
    protected $table = 'alumne';

    protected $fillable = ['DNI_NIE', 'Nom', 'Cognom', 'Correu', 'Contrasenya', 'Invitacions_Disponibles', 'Puntuacio', 'GrupClasse', 'Acces_Lliure'];

    protected $hidden = ['Contrasenya'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'Acces_Lliure' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Alumne $alumne) {
            if (! filled($alumne->QR_Personal)) {
                $alumne->QR_Personal = Str::random(64);
            }
        });
    }

    // Un alumne pot portar molts convidats
    public function convidats(): HasMany
    {
        return $this->hasMany(Convidat::class, 'alumne_id', 'id');
    }

    // Relació polimòrfica amb matriculacio (connectada per DNI_NIE)
    public function matriculacions(): MorphMany
    {
        return $this->morphMany(Matriculacio::class, 'persona', 'Tipus_Persona', 'persona_id', 'DNI_NIE');
    }
}
