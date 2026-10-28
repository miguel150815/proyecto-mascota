import { showToast } from '../ui/toast.js';

/** WhatsApp de la clínica (formato internacional, sin +). */
const CLINIC_WHATSAPP = '584129607767';

function todayISO() {
    const now = new Date();
    const offset = now.getTimezoneOffset();
    return new Date(now.getTime() - offset * 60000).toISOString().slice(0, 10);
}

/**
 * Solicitud de cita desde la landing.
 * Envía la solicitud prellenada por WhatsApp; los pacientes registrados
 * agendan directamente desde su panel.
 */
export function initBookingForm() {
    const form = document.querySelector('[data-booking-form]');

    if (!form) {
        return;
    }

    const serviceSelect = form.querySelector('#bookingService');
    const doctorInput = form.querySelector('#bookingDoctor');
    const dateInput = form.querySelector('#bookingDate');
    const feedback = form.querySelector('[data-form-feedback]');

    if (dateInput) {
        dateInput.min = todayISO();
    }

    document.addEventListener('booking:preselect', (event) => {
        const { service = null, doctor = null } = event.detail || {};

        if (doctor && doctorInput) {
            doctorInput.value = doctor;
        }

        if (service && serviceSelect) {
            const exists = Array.from(serviceSelect.options).some((option) => option.value === service);
            if (exists) {
                serviceSelect.value = service;
            }
        }
    });

    form.addEventListener('submit', (event) => {
        event.preventDefault();

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        const payload = Object.fromEntries(new FormData(form).entries());
        const message = [
            'Hola, quiero solicitar una cita en El Placer de la Mascota.',
            '',
            `Tutor: ${payload.tutor}`,
            `Teléfono: ${payload.telefono}`,
            `Mascota: ${payload.mascota} (${payload.especie})`,
            `Servicio: ${payload.servicio}`,
            `Sede: ${payload.sede}`,
            `Fecha preferida: ${payload.fecha}`,
            payload.especialista ? `Especialista: ${payload.especialista}` : '',
        ].filter(Boolean).join('\n');

        window.open(
            `https://wa.me/${CLINIC_WHATSAPP}?text=${encodeURIComponent(message)}`,
            '_blank',
            'noopener'
        );

        if (feedback) {
            feedback.hidden = false;
            feedback.classList.remove('is-error');
            feedback.classList.add('is-success');
            feedback.textContent = 'Abrimos WhatsApp con tu solicitud. Envía el mensaje para confirmar la cita.';
        }

        showToast('Solicitud preparada en WhatsApp.', { type: 'success' });
    });
}
