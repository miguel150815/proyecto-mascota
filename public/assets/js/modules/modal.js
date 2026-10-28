const FOCUSABLE = [
    'a[href]',
    'button:not([disabled])',
    'textarea:not([disabled])',
    'input:not([disabled]):not([type="hidden"])',
    'select:not([disabled])',
    '[tabindex]:not([tabindex="-1"])',
].join(',');

const lastFocused = new WeakMap();

function openModals() {
    return Array.from(document.querySelectorAll('[data-modal].is-open'));
}

function syncBodyLock() {
    document.body.classList.toggle('is-locked', openModals().length > 0);
}

export function openModal(modal) {
    if (!(modal instanceof HTMLElement)) {
        return;
    }

    lastFocused.set(modal, document.activeElement);
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    syncBodyLock();

    window.requestAnimationFrame(() => {
        const focusable = modal.querySelector(FOCUSABLE);
        if (focusable) {
            focusable.focus();
        }
    });
}

export function closeModal(modal) {
    if (!(modal instanceof HTMLElement) || !modal.classList.contains('is-open')) {
        return;
    }

    modal.classList.remove('is-open', 'active');
    modal.setAttribute('aria-hidden', 'true');
    syncBodyLock();

    const previous = lastFocused.get(modal);
    if (previous instanceof HTMLElement && document.contains(previous)) {
        previous.focus();
    }
}

export function initModals() {
    document.addEventListener('click', (event) => {
        const opener = event.target.closest('[data-modal-target]');

        if (opener) {
            event.preventDefault();

            const { bookService, bookDoctor } = opener.dataset;

            if (bookService || bookDoctor) {
                document.dispatchEvent(new CustomEvent('booking:preselect', {
                    detail: { service: bookService || null, doctor: bookDoctor || null },
                }));
            }

            const modal = document.getElementById(opener.dataset.modalTarget);
            openModal(modal);
            return;
        }

        const closer = event.target.closest('[data-modal-close]');
        if (closer) {
            event.preventDefault();
            closeModal(closer.closest('[data-modal]'));
            return;
        }

        if (event.target.matches('[data-modal]')) {
            closeModal(event.target);
        }
    });

    document.addEventListener('keydown', (event) => {
        const open = openModals();
        if (open.length === 0) {
            return;
        }

        const modal = open[open.length - 1];

        if (event.key === 'Escape') {
            event.preventDefault();
            closeModal(modal);
            return;
        }

        if (event.key !== 'Tab') {
            return;
        }

        const focusable = Array.from(modal.querySelectorAll(FOCUSABLE))
            .filter((element) => element.offsetParent !== null);

        if (focusable.length === 0) {
            return;
        }

        const first = focusable[0];
        const last = focusable[focusable.length - 1];

        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    });
}
