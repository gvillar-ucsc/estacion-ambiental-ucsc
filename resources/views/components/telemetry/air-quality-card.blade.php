<div id="particles-card"
     x-data="{
        get mqVal() {
            return Number(metrics.mpp.value) || 0;
        },
        get isDangerous() {
            if (!metrics.mpp.active) return false;
            return this.mqVal > 700;
        },
        get activeBlocks() {
            if (!metrics.mpp.active) return 0;
            const v = this.mqVal;
            if (v <= 80) return 1;
            if (v <= 150) return 2;
            if (v <= 250) return 3;
            if (v <= 350) return 4;
            if (v <= 500) return 5;
            if (v <= 700) return 6;
            if (v <= 900) return 7;
            if (v <= 1100) return 8;
            if (v <= 1300) return 9;
            return 10;
        },
        blockColor(index) {
            if (index > this.activeBlocks) return 'bg-slate-200/80';
            if (index <= 2) return 'bg-emerald-500';
            if (index <= 4) return 'bg-amber-400';
            if (index <= 6) return 'bg-orange-500';
            return 'bg-[#D31021]';
        },
        get mqStatus() {
            if (!metrics.mpp.active) {
                return {
                    label: 'MÉTRICA NO DISPONIBLE',
                    badgeBg: 'bg-zinc-600 text-white',
                    suggestion: 'Esperando lectura actualizada del sensor de gases y humo MQ-2.'
                };
            }
            const v = this.mqVal;
            if (v <= 150) {
                return {
                    label: 'AIRE LIMPIO · SIN GASES DETECTADOS',
                    badgeBg: 'bg-[#D31021] text-white',
                    suggestion: 'Calidad del aire interior óptima, libre de humo y gases combustibles. No se requieren medidas adicionales.'
                };
            }
            if (v <= 350) {
                return {
                    label: 'LEVE PRESENCIA DE VAPORES O HUMO',
                    badgeBg: 'bg-[#D31021] text-white',
                    suggestion: 'Variación leve asociada a vapores de limpieza o aire exterior. Mantener ventilación natural habitual en pasillos.'
                };
            }
            if (v <= 700) {
                return {
                    label: 'CALIDAD DEL AIRE REDUCIDA',
                    badgeBg: 'bg-[#D31021] text-white',
                    suggestion: 'Concentración moderada de humo o gases orgánicos. Favorecer la ventilación cruzada abriendo puertas o ventanas.'
                };
            }
            if (v <= 1200) {
                return {
                    label: '⚠️ PELIGRO: CONCENTRACIÓN ALTA DE GASES/HUMO',
                    badgeBg: 'bg-[#D31021] text-white',
                    suggestion: 'Ventilar inmediatamente el recinto, evitar chispas o llamas abiertas y reportar cualquier olor a gas o humo a personal de la facultad.'
                };
            }
            return {
                label: '⚠️ PELIGRO: NIVEL CRÍTICO DE GASES O HUMO',
                badgeBg: 'bg-[#D31021] text-white',
                suggestion: 'Evacuar el área de forma ordenada, abrir accesos para ventilar y notificar de inmediato a seguridad o administración del edificio.'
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
                  :class="!metrics.mpp.active 
                    ? 'bg-gray-400' 
                    : (isDangerous ? 'bg-[#D31021] animate-ping' : 'bg-[#D31021]')"></span>
            <h2 class="text-gray-900 text-xl md:text-3xl font-black uppercase tracking-wider">
                CALIDAD DEL AIRE · GASES Y HUMO
            </h2>
        </div>
        <div class="text-xs md:text-sm font-mono px-3.5 py-1.5 rounded-full border font-bold shrink-0"
             :class="metrics.mpp.active 
                ? 'text-[#D31021] bg-[#D31021]/10 border-[#D31021]/40' 
                : 'text-[#FFFFFF] bg-[#D31021] border-[#D31021]'"
             x-text="metrics.mpp.active ? 'SENSOR QUÍMICO MQ-2' : 'SENSOR SIN SEÑAL'">
        </div>
    </div>

    <!-- 2. ZONA CENTRAL -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-3 sm:gap-5 items-center z-10 py-1">
        
        <!-- COLUMNA IZQUIERDA -->
        <div class="md:col-span-6 telemetry-reading flex flex-col justify-center text-left space-y-3">
            <div class="telemetry-value font-black text-gray-900 tracking-tighter font-mono leading-none flex items-baseline">
                <span x-text="metrics.mpp.active ? Math.floor(mqVal) + '.' : '--.'"></span>
                <span id="refresh-decimal-particles" 
                      class="text-[#D31021] inline-block"
                      x-text="metrics.mpp.active ? (mqVal.toFixed(1).split('.')[1]) : '0'"></span> 
                <span class="text-3xl md:text-5xl text-gray-500 ml-2.5 font-bold">ppm</span>
            </div>
            
            <div :class="mqStatus.badgeBg"
                 class="font-black text-sm md:text-lg py-3 px-6 rounded-xl shadow-md uppercase tracking-wider inline-block text-center transition-colors duration-500"
                 x-text="mqStatus.label">
            </div>
        </div>

        <!-- COLUMNA DERECHA -->
        <div class="md:col-span-6 telemetry-graphic flex items-center justify-center py-2">
            <div class="w-full h-28 sm:h-32 grid grid-cols-10 gap-1 sm:gap-2.5 items-end">
                <template x-for="i in 10" :key="i">
                    <div :class="blockColor(i)"
                         :style="'height: ' + (42 + (i * 5.8)) + '%'"
                         class="w-full rounded-xl transition-all duration-700 ease-out shadow-xs">
                    </div>
                </template>
            </div>
        </div>

        <!-- FILA INFERIOR DE ZONA CENTRAL: Sugerencia ampliada -->
        <div class="telemetry-suggestion md:col-span-12 text-gray-800 text-sm md:text-lg font-semibold leading-snug bg-[#FFFFFF] border border-[#D31021]/25 px-3.5 sm:px-5 py-3 rounded-xl flex flex-col sm:flex-row sm:items-center gap-3 shadow-xs">
            <span class="text-[#FFFFFF] bg-[#D31021] px-3 py-1 rounded font-black uppercase text-xs md:text-sm tracking-wider shrink-0 w-fit">
                Sugerencia
            </span> 
            <span class="text-gray-800" x-text="mqStatus.suggestion"></span>
        </div>

    </div>

    <!-- 3. ZONA INFERIOR -->
    <div class="telemetry-card-footer flex items-center justify-between bg-[#FFFFFF] border border-gray-200 rounded-xl px-4 py-3 z-10 shrink-0 gap-3">
        <div class="flex items-center gap-2.5">
            <span class="text-xl">💡</span>
            <span class="text-gray-700 text-sm md:text-base font-semibold">
                Detección ambiental continua de gases combustibles y humo mediante sensor MQ-2.
            </span>
        </div>
        <span class="text-xs font-mono text-[#FFFFFF] bg-[#D31021] px-3 py-1 rounded font-bold uppercase shrink-0">
            Actualización: En vivo
        </span>
    </div>

</div>

<script>
    if (typeof anime !== 'undefined') {
        anime({ targets: '#particles-card', opacity: [0, 1], scale: [0.98, 1], duration: 400, easing: 'easeOutQuad' });
        setInterval(() => {
            anime({ targets: '#refresh-decimal-particles', opacity: [1, 0.25, 1], duration: 250, easing: 'steps(1)' });
        }, 1500);
    }
</script>