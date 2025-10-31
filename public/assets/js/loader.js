export function initLoader() {
    const loader = document.querySelector('.page-loader');
    if (!loader) {
        return {
            complete: () => {},
        };
    }

    let hidden = false;
    const hide = () => {
        if (hidden) return;
        hidden = true;
        loader.setAttribute('hidden', 'hidden');
        setTimeout(() => {
            if (loader && loader.parentElement) {
                loader.parentElement.removeChild(loader);
            }
        }, 550);
    };

    window.addEventListener('load', () => {
        setTimeout(hide, 640);
    });

    setTimeout(hide, 1400);

    return {
        complete: hide,
    };
}
