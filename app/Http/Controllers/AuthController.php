<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    
    public function index() {
        return view('login'); 
    }

    public function authenticate(Request $request) {
        $credentials = $request->validate([
            'clave_institucional' => ['required'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            
            return redirect()->intended('/tareas'); 
        }

        
        return back()->withErrors([
            'clave_institucional' => 'La clave o la contraseña son incorrectas.',
        ])->onlyInput('clave_institucional');
    }

   
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/login');
    }
}