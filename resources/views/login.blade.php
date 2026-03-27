<!DOCTYPE html>
<html class="light" lang="es">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Login | Control Escolar</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            colors: {
              "surface-container-lowest": "#ffffff",
              "surface-container-low": "#f3f4f5",
              "primary": "#0057cd",
              "on-surface": "#191c1d",
              "on-surface-variant": "#424655",
              "outline": "#727787",
              "outline-variant": "#c2c6d8",
              "primary-fixed": "#dae2ff",
              "surface": "#f8f9fa",
            },
            fontFamily: {
              "body": ["Inter"],
            },
          },
        },
      }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        body {
            font-family: 'Inter', sans-serif;
        }
        .signature-gradient {
            background: linear-gradient(135deg, #0057cd 0%, #0d6efd 100%);
        }
    </style>
</head>
<body class="bg-surface text-on-surface min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-[440px]">
        
        <div class="bg-surface-container-lowest shadow-[0_20px_40px_rgba(0,87,205,0.06)] rounded-[2rem] overflow-hidden">
            
            <div class="pt-12 pb-8 px-10 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-primary-fixed mb-6">
                    <span class="material-symbols-outlined text-primary text-3xl">school</span>
                </div>
                <h1 class="text-2xl font-extrabold tracking-tight text-on-surface mb-2">Control Escolar</h1>
                <p class="text-on-surface-variant font-medium text-sm tracking-wide">Iniciar Sesión</p>
            </div>

            <form action="{{ route('login.post') }}" class="px-10 pb-12 space-y-6" method="POST">
                @csrf

                @error('clave_institucional')
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl text-xs font-semibold">
                        {{ $message }}
                    </div>
                @enderror

                <div class="space-y-2">
                    <label class="block text-[0.75rem] font-semibold uppercase tracking-[0.05rem] text-on-surface-variant ml-1" for="clave_institucional">
                        Clave Institucional
                    </label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="material-symbols-outlined text-outline text-[20px]">badge</span>
                        </div>
                        <input class="block w-full pl-12 pr-4 py-4 bg-surface-container-low border-none rounded-xl text-on-surface placeholder:text-outline/50 focus:ring-2 focus:ring-primary/20 focus:bg-surface-container-lowest transition-all duration-200" 
                               id="clave_institucional" 
                               name="clave_institucional" 
                               value="{{ old('clave_institucional') }}"
                               placeholder="Ej. AL-2023-001" 
                               required type="text"/>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="block text-[0.75rem] font-semibold uppercase tracking-[0.05rem] text-on-surface-variant ml-1" for="password">
                        Contraseña
                    </label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="material-symbols-outlined text-outline text-[20px]">lock</span>
                        </div>
                        <input class="block w-full pl-12 pr-4 py-4 bg-surface-container-low border-none rounded-xl text-on-surface placeholder:text-outline/50 focus:ring-2 focus:ring-primary/20 focus:bg-surface-container-lowest transition-all duration-200" 
                               id="password" 
                               name="password" 
                               placeholder="••••••••" 
                               required type="password"/>
                    </div>
                </div>

                <div class="pt-2">
                    <button class="signature-gradient w-full py-4 px-6 rounded-full text-white font-bold text-sm tracking-wide shadow-lg shadow-primary/20 active:scale-[0.98] transition-all duration-200 flex items-center justify-center gap-2" type="submit">
                        Ingresar al Portal
                        <span class="material-symbols-outlined text-[18px]">login</span>
                    </button>
                </div>

            </form>
        </div>

        <div class="mt-8 flex justify-center items-center gap-4 opacity-40">
            <div class="h-[1px] w-12 bg-outline-variant"></div>
            <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-on-surface-variant">Control Escolar </span>
            <div class="h-[1px] w-12 bg-outline-variant"></div>
        </div>

    </div>

    <div class="fixed top-0 right-0 -z-10 w-1/3 h-full opacity-5 pointer-events-none">
        <img alt="" class="w-full h-full object-cover" src="https://images.unsplash.com/photo-1541339907198-e08756dedf3f?q=80&w=1000&auto=format&fit=crop"/>
    </div>
</body>
</html>