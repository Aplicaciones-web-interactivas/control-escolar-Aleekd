@extends('layouts.app')

@section('header')
<header class="flex flex-col gap-2 w-full px-8 pt-12 pb-6 max-w-[1440px] mx-auto bg-slate-50 tonal-shift-bg-slate-100-no-borders">
    <div class="flex items-center gap-3 text-blue-700">
        <span class="material-symbols-outlined text-3xl">school</span>
        <span class="uppercase text-[10px] tracking-widest font-bold">Gestión Académica</span>
    </div>
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <h1 class="text-4xl font-semibold tracking-tight text-on-surface">Crear Horario</h1>
        <div class="flex items-center gap-3">
            <button class="px-6 py-2.5 rounded-full text-sm font-medium bg-secondary-container text-on-secondary-container hover:underline decoration-blue-500/30 underline-offset-4 duration-150">
                Descargar Reporte
            </button>
            <button class="px-6 py-2.5 rounded-full text-sm font-medium signature-gradient text-white shadow-lg shadow-primary/20 hover:scale-[0.98] transition-transform duration-150">
                Nuevo Registro
            </button>
        </div>
    </div>
</header>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
    <!-- Context Side Card -->
    <div class="lg:col-span-4 space-y-6">
        <div class="bg-surface-container-lowest p-8 rounded-xl space-y-4">
            <h2 class="text-xl font-semibold tracking-tight text-on-surface">Información del Horario</h2>
            <p class="text-on-surface-variant text-sm leading-relaxed">
                Configure las sesiones académicas vinculando docentes, materias y franjas horarias. Asegúrese de evitar solapamientos en las aulas y horarios de profesores.
            </p>
            <div class="pt-4 flex flex-col gap-3">
                <div class="flex items-center gap-3 p-3 bg-primary-fixed/30 rounded-lg">
                    <span class="material-symbols-outlined text-primary">info</span>
                    <span class="text-xs font-medium text-on-primary-fixed-variant">Validación automática activa</span>
                </div>
            </div>
        </div>
        <div class="bg-surface-container-low p-8 rounded-xl relative overflow-hidden group">
            <div class="relative z-10">
                <span class="label-md uppercase text-[10px] tracking-widest text-on-surface-variant mb-2 block">Sugerencia</span>
                <h3 class="text-lg font-bold text-on-surface">Optimización de Espacios</h3>
                <p class="text-sm text-on-surface-variant mt-2">Los horarios matutinos suelen tener un 15% más de asistencia reportada.</p>
            </div>
            <div class="absolute -right-4 -bottom-4 opacity-10 group-hover:scale-110 transition-transform duration-500">
                <span class="material-symbols-outlined text-9xl">auto_awesome</span>
            </div>
        </div>
    </div>

    <!-- Main Form Card -->
    <div class="lg:col-span-8">
        <div class="bg-surface-container-lowest p-10 rounded-xl shadow-[0_20px_40px_rgba(0,87,205,0.06)]">
            
            <form action="{{ route('horarios.store') }}" method="POST" class="space-y-8">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                    <!-- Materia ID -->
                    <div class="space-y-2">
                        <label class="block text-[10px] uppercase tracking-widest font-bold text-on-surface-variant ml-1" for="materia_id">ID Materia</label>
                        <div class="relative group">
                            <input class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3.5 focus:ring-2 focus:ring-primary/20 transition-all duration-200 text-on-surface" id="materia_id" name="materia_id" placeholder="Ej: 1" required type="number"/>
                            <span class="material-symbols-outlined absolute right-4 top-3.5 text-outline group-focus-within:text-primary transition-colors">book</span>
                        </div>
                    </div>

                    <!-- Usuario ID (Profesor) -->
                    <div class="space-y-2">
                        <label class="block text-[10px] uppercase tracking-widest font-bold text-on-surface-variant ml-1" for="usuario_id">ID Usuario (Profesor)</label>
                        <div class="relative group">
                            <input class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3.5 focus:ring-2 focus:ring-primary/20 transition-all duration-200 text-on-surface" id="usuario_id" name="usuario_id" placeholder="Ej: 2" required type="number"/>
                            <span class="material-symbols-outlined absolute right-4 top-3.5 text-outline group-focus-within:text-primary transition-colors">person</span>
                        </div>
                    </div>

                    

                    <!-- Hora Inicio -->
                    <div class="space-y-2">
                        <label class="block text-[10px] uppercase tracking-widest font-bold text-on-surface-variant ml-1" for="hora_inicio">Hora de Inicio</label>
                        <div class="relative group">
                            <input class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3.5 focus:ring-2 focus:ring-primary/20 transition-all duration-200 text-on-surface" id="hora_inicio" name="hora_inicio" required type="time"/>
                            <span class="material-symbols-outlined absolute right-4 top-3.5 text-outline group-focus-within:text-primary transition-colors">schedule</span>
                        </div>
                    </div>

                    <!-- Hora Fin -->
                    <div class="space-y-2">
                        <label class="block text-[10px] uppercase tracking-widest font-bold text-on-surface-variant ml-1" for="hora_fin">Hora de Fin</label>
                        <div class="relative group">
                            <input class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3.5 focus:ring-2 focus:ring-primary/20 transition-all duration-200 text-on-surface" id="hora_fin" name="hora_fin" required type="time"/>
                            <span class="material-symbols-outlined absolute right-4 top-3.5 text-outline group-focus-within:text-primary transition-colors">timer_off</span>
                        </div>
                    </div>

                    <!-- Dias -->
                    <div class="md:col-span-2 space-y-2">
                        <label class="block text-[10px] uppercase tracking-widest font-bold text-on-surface-variant ml-1" for="dias">Días de la Semana</label>
                        <div class="relative group">
                            <input class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3.5 focus:ring-2 focus:ring-primary/20 transition-all duration-200 text-on-surface" id="dias" name="dias" placeholder="Ej: Lunes y Miércoles" required type="text"/>
                            <span class="material-symbols-outlined absolute right-4 top-3.5 text-outline group-focus-within:text-primary transition-colors">calendar_month</span>
                        </div>
                    </div>
                </div>

                <!-- Botones de Acción -->
                <div class="pt-6 flex items-center justify-end gap-4 border-t border-surface-container-high">
                    <button class="px-8 py-3 rounded-full text-sm font-semibold text-secondary hover:bg-secondary-container/50 transition-colors" type="reset">
                        Cancelar
                    </button>
                    <button class="signature-gradient px-10 py-3 rounded-full text-white font-bold text-sm shadow-xl hover:scale-[0.98] transition-all" type="submit">
                        Guardar Horario
                    </button>
                </div>
            </form>

        </div>

        <!-- Tarjetas Secundarias -->
        <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-tertiary-container/10 border border-tertiary/10 p-5 rounded-xl flex items-start gap-4">
                <span class="material-symbols-outlined text-tertiary" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                <div>
                    <p class="text-xs font-bold text-on-tertiary-fixed-variant uppercase tracking-tighter">Sin Conflictos</p>
                    <p class="text-xs text-on-tertiary-fixed-variant/70 mt-1">El aula seleccionada está libre.</p>
                </div>
            </div>
            <div class="bg-surface-container-high/40 p-5 rounded-xl flex items-start gap-4">
                <span class="material-symbols-outlined text-outline">history</span>
                <div>
                    <p class="text-xs font-bold text-on-surface-variant uppercase tracking-tighter">Último Cambio</p>
                    <p class="text-xs text-on-surface-variant/70 mt-1">Hace 2 horas por Admin.</p>
                </div>
            </div>
            <div class="bg-primary-fixed/20 p-5 rounded-xl flex items-start gap-4">
                <span class="material-symbols-outlined text-primary">groups</span>
                <div>
                    <p class="text-xs font-bold text-on-primary-fixed-variant uppercase tracking-tighter">Capacidad</p>
                    <p class="text-xs text-on-primary-fixed-variant/70 mt-1">Máximo 35 alumnos.</p>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection