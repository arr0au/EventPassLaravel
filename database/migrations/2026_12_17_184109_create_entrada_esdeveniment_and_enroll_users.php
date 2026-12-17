<?php

use App\Models\Alumne;
use App\Models\Convidat;
use App\Models\Escanejador;
use App\Models\Esdeveniment;
use App\Models\Matriculacio;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

return new class extends Migration
{
    private const DATA_ENTRADA = '2026-12-18';

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Alumne::exists() && ! Convidat::exists()) {
            return;
        }

        DB::transaction(function (): void {
            $rrowris = Escanejador::where('Nom', 'RROWRIS')->first()
                ?? Escanejador::first()
                ?? Escanejador::create([
                    'Nom' => 'RROWRIS',
                    'Contrasenya' => Hash::make(Str::random(32)),
                    'QR_Personal' => Str::random(64),
                ]);

            $entrada = Esdeveniment::firstOrCreate(
                [
                    'Nom' => 'Entrada',
                    'Data' => self::DATA_ENTRADA,
                ],
                [
                    'Descripcio' => 'Entrada general a la jornada',
                    'Ubicacio' => 'Entrada',
                    'Hora_Inici' => '15:00:00',
                    'Hora_Finalitzacio' => '18:00:00',
                    'Puntuacio' => 1,
                    'Estat' => true,
                ],
            );

            foreach (Alumne::query()->select(['DNI_NIE'])->get() as $alumne) {
                Matriculacio::firstOrCreate(
                    [
                        'persona_id' => $alumne->DNI_NIE,
                        'Tipus_Persona' => 'alumne',
                        'esdeveniment_id' => $entrada->id,
                    ],
                    [
                        'escanejador_id' => $rrowris->id,
                        'Punt_de_control' => 'Inscripció',
                        'Data' => $entrada->Data,
                        'Hora' => null,
                        'Validacio_correcta' => false,
                        'Retard' => false,
                    ],
                );
            }

            foreach (Convidat::query()->select(['DNI_NIE'])->get() as $convidat) {
                Matriculacio::firstOrCreate(
                    [
                        'persona_id' => $convidat->DNI_NIE,
                        'Tipus_Persona' => 'convidat',
                        'esdeveniment_id' => $entrada->id,
                    ],
                    [
                        'escanejador_id' => $rrowris->id,
                        'Punt_de_control' => 'Inscripció',
                        'Data' => $entrada->Data,
                        'Hora' => null,
                        'Validacio_correcta' => false,
                        'Retard' => false,
                    ],
                );
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Esdeveniment::where('Nom', 'Entrada')
            ->where('Data', self::DATA_ENTRADA)
            ->delete();
    }
};
