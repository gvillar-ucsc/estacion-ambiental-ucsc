<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Responsables | Estación Ambiental IT UCSC</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .responsibles-table td, .responsibles-table th { overflow-wrap: anywhere; }
        @media (max-width: 767px) {
            .responsibles-table, .responsibles-table tbody { display: block; width: 100%; }
            .responsibles-table thead {
                position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px;
                overflow: hidden; clip-path: inset(50%); white-space: nowrap;
            }
            .responsibles-table tbody tr { display: grid; gap: .75rem; padding: 1rem; }
            .responsibles-table td { padding: 0; text-align: left; min-width: 0; }
            .responsibles-table .responsible-actions { display: flex; flex-wrap: wrap; align-items: center; gap: .5rem 1rem; }
            .responsibles-table .responsible-actions:empty { display: none; }
            .responsibles-table .responsible-actions button { min-height: 2.75rem; text-align: left; }
        }
    </style>
</head>
<body class="min-h-screen bg-[#f4f6f9] font-sans text-slate-800">

    <!-- Barra Superior Institucional -->
    <nav class="bg-[#e30613] text-white shadow-sm">
        <div class="max-w-5xl mx-auto px-4 py-3.5 flex flex-wrap items-center justify-between gap-3">
            <div class="flex min-w-0 items-center gap-3">
                <span class="bg-white text-[#e30613] font-black px-2.5 py-0.5 rounded text-sm shrink-0">IT UCSC</span>
                <span class="font-semibold text-sm sm:text-base tracking-wide">PANEL DE CONTROL Y NOTIFICACIONES</span>
            </div>
            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm">
                <a href="{{ route('station.public') }}" class="underline hover:text-red-100 text-xs sm:text-sm">
                    Ver Estación Pública
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="bg-red-900/40 hover:bg-red-900/60 min-h-11 px-3 py-1.5 rounded text-xs font-medium cursor-pointer">
                        Cerrar Sesión
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-3 sm:px-4 py-5 sm:py-8 space-y-4 sm:space-y-6">

        <!-- Alertas de estado -->
        @if (session('status'))
            <div class="p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="p-4 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Bloque 1: Autorizar nuevo responsable (Solo correo) -->
        <section class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 sm:p-6">
            <h2 class="text-base font-bold text-slate-800 mb-1">Autorizar Correo Responsable</h2>
            <p class="text-xs text-slate-500 mb-4">
                Se enviará un correo automático con un enlace único para crear su contraseña. Si el correo estuvo dado de baja anteriormente, se reactivará.
            </p>

            <form method="POST" action="{{ route('responsibles.invite') }}" class="flex flex-col sm:flex-row gap-3">
                @csrf
                <input type="email" 
                       name="email" 
                       value="{{ old('email') }}"
                       placeholder="correo@it.ucsc.cl" 
                       required
                       class="min-w-0 flex-1 px-3.5 py-2.5 rounded-lg bg-[#eef4ff] border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#e30613]">
                
                <button type="submit" 
                        class="py-2.5 px-6 rounded-lg bg-[#e30613] hover:bg-[#c40510] text-white font-semibold text-sm transition cursor-pointer whitespace-nowrap">
                    Dar permiso y enviar correo
                </button>
            </form>
        </section>

        <!-- Bloque 2: Lista de Responsables con Buscador y Paginación -->
        <section class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-4 sm:p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-bold text-slate-800">Correos Registrados ({{ $users->total() }})</h2>
                    <p class="text-xs text-slate-500">
                        Define quiénes reciben correos automáticos cuando el ESP32 o algún sensor deje de responder.
                    </p>
                </div>

                <!-- Buscador por correo -->
                <form method="GET" action="{{ route('dashboard') }}" class="flex w-full sm:w-auto flex-wrap items-center gap-2">
                    <input type="text"
                           name="search"
                           value="{{ $search ?? '' }}"
                           placeholder="Buscar correo..."
                           class="min-w-0 flex-1 min-h-11 px-3 py-1.5 rounded-lg border border-slate-300 text-xs focus:outline-none focus:ring-2 focus:ring-[#e30613]">
                    <button type="submit"
                            class="min-h-11 px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-white text-xs font-medium cursor-pointer">
                        Buscar
                    </button>
                    @if (!empty($search))
                        <a href="{{ route('dashboard') }}" class="text-xs text-slate-500 hover:text-slate-800 underline">
                            Limpiar
                        </a>
                    @endif
                </form>
            </div>

            <div>
                <table role="table" aria-label="Correos responsables" class="responsibles-table w-full text-left text-sm">
                    <thead role="rowgroup" class="bg-slate-50 text-slate-500 text-xs uppercase border-b border-slate-200">
                        <tr role="row">
                            <th scope="col" role="columnheader" class="px-6 py-3">Correo Electrónico</th>
                            <th scope="col" role="columnheader" class="px-6 py-3">Estado</th>
                            <th scope="col" role="columnheader" class="px-6 py-3">Notificar caídas</th>
                            <th scope="col" role="columnheader" class="px-6 py-3 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody role="rowgroup" class="divide-y divide-slate-100">
                        @forelse ($users as $responsible)
                            <tr role="row" class="{{ !$responsible->is_active ? 'bg-slate-50/70 opacity-60' : '' }}">
                                <!-- Columna 1: Correo -->
                                <td role="cell" class="px-6 py-4">
                                    <div class="font-semibold text-slate-800">{{ $responsible->email }}</div>
                                    @if ($responsible->id === auth()->id())
                                        <span class="text-[11px] text-[#e30613] font-medium">Tu sesión actual</span>
                                    @endif
                                </td>

                                <!-- Columna 2: Estado -->
                                <td role="cell" class="px-6 py-4">
                                    <span aria-hidden="true" class="block md:hidden mb-1 text-xs font-semibold text-slate-600">Estado</span>
                                    @if (!$responsible->is_active)
                                        <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-slate-200 text-slate-700">
                                            Baja ({{ $responsible->disabled_at?->format('d/m/Y') }})
                                        </span>
                                    @elseif ($responsible->invitation_token)
                                        <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                                            Pendiente de registro
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                                            Activo
                                        </span>
                                    @endif
                                </td>

                                <!-- Columna 3: Notificar caídas -->
                                <td role="cell" class="px-6 py-4">
                                    <span aria-hidden="true" class="block md:hidden mb-1 text-xs font-semibold text-slate-600">Notificar caídas</span>
                                    @if ($responsible->id === auth()->id())
                                        <form method="POST" action="{{ route('responsibles.toggle-alerts', $responsible) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="min-h-10 px-3 py-1 rounded-full text-xs font-medium cursor-pointer {{ $responsible->receive_alerts ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-slate-200 text-slate-700 hover:bg-slate-300' }}">
                                                {{ $responsible->receive_alerts ? 'Recibiendo alertas (Desactivar)' : 'Alertas pausadas (Activar)' }}
                                            </button>
                                        </form>
                                    @else
                                        @if ($responsible->receive_alerts)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700">
                                                Activas
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600">
                                                Desactivadas
                                            </span>
                                        @endif
                                    @endif
                                </td>

                                <!-- Columna 4: Acciones -->
                                <td role="cell" class="px-6 py-4 text-right md:space-x-3 responsible-actions">
                                    @if ($responsible->is_active && $responsible->invitation_token)
                                        <form method="POST" action="{{ route('responsibles.resend', $responsible) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="text-xs text-[#e30613] hover:underline font-medium cursor-pointer">
                                                Reenviar correo
                                            </button>
                                        </form>

                                        @if ((int) $responsible->invited_by === (int) auth()->id())
                                            <form method="POST"
                                                action="{{ route('responsibles.cancel-invite', $responsible) }}"
                                                class="inline"
                                                onsubmit="return confirm('¿Eliminar la invitación pendiente para {{ $responsible->email }}? El enlace enviado quedará invalidado.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs text-slate-500 hover:text-red-700 hover:underline font-medium cursor-pointer">
                                                    Eliminar invitación
                                                </button>
                                            </form>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr role="row">
                                <td role="cell" colspan="4" class="px-6 py-8 text-center text-xs text-slate-500">
                                    No se encontraron correos que coincidan con "{{ $search }}".
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Controles de Paginación -->
            @if ($users->hasPages())
                <div class="px-4 sm:px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $users->links() }}
                </div>
            @endif
        </section>

        <!-- Bloque 3: Fin de Práctica (Auto-deshabilitación) -->
        <section class="bg-white rounded-xl shadow-sm border border-red-200 p-4 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h3 class="text-sm font-bold text-red-700">Deshabilitar mi cuenta</h3>
                <p class="text-xs text-slate-600 mt-0.5">
                    Desactiva tu acceso al panel y detiene el envío de alertas a tu correo. Tu registro histórico permanecerá en la base de datos.
                </p>
            </div>
            <form method="POST" action="{{ route('responsibles.deactivate-self') }}" 
                  onsubmit="return confirm('¿Seguro que deseas dar de baja tu cuenta? Ya no podrás volver a iniciar sesión.');">
                @csrf
                @method('PATCH')
                <button type="submit" 
                        class="w-full sm:w-auto min-h-11 px-4 py-2.5 rounded-lg border border-red-600 text-red-600 hover:bg-red-600 hover:text-white text-xs font-semibold transition cursor-pointer">
                    Dar de baja mi cuenta
                </button>
            </form>
        </section>

    </main>
<script>
    window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
            window.location.reload();
        }
    });
</script>
</body>
</html>