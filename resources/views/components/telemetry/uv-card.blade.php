<div id="uv-card"
     x-data="{
        get uvVal() {
            return Number(metrics.uv?.value) || 0;
        },
        get isDangerous() {
            if (!metrics.uv?.active) return false;
            return this.uvVal >= 8;
        },
        get uvBarPercent() {
            const pct = (this.uvVal / 12) * 100;
            return Math.min(Math.max(pct, 6), 100);
        },
        get uvStatus() {
            if (!metrics.uv?.active) {
                return {
                    label: 'MÉTRICA NO DISPONIBLE',
                    badgeBg: 'bg-zinc-600 text-white',
                    accentColor: '#71717A',
                    suggestion: 'Esperando lectura actualizada del sensor de radiación ultravioleta.'
                };
            }
            const u = this.uvVal;
            if (u < 3) {
                return {
                    label: 'RIESGO BAJO · RADIACIÓN SEGURA',
                    badgeBg: 'bg-[#D31021] text-white',
                    accentColor: '#10B981',
                    suggestion: 'Nivel seguro para actividades al aire libre en el campus. Uso de gafas de sol opcional en días despejados.'
                };
            }
            if (u < 6) {
                return {
                    label: 'RIESGO MODERADO',
                    badgeBg: 'bg-[#D31021] text-white',
                    accentColor: '#F59E0B',
                    suggestion: 'Se recomienda aplicar protector solar FPS 30+, usar gafas con filtro UV y buscar sombra entre las 11:00 y 16:00 hrs.'
                };
            }
            if (u < 8) {
                return {
                    label: 'RIESGO ALTO DE RADIACIÓN UV',
                    badgeBg: 'bg-[#D31021] text-white',
                    accentColor: '#F97316',
                    suggestion: 'Protección solar obligatoria (FPS 30+), gorro y ropa ligera que cubra los brazos. Reducir exposición directa al sol.'
                };
            }
            if (u < 11) {
                return {
                    label: '⚠️ PELIGRO: RADIACIÓN MUY ALTA',
                    badgeBg: 'bg-[#D31021] text-white',
                    accentColor: '#D31021',
                    suggestion: 'Daño cutáneo y ocular rápido sin protección. Evitar exposición directa al sol, permanecer bajo techo o sombra y reaplicar bloqueador FPS 50+.'
                };
            }
            return {
                label: '⚠️ PELIGRO: RADIACIÓN EXTREMA',
                badgeBg: 'bg-[#D31021] text-white',
                accentColor: '#991B1B',
                suggestion: 'Condición crítica de radiación solar. Suspender actividades al aire libre sin cobertura y mantener resguardo total en interiores.'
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
                  :class="!metrics.uv?.active 
                    ? 'bg-gray-400' 
                    : (isDangerous ? 'bg-[#D31021] animate-ping' : 'bg-[#D31021]')"></span>
            <h2 class="text-gray-900 text-xl md:text-3xl font-black uppercase tracking-wider">
                ÍNDICE DE RADIACIÓN UV
            </h2>
        </div>
        <div class="text-xs md:text-sm font-mono px-3.5 py-1.5 rounded-full border font-bold shrink-0"
             :class="metrics.uv?.active 
                ? 'text-[#D31021] bg-[#D31021]/10 border-[#D31021]/40' 
                : 'text-[#FFFFFF] bg-[#D31021] border-[#D31021]'"
             x-text="metrics.uv?.active ? 'SENSOR SOLAR UV · OMS' : 'SENSOR SIN SEÑAL'">
        </div>
    </div>

    <!-- 2. ZONA CENTRAL -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-3 sm:gap-5 items-center z-10 py-1">
        
        <!-- COLUMNA IZQUIERDA -->
        <div class="md:col-span-7 telemetry-reading flex flex-col justify-center text-left space-y-3">
            <div class="telemetry-value font-black text-gray-900 tracking-tighter font-mono leading-none flex items-baseline">
                <span x-text="metrics.uv?.active ? Math.floor(uvVal) + '.' : '--.'"></span>
                <span id="refresh-decimal-uv" 
                      class="text-[#D31021] inline-block"
                      x-text="metrics.uv?.active ? (uvVal.toFixed(1).split('.')[1]) : '0'"></span> 
                <span class="text-3xl md:text-5xl text-gray-500 ml-2.5 font-bold">UVI</span>
            </div>
            
            <div :class="uvStatus.badgeBg"
                 class="font-black text-sm md:text-lg py-3 px-6 rounded-xl shadow-md uppercase tracking-wider inline-block text-center transition-colors duration-500"
                 x-text="uvStatus.label">
            </div>
        </div>

        <!-- COLUMNA DERECHA: Escala visual UV (0 a 11+) -->
        <div class="md:col-span-5 telemetry-graphic flex flex-col items-center justify-center py-2 gap-3">
            <div class="relative flex items-center justify-center w-24 h-24 rounded-full bg-amber-50 border-2 border-amber-200 shadow-inner">
                <svg class="w-14 h-14 transition-transform duration-700"
                     :style="'color: ' + uvStatus.accentColor + '; transform: scale(' + (1 + Math.min(uvVal, 11) * 0.025) + ')'"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="4"/>
                    <path d="M12 2v2"/><path d="M12 20v2"/>
                    <path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/>
                    <path d="M2 12h2"/><path d="M20 12h2"/>
                    <path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/>
                </svg>
            </div>

            <!-- Barra de espectro OMS -->
            <div class="w-full max-w-xs space-y-1.5">
                <div class="relative w-full h-4 rounded-full bg-gradient-to-r from-emerald-500 via-amber-400 via-orange-500 to-[#D31021] p-0.5 shadow-inner">
                    <div class="absolute top-1/2 -translate-y-1/2 -translate-x-1/2 w-5 h-5 bg-white border-[3px] border-zinc-900 rounded-full shadow-md transition-all duration-700"
                         :style="'left: ' + (metrics.uv?.active ? uvBarPercent : 0) + '%'">
                    </div>
                </div>
                <div class="flex justify-between text-[11px] font-mono font-bold text-gray-500 px-1">
                    <span>0 Bajo</span>
                    <span>3 Mod</span>
                    <span>6 Alto</span>
                    <span>8+ Extremo</span>
                </div>
            </div>
        </div>

        <!-- FILA INFERIOR DE ZONA CENTRAL: Sugerencia ampliada -->
        <div class="telemetry-suggestion md:col-span-12 text-gray-800 text-sm md:text-lg font-semibold leading-snug bg-[#FFFFFF] border border-[#D31021]/25 px-3.5 sm:px-5 py-3 rounded-xl flex flex-col sm:flex-row sm:items-center gap-3 shadow-xs">
            <span class="text-[#FFFFFF] bg-[#D31021] px-3 py-1 rounded font-black uppercase text-xs md:text-sm tracking-wider shrink-0 w-fit">
                Sugerencia
            </span> 
            <span class="text-gray-800" x-text="uvStatus.suggestion"></span>
        </div>

    </div>

    <!-- 3. ZONA INFERIOR -->
    <div class="telemetry-card-footer flex items-center justify-between bg-[#FFFFFF] border border-gray-200 rounded-xl px-4 py-3 z-10 shrink-0 gap-3">
        <div class="flex items-center gap-2.5">
            <span class="text-xl">☀️</span>
            <span class="text-gray-700 text-sm md:text-base font-semibold">
                Medición de radiación ultravioleta solar bajo escala estándar de la OMS.
            </span>
        </div>
        <span class="text-xs font-mono text-[#FFFFFF] bg-[#D31021] px-3 py-1 rounded font-bold uppercase shrink-0">
            Actualización: En vivo
        </span>
    </div>

</div>