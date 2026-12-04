<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estación de Monitoreo - Panel Interactivo</title>

    @vite(['resources/css/app.css', 'resources/css/index.css', 'resources/js/index.js'])
</head>
<body class="bg-ucscWhite text-zinc-900 font-sans station-shell w-full flex flex-col p-2.5 sm:p-4 box-border gap-3"
      x-data="weatherStation()">

    <!-- BARRA SUPERIOR FIJA -->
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

    <!-- CONTENEDOR GENERAL EN COLUMNA -->
    <div class="station-content w-full flex-1 flex flex-col gap-3">
        <main class="station-stage w-full flex-1 grid items-center">
            <div x-show="activeTab === 0 && metrics.temperature.active" x-cloak class="station-slide w-full">
                <x-telemetry.temperature-card />
            </div>
            <div x-show="activeTab === 1 && metrics.humidity.active" x-cloak class="station-slide w-full">
                <x-telemetry.humidity-card />
            </div>
            <div x-show="activeTab === 2 && metrics.thom.active" x-cloak class="station-slide w-full">
                <x-telemetry.comfort-card />
            </div>
            <div x-show="activeTab === 3 && metrics.mpp.active" x-cloak class="station-slide w-full">
                <x-telemetry.air-quality-card />
            </div>
            <div x-show="activeTab === 4 && metrics.uv?.active" x-cloak class="station-slide w-full">
                <x-telemetry.uv-card />
            </div>
            <div x-show="initialLoaded && getAvailableTabs().length === 0" x-cloak class="w-full">
                <x-telemetry.connection-alert-card />
            </div>
        </main>

        <section :class="getAvailableTabs().length > 0 ? 'border-transparent border-cutting-guide shadow-[0_5px_18px_rgba(211,16,33,0.15)]' : 'border-slate-200 shadow-xs'"
                 class="w-full shrink-0 bg-ucscWhite rounded-xl px-2.5 sm:px-4 py-2.5 flex flex-col gap-2 relative border-2 transition-all duration-500">
            
            <x-telemetry.panel-header />

            <div x-show="getAvailableTabs().length > 0" x-cloak class="metric-list grid gap-2 sm:gap-3 z-10" aria-label="Seleccionar métrica">
                <x-telemetry.metric-button :index="0" metric-key="temperature" label="Temp" unit="°C">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 14.76V3.5a2.5 2.5 0 0 0-5 0v11.26a4.5 4.5 0 1 0 5 0z"/></svg>
                </x-telemetry.metric-button>

                <x-telemetry.metric-button :index="1" metric-key="humidity" label="Humedad" unit="%">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/></svg>
                </x-telemetry.metric-button>

                <x-telemetry.metric-button :index="2" metric-key="thom" label="Thom" unit="IDX">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 14l4-4"/><path d="M3.34 19a10 10 0 1 1 17.32 0"/></svg>
                </x-telemetry.metric-button>

                <x-telemetry.metric-button :index="3" metric-key="mpp" label="Aire" unit="ppm">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.7 7.7a2.5 2.5 0 1 1 1.8 4.3H2"/><path d="M9.6 4.6A2 2 0 1 1 11 8H2"/><path d="M12.6 19.4A2 2 0 1 0 14 16H2"/></svg>
                </x-telemetry.metric-button>

                <x-telemetry.metric-button :index="4" metric-key="uv" label="UV" unit="UVI">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
                </x-telemetry.metric-button>
            </div>

            <x-telemetry.calibrating-banner />
        </section>
    </div>

</body>

</html>