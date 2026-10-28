import { postJSON } from '../services/http.js';
import { showToast } from '../ui/toast.js';

const DESKTOP_QUERY = '(min-width: 1025px)';

/**
 * Comportamiento compartido del panel privado: menú lateral y cierre de sesión.
 */
export function initAppShell() {
    const sidebar = document.querySelector('[data-sidebar]');
    const backdrop = document.querySelector('.app-sidebar-backdrop');
    const desktop = window.matchMedia(DESKTOP_QUERY);

    const setSidebar = (open) => {
        if (!sidebar) {
            return;
        }

        sidebar.classList.toggle('is-open', open);
        backdrop?.classList.toggle('is-open', open);
        document.body.classList.toggle('is-locked', open && !desktop.matches);

        document.querySelectorAll('[data-sidebar-toggle]').forEach((button) => {
            button.setAttribute('aria-expanded', String(open));
        });
    };

    document.querySelectorAll('[data-sidebar-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            setSidebar(!sidebar?.classList.contains('is-open'));
        });
    });

    document.querySelectorAll('[data-sidebar-close]').forEach((button) => {
        button.addEventListener('click', () => setSidebar(false));
    });

    sidebar?.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            if (!desktop.matches) {
                setSidebar(false);
            }
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && sidebar?.classList.contains('is-open')) {
            setSidebar(false);
        }
    });

    desktop.addEventListener('change', (event) => {
        if (event.matches) {
            setSidebar(false);
        }
    });

    document.querySelectorAll('[data-logout]').forEach((button) => {
        button.addEventListener('click', async () => {
            if (button.dataset.busy === '1') {
                return;
            }

            button.dataset.busy = '1';
            button.setAttribute('disabled', 'disabled');

            try {
                const response = await postJSON('auth/logout', {});
                showToast('Sesión cerrada correctamente.', { type: 'success' });
                window.location.assign(response?.data?.redirect || 'index.php');
            } catch (error) {
                showToast(error?.message || 'No se pudo cerrar la sesión.', { type: 'error' });
                button.removeAttribute('disabled');
                delete button.dataset.busy;
            }
        });
    });
}
