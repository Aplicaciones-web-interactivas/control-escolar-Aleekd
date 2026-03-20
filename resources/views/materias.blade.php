@extends('layouts.app')

@section('header')
<header class="bg-slate-50 full-width relative">
    <div class="flex flex-col gap-2 w-full px-8 pt-12 pb-6 max-w-[1440px] mx-auto">
        <div class="flex items-center gap-3 text-blue-700 mb-2">
            <span class="material-symbols-outlined text-3xl">school</span>
            <span class="uppercase text-[10px] tracking-widest font-bold">Registro Académico</span>
        </div>
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <h1 class="text-4xl font-semibold tracking-tight font-headline text-on-surface">Nueva Materia</h1>
            <div class="flex gap-3">
                <button class="px-6 py-2.5 rounded-full bg-secondary-container text-on-secondary-container text-sm font-medium hover:underline decoration-blue-500/30 underline-offset-4 transition-all duration-150 active:scale-95">
                    Cancelar
                </button>
            </div>
        </div>
    </div>
</header>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
    <!-- Context Card (Bento Style) -->
    <div class="lg:col-span-4 space-y-6">
        <div class="bg-surface-container-lowest p-8 rounded-xl shadow-[0_20px_40px_rgba(0,87,205,0.06)] border border-outline-variant/10">
            <h3 class="text-lg font-semibold text-on-surface mb-4">Información del Programa</h3>
            <p class="text-on-surface-variant text-sm mb-6 leading-relaxed">
                El registro de materias permite estructurar el plan de estudios. Asegúrese de que la clave sea única para evitar duplicados en el historial académico.
            </p>
            <div class="flex flex-col gap-4">
                <div class="flex items-center gap-4 p-4 rounded-lg bg-surface-container-low">
                    <span class="material-symbols-outlined text-tertiary">check_circle</span>
                    <span class="text-sm font-medium">Validación automática de claves</span>
                </div>
                <div class="flex items-center gap-4 p-4 rounded-lg bg-surface-container-low">
                    <span class="material-symbols-outlined text-primary">info</span>
                    <span class="text-sm font-medium">Mínimo 5 caracteres para el nombre</span>
                </div>
            </div>
        </div>
        <!-- Secondary Visual Card -->
        <div class="relative overflow-hidden rounded-xl h-48 bg-primary-fixed">
            <div class="absolute inset-0 opacity-20">
                <img class="w-full h-full object-cover" alt="Abstract library architectural patterns in blue tones" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDIlX_IZihTIC8u3tEQ-Kr818c6vv-QzuZ_cl2n8VUzJeFcpuiIIRtGlRIlDWzxCoYrL9aLIhDWFkUd3uehy1_cw6N0YnzjPmZH9WYnTFwyIarBYnLDz-DkYYso87CkH_Q0Al_apMnKxVy1BOGkuMu1_jDbqKJmrHTL3DZHYsYF0QocJaosQnpJUhEiLr4ZqHSxQnyvPi5Ro46uCWjvQrFCxb0W4-ScjxFn2zutMCEjYjAE9NVPVgMFv3Xt-MU7Raq5H-UxIx6YUqk"/>
            </div>
            <div class="absolute inset-0 p-8 flex flex-col justify-end">
                <span class="text-primary font-bold tracking-widest text-[10px] uppercase">Plan Institucional 2024</span>
                <h4 class="text-xl font-bold text-on-primary-fixed mt-1">Excelencia Educativa</h4>
            </div>
        </div>
    </div>

    <!-- Form Container -->
    <div class="lg:col-span-8">
        <div class="bg-surface-container-lowest rounded-xl p-8 md:p-12 shadow-[0_20px_40px_rgba(0,87,205,0.06)] border border-outline-variant/10">
            
            <form action="{{ route('materias.store') }}" method="POST" class="space-y-8">
                @csrf
                
                <div class="space-y-6">
                    <!-- Field: Nombre -->
                    <div class="flex flex-col gap-2">
                        <label class="uppercase text-[10px] tracking-widest font-bold text-on-surface-variant px-1" for="nombre">
                            Nombre de la Materia
                        </label>
                        <div class="relative group">
                            <input class="w-full bg-surface-container-low border-none rounded-xl px-4 py-4 focus:ring-2 focus:ring-primary/20 focus:bg-white transition-all duration-200 text-on-surface placeholder:text-outline outline-none" id="nombre" name="nombre" placeholder="Ej. Cálculo Integral Avanzado" required type="text"/>
                            <div class="absolute right-4 top-1/2 -translate-y-1/2 text-outline-variant group-focus-within:text-primary transition-colors">
                                <span class="material-symbols-outlined">edit_note</span>
                            </div>
                        </div>
                        <p class="text-xs text-on-surface-variant/60 px-1">Use el nombre oficial registrado ante la secretaría académica.</p>
                    </div>

                    <!-- Field: Clave -->
                    <div class="flex flex-col gap-2">
                        <label class="uppercase text-[10px] tracking-widest font-bold text-on-surface-variant px-1" for="clave">
                            Clave Identificadora
                        </label>
                        <div class="relative group">
                            <input class="w-full bg-surface-container-low border-none rounded-xl px-4 py-4 focus:ring-2 focus:ring-primary/20 focus:bg-white transition-all duration-200 text-on-surface font-mono placeholder:text-outline outline-none" id="clave" name="clave" placeholder="MAT-102-B" required type="text"/>
                            <div class="absolute right-4 top-1/2 -translate-y-1/2 text-outline-variant group-focus-within:text-primary transition-colors">
                                <span class="material-symbols-outlined">fingerprint</span>
                            </div>
                        </div>
                        <p class="text-xs text-on-surface-variant/60 px-1">Código alfanumérico único para identificación interna.</p>
                    </div>
                </div>

                <!-- Submit Area -->
                <div class="pt-8 mt-8 border-t border-surface-container-high flex flex-col sm:flex-row items-center justify-between gap-6">
                    <div class="flex items-center gap-3 text-tertiary">
                        <span class="material-symbols-outlined text-xl" style="font-variation-settings: 'FILL' 1;">verified_user</span>
                        <span class="text-sm font-medium">Información protegida por el sistema</span>
                    </div>
                    <button class="w-full sm:w-auto signature-gradient text-white px-10 py-4 rounded-full font-bold shadow-lg hover:scale-[1.02] active:scale-95 transition-all duration-150 flex items-center justify-center gap-2" type="submit">
                        <span class="material-symbols-outlined">save</span>
                        Crear Materia
                    </button>
                </div>
            </form>

        </div>

        <!-- Footer Context -->
        <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="p-6 rounded-xl bg-surface-container-low border border-outline-variant/5">
                <span class="material-symbols-outlined text-primary mb-3">history</span>
                <h5 class="font-bold text-sm mb-1">Recientes</h5>
                <p class="text-xs text-on-surface-variant">Últimas 5 materias creadas aparecen en el panel general.</p>
            </div>
            <div class="p-6 rounded-xl bg-surface-container-low border border-outline-variant/5">
                <span class="material-symbols-outlined text-tertiary mb-3">auto_awesome</span>
                <h5 class="font-bold text-sm mb-1">Asignación</h5>
                <p class="text-xs text-on-surface-variant">Podrá asignar maestros inmediatamente después.</p>
            </div>
            <div class="p-6 rounded-xl bg-surface-container-low border border-outline-variant/5">
                <span class="material-symbols-outlined text-secondary mb-3">visibility</span>
                <h5 class="font-bold text-sm mb-1">Previsualizar</h5>
                <p class="text-xs text-on-surface-variant">Vea cómo aparecerá en el portal del estudiante.</p>
            </div>
        </div>
    </div>
</div>
@endsection