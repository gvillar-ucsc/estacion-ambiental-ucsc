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