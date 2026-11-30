<?php

namespace App\Http\Controllers;

use App\Models\Esdeveniment;
use App\Models\Matriculacio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PuntControlController extends Controller
{
    public function index(Request $request): View
    {
        $buscar = trim((string) $request->input('buscar'));

        $esdeveniments = Esdeveniment::with([
            'matriculacions' => fn ($query) => $query
                ->with('persona')
                ->orderByDesc('Data')
                ->orderByDesc('Hora'),
        ])
            ->orderByDesc('Data')
            ->get();

        // Agrupa els punts de control (valors de Punt_de_control) per cada acte
        $actesAmbPunts = $esdeveniments->map(function (Esdeveniment $acte) {
            $punts = $acte->matriculacions
                ->filter(fn (Matriculacio $m) => filled($m->Punt_de_control))
                ->groupBy('Punt_de_control')
                ->map->count()
                ->sortDesc();

            return [
                'acte' => $acte,
                'punts' => $punts,
                'total_registres' => $acte->matriculacions->count(),
            ];
        });

        // Filtra la llista visible per nom d'acte o nom de punt de control
        $actesFiltrats = $buscar === ''
            ? $actesAmbPunts
            : $actesAmbPunts->map(function (array $item) use ($buscar) {
                $terme = mb_strtolower($buscar);
                $coincideixActe = str_contains(mb_strtolower($item['acte']->Nom), $terme);

                if ($coincideixActe) {
                    return $item;
                }

                $puntsFiltrats = $item['punts']->filter(
                    fn (int $count, string $nomPunt) => str_contains(mb_strtolower($nomPunt), $terme)
                );

                return $puntsFiltrats->isEmpty() ? null : [
                    'acte' => $item['acte'],
                    'punts' => $puntsFiltrats,
                    'total_registres' => $puntsFiltrats->sum(),
                ];
            })->filter()->values();

        $esdevenimentId = $request->integer('esdeveniment_id');
        $esdevenimentSeleccionat = $esdevenimentId > 0
            ? $esdeveniments->firstWhere('id', $esdevenimentId)
            : ($actesAmbPunts->first(fn (array $i) => $i['punts']->isNotEmpty())['acte'] ?? $esdeveniments->first());

        $dadesActeSeleccionat = $esdevenimentSeleccionat
            ? $actesAmbPunts->first(fn (array $i) => $i['acte']->id === $esdevenimentSeleccionat->id)
            : null;

        $puntsActe = $dadesActeSeleccionat['punts'] ?? collect();
        $puntDemanda = $request->input('punt');
        $puntSeleccionat = ($puntDemanda && $puntsActe->has($puntDemanda))
            ? $puntDemanda
            : $puntsActe->keys()->first();

        $totalRegistresPunt = $puntSeleccionat ? (int) $puntsActe->get($puntSeleccionat, 0) : 0;
        $altresPunts = $puntsActe->keys()->reject(fn (string $nom) => $nom === $puntSeleccionat)->values();
        $registresActe = $esdevenimentSeleccionat?->matriculacions ?? collect();

        return view('admin.gestio_punts', compact(
            'buscar',
            'esdeveniments',
            'actesFiltrats',
            'esdevenimentSeleccionat',
            'puntSeleccionat',
            'totalRegistresPunt',
            'altresPunts',
            'registresActe'
        ));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'esdeveniment_id' => 'required|integer|exists:esdeveniment,id',
            'punt_actual' => 'required|string|max:64',
            'nou_nom' => 'required|string|max:64',
        ]);

        $nouNom = trim($validated['nou_nom']);

        $actualitzats = Matriculacio::perActeIPunt($validated['esdeveniment_id'], $validated['punt_actual'])
            ->update(['Punt_de_control' => $nouNom]);

        return redirect()
            ->route('admin.gestio_punts', [
                'esdeveniment_id' => $validated['esdeveniment_id'],
                'punt' => $nouNom,
            ])
            ->with('success', "S'ha canviat el nom del punt en {$actualitzats} " . ($actualitzats === 1 ? 'registre.' : 'registres.'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'esdeveniment_id' => 'required|integer|exists:esdeveniment,id',
            'nou_punt' => 'required|string|max:64',
            'matriculacio_id' => 'required|integer|exists:matriculacio,id',
        ]);

        $nouPunt = trim($validated['nou_punt']);

        $matriculacio = Matriculacio::where('esdeveniment_id', $validated['esdeveniment_id'])
            ->findOrFail($validated['matriculacio_id']);

        $matriculacio->update(['Punt_de_control' => $nouPunt]);

        return redirect()
            ->route('admin.gestio_punts', [
                'esdeveniment_id' => $validated['esdeveniment_id'],
                'punt' => $nouPunt,
            ])
            ->with('success', "S'ha assignat el punt «{$nouPunt}» al registre seleccionat.");
    }

    public function destroy(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'esdeveniment_id' => 'required|integer|exists:esdeveniment,id',
            'punt_actual' => 'required|string|max:64',
            'punt_substitucio' => 'nullable|string|max:64|different:punt_actual',
        ]);

        $substitucio = filled($validated['punt_substitucio'] ?? null)
            ? trim($validated['punt_substitucio'])
            : null;

        $actualitzats = Matriculacio::perActeIPunt($validated['esdeveniment_id'], $validated['punt_actual'])
            ->update(['Punt_de_control' => $substitucio]);

        $parametres = ['esdeveniment_id' => $validated['esdeveniment_id']];
        if ($substitucio !== null) {
            $parametres['punt'] = $substitucio;
        }

        return redirect()
            ->route('admin.gestio_punts', $parametres)
            ->with('success', "S'ha retirat el punt i reassignat {$actualitzats} " . ($actualitzats === 1 ? 'registre.' : 'registres.'));
    }
}
