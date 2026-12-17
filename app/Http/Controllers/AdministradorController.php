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
        $adminId = (int) ($request->session()->get('admin_id') ?? $request->session()->get('usuari_id', 0));
        $administrador = $adminId > 0 ? Administrador::find($adminId) : null;

        $idioma = (string) $request->session()->get('idioma', config('app.locale', 'ca'));
        if (! array_key_exists($idioma, self::IDIOMES)) {
            $idioma = 'ca';
        }

        return view('admin.configuracio', [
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

        if ($administrador->esOwner()) {
            return back()
                ->withErrors(['administrador_id' => 'El compte RROWRIS és el propietari del sistema i no es pot modificar.']);
        }

        $adminSessioId = (int) ($request->session()->get('admin_id') ?? $request->session()->get('usuari_id', 0));
        abort_unless($administrador->id === $adminSessioId, 403);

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
            'idioma' => 'required|in:'.implode(',', array_keys(self::IDIOMES)),
        ]);

        $request->session()->put('idioma', $validated['idioma']);
        App::setLocale($validated['idioma']);

        return redirect()
            ->route('admin.configuracio')
            ->with('success', "S'ha desat la preferència d'idioma (".self::IDIOMES[$validated['idioma']].').');
    }

    public function tancarSessio(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', "S'ha tancat la sessió correctament.");
    }

    public function index() {}

    public function create() {}

    public function store(Request $request) {}

    public function show(string $id) {}

    public function edit(string $id) {}

    public function update(Request $request, string $id): void
    {
        $administrador = Administrador::findOrFail($id);
        abort_if($administrador->esOwner(), 403, 'El compte RROWRIS no es pot modificar ni eliminar.');
    }

    public function destroy(string $id): void
    {
        $administrador = Administrador::findOrFail($id);
        abort_if($administrador->esOwner(), 403, 'El compte RROWRIS no es pot modificar ni eliminar.');
    }
}
