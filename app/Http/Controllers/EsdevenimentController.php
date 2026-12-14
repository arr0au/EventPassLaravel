<?php

namespace App\Http\Controllers;

use App\Models\Esdeveniment;
use Illuminate\Http\Request;

class EsdevenimentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $buscar = trim((string) $request->input('buscar'));

        $esdeveniments = Esdeveniment::query()
            ->when($buscar !== '', function ($query) use ($buscar) {
                $query->where(function ($q) use ($buscar) {
                    $q->where('Nom', 'like', "%{$buscar}%")
                        ->orWhere('Estat', 'like', "%{$buscar}%");
                });
            })
            ->get();

        return view('admin.gestionar_actes', [
            'esdeveniments' => $esdeveniments,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.alta_acte');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:64',
            'descripcio' => 'required|string',
            'ubicacio' => 'required|string|max:128',
            'data' => 'required|date',
            'hora_inici' => ['required', 'regex:/^\d{2}:\d{2}(:\d{2})?$/'],
            'hora_finalitzacio' => ['required', 'regex:/^\d{2}:\d{2}(:\d{2})?$/'],
            'puntuacio' => 'required|integer|min:0',
        ]);

        Esdeveniment::create([
            'Nom' => $request->input('nom'),
            'Descripcio' => $request->input('descripcio'),
            'Ubicacio' => $request->input('ubicacio'),
            'Data' => $request->input('data'),
            'Hora_Inici' => $request->input('hora_inici'),
            'Hora_Finalitzacio' => $request->input('hora_finalitzacio'),
            'Puntuacio' => $request->input('puntuacio'),
            'Estat' => $request->boolean('estat'),
        ]);

        return redirect()->route('esdeveniment.index')->with('success', 'Esdeveniment creat correctament.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id) {}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $esdeveniment = Esdeveniment::findOrFail($id);

        return view('admin.edit_acte', compact('esdeveniment'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $esdeveniment = Esdeveniment::findOrFail($id);

        $request->validate([
            'nom' => 'required|string|max:64',
            'descripcio' => 'required|string',
            'ubicacio' => 'required|string|max:128',
            'data' => 'required|date',
            'hora_inici' => ['required', 'regex:/^\d{2}:\d{2}(:\d{2})?$/'],
            'hora_finalitzacio' => ['required', 'regex:/^\d{2}:\d{2}(:\d{2})?$/'],
            'puntuacio' => 'required|integer|min:0',
        ]);

        $esdeveniment->update([
            'Nom' => $request->input('nom'),
            'Descripcio' => $request->input('descripcio'),
            'Ubicacio' => $request->input('ubicacio'),
            'Data' => $request->input('data'),
            'Hora_Inici' => $request->input('hora_inici'),
            'Hora_Finalitzacio' => $request->input('hora_finalitzacio'),
            'Puntuacio' => $request->input('puntuacio'),
            'Estat' => $request->boolean('estat'),
        ]);

        return redirect()->route('esdeveniment.index')->with('success', 'Esdeveniment actualitzat correctament.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Esdeveniment $esdeveniment)
    {
        $esdeveniment->delete();

        return redirect()->back()->with('success', 'Esdeveniment eliminat correctament.');
    }
}
