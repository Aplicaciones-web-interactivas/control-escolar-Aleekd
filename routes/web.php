<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\MateriaController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\GrupoController;
use App\Http\Controllers\InscripcionController;
use App\Http\Controllers\CalificacionController;

Route::get('/', function () {
    return view('welcome');
});

// ---------------------------------------------------------
// 1. RUTAS GET (Para VER las pantallas en el navegador)
// ---------------------------------------------------------
Route::get('/usuarios', function () { return view('usuarios'); });
Route::get('/horarios', function () { return view('horarios'); });
Route::get('/inscripciones', function () { return view('inscripciones'); });
Route::get('/calificaciones', function () { return view('calificaciones'); });
Route::get('/materias', function () { return view('materias'); });
Route::get('/grupos', function () { 
    return view('grupos'); 
});

// ---------------------------------------------------------
// 2. RUTAS POST (Para GUARDAR los datos en la BD)
// ---------------------------------------------------------

Route::post('/usuarios/guardar', [UsuarioController::class, 'store'])->name('usuarios.store');
Route::post('/materias/guardar', [MateriaController::class, 'store'])->name('materias.store');
Route::post('/horarios/guardar', [HorarioController::class, 'store'])->name('horarios.store');
Route::post('/grupos/guardar', [GrupoController::class, 'store'])->name('grupos.store');
Route::post('/inscripciones/guardar', [InscripcionController::class, 'store'])->name('inscripcion.store');
Route::post('/calificaciones/guardar', [CalificacionController::class, 'store'])->name('calificacion.store');
