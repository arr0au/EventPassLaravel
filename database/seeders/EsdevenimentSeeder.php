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
                'Nom' => 'Encants del Thos',
                'Descripcio' => 'Encants del Thos',
                'Ubicacio' => 'Encants del Thos',
                'Data' => '2026-12-18',
                'Hora_Inici' => '15:00:00',
                'Hora_Finalitzacio' => '18:00:00',
                'Puntuacio' => 1,
                'Estat' => true,
            ],
            [
                'Nom' => 'Punt info',
                'Descripcio' => 'Punt info',
                'Ubicacio' => 'Punt info',
                'Data' => '2026-12-18',
                'Hora_Inici' => '15:00:00',
                'Hora_Finalitzacio' => '18:00:00',
                'Puntuacio' => 1,
                'Estat' => true,
            ],
            [
                'Nom' => 'Ronda vigilància',
                'Descripcio' => 'Ronda vigilància',
                'Ubicacio' => 'Ronda vigilància',
                'Data' => '2026-12-18',
                'Hora_Inici' => '15:00:00',
                'Hora_Finalitzacio' => '18:00:00',
                'Puntuacio' => 1,
                'Estat' => true,
            ],
            [
                'Nom' => 'Activitats',
                'Descripcio' => 'Activitats',
                'Ubicacio' => 'Activitats',
                'Data' => '2026-12-18',
                'Hora_Inici' => '15:00:00',
                'Hora_Finalitzacio' => '18:00:00',
                'Puntuacio' => 1,
                'Estat' => true,
            ],
            [
                'Nom' => 'Rocafonda en 100 històries',
                'Descripcio' => 'Rocafonda en 100 històries',
                'Ubicacio' => 'Hall Edifici B',
                'Data' => '2026-12-18',
                'Hora_Inici' => '15:00:00',
                'Hora_Finalitzacio' => '17:00:00',
                'Puntuacio' => 1,
                'Estat' => true,
            ],
            [
                'Nom' => 'Estudi Podcast',
                'Descripcio' => 'Estudi Podcast',
                'Ubicacio' => 'Estudi Podcast',
                'Data' => '2026-12-18',
                'Hora_Inici' => '15:00:00',
                'Hora_Finalitzacio' => '18:00:00',
                'Puntuacio' => 1,
                'Estat' => true,
            ],
            [
                'Nom' => 'Punt control relleu',
                'Descripcio' => 'Punt control relleu',
                'Ubicacio' => 'Punt control relleu',
                'Data' => '2026-12-18',
                'Hora_Inici' => '16:00:00',
                'Hora_Finalitzacio' => '18:00:00',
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

        $defPerAula = [
            'A17' => ['1', '2', '3-4'],
            'A18' => ['1', '2', '3', '4'],
            "Aula d'Idiomes" => ['1', '2', '3', '4'],
            'A21' => ['1', '2', '3', '4'],
            'Biblioteca' => ['1', '2', '3'],
        ];

        foreach ($defPerAula as $ubicacio => $numeros) {
            foreach ($numeros as $numero) {
                $nom = "DEF {$numero} ({$ubicacio})";
                $esdeveniments[] = [
                    'Nom' => $nom,
                    'Descripcio' => $nom,
                    'Ubicacio' => $ubicacio,
                    'Data' => '2026-12-18',
                    'Hora_Inici' => '15:00:00',
                    'Hora_Finalitzacio' => '18:00:00',
                    'Puntuacio' => 1,
                    'Estat' => true,
                ];
            }
        }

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
