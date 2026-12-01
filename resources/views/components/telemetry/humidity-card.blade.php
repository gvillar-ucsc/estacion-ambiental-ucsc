<div id="humidity-card"
     x-data="{
        get humVal() {
            return Number(metrics.humidity.value) || 0;
        },
        get isDangerous() {
            if (!metrics.humidity.active) return false;
            return this.humVal < 20 || this.humVal > 85;
        },
        get humStatus() {
            if (!metrics.humidity.active) {
                return {
                    label: 'MÉTRICA NO DISPONIBLE',
                    badgeBg: 'bg-zinc-600 text-white',
                    waterGradient: 'from-slate-400 to-slate-300',
                    suggestion: 'Esperando lectura actualizada del sensor higrométrico DHT11.'
                };
            }
            const h = this.humVal;
            if (h < 20) {
                return {
                    label: '⚠️ PELIGRO: SEQUEDAD EXTREMA',
                    badgeBg: 'bg-[#D31021] text-white',
                    waterGradient: 'from-amber-600 via-amber-400 to-sky-300',
                    suggestion: 'Riesgo de irritación severa en vías respiratorias y ojos. Hidratarse de inmediato y reducir la permanencia en ambientes secos cerrados.'
                };
            }
            if (h < 40) {
                return {
                    label: 'AMBIENTE SECO',
                    badgeBg: 'bg-[#D31021] text-white',
                    waterGradient: 'from-sky-600 via-sky-500 to-cyan-400',
                    suggestion: 'Condición segura, aunque el aire favorece la resequedad. Se recomienda beber agua regularmente.'
                };
            }
            if (h <= 60) {
                return {
                    label: 'RANGO ÓPTIMO DE CONFORT',
                    badgeBg: 'bg-[#D31021] text-white',
                    waterGradient: 'from-cyan-600 via-sky-500 to-teal-400',
                    suggestion: 'Nivel ideal para la salud respiratoria y el confort térmico. No se requieren medidas adicionales.'
                };
            }
            if (h <= 85) {
                return {
                    label: 'HUMEDAD ELEVADA',
                    badgeBg: 'bg-[#D31021] text-white',
                    waterGradient: 'from-blue-700 via-sky-500 to-cyan-400',
                    suggestion: 'Mantener ventilación natural cruzada en aulas y pasillos para evitar sensación de bochorno o condensación.'
                };
            }
            return {
                label: '⚠️ PELIGRO: SATURACIÓN DE HUMEDAD',
                badgeBg: 'bg-[#D31021] text-white',
                waterGradient: 'from-blue-900 via-blue-700 to-sky-500',
                suggestion: 'El aire saturado dificulta la evaporación del sudor y el enfriamiento corporal. Evitar esfuerzo físico intenso y ventilar de inmediato.'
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
                  :class="!metrics.humidity.active 
                    ? 'bg-gray-400' 
                    : (isDangerous ? 'bg-[#D31021] animate-ping' : 'bg-[#D31021]')"></span>
            <h2 class="text-gray-900 text-xl md:text-3xl font-black uppercase tracking-wider">
                HUMEDAD RELATIVA
            </h2>
        </div>
        <div class="text-xs md:text-sm font-mono px-3.5 py-1.5 rounded-full border font-bold shrink-0"
             :class="metrics.humidity.active 
                ? 'text-[#D31021] bg-[#D31021]/10 border-[#D31021]/40' 
                : 'text-[#FFFFFF] bg-[#D31021] border-[#D31021]'"
             x-text="metrics.humidity.active ? 'SENSOR HIGROMÉTRICO DHT11' : 'SENSOR SIN SEÑAL'">
        </div>
    </div>

    <!-- 2. ZONA CENTRAL -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-3 sm:gap-5 items-center z-10 py-1">
        
        <!-- COLUMNA IZQUIERDA -->
        <div class="md:col-span-7 telemetry-reading flex flex-col justify-center text-left space-y-3">
            <div class="telemetry-value font-black text-gray-900 tracking-tighter font-mono leading-none flex items-baseline">
                <span x-text="metrics.humidity.active ? Math.floor(humVal) + '.' : '--.'"></span>
                <span id="refresh-decimal-hum" 
                      class="text-[#D31021] inline-block"
                      x-text="metrics.humidity.active ? (humVal.toFixed(1).split('.')[1]) : '0'"></span> 
                <span class="text-4xl md:text-6xl text-gray-500 ml-2.5 font-bold">%</span>
            </div>
            
            <div :class="humStatus.badgeBg"
                 class="font-black text-sm md:text-lg py-3 px-6 rounded-xl shadow-md uppercase tracking-wider inline-block text-center transition-colors duration-500"
                 x-text="humStatus.label">
            </div>
        </div>

        <!-- COLUMNA DERECHA -->
        <div class="md:col-span-5 telemetry-graphic flex items-center justify-center">
            <div class="relative w-28 sm:w-32 telemetry-water bg-slate-200/80 rounded-2xl overflow-hidden flex items-end shadow-inner">
                <div class="absolute inset-x-0 bottom-[40%] h-[20%] border-y border-dashed border-emerald-500/40 bg-emerald-400/10 pointer-events-none z-20"></div>
                <div class="w-full bg-gradient-to-t transition-all duration-1000 ease-out flex flex-col justify-start"
                     :class="humStatus.waterGradient"
                     :style="'height: ' + (metrics.humidity.active ? Math.min(Math.max(humVal, 3), 100) : 0) + '%'">
                    <div class="w-full h-1.5 bg-white/60"></div>
                </div>
            </div>
        </div>

        <!-- FILA INFERIOR DE ZONA CENTRAL: Sugerencia ampliada -->
        <div class="telemetry-suggestion md:col-span-12 text-gray-800 text-sm md:text-lg font-semibold leading-snug bg-[#FFFFFF] border border-[#D31021]/25 px-3.5 sm:px-5 py-3 rounded-xl flex flex-col sm:flex-row sm:items-center gap-3 shadow-xs">
            <span class="text-[#FFFFFF] bg-[#D31021] px-3 py-1 rounded font-black uppercase text-xs md:text-sm tracking-wider shrink-0 w-fit">
                Sugerencia
            </span> 
            <span class="text-gray-800" x-text="humStatus.suggestion"></span>
        </div>

    </div>

    <!-- 3. ZONA INFERIOR -->
    <div class="telemetry-card-footer flex items-center justify-between bg-[#FFFFFF] border border-gray-200 rounded-xl px-4 py-3 z-10 shrink-0 gap-3">
        <div class="flex items-center gap-2.5">
            <span class="text-xl">💡</span>
            <span class="text-gray-700 text-sm md:text-base font-semibold">
                Telemetría de humedad transmitida en tiempo real por el sensor DHT11.
            </span>
        </div>
        <span class="text-xs font-mono text-[#FFFFFF] bg-[#D31021] px-3 py-1 rounded font-bold uppercase shrink-0">
            Actualización: En vivo
        </span>
    </div>

</div>

<style>
    @keyframes dangerAlertPulse {
        0% {
            transform: scale(1);
            box-shadow: 
                0 0 0 0 rgba(211, 16, 33, 0.55),
                inset 0 0 18px rgba(211, 16, 33, 0.12);
        }
        45% {
            transform: scale(1.008);
            box-shadow: 
                0 0 0 16px rgba(211, 16, 33, 0),
                inset 0 0 32px rgba(211, 16, 33, 0.25);
        }
        100% {
            transform: scale(1);
            box-shadow: 
                0 0 0 0 rgba(211, 16, 33, 0),
                inset 0 0 18px rgba(211, 16, 33, 0.12);
        }
    }

    .card-danger-pulse {
        animation: dangerAlertPulse 1.6s cubic-bezier(0.25, 0.8, 0.25, 1) infinite;
    }
</style>

<script>
    if (typeof anime !== 'undefined') {
        anime({ targets: '#humidity-card', opacity: [0, 1], scale: [0.98, 1], duration: 400, easing: 'easeOutQuad' });
        setInterval(() => {
            anime({ targets: '#refresh-decimal-hum', opacity: [1, 0.25, 1], duration: 250, easing: 'steps(1)' });
        }, 1500);
    }
</script>