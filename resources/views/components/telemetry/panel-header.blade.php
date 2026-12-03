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

                

                <span class="order-last w-full sm:order-none sm:w-auto text-xs font-semibold text-zinc-600">
                    Desarrollado por <span class="text-zinc-900 font-bold">Gustavo Villar</span> · Estudiante de Ingeniería <span class="text-ucscRed font-black">UCSC</span>
                </span>
            </div>
