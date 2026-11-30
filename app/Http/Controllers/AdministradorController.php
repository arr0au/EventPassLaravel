<?php

namespace App\Http\Controllers;

use App\Models\Administrador;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdministradorController extends Controller
{
    private const IDIOMES = [
        'ca' => 'Català',
        'es' => 'Castellà',
        'en' => 'English',
    ];

    public function configuracio(Request $request): View
    {
        $administradors = Administrador::orderBy('id')->get();

        if ($request->filled('admin_id')) {
            $request->session()->put('admin_id', $request->integer('admin_id'));
        }

        $adminId = (int) $request->session()->get('admin_id', 0);
        $administrador = $administradors->firstWhere('id', $adminId) ?? $administradors->first();

        $idioma = (string) $request->session()->get('idioma', config('app.locale', 'ca'));
        if (! array_key_exists($idioma, self::IDIOMES)) {
            $idioma = 'ca';
        }

        return view('admin.configuracio', [
            'administradors' => $administradors,
            'administrador' => $administrador,
            'idioma' => $idioma,
            'idiomes' => self::IDIOMES,
        ]);
    }

    public function actualitzarContrasenya(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'administrador_id' => 'required|integer|exists:administrador,id',
            'contrasenya_actual' => 'required|string',
            'nova_contrasenya' => 'required|string|min:4|max:128|confirmed',
        ]);

        $administrador = Administrador::findOrFail($validated['administrador_id']);

        if (! Hash::check($validated['contrasenya_actual'], $administrador->Contrasenya)) {
            return back()
                ->withErrors(['contrasenya_actual' => 'La contrasenya actual no és correcta.']);
        }

        $administrador->update([
            'Contrasenya' => Hash::make($validated['nova_contrasenya']),
        ]);

        return redirect()
            ->route('admin.configuracio')
            ->with('success', "S'ha actualitzat la contrasenya de «{$administrador->Usuari}».");
    }

    public function actualitzarIdioma(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'idioma' => 'required|in:' . implode(',', array_keys(self::IDIOMES)),
        ]);

        $request->session()->put('idioma', $validated['idioma']);
        App::setLocale($validated['idioma']);

        return redirect()
            ->route('admin.configuracio')
            ->with('success', "S'ha desat la preferència d'idioma (" . self::IDIOMES[$validated['idioma']] . ').');
    }

    public function tancarSessio(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('admin.menu')
            ->with('success', "S'ha tancat la sessió correctament.");
    }

    public function index() {}
    public function create() {}
    public function store(Request $request) {}
    public function show(string $id) {}
    public function edit(string $id) {}
    public function update(Request $request, string $id) {}
    public function destroy(string $id) {}
}
