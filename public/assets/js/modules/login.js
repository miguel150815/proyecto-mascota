import { postJSON, setCsrfToken } from '../services/http.js';
import { openModal } from './modal.js';
import { showToast } from '../ui/toast.js';

function clearErrors(form) {
    if (!form) return;
    form.querySelectorAll('[data-error-for]').forEach((node) => {
        node.hidden = true;
        node.textContent = '';
    });
}

function showFieldErrors(form, errors) {
    if (!form) return;
    Object.entries(errors || {}).forEach(([field, message]) => {
        const node = form.querySelector(`[data-error-for="${field}"]`);
        if (node) {
            node.textContent = message;
            node.hidden = false;
        }
    });
}

/**
 * Inicio de sesión y registro de tutores.
 */
export function initLoginForm() {
    const loginForm = document.querySelector('[data-login-form]');
    const registerForm = document.querySelector('[data-register-form]');
    const modal = document.getElementById('loginModal');
    const loginView = document.getElementById('loginViewContainer');
    const registerView = document.getElementById('registerViewContainer');
    const clientRegisterSwitch = document.getElementById('clientRegisterSwitch');

    if (!modal) {
        return;
    }

    // Alternar entre Login y Registro
    const showView = (viewName) => {
        if (viewName === 'register') {
            if (loginView) loginView.hidden = true;
            if (registerView) registerView.hidden = false;
            clearErrors(registerForm);
            registerForm?.querySelector('#regNombre')?.focus();
        } else {
            if (registerView) registerView.hidden = true;
            if (loginView) loginView.hidden = false;
            clearErrors(loginForm);
            loginForm?.querySelector('#loginEmail')?.focus();
        }
    };

    document.querySelectorAll('[data-switch-view]').forEach((btn) => {
        btn.addEventListener('click', () => {
            showView(btn.dataset.switchView);
        });
    });

    // -------------------------------------------------------------
    // FORMULARIO DE LOGIN
    // -------------------------------------------------------------
    if (loginForm) {
        const feedback = loginForm.querySelector('[data-form-feedback]');
        const submit = loginForm.querySelector('[data-login-submit]');
        const identifier = loginForm.querySelector('#loginEmail');
        const password = loginForm.querySelector('#loginPassword');

        const setFeedback = (message, type = 'error') => {
            if (!feedback) return;
            feedback.hidden = false;
            feedback.textContent = message;
            feedback.classList.toggle('is-error', type === 'error');
            feedback.classList.toggle('is-success', type === 'success');
        };

        const updateRegisterSwitchVisibility = () => {
            const selectedRole = loginForm.querySelector('input[name="role"]:checked')?.value;
            if (clientRegisterSwitch) {
                clientRegisterSwitch.style.display = selectedRole === 'cliente' ? 'flex' : 'none';
            }
        };

        const setRole = (role) => {
            const option = loginForm.querySelector(`input[name="role"][value="${role}"]`);
            if (option) {
                option.checked = true;
            }
            updateRegisterSwitchVisibility();
        };

        updateRegisterSwitchVisibility();

        loginForm.querySelectorAll('[data-demo-login]').forEach((button) => {
            button.addEventListener('click', () => {
                if (identifier) {
                    identifier.value = button.dataset.demoIdentifier || '';
                }
                if (password) {
                    password.value = button.dataset.demoPassword || '';
                }
                setRole(button.dataset.demoLogin || 'cliente');
                clearErrors(loginForm);
                password?.focus();
            });
        });

        loginForm.addEventListener('change', (event) => {
            if (event.target.matches('input[name="role"]')) {
                clearErrors(loginForm);
                updateRegisterSwitchVisibility();
            }
        });

        loginForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            clearErrors(loginForm);

            if (feedback) {
                feedback.hidden = true;
            }

            if (!loginForm.checkValidity()) {
                loginForm.reportValidity();
                return;
            }

            const payload = Object.fromEntries(new FormData(loginForm).entries());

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
                    showFieldErrors(loginForm, fieldErrors);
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
    }

    // -------------------------------------------------------------
    // FORMULARIO DE REGISTRO
    // -------------------------------------------------------------
    if (registerForm) {
        const regFeedback = registerForm.querySelector('[data-register-feedback]');
        const regSubmit = registerForm.querySelector('[data-register-submit]');

        const setRegFeedback = (message, type = 'error') => {
            if (!regFeedback) return;
            regFeedback.hidden = false;
            regFeedback.textContent = message;
            regFeedback.classList.toggle('is-error', type === 'error');
            regFeedback.classList.toggle('is-success', type === 'success');
        };

        registerForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            clearErrors(registerForm);

            if (regFeedback) {
                regFeedback.hidden = true;
            }

            if (!registerForm.checkValidity()) {
                registerForm.reportValidity();
                return;
            }

            const payload = Object.fromEntries(new FormData(registerForm).entries());

            regSubmit?.setAttribute('disabled', 'disabled');
            if (regSubmit) {
                regSubmit.textContent = 'Registrando…';
            }

            try {
                const response = await postJSON('auth/register', payload);

                setCsrfToken(response?.data?.csrf);
                setRegFeedback('¡Cuenta creada exitosamente! Ingresando…', 'success');
                showToast(`¡Bienvenido a El Placer de la Mascota, ${response?.data?.user?.nombre ?? ''}!`, { type: 'success' });

                window.setTimeout(() => {
                    window.location.assign(response?.data?.redirect || 'cliente.php');
                }, 600);
            } catch (error) {
                const fieldErrors = error?.fieldErrors;
                if (fieldErrors) {
                    showFieldErrors(registerForm, fieldErrors);
                }
                setRegFeedback(error?.message || 'No fue posible completar el registro. Verifica los datos.');
            } finally {
                regSubmit?.removeAttribute('disabled');
                if (regSubmit) {
                    regSubmit.textContent = 'Crear mi cuenta';
                }
            }
        });
    }

    const params = new URLSearchParams(window.location.search);
    if (params.get('login') === '1' && modal) {
        openModal(modal);
        params.delete('login');
        const query = params.toString();
        window.history.replaceState({}, '', window.location.pathname + (query ? `?${query}` : '') + window.location.hash);
    }
}
