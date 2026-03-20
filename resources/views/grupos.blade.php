@extends('layouts.app')

@section('header')
<header class="bg-slate-50 full-width relative">
    <div class="flex flex-col gap-2 w-full px-8 pt-12 pb-6 max-w-[1440px] mx-auto">
        <div class="flex items-center gap-3 text-blue-700 mb-2">
            <span class="material-symbols-outlined text-3xl">school</span>
            <span class="uppercase text-[10px] tracking-widest font-bold">Gestión Académica</span>
        </div>
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <h1 class="text-4xl font-semibold tracking-tight text-on-surface">Nuevo Grupo</h1>
            <div class="flex gap-3">
                <button type="button" class="px-6 py-2.5 rounded-full bg-secondary-container text-on-secondary-container text-sm font-medium hover:bg-surface-container-high transition-all active:scale-95">
                    Cancelar
                </button>
            </div>
        </div>
    </div>
</header>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
    <!-- Information Section (Asymmetric Left) -->
    <div class="lg:col-span-4 space-y-6">
        <div class="bg-surface-container-lowest p-8 rounded-xl shadow-[0_20px_40px_rgba(0,87,205,0.06)] border border-slate-100">
            <h2 class="text-lg font-semibold text-on-surface mb-4">Detalles del Grupo</h2>
            <p class="text-on-surface-variant leading-relaxed text-sm">
                Crea una nueva sección académica para el periodo actual. Asegúrate de que el nombre sea único para facilitar la identificación administrativa.
            </p>
            <div class="mt-8 pt-8 border-t border-outline-variant/20 space-y-4">
                <div class="flex items-start gap-3">
                    <span class="material-symbols-outlined text-tertiary">info</span>
                    <p class="text-xs text-on-surface-variant">El <span class="font-bold text-primary">ID de Horario</span> vincula este grupo con una franja horaria predefinida.</p>
                </div>
            </div>
        </div>
        
        <!-- Decoration Elements -->
        <div class="grid grid-cols-3 gap-4 h-32 opacity-20 grayscale pointer-events-none mt-12">
            <div class="rounded-xl bg-primary"></div>
            <div class="rounded-xl bg-tertiary"></div>
            <div class="rounded-xl bg-secondary"></div>
        </div>
    </div>

    <!-- Form Section (Bento Style Right) -->
    <div class="lg:col-span-8">
        <div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-[0_20px_40px_rgba(0,87,205,0.06)] border border-slate-100">
            
            <form action="{{ route('grupos.store') }}" method="POST" class="p-8 md:p-12 space-y-8">
                @csrf
                
                <div class="space-y-6">
                    <!-- Nombre Field -->
                    <div class="space-y-2">
                        <label class="block uppercase text-[10px] tracking-widest font-bold text-on-surface-variant ml-1" for="nombre">
                            Nombre del Grupo
                        </label>
                        <div class="relative group">
                            <input class="w-full bg-surface-container-low border-none rounded-xl px-4 py-4 text-on-surface focus:ring-2 focus:ring-primary/20 outline-none transition-all" id="nombre" name="nombre" placeholder="Ej. Ingeniería de Software 4A" required type="text"/>
                            <span class="absolute right-4 top-1/2 -translate-y-1/2 material-symbols-outlined text-slate-400 group-focus-within:text-primary transition-colors">edit_note</span>
                        </div>
                        <p class="text-[11px] text-slate-500 ml-1">Introduzca el nombre descriptivo del grupo académico.</p>
                    </div>

                    <!-- Horario ID Field -->
                    <div class="space-y-2">
                        <label class="block uppercase text-[10px] tracking-widest font-bold text-on-surface-variant ml-1" for="horario_id">
                            ID de Horario
                        </label>
                        <div class="relative group">
                            <input class="w-full bg-surface-container-low border-none rounded-xl px-4 py-4 text-on-surface focus:ring-2 focus:ring-primary/20 outline-none transition-all" id="horario_id" name="horario_id" placeholder="Ej: 1" required type="number"/>
                            <span class="absolute right-4 top-1/2 -translate-y-1/2 material-symbols-outlined text-slate-400 group-focus-within:text-primary transition-colors">schedule</span>
                        </div>
                        <p class="text-[11px] text-slate-500 ml-1">Referencia numérica del catálogo de horarios institucionales.</p>
                    </div>
                </div>

                <!-- Submit Action -->
                <div class="pt-8 flex justify-end border-t border-slate-100 mt-8">
                    <button class="group relative inline-flex items-center justify-center px-10 py-4 font-bold text-white transition-all duration-200 signature-gradient rounded-full hover:shadow-lg hover:scale-[1.02] active:scale-95 overflow-hidden" type="submit">
                        <span class="relative flex items-center gap-2">
                            Crear Grupo
                            <span class="material-symbols-outlined text-sm">arrow_forward</span>
                        </span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection