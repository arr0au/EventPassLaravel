<?php

namespace Database\Seeders;

use App\Models\Administrador;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Administrador::updateOrCreate(
            ['Usuari' => 'admin'],
            ['Contrasenya' => Hash::make('1234')],
        );
    }
}
