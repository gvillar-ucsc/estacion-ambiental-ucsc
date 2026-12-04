import Alpine from 'alpinejs';
import anime from 'animejs';





import { weatherStation } from './telemetry/station';

window.Alpine = Alpine;
window.anime = anime;
window.weatherStation = weatherStation;

Alpine.start();