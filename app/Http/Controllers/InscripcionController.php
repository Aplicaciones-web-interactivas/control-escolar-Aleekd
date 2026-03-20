<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inscripcion;
use App\Models\User; // Importante para buscar al alumno

class InscripcionController extends Controller
{
    public function store(Request $request)
{
    $alumno = User::where('clave_institucional', $request->usuario_id)->first();

    if (!$alumno) {
        return back()->with('mensaje', 'Error: El alumno no existe.');
    }

    $inscripcion = new Inscripcion();
    $inscripcion->grupo_id = $request->grupo_id; // El grupo sigue siendo por ID por ahora
    $inscripcion->usuario_id = $alumno->id;
    $inscripcion->save();

    return back()->with('mensaje', '¡Inscripción exitosa!');
}
}