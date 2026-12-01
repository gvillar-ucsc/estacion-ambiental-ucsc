<div id="temp-card"
     x-data="{
        get tempVal() {
            return Number(metrics.temperature.value) || 0;
        },
        get isDangerous() {
            if (!metrics.temperature.active) return false;
            return this.tempVal < 8 || this.tempVal >= 28;
        },
        get tempBarPercent() {
            const pct = (this.tempVal / 45) * 100;
            return Math.min(Math.max(pct, 8), 100);
        },
        get tempStatus() {
            if (!metrics.temperature.active) {
                return {
                    label: 'MÉTRICA NO DISPONIBLE',
                    badgeBg: 'bg-zinc-600 text-white',
                    tubeColor: 'bg-zinc-400',
                    bulbColor: 'bg-zinc-400',
                    tubeBorder: 'border-zinc-400',
                    suggestion: 'Esperando lectura actualizada del sensor térmico DHT11.'
                };
            }
            const t = this.tempVal;
            if (t < 8) {
                return {
                    label: '⚠️ PELIGRO: FRÍO INTENSO',
                    badgeBg: 'bg-[#D31021] text-white',
                    tubeColor: 'bg-sky-600',
                    bulbColor: 'bg-sky-600',
                    tubeBorder: 'border-sky-600',
                    suggestion: 'Riesgo de estrés térmico por frío. Usar abrigo adecuado, evitar cambios bruscos de temperatura y resguardarse en recintos calefaccionados.'
                };
            }
            if (t < 17) {
                return {
                    label: 'AMBIENTE FRESCO',
                    badgeBg: 'bg-[#D31021] text-white',
                    tubeColor: 'bg-sky-500',
                    bulbColor: 'bg-sky-500',
                    tubeBorder: 'border-sky-500',
                    suggestion: 'Temperatura fresca típica de jornada matinal; se recomienda vestir ropa de abrigo ligera en pasillos y espacios abiertos.'
                };
            }
            if (t < 24) {
                return {
                    label: 'CONFORT TÉRMICO ÓPTIMO',
                    badgeBg: 'bg-[#D31021] text-white',
                    tubeColor: 'bg-emerald-500',
                    bulbColor: 'bg-emerald-500',
                    tubeBorder: 'border-emerald-500',
                    suggestion: 'Temperatura agradable e ideal para el estudio y la concentración. No se requieren medidas adicionales.'
                };
            }
            if (t < 28) {
                return {
                    label: 'AMBIENTE CALUROSO',
                    badgeBg: 'bg-[#D31021] text-white',
                    tubeColor: 'bg-[#D31021]',
                    bulbColor: 'bg-[#D31021]',
                    tubeBorder: 'border-[#D31021]',
                    suggestion: 'Mantener hidratación frecuente, favorecer la ventilación natural de aulas y evitar exposición prolongada al sol directo.'
                };
            }
            return {
                label: '⚠️ PELIGRO: CALOR INTENSO',
                badgeBg: 'bg-[#D31021] text-white',
                tubeColor: 'bg-[#D31021]',
                bulbColor: 'bg-[#D31021]',
                tubeBorder: 'border-[#D31021]',
                suggestion: 'Riesgo de fatiga o golpe de calor. Hidratarse de inmediato, buscar sombra o espacios ventilados y evitar actividad física intensa.'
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
                  :class="!metrics.temperature.active 
                    ? 'bg-gray-400' 
                    : (isDangerous ? 'bg-[#D31021] animate-ping' : 'bg-[#D31021]')"></span>
            <h2 class="text-gray-900 text-xl md:text-3xl font-black uppercase tracking-wider">
                TEMPERATURA AMBIENTAL
            </h2>
        </div>
        <div class="text-xs md:text-sm font-mono px-3.5 py-1.5 rounded-full border font-bold shrink-0"
             :class="metrics.temperature.active 
                ? 'text-[#D31021] bg-[#D31021]/10 border-[#D31021]/40' 
                : 'text-[#FFFFFF] bg-[#D31021] border-[#D31021]'"
             x-text="metrics.temperature.active ? 'SENSOR TÉRMICO DHT11' : 'SENSOR SIN SEÑAL'">
        </div>
    </div>

    <!-- 2. ZONA CENTRAL -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-3 sm:gap-5 items-center z-10 py-1">
        
        <!-- COLUMNA IZQUIERDA -->
        <div class="md:col-span-7 telemetry-reading flex flex-col justify-center text-left space-y-3">
            <div class="telemetry-value font-black text-gray-900 tracking-tighter font-mono leading-none flex items-baseline">
                <span x-text="metrics.temperature.active ? Math.floor(tempVal) + '.' : '--.'"></span>
                <span id="refresh-decimal" 
                      class="text-[#D31021] inline-block"
                      x-text="metrics.temperature.active ? (tempVal.toFixed(1).split('.')[1]) : '0'"></span> 
                <span class="text-4xl md:text-6xl text-gray-500 ml-2.5 font-bold">°C</span>
            </div>
            
            <div :class="tempStatus.badgeBg"
                 class="font-black text-sm md:text-lg py-3 px-6 rounded-xl shadow-md uppercase tracking-wider inline-block text-center transition-colors duration-500"
                 x-text="tempStatus.label">
            </div>
        </div>

        <!-- COLUMNA DERECHA -->
        <div class="md:col-span-5 telemetry-graphic flex items-center justify-center py-2">
            <div class="relative flex flex-col items-center justify-center">
                <div :class="tempStatus.tubeBorder"
                     class="relative w-11 sm:w-12 telemetry-thermometer-stem bg-[#FFFFFF] border-[3px] rounded-t-full p-1.5 flex flex-col justify-end shadow-inner transition-colors duration-700 z-10">
                    <div id="temp-mercury" 
                         :class="tempStatus.tubeColor"
                         class="w-full rounded-t-full transition-all duration-1000 ease-out" 
                         :style="'height: ' + (metrics.temperature.active ? tempBarPercent : 8) + '%'">
                    </div>
                </div>
                <div :class="tempStatus.bulbColor"
                     class="-mt-3 telemetry-thermometer-bulb border-4 border-[#FFFFFF] rounded-full shadow-md flex items-center justify-center transition-colors duration-700 z-20">
                    <div class="w-4 h-4 rounded-full bg-white/35 -translate-x-1.5 -translate-y-1.5"></div>
                </div>
            </div>
        </div>

        <!-- FILA INFERIOR DE ZONA CENTRAL: Sugerencia ampliada -->
        <div class="telemetry-suggestion md:col-span-12 text-gray-800 text-sm md:text-lg font-semibold leading-snug bg-[#FFFFFF] border border-[#D31021]/25 px-3.5 sm:px-5 py-3 rounded-xl flex flex-col sm:flex-row sm:items-center gap-3 shadow-xs">
            <span class="text-[#FFFFFF] bg-[#D31021] px-3 py-1 rounded font-black uppercase text-xs md:text-sm tracking-wider shrink-0 w-fit">
                Sugerencia
            </span> 
            <span class="text-gray-800" x-text="tempStatus.suggestion"></span>
        </div>

    </div>

    <!-- 3. ZONA INFERIOR -->
    <div class="telemetry-card-footer flex items-center justify-between bg-[#FFFFFF] border border-gray-200 rounded-xl px-4 py-3 z-10 shrink-0 gap-3">
        <div class="flex items-center gap-2.5">
            <span class="text-xl">💡</span>
            <span class="text-gray-700 text-sm md:text-base font-semibold">
                Telemetría térmica transmitida en tiempo real por el sensor DHT11.
            </span>
        </div>
        <span class="text-xs font-mono text-[#FFFFFF] bg-[#D31021] px-3 py-1 rounded font-bold uppercase shrink-0">
            Actualización: En vivo
        </span>
    </div>

</div>

<script>
    if (typeof anime !== 'undefined') {
        anime({ targets: '#temp-card', opacity: [0, 1], scale: [0.98, 1], duration: 400, easing: 'easeOutQuad' });
        setInterval(() => {
            anime({ targets: '#refresh-decimal', opacity: [1, 0.25, 1], duration: 250, easing: 'steps(1)' });
        }, 1000);
    }
</script>