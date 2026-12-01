<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Contraseña | Estación Ambiental UCSC</title>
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

    <main class="w-full min-w-0 max-w-[440px] bg-white rounded-xl shadow-[0_10px_35px_rgba(0,0,0,0.08)] border border-slate-100 p-5 sm:p-10">
        
        <div class="flex flex-col items-center justify-center mb-6">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo-ucsc.png') }}" 
                     alt="Escudo UCSC" 
                     class="h-12 w-auto object-contain"
                     onerror="this.style.display='none'">
                <span class="text-4xl font-black tracking-tight text-[#D31021]">UCSC</span>
            </div>
            <p class="text-center text-xs font-semibold uppercase tracking-wide text-slate-600 mt-2">
                Recuperación de Acceso
            </p>
        </div>

        <p class="text-sm text-slate-600 mb-5 leading-relaxed">
            Ingresa tu correo institucional registrado y te enviaremos un enlace único (válido por 1 hora) para crear una nueva contraseña.
        </p>

        @if ($errors->any())
            <div class="mb-4 p-3.5 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if (session('status'))
            <div class="mb-4 p-3.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf

            <div>
                <input type="email"
                       name="email" autocomplete="username" aria-label="Correo institucional"
                       value="{{ old('email') }}"
                       placeholder="Correo institucional (@it.ucsc.cl / @ucsc.cl)"
                       required
                       autofocus
                       class="w-full px-4 py-3 rounded-lg bg-[#eef4ff] border border-slate-300 text-slate-800 placeholder-slate-500 text-base focus:outline-none focus:ring-2 focus:ring-[#D31021] focus:border-transparent transition">
            </div>

            <button type="submit"
                    class="w-full py-3 px-4 rounded-lg bg-[#D31021] hover:bg-[#b50d1c] text-white font-semibold text-base shadow-sm transition cursor-pointer">
                Enviar enlace de recuperación
            </button>
        </form>

        <div class="mt-6 pt-4 border-t border-slate-100 text-center">
            <a href="{{ route('login') }}" class="text-xs font-semibold text-slate-500 hover:text-[#D31021] transition">
                ← Volver al inicio de sesión
            </a>
        </div>
    </main>

</body>
</html>