<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tarea;
use App\Models\Entrega; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TareaController extends Controller
{
    public function index()
{
    $tareas = Tarea::all();
    $entregas = Entrega::with(['tarea', 'user'])->latest()->get();
    return view('tareas', compact('tareas', 'entregas'));
}

    public function store(Request $request)
    {
        $request->validate([
            'grupo_id' => 'required',
            'titulo' => 'required|string',
            'descripcion' => 'required',
            'fecha_entrega' => 'required|date'
        ]);

        Tarea::create($request->all());
        return back()->with('mensaje', '¡Tarea asignada con éxito!');
    }

    public function subirEntrega(Request $request)
    {
        
        $request->validate([
            'tarea_id' => 'required|exists:tareas,id',
            'archivo' => 'required|mimes:pdf|max:5120', 
        ]);
        if ($request->hasFile('archivo')) {
            $rutaArchivo = $request->file('archivo')->store('public/entregas');
            Entrega::create([
                'tarea_id' => $request->tarea_id,
                'user_id' => Auth::id(), 
                'archivo_path' => $rutaArchivo,
            ]);

            return back()->with('mensaje', '¡Tu tarea en PDF se ha subido correctamente!');
        }

        return back()->with('mensaje', 'Error: No se pudo subir el archivo.');
    }

    public function verArchivo($id)
    {
        
        $entrega = Entrega::findOrFail($id);
        
        if (!Storage::exists($entrega->archivo_path)) {
            abort(404, 'El archivo no se encontró físicamente en el servidor.');
        }

        $nombreLimpio = str_replace(' ', '_', $entrega->user->nombre);
        $nombreDescarga = 'Entrega_' . $nombreLimpio . '.pdf';
        return Storage::download($entrega->archivo_path, $nombreDescarga);
    }
}