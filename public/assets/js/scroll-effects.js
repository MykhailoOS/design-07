const TIMELINE_THRESHOLD = 0.55;

export function initScrollEffects({ reducedMotion, reduceMotionQuery } = {}) {
    const revealTargets = Array.from(document.querySelectorAll('[data-animate]'));
    const processTimeline = document.querySelector('.process__timeline');
    const processSteps = Array.from(document.querySelectorAll('.process-step'));
    const hero = document.querySelector('.hero');
    const heroContent = hero ? hero.querySelector('.hero__content') : null;
    const heroGradient = hero ? hero.querySelector('.hero__gradient') : null;

    const mobileQuery = window.matchMedia('(max-width: 699px)');

    const state = {
        reduced: Boolean(reducedMotion),
        revealObserver: null,
        timelineObserver: null,
        heroScrollBound: null,
        heroTicking: false,
    };

    const ensureTimelineScale = (value) => {
        if (processTimeline) {
            processTimeline.style.setProperty('--timeline-scale', value.toString());
        }
    };

    const highlightStep = (target) => {
        if (!processSteps.length) return;
        processSteps.forEach((step) => step.classList.remove('is-active'));
        if (target) {
            target.classList.add('is-active');
            const index = processSteps.indexOf(target);
            const progress = (index + 1) / processSteps.length;
            ensureTimelineScale(Math.min(1, Math.max(0.2, progress)));
        }
    };

    const teardownObservers = () => {
        if (state.revealObserver) {
            state.revealObserver.disconnect();
            state.revealObserver = null;
        }
        if (state.timelineObserver) {
            state.timelineObserver.disconnect();
            state.timelineObserver = null;
        }
    };

    const handleHeroScroll = () => {
        if (state.reduced || !hero || !heroContent || !heroGradient) return;
        if (state.heroTicking) return;
        state.heroTicking = true;
        requestAnimationFrame(() => {
            state.heroTicking = false;
            const rect = hero.getBoundingClientRect();
            const viewportHeight = window.innerHeight || document.documentElement.clientHeight;
            const offset = Math.max(0, Math.min(1, (viewportHeight - rect.top) / (viewportHeight * 1.2)));
            const intensity = mobileQuery.matches ? 12 : 26;
            heroContent.style.transform = `translate3d(0, ${offset * -intensity}px, 0)`;
            heroGradient.style.transform = `translate3d(0, ${offset * 32}px, 0) scale(${1 + offset * 0.05})`;
        });
    };

    const enableHeroParallax = () => {
        if (!hero || !heroContent || !heroGradient) return;
        if (!state.heroScrollBound) {
            state.heroScrollBound = handleHeroScroll;
            window.addEventListener('scroll', state.heroScrollBound, { passive: true });
            window.addEventListener('resize', state.heroScrollBound);
        }
        handleHeroScroll();
    };

    const disableHeroParallax = () => {
        if (state.heroScrollBound) {
            window.removeEventListener('scroll', state.heroScrollBound);
            window.removeEventListener('resize', state.heroScrollBound);
            state.heroScrollBound = null;
        }
        if (heroContent) {
            heroContent.style.removeProperty('transform');
        }
        if (heroGradient) {
            heroGradient.style.removeProperty('transform');
        }
    };

    const initObservers = () => {
        teardownObservers();
        if (state.reduced) {
            revealTargets.forEach((target) => target.classList.add('is-visible'));
            processSteps.forEach((step) => step.classList.add('is-active'));
            ensureTimelineScale(1);
            disableHeroParallax();
            return;
        }

        state.revealObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    state.revealObserver.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.16,
            rootMargin: '0px 0px -10%',
        });

        revealTargets.forEach((target) => {
            target.classList.remove('is-visible');
            state.revealObserver.observe(target);
        });

        if (processSteps.length) {
            highlightStep(processSteps[0]);
            state.timelineObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        highlightStep(entry.target);
                    }
                });
            }, {
                threshold: TIMELINE_THRESHOLD,
            });
            processSteps.forEach((step) => state.timelineObserver.observe(step));
        }

        enableHeroParallax();
    };

    initObservers();

    const handleMotionChange = (event) => {
        state.reduced = event.matches;
        if (state.reduced) {
            disableHeroParallax();
        }
        initObservers();
    };

    if (reduceMotionQuery && typeof reduceMotionQuery.addEventListener === 'function') {
        reduceMotionQuery.addEventListener('change', handleMotionChange);
    }

    return {
        destroy() {
            teardownObservers();
            disableHeroParallax();
            if (reduceMotionQuery && typeof reduceMotionQuery.removeEventListener === 'function') {
                reduceMotionQuery.removeEventListener('change', handleMotionChange);
            }
        },
    };
}
