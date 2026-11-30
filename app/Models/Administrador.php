<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Administrador extends Model
{
    protected $table = 'administrador';

    protected $fillable = [
        'Usuari',
        'Contrasenya',
    ];

    protected $hidden = [
        'Contrasenya',
    ];
}
