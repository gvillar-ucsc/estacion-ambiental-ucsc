<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estación de Monitoreo - Panel Interactivo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.1/anime.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ucscRed: '#D31021',
                        ucscWhite: '#FFFFFF',
                        telemetrySurface: '#09090B'
                    }
                }
            }
        }
    </script>
    <style>
        /* Animación rápida y direccional hacia las métricas inferiores */
        @keyframes dashMove {
            0% { background-position: 0 0, 100% 0, 100% 100%, 0 100%; }
            100% { background-position: 48px 0, 100% 48px, -48px 100%, 0 -48px; }
        }

        .border-cutting-guide {
            background-image: 
                linear-gradient(90deg, #D31021 55%, transparent 55%), 
                linear-gradient(0deg, #D31021 55%, transparent 55%), 
                linear-gradient(90deg, #D31021 55%, transparent 55%), 
                linear-gradient(0deg, #D31021 55%, transparent 55%);
            background-repeat: repeat-x, repeat-y, repeat-x, repeat-y;
            background-size: 24px 4px, 2px 24px, 24px 2px, 2px 24px;
            background-position: 0 0, 100% 0, 100% 100%, 0 100%;
            animation: dashMove 0.85s linear infinite;
        }

        /* Destello dinámico que recorre la métrica activa */
        @keyframes shimmerSweep {
            0% { transform: translateX(-120%) skewX(-20deg); }
            60%, 100% { transform: translateX(250%) skewX(-20deg); }
        }

        .active-shimmer::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 45%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            animation: shimmerSweep 3.2s infinite ease-in-out;
            pointer-events: none;
        }

        /* Barra de carga lenta y discreta para calibración */
        @keyframes calibrationSlide {
            0% { transform: translateX(-100%); }
            50% { transform: translateX(60%); }
            100% { transform: translateX(220%); }
        }

        .calibration-bar {
            animation: calibrationSlide 5.5s infinite ease-in-out;
        }

        /* Pulso global de alerta crítica para las tarjetas */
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

        [x-cloak] { display: none !important; }

        .station-shell {
            min-height: 100vh;
            min-height: 100svh;
            background: #f6f7fa;
        }
        .station-topbar, .station-content {
            max-width: 82rem;
            margin-inline: auto;
        }
        .station-stage, .station-slide { min-width: 0; }
        .station-slide { display: flex; justify-content: center; }
        .telemetry-card {
            gap: clamp(.75rem, 2vh, 1.5rem);
        }
        .telemetry-card-header, .telemetry-card-footer {
            flex-wrap: wrap;
            gap: .625rem 1rem;
        }
        .telemetry-card-header h2, .telemetry-suggestion, .telemetry-card-footer {
            overflow-wrap: anywhere;
        }
        .telemetry-card-header > div:first-child,
        .telemetry-card-footer > div:first-child,
        .telemetry-reading, .telemetry-graphic { min-width: 0; }
        .telemetry-value {
            font-size: clamp(2.5rem, min(11vw, 15vh), 8.5rem);
            white-space: nowrap;
        }
        .telemetry-value > span:last-child {
            font-size: .36em;
            margin-inline-start: .2em;
        }
        .telemetry-graphic > div { max-width: 100%; }
        .telemetry-thermometer-stem { height: clamp(5rem, 22vh, 13rem); }
        .telemetry-thermometer-bulb {
            width: clamp(2.75rem, 8vh, 4.75rem);
            height: clamp(2.75rem, 8vh, 4.75rem);
        }
        .telemetry-water { height: clamp(8rem, 29vh, 14rem); }
        .telemetry-dial { height: clamp(7rem, 23vh, 11rem); }
        .metric-list { grid-template-columns: repeat(auto-fit, minmax(min(100%, 13rem), 1fr)); }
        .metric-option:focus-visible, .rotation-control:focus-visible {
            outline: 2px solid #831423;
            outline-offset: 2px;
        }

        @media (max-width: 639px) {
            .station-topbar { align-items: flex-start; }
            .station-brand { flex-basis: 100%; }
            .station-connection { margin-inline-start: 0; }
            .telemetry-value { font-size: clamp(2.75rem, 13vw, 5.5rem); }
            .telemetry-thermometer-stem { height: clamp(4rem, 13vh, 7rem); }
            .telemetry-water { height: clamp(6rem, 18vh, 9rem); }
            .telemetry-dial { height: clamp(6rem, 17vh, 8rem); }
            .metric-list { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .metric-option { padding: .55rem; }
            .metric-icon { display: none; }
        }

        @media (min-width: 768px) and (max-height: 720px) {
            .telemetry-card { padding: 1rem; gap: .7rem; }
            .telemetry-thermometer-stem { height: clamp(5rem, 17vh, 8.5rem); }
            .telemetry-water { height: clamp(6rem, 23vh, 10rem); }
            .telemetry-dial { height: clamp(6rem, 20vh, 9rem); }
            .telemetry-card-footer { padding-block: .5rem; }
        }
        @media (prefers-reduced-motion: reduce) {
            .station-shell *, .station-shell *::before, .station-shell *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
            }
        }

    </style>
</head>
<body class="bg-ucscWhite text-zinc-900 font-sans station-shell w-full flex flex-col p-2.5 sm:p-4 box-border gap-3"
      x-data="weatherStation()">

    <!-- BARRA SUPERIOR FIJA: Institucional (#D31021 + #FFFFFF) ampliada para lectura a distancia -->
    <header class="station-topbar w-full flex flex-wrap justify-between items-center gap-2 bg-ucscRed text-ucscWhite rounded-xl px-3 sm:px-5 py-3 shadow-[0_4px_15px_rgba(211,16,33,0.28)] shrink-0">
        <div class="station-brand flex min-w-0 items-center gap-2 sm:gap-4">
            <div class="bg-ucscWhite text-ucscRed font-black text-base md:text-2xl px-2.5 sm:px-4 py-1 rounded-lg tracking-widest shadow-sm">
                UCSC
            </div>
            <div class="h-7 w-0.5 shrink-0 bg-ucscWhite/40"></div>
            <h1 class="text-sm sm:text-xl md:text-2xl font-black uppercase tracking-wide text-ucscWhite">
                ESTACIÓN DE MONITOREO AMBIENTAL
            </h1>
        </div>

        <!-- Indicador de estado ampliado -->
        <div :class="esp32Online && getAvailableTabs().length > 0
                ? 'bg-ucscWhite text-zinc-900 border-ucscWhite shadow-md' 
                : 'bg-ucscWhite/15 text-ucscWhite border-ucscWhite/40'"
             class="station-connection flex max-w-full items-center gap-2 border-2 px-3 py-1.5 rounded-full transition-colors duration-300">
            
            <div class="flex items-end gap-0.5 h-4 w-4 justify-center">
                <span :class="esp32Online && getAvailableTabs().length > 0 ? 'bg-ucscRed animate-pulse h-2.5' : 'bg-ucscWhite animate-pulse h-2'" 
                      class="w-1 rounded-full transition-all"></span>
                <span :class="esp32Online && getAvailableTabs().length > 0 ? 'bg-ucscRed animate-bounce h-4' : 'bg-ucscWhite animate-bounce h-3'" 
                      class="w-1 rounded-full transition-all" style="animation-delay: 150ms"></span>
                <span :class="esp32Online && getAvailableTabs().length > 0 ? 'bg-ucscRed animate-pulse h-3' : 'bg-ucscWhite animate-pulse h-2.5'" 
                      class="w-1 rounded-full transition-all" style="animation-delay: 300ms"></span>
            </div>

            <span class="text-xs md:text-sm font-black uppercase tracking-wider"
                  x-text="esp32Online && getAvailableTabs().length > 0 ? 'EN VIVO · TELEMETRÍA' : 'Sincronizando datos'">
            </span>
        </div>
    </header>

    <!-- CONTENEDOR GENERAL EN COLUMNA (CARRUSEL ARRIBA + PANEL DE MÉTRICAS ABAJO) -->
    <div class="station-content w-full flex-1 flex flex-col gap-3">

        <!-- BLOQUE SUPERIOR: Vistas modulares del carrusel -->
        <main class="station-stage w-full flex-1 grid items-center">
            <!-- Tarjeta 0: Temperatura -->
            <div x-show="activeTab === 0 && metrics.temperature.active" x-cloak class="station-slide w-full">
                <x-telemetry.temperature-card />
            </div>

            <!-- Tarjeta 1: Humedad -->
            <div x-show="activeTab === 1 && metrics.humidity.active" x-cloak class="station-slide w-full">
                <x-telemetry.humidity-card />
            </div>

            <!-- Tarjeta 2: Índice de Incomodidad -->
            <div x-show="activeTab === 2 && metrics.thom.active" x-cloak class="station-slide w-full">
                <x-telemetry.comfort-card />
            </div>

            <!-- Tarjeta 3: Calidad del Aire -->
            <div x-show="activeTab === 3 && metrics.mpp.active" x-cloak class="station-slide w-full">
                <x-telemetry.air-quality-card />
            </div>

            <!-- Pantalla de respaldo institucional si NINGÚN sensor tiene señal -->
            <div x-show="getAvailableTabs().length === 0" x-cloak class="station-slide w-full">
                <x-telemetry.connection-alert-card />
            </div>
        </main>

        <!-- PANEL INFERIOR DE MÉTRICAS DEL SISTEMA (Tipografía ampliada para lectura a 6 metros) -->
        <section :class="getAvailableTabs().length > 0 
                    ? 'border-transparent border-cutting-guide shadow-[0_5px_18px_rgba(211,16,33,0.15)]' 
                    : 'border-slate-200 shadow-xs'"
                 class="w-full shrink-0 bg-ucscWhite rounded-xl px-2.5 sm:px-4 py-2.5 flex flex-col gap-2 relative border-2 transition-all duration-500">
            
            <!-- Fila superior con textos ampliados -->
            <div class="flex flex-wrap items-center justify-between gap-2 z-10">
                <div class="flex flex-wrap items-center gap-2">
                    <span :class="getAvailableTabs().length > 0 ? 'bg-ucscRed text-ucscWhite' : 'bg-slate-700 text-slate-100'"
                          class="text-xs font-black tracking-wider uppercase px-3 py-0.5 rounded-md flex items-center gap-2 transition-colors">
                        <span x-show="getAvailableTabs().length > 0" class="w-2 h-2 rounded-full bg-ucscWhite animate-ping"></span>
                        Métricas del Sistema
                    </span>
                    <span :class="getAvailableTabs().length > 0 ? 'text-ucscRed bg-ucscRed/10 border-ucscRed/30' : 'text-slate-500 bg-slate-100 border-slate-200'"
                          class="text-xs font-mono font-bold px-2.5 py-0.5 rounded border transition-colors" 
                          x-text="getAvailableTabs().length > 0 
                            ? 'Vista ' + (getAvailableTabs().indexOf(activeTab) + 1) + '/' + getAvailableTabs().length 
                            : 'En espera'">
                    </span>
                </div>

                <button type="button" x-cloak x-show="getAvailableTabs().length > 1" @click="toggleRotation()"
                        class="rotation-control min-h-9 shrink-0 rounded-md border border-slate-200 px-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-100"
                        x-text="rotationEnabled ? 'Pausar rotación' : 'Reanudar rotación'"></button>

                <span class="order-last w-full sm:order-none sm:w-auto text-xs font-semibold text-zinc-600">
                    Desarrollado por <span class="text-zinc-900 font-bold">Gustavo Villar</span> · Estudiante de Ingeniería <span class="text-ucscRed font-black">UCSC</span>
                </span>
            </div>

            <!-- Rejilla de 4 columnas con valores y etiquetas ampliados -->
            <div x-show="getAvailableTabs().length > 0" 
                 x-cloak class="metric-list grid gap-2 sm:gap-3 z-10" aria-label="Seleccionar métrica">
                
                <!-- Cápsula 0: Temperatura -->
                <button type="button" x-show="metrics.temperature.active" :aria-pressed="activeTab === 0"
                     x-transition.opacity.duration.300ms
                     @click="selectTab(0)" 
                     :class="[
                         activeTab === 0 
                            ? 'bg-ucscRed text-ucscWhite border-ucscRed shadow-[0_4px_12px_rgba(211,16,33,0.28)] active-shimmer cursor-pointer' 
                            : 'bg-ucscWhite text-zinc-900 border-zinc-200 hover:border-ucscRed cursor-pointer',
                         isExtremeAlert('temperature') ? 'ring-2 ring-amber-400' : ''
                     ]"
                     class="metric-option relative overflow-hidden rounded-lg px-3 py-2.5 flex min-w-0 items-center justify-between border text-left transition-colors duration-300">
                    <span class="flex min-w-0 items-center gap-2 sm:gap-3">
                        <span class="metric-icon w-9 h-9 rounded-md flex items-center justify-center shrink-0 transition-colors"
                             :class="activeTab === 0 ? 'bg-ucscWhite text-ucscRed' : 'bg-ucscRed/10 text-ucscRed'">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 14.76V3.5a2.5 2.5 0 0 0-5 0v11.26a4.5 4.5 0 1 0 5 0z"/>
                            </svg>
                        </span>
                        <span class="min-w-0 leading-tight">
                            <span class="flex flex-wrap items-center gap-x-1.5 gap-y-0.5 mb-0.5">
                                <span class="text-xs font-black uppercase tracking-wider"
                                      :class="activeTab === 0 ? 'text-ucscWhite/90' : 'text-zinc-600'">Temp</span>
                                <span class="text-[11px] font-black uppercase px-1.5 py-0.5 rounded"
                                      :class="activeTab === 0 ? 'bg-ucscWhite/20 text-ucscWhite' : 'bg-ucscRed/10 text-ucscRed'"
                                      x-text="getShortLabel('temperature')"></span>
                            </span>
                            <span class="block text-base md:text-lg font-black font-mono"
                                 :class="activeTab === 0 ? 'text-ucscWhite' : 'text-zinc-900'"
                                 x-text="metrics.temperature.value + ' °C'"></span>
                        </span>
                    </span>
                    <span class="w-2.5 h-2.5 rounded-full shrink-0 ml-1" 
                          :class="activeTab === 0 ? 'bg-ucscWhite shadow-[0_0_6px_#FFFFFF]' : 'bg-zinc-300'"></span>
                </button>

                <!-- Cápsula 1: Humedad -->
                <button type="button" x-show="metrics.humidity.active" :aria-pressed="activeTab === 1"
                     x-transition.opacity.duration.300ms
                     @click="selectTab(1)" 
                     :class="[
                         activeTab === 1 
                            ? 'bg-ucscRed text-ucscWhite border-ucscRed shadow-[0_4px_12px_rgba(211,16,33,0.28)] active-shimmer cursor-pointer' 
                            : 'bg-ucscWhite text-zinc-900 border-zinc-200 hover:border-ucscRed cursor-pointer',
                         isExtremeAlert('humidity') ? 'ring-2 ring-amber-400' : ''
                     ]"
                     class="metric-option relative overflow-hidden rounded-lg px-3 py-2.5 flex min-w-0 items-center justify-between border text-left transition-colors duration-300">
                    <span class="flex min-w-0 items-center gap-2 sm:gap-3">
                        <span class="metric-icon w-9 h-9 rounded-md flex items-center justify-center shrink-0 transition-colors"
                             :class="activeTab === 1 ? 'bg-ucscWhite text-ucscRed' : 'bg-ucscRed/10 text-ucscRed'">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/>
                            </svg>
                        </span>
                        <span class="min-w-0 leading-tight">
                            <span class="flex flex-wrap items-center gap-x-1.5 gap-y-0.5 mb-0.5">
                                <span class="text-xs font-black uppercase tracking-wider"
                                      :class="activeTab === 1 ? 'text-ucscWhite/90' : 'text-zinc-600'">Humedad</span>
                                <span class="text-[11px] font-black uppercase px-1.5 py-0.5 rounded"
                                      :class="activeTab === 1 ? 'bg-ucscWhite/20 text-ucscWhite' : 'bg-ucscRed/10 text-ucscRed'"
                                      x-text="getShortLabel('humidity')"></span>
                            </span>
                            <span class="block text-base md:text-lg font-black font-mono"
                                 :class="activeTab === 1 ? 'text-ucscWhite' : 'text-zinc-900'"
                                 x-text="metrics.humidity.value + '%'"></span>
                        </span>
                    </span>
                    <span class="w-2.5 h-2.5 rounded-full shrink-0 ml-1" 
                          :class="activeTab === 1 ? 'bg-ucscWhite shadow-[0_0_6px_#FFFFFF]' : 'bg-zinc-300'"></span>
                </button>

                <!-- Cápsula 2: Índice de Incomodidad (Thom) -->
                <button type="button" x-show="metrics.thom.active" :aria-pressed="activeTab === 2"
                     x-transition.opacity.duration.300ms
                     @click="selectTab(2)" 
                     :class="[
                         activeTab === 2 
                            ? 'bg-ucscRed text-ucscWhite border-ucscRed shadow-[0_4px_12px_rgba(211,16,33,0.28)] active-shimmer cursor-pointer' 
                            : 'bg-ucscWhite text-zinc-900 border-zinc-200 hover:border-ucscRed cursor-pointer',
                         isExtremeAlert('thom') ? 'ring-2 ring-amber-400' : ''
                     ]"
                     class="metric-option relative overflow-hidden rounded-lg px-3 py-2.5 flex min-w-0 items-center justify-between border text-left transition-colors duration-300">
                    <span class="flex min-w-0 items-center gap-2 sm:gap-3">
                        <span class="metric-icon w-9 h-9 rounded-md flex items-center justify-center shrink-0 transition-colors"
                             :class="activeTab === 2 ? 'bg-ucscWhite text-ucscRed' : 'bg-ucscRed/10 text-ucscRed'">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 14l4-4"/>
                                <path d="M3.34 19a10 10 0 1 1 17.32 0"/>
                            </svg>
                        </span>
                        <span class="min-w-0 leading-tight">
                            <span class="flex flex-wrap items-center gap-x-1.5 gap-y-0.5 mb-0.5">
                                <span class="text-xs font-black uppercase tracking-wider"
                                      :class="activeTab === 2 ? 'text-ucscWhite/90' : 'text-zinc-600'">Thom</span>
                                <span class="text-[11px] font-black uppercase px-1.5 py-0.5 rounded"
                                      :class="activeTab === 2 ? 'bg-ucscWhite/20 text-ucscWhite' : 'bg-ucscRed/10 text-ucscRed'"
                                      x-text="getShortLabel('thom')"></span>
                            </span>
                            <span class="block text-base md:text-lg font-black font-mono"
                                 :class="activeTab === 2 ? 'text-ucscWhite' : 'text-zinc-900'"
                                 x-text="metrics.thom.value + ' IDX'"></span>
                        </span>
                    </span>
                    <span class="w-2.5 h-2.5 rounded-full shrink-0 ml-1" 
                          :class="activeTab === 2 ? 'bg-ucscWhite shadow-[0_0_6px_#FFFFFF]' : 'bg-zinc-300'"></span>
                </button>

                <!-- Cápsula 3: Calidad del Aire (MQ-2) -->
                <button type="button" x-show="metrics.mpp.active" :aria-pressed="activeTab === 3"
                     x-transition.opacity.duration.300ms
                     @click="selectTab(3)" 
                     :class="[
                         activeTab === 3 
                            ? 'bg-ucscRed text-ucscWhite border-ucscRed shadow-[0_4px_12px_rgba(211,16,33,0.28)] active-shimmer cursor-pointer' 
                            : 'bg-ucscWhite text-zinc-900 border-zinc-200 hover:border-ucscRed cursor-pointer',
                         isExtremeAlert('mpp') ? 'ring-2 ring-amber-400' : ''
                     ]"
                     class="metric-option relative overflow-hidden rounded-lg px-3 py-2.5 flex min-w-0 items-center justify-between border text-left transition-colors duration-300">
                    <span class="flex min-w-0 items-center gap-2 sm:gap-3">
                        <span class="metric-icon w-9 h-9 rounded-md flex items-center justify-center shrink-0 transition-colors"
                             :class="activeTab === 3 ? 'bg-ucscWhite text-ucscRed' : 'bg-ucscRed/10 text-ucscRed'">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17.7 7.7a2.5 2.5 0 1 1 1.8 4.3H2"/>
                                <path d="M9.6 4.6A2 2 0 1 1 11 8H2"/>
                                <path d="M12.6 19.4A2 2 0 1 0 14 16H2"/>
                            </svg>
                        </span>
                        <span class="min-w-0 leading-tight">
                            <span class="flex flex-wrap items-center gap-x-1.5 gap-y-0.5 mb-0.5">
                                <span class="text-xs font-black uppercase tracking-wider"
                                      :class="activeTab === 3 ? 'text-ucscWhite/90' : 'text-zinc-600'">Aire</span>
                                <span class="text-[11px] font-black uppercase px-1.5 py-0.5 rounded"
                                      :class="activeTab === 3 ? 'bg-ucscWhite/20 text-ucscWhite' : 'bg-ucscRed/10 text-ucscRed'"
                                      x-text="getShortLabel('mpp')"></span>
                            </span>
                            <span class="block text-base md:text-lg font-black font-mono"
                                 :class="activeTab === 3 ? 'text-ucscWhite' : 'text-zinc-900'"
                                 x-text="metrics.mpp.value + ' ppm'"></span>
                        </span>
                    </span>
                    <span class="w-2.5 h-2.5 rounded-full shrink-0 ml-1" 
                          :class="activeTab === 3 ? 'bg-ucscWhite shadow-[0_0_6px_#FFFFFF]' : 'bg-zinc-300'"></span>
                </button>

            </div>

            <!-- Estado discreto horizontal cuando no hay ninguna métrica activa -->
            <div x-show="getAvailableTabs().length === 0"
                 x-transition.opacity.duration.500ms
                 class="z-10 flex items-center justify-between gap-4 px-3.5 py-2 bg-slate-50/80 border border-slate-200/80 rounded-lg">
                <div class="flex flex-wrap items-center gap-2">
                    <div class="relative w-6 h-6 flex items-center justify-center shrink-0">
                        <div class="absolute inset-0 rounded-full border border-dashed border-slate-300 animate-[spin_32s_linear_infinite]"></div>
                        <span class="w-2 h-2 rounded-full bg-sky-600/60"></span>
                    </div>
                    <p class="text-xs md:text-sm font-bold uppercase tracking-wider text-slate-600">
                        Adquiriendo muestras ambientales...
                    </p>
                </div>

                <div class="hidden sm:block w-28 sm:w-48 h-1.5 bg-slate-200/70 rounded-full overflow-hidden shrink-0">
                    <div class="h-full w-1/3 bg-sky-600/45 rounded-full calibration-bar"></div>
                </div>
            </div>

        </section>

    </div>

    <!-- LÓGICA DE COMUNICACIÓN Y CARRUSEL EN TIEMPO REAL -->
    <script>
        function weatherStation() {
            return {
                activeTab: 0,
                carouselTimer: null,
                rotationEnabled: !window.matchMedia('(max-width: 767px), (max-height: 650px), (prefers-reduced-motion: reduce)').matches,
                esp32Online: false,
                metrics: {
                    temperature: { value: 0, active: false },
                    humidity:    { value: 0, active: false },
                    thom:        { value: 0, label: '', active: false },
                    mpp:         { value: 0, active: false },
                },
                getShortLabel(type) {
                    const m = this.metrics[type];
                    if (!m || !m.active) return '';
                    const val = Number(m.value) || 0;

                    if (type === 'temperature') {
                        if (val < 8) return 'Frío intenso';
                        if (val < 17) return 'Fresco';
                        if (val < 24) return 'Óptimo';
                        if (val < 28) return 'Calor';
                        return 'Calor extremo';
                    }
                    if (type === 'humidity') {
                        if (val < 20) return 'Muy seco';
                        if (val < 40) return 'Seco';
                        if (val <= 60) return 'Óptimo';
                        if (val <= 85) return 'Húmedo';
                        return 'Saturado';
                    }
                    if (type === 'thom') {
                        if (val < 15) return 'Fresco';
                        if (val < 21) return 'Confort';
                        if (val < 24) return 'Leve';
                        if (val < 27) return 'Bochorno';
                        return 'Crítico';
                    }
                    if (type === 'mpp') {
                        if (val <= 150) return 'Limpio';
                        if (val <= 350) return 'Leve';
                        if (val <= 700) return 'Moderado';
                        return 'Alto';
                    }
                    return '';
                },

                init() {
                    this.fetchAll();
                    setInterval(() => this.fetchAll(), 3000);
                    this.startCarousel();
                },

                getAvailableTabs() {
                    const tabs = [];
                    if (this.metrics.temperature.active) tabs.push(0);
                    if (this.metrics.humidity.active)    tabs.push(1);
                    if (this.metrics.thom.active)        tabs.push(2);
                    if (this.metrics.mpp.active)         tabs.push(3);
                    return tabs;
                },

                nextTab() {
                    const available = this.getAvailableTabs();
                    if (available.length === 0) return;

                    const currentIndex = available.indexOf(this.activeTab);
                    const nextIndex = (currentIndex === -1 || currentIndex + 1 >= available.length) ? 0 : currentIndex + 1;
                    this.activeTab = available[nextIndex];
                },

                startCarousel() {
                    clearInterval(this.carouselTimer);
                    if (this.rotationEnabled) {
                        this.carouselTimer = setInterval(() => this.nextTab(), 5000);
                    }
                },

                toggleRotation() {
                    this.rotationEnabled = !this.rotationEnabled;
                    this.startCarousel();
                },

                selectTab(index) {
                    const available = this.getAvailableTabs();
                    if (!available.includes(index)) return;

                    this.activeTab = index;
                    this.rotationEnabled = false;
                    this.startCarousel();
                },

                validateActiveTab() {
                    const available = this.getAvailableTabs();
                    if (available.length > 0 && !available.includes(this.activeTab)) {
                        this.activeTab = available[0];
                    }
                },

                isExtremeAlert(type) {
                    const m = this.metrics[type];
                    if (!m || !m.active) return false;
                    const val = Number(m.value) || 0;
                    if (type === 'temperature' && (val < 8 || val >= 28)) return true;
                    if (type === 'humidity' && (val < 20 || val > 85)) return true;
                    if (type === 'thom' && val >= 27) return true;
                    if (type === 'mpp' && val > 700) return true;
                    return false;
                },

                async fetchAll() {
                    try {
                        const [conn, temp, hum, thom, mpp] = await Promise.all([
                            fetch('/metrics/connection').then(r => { if (!r.ok) throw new Error(); return r.json(); }),
                            fetch('/metrics/temperature').then(r => { if (!r.ok) throw new Error(); return r.json(); }),
                            fetch('/metrics/humidity').then(r => { if (!r.ok) throw new Error(); return r.json(); }),
                            fetch('/metrics/thom').then(r => { if (!r.ok) throw new Error(); return r.json(); }),
                            fetch('/metrics/mpp').then(r => { if (!r.ok) throw new Error(); return r.json(); }),
                        ]);

                        this.esp32Online = Boolean(conn.online);
                        this.metrics.temperature = temp;
                        this.metrics.humidity = hum;
                        this.metrics.thom = thom;
                        this.metrics.mpp = mpp;

                        this.validateActiveTab();

                        window.dispatchEvent(new CustomEvent('telemetry-updated', { detail: this.metrics }));
                    } catch (e) {
                        this.esp32Online = false;
                        this.metrics.temperature.active = false;
                        this.metrics.humidity.active = false;
                        this.metrics.thom.active = false;
                        this.metrics.mpp.active = false;
                    }
                }
            }
        }
    </script>

</body>
</html>