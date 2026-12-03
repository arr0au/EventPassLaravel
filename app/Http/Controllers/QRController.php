<?php

namespace App\Http\Controllers;

use App\Models\Alumne;
use App\Models\Convidat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QRController extends Controller
{
    public function generar(Request $request, ?string $dni = null): Response|RedirectResponse
    {
        if (! $request->session()->has('rol')) {
            return redirect()->route('login');
        }

        $rol = $request->session()->get('rol');
        $usuariId = $request->session()->get('usuari_id');

        $dniNormalitzat = $dni !== null ? trim($dni) : null;

        if ($rol === 'admin') {
            $persona = $dniNormalitzat
                ? (Alumne::where('DNI_NIE', $dniNormalitzat)->first() ?? Convidat::where('DNI_NIE', $dniNormalitzat)->first())
                : Alumne::first();
            abort_unless($persona, 404);
        } elseif ($rol === 'alumne') {
            $alumne = Alumne::with('convidats')->findOrFail($usuariId);
            if ($dniNormalitzat === null || strcasecmp($dniNormalitzat, trim($alumne->DNI_NIE)) === 0) {
                $persona = $alumne;
            } else {
                $persona = $alumne->convidats->first(
                    fn (Convidat $c) => strcasecmp(trim($c->DNI_NIE), $dniNormalitzat) === 0
                );
                abort_unless($persona, 403);
            }
        } elseif ($rol === 'convidat') {
            $convidat = Convidat::findOrFail($usuariId);
            abort_if($dniNormalitzat !== null && strcasecmp($dniNormalitzat, trim($convidat->DNI_NIE)) !== 0, 403);
            $persona = $convidat;
        } else {
            abort(403);
        }

        $qrCode = (string) QrCode::size(250)->margin(2)->generate($persona->DNI_NIE);

        return response($qrCode)->header('Content-Type', 'image/svg+xml');
    }
}
