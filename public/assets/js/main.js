import { initModals } from './modules/modal.js';
import { initNavbar } from './modules/navbar.js';
import { initLoginForm } from './modules/login.js';
import { initBookingForm } from './modules/booking.js';
import { initAppShell } from './modules/app-shell.js';

function boot() {
    initModals();
    initNavbar();
    initLoginForm();
    initBookingForm();
    initAppShell();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot, { once: true });
} else {
    boot();
}
