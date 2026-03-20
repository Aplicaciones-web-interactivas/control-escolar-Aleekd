<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Horario;
use App\Models\User;
use App\Models\Materia;

class HorarioController extends Controller
{
    public function store(Request $request)
    {
        
        $materia = Materia::where('clave', $request->materia_id)->first();

        
        $maestro = User::where('clave_institucional', $request->usuario_id)->first();

        
        if (!$materia) {
            return back()->with('mensaje', 'Error: La clave de materia "' . $request->materia_id . '" no existe.');
        }
        if (!$maestro) {
            return back()->with('mensaje', 'Error: La clave del maestro "' . $request->usuario_id . '" no existe.');
        }

        
        $horario = new Horario();
        $horario->id = $request->id;
        $horario->materia_id = $materia->id; 
        $horario->usuario_id = $maestro->id; 
        $horario->hora_inicio = $request->hora_inicio;
        $horario->hora_fin = $request->hora_fin;
        $horario->dias = $request->dias;
        $horario->save();

        return "El horario se guardó, pero la base de datos le puso el ID: " . $horario->id;
    }
}