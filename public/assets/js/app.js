document.documentElement.classList.remove('no-js');

import { initHeroCanvas } from './hero-canvas.js';
import { initStackInteractions } from './stack.js';
import { initProjectsLightbox } from './lightbox.js';
import { initScrollEffects } from './scroll-effects.js';
import { initContactForm } from './contact-form.js';
import { initLoader } from './loader.js';

const reduceMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');

function applyReducedMotionClass(matches) {
    document.body.classList.toggle('prefers-reduced-motion', matches);
}

document.addEventListener('DOMContentLoaded', () => {
    applyReducedMotionClass(reduceMotionQuery.matches);
    reduceMotionQuery.addEventListener('change', (event) => {
        applyReducedMotionClass(event.matches);
    });

    const loaderControls = initLoader();

    const context = {
        reducedMotion: reduceMotionQuery.matches,
        reduceMotionQuery,
    };

    initHeroCanvas(context);
    initStackInteractions(context);
    initProjectsLightbox();
    initScrollEffects(context);
    initContactForm(loaderControls);
});
