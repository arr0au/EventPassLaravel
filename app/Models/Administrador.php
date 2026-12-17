<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Administrador extends Model
{
    public const OWNER_USUARI = 'RROWRIS';

    protected $table = 'administrador';

    protected $fillable = [
        'Usuari',
        'Contrasenya',
    ];

    protected $hidden = [
        'Contrasenya',
    ];

    public function esOwner(): bool
    {
        return strcasecmp((string) ($this->getOriginal('Usuari') ?? $this->Usuari), self::OWNER_USUARI) === 0;
    }

    protected static function booted(): void
    {
        static::updating(fn (Administrador $admin): bool => ! $admin->esOwner());
        static::deleting(fn (Administrador $admin): bool => ! $admin->esOwner());
    }
}
