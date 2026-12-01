<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Responsables | Estación Ambiental UCSC</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            min-height: 100vh;
            min-height: 100svh;
            background-color: #f4f6f9;
            background-image: radial-gradient(circle at 20% 20%, rgba(211, 16, 33, 0.04) 0%, transparent 45%),
                              radial-gradient(circle at 80% 80%, rgba(15, 23, 42, 0.05) 0%, transparent 45%);
        }
    </style>
</head>
<body class="flex items-center justify-center p-3 sm:p-6 font-sans antialiased text-slate-800">

    <!-- Tarjeta Principal estilo Portal UCSC -->
    <main class="w-full min-w-0 max-w-[440px] bg-white rounded-xl shadow-[0_10px_35px_rgba(0,0,0,0.08)] border border-slate-100 p-5 sm:p-10">
        
        <!-- Encabezado con Logo UCSC -->
        <div class="flex flex-col items-center justify-center mb-7">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo-ucsc.png') }}" 
                     alt="Escudo UCSC" 
                     class="h-12 w-auto object-contain"
                     onerror="this.style.display='none'">
                <span class="text-4xl font-black tracking-tight text-[#D31021]">UCSC</span>
            </div>
            <p class="text-center text-xs font-semibold uppercase tracking-wide text-slate-600 mt-2">
                Estación de Monitoreo Ambiental
            </p>
        </div>

        <!-- Mensajes de Error -->
        @if ($errors->any())
            <div class="mb-5 p-3.5 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Mensajes de Estado -->
        @if (session('status'))
            <div class="mb-5 p-3.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">
                {{ session('status') }}
            </div>
        @endif

        <!-- Formulario de Acceso para Responsables -->
        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <!-- Campo Correo Institucional -->
            <div>
                <input type="email" 
                       name="email" autocomplete="username" aria-label="Correo institucional"
                       value="{{ old('email') }}"
                       placeholder="Correo institucional (@it.ucsc.cl / @ucsc.cl)" 
                       required 
                       autofocus
                       class="w-full px-4 py-3 rounded-lg bg-[#eef4ff] border border-slate-300 text-slate-800 placeholder-slate-500 text-base focus:outline-none focus:ring-2 focus:ring-[#D31021] focus:border-transparent transition">
            </div>

            <!-- Campo Contraseña + Olvidé mi contraseña -->
            <div>
                <input type="password" 
                       name="password" autocomplete="current-password" aria-label="Contraseña"
                       placeholder="••••••••" 
                       required
                       class="w-full px-4 py-3 rounded-lg bg-[#eef4ff] border border-slate-300 text-slate-800 placeholder-slate-500 text-base focus:outline-none focus:ring-2 focus:ring-[#D31021] focus:border-transparent transition">
                
                <div class="flex justify-end mt-2">
                    <a href="{{ route('password.request') }}" 
                       class="text-xs font-semibold text-slate-500 hover:text-[#D31021] transition">
                        ¿Olvidaste tu contraseña?
                    </a>
                </div>
            </div>

            <!-- Botón Principal Rojo UCSC -->
            <button type="submit" 
                    class="w-full py-3 px-4 rounded-lg bg-[#D31021] hover:bg-[#b50d1c] text-white font-semibold text-base shadow-sm transition cursor-pointer">
                Acceder
            </button>
        </form>

        <!-- Divisor -->
        <div class="relative my-6">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-slate-200"></div>
            </div>
            <div class="relative flex justify-center text-xs uppercase">
                <span class="bg-white px-3 text-slate-400">Acceso Público</span>
            </div>
        </div>

        <!-- Botón Secundario Gris para ver la Estación Meteorológica -->
        <a href="{{ route('station.public') }}" 
           class="w-full py-3 px-4 rounded-lg bg-[#cbd2d9] hover:bg-[#b8c1ca] text-slate-800 font-medium text-sm flex items-center justify-center gap-2 transition">
            <svg class="w-4 h-4 text-slate-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"/>
            </svg>
            <span>Ver Estación Meteorológica en Vivo</span>
        </a>

    </main>

</body>
</html>