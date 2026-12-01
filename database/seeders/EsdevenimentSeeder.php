<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EsdevenimentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('esdeveniment')-> insert([
            [
                'Nom' => 'LAL-D',
                'Descripcio' => 'Estant de LAL-D',
                'Ubicacio' => 'Pati',
                'Data' => '2026-12-18',
                'Hora_Inici' => '15:00:00',
                'Hora_Finalitzacio' => '17:00:00',
                'Puntuacio' => 1,
                'Estat' => true
            ],
            [
                'Nom' => 'Aprodega',
                'Descripcio' => "Estant d' aprodega",
                'Ubicacio' => 'Pati',
                'Data' => '2026-12-18',
                'Hora_Inici' => '15:00:00',
                'Hora_Finalitzacio' => '17:00:00',
                'Puntuacio' => 1,
                'Estat' => true
            ],
            [
                'Nom' => 'Bingo Musical',
                'Descripcio' => "Bingo Musical",
                'Ubicacio' => 'Aula de Tecnologia',
                'Data' => '2026-12-18',
                'Hora_Inici' => '15:00:00',
                'Hora_Finalitzacio' => '17:00:00',
                'Puntuacio' => 1,
                'Estat' => true
            ],
                        [
                'Nom' => 'Party LAN',
                'Descripcio' => "Party LAN",
                'Ubicacio' => 'Gimnàs',
                'Data' => '2026-12-18',
                'Hora_Inici' => '15:00:00',
                'Hora_Finalitzacio' => '17:00:00',
                'Puntuacio' => 1,
                'Estat' => true
            ],
            [
                'Nom' => 'Escape room',
                'Descripcio' => "Escape room",
                'Ubicacio' => 'A16',
                'Data' => '2026-12-18',
                'Hora_Inici' => '15:00:00',
                'Hora_Finalitzacio' => '17:00:00',
                'Puntuacio' => 1,
                'Estat' => true
            ],
        ]);
    }
}
