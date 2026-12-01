<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarRol
{
    public function handle(Request $request, Closure $next, string $rol): Response
    {
        if (! $request->session()->has('rol')) {
            return redirect()->route('login');
        }

        $rolActual = $request->session()->get('rol');

        if ($rolActual !== $rol) {
            return match ($rolActual) {
                'admin' => redirect()->route('admin.menu'),
                'alumne' => redirect()->route('alumne.inici'),
                'convidat' => redirect()->route('convidat.inici'),
                'escanejador' => redirect()->route('escanejador.inici'),
                default => redirect()->route('login'),
            };
        }

        return $next($request);
    }
}
