<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ ($isReset ?? false) ? 'Restablecer Contraseña' : 'Activar Cuenta' }} | Estación Ambiental UCSC</title>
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
<body class="flex items-center justify-center p-3 sm:p-6 font-sans text-slate-800">

    <main class="w-full min-w-0 max-w-[440px] bg-white rounded-xl shadow-[0_10px_35px_rgba(0,0,0,0.08)] border border-slate-100 p-5 sm:p-10">
        
        <div class="text-center mb-6">
            <span class="text-3xl font-black tracking-tight text-[#D31021]">UCSC</span>
            <h1 class="text-lg font-bold text-slate-800 mt-2">
                {{ ($isReset ?? false) ? 'Restablecer Contraseña' : 'Activación de Responsable' }}
            </h1>
            <p class="break-words text-sm text-slate-600 mt-1">
                Hola <strong>{{ $user->name }}</strong> ({{ $user->email }}),
                {{ ($isReset ?? false) 
                    ? 'define una nueva contraseña para volver a acceder al panel de monitoreo.' 
                    : 'define tu contraseña para acceder al panel de monitoreo.' }}
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs">
                @foreach ($errors->all() as $error)
                    <p>• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('invitation.complete', $token) }}" class="space-y-4">
            @csrf

            <div>
                <label for="password" class="block text-sm font-semibold text-slate-600 mb-1">Nueva Contraseña</label>
                <input type="password" 
                       id="password" name="password" autocomplete="new-password"
                       placeholder="Mínimo 8 caracteres" 
                       required 
                       autofocus
                       class="w-full px-4 py-3 rounded-lg bg-[#eef4ff] border border-slate-300 text-base focus:outline-none focus:ring-2 focus:ring-[#D31021]">
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-slate-600 mb-1">Confirmar Contraseña</label>
                <input type="password" 
                       id="password_confirmation" name="password_confirmation" autocomplete="new-password"
                       placeholder="Repite la contraseña" 
                       required
                       class="w-full px-4 py-3 rounded-lg bg-[#eef4ff] border border-slate-300 text-base focus:outline-none focus:ring-2 focus:ring-[#D31021]">
            </div>

            <button type="submit" 
                    class="w-full py-3 px-4 rounded-lg bg-[#D31021] hover:bg-[#b50d1c] text-white font-semibold text-sm transition cursor-pointer">
                {{ ($isReset ?? false) ? 'Actualizar contraseña e ingresar' : 'Guardar contraseña e ingresar' }}
            </button>
        </form>
    </main>

</body>
</html>