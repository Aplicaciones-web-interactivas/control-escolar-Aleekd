<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Calificacion;
use App\Models\User;
class CalificacionController extends Controller
{
    public function store(Request $request)
{
    $alumno = User::where('clave_institucional', $request->usuario_id)->first();

    if (!$alumno) {
        return back()->with('mensaje', 'Error: Alumno no encontrado.');
    }

    $calificacion = new Calificacion();
    $calificacion->grupo_id = $request->grupo_id;
    $calificacion->usuario_id = $alumno->id;
    $calificacion->calificacion = $request->calificacion;
    $calificacion->save();

    return back()->with('mensaje', '¡Calificación guardada!');
}
}
