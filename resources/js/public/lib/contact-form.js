import { getCsrfToken } from './csrf';

/**
 * Progressive enhancement for the contact form: if JS is disabled the
 * <form method="POST"> still works via a normal full navigation (with the
 * @csrf hidden field). When JS runs, the submit is intercepted and sent
 * via fetch with the X-CSRF-TOKEN header so Barba-driven navigations never
 * hit a stale-token 419 error.
 */
export function initContactForm(container) {
    const form = container.querySelector('[data-contact-form]');

    if (!form) {
        return;
    }

    const feedback = form.querySelector('[data-contact-feedback]');
    const submitButton = form.querySelector('[type="submit"]');

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        submitButton?.setAttribute('disabled', 'disabled');
        setFeedback(feedback, '');

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': getCsrfToken(),
                },
                body: new FormData(form),
            });

            if (response.status === 419) {
                setFeedback(feedback, 'La sesión expiró. Por favor recarga la página e intenta de nuevo.', true);
                return;
            }

            if (response.status === 422) {
                const { errors } = await response.json().catch(() => ({}));
                const firstError = Object.values(errors ?? {})[0]?.[0];
                setFeedback(feedback, firstError ?? 'Por favor verifica los campos del formulario.', true);
                return;
            }

            if (!response.ok) {
                setFeedback(feedback, 'Ocurrió un error inesperado. Por favor intenta de nuevo más tarde.', true);
                return;
            }

            const data = await response.json().catch(() => null);
            form.reset();
            setFeedback(feedback, data?.message ?? '¡Gracias por tu mensaje! Me pondré en contacto contigo a la brevedad.', false);
        } catch (error) {
            setFeedback(feedback, 'Error de conexión. Por favor intenta de nuevo.', true);
        } finally {
            submitButton?.removeAttribute('disabled');
        }
    });
}

function setFeedback(el, message, isError = false) {
    if (!el) {
        return;
    }

    el.textContent = message;
    el.classList.toggle('text-accent', isError);
    el.classList.toggle('text-success', !isError && !!message);
}
