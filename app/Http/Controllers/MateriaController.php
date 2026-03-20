<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Materia;

class MateriaController extends Controller
{
    public function store(Request $request){
        $materia = new Materia();
        $materia->nombre = $request->nombre;
        $materia->clave = $request->clave;

        $materia->save();

        return back()->with('mensaje', '!Materia registrada exitosamente!');
    }
}
