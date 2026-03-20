@extends('layouts.app')

@section('header')
<header class="bg-slate-50 full-width relative">
    <div class="flex flex-col gap-2 w-full px-8 pt-12 pb-6 max-w-[1440px] mx-auto">
        <div class="flex items-center gap-3 text-blue-700">
            <span class="material-symbols-outlined text-3xl">school</span>
            <span class="uppercase text-[10px] tracking-widest font-bold">Administración Académica</span>
        </div>
        <h1 class="text-4xl font-semibold tracking-tight text-on-surface">Registro de Calificaciones</h1>
    </div>
</header>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
    <!-- Panel Izquierdo -->
    <div class="lg:col-span-4 space-y-8">
        <div class="bg-surface-container-lowest p-8 rounded-xl shadow-[0_20px_40px_rgba(0,87,205,0.06)] border border-slate-100">
            <h2 class="text-xl font-semibold tracking-tight text-on-surface mb-4">Instrucciones</h2>
            <p class="text-on-surface-variant text-sm leading-relaxed mb-6">
                Ingrese los datos correspondientes para formalizar la calificación del estudiante. Asegúrese de que el ID del grupo y del usuario sean correctos antes de guardar.
            </p>
            <div class="space-y-4">
                <div class="flex items-center gap-4 p-4 bg-surface-container-low rounded-lg">
                    <span class="material-symbols-outlined text-tertiary">check_circle</span>
                    <span class="text-sm font-medium">Validación automática de rango</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Formulario -->
    <div class="lg:col-span-8">
        <div class="bg-surface-container-lowest p-10 rounded-xl shadow-[0_20px_40px_rgba(0,87,205,0.06)] border border-slate-100">
            
            <form action="{{ route('calificacion.store') }}" method="POST" class="space-y-8">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- ID Grupo -->
                    <div class="space-y-2">
                        <label class="block uppercase text-[10px] tracking-widest font-bold text-on-surface-variant ml-1" for="grupo_id">ID del Grupo</label>
                        <div class="relative">
                            <input type="number" name="grupo_id" id="grupo_id" required placeholder="Ej: 1" class="w-full bg-surface-container-low border-none rounded-xl py-4 pl-12 focus:ring-2 focus:ring-primary/20 outline-none">
                            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">groups</span>
                        </div>
                    </div>

                    <!-- ID Alumno -->
                    <div class="space-y-2">
                        <label class="block uppercase text-[10px] tracking-widest font-bold text-on-surface-variant ml-1" for="usuario_id">ID del Alumno</label>
                        <div class="relative">
                            <input type="number" name="usuario_id" id="usuario_id" required placeholder="Ej: 2" class="w-full bg-surface-container-low border-none rounded-xl py-4 pl-12 focus:ring-2 focus:ring-primary/20 outline-none">
                            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">badge</span>
                        </div>
                    </div>
                </div>

                <!-- Calificación -->
                <div class="space-y-2">
                    <label class="block uppercase text-[10px] tracking-widest font-bold text-on-surface-variant ml-1" for="calificacion">Calificación Obtenida</label>
                    <div class="relative">
                        <input type="number" step="0.1" min="0" max="10" name="calificacion" id="calificacion" required placeholder="0.0 - 10.0" class="w-full bg-surface-container-low border-none rounded-xl py-4 pl-12 text-2xl font-bold text-primary focus:ring-2 focus:ring-primary/20 outline-none">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-[28px]">grade</span>
                    </div>
                    <p class="text-[11px] text-slate-500 mt-2 ml-1">Formato decimal (ej: 9.5). Rango de 0.0 a 10.0</p>
                </div>

                <!-- Botones -->
                <div class="flex items-center justify-end gap-4 pt-6 border-t border-slate-100 mt-8">
                    <button type="reset" class="px-8 py-3 rounded-full text-slate-500 font-semibold hover:bg-slate-50 transition-colors">Cancelar</button>
                    <button type="submit" class="px-10 py-3 rounded-full signature-gradient text-white font-bold shadow-xl hover:scale-[1.02] transition-all">Guardar Calificación</button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection