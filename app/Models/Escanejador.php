<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Escanejador extends Model
{
    protected $table = 'escanejador';

    protected $fillable = [
        'Nom',
        'Contrasenya',
        'QR_Personal',
    ];

    protected $hidden = [
        'Contrasenya',
    ];

    protected static function booted(): void
    {
        static::creating(function (Escanejador $escanejador) {
            if (! filled($escanejador->QR_Personal)) {
                $escanejador->QR_Personal = Str::random(64);
            }
        });
    }

    public function matriculacions(): HasMany
    {
        return $this->hasMany(Matriculacio::class, 'escanejador_id', 'id');
    }
}
