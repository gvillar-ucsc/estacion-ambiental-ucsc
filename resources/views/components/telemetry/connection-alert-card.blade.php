<div id="connection-alert-card" class="telemetry-card w-full max-w-7xl bg-white border border-slate-200 rounded-2xl p-4 md:p-6 shadow-[0_8px_30px_rgba(15,23,42,0.06)] flex flex-col justify-between relative overflow-hidden box-border text-left">
    
    <!-- FONDO SUTIL INSTITUCIONAL -->
    <div id="ambient-glow-alert" class="absolute -top-32 -right-32 w-96 h-96 bg-slate-200/40 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute inset-0 bg-[radial-gradient(#cbd5e1_1px,transparent_1px)] [background-size:24px_24px] opacity-30 pointer-events-none"></div>

    <!-- 1. ZONA SUPERIOR -->
    <div class="telemetry-card-header flex justify-between items-center z-10 border-b border-slate-100 pb-3 shrink-0">
        <div class="flex items-center gap-2.5">
            <span class="w-3.5 h-3.5 shrink-0 rounded-full inline-block bg-amber-500"></span>
            <h2 class="text-slate-800 text-xl md:text-3xl font-bold tracking-tight"
                x-text="esp32Online ? 'Calibración de Instrumentos' : 'Sincronización de Estación Ambiental'">
            </h2>
        </div>

        <div class="text-xs md:text-sm font-mono px-3.5 py-1.5 rounded-full border font-medium tracking-wide shrink-0"
             :class="esp32Online 
                ? 'text-amber-800 bg-amber-50 border-amber-200' 
                : 'text-slate-600 bg-slate-100 border-slate-200'"
             x-text="esp32Online ? 'MODO CALIBRACIÓN · SENSORES' : 'ACTUALIZANDO TELEMETRÍA'">
        </div>
    </div>

    <!-- 2. ZONA CENTRAL -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-3 sm:gap-6 items-center z-10 py-2">
        
        <!-- COLUMNA IZQUIERDA -->
        <div class="md:col-span-7 flex flex-col justify-center text-left space-y-4">
            <div class="space-y-1.5">
                <span class="text-sm md:text-base font-bold uppercase tracking-widest text-[#e30613]">
                    Instituto Tecnológico · UCSC
                </span>
                <h3 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight"
                    x-text="esp32Online 
                        ? 'Ajuste y estabilización de sensores en curso' 
                        : 'Estableciendo enlace con módulo de medición'">
                </h3>
            </div>

            <div class="text-slate-600 text-sm md:text-lg leading-relaxed bg-slate-50/90 border border-slate-200/80 p-5 rounded-xl space-y-3">
                <p x-text="esp32Online 
                    ? 'Los módulos ambientales (temperatura, humedad, índice térmico y calidad del aire) se encuentran en ventana de calibración para asegurar la precisión de los registros.' 
                    : 'La estación ubicada en el hall central se encuentra en ciclo de sincronización de datos con el servidor institucional.'">
                </p>

                <div class="text-xs md:text-base text-slate-500 border-t border-slate-200/80 pt-3 flex items-center gap-2.5">
                    <span class="w-2 h-2 rounded-full bg-slate-400 shrink-0"></span>
                    <span x-text="esp32Online 
                        ? 'Las mediciones en tiempo real se reanudarán automáticamente al finalizar el ajuste.' 
                        : 'La visualización de indicadores ambientales volverá en breve sin requerir intervención.'">
                    </span>
                </div>
            </div>
        </div>

        <!-- COLUMNA DERECHA -->
        <div class="md:col-span-5 min-h-[11rem] sm:min-h-[15rem] bg-gradient-to-br from-slate-50 to-slate-100/70 border border-slate-200/80 rounded-2xl p-3 sm:p-6 flex flex-col items-center justify-center relative overflow-hidden">
            
            <div class="absolute w-60 h-60 border border-slate-300/60 rounded-full pointer-events-none"></div>
            <div class="absolute w-44 h-44 border border-dashed border-slate-300 rounded-full animate-[spin_28s_linear_infinite] pointer-events-none"></div>

            <div class="relative w-full h-full flex flex-col items-center justify-center z-10 text-center">
                <div id="alert-core" 
                     class="w-24 h-24 rounded-2xl bg-white border border-slate-200 shadow-sm flex flex-col items-center justify-center mb-4 transition-all duration-500">
                    <svg class="w-10 h-10 text-slate-700" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.348 14.651a3.75 3.75 0 010-5.303m5.304 0a3.75 3.75 0 010 5.303m-7.425 2.122a6.75 6.75 0 010-9.546m9.546 0a6.75 6.75 0 010 9.546M5.106 18.894c-3.808-3.808-3.808-9.98 0-13.789m13.788 0c3.808 3.808 3.808 9.981 0 13.79M12 12h.008v.007H12V12zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                    </svg>
                </div>

                <div class="inline-flex items-center gap-2.5 bg-white border border-slate-200 px-5 py-2 rounded-full shadow-xs">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500 animate-pulse"></span>
                    <span class="text-xs md:text-base font-semibold text-slate-700 tracking-wide"
                          x-text="esp32Online ? 'Verificando estabilidad de lectura...' : 'Esperando próximo paquete de datos...'">
                    </span>
                </div>
            </div>
        </div>

    </div>

    <!-- 3. ZONA INFERIOR -->
    <div class="telemetry-card-footer flex items-center justify-between bg-slate-50 border border-slate-200/80 rounded-xl px-4 py-3 z-10 shrink-0 gap-3">
        <span class="text-slate-600 text-sm md:text-base font-medium"
              x-text="esp32Online 
                ? 'Estación de Monitoreo Ambiental · Instituto Tecnológico UCSC' 
                : 'Monitoreo Ambiental Continuo · Instituto Tecnológico UCSC'">
        </span>
        <span class="text-xs font-mono text-slate-600 bg-white border border-slate-200 px-3 py-1 rounded font-semibold shrink-0"
              x-text="esp32Online ? 'NODO: EN LÍNEA' : 'NODO: EN ESPERA'">
        </span>
    </div>

</div>

<script>
    if (typeof anime !== 'undefined') {
        anime({ targets: '#connection-alert-card', opacity: [0, 1], translateY: [6, 0], duration: 500, easing: 'easeOutQuad' });
        anime({ targets: '#alert-core', scale: [1, 1.03, 1], duration: 3600, easing: 'easeInOutSine', loop: true });
    }
</script>