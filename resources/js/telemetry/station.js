import { animateCardEntrance, startDecimalBlink } from './animations';
import { fetchTelemetrySnapshot } from './api';

export function weatherStation() {
    return {
        initialLoaded: false,
        activeTab: 0,
        carouselTimer: null,
        rotationEnabled: !window.matchMedia('(max-width: 767px), (max-height: 650px), (prefers-reduced-motion: reduce)').matches,
        esp32Online: false,
        metrics: {
            temperature: { value: 0, active: false },
            humidity:    { value: 0, active: false },
            thom:        { value: 0, label: '', active: false },
            mpp:         { value: 0, active: false },
            uv:          { value: 0, active: false },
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
            if (type === 'uv') {
                if (val < 3) return 'Bajo';
                if (val < 6) return 'Moderado';
                if (val < 8) return 'Alto';
                return 'Extremo';
            }
            return '';
        },

        async init() {
            startDecimalBlink();
            await this.fetchAll();
            this.initialLoaded = true;

            this.$nextTick(() => {
                const hasActiveMetrics = this.getAvailableTabs().length > 0;
                animateCardEntrance(hasActiveMetrics ? '.station-slide:not([style*="display: none"])' : '#connection-alert-card');
            });

            setInterval(() => this.fetchAll(), 3000);
            this.startCarousel();
        },

        getAvailableTabs() {
            const tabs = [];
            if (this.metrics.temperature?.active) tabs.push(0);
            if (this.metrics.humidity?.active)    tabs.push(1);
            if (this.metrics.thom?.active)        tabs.push(2);
            if (this.metrics.mpp?.active)         tabs.push(3);
            if (this.metrics.uv?.active)          tabs.push(4);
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
            if (type === 'uv' && val >= 8) return true;
            return false;
        },

        async fetchAll() {
            try {
                const snapshot = await fetchTelemetrySnapshot();
                this.esp32Online = snapshot.online;
                this.metrics = snapshot.metrics;

                this.validateActiveTab();

                window.dispatchEvent(new CustomEvent('telemetry-updated', { detail: this.metrics }));
            } catch (e) {
                this.esp32Online = false;
                this.metrics.temperature.active = false;
                this.metrics.humidity.active = false;
                this.metrics.thom.active = false;
                this.metrics.mpp.active = false;
                this.metrics.uv.active = false;
            }
        }
    };
}