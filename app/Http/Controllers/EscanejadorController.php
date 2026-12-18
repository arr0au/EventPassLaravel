<?php

namespace App\Http\Controllers;

use App\Models\Alumne;
use App\Models\Escanejador;
use App\Models\Esdeveniment;
use App\Models\Matriculacio;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EscanejadorController extends Controller
{
    /** @var array<int, string> */
    private const ESCANEJADORS_COMPARTITS = [
        'RROWRIS',
        'profeschupiguaisJS26',
    ];

    public function inici(Request $request)
    {
        $escanejador = Escanejador::findOrFail($request->session()->get('usuari_id'));

        $esdevenimentsActius = Esdeveniment::where('Estat', true)
            ->with(['matriculacions' => fn ($q) => $q->where('Tipus_Persona', 'alumne')])
            ->orderBy('Data')
            ->orderBy('Hora_Inici')
            ->get();

        $esdevenimentId = $request->integer('esdeveniment_id');
        $esdevenimentSeleccionat = $esdevenimentId > 0
            ? $esdevenimentsActius->firstWhere('id', $esdevenimentId)
            : null;

        $registresActe = $esdevenimentSeleccionat
            ? Matriculacio::with('persona')
                ->where('esdeveniment_id', $esdevenimentSeleccionat->id)
                ->where('Tipus_Persona', 'alumne')
                ->orderByDesc('Validacio_correcta')
                ->orderByDesc('Hora')
                ->get()
            : collect();

        return view('user.inici_escanejador', compact(
            'escanejador',
            'esdevenimentsActius',
            'esdevenimentSeleccionat',
            'registresActe'
        ));
    }

    public function buscarAlumne(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'codi_qr' => 'required|string|max:256',
        ]);

        $escanejador = Escanejador::findOrFail($request->session()->get('usuari_id'));
        $codi = trim($validated['codi_qr']);

        $alumne = Alumne::where('DNI_NIE', $codi)
            ->orWhere('QR_Personal', $codi)
            ->first();

        if (! $alumne && $escanejadorEscanejat = Escanejador::where('QR_Personal', $codi)->first()) {
            $permes = in_array($escanejador->Nom, config('services.jornada.escanejadors_porta', []), true);

            return redirect()
                ->route('escanejador.inici')
                ->with('resultat_qr', $permes
                    ? [
                        'correcte' => true,
                        'tipus' => 'acces_lliure',
                        'titol' => 'Escanejador',
                        'missatge' => "{$escanejadorEscanejat->Nom} és escanejador: accés permès.",
                    ]
                    : [
                        'correcte' => false,
                        'titol' => 'Incorrecte',
                        'missatge' => 'Els escanejadors no poden escanejar altres escanejadors.',
                    ]);
        }

        if (! $alumne) {
            return redirect()
                ->route('escanejador.inici')
                ->with('resultat_qr', [
                    'correcte' => false,
                    'titol' => 'Incorrecte',
                    'missatge' => 'El codi introduït no coincideix amb cap alumne a la base de dades.',
                ]);
        }

        $matriculacionsActives = Matriculacio::with('esdeveniment')
            ->where('persona_id', $alumne->DNI_NIE)
            ->where('Tipus_Persona', 'alumne')
            ->whereHas('esdeveniment', fn ($q) => $q->where('Estat', true))
            ->get()
            ->sortBy(function (Matriculacio $reg): array {
                $esEntrada = $reg->esdeveniment?->Nom === 'Entrada' ? 1 : 0;

                return [
                    $reg->Validacio_correcta ? 1 : 0,
                    $esEntrada,
                    (string) ($reg->esdeveniment?->Hora_Inici ?? ''),
                    (string) ($reg->esdeveniment?->Nom ?? ''),
                ];
            })
            ->values();

        $formatOpcio = function (Matriculacio $reg): array {
            $acte = $reg->esdeveniment;

            return [
                'esdeveniment_id' => $acte->id,
                'esdeveniment_nom' => $acte->Nom,
                'ubicacio' => $acte->Ubicacio,
                'horari' => substr((string) $acte->Hora_Inici, 0, 5).'–'.substr((string) $acte->Hora_Finalitzacio, 0, 5),
                'data' => $acte->Data ? Carbon::parse($acte->Data)->format('d/m/Y') : '—',
            ];
        };

        $pendents = $matriculacionsActives
            ->where('Validacio_correcta', false)
            ->map($formatOpcio)
            ->values()
            ->all();

        $jaValidats = $matriculacionsActives
            ->where('Validacio_correcta', true)
            ->map($formatOpcio)
            ->values()
            ->all();

        return redirect()
            ->route('escanejador.inici')
            ->with('confirmacio_validacio', [
                'codi_qr' => $codi,
                'alumne_nom' => trim("{$alumne->Nom} {$alumne->Cognom}"),
                'alumne_classe' => $alumne->GrupClasse ?: 'Sense grup',
                'acces_lliure' => (bool) $alumne->Acces_Lliure,
                'pendents' => $pendents,
                'ja_validats' => $jaValidats,
            ]);
    }

    public function validarQr(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'codi_qr' => 'required|string|max:256',
            'esdeveniment_id' => 'required|integer|exists:esdeveniment,id',
            'punt_de_control' => 'nullable|string|max:64',
            'retard' => 'nullable|boolean',
            'tornar_inici' => 'nullable|boolean',
        ]);

        $escanejador = Escanejador::findOrFail($request->session()->get('usuari_id'));
        $esRrowris = $request->session()->get('es_rrowris') === true || $escanejador->Nom === 'RROWRIS';
        $esRetard = $esRrowris && $request->boolean('retard');
        $esdeveniment = Esdeveniment::findOrFail($validated['esdeveniment_id']);
        $rutaDesti = $request->boolean('tornar_inici')
            ? route('escanejador.inici')
            : route('escanejador.inici', ['esdeveniment_id' => $esdeveniment->id]);

        if (! $esdeveniment->Estat) {
            return redirect()
                ->to($rutaDesti)
                ->with('resultat_qr', [
                    'correcte' => false,
                    'titol' => 'Incorrecte',
                    'missatge' => "L'acte «{$esdeveniment->Nom}» no està actiu.",
                ]);
        }

        $codi = trim($validated['codi_qr']);
        $punt = filled($validated['punt_de_control'] ?? null)
            ? trim($validated['punt_de_control'])
            : $escanejador->Nom;

        $alumne = Alumne::where('DNI_NIE', $codi)
            ->orWhere('QR_Personal', $codi)
            ->first();

        if (! $alumne && $escanejadorEscanejat = Escanejador::where('QR_Personal', $codi)->first()) {
            $permes = in_array($escanejador->Nom, config('services.jornada.escanejadors_porta', []), true);

            return redirect()
                ->to($rutaDesti)
                ->withInput($request->only(['punt_de_control']))
                ->with('resultat_qr', $permes
                    ? [
                        'correcte' => true,
                        'tipus' => 'acces_lliure',
                        'titol' => 'Escanejador',
                        'missatge' => "{$escanejadorEscanejat->Nom} és escanejador: accés permès.",
                    ]
                    : [
                        'correcte' => false,
                        'titol' => 'Incorrecte',
                        'missatge' => 'Els escanejadors no poden escanejar altres escanejadors.',
                    ]);
        }

        if (! $alumne) {
            return redirect()
                ->to($rutaDesti)
                ->withInput($request->only(['punt_de_control']))
                ->with('resultat_qr', [
                    'correcte' => false,
                    'titol' => 'Incorrecte',
                    'missatge' => 'El codi introduït no coincideix amb cap alumne a la base de dades.',
                ]);
        }

        $nomComplet = trim("{$alumne->Nom} {$alumne->Cognom}");
        $etiquetaAlumne = $alumne->GrupClasse
            ? "{$nomComplet} ({$alumne->GrupClasse})"
            : $nomComplet;

        if (! in_array($escanejador->Nom, self::ESCANEJADORS_COMPARTITS, true)) {
            $jaEscanejatPerAquestEscanejador = Matriculacio::where('persona_id', $alumne->DNI_NIE)
                ->where('Tipus_Persona', 'alumne')
                ->where('escanejador_id', $escanejador->id)
                ->where('Validacio_correcta', true)
                ->exists();

            if ($jaEscanejatPerAquestEscanejador) {
                return redirect()
                    ->to($rutaDesti)
                    ->withInput($request->only(['punt_de_control']))
                    ->with('resultat_qr', [
                        'correcte' => false,
                        'titol' => 'Ja validat',
                        'missatge' => "Ja has escanejat {$etiquetaAlumne} anteriorment. Un escanejador només pot validar cada alumne una vegada.",
                    ]);
            }
        }

        $matriculacio = Matriculacio::where('persona_id', $alumne->DNI_NIE)
            ->where('Tipus_Persona', 'alumne')
            ->where('esdeveniment_id', $esdeveniment->id)
            ->first();

        $ara = now();

        if ($alumne->Acces_Lliure) {
            $jaValidat = $matriculacio?->Validacio_correcta ?? false;

            if ($jaValidat) {
                return redirect()
                    ->to($rutaDesti)
                    ->withInput($request->only(['punt_de_control']))
                    ->with('resultat_qr', [
                        'correcte' => false,
                        'titol' => 'Ja validat',
                        'missatge' => "{$etiquetaAlumne} ja estava validat (Accés lliure) a «{$esdeveniment->Nom}».",
                    ]);
            }

            DB::transaction(function () use ($matriculacio, $alumne, $esdeveniment, $escanejador, $punt, $ara, $esRetard): void {
                $dades = [
                    'escanejador_id' => $escanejador->id,
                    'Punt_de_control' => $punt,
                    'Data' => $ara->toDateString(),
                    'Hora' => $ara->format('H:i:s'),
                    'Validacio_correcta' => true,
                    'Retard' => $esRetard,
                ];

                if (! $matriculacio) {
                    Matriculacio::create([
                        ...$dades,
                        'persona_id' => $alumne->DNI_NIE,
                        'Tipus_Persona' => 'alumne',
                        'esdeveniment_id' => $esdeveniment->id,
                    ]);
                } else {
                    $matriculacio->update($dades);
                }

                $alumne->increment('Puntuacio', 1);
            });

            return redirect()
                ->to($rutaDesti)
                ->withInput($request->only(['punt_de_control']))
                ->with('resultat_qr', $esRetard
                    ? [
                        'correcte' => true,
                        'tipus' => 'retard',
                        'titol' => 'Retard',
                        'missatge' => "{$etiquetaAlumne} verificat amb retard (Accés lliure) a «{$esdeveniment->Nom}» (+1 punt).",
                    ]
                    : [
                        'correcte' => true,
                        'tipus' => 'acces_lliure',
                        'titol' => 'Accés lliure',
                        'missatge' => "{$etiquetaAlumne} té accés lliure a «{$esdeveniment->Nom}» (+1 punt).",
                    ]);
        }

        if (! $matriculacio) {
            return redirect()
                ->to($rutaDesti)
                ->withInput($request->only(['punt_de_control']))
                ->with('resultat_qr', [
                    'correcte' => false,
                    'titol' => 'Incorrecte',
                    'missatge' => "L'alumne {$etiquetaAlumne} no està matriculat a «{$esdeveniment->Nom}».",
                ]);
        }

        if ($matriculacio->Validacio_correcta) {
            return redirect()
                ->to($rutaDesti)
                ->withInput($request->only(['punt_de_control']))
                ->with('resultat_qr', [
                    'correcte' => false,
                    'titol' => 'Ja validat',
                    'missatge' => "{$etiquetaAlumne} ja estava validat a «{$esdeveniment->Nom}».",
                ]);
        }

        DB::transaction(function () use ($matriculacio, $alumne, $escanejador, $punt, $ara, $esRetard): void {
            $matriculacio->update([
                'escanejador_id' => $escanejador->id,
                'Punt_de_control' => $punt,
                'Data' => $ara->toDateString(),
                'Hora' => $ara->format('H:i:s'),
                'Validacio_correcta' => true,
                'Retard' => $esRetard,
            ]);

            $alumne->increment('Puntuacio', 1);
        });

        return redirect()
            ->to($rutaDesti)
            ->withInput($request->only(['punt_de_control']))
            ->with('resultat_qr', $esRetard
                ? [
                    'correcte' => true,
                    'tipus' => 'retard',
                    'titol' => 'Retard',
                    'missatge' => "{$etiquetaAlumne} verificat amb retard a «{$esdeveniment->Nom}» (+1 punt).",
                ]
                : [
                    'correcte' => true,
                    'titol' => 'Correcte',
                    'missatge' => "{$etiquetaAlumne} verificat a «{$esdeveniment->Nom}» (+1 punt).",
                ]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
