<?php

namespace Database\Seeders;

use App\Models\Escanejador;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class EscanejadorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $escanejador = Escanejador::firstOrNew(['Nom' => 'RROWRIS']);

        if (! $escanejador->exists) {
            $escanejador->Contrasenya = Hash::make(Str::random(32));
        }

        if (! filled($escanejador->QR_Personal)) {
            $escanejador->QR_Personal = Str::random(64);
        }

        $escanejador->save();
    }
}
