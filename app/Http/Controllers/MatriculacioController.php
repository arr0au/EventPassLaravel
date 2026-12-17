<?php

namespace App\Http\Controllers;

use App\Models\Alumne;
use App\Models\Escanejador;
use App\Models\Esdeveniment;
use App\Models\Matriculacio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MatriculacioController extends Controller
{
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

    public function assistents(Request $request)
    {
        // Validem els paràmetres de la consulta
        $validated = $request->validate([
            'esdeveniment_id' => 'nullable|integer|exists:esdeveniment,id',
            'tipus' => 'nullable|in:tots,alumne,convidat',
        ]);
        // Obtenim tots els esdeveniments ordenats per data descendent
        $esdeveniments = Esdeveniment::orderBy('Data', 'desc')->get();
        $esdevenimentId = $validated['esdeveniment_id'] ?? $esdeveniments->first()?->id;
        $tipus = $validated['tipus'] ?? 'tots';
        // Obtenim l'esdeveniment seleccionat o tots
        $esdevenimentSeleccionat = $esdeveniments->firstWhere('id', (int) $esdevenimentId);

        // Carreguem totes les matriculacions de l'acte amb la persona (Alumne o Convidat)
        $totsRegistres = Matriculacio::with(['persona', 'esdeveniment'])
            ->when($esdevenimentSeleccionat, fn ($q) => $q->where('esdeveniment_id', $esdevenimentSeleccionat->id))
            ->orderBy('Data', 'desc')
            ->orderBy('Hora', 'desc')
            ->get();

        $totalRegistres = $totsRegistres->count(); // Total registres (no distingueix entre alumnes i convidats)

        // Agrupem per DNI_NIE (persona_id) perquè cada persona surti un sol cop a la llista
        $agrupats = $totsRegistres->groupBy('persona_id');

        // Tipus de persones:
        $totalPersonesUniques = $agrupats->count();
        $totalAlumnes = $agrupats->filter(fn ($g) => $g->first()->Tipus_Persona === 'alumne')->count();
        $totalConvidats = $agrupats->filter(fn ($g) => $g->first()->Tipus_Persona === 'convidat')->count();

        // Apliquem el filtre (Tothom / Alumnes / Convidats)
        $assistents = $agrupats
            ->when($tipus !== 'tots', fn ($col) => $col->filter(fn ($g) => $g->first()->Tipus_Persona === $tipus))
            ->map(fn ($registresPersona) => [
                'ultim' => $registresPersona->first(),
                'registres' => $registresPersona,
                'persona' => $registresPersona->first()->persona,
            ]);

        // Persona seleccionada per mostrar a la fitxa de detall
        $personaSeleccionadaId = $request->input('persona_id', $assistents->keys()->first());
        $assistentSeleccionat = $assistents->get($personaSeleccionadaId) ?? $assistents->first();

        $dnisMatriculats = $totsRegistres
            ->where('Tipus_Persona', 'alumne')
            ->pluck('persona_id')
            ->unique()
            ->values();

        $alumnesDisponibles = Alumne::whereNotIn('DNI_NIE', $dnisMatriculats)
            ->orderBy('Nom')
            ->get();

        $classes = Alumne::query()
            ->whereNotNull('GrupClasse')
            ->where('GrupClasse', '!=', '')
            ->distinct()
            ->orderBy('GrupClasse')
            ->pluck('GrupClasse');

        // Retornem la vista amb les dades necessàries per la vista
        return view('admin.consultar_assistents', compact(
            'esdeveniments',
            'esdevenimentSeleccionat',
            'tipus',
            'assistents',
            'assistentSeleccionat',
            'alumnesDisponibles',
            'classes',
            'totalPersonesUniques',
            'totalRegistres',
            'totalAlumnes',
            'totalConvidats'
        ));
    }

    public function afegirAssistent(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'esdeveniment_id' => 'required|integer|exists:esdeveniment,id',
            'persona_id' => 'required|string|exists:alumne,DNI_NIE',
            'punt_de_control' => 'nullable|string|max:64',
            'accio' => 'nullable|in:matricular,afegir',
        ]);

        $esdeveniment = Esdeveniment::findOrFail($validated['esdeveniment_id']);
        $alumne = Alumne::where('DNI_NIE', $validated['persona_id'])->firstOrFail();

        $jaMatriculat = Matriculacio::where('persona_id', $alumne->DNI_NIE)
            ->where('Tipus_Persona', 'alumne')
            ->where('esdeveniment_id', $esdeveniment->id)
            ->exists();

        if ($jaMatriculat) {
            return back()->withErrors([
                'persona_id' => 'Aquest alumne ja està matriculat en aquest acte.',
            ]);
        }

        $escanejador = Escanejador::where('Nom', 'RROWRIS')->first() ?? Escanejador::firstOrFail();
        $validarAra = ($validated['accio'] ?? 'matricular') === 'afegir';

        if ($validarAra) {
            $ara = now();
            $punt = filled($validated['punt_de_control'] ?? null)
                ? trim($validated['punt_de_control'])
                : 'Validació manual';

            DB::transaction(function () use ($alumne, $esdeveniment, $escanejador, $punt, $ara): void {
                Matriculacio::create([
                    'persona_id' => $alumne->DNI_NIE,
                    'Tipus_Persona' => 'alumne',
                    'esdeveniment_id' => $esdeveniment->id,
                    'escanejador_id' => $escanejador->id,
                    'Punt_de_control' => $punt,
                    'Data' => $ara->toDateString(),
                    'Hora' => $ara->format('H:i:s'),
                    'Validacio_correcta' => true,
                    'Retard' => false,
                ]);

                $alumne->increment('Puntuacio', 1);
            });

            return redirect()
                ->route('admin.consultar_assistents', [
                    'esdeveniment_id' => $esdeveniment->id,
                    'persona_id' => $alumne->DNI_NIE,
                ])
                ->with('success', "S'ha matriculat i validat {$alumne->Nom} {$alumne->Cognom} a l'acte (+1 punt).");
        }

        $punt = filled($validated['punt_de_control'] ?? null)
            ? trim($validated['punt_de_control'])
            : 'Inscripció';

        Matriculacio::create([
            'persona_id' => $alumne->DNI_NIE,
            'Tipus_Persona' => 'alumne',
            'esdeveniment_id' => $esdeveniment->id,
            'escanejador_id' => $escanejador->id,
            'Punt_de_control' => $punt,
            'Data' => $esdeveniment->Data,
            'Hora' => null,
            'Validacio_correcta' => false,
            'Retard' => false,
        ]);

        return redirect()
            ->route('admin.consultar_assistents', [
                'esdeveniment_id' => $esdeveniment->id,
                'persona_id' => $alumne->DNI_NIE,
            ])
            ->with('success', "S'ha matriculat {$alumne->Nom} {$alumne->Cognom} a l'acte.");
    }

    public function validarAssistent(Request $request, Matriculacio $matriculacio): RedirectResponse
    {
        $request->validate([
            'retard' => 'nullable|boolean',
        ]);

        if ($matriculacio->Validacio_correcta) {
            return back()->withErrors([
                'validacio' => 'Aquesta assistència ja estava validada.',
            ]);
        }

        $esRetard = $request->boolean('retard');
        $ara = now();
        $punt = ($matriculacio->Punt_de_control && $matriculacio->Punt_de_control !== 'Inscripció')
            ? $matriculacio->Punt_de_control
            : 'Validació manual';

        DB::transaction(function () use ($matriculacio, $esRetard, $ara, $punt): void {
            $matriculacio->update([
                'Validacio_correcta' => true,
                'Retard' => $esRetard,
                'Data' => $ara->toDateString(),
                'Hora' => $ara->format('H:i:s'),
                'Punt_de_control' => $punt,
            ]);

            if ($matriculacio->Tipus_Persona === 'alumne') {
                $alumne = Alumne::where('DNI_NIE', $matriculacio->persona_id)->first();
                if ($alumne) {
                    $alumne->increment('Puntuacio', 1);
                }
            }
        });

        $missatge = $esRetard
            ? "S'ha validat l'assistència amb retard (+1 punt)."
            : "S'ha validat l'assistència correctament (+1 punt).";

        return redirect()
            ->route('admin.consultar_assistents', [
                'esdeveniment_id' => $matriculacio->esdeveniment_id,
                'persona_id' => $matriculacio->persona_id,
            ])
            ->with('success', $missatge);
    }

    public function registres(Request $request)
    {
        $validated = $request->validate([
            'esdeveniment_id' => 'nullable|integer|exists:esdeveniment,id',
            'data' => 'nullable|date',
            'resultat' => 'nullable|in:tots,correcta,incorrecta',
            'punt' => 'nullable|string|max:64',
            'ordre' => 'nullable|in:desc,asc',
        ]);

        $esdevenimentId = $validated['esdeveniment_id'] ?? null;
        $data = $validated['data'] ?? null;
        $resultat = $validated['resultat'] ?? 'tots';
        $punt = $validated['punt'] ?? null;
        $ordre = $validated['ordre'] ?? 'desc';

        $esdeveniments = Esdeveniment::orderByDesc('Data')->get();
        $esdevenimentSeleccionat = $esdevenimentId
            ? $esdeveniments->firstWhere('id', (int) $esdevenimentId)
            : null;

        $puntsDisponibles = Matriculacio::query()
            ->when($esdevenimentId, fn ($q) => $q->where('esdeveniment_id', $esdevenimentId))
            ->whereNotNull('Punt_de_control')
            ->where('Punt_de_control', '!=', '')
            ->distinct()
            ->orderBy('Punt_de_control')
            ->pluck('Punt_de_control');

        $registres = Matriculacio::with(['persona', 'esdeveniment', 'escanejador'])
            ->when($esdevenimentId, fn ($q) => $q->where('esdeveniment_id', $esdevenimentId))
            ->when($data, fn ($q) => $q->whereDate('Data', $data))
            ->when($resultat === 'correcta', fn ($q) => $q->where('Validacio_correcta', true))
            ->when($resultat === 'incorrecta', fn ($q) => $q->where('Validacio_correcta', false))
            ->when($punt, fn ($q) => $q->where('Punt_de_control', $punt))
            ->orderBy('Data', $ordre)
            ->orderBy('Hora', $ordre)
            ->get();

        $totalRegistres = $registres->count();
        $totalPersones = $registres->pluck('persona_id')->unique()->count();

        $registreSeleccionat = $request->filled('seleccionat')
            ? $registres->firstWhere('id', $request->integer('seleccionat'))
            : $registres->first();

        return view('admin.consultar_registres', compact(
            'esdeveniments',
            'esdevenimentSeleccionat',
            'esdevenimentId',
            'data',
            'resultat',
            'punt',
            'ordre',
            'puntsDisponibles',
            'registres',
            'totalRegistres',
            'totalPersones',
            'registreSeleccionat'
        ));
    }
}
