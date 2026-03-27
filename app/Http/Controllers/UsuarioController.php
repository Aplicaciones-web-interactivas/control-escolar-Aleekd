<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    public function store(Request $request)
    {
        $user = new User();
        $user->nombre = $request->nombre;
        $user->clave_institucional = $request->clave_institucional;
        $user->password = Hash::make($request->password);
        $user->rol = $request->rol;
        $user->save();

        return back()->with('mensaje', '!Usuario registrado exitosamente!');
    }
}
