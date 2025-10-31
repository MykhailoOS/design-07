const FOCUSABLE_SELECTORS = [
    'button:not([disabled])',
    'a[href]',
    'input:not([disabled])',
    'textarea:not([disabled])',
    '[tabindex]:not([tabindex="-1"])',
];

export function initProjectsLightbox() {
    const lightbox = document.getElementById('project-lightbox');
    if (!lightbox) {
        return null;
    }

    const content = lightbox.querySelector('.lightbox__content');
    const titleEl = lightbox.querySelector('#lightbox-title');
    const summaryEl = lightbox.querySelector('.lightbox__summary');
    const listEl = lightbox.querySelector('.lightbox__list');
    const closeButtons = lightbox.querySelectorAll('[data-lightbox-close]');

    let previousFocus = null;
    let active = false;

    const getFocusable = () => Array.from(content.querySelectorAll(FOCUSABLE_SELECTORS.join(',')));

    const openLightbox = (card) => {
        if (!card) return;
        const title = card.querySelector('h3');
        const summary = card.querySelector('p');
        const details = card.querySelector('.project-card__details ul');

        titleEl.textContent = title ? title.textContent : 'Project details';
        summaryEl.textContent = summary ? summary.textContent : '';
        listEl.innerHTML = details ? details.innerHTML : '';

        previousFocus = document.activeElement;
        lightbox.hidden = false;
        lightbox.setAttribute('aria-hidden', 'false');
        document.body.classList.add('lightbox-open');
        active = true;

        const focusable = getFocusable();
        if (focusable.length) {
            focusable[0].focus();
        }
    };

    const closeLightbox = () => {
        lightbox.setAttribute('aria-hidden', 'true');
        lightbox.hidden = true;
        document.body.classList.remove('lightbox-open');
        active = false;
        if (previousFocus && typeof previousFocus.focus === 'function') {
            previousFocus.focus();
        }
    };

    const handleBackdropClick = (event) => {
        if (event.target.hasAttribute('data-lightbox-close')) {
            closeLightbox();
        }
    };

    const handleKeydown = (event) => {
        if (!active) return;
        if (event.key === 'Escape') {
            event.preventDefault();
            closeLightbox();
            return;
        }
        if (event.key === 'Tab') {
            const focusable = getFocusable();
            if (!focusable.length) return;
            const first = focusable[0];
            const last = focusable[focusable.length - 1];
            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        }
    };

    closeButtons.forEach((button) => {
        button.addEventListener('click', closeLightbox);
    });

    lightbox.addEventListener('click', handleBackdropClick);
    document.addEventListener('keydown', handleKeydown);

    const projectButtons = document.querySelectorAll('.project-card__cta');

    const handleOpen = (event) => {
        const card = event.currentTarget.closest('.project-card');
        openLightbox(card);
    };

    projectButtons.forEach((button) => {
        button.addEventListener('click', handleOpen);
    });

    return {
        destroy() {
            closeButtons.forEach((button) => {
                button.removeEventListener('click', closeLightbox);
            });
            lightbox.removeEventListener('click', handleBackdropClick);
            document.removeEventListener('keydown', handleKeydown);
            projectButtons.forEach((button) => {
                button.removeEventListener('click', handleOpen);
            });
        },
    };
}
