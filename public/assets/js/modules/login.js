import { postJSON, setCsrfToken } from '../services/http.js';
import { openModal } from './modal.js';
import { showToast } from '../ui/toast.js';

function clearErrors(form) {
    form.querySelectorAll('[data-error-for]').forEach((node) => {
        node.hidden = true;
        node.textContent = '';
    });
}

function showFieldErrors(form, errors) {
    Object.entries(errors || {}).forEach(([field, message]) => {
        const node = form.querySelector(`[data-error-for="${field}"]`);

        if (node) {
            node.textContent = message;
            node.hidden = false;
        }
    });
}

/**
 * Inicio de sesión real contra POST /api/auth/login.
 */
export function initLoginForm() {
    const form = document.querySelector('[data-login-form]');
    const modal = document.getElementById('loginModal');

    if (!form) {
        return;
    }

    const feedback = form.querySelector('[data-form-feedback]');
    const submit = form.querySelector('[data-login-submit]');
    const identifier = form.querySelector('#loginEmail');
    const password = form.querySelector('#loginPassword');

    const setFeedback = (message, type = 'error') => {
        if (!feedback) {
            return;
        }

        feedback.hidden = false;
        feedback.textContent = message;
        feedback.classList.toggle('is-error', type === 'error');
        feedback.classList.toggle('is-success', type === 'success');
    };

    const setRole = (role) => {
        const option = form.querySelector(`input[name="role"][value="${role}"]`);
        if (option) {
            option.checked = true;
        }
    };

    form.querySelectorAll('[data-demo-login]').forEach((button) => {
        button.addEventListener('click', () => {
            if (identifier) {
                identifier.value = button.dataset.demoIdentifier || '';
            }

            if (password) {
                password.value = button.dataset.demoPassword || '';
            }

            setRole(button.dataset.demoLogin || 'cliente');
            clearErrors(form);
            password?.focus();
        });
    });

    form.addEventListener('change', (event) => {
        if (event.target.matches('input[name="role"]')) {
            clearErrors(form);
        }
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        clearErrors(form);

        if (feedback) {
            feedback.hidden = true;
        }

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        const payload = Object.fromEntries(new FormData(form).entries());

        submit?.setAttribute('disabled', 'disabled');
        if (submit) {
            submit.textContent = 'Verificando…';
        }

        try {
            const response = await postJSON('auth/login', {
                identifier: payload.identifier,
                password: payload.password,
                role: payload.role,
            });

            setCsrfToken(response?.data?.csrf);
            setFeedback('Acceso concedido. Abriendo tu panel…', 'success');
            showToast(`Bienvenido, ${response?.data?.user?.nombre ?? 'de nuevo'}.`, { type: 'success' });

            window.setTimeout(() => {
                window.location.assign(response?.data?.redirect || 'index.php');
            }, 450);
        } catch (error) {
            const fieldErrors = error?.fieldErrors;

            if (fieldErrors) {
                showFieldErrors(form, fieldErrors);
            }

            setFeedback(error?.message || 'No fue posible iniciar sesión. Intenta de nuevo.');

            if (error?.status === 429) {
                showToast('Demasiados intentos. Espera unos minutos.', { type: 'error' });
            }
        } finally {
            submit?.removeAttribute('disabled');
            if (submit) {
                submit.textContent = 'Ingresar al panel';
            }
        }
    });

    const params = new URLSearchParams(window.location.search);

    if (params.get('login') === '1' && modal) {
        openModal(modal);

        params.delete('login');
        const query = params.toString();
        window.history.replaceState({}, '', window.location.pathname + (query ? `?${query}` : '') + window.location.hash);
    }
}
