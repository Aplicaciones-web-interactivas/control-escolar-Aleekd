<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Grupo;

class GrupoController extends Controller
{
    public function store(Request $request) {
        
        $grupo = new Grupo();
        $grupo->nombre = $request->nombre;
        $grupo->horario_id = $request->horario_id;
        $grupo->save();

        return back()->with('mensaje', '!Grupo registrado exitosamente!');

    }
}
