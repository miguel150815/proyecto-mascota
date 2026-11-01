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
   Renderizado de Secciones
   ------------------------------------------------------------------------- */
function renderStats(stats, historial) {
    setText('[data-kpi="mascotas"]', stats.mascotas ?? 0);
    setText('[data-kpi="citas"]', stats.citas_proximas ?? 0);
    setText('[data-kpi="vacunas"]', stats.vacunas_aplicadas ?? 0);
    setText('[data-kpi="historial-count"]', historial?.length ?? 0);

    const booster = $('[data-kpi="refuerzo"]');
    if (booster) {
        booster.textContent = stats.proximo_refuerzo ? formatLongDate(stats.proximo_refuerzo) : 'Sin refuerzos';
        booster.classList.add('kpi-value-date');
    }

    setText(
        '[data-kpi-meta="mascotas"]',
        (stats.mascotas ?? 0) === 1 ? '1 mascota registrada' : `${stats.mascotas ?? 0} mascotas registradas`
    );
    setText('[data-kpi-meta="citas"]', 'Consultas activas');
    setText(
        '[data-kpi-meta="refuerzo"]',
        (stats.vacunas_por_vencer ?? 0) > 0
            ? `${stats.vacunas_por_vencer} vacuna(s) por vencer`
            : 'Sin refuerzos pendientes'
    );
}

function renderAppointments(appointments) {
    const container = $('[data-appointments]');
    if (!container) return;

    if (!appointments || appointments.length === 0) {
        container.innerHTML = emptyState(
            'event_available',
            'No tienes citas programadas',
            'Agenda una consulta médica o estética cuando lo necesites con el botón superior.'
        );
        return;
    }

    const items = appointments.map((cita) => {
        const parsed = parseDate(cita.fecha_hora);
        const day = parsed ? parsed.getDate() : '—';
        const month = parsed ? MONTHS[parsed.getMonth()] : '';
        const time = formatTime(cita.fecha_hora);
        const status = STATUS[cita.estado] || { label: cita.estado, chip: 'neutral' };
        const petSpeciesIcon = SPECIES_ICON[cita.especie] || '🐾';

        return `
            <article class="appointment-card">
                <div class="calendar-pill" aria-hidden="true">
                    <span class="calendar-month">${escapeHtml(month)}</span>
                    <span class="calendar-day">${escapeHtml(day)}</span>
                </div>
                <div class="appointment-body">
                    <div class="appointment-top">
                        <div class="appointment-title-wrap">
                            <h3>${escapeHtml(cita.servicio)}</h3>
                            <span class="appointment-pet">
                                <span class="appointment-pet-badge" aria-hidden="true">${petSpeciesIcon}</span>
                                <strong>${escapeHtml(cita.mascota)}</strong>
                            </span>
                        </div>
                        <span class="chip chip-${status.chip}">${escapeHtml(status.label)}</span>
                    </div>
                    <div class="appointment-meta">
                        <span><span class="material-symbols-outlined">schedule</span>${escapeHtml(time)} (${cita.duracion_minutos} min)</span>
                        <span><span class="material-symbols-outlined">stethoscope</span>${escapeHtml(cita.especialista)}</span>
                        <span><span class="material-symbols-outlined">location_on</span>${escapeHtml(cita.sede)}</span>
                    </div>
                </div>
            </article>
        `;
    }).join('');

    container.innerHTML = `<div class="appointment-list">${items}</div>`;
}

function renderPetsPreview(pets) {
    const container = $('[data-pets-preview]');
    if (!container) return;

    if (!pets || pets.length === 0) {
        container.innerHTML = emptyState(
            'pets',
            'Aún no hay mascotas',
            'Registra a tu primera mascota para gestionar sus citas y vacunas.'
        );
        return;
    }

    container.innerHTML = `<div class="pet-list">${pets.slice(0, 3).map((pet) => {
        const species = SPECIES[pet.especie] || 'Otro';
        const icon = SPECIES_ICON[pet.especie] || '🐾';
        const photo = pet.foto_url
            ? `<img class="pet-photo" src="${escapeHtml(pet.foto_url)}" alt="${escapeHtml(pet.nombre)}" loading="lazy">`
            : `<span class="pet-avatar" aria-hidden="true">${icon}</span>`;

        return `
            <article class="pet-card">
                ${photo}
                <div class="pet-body">
                    <div class="pet-title">
                        <h3>${escapeHtml(pet.nombre)}</h3>
                        <span class="chip chip-purple">${escapeHtml(species)}</span>
                    </div>
                    <p class="pet-subtitle">${escapeHtml(pet.raza || 'Raza no registrada')} · ${escapeHtml(ageLabel(pet.fecha_nacimiento))}</p>
                </div>
            </article>
        `;
    }).join('')}</div>`;
}

function renderPetsFull(pets) {
    const container = $('[data-pets-full]');
    if (!container) return;

    if (!pets || pets.length === 0) {
        container.innerHTML = `
            <div class="empty-state" style="padding: 3rem 1.5rem;">
                <span class="material-symbols-outlined" style="font-size: 3rem;" aria-hidden="true">pets</span>
                <h3>No tienes mascotas registradas</h3>
                <p>Agrega a tu perro, gato u otro animal de compañía para llevar su historial clínico.</p>
                <button type="button" class="btn btn-primary" data-modal-target="addPetModal" style="margin-top: 1rem;">
                    + Registrar mi primera mascota
                </button>
            </div>
        `;
        return;
    }

    container.innerHTML = `
        <div class="pet-grid-cards">
            ${pets.map((pet) => {
                const species = SPECIES[pet.especie] || 'Otro';
                const icon = SPECIES_ICON[pet.especie] || '🐾';
                const photo = pet.foto_url
                    ? `<img class="pet-photo-lg" src="${escapeHtml(pet.foto_url)}" alt="${escapeHtml(pet.nombre)}" loading="lazy">`
                    : `<span class="pet-avatar-lg" aria-hidden="true">${icon}</span>`;

                const weight = pet.peso_kg !== null && pet.peso_kg !== undefined
                    ? `<span><span class="material-symbols-outlined">monitor_weight</span>${Number(pet.peso_kg).toFixed(1)} kg</span>`
                    : '';

                const chip = pet.microchip
                    ? `<span><span class="material-symbols-outlined">memory</span>Microchip: ${escapeHtml(pet.microchip)}</span>`
                    : '';

                const sede = pet.sede
                    ? `<span><span class="material-symbols-outlined">location_on</span>${escapeHtml(pet.sede)}</span>`
                    : '';

                return `
                    <article class="pet-detail-card">
                        <div class="pet-detail-header">
                            ${photo}
                            <div>
                                <h3>${escapeHtml(pet.nombre)}</h3>
                                <span class="chip chip-purple">${escapeHtml(species)}</span>
                            </div>
                        </div>
                        <div class="pet-detail-body">
                            <p><strong>Raza:</strong> ${escapeHtml(pet.raza || 'Mestizo / No especificada')}</p>
                            <p><strong>Edad:</strong> ${escapeHtml(ageLabel(pet.fecha_nacimiento))}</p>
                            <div class="pet-facts" style="margin-top: 0.75rem;">
                                ${weight}
                                ${chip}
                                ${sede}
                            </div>
                        </div>
                        <div class="pet-detail-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-modal-target="clientBookingModal">
                                📅 Agendar cita
                            </button>
                        </div>
                    </article>
                `;
            }).join('')}
        </div>
    `;
}

function renderVaccines(vaccines) {
    const container = $('[data-vaccines]');
    if (!container) return;

    setText('[data-vaccine-count]', `${vaccines?.length ?? 0} vacuna(s)`);

    if (!vaccines || vaccines.length === 0) {
        container.innerHTML = emptyState(
            'vaccines',
            'Sin vacunas registradas',
            'Las dosis aplicadas en la clínica aparecerán aquí con su certificado de inmunización.'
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
                <td><strong>${escapeHtml(vaccine.mascota)}</strong></td>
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
                        <th scope="col">Vacuna & Certificado</th>
                        <th scope="col">Mascota</th>
                        <th scope="col">Aplicada el</th>
                        <th scope="col">Próximo Refuerzo</th>
                        <th scope="col">Estado</th>
                    </tr>
                </thead>
                <tbody>${rows}</tbody>
            </table>
        </div>
    `;
}

function renderHistory(historial) {
    const container = $('[data-client-history]');
    if (!container) return;

    if (!historial || historial.length === 0) {
        container.innerHTML = emptyState(
            'history',
            'Sin servicios previos registrados',
            'Cuando tus mascotas asistan a sus consultas y tratamientos completados, verás su historial aquí.'
        );
        return;
    }

    const rows = historial.map((item) => {
        const status = STATUS[item.estado] || { label: item.estado, chip: 'neutral' };
        const icon = SPECIES_ICON[item.especie] || '🐾';

        return `
            <tr>
                <td>
                    <strong>${escapeHtml(formatLongDate(item.fecha_hora))}</strong>
                    <div class="cell-muted">${escapeHtml(formatTime(item.fecha_hora))}</div>
                </td>
                <td>
                    <span aria-hidden="true">${icon}</span>
                    <strong>${escapeHtml(item.mascota)}</strong>
                </td>
                <td>
                    <strong>${escapeHtml(item.servicio)}</strong>
                    <div class="cell-muted">${escapeHtml(item.categoria === 'medico' ? 'Atención Médica' : 'Área Estética')}</div>
                </td>
                <td>
                    <div>${escapeHtml(item.especialista)}</div>
                    <div class="cell-muted">${escapeHtml(item.especialidad)}</div>
                </td>
                <td>${escapeHtml(item.sede)}</td>
                <td><span class="chip chip-${status.chip}">${escapeHtml(status.label)}</span></td>
            </tr>
        `;
    }).join('');

    container.innerHTML = `
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th scope="col">Fecha</th>
                        <th scope="col">Mascota</th>
                        <th scope="col">Servicio</th>
                        <th scope="col">Especialista</th>
                        <th scope="col">Sede</th>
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
    if (!container) return;

    const page = $('[data-client-page]');
    const name = page?.dataset.userName || '—';
    const email = page?.dataset.userEmail || '—';

    if (!tutor) {
        container.innerHTML = emptyState(
            'person_off',
            'Perfil incompleto',
            'Tu cuenta no tiene un perfil de tutor asociado.'
        );
        return;
    }

    container.innerHTML = `
        <dl class="profile-list">
            <div class="profile-row">
                <span class="material-symbols-outlined" aria-hidden="true">badge</span>
                <div class="profile-meta"><dt>Nombre y Apellido</dt><dd>${escapeHtml(name)}</dd></div>
            </div>
            <div class="profile-row">
                <span class="material-symbols-outlined" aria-hidden="true">mail</span>
                <div class="profile-meta"><dt>Correo Electrónico</dt><dd>${escapeHtml(email)}</dd></div>
            </div>
            <div class="profile-row">
                <span class="material-symbols-outlined" aria-hidden="true">fingerprint</span>
                <div class="profile-meta"><dt>Cédula de Identidad</dt><dd>${escapeHtml(tutor.cedula || 'No registrada')}</dd></div>
            </div>
            <div class="profile-row">
                <span class="material-symbols-outlined" aria-hidden="true">home</span>
                <div class="profile-meta"><dt>Dirección de Domicilio</dt><dd>${escapeHtml(tutor.direccion || 'No registrada')}</dd></div>
            </div>
        </dl>
    `;
}

function renderDashboard() {
    const data = state.data;
    if (!data) return;

    renderStats(data.stats || {}, data.historial || []);
    renderAppointments(data.citas || []);
    renderPetsPreview(data.mascotas || []);
    renderPetsFull(data.mascotas || []);
    renderVaccines(data.vacunas || []);
    renderHistory(data.historial || []);
    renderProfile(data.tutor || null);
    populatePetOptions();
}

/* -------------------------------------------------------------------------
   Catálogos y Formulario de Cita
   ------------------------------------------------------------------------- */
function populatePetOptions() {
    const select = $('#clientBookingPet') || $('[data-select-pet]') || $('#bookingPetId');
    if (!select) return;

    const pets = state.data?.mascotas || [];
    select.innerHTML = '';

    if (pets.length === 0) {
        const option = document.createElement('option');
        option.value = '';
        option.textContent = 'No tienes mascotas registradas. Agrega una primero.';
        select.appendChild(option);
        return;
    }

    const defaultOption = document.createElement('option');
    defaultOption.value = '';
    defaultOption.textContent = 'Selecciona una mascota…';
    select.appendChild(defaultOption);

    pets.forEach((pet) => {
        const option = document.createElement('option');
        option.value = String(pet.id);
        const espLabel = SPECIES[pet.especie] || pet.especie;
        const breed = pet.raza ? ` - ${pet.raza}` : '';
        option.textContent = `${pet.nombre} (${espLabel}${breed})`;
        select.appendChild(option);
    });

    if (pets.length === 1) {
        select.value = String(pets[0].id);
    }
}

async function loadCatalogs() {
    try {
        const [servicesRes, specialistsRes, sedesRes] = await Promise.all([
            getJSON('public/servicios'),
            getJSON('public/especialistas'),
            getJSON('public/sedes'),
        ]);

        const serviceSelect = $('#clientBookingService') || $('[data-select-service]') || $('#bookingServiceId');
        if (serviceSelect) {
            serviceSelect.innerHTML = '<option value="">Selecciona un servicio…</option>';
            (servicesRes?.data?.items || []).forEach((srv) => {
                const opt = document.createElement('option');
                opt.value = String(srv.id);
                opt.textContent = `${srv.nombre} (${srv.duracion_minutos} min - $${srv.precio_usd || '0'})`;
                serviceSelect.appendChild(opt);
            });
        }

        const specialistSelect = $('#clientBookingSpecialist') || $('[data-select-specialist]') || $('#bookingSpecialistId');
        if (specialistSelect) {
            specialistSelect.innerHTML = '<option value="">Sin preferencia (cualquier especialista disponible)</option>';
            (specialistsRes?.data?.especialistas || []).forEach((esp) => {
                const opt = document.createElement('option');
                opt.value = String(esp.id);
                opt.textContent = `${esp.nombre} — ${esp.especialidad}`;
                specialistSelect.appendChild(opt);
            });
        }

        const sedeSelect = $('#clientBookingSede') || $('[data-select-sede]') || $('#bookingSedeId');
        if (sedeSelect) {
            sedeSelect.innerHTML = '<option value="">Selecciona una sede…</option>';
            const sedesList = sedesRes?.data?.sedes || [];
            sedesList.forEach((sede) => {
                const opt = document.createElement('option');
                opt.value = String(sede.id);
                opt.textContent = `${sede.nombre} (${sede.telefono || sede.direccion})`;
                sedeSelect.appendChild(opt);
            });
            if (sedesList.length > 0) {
                sedeSelect.value = String(sedesList[0].id);
            }
        }

        const dateInput = $('#clientBookingDate') || $('[data-booking-date]') || $('#bookingDate');
        if (dateInput) {
            dateInput.min = todayISO();
            if (!dateInput.value) {
                dateInput.value = tomorrowISO();
            }
        }

        state.catalogsReady = true;
    } catch (err) {
        console.error('Error cargando catálogos:', err);
    }
}

function initBookingForm() {
    const form = $('[data-client-booking-form]');
    if (!form) return;

    document.querySelectorAll('[data-modal-target="clientBookingModal"]').forEach((btn) => {
        btn.addEventListener('click', () => {
            populatePetOptions();
        });
    });

    const dateInput = form.querySelector('#clientBookingDate') || form.querySelector('[data-booking-date]');
    if (dateInput && !dateInput.min) {
        dateInput.min = todayISO();
    }

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const submit = form.querySelector('[data-booking-submit]');
        const feedback = form.querySelector('[data-form-feedback]') || form.querySelector('[data-booking-feedback]');

        if (feedback) {
            feedback.hidden = true;
            feedback.textContent = '';
            feedback.classList.remove('is-error', 'is-success');
        }

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        const payload = Object.fromEntries(new FormData(form).entries());
        submit?.setAttribute('disabled', 'disabled');

        try {
            await postJSON('cliente/citas', payload);
            showToast('¡Cita solicitada con éxito!', { type: 'success' });
            closeModal($('#clientBookingModal'));
            form.reset();
            if (dateInput) dateInput.value = tomorrowISO();
            await loadDashboard();
        } catch (err) {
            if (feedback) {
                feedback.hidden = false;
                feedback.textContent = err?.message || 'Error al agendar cita.';
                feedback.classList.add('is-error');
            }
            showToast(err?.message || 'Error al agendar cita.', { type: 'error' });
        } finally {
            submit?.removeAttribute('disabled');
        }
    });
}

function initAddPetForm() {
    const form = $('[data-add-pet-form]');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const submit = form.querySelector('[data-pet-submit]');
        const feedback = form.querySelector('[data-pet-feedback]');

        if (feedback) feedback.hidden = true;

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        const payload = Object.fromEntries(new FormData(form).entries());
        submit?.setAttribute('disabled', 'disabled');

        try {
            const res = await postJSON('cliente/mascotas', payload);
            showToast(`¡Mascota ${payload.nombre} agregada con éxito!`, { type: 'success' });
            closeModal($('#addPetModal'));
            form.reset();
            await loadDashboard();
        } catch (err) {
            if (feedback) {
                feedback.hidden = false;
                feedback.textContent = err?.message || 'Error al registrar la mascota.';
                feedback.classList.add('is-error');
            }
        } finally {
            submit?.removeAttribute('disabled');
        }
    });
}

async function loadDashboard() {
    try {
        const response = await getJSON('cliente/resumen');
        state.data = response?.data || null;
        renderDashboard();
        updateBookingReady();
    } catch (error) {
        if (handleAuthError(error)) return;
        showToast('No se pudo cargar la información.', { type: 'error' });
    }
}

function boot() {
    if (!$('[data-client-page]')) return;
    initBookingForm();
    initAddPetForm();
    loadDashboard();
    loadCatalogs();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot, { once: true });
} else {
    boot();
}
