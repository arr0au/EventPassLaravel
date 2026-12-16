<?php

namespace App\Http\Controllers;

use App\Models\Administrador;
use App\Models\Alumne;
use App\Models\Convidat;
use App\Models\Escanejador;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function mostrarLogin(Request $request): View|RedirectResponse
    {
        if ($request->session()->has('rol')) {
            return $this->redirigirSegonsRol((string) $request->session()->get('rol'));
        }

        return view('user.form_login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'identificador' => 'required|string|max:128',
            'password' => 'required|string|max:128',
        ]);

        $identificador = trim($validated['identificador']);
        $password = $validated['password'];

        if ($admin = Administrador::where('Usuari', $identificador)->first()) {
            if (Hash::check($password, $admin->Contrasenya)) {
                $request->session()->regenerate();
                $request->session()->put([
                    'rol' => 'admin',
                    'usuari_id' => $admin->id,
                    'usuari_nom' => $admin->Usuari,
                    'admin_id' => $admin->id,
                ]);

                return redirect()->route('admin.menu');
            }
        }

        $alumne = Alumne::where('Correu', $identificador)
            ->orWhere('DNI_NIE', $identificador)
            ->first();

        if ($alumne && Hash::check($password, $alumne->Contrasenya)) {
            $request->session()->regenerate();
            $request->session()->put([
                'rol' => 'alumne',
                'usuari_id' => $alumne->id,
                'usuari_nom' => "{$alumne->Nom} {$alumne->Cognom}",
            ]);

            return redirect()->route('alumne.inici');
        }

        if ($escanejador = Escanejador::where('Nom', $identificador)->first()) {
            if (Hash::check($password, $escanejador->Contrasenya)) {
                $request->session()->regenerate();
                $request->session()->put([
                    'rol' => 'escanejador',
                    'usuari_id' => $escanejador->id,
                    'usuari_nom' => $escanejador->Nom,
                ]);

                return redirect()->route('escanejador.inici');
            }
        }

        $convidat = Convidat::where('Correu', $identificador)
            ->orWhere('DNI_NIE', $identificador)
            ->first();

        if ($convidat && strcasecmp($password, $convidat->DNI_NIE) === 0) {
            $request->session()->regenerate();
            $request->session()->put([
                'rol' => 'convidat',
                'usuari_id' => $convidat->id,
                'usuari_nom' => "{$convidat->Nom} {$convidat->Cognom}",
            ]);

            return redirect()->route('convidat.inici');
        }

        return back()
            ->withInput($request->only('identificador'))
            ->withErrors(['identificador' => 'Credencials incorrectes.']);
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', "S'ha tancat la sessió correctament.");
    }

    public function canviarAEscanejador(Request $request): RedirectResponse
    {
        $admin = Administrador::findOrFail(
            $request->session()->get('admin_id') ?? $request->session()->get('usuari_id')
        );

        abort_unless($admin->Usuari === 'RROWRIS', 403);

        $escanejador = Escanejador::firstOrCreate(
            ['Nom' => 'RROWRIS'],
            [
                'Contrasenya' => Hash::make(Str::random(32)),
                'QR_Personal' => Str::random(64),
            ]
        );

        $request->session()->put([
            'rol' => 'escanejador',
            'usuari_id' => $escanejador->id,
            'usuari_nom' => 'RROWRIS',
            'admin_id' => $admin->id,
            'es_rrowris' => true,
        ]);

        return redirect()->route('escanejador.inici');
    }

    public function tornarAAdmin(Request $request): RedirectResponse
    {
        if ($request->session()->get('es_rrowris') !== true) {
            abort(403);
        }

        $admin = Administrador::find($request->session()->get('admin_id'));
        if (! $admin || $admin->Usuari !== 'RROWRIS') {
            abort(403);
        }

        $request->session()->forget('es_rrowris');
        $request->session()->put([
            'rol' => 'admin',
            'usuari_id' => $admin->id,
            'usuari_nom' => $admin->Usuari,
            'admin_id' => $admin->id,
        ]);

        return redirect()->route('admin.menu');
    }

    private function redirigirSegonsRol(string $rol): RedirectResponse
    {
        return match ($rol) {
            'admin' => redirect()->route('admin.menu'),
            'alumne' => redirect()->route('alumne.inici'),
            'convidat' => redirect()->route('convidat.inici'),
            'escanejador' => redirect()->route('escanejador.inici'),
            default => redirect()->route('login'),
        };
    }
}
