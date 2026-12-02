<?php

namespace Database\Seeders;

use App\Models\Escanejador;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class EscanejadorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Escanejador::updateOrCreate(
            ['Nom' => 'escanejador'],
            ['Contrasenya' => Hash::make('1234')],
        );
    }
}
