@props([
    'index',
    'metricKey',
    'label',
    'unit',
])

<button type="button"
        x-show="metrics.{{ $metricKey }}.active"
        :aria-pressed="activeTab === {{ $index }}"
        x-transition.opacity.duration.300ms
        @click="selectTab({{ $index }})"
        :class="[
            activeTab === {{ $index }}
                ? 'bg-ucscRed text-ucscWhite border-ucscRed shadow-[0_4px_12px_rgba(211,16,33,0.28)] active-shimmer cursor-pointer'
                : 'bg-ucscWhite text-zinc-900 border-zinc-200 hover:border-ucscRed cursor-pointer',
            isExtremeAlert('{{ $metricKey }}') ? 'ring-2 ring-amber-400' : ''
        ]"
        class="metric-option relative overflow-hidden rounded-lg px-3 py-2.5 flex min-w-0 items-center justify-between border text-left transition-colors duration-300">

    <span class="flex min-w-0 items-center gap-2 sm:gap-3">
        <!-- Contenedor del icono SVG inyectado por $slot -->
        <span class="metric-icon w-9 h-9 rounded-md flex items-center justify-center shrink-0 transition-colors"
              :class="activeTab === {{ $index }} ? 'bg-ucscWhite text-ucscRed' : 'bg-ucscRed/10 text-ucscRed'">
            {{ $slot }}
        </span>

        <span class="min-w-0 leading-tight">
            <span class="flex flex-wrap items-center gap-x-1.5 gap-y-0.5 mb-0.5">
                <span class="text-xs font-black uppercase tracking-wider"
                      :class="activeTab === {{ $index }} ? 'text-ucscWhite/90' : 'text-zinc-600'">
                    {{ $label }}
                </span>
                <span class="text-[11px] font-black uppercase px-1.5 py-0.5 rounded"
                      :class="activeTab === {{ $index }} ? 'bg-ucscWhite/20 text-ucscWhite' : 'bg-ucscRed/10 text-ucscRed'"
                      x-text="getShortLabel('{{ $metricKey }}')">
                </span>
            </span>

            <!-- Valor numérico + unidad (ajustando espacio solo cuando no es %) -->
            <span class="block text-base md:text-lg font-black font-mono"
                  :class="activeTab === {{ $index }} ? 'text-ucscWhite' : 'text-zinc-900'"
                  x-text="metrics.{{ $metricKey }}.value + '{{ $unit === '%' ? '%' : ' ' . $unit }}'">
            </span>
        </span>
    </span>

    <span class="w-2.5 h-2.5 rounded-full shrink-0 ml-1"
          :class="activeTab === {{ $index }} ? 'bg-ucscWhite shadow-[0_0_6px_#FFFFFF]' : 'bg-zinc-300'">
    </span>
</button>