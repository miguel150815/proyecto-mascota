import { getJSON, postJSON } from '../services/http.js';
import { closeModal } from '../modules/modal.js';
import { showToast } from '../ui/toast.js';
import {
    MONTHS_SHORT as MONTHS,
    SPECIES_ICONS as SPECIES_ICON,
    SPECIES_LABELS as SPECIES,
    ageLabel,
    escapeHtml,
    formatLongDate,
    formatTime,
    parseDate,
    todayISO,
    tomorrowISO,
} from '../utils/format.js';

const STATUS = {
    pendiente: { label: 'Pendiente', chip: 'warning' },
    confirmada: { label: 'Confirmada', chip: 'success' },
    en_curso: { label: 'En curso', chip: 'info' },
    completada: { label: 'Completada', chip: 'neutral' },
    cancelada: { label: 'Cancelada', chip: 'danger' },
    no_asistio: { label: 'No asistió', chip: 'danger' },
};
const VACCINE_STATUS = {
    aplicada: { label: 'Aplicada', chip: 'success' },
    programada: { label: 'Programada', chip: 'info' },
    vencida: { label: 'Vencida', chip: 'danger' },
};

const state = {
    data: null,
    catalogsReady: false,
};

const $ = (selector, root = document) => root.querySelector(selector);
const $$ = (selector, root = document) => Array.from(root.querySelectorAll(selector));

function setText(selector, value) {
    const node = $(selector);

    if (node) {
        node.textContent = value;
    }
}

function emptyState(icon, title, message) {
    return `
        <div class="empty-state">
            <span class="material-symbols-outlined" aria-hidden="true">${escapeHtml(icon)}</span>
            <strong>${escapeHtml(title)}</strong>
            <p>${escapeHtml(message)}</p>
        </div>
    `;
}

function handleAuthError(error) {
    if (error?.status === 401 || error?.status === 403) {
        window.location.assign('index.php?login=1');
        return true;
    }

    return false;
}

/* -------------------------------------------------------------------------
   Render
   ------------------------------------------------------------------------- */
function renderStats(stats) {
    setText('[data-kpi="mascotas"]', stats.mascotas ?? 0);
    setText('[data-kpi="citas"]', stats.citas_proximas ?? 0);
    setText('[data-kpi="vacunas"]', stats.vacunas_aplicadas ?? 0);

    const booster = $('[data-kpi="refuerzo"]');
    if (booster) {
        booster.textContent = stats.proximo_refuerzo ? formatLongDate(stats.proximo_refuerzo) : 'Sin refuerzos';
        booster.classList.add('kpi-value-date');
    }

    setText(
        '[data-kpi-meta="mascotas"]',
        (stats.mascotas ?? 0) === 1 ? 'Paciente registrado a tu nombre' : 'Pacientes registrados a tu nombre'
    );
    setText('[data-kpi-meta="citas"]', 'Consultas y controles programados');
    setText(
        '[data-kpi-meta="refuerzo"]',
        (stats.vacunas_por_vencer ?? 0) > 0
            ? `${stats.vacunas_por_vencer} vacuna(s) requieren atención`
            : 'Sin refuerzos urgentes este mes'
    );
    setText('[data-kpi-meta="vacunas"]', 'Certificados emitidos por la clínica');
}

function renderAppointments(appointments) {
    const container = $('[data-appointments]');

    if (!container) {
        return;
    }

    if (!appointments || appointments.length === 0) {
        container.innerHTML = emptyState(
            'event_available',
            'No tienes citas próximas',
            'Agenda una consulta y nuestro equipo confirmará la disponibilidad.'
        );
        return;
    }

    container.innerHTML = appointments.map((appointment) => {
        const date = parseDate(appointment.fecha_hora);
        const status = STATUS[appointment.estado] || { label: appointment.estado, chip: 'neutral' };
        const day = date ? String(date.getDate()).padStart(2, '0') : '—';
        const month = date ? MONTHS[date.getMonth()] : '';

        return `
            <article class="appointment-item">
                <div class="appointment-date" aria-hidden="true">
                    <strong>${day}</strong>
                    <span>${month}</span>
                </div>
                <div class="appointment-main">
                    <div class="appointment-top">
                        <h4>${escapeHtml(appointment.mascota)}</h4>
                        <span class="chip chip-${status.chip}">${escapeHtml(status.label)}</span>
                    </div>
                    <div class="appointment-meta">
                        <span><span class="material-symbols-outlined">schedule</span>${escapeHtml(formatTime(appointment.fecha_hora))} · ${Number(appointment.duracion_minutos) || 30} min</span>
                        <span><span class="material-symbols-outlined">medical_services</span>${escapeHtml(appointment.servicio)}</span>
                        <span><span class="material-symbols-outlined">location_on</span>${escapeHtml(appointment.sede)}</span>
                        <span><span class="material-symbols-outlined">stethoscope</span>${escapeHtml(appointment.especialista)}</span>
                    </div>
                    ${appointment.motivo ? `<p class="appointment-note">${escapeHtml(appointment.motivo)}</p>` : ''}
                </div>
            </article>
        `;
    }).join('');
}

function renderPets(pets) {
    const container = $('[data-pets]');

    if (!container) {
        return;
    }

    if (!pets || pets.length === 0) {
        container.innerHTML = emptyState(
            'pets',
            'Aún no hay mascotas',
            'Contacta a la clínica para registrar el perfil de tu mascota.'
        );
        return;
    }

    container.innerHTML = `<div class="pet-list">${pets.map((pet) => {
        const species = SPECIES[pet.especie] || 'Otro';
        const icon = SPECIES_ICON[pet.especie] || '🐾';
        const photo = pet.foto_url
            ? `<img class="pet-photo" src="${escapeHtml(pet.foto_url)}" alt="${escapeHtml(pet.nombre)}" loading="lazy" data-pet-photo data-species="${escapeHtml(pet.especie)}">`
            : `<span class="pet-avatar" aria-hidden="true">${icon}</span>`;

        const weight = pet.peso_kg !== null && pet.peso_kg !== undefined
            ? `<span><span class="material-symbols-outlined">monitor_weight</span>${Number(pet.peso_kg).toFixed(1)} kg</span>`
            : '';

        const chip = pet.microchip
            ? `<span><span class="material-symbols-outlined">memory</span>${escapeHtml(pet.microchip)}</span>`
            : '';

        const sede = pet.sede
            ? `<span><span class="material-symbols-outlined">location_on</span>${escapeHtml(pet.sede)}</span>`
            : '';

        return `
            <article class="pet-card">
                ${photo}
                <div class="pet-body">
                    <div class="pet-title">
                        <h3>${escapeHtml(pet.nombre)}</h3>
                        <span class="chip chip-purple">${escapeHtml(species)}</span>
                    </div>
                    <p class="pet-subtitle">${escapeHtml(pet.raza || 'Raza no registrada')} · ${escapeHtml(ageLabel(pet.fecha_nacimiento))}</p>
                    <div class="pet-facts">${weight}${chip}${sede}</div>
                </div>
            </article>
        `;
    }).join('')}</div>`;

    $$('img[data-pet-photo]', container).forEach((image) => {
        image.addEventListener('error', () => {
            const avatar = document.createElement('span');
            avatar.className = 'pet-avatar';
            avatar.setAttribute('aria-hidden', 'true');
            avatar.textContent = SPECIES_ICON[image.dataset.species] || '🐾';
            image.replaceWith(avatar);
        }, { once: true });
    });
}

function renderVaccines(vaccines) {
    const container = $('[data-vaccines]');

    if (!container) {
        return;
    }

    setText('[data-vaccine-count]', `${vaccines?.length ?? 0} registro(s)`);

    if (!vaccines || vaccines.length === 0) {
        container.innerHTML = emptyState(
            'vaccines',
            'Sin vacunas registradas',
            'Las dosis aplicadas en la clínica aparecerán aquí con su certificado.'
        );
        return;
    }

    const rows = vaccines.map((vaccine) => {
        const status = VACCINE_STATUS[vaccine.estado] || { label: vaccine.estado, chip: 'neutral' };
        const days = vaccine.dias_para_refuerzo;
        const daysNumber = days === null || days === undefined ? null : Number(days);
        let refuerzoClass = '';
        let refuerzoNote = '';

        if (daysNumber !== null) {
            if (daysNumber < 0) {
                refuerzoClass = 'is-overdue';
                refuerzoNote = `Vencido hace ${Math.abs(daysNumber)} día(s)`;
            } else if (daysNumber <= 30) {
                refuerzoClass = 'is-soon';
                refuerzoNote = `En ${daysNumber} día(s)`;
            }
        }

        return `
            <tr>
                <td>
                    <span class="vaccine-name">${escapeHtml(vaccine.vacuna)}</span>
                    <span class="vaccine-code">${escapeHtml(vaccine.certificado_codigo)}</span>
                </td>
                <td>${escapeHtml(vaccine.mascota)}</td>
                <td class="cell-muted">${escapeHtml(formatLongDate(vaccine.fecha_aplicacion))}</td>
                <td>
                    <span class="vaccine-refuerzo ${refuerzoClass}">${escapeHtml(formatLongDate(vaccine.proximo_refuerzo))}</span>
                    ${refuerzoNote ? `<span class="vaccine-code">${escapeHtml(refuerzoNote)}</span>` : ''}
                </td>
                <td><span class="chip chip-${status.chip}">${escapeHtml(status.label)}</span></td>
            </tr>
        `;
    }).join('');

    container.innerHTML = `
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th scope="col">Vacuna</th>
                        <th scope="col">Mascota</th>
                        <th scope="col">Aplicada</th>
                        <th scope="col">Refuerzo</th>
                        <th scope="col">Estado</th>
                    </tr>
                </thead>
                <tbody>${rows}</tbody>
            </table>
        </div>
    `;
}

function renderProfile(tutor) {
    const container = $('[data-profile]');

    if (!container) {
        return;
    }

    const page = $('[data-client-page]');
    const name = page?.dataset.userName || '—';
    const email = page?.dataset.userEmail || '—';

    if (!tutor) {
        container.innerHTML = emptyState(
            'person_off',
            'Perfil incompleto',
            'Tu cuenta no tiene un perfil de tutor asociado. Contacta a la clínica.'
        );
        return;
    }

    container.innerHTML = `
        <dl class="profile-list">
            <div class="profile-row">
                <span class="material-symbols-outlined" aria-hidden="true">badge</span>
                <div class="profile-meta"><dt>Tutor</dt><dd>${escapeHtml(name)}</dd></div>
            </div>
            <div class="profile-row">
                <span class="material-symbols-outlined" aria-hidden="true">mail</span>
                <div class="profile-meta"><dt>Correo</dt><dd>${escapeHtml(email)}</dd></div>
            </div>
            <div class="profile-row">
                <span class="material-symbols-outlined" aria-hidden="true">fingerprint</span>
                <div class="profile-meta"><dt>Cédula</dt><dd>${escapeHtml(tutor.cedula || 'No registrada')}</dd></div>
            </div>
            <div class="profile-row">
                <span class="material-symbols-outlined" aria-hidden="true">home</span>
                <div class="profile-meta"><dt>Dirección</dt><dd>${escapeHtml(tutor.direccion || 'No registrada')}</dd></div>
            </div>
        </dl>
    `;
}

function renderDashboard() {
    const data = state.data;

    if (!data) {
        return;
    }

    renderStats(data.stats || {});
    renderAppointments(data.citas || []);
    renderPets(data.mascotas || []);
    renderVaccines(data.vacunas || []);
    renderProfile(data.tutor || null);
    populatePetOptions();
}

/* -------------------------------------------------------------------------
   Catálogos y agenda
   ------------------------------------------------------------------------- */
function fillSelect(select, items, placeholder, labelFn) {
    if (!select) {
        return;
    }

    select.innerHTML = `<option value="">${escapeHtml(placeholder)}</option>${items.map((item) => (
        `<option value="${escapeHtml(item.id)}">${escapeHtml(labelFn(item))}</option>`
    )).join('')}`;
}

function populatePetOptions() {
    const select = $('[data-select-pet]');

    if (!select || !state.data) {
        return;
    }

    const pets = state.data.mascotas || [];
    const previous = select.value;

    fillSelect(select, pets, pets.length ? 'Selecciona una mascota' : 'No hay mascotas registradas', (pet) => (
        `${pet.nombre} · ${SPECIES[pet.especie] || 'Otro'}`
    ));

    if (previous) {
        select.value = previous;
    }
}

function updateBookingReady() {
    const submit = $('[data-booking-submit]');
    const hasPets = (state.data?.mascotas?.length ?? 0) > 0;

    if (submit) {
        const ready = state.catalogsReady && hasPets;
        submit.disabled = !ready;
        submit.textContent = ready ? 'Confirmar solicitud' : 'Cargando disponibilidad…';
    }
}

async function loadCatalogs() {
    const serviceSelect = $('[data-select-service]');
    const sedeSelect = $('[data-select-sede]');
    const specialistSelect = $('[data-select-specialist]');
    const feedback = $('[data-client-booking-form] [data-form-feedback]');

    try {
        const [servicesResponse, sedesResponse, specialistsResponse] = await Promise.all([
            getJSON('public/servicios'),
            getJSON('public/sedes'),
            getJSON('public/especialistas'),
        ]);

        const services = servicesResponse?.data?.items || [];
        const sedes = sedesResponse?.data?.sedes || [];
        const specialists = specialistsResponse?.data?.especialistas || [];

        fillSelect(serviceSelect, services, 'Selecciona un servicio', (service) => service.nombre);
        fillSelect(sedeSelect, sedes, 'Selecciona una sede', (sede) => sede.nombre);
        fillSelect(
            specialistSelect,
            specialists.filter((specialist) => specialist.estado !== 'inactivo'),
            'Sin preferencia',
            (specialist) => `${specialist.nombre} — ${specialist.especialidad}`
        );

        // Duración y precio orientativos por servicio.
        services.forEach((service) => {
            const option = serviceSelect?.querySelector(`option[value="${service.id}"]`);

            if (option) {
                const price = service.precio_usd !== null && service.precio_usd !== undefined
                    ? ` · Desde $${Number(service.precio_usd).toFixed(2)}`
                    : '';
                option.dataset.hint = `Duración estimada: ${service.duracion_minutos} min${price}`;
            }
        });

        state.catalogsReady = true;
        updateBookingReady();
    } catch (error) {
        if (handleAuthError(error)) {
            return;
        }

        if (feedback) {
            feedback.hidden = false;
            feedback.textContent = 'No se pudieron cargar los servicios disponibles. Recarga la página.';
            feedback.classList.add('is-error');
        }

        if (serviceSelect) {
            serviceSelect.innerHTML = '<option value="">Servicios no disponibles</option>';
        }
        if (sedeSelect) {
            sedeSelect.innerHTML = '<option value="">Sedes no disponibles</option>';
        }
        if (specialistSelect) {
            specialistSelect.innerHTML = '<option value="">Sin preferencia</option>';
        }

        updateBookingReady();
    }
}

function initBookingForm() {
    const form = $('[data-client-booking-form]');

    if (!form) {
        return;
    }

    const dateInput = $('[data-booking-date]', form);
    const serviceSelect = $('[data-select-service]', form);
    const feedback = $('[data-form-feedback]', form);
    const hint = $('[data-booking-hint]', form);
    const submit = $('[data-booking-submit]', form);

    if (dateInput) {
        dateInput.min = todayISO();
        dateInput.value = tomorrowISO();
    }

    if (submit) {
        submit.disabled = true;
    }

    serviceSelect?.addEventListener('change', () => {
        if (!hint) {
            return;
        }

        const option = serviceSelect.selectedOptions[0];
        const text = option?.dataset?.hint || '';

        hint.hidden = text === '';
        hint.textContent = text;
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        if (feedback) {
            feedback.hidden = true;
            feedback.classList.remove('is-success');
        }

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        const formData = new FormData(form);
        const payload = {
            mascota_id: Number(formData.get('mascota_id')),
            servicio_id: Number(formData.get('servicio_id')),
            sede_id: Number(formData.get('sede_id')),
            especialista_id: formData.get('especialista_id') ? Number(formData.get('especialista_id')) : null,
            fecha: formData.get('fecha'),
            hora: formData.get('hora'),
            motivo: String(formData.get('motivo') || '').trim(),
        };

        submit.disabled = true;
        submit.textContent = 'Enviando solicitud…';

        try {
            const response = await postJSON('cliente/citas', payload);
            const cita = response?.data;

            showToast(
                `Cita solicitada para el ${formatLongDate(cita?.fecha_hora)} a las ${formatTime(cita?.fecha_hora)}.`,
                { type: 'success' }
            );

            closeModal($('#clientBookingModal'));
            form.reset();

            if (dateInput) {
                dateInput.value = tomorrowISO();
            }
            if (hint) {
                hint.hidden = true;
            }

            await loadDashboard();
        } catch (error) {
            if (handleAuthError(error)) {
                return;
            }

            if (feedback) {
                const fieldMessage = Object.values(error?.fieldErrors || {})[0];
                feedback.hidden = false;
                feedback.textContent = fieldMessage || error?.message || 'No se pudo registrar la cita. Intenta de nuevo.';
                feedback.classList.add('is-error');
            }
        } finally {
            updateBookingReady();
        }
    });
}

/* -------------------------------------------------------------------------
   Carga principal
   ------------------------------------------------------------------------- */
async function loadDashboard() {
    try {
        const response = await getJSON('cliente/resumen');
        state.data = response?.data || null;
        renderDashboard();
        updateBookingReady();
    } catch (error) {
        if (handleAuthError(error)) {
            return;
        }

        const container = $('[data-appointments]');

        if (container) {
            container.innerHTML = `
                <div class="inline-error" role="alert">
                    <span class="material-symbols-outlined" aria-hidden="true">error</span>
                    <div>${escapeHtml(error?.message || 'No se pudo cargar tu información.')}</div>
                </div>
            `;
        }

        showToast('No se pudo cargar el panel. Revisa tu conexión.', { type: 'error' });
    }
}

function boot() {
    if (!$('[data-client-page]')) {
        return;
    }

    initBookingForm();
    loadDashboard();
    loadCatalogs();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot, { once: true });
} else {
    boot();
}
