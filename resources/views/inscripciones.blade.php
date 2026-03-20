@extends('layouts.app')

@section('header')
<header class="bg-slate-50 full-width relative">
    <div class="flex flex-col gap-2 w-full px-8 pt-12 pb-6 max-w-[1440px] mx-auto">
        <div class="flex items-center gap-3 text-blue-700">
            <span class="material-symbols-outlined text-3xl">school</span>
            <span class="uppercase text-[10px] tracking-widest font-bold">Gestión Académica</span>
        </div>
        <div class="flex justify-between items-end">
            <h1 class="text-4xl font-semibold tracking-tight text-on-surface">Nueva Inscripción</h1>
        </div>
    </div>
</header>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
    <!-- Panel Izquierdo -->
    <div class="lg:col-span-4 space-y-8">
        <div class="p-8 bg-primary-fixed rounded-xl space-y-4">
            <h3 class="text-lg font-bold text-on-primary-fixed tracking-tight">Proceso de Registro</h3>
            <p class="text-on-primary-fixed-variant text-sm leading-relaxed">
                Complete los identificadores correspondientes para formalizar la inscripción del estudiante en el grupo académico seleccionado.
            </p>
            <div class="flex items-center gap-4 pt-4">
                <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center shadow-sm">
                    <span class="material-symbols-outlined text-primary">info</span>
                </div>
                <span class="text-xs font-medium text-on-primary-fixed-variant uppercase tracking-wider">Verifique los datos antes de enviar</span>
            </div>
        </div>
    </div>

    <!-- Formulario -->
    <div class="lg:col-span-8">
        <div class="bg-surface-container-lowest p-10 rounded-xl shadow-[0_20px_40px_rgba(0,87,205,0.06)] border border-slate-100">
            
            <form action="{{ route('inscripcion.store') }}" method="POST" class="space-y-8">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- ID Grupo -->
                    <div class="space-y-2">
                        <label class="block text-[10px] uppercase tracking-widest font-bold text-on-surface-variant ml-1" for="grupo_id">ID del Grupo</label>
                        <div class="relative group">
                            <input type="number" name="grupo_id" id="grupo_id" required placeholder="Ej: 1" class="w-full bg-surface-container-low border-none rounded-xl py-4 px-5 focus:ring-2 focus:ring-primary/20 outline-none">
                            <div class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400">
                                <span class="material-symbols-outlined">groups</span>
                            </div>
                        </div>
                    </div>

                    <!-- ID Alumno -->
                    <div class="space-y-2">
                        <label class="block text-[10px] uppercase tracking-widest font-bold text-on-surface-variant ml-1" for="usuario_id">ID del Alumno</label>
                        <div class="relative group">
                            <input type="number" name="usuario_id" id="usuario_id" required placeholder="Ej: 2" class="w-full bg-surface-container-low border-none rounded-xl py-4 px-5 focus:ring-2 focus:ring-primary/20 outline-none">
                            <div class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400">
                                <span class="material-symbols-outlined">person</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Botones -->
                <div class="pt-10 flex items-center justify-end gap-6 border-t border-slate-100 mt-8">
                    <button type="reset" class="text-sm font-bold text-slate-500 hover:text-error transition-colors uppercase tracking-widest">Limpiar</button>
                    <button type="submit" class="signature-gradient text-white px-10 py-4 rounded-full font-bold text-sm shadow-lg hover:scale-[0.98] transition-all flex items-center gap-3">
                        <span class="material-symbols-outlined">assignment_turned_in</span>
                        Registrar Inscripción
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection