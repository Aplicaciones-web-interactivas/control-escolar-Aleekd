<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\MateriaController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\GrupoController;
use App\Http\Controllers\InscripcionController;
use App\Http\Controllers\CalificacionController;
use App\Http\Controllers\TareaController;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\CheckRole; 

// Ruta principal manda al login
Route::get('/', function () {
    return redirect('/login');
});

// RUTAS PÚBLICAS
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// RUTAS PROTEGIDAS
Route::middleware('auth')->group(function () {
    
    // 1. ADMIN
    Route::middleware(CheckRole::class.':Admin')->group(function () {
        Route::get('/usuarios', function () { return view('usuarios'); });
        Route::post('/usuarios/guardar', [UsuarioController::class, 'store'])->name('usuarios.store');
        
        Route::get('/materias', function () { return view('materias'); });
        Route::post('/materias/guardar', [MateriaController::class, 'store'])->name('materias.store');
        
        Route::get('/horarios', function () { return view('horarios'); });
        Route::post('/horarios/guardar', [HorarioController::class, 'store'])->name('horarios.store');
        
        Route::get('/grupos', function () { return view('grupos'); });
        Route::post('/grupos/guardar', [GrupoController::class, 'store'])->name('grupos.store');
    });

    // 2. MAESTRO
    Route::middleware(CheckRole::class.':Maestro')->group(function () {
        Route::get('/calificaciones', function () { return view('calificaciones'); });
        Route::post('/calificaciones/guardar', [CalificacionController::class, 'store'])->name('calificacion.store');
        Route::post('/tareas/guardar', [TareaController::class, 'store'])->name('tareas.store');
        Route::get('/tareas/archivo/{id}', [TareaController::class, 'verArchivo'])->name('tareas.archivo');
    });

    // 3. ALUMNO
    Route::middleware(CheckRole::class.':Alumno')->group(function () {
        Route::get('/inscripciones', function () { return view('inscripciones'); });
        Route::post('/inscripciones/guardar', [InscripcionController::class, 'store'])->name('inscripcion.store');
        Route::post('/tareas/subir', [TareaController::class, 'subirEntrega'])->name('tareas.subir');
    });

    // 4. COMPARTIDAS (Maestro y Alumno)
    Route::middleware(CheckRole::class.':Maestro,Alumno')->group(function () {
        Route::get('/tareas', [TareaController::class, 'index']); 
    });
});