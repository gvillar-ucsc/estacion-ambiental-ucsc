<div id="thom-card"
     x-data="{
        get thomVal() {
            return Number(metrics.thom.value) || 0;
        },
        get isDangerous() {
            if (!metrics.thom.active) return false;
            return this.thomVal >= 27.0;
        },
        get needleAngle() {
            if (!metrics.thom.active) return -90;
            const clamped = Math.min(Math.max(this.thomVal, 14), 32);
            return -90 + ((clamped - 14) / 18) * 180;
        },
        get thomStatus() {
            if (!metrics.thom.active) {
                return {
                    label: 'MÉTRICA NO DISPONIBLE',
                    badgeBg: 'bg-zinc-600 text-white',
                    accentColor: '#71717A',
                    suggestion: 'Requiere lecturas activas simultáneas de temperatura y humedad del sensor DHT11.'
                };
            }
            const idx = this.thomVal;
            if (idx < 15.0) {
                return {
                    label: 'AMBIENTE FRESCO · SIN BOCHORNO',
                    badgeBg: 'bg-[#D31021] text-white',
                    accentColor: '#0284C7',
                    suggestion: 'Sensación térmica fresca sin carga de humedad. Se recomienda abrigo ligero al circular por exteriores o pasillos abiertos.'
                };
            }
            if (idx < 21.0) {
                return {
                    label: 'CONFORT TÉRMICO PLENO',
                    badgeBg: 'bg-[#D31021] text-white',
                    accentColor: '#10B981',
                    suggestion: 'Combinación ideal de temperatura y humedad para el estudio y la concentración. No se requieren medidas adicionales.'
                };
            }
            if (idx < 24.0) {
                return {
                    label: 'LEVE SENSACIÓN DE BOCHORNO',
                    badgeBg: 'bg-[#D31021] text-white',
                    accentColor: '#F59E0B',
                    suggestion: 'Ambiente mayormente confortable; se sugiere mantener ventilación natural suave y beber agua periódicamente.'
                };
            }
            if (idx < 27.0) {
                return {
                    label: 'BOCHORNO MODERADO',
                    badgeBg: 'bg-[#D31021] text-white',
                    accentColor: '#F97316',
                    suggestion: 'Sensación térmica pesada en espacios cerrados. Favorecer la ventilación cruzada en aulas, vestir ropa ligera e hidratarse.'
                };
            }
            if (idx < 29.0) {
                return {
                    label: '⚠️ PELIGRO: BOCHORNO INTENSO',
                    badgeBg: 'bg-[#D31021] text-white',
                    accentColor: '#D31021',
                    suggestion: 'Alto estrés térmico combinado. Evitar esfuerzo físico, buscar espacios ventilados o con sombra e hidratarse de inmediato.'
                };
            }
            return {
                label: '⚠️ PELIGRO: ESTRÉS TÉRMICO SEVERO',
                badgeBg: 'bg-[#D31021] text-white',
                accentColor: '#D31021',
                suggestion: 'Condición crítica de calor y humedad con riesgo de agotamiento térmico. Suspender actividad física, permanecer en zonas frescas y beber agua continuamente.'
            };
        }
     }"
     :class="isDangerous 
        ? 'border-[#D31021] card-danger-pulse' 
        : 'border-[#D31021]/80 shadow-[0_10px_35px_rgba(211,16,33,0.1)]'"
     class="telemetry-card w-full max-w-7xl bg-[#FFFFFF] border-2 rounded-2xl p-4 md:p-6 flex flex-col justify-between relative overflow-hidden box-border transition-all duration-500">
    
    <!-- FONDO DINÁMICO AMBIENTAL -->
    <div :class="isDangerous ? 'bg-[#D31021]/15 animate-pulse' : 'bg-[#D31021]/5'"
         class="absolute -top-32 -right-32 w-96 h-96 rounded-full blur-3xl pointer-events-none transition-colors duration-500"></div>
    <div class="absolute inset-0 bg-[radial-gradient(#D31021_1px,transparent_1px)] [background-size:24px_24px] opacity-15 pointer-events-none"></div>

    <!-- 1. ZONA SUPERIOR -->
    <div class="telemetry-card-header flex justify-between items-center z-10 border-b border-gray-200 pb-3 shrink-0">
        <div class="flex items-center gap-2.5">
            <span class="w-4 h-4 shrink-0 rounded-full inline-block transition-colors"
                  :class="!metrics.thom.active 
                    ? 'bg-gray-400' 
                    : (isDangerous ? 'bg-[#D31021] animate-ping' : 'bg-[#D31021]')"></span>
            <h2 class="text-gray-900 text-xl md:text-3xl font-black uppercase tracking-wider">
                ÍNDICE DE INCOMODIDAD (THOM)
            </h2>
        </div>
        <div class="text-xs md:text-sm font-mono px-3.5 py-1.5 rounded-full border font-bold shrink-0"
             :class="metrics.thom.active 
                ? 'text-[#D31021] bg-[#D31021]/10 border-[#D31021]/40' 
                : 'text-[#FFFFFF] bg-[#D31021] border-[#D31021]'"
             x-text="metrics.thom.active ? 'MÉTRICA DERIVADA · CÁLCULO EN TIEMPO REAL' : 'CÁLCULO EN ESPERA'">
        </div>
    </div>

    <!-- 2. ZONA CENTRAL -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-3 sm:gap-5 items-center z-10 py-1">
        
        <!-- COLUMNA IZQUIERDA -->
        <div class="md:col-span-7 telemetry-reading flex flex-col justify-center text-left space-y-3">
            <div class="telemetry-value font-black text-gray-900 tracking-tighter font-mono leading-none flex items-baseline">
                <span x-text="metrics.thom.active ? Math.floor(thomVal) + '.' : '--.'"></span>
                <span id="refresh-decimal-thom" 
                      class="text-[#D31021] inline-block"
                      x-text="metrics.thom.active ? (thomVal.toFixed(1).split('.')[1]) : '0'"></span> 
                <span class="text-3xl md:text-5xl text-gray-500 ml-2.5 font-bold">IDX</span>
            </div>
            
            <div :class="thomStatus.badgeBg"
                 class="font-black text-sm md:text-lg py-3 px-6 rounded-xl shadow-md uppercase tracking-wider inline-block text-center transition-colors duration-500"
                 x-text="thomStatus.label">
            </div>
        </div>

        <!-- COLUMNA DERECHA -->
        <div class="md:col-span-5 telemetry-graphic flex items-center justify-center py-2">
            <div class="relative w-full max-w-[20rem] telemetry-dial flex items-end justify-center">
                <svg viewBox="0 0 220 120" class="w-full h-full overflow-visible">
                    <path d="M 20 105 A 90 90 0 0 1 200 105" fill="none" stroke="#E2E8F0" stroke-width="22" stroke-linecap="round" />
                    <path d="M 20 105 A 90 90 0 0 1 82 20" fill="none" stroke="#10B981" stroke-width="22" stroke-linecap="round" />
                    <path d="M 88 18 A 90 90 0 0 1 138 20" fill="none" stroke="#F59E0B" stroke-width="22" />
                    <path d="M 144 22 A 90 90 0 0 1 182 54" fill="none" stroke="#F97316" stroke-width="22" />
                    <path d="M 186 60 A 90 90 0 0 1 200 105" fill="none" stroke="#D31021" stroke-width="22" stroke-linecap="round" />
                    <g :style="'transform: rotate(' + needleAngle + 'deg); transform-origin: 110px 105px; transition: transform 1s cubic-bezier(0.22, 1, 0.36, 1);'">
                        <polygon points="106,105 110,26 114,105" fill="#18181B" />
                        <circle cx="110" cy="105" r="11" fill="#18181B" stroke="#FFFFFF" stroke-width="3" />
                        <circle cx="110" cy="105" r="4" :fill="thomStatus.accentColor" />
                    </g>
                </svg>
            </div>
        </div>

        <!-- FILA INFERIOR DE ZONA CENTRAL: Sugerencia ampliada -->
        <div class="telemetry-suggestion md:col-span-12 text-gray-800 text-sm md:text-lg font-semibold leading-snug bg-[#FFFFFF] border border-[#D31021]/25 px-3.5 sm:px-5 py-3 rounded-xl flex flex-col sm:flex-row sm:items-center gap-3 shadow-xs">
            <span class="text-[#FFFFFF] bg-[#D31021] px-3 py-1 rounded font-black uppercase text-xs md:text-sm tracking-wider shrink-0 w-fit">
                Sugerencia
            </span> 
            <span class="text-gray-800" x-text="thomStatus.suggestion"></span>
        </div>

    </div>

    <!-- 3. ZONA INFERIOR -->
    <div class="telemetry-card-footer flex items-center justify-between bg-[#FFFFFF] border border-gray-200 rounded-xl px-4 py-3 z-10 shrink-0 gap-3">
        <div class="flex items-center gap-2.5">
            <span class="text-xl">💡</span>
            <span class="text-gray-700 text-sm md:text-base font-semibold">
                Cálculo combinado de temperatura y humedad procesado en tiempo real.
            </span>
        </div>
        <span class="text-xs font-mono text-[#FFFFFF] bg-[#D31021] px-3 py-1 rounded font-bold uppercase shrink-0">
            Actualización: En vivo
        </span>
    </div>

</div>

<script>
    if (typeof anime !== 'undefined') {
        anime({ targets: '#thom-card', opacity: [0, 1], scale: [0.98, 1], duration: 400, easing: 'easeOutQuad' });
        setInterval(() => {
            anime({ targets: '#refresh-decimal-thom', opacity: [1, 0.25, 1], duration: 250, easing: 'steps(1)' });
        }, 1500);
    }
</script>