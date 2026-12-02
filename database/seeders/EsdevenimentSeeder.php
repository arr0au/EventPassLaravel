<?php

namespace Database\Seeders;

use App\Models\Esdeveniment;
use Illuminate\Database\Seeder;

class EsdevenimentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $esdeveniments = [
            [
                'Nom' => 'LAL-D',
                'Descripcio' => 'Estant de LAL-D',
                'Ubicacio' => 'Pati',
                'Data' => '2026-12-18',
                'Hora_Inici' => '15:00:00',
                'Hora_Finalitzacio' => '17:00:00',
                'Puntuacio' => 1,
                'Estat' => true,
            ],
            [
                'Nom' => 'Aprodega',
                'Descripcio' => "Estant d' aprodega",
                'Ubicacio' => 'Pati',
                'Data' => '2026-12-18',
                'Hora_Inici' => '15:00:00',
                'Hora_Finalitzacio' => '17:00:00',
                'Puntuacio' => 1,
                'Estat' => true,
            ],
            [
                'Nom' => 'Bingo Musical',
                'Descripcio' => 'Bingo Musical',
                'Ubicacio' => 'Aula de Tecnologia',
                'Data' => '2026-12-18',
                'Hora_Inici' => '15:00:00',
                'Hora_Finalitzacio' => '17:00:00',
                'Puntuacio' => 1,
                'Estat' => true,
            ],
            [
                'Nom' => 'Party LAN',
                'Descripcio' => 'Party LAN',
                'Ubicacio' => 'Gimnàs',
                'Data' => '2026-12-18',
                'Hora_Inici' => '15:00:00',
                'Hora_Finalitzacio' => '17:00:00',
                'Puntuacio' => 1,
                'Estat' => true,
            ],
            [
                'Nom' => 'Escape room',
                'Descripcio' => 'Escape room',
                'Ubicacio' => 'A16',
                'Data' => '2026-12-18',
                'Hora_Inici' => '15:00:00',
                'Hora_Finalitzacio' => '17:00:00',
                'Puntuacio' => 1,
                'Estat' => true,
            ],
            [
                'Nom' => 'Taller sobre IA',
                'Descripcio' => 'Taller sobre IA',
                'Ubicacio' => 'A19',
                'Data' => '2026-12-18',
                'Hora_Inici' => '15:00:00',
                'Hora_Finalitzacio' => '17:00:00',
                'Puntuacio' => 1,
                'Estat' => true,
            ],
            [
                'Nom' => 'Kahoot Solidari',
                'Descripcio' => 'Kahoot Solidari',
                'Ubicacio' => 'A20',
                'Data' => '2026-12-18',
                'Hora_Inici' => '15:00:00',
                'Hora_Finalitzacio' => '17:00:00',
                'Puntuacio' => 1,
                'Estat' => true,
            ],
            [
                'Nom' => 'Battle Building',
                'Descripcio' => 'Battle Building',
                'Ubicacio' => 'Gimnàs',
                'Data' => '2026-12-18',
                'Hora_Inici' => '15:00:00',
                'Hora_Finalitzacio' => '17:00:00',
                'Puntuacio' => 1,
                'Estat' => true,
            ],
            [
                'Nom' => "L'Entorn",
                'Descripcio' => 'Xerrada del Entorn',
                'Ubicacio' => 'Pati',
                'Data' => '2026-12-18',
                'Hora_Inici' => '15:00:00',
                'Hora_Finalitzacio' => '17:00:00',
                'Puntuacio' => 1,
                'Estat' => true,
            ],
            [
                'Nom' => 'Presentació 1 (Primera Hora)',
                'Descripcio' => 'Presentació 1 (Primera Hora)',
                'Ubicacio' => 'A17',
                'Data' => '2026-12-18',
                'Hora_Inici' => '15:00:00',
                'Hora_Finalitzacio' => '16:00:00',
                'Puntuacio' => 1,
                'Estat' => true,
            ],
            [
                'Nom' => 'Presentació 2 (Primera Hora)',
                'Descripcio' => 'Presentació 2 (Primera Hora)',
                'Ubicacio' => 'A18',
                'Data' => '2026-12-18',
                'Hora_Inici' => '15:00:00',
                'Hora_Finalitzacio' => '16:00:00',
                'Puntuacio' => 1,
                'Estat' => true,
            ],
            [
                'Nom' => 'Presentació 3 (Primera Hora)',
                'Descripcio' => 'Presentació 3 (Primera Hora)',
                'Ubicacio' => "Aula d'Idiomes",
                'Data' => '2026-12-18',
                'Hora_Inici' => '15:00:00',
                'Hora_Finalitzacio' => '16:00:00',
                'Puntuacio' => 1,
                'Estat' => true,
            ],
            [
                'Nom' => 'Presentació 4 (Primera Hora)',
                'Descripcio' => 'Presentació 4 (Primera Hora)',
                'Ubicacio' => 'A21',
                'Data' => '2026-12-18',
                'Hora_Inici' => '15:00:00',
                'Hora_Finalitzacio' => '16:00:00',
                'Puntuacio' => 1,
                'Estat' => true,
            ],
            [
                'Nom' => 'Presentació 5 (Primera Hora)',
                'Descripcio' => 'Presentació 5 (Primera Hora)',
                'Ubicacio' => 'Biblioteca',
                'Data' => '2026-12-18',
                'Hora_Inici' => '15:00:00',
                'Hora_Finalitzacio' => '16:00:00',
                'Puntuacio' => 1,
                'Estat' => true,
            ],
            [
                'Nom' => 'Presentació 1 (Segona Hora)',
                'Descripcio' => 'Presentació 1 (Segona Hora)',
                'Ubicacio' => 'A17',
                'Data' => '2026-12-18',
                'Hora_Inici' => '16:00:00',
                'Hora_Finalitzacio' => '17:00:00',
                'Puntuacio' => 1,
                'Estat' => true,
            ],
            [
                'Nom' => 'Presentació 2 (Segona Hora)',
                'Descripcio' => 'Presentació 2 (Segona Hora)',
                'Ubicacio' => 'A18',
                'Data' => '2026-12-18',
                'Hora_Inici' => '16:00:00',
                'Hora_Finalitzacio' => '17:00:00',
                'Puntuacio' => 1,
                'Estat' => true,
            ],
            [
                'Nom' => 'Presentació 3 (Segona Hora)',
                'Descripcio' => 'Presentació 3 (Segona Hora)',
                'Ubicacio' => "Aula d'Idiomes",
                'Data' => '2026-12-18',
                'Hora_Inici' => '16:00:00',
                'Hora_Finalitzacio' => '17:00:00',
                'Puntuacio' => 1,
                'Estat' => true,
            ],
            [
                'Nom' => 'Presentació 4 (Segona Hora)',
                'Descripcio' => 'Presentació 4 (Segona Hora)',
                'Ubicacio' => 'A21',
                'Data' => '2026-12-18',
                'Hora_Inici' => '16:00:00',
                'Hora_Finalitzacio' => '17:00:00',
                'Puntuacio' => 1,
                'Estat' => true,
            ],
            [
                'Nom' => 'Presentació 5 (Segona Hora)',
                'Descripcio' => 'Presentació 5 (Segona Hora)',
                'Ubicacio' => 'Biblioteca',
                'Data' => '2026-12-18',
                'Hora_Inici' => '16:00:00',
                'Hora_Finalitzacio' => '17:00:00',
                'Puntuacio' => 1,
                'Estat' => true,
            ],
        ];

        foreach ($esdeveniments as $esdeveniment) {
            Esdeveniment::updateOrCreate(
                [
                    'Nom' => $esdeveniment['Nom'],
                    'Data' => $esdeveniment['Data'],
                    'Hora_Inici' => $esdeveniment['Hora_Inici'],
                ],
                $esdeveniment,
            );
        }
    }
}
