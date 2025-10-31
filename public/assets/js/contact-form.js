const SUCCESS_MESSAGE = 'Thanks! I’ll reply within 24 hours.';
const ERROR_MESSAGE = 'Something went wrong. Please try again or use Telegram / email.';

export function initContactForm() {
    const form = document.getElementById('contact-form');
    if (!form) {
        return null;
    }

    const responseEl = form.querySelector('.form-response');
    const tokenField = form.querySelector('input[name="token"]');

    const unit8ToHex = (buffer) => Array.from(buffer, (b) => b.toString(16).padStart(2, '0')).join('');

    const generateToken = () => {
        if (window.crypto && window.crypto.getRandomValues) {
            return unit8ToHex(window.crypto.getRandomValues(new Uint8Array(16)));
        }
        return `${Date.now()}-${Math.random().toString(16).slice(2)}`;
    };

    if (tokenField) {
        tokenField.value = generateToken();
    }

    let busy = false;

    const setResponse = (message, status) => {
        if (!responseEl) return;
        responseEl.hidden = false;
        responseEl.textContent = message;
        responseEl.classList.remove('is-success', 'is-error');
        if (status) {
            responseEl.classList.add(status === 'success' ? 'is-success' : 'is-error');
        }
    };

    const validateField = (field) => {
        const value = field.value.trim();
        if (!value) {
            return 'Required field';
        }
        if (field.type === 'email') {
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(value)) {
                return 'Please enter a valid email';
            }
        }
        return '';
    };

    const controls = ['name', 'email', 'message'];

    controls.forEach((name) => {
        const field = form.elements.namedItem(name);
        if (field && typeof field.addEventListener === 'function') {
            field.addEventListener('input', () => {
                field.removeAttribute('aria-invalid');
                if (responseEl) {
                    responseEl.hidden = true;
                    responseEl.classList.remove('is-success', 'is-error');
                }
            });
        }
    });

    const validateForm = () => {
        let valid = true;
        controls.forEach((name) => {
            const field = form.elements.namedItem(name);
            if (field) {
                const error = validateField(field);
                if (error) {
                    field.setAttribute('aria-invalid', 'true');
                    valid = false;
                } else {
                    field.removeAttribute('aria-invalid');
                }
            }
        });
        return valid;
    };

    const handleSubmit = async (event) => {
        if (!('fetch' in window)) {
            return;
        }
        event.preventDefault();
        if (busy) return;
        const valid = validateForm();
        if (!valid) {
            setResponse('Please complete the highlighted fields.', 'error');
            return;
        }

        busy = true;
        form.classList.add('is-sending');
        setResponse('Sending…', null);

        const formData = new FormData(form);

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                },
                body: formData,
            });

            const payload = await response.json().catch(() => ({ success: false }));
            if (payload.success) {
                setResponse(payload.message || SUCCESS_MESSAGE, 'success');
                form.reset();
                if (tokenField) {
                    tokenField.value = generateToken();
                }
            } else {
                if (payload && typeof payload.errors === 'object') {
                    Object.entries(payload.errors).forEach(([key]) => {
                        const field = form.elements.namedItem(key);
                        if (field) {
                            field.setAttribute('aria-invalid', 'true');
                        }
                    });
                }
                setResponse(payload.message || ERROR_MESSAGE, 'error');
            }
        } catch (error) {
            setResponse(ERROR_MESSAGE, 'error');
        } finally {
            busy = false;
            form.classList.remove('is-sending');
        }
    };

    form.addEventListener('submit', handleSubmit);

    return {
        destroy() {
            form.removeEventListener('submit', handleSubmit);
        },
    };
}
