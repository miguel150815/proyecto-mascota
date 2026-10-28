let region = null;

function getRegion() {
    if (region && document.body.contains(region)) {
        return region;
    }

    region = document.createElement('div');
    region.className = 'toast-region';
    region.setAttribute('role', 'status');
    region.setAttribute('aria-live', 'polite');
    document.body.appendChild(region);

    return region;
}

/**
 * Muestra una notificación no bloqueante.
 */
export function showToast(message, { type = 'info', duration = 5000 } = {}) {
    const container = getRegion();
    const toast = document.createElement('div');

    toast.className = `toast toast--${type}`;
    toast.textContent = message;
    container.appendChild(toast);

    const remove = () => {
        toast.classList.add('is-leaving');
        window.setTimeout(() => toast.remove(), 180);
    };

    window.setTimeout(remove, duration);

    return remove;
}
