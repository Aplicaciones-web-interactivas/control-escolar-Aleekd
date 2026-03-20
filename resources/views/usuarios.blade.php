@extends('layouts.app')

@section('header')
<header class="bg-slate-50 full-width relative tonal-shift-bg-slate-100-no-borders">
    <div class="flex flex-col gap-2 w-full px-8 pt-12 pb-6 max-w-[1440px] mx-auto">
        <div class="flex items-center gap-3">
            <span class="material-symbols-outlined text-blue-700 text-3xl">school</span>
            <span class="uppercase text-[10px] tracking-widest font-bold text-slate-400">Administración Académica</span>
        </div>
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <h1 class="text-4xl font-semibold tracking-tight text-on-surface">Registro de Usuarios</h1>
            <div class="flex items-center gap-3">
                <button class="px-6 py-2 text-sm font-medium text-on-secondary-container bg-secondary-container rounded-full hover:underline decoration-blue-500/30 underline-offset-4 transition-all">Descargar Reporte</button>
                <button class="px-6 py-2 text-sm font-medium text-white signature-gradient rounded-full shadow-lg hover:scale-[0.98] active:scale-95 transition-all">Nuevo Registro</button>
            </div>
        </div>
    </div>
</header>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
    
    <!-- Context & Information Card -->
    <div class="lg:col-span-4 space-y-6">
        <div class="bg-surface-container-lowest p-8 rounded-xl shadow-[0_20px_40px_rgba(0,87,205,0.06)] border border-outline-variant/15">
            <h2 class="text-xl font-bold text-on-surface mb-4">Gestión de Usuarios</h2>
            <p class="text-on-surface-variant leading-relaxed text-sm mb-6">
                Complete el formulario para registrar un nuevo integrante en la plataforma. Asegúrese de asignar el rol correcto para definir los permisos de acceso.
            </p>
            <div class="space-y-4">
                <div class="flex items-center gap-4 p-3 rounded-lg bg-surface">
                    <span class="material-symbols-outlined text-tertiary">verified_user</span>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-on-surface-variant">Seguridad</p>
                        <p class="text-sm">Encriptación de grado bancario</p>
                    </div>
                </div>
                <div class="flex items-center gap-4 p-3 rounded-lg bg-surface">
                    <span class="material-symbols-outlined text-primary">hub</span>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-on-surface-variant">Sincronización</p>
                        <p class="text-sm">Acceso inmediato a módulos</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-primary-fixed p-8 rounded-xl relative overflow-hidden group">
            <div class="relative z-10">
                <p class="text-primary font-bold text-lg mb-2">Ayuda del Sistema</p>
                <p class="text-on-primary-fixed-variant text-sm">¿Necesitas importar usuarios de forma masiva? Contacta al soporte técnico institucional.</p>
            </div>
            <span class="material-symbols-outlined absolute -bottom-4 -right-4 text-primary/10 text-9xl rotate-12 group-hover:rotate-0 transition-transform duration-500">support_agent</span>
        </div>
    </div>

    <!-- Form Container -->
    <div class="lg:col-span-8">
        <div class="bg-surface-container-lowest rounded-xl p-8 lg:p-12 shadow-[0_20px_40px_rgba(0,87,205,0.06)] border border-outline-variant/15">
            
            <form action="{{ route('usuarios.store') }}" method="POST" class="space-y-8">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Nombre Input -->
                    <div class="flex flex-col gap-2">
                        <label class="text-[10px] uppercase tracking-widest font-bold text-on-surface-variant ml-1" for="nombre">Nombre Completo</label>
                        <div class="relative">
                            <input class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 text-on-surface focus:ring-2 focus:ring-primary/20 transition-all placeholder:text-slate-400 outline-none" id="nombre" name="nombre" placeholder="Ej. Juan Pérez" required type="text"/>
                        </div>
                    </div>

                    <!-- Clave Institucional Input -->
                    <div class="flex flex-col gap-2">
                        <label class="text-[10px] uppercase tracking-widest font-bold text-on-surface-variant ml-1" for="clave_institucional">Clave Institucional</label>
                        <div class="relative">
                            <input class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 text-on-surface focus:ring-2 focus:ring-primary/20 transition-all placeholder:text-slate-400 outline-none" id="clave_institucional" name="clave_institucional" placeholder="ID-2024-000" required type="text"/>
                        </div>
                    </div>

                    <!-- Password Input -->
                    <div class="flex flex-col gap-2">
                        <label class="text-[10px] uppercase tracking-widest font-bold text-on-surface-variant ml-1" for="password">Contraseña</label>
                        <div class="relative">
                            <input class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 text-on-surface focus:ring-2 focus:ring-primary/20 transition-all placeholder:text-slate-400 outline-none" id="password" name="password" placeholder="••••••••" required type="password"/>
                        </div>
                    </div>

                    <!-- Rol Select -->
                    <div class="flex flex-col gap-2">
                        <label class="text-[10px] uppercase tracking-widest font-bold text-on-surface-variant ml-1" for="rol">Rol de Usuario</label>
                        <div class="relative">
                            <select class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 text-on-surface focus:ring-2 focus:ring-primary/20 transition-all appearance-none outline-none" id="rol" name="rol" required>
                                <option disabled selected value="">Seleccione un rol</option>
                                <option value="Alumno">Alumno</option>
                                <option value="Maestro">Maestro</option>
                            </select>
                            <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none">
                                <span class="material-symbols-outlined text-slate-400">expand_more</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="pt-6 flex items-center justify-end gap-4 border-t border-surface-container-high">
                    <button class="px-8 py-3 text-sm font-semibold text-secondary hover:text-primary transition-colors" type="reset">
                        Cancelar
                    </button>
                    <button class="px-10 py-3 signature-gradient text-white font-bold rounded-full shadow-lg hover:scale-[0.98] transition-all flex items-center gap-2" type="submit">
                        <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">person_add</span>
                        Crear Usuario
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection