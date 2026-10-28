import { getJSON } from '../services/http.js';
import { showToast } from '../ui/toast.js';
import {
    SPECIES_ICONS,
    SPECIES_LABELS,
    ageLabel,
    escapeHtml,
    formatLongDate,
    formatTime,
} from '../utils/format.js';

const STATUS = {
    pendiente: { label: 'Pendiente', chip: 'warning' },
    confirmada: { label: 'Confirmada', chip: 'success' },
    en_curso: { label: 'En curso', chip: 'info' },
    completada: { label: 'Completada', chip: 'neutral' },
    cancelada: { label: 'Cancelada', chip: 'danger' },
    no_asistio: { label: 'No asistió', chip: 'danger' },
};

const $ = (selector, root = document) => root.querySelector(selector);

function emptyState(icon, title, message) {
    return `
        <div class="empty-state">
            <span class="material-symbols-outlined" aria-hidden="true">${escapeHtml(icon)}</span>
            <strong>${escapeHtml(title)}</strong>
            <p>${escapeHtml(message)}</p>
        </div>
    `;
}

function inlineError(message) {
    return `
        <div class="inline-error" role="alert">
            <span class="material-symbols-outlined" aria-hidden="true">error</span>
            <div>${escapeHtml(message)}</div>
        </div>
    `;
}

function speciesIcon(species) {
    return SPECIES_ICONS[species] || '🐾';
}

function speciesLabel(species) {
    return SPECIES_LABELS[species] || 'Otro';
}

function handleAuthError(error) {
    if (error?.status === 401 || error?.status === 403) {
        window.location.assign('index.php?login=1');
        return true;
    }

    return false;
}

function renderStats(stats) {
    $('[data-kpi="citas"]').textContent = stats.citas_hoy ?? 0;
    $('[data-kpi="pacientes"]').textContent = stats.pacientes ?? 0;
    $('[data-kpi="vacunas"]').textContent = stats.vacunas_alerta ?? 0;
    $('[data-kpi="especialistas"]').textContent = stats.especialistas ?? 0;

    $('[data-kpi-meta="vacunas"]').textContent = `${stats.vacunas_mes ?? 0} dosis aplicadas este mes`;
    $('[data-kpi-meta="especialistas"]').textContent = 'Cuerpo médico activo';
}

function renderAgenda(agenda) {
    const container = $('[data-admin-agenda]');
    const counter = $('[data-agenda-count]');

    if (counter) {
        counter.textContent = `${agenda?.length ?? 0} cita(s)`;
    }

    if (!container) {
        return;
    }

    if (!agenda || agenda.length === 0) {
        container.innerHTML = emptyState(
            'event_available',
            'Sin citas para hoy',
            'La agenda del día está libre. Las nuevas reservas aparecerán aquí.'
        );
        return;
    }

    const rows = agenda.map((appointment) => {
        const status = STATUS[appointment.estado] || { label: appointment.estado, chip: 'neutral' };

        return `
            <tr>
                <td class="cell-time">${escapeHtml(formatTime(appointment.fecha_hora))}</td>
                <td>
                    <span class="patient-name">
                        <span aria-hidden="true">${speciesIcon(appointment.especie)}</span>
                        ${escapeHtml(appointment.mascota)}
                    </span>
                    <span class="cell-muted">${escapeHtml(speciesLabel(appointment.especie))}</span>
                </td>
                <td>
                    ${escapeHtml(appointment.tutor)}
                    <span class="cell-muted">${escapeHtml(appointment.tutor_telefono || 'Sin teléfono')}</span>
                </td>
                <td>
                    ${escapeHtml(appointment.servicio)}
                    <span class="cell-muted">${escapeHtml(appointment.sede)}</span>
                </td>
                <td>
                    ${escapeHtml(appointment.especialista)}
                    <span class="cell-muted">${Number(appointment.duracion_minutos) || 30} min</span>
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
                        <th scope="col">Hora</th>
                        <th scope="col">Paciente</th>
                        <th scope="col">Tutor</th>
                        <th scope="col">Servicio / sede</th>
                        <th scope="col">Especialista</th>
                        <th scope="col">Estado</th>
                    </tr>
                </thead>
                <tbody>${rows}</tbody>
            </table>
        </div>
    `;
}

function renderAlerts(alerts) {
    const container = $('[data-admin-alerts]');

    if (!container) {
        return;
    }

    if (!alerts || alerts.length === 0) {
        container.innerHTML = emptyState(
            'task_alt',
            'Sin alertas pendientes',
            'Todas las vacunas están al día en los próximos 30 días.'
        );
        return;
    }

    container.innerHTML = `<div class="alert-list">${alerts.map((alert) => {
        const days = Number(alert.dias);
        const overdue = days < 0;
        const chip = overdue ? 'danger' : (days <= 7 ? 'warning' : 'info');
        const dueText = overdue
            ? `Vencida hace ${Math.abs(days)} día(s)`
            : (days === 0 ? 'Vence hoy' : `En ${days} día(s)`);

        return `
            <article class="alert-item">
                <span class="alert-icon${overdue ? ' is-overdue' : ''}" aria-hidden="true">
                    <span class="material-symbols-outlined">vaccines</span>
                </span>
                <div class="alert-body">
                    <strong>${escapeHtml(alert.mascota)} · ${escapeHtml(alert.vacuna)}</strong>
                    <span>${escapeHtml(alert.tutor)} · ${escapeHtml(alert.tutor_telefono || 'Sin teléfono')}</span>
                </div>
                <div class="alert-due">
                    <span class="chip chip-${chip}">${escapeHtml(dueText)}</span>
                    <small>${escapeHtml(formatLongDate(alert.proximo_refuerzo))}</small>
                </div>
            </article>
        `;
    }).join('')}</div>`;
}

function renderPatients(patients) {
    const container = $('[data-admin-patients]');

    if (!container) {
        return;
    }

    if (!patients || patients.length === 0) {
        container.innerHTML = emptyState(
            'pets',
            'Sin pacientes registrados',
            'Los nuevos pacientes aparecerán en este listado.'
        );
        return;
    }

    const rows = patients.map((patient) => `
        <tr>
            <td>
                <span class="patient-name">
                    <span aria-hidden="true">${speciesIcon(patient.especie)}</span>
                    ${escapeHtml(patient.nombre)}
                </span>
                <span class="cell-muted">${escapeHtml(patient.raza || 'Raza no registrada')}</span>
            </td>
            <td>${escapeHtml(patient.tutor)}</td>
            <td>${escapeHtml(speciesLabel(patient.especie))}</td>
            <td class="cell-muted">${escapeHtml(ageLabel(patient.fecha_nacimiento))}</td>
            <td class="cell-muted">${escapeHtml(formatLongDate(patient.created_at))}</td>
        </tr>
    `).join('');

    container.innerHTML = `
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th scope="col">Paciente</th>
                        <th scope="col">Tutor</th>
                        <th scope="col">Especie</th>
                        <th scope="col">Edad</th>
                        <th scope="col">Registro</th>
                    </tr>
                </thead>
                <tbody>${rows}</tbody>
            </table>
        </div>
    `;
}

function render(data) {
    renderStats(data.stats || {});
    renderAgenda(data.agenda || []);
    renderAlerts(data.alertas || []);
    renderPatients(data.pacientes || []);
}

async function load({ notify = false } = {}) {
    const refresh = $('[data-admin-refresh]');

    if (refresh) {
        refresh.disabled = true;
        refresh.classList.add('is-loading');
    }

    try {
        const response = await getJSON('admin/resumen');
        render(response?.data || {});

        if (notify) {
            showToast('Panel actualizado con los datos más recientes.', { type: 'success' });
        }
    } catch (error) {
        if (handleAuthError(error)) {
            return;
        }

        const message = error?.message || 'No se pudo cargar la información del panel.';
        $('[data-admin-agenda]').innerHTML = inlineError(message);
        $('[data-admin-alerts]').innerHTML = inlineError(message);
        $('[data-admin-patients]').innerHTML = inlineError(message);
        showToast(message, { type: 'error' });
    } finally {
        if (refresh) {
            refresh.disabled = false;
            refresh.classList.remove('is-loading');
        }
    }
}

function boot() {
    if (!$('[data-admin-page]')) {
        return;
    }

    $('[data-admin-refresh]')?.addEventListener('click', () => load({ notify: true }));
    load();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot, { once: true });
} else {
    boot();
}
