<?php

namespace App\Http\Controllers;

use App\Models\Escanejador;
use App\Models\Esdeveniment;
use Illuminate\Http\Request;

class EscanejadorController extends Controller
{
    public function inici(Request $request)
    {
        $escanejador = Escanejador::with([
            'matriculacions' => fn ($query) => $query
                ->with(['persona', 'esdeveniment'])
                ->orderByDesc('Data')
                ->orderByDesc('Hora'),
        ])->findOrFail($request->session()->get('usuari_id'));

        $esdevenimentsActius = Esdeveniment::where('Estat', true)
            ->orderBy('Data')
            ->get();

        return view('user.inici_escanejador', compact('escanejador', 'esdevenimentsActius'));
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
