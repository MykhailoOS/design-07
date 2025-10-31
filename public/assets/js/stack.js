export function initStackInteractions({ reducedMotion, reduceMotionQuery } = {}) {
    const cards = Array.from(document.querySelectorAll('.stack-card'));
    if (!cards.length) {
        return null;
    }

    const state = {
        reduced: Boolean(reducedMotion),
    };

    const setActive = (card, active) => {
        card.dataset.active = active ? 'true' : 'false';
        card.setAttribute('aria-expanded', active ? 'true' : 'false');
        if (!state.reduced && active) {
            const tooltip = card.querySelector('.stack-card__tooltip');
            if (tooltip && typeof tooltip.animate === 'function') {
                tooltip.animate(
                    [
                        { transform: 'translateY(12px)', opacity: 0 },
                        { transform: 'translateY(0)', opacity: 1 },
                    ],
                    { duration: 260, easing: 'cubic-bezier(0.23, 1, 0.32, 1)', fill: 'both' },
                );
            }
        }
    };

    const clearLocks = (except) => {
        cards.forEach((card) => {
            if (card !== except) {
                card.dataset.locked = 'false';
                setActive(card, false);
            }
        });
    };

    cards.forEach((card) => {
        card.dataset.locked = 'false';

        card.addEventListener('pointerenter', () => {
            if (card.dataset.locked === 'true') return;
            setActive(card, true);
        });

        card.addEventListener('pointerleave', () => {
            if (card.dataset.locked === 'true') return;
            setActive(card, false);
        });

        card.addEventListener('focus', () => {
            if (card.dataset.locked === 'true') return;
            setActive(card, true);
        });

        card.addEventListener('blur', () => {
            if (card.dataset.locked === 'true') return;
            setActive(card, false);
        });

        const toggleLock = () => {
            const locked = card.dataset.locked === 'true';
            if (locked) {
                card.dataset.locked = 'false';
                setActive(card, false);
            } else {
                clearLocks(card);
                card.dataset.locked = 'true';
                setActive(card, true);
                if (!state.reduced) {
                    card.animate(
                        [
                            { transform: 'translateY(-4px) scale(1.02)' },
                            { transform: 'translateY(-8px) scale(1.04)' },
                            { transform: 'translateY(-6px) scale(1)' },
                        ],
                        { duration: 360, easing: 'cubic-bezier(0.23, 1, 0.32, 1)' },
                    );
                }
            }
        };

        card.addEventListener('click', (event) => {
            event.preventDefault();
            toggleLock();
        });

        card.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                toggleLock();
            }
        });
    });

    const handleMotionChange = (event) => {
        state.reduced = event.matches;
        if (event.matches) {
            cards.forEach((card) => {
                card.dataset.locked = 'false';
                setActive(card, false);
            });
        }
    };

    if (reduceMotionQuery && typeof reduceMotionQuery.addEventListener === 'function') {
        reduceMotionQuery.addEventListener('change', handleMotionChange);
    }

    return {
        destroy() {
            if (reduceMotionQuery && typeof reduceMotionQuery.removeEventListener === 'function') {
                reduceMotionQuery.removeEventListener('change', handleMotionChange);
            }
        },
    };
}
