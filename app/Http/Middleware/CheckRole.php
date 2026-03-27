<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Si no ha iniciado sesión, pa fuera
        if (!Auth::check()) {
            return redirect('/login');
        }

        // Si su rol está en la lista de los que sí pueden entrar, adelante
        if (in_array(Auth::user()->rol, $roles)) {
            return $next($request);
        }

        // Si intenta entrar a donde no debe, lo regresamos a su pantalla correcta
        if (Auth::user()->rol === 'Admin') return redirect('/usuarios');
        if (Auth::user()->rol === 'Maestro') return redirect('/tareas');
        if (Auth::user()->rol === 'Alumno') return redirect('/tareas');

        return redirect('/login');
    }
}