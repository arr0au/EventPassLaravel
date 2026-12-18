<?php

namespace App\Http\Controllers;

use App\Models\Alumne;
use App\Models\Convidat;
use App\Models\Escanejador;
use App\Models\Esdeveniment;
use App\Models\Matriculacio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AlumneController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $alumnes = Alumne::get();

        return view(
            'admin.gestionar_alumnes',
            [
                'alumnes' => $alumnes,
            ]
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.crear_alumnes');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'DNI_NIE' => 'required|string|min:6|max:9|unique:alumne,DNI_NIE',
            'Nom' => 'required|string|max:32',
            'Cognom' => 'required|string|max:32',
            'Correu' => 'nullable|email|max:128',
            'Contrasenya' => 'required|string|max:128',
            'Invitacions_Disponibles' => 'nullable|integer|min:0|max:4',
            'Puntuacio' => 'nullable|integer|min:0',
            'GrupClasse' => 'nullable|string|max:32',
        ]);

        $alumne = new Alumne;
        $alumne->DNI_NIE = $request->DNI_NIE;
        $alumne->Nom = $request->Nom;
        $alumne->Cognom = $request->Cognom;
        $alumne->Correu = (string) ($request->Correu ?? '');
        $alumne->Contrasenya = Hash::make($request->Contrasenya);
        $alumne->Invitacions_Disponibles = (int) ($request->input('Invitacions_Disponibles') ?? 4);
        $alumne->Puntuacio = (int) ($request->input('Puntuacio') ?? 0);
        $alumne->GrupClasse = filled($request->input('GrupClasse')) ? trim((string) $request->input('GrupClasse')) : 'Sense grup';
        $alumne->Acces_Lliure = $request->boolean('Acces_Lliure');
        $alumne->save();

        return redirect()->route('alumne.index')->with('success', 'Alumne creat correctament.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Alumne $alumne): View
    {
        $alumne->load([
            'matriculacions' => fn ($query) => $query
                ->with('esdeveniment')
                ->orderByDesc('Data')
                ->orderByDesc('Hora'),
        ]);

        return view('admin.perfil_alumne', compact('alumne'));
    }

    public function cercarPerQr(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'codi_qr' => 'required|string|max:256',
        ]);

        $codi = trim($validated['codi_qr']);

        $alumne = Alumne::where('DNI_NIE', $codi)
            ->orWhere('QR_Personal', $codi)
            ->first();

        if ($alumne) {
            return redirect()->route('alumne.show', $alumne);
        }

        if (Escanejador::where('QR_Personal', $codi)->orWhere('Nom', $codi)->exists()) {
            return redirect()
                ->route('alumne.index')
                ->withErrors(['codi_qr' => 'Aquest codi QR pertany a un compte amb privilegis i no a un alumne.']);
        }

        return redirect()
            ->route('alumne.index')
            ->withErrors(['codi_qr' => "No s'ha trobat cap alumne amb aquest codi QR."]);
    }

    public function modificarPuntuacio(): View
    {
        $alumnes = Alumne::orderBy('Nom')
            ->orderBy('Cognom')
            ->get();

        return view('admin.modificar_puntuacio', compact('alumnes'));
    }

    public function actualitzarPuntuacio(Request $request, Alumne $alumne): RedirectResponse
    {
        $validated = $request->validate([
            'Puntuacio' => 'required|integer|min:0|max:99999',
        ]);

        $alumne->update([
            'Puntuacio' => (int) $validated['Puntuacio'],
        ]);

        return redirect()
            ->route('admin.modificar_puntuacio')
            ->with('success', "S'ha actualitzat la puntuació de {$alumne->Nom} {$alumne->Cognom} a {$alumne->Puntuacio} punts.");
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, string $id)
    {
        $alumne = Alumne::findOrFail($id);

        return view('admin.edit_alumne', compact('alumne'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $alumne = Alumne::findOrFail($id);

        $request->validate([
            'DNI_NIE' => "required|string|min:6|max:9|unique:alumne,DNI_NIE,{$alumne->id}",
            'Nom' => 'required|string|max:32',
            'Cognom' => 'required|string|max:32',
            'Correu' => 'nullable|email|max:128',
            'Contrasenya' => 'nullable|string|max:128',
            'Invitacions_Disponibles' => 'nullable|integer|min:0|max:4',
            'Puntuacio' => 'nullable|integer',
            'GrupClasse' => 'nullable|string|max:32',
        ]);

        $dades = [
            'DNI_NIE' => $request->DNI_NIE,
            'Nom' => $request->Nom,
            'Cognom' => $request->Cognom,
            'Correu' => (string) ($request->Correu ?? ''),
            'Invitacions_Disponibles' => (int) ($request->input('Invitacions_Disponibles') ?? $alumne->Invitacions_Disponibles),
            'Puntuacio' => (int) ($request->input('Puntuacio') ?? $alumne->Puntuacio),
            'GrupClasse' => $request->filled('GrupClasse') ? trim((string) $request->input('GrupClasse')) : $alumne->GrupClasse,
            'Acces_Lliure' => $request->boolean('Acces_Lliure'),
        ];

        if ($request->filled('Contrasenya')) {
            $dades['Contrasenya'] = Hash::make($request->Contrasenya);
        }

        DB::transaction(function () use ($alumne, $dades): void {
            $dniAnterior = $alumne->DNI_NIE;
            $alumne->update($dades);

            if ($dniAnterior !== $alumne->DNI_NIE) {
                Matriculacio::where('Tipus_Persona', 'alumne')
                    ->where('persona_id', $dniAnterior)
                    ->update(['persona_id' => $alumne->DNI_NIE]);
            }
        });

        return redirect()->route('alumne.index')->with('success', 'Alumne actualitzat correctament.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Alumne $alumne)
    {
        DB::transaction(function () use ($alumne): void {
            $alumne->matriculacions()->delete();
            $alumne->delete();
        });

        return redirect()->back()->with('success', 'Alumne eliminat correctament.');
    }

    public function estadistiques(Request $request)
    {
        // Validació de l'entrada
        $validated = $request->validate([
            'esdeveniment_id' => 'nullable|integer|exists:esdeveniment,id',
        ]);

        $esdevenimentId = $validated['esdeveniment_id'] ?? null;

        // Actes per al selector d'àmbit
        $esdeveniments = Esdeveniment::orderBy('Data', 'desc')->get();

        // Estadístiques de persones i invitacions
        $totalAlumnes = Alumne::count();
        $totalConvidats = Convidat::count();
        $totalDirectori = $totalAlumnes + $totalConvidats;

        $invitacionsMaximes = $totalAlumnes * 4;
        $invitacionsDisponibles = (int) Alumne::sum('Invitacions_Disponibles');
        $invitacionsUtilitzades = max(0, $invitacionsMaximes - $invitacionsDisponibles);
        $percentatgeInvitacions = $invitacionsMaximes > 0
            ? round(($invitacionsUtilitzades / $invitacionsMaximes) * 100, 2)
            : 0; // Evitar divisió per zero i arrodoneix a 2 decimals ^

        // Registres de matriculació (tots o filtrats per acte)
        $registres = Matriculacio::query()
            ->when($esdevenimentId, fn ($query) => $query->where('esdeveniment_id', $esdevenimentId)) // Si s'ha seleccionat un acte, filtra per aquest acte, sinó tots
            ->get(['id', 'persona_id', 'esdeveniment_id', 'Punt_de_control']); // Mostrar només els camps necessaris per optimitzar la consulta

        $totalRegistres = $registres->count();
        $personesUniques = $registres->pluck('persona_id')->unique()->count();

        // Participacions per acte
        $participacionsPerActe = Esdeveniment::with('matriculacions:id,esdeveniment_id,persona_id') // Carrega només els camps necessaris per optimitzar la consulta
            ->when($esdevenimentId, fn ($query) => $query->where('id', $esdevenimentId))
            ->orderBy('Data', 'desc')
            ->get()
            ->map(fn (Esdeveniment $acte) => [ // Mapeig temporal per ordenar
                'nom' => $acte->Nom,
                'persones' => $acte->matriculacions->pluck('persona_id')->unique()->count(),
                'registres' => $acte->matriculacions->count(),
            ]);

        $maxParticipacio = max(1, (int) $participacionsPerActe->max('registres'));

        // 4. Registres per punt de control
        $registresPerPunt = $registres
            ->map(fn (Matriculacio $m) => $m->Punt_de_control ?: 'Sense punt de control')
            ->countBy()
            ->sortDesc();

        // Això converteix les variables en un array associatiu amb els noms de les variables com a claus que php pot utilitzar per passar-les a la vista
        return view('admin.consultar_estadistiques', compact(
            'esdeveniments',
            'esdevenimentId',
            'totalAlumnes',
            'totalConvidats',
            'totalDirectori',
            'invitacionsMaximes',
            'invitacionsDisponibles',
            'invitacionsUtilitzades',
            'percentatgeInvitacions',
            'totalRegistres',
            'personesUniques',
            'participacionsPerActe',
            'maxParticipacio',
            'registresPerPunt'
        ));
    }

    public function ranquing(Request $request)
    {
        $buscar = trim((string) $request->input('buscar'));
        $classe = trim((string) $request->input('classe'));
        $vista = $request->input('vista') === 'classes' ? 'classes' : 'alumnes';

        $totsAlumnes = Alumne::orderBy('Puntuacio', 'desc')
            ->orderBy('Cognom')
            ->orderBy('Nom')
            ->get()
            ->values();

        $posicions = $totsAlumnes->mapWithKeys(fn (Alumne $alumne, int $index) => [
            $alumne->id => $index + 1,
        ]);

        $primer = $totsAlumnes->first();

        [$millorClasse, $classesRanquing] = $this->obtenirDadesRanquingClasses($classe);

        $classeSeleccionadaParam = trim((string) $request->input('classe_seleccionada'));
        $classeSeleccionada = $classeSeleccionadaParam !== ''
            ? $classesRanquing->firstWhere('grup', $classeSeleccionadaParam)
            : $classesRanquing->first();

        $alumnesClasse = $classeSeleccionada
            ? Alumne::where('GrupClasse', $classeSeleccionada['grup'])
                ->orderByDesc('Puntuacio')
                ->orderBy('Cognom')
                ->orderBy('Nom')
                ->get()
            : collect();

        $alumnes = Alumne::query()
            ->when($buscar !== '', function ($query) use ($buscar) {
                $query->where(function ($q) use ($buscar) {
                    $q->where('Nom', 'like', "%{$buscar}%")
                        ->orWhere('Cognom', 'like', "%{$buscar}%")
                        ->orWhere('DNI_NIE', 'like', "%{$buscar}%");
                });
            })
            ->when($classe !== '', fn ($q) => $q->where('GrupClasse', 'like', "%{$classe}%"))
            ->orderBy('Puntuacio', 'desc')
            ->orderBy('Cognom')
            ->orderBy('Nom')
            ->get();

        $seleccionat = $request->filled('seleccionat')
            ? $alumnes->firstWhere('id', (int) $request->input('seleccionat'))
            : $alumnes->first();

        $posicioSeleccionat = $seleccionat ? ($posicions[$seleccionat->id] ?? null) : null;

        return view('admin.consultar_ranquing', compact(
            'alumnes',
            'primer',
            'millorClasse',
            'seleccionat',
            'posicions',
            'posicioSeleccionat',
            'buscar',
            'classe',
            'vista',
            'classesRanquing',
            'classeSeleccionada',
            'alumnesClasse'
        ));
    }

    public function ranquingClassesPublic(Request $request): View
    {
        $classe = trim((string) $request->input('classe'));
        [$millorClasse, $classesRanquing] = $this->obtenirDadesRanquingClasses($classe);

        return view('public.ranking_clase', compact(
            'classesRanquing',
            'millorClasse',
            'classe'
        ));
    }

    public function inici(Request $request)
    {
        $alumne = Alumne::with(['convidats', 'matriculacions.esdeveniment'])
            ->findOrFail($request->session()->get('usuari_id'));

        return view('user.inici_alumne', compact('alumne'));
    }

    /**
     * @return array{0: ?Alumne, 1: Collection<int, array{posicio: int, grup: string, total_alumnes: int, total_punts: int, mitjana_punts: float|int}>}
     */
    private function obtenirDadesRanquingClasses(string $classe): array
    {
        $millorClasse = Alumne::selectRaw('GrupClasse, SUM(Puntuacio) as total_punts')
            ->groupBy('GrupClasse')
            ->orderByDesc('total_punts')
            ->orderBy('GrupClasse')
            ->first();

        $classesRanquing = Alumne::query()
            ->selectRaw('GrupClasse, COUNT(*) as total_alumnes, SUM(Puntuacio) as total_punts')
            ->when($classe !== '', fn ($q) => $q->where('GrupClasse', 'like', "%{$classe}%"))
            ->groupBy('GrupClasse')
            ->orderByDesc('total_punts')
            ->orderBy('GrupClasse')
            ->get()
            ->values()
            ->map(function (Alumne $fila, int $index): array {
                $totalAlumnes = (int) $fila->total_alumnes;
                $totalPunts = (int) $fila->total_punts;

                return [
                    'posicio' => $index + 1,
                    'grup' => (string) $fila->GrupClasse,
                    'total_alumnes' => $totalAlumnes,
                    'total_punts' => $totalPunts,
                    'mitjana_punts' => $totalAlumnes > 0 ? round($totalPunts / $totalAlumnes, 2) : 0,
                ];
            });

        return [$millorClasse, $classesRanquing];
    }
}
