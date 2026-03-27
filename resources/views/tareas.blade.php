<!DOCTYPE html>
<html class="light" lang="es">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Gestión de Tareas</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" />
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }

        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
    <script id="tailwind-config">
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        "primary": "#0057cd",
                        "primary-container": "#0d6efd",
                        "surface-container-lowest": "#ffffff",
                        "surface-container-low": "#f3f4f5",
                        "on-surface": "#191c1d",
                        "on-surface-variant": "#424655",
                        "outline-variant": "#c2c6d8",
                        "error-container": "#ffdad6",
                        "on-error-container": "#93000a",
                        "surface": "#f8f9fa"
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-surface text-on-surface antialiased min-h-screen">

    <nav
        class="sticky top-0 z-50 w-full bg-white/80 backdrop-blur-xl shadow-sm shadow-blue-500/5 transition-all duration-200">
        <div class="flex justify-between items-center px-6 py-3 max-w-7xl mx-auto">
            <div class="flex items-center gap-8">
                <span
                    class="text-xl font-bold bg-gradient-to-br from-blue-700 to-blue-500 bg-clip-text text-transparent tracking-tight">Control
                    Escolar</span>

                <div class="hidden md:flex gap-6 text-sm font-medium">
                    @if (auth()->user()->rol === 'Maestro')
                        <a class="text-slate-600 hover:text-blue-600 transition-colors"
                            href="/calificaciones">Calificaciones</a>
                        <a class="text-blue-700 font-semibold border-b-2 border-blue-600" href="/tareas">Gestión de
                            Tareas</a>
                    @elseif(auth()->user()->rol === 'Alumno')
                        <a class="text-slate-600 hover:text-blue-600 transition-colors"
                            href="/inscripciones">Inscripciones</a>
                        <a class="text-blue-700 font-semibold border-b-2 border-blue-600" href="/tareas">Gestión de
                            Tareas</a>
                    @endif
                </div>

            </div>
            <div class="flex items-center gap-4">
                <span class="text-sm font-bold text-slate-500">{{ auth()->user()->nombre }}
                    ({{ auth()->user()->rol }})</span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="p-2 hover:bg-red-50 text-red-500 rounded-lg transition-all duration-200"
                        title="Cerrar Sesión">
                        <span class="material-symbols-outlined">logout</span>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-10">
        <header class="mb-12">
            <h1 class="text-4xl font-extrabold tracking-tight text-on-surface mb-2">Gestión de Tareas</h1>
            <p class="text-on-surface-variant">Centro administrativo de seguimiento y asignación académica.</p>
        </header>

        @if (session('mensaje'))
            <div
                class="mb-8 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl flex items-center gap-2">
                <span class="material-symbols-outlined">check_circle</span>
                <span class="font-bold text-sm">{{ session('mensaje') }}</span>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-12 gap-8">

            @if (auth()->user()->rol === 'Maestro')

                <div class="md:col-span-12 lg:col-span-5 flex flex-col gap-8">
                    <section
                        class="bg-surface-container-lowest rounded-xl p-8 shadow-sm border border-outline-variant/10">
                        <div class="flex items-center gap-3 mb-6">
                            <span class="material-symbols-outlined text-primary">add_task</span>
                            <h2 class="text-xl font-bold tracking-tight">Asignar Nueva Tarea</h2>
                        </div>
                        <form action="{{ route('tareas.store') }}" class="space-y-5" method="POST">
                            @csrf
                            <div>
                                <label
                                    class="block text-xs font-bold tracking-wider text-on-surface-variant uppercase mb-2">ID
                                    del Grupo</label>
                                <input name="grupo_id"
                                    class="w-full bg-surface-container-low border-0 rounded-xl focus:ring-2 focus:ring-primary/20 text-on-surface py-3 px-4 transition-all"
                                    placeholder="Ej: 1" type="number" required />
                            </div>
                            <div>
                                <label
                                    class="block text-xs font-bold tracking-wider text-on-surface-variant uppercase mb-2">Título
                                    de la Tarea</label>
                                <input name="titulo"
                                    class="w-full bg-surface-container-low border-0 rounded-xl focus:ring-2 focus:ring-primary/20 text-on-surface py-3 px-4 transition-all"
                                    placeholder="Ej: Implementación de Patrones" type="text" required />
                            </div>
                            <div>
                                <label
                                    class="block text-xs font-bold tracking-wider text-on-surface-variant uppercase mb-2">Descripción
                                    Detallada</label>
                                <textarea name="descripcion"
                                    class="w-full bg-surface-container-low border-0 rounded-xl focus:ring-2 focus:ring-primary/20 text-on-surface py-3 px-4 transition-all resize-none"
                                    placeholder="Instrucciones para los alumnos..." rows="4" required></textarea>
                            </div>
                            <div>
                                <label
                                    class="block text-xs font-bold tracking-wider text-on-surface-variant uppercase mb-2">Fecha
                                    Límite de Entrega</label>
                                <input name="fecha_entrega"
                                    class="w-full bg-surface-container-low border-0 rounded-xl focus:ring-2 focus:ring-primary/20 text-on-surface py-3 px-4 transition-all"
                                    type="date" required />
                            </div>
                            <button
                                class="w-full py-4 px-6 bg-gradient-to-r from-primary to-primary-container text-white font-bold rounded-full shadow-lg shadow-primary/20 hover:scale-[1.02] active:scale-95 transition-all duration-200 flex items-center justify-center gap-2"
                                type="submit">
                                <span class="material-symbols-outlined">send</span> Asignar Tarea
                            </button>
                        </form>
                    </section>
                </div>

                <div class="md:col-span-12 lg:col-span-7">
                    <section
                        class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/10 overflow-hidden h-full">
                        <div class="p-8 border-b border-surface-container-low">
                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse">
                                    <thead>
                                        <tr class="bg-surface-container-low/50">
                                            <th class="px-8 py-4 text-xs font-bold uppercase text-on-surface-variant">
                                                Alumno</th>
                                            <th class="px-8 py-4 text-xs font-bold uppercase text-on-surface-variant">
                                                Tarea</th>
                                            <th
                                                class="px-8 py-4 text-xs font-bold uppercase text-on-surface-variant text-center">
                                                Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-surface-container-low">
                                        @forelse($entregas as $entrega)
                                            <tr class="hover:bg-surface-container-low/30 transition-colors">
                                                <td class="px-8 py-4">
                                                    <div class="flex items-center gap-3">
                                                        <div
                                                            class="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 text-xs font-bold">
                                                            {{ substr($entrega->user->nombre, 0, 1) }}
                                                        </div>
                                                        <span class="font-medium">{{ $entrega->user->nombre }}</span>
                                                    </div>
                                                </td>
                                                <td class="px-8 py-4 text-sm text-on-surface-variant">
                                                    {{ $entrega->tarea->titulo }}
                                                </td>
                                                <td class="px-8 py-4 text-center">
    <a href="{{ route('tareas.archivo', $entrega->id) }}" class="p-2 text-primary hover:bg-primary/10 rounded-lg inline-block" title="Descargar PDF">
        <span class="material-symbols-outlined">download</span>
    </a>
</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3"
                                                    class="px-8 py-12 text-center text-on-surface-variant">
                                                    <span class="material-symbols-outlined text-4xl mb-2">inbox</span>
                                                    <p>Aún no hay tareas entregadas para revisar.</p>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                    </section>
                </div>
            @elseif(auth()->user()->rol === 'Alumno')
                <div class="md:col-span-12">
                    <div class="flex items-center gap-3 mb-8">
                        <span class="material-symbols-outlined text-primary">school</span>
                        <h2 class="text-2xl font-bold tracking-tight">Mis Tareas Pendientes</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($tareas as $tarea)
                            <div
                                class="bg-surface-container-lowest rounded-xl p-6 border border-outline-variant/10 shadow-sm flex flex-col justify-between">
                                <div>
                                    <h3 class="font-bold text-lg text-on-surface">{{ $tarea->titulo }}</h3>
                                    <p class="text-sm text-on-surface-variant mb-4">{{ $tarea->descripcion }}</p>
                                    <div class="text-xs text-on-surface-variant font-medium mb-6">
                                        <span>Límite: {{ $tarea->fecha_entrega }}</span>
                                    </div>
                                </div>

                                <div class="pt-6 border-t border-surface-container-low">
                                    <form action="{{ route('tareas.subir') }}" enctype="multipart/form-data"
                                        method="POST" class="space-y-3">
                                        @csrf
                                        <input type="hidden" name="tarea_id" value="{{ $tarea->id }}">
                                        <input accept=".pdf" name="archivo" type="file" class="w-full text-xs"
                                            required />
                                        <button
                                            class="w-full py-2.5 bg-primary text-white text-sm font-bold rounded-lg"
                                            type="submit">
                                            Subir Entrega PDF
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </main>
</body>

</html>
