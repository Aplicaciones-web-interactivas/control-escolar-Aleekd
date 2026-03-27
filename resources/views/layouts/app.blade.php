<!DOCTYPE html>
<html class="light" lang="es">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Control Escolar</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "on-secondary-fixed-variant": "#3f484f", "error": "#ba1a1a", "on-secondary-fixed": "#141d23",
                        "error-container": "#ffdad6", "inverse-surface": "#2e3132", "surface-bright": "#f8f9fa",
                        "on-primary-fixed": "#001946", "on-secondary-container": "#5b646b", "surface-variant": "#e1e3e4",
                        "on-secondary": "#ffffff", "on-primary-fixed-variant": "#00419e", "outline-variant": "#c2c6d8",
                        "on-tertiary-fixed": "#002110", "surface-container-low": "#f3f4f5", "on-background": "#191c1d",
                        "on-surface": "#191c1d", "primary-container": "#0d6efd", "tertiary-container": "#198754",
                        "surface-dim": "#d9dadb", "on-tertiary-container": "#ffffff", "surface-container-highest": "#e1e3e4",
                        "surface-container-high": "#e7e8e9", "surface-tint": "#0057ce", "on-primary": "#ffffff",
                        "outline": "#727787", "surface-container-lowest": "#ffffff", "tertiary-fixed": "#93f7ba",
                        "on-surface-variant": "#424655", "secondary-container": "#d8e1ea", "on-tertiary": "#ffffff",
                        "primary-fixed": "#dae2ff", "surface-container": "#edeeef", "surface": "#f8f9fa",
                        "primary-fixed-dim": "#b1c5ff", "tertiary": "#006c40", "on-error-container": "#93000a",
                        "background": "#f8f9fa", "on-error": "#ffffff", "on-primary-container": "#ffffff",
                        "inverse-primary": "#b1c5ff", "inverse-on-surface": "#f0f1f2", "secondary-fixed-dim": "#bfc8d0",
                        "secondary-fixed": "#dbe4ed", "secondary": "#575f67", "primary": "#0057cd",
                        "on-tertiary-fixed-variant": "#00522f", "tertiary-fixed-dim": "#77da9f"
                    },
                    fontFamily: {
                        "headline": ["Inter"], "body": ["Inter"], "label": ["Inter"]
                    },
                    borderRadius: {"DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px"},
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }
        body { font-family: 'Inter', sans-serif; }
        .signature-gradient {
            background: linear-gradient(135deg, #0057cd 0%, #0d6efd 100%);
        }
    </style>
</head>
<body class="bg-surface text-on-surface min-h-screen flex flex-col">

    <nav class="bg-white/80 dark:bg-slate-900/80 backdrop-blur-xl docked full-width top-0 sticky z-50 shadow-[0_8px_30px_rgb(0,0,0,0.04)] dark:shadow-none bg-surface-container-low">
        <div class="flex items-center justify-between w-full px-8 py-4 max-w-[1440px] mx-auto">
            <div class="text-xl font-black tracking-tighter text-blue-700 dark:text-blue-400">Control Escolar</div>
            
            <div class="hidden md:flex items-center gap-8 font-['Inter'] antialiased text-sm font-medium tracking-tight">
                
                @auth
                    @if(auth()->user()->rol === 'Admin')
                        <a class="{{ request()->is('usuarios') ? 'text-blue-700 font-bold border-b-2 border-blue-600 pb-1' : 'text-slate-500 hover:text-blue-600 transition-colors' }}" href="/usuarios">Usuarios</a>
                        <a class="{{ request()->is('materias') ? 'text-blue-700 font-bold border-b-2 border-blue-600 pb-1' : 'text-slate-500 hover:text-blue-600 transition-colors' }}" href="/materias">Materias</a>
                        <a class="{{ request()->is('horarios') ? 'text-blue-700 font-bold border-b-2 border-blue-600 pb-1' : 'text-slate-500 hover:text-blue-600 transition-colors' }}" href="/horarios">Horarios</a>
                        <a class="{{ request()->is('grupos') ? 'text-blue-700 font-bold border-b-2 border-blue-600 pb-1' : 'text-slate-500 hover:text-blue-600 transition-colors' }}" href="/grupos">Grupos</a>
                    
                    @elseif(auth()->user()->rol === 'Maestro')
                        <a class="{{ request()->is('calificaciones') ? 'text-blue-700 font-bold border-b-2 border-blue-600 pb-1' : 'text-slate-500 hover:text-blue-600 transition-colors' }}" href="/calificaciones">Calificaciones</a>
                        <a class="{{ request()->is('tareas') ? 'text-blue-700 font-bold border-b-2 border-blue-600 pb-1' : 'text-slate-500 hover:text-blue-600 transition-colors' }}" href="/tareas">Tareas</a>
                    
                    @elseif(auth()->user()->rol === 'Alumno')
                        <a class="{{ request()->is('inscripciones') ? 'text-blue-700 font-bold border-b-2 border-blue-600 pb-1' : 'text-slate-500 hover:text-blue-600 transition-colors' }}" href="/inscripciones">Inscripciones</a>
                        <a class="{{ request()->is('tareas') ? 'text-blue-700 font-bold border-b-2 border-blue-600 pb-1' : 'text-slate-500 hover:text-blue-600 transition-colors' }}" href="/tareas">Tareas</a>
                    @endif
                @endauth

            </div>

            <div class="flex items-center gap-4">
                @auth
                    <span class="text-sm font-bold text-slate-500">{{ auth()->user()->nombre }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="p-2 hover:bg-red-50 text-red-500 rounded-lg transition-all duration-200" title="Cerrar Sesión">
                            <span class="material-symbols-outlined">logout</span>
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Header dinámico (Cada página inyectará su propio título aquí si quiere, si no, usa el default) -->
    @yield('header')

    <!-- Main Content Area donde se inyectarán los formularios -->
    <main class="flex-grow max-w-[1440px] mx-auto px-8 py-12 w-full">
        
        <!-- Alertas de éxito de Laravel -->
        @if(session('mensaje'))
        <div class="mb-8 bg-tertiary-container border-none rounded-xl p-4 flex items-center gap-4 text-on-tertiary-container shadow-sm">
            <div class="bg-white/20 p-2 rounded-lg">
                <span class="material-symbols-outlined block" style="font-variation-settings: 'FILL' 1;">check_circle</span>
            </div>
            <div>
                <p class="font-bold text-sm">Operación Exitosa</p>
                <p class="text-sm opacity-90">{{ session('mensaje') }}</p>
            </div>
        </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="max-w-[1440px] mx-auto w-full px-8 py-12 border-t border-surface-container-high opacity-80 mt-auto">
        <div class="flex justify-between items-center pt-8">
            
            <div class="flex gap-6">
                <span class="text-xs font-medium cursor-pointer hover:text-primary">Privacidad</span>
                <span class="text-xs font-medium cursor-pointer hover:text-primary">Soporte</span>
            </div>
        </div>
    </footer>

</body>
</html>