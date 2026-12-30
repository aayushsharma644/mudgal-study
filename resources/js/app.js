/* START: Vite JS Entry - Loads Axios, Alpine.js, and all modular Mudgal-Study interactive controllers */
import './bootstrap';
import Alpine from 'alpinejs';
import './visual-engine';
import './course-context';
import './auth-interactions';
import './landing-interactions';
import './onboarding-flow';
import './notebook-studio';
import './study-interactions';
import './visual-studio';
import './quiz-engine';

window.Alpine = Alpine;

function bootAlpine() {
    if (!window.Livewire && !window.__mudgalAlpineStarted) {
        window.__mudgalAlpineStarted = true;
        Alpine.start();
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bootAlpine, { once: true });
} else {
    bootAlpine();
}
/* END: Vite JS Entry */
