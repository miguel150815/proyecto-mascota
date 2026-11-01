import { getJSON, postJSON } from '../services/http.js';
import { closeModal } from '../modules/modal.js';
import { showToast } from '../ui/toast.js';
import {
    SPECIES_ICONS,
    SPECIES_LABELS,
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
const $$ = (selector, root = document) => Array.from(root.querySelectorAll(selector));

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

function handleAuthError(error) {
    if (error?.status === 401 || error?.status === 403) {
        window.location.assign('index.php?login=1');
        return true;
    }
    return false;
}

function renderStats(stats) {
    const pend = $('[data-kpi="citas-pendientes"]');
    if (pend) pend.textContent = stats.citas_pendientes ?? 0;

    const citas = $('[data-kpi="citas"]');
    if (citas) citas.textContent = stats.citas_hoy ?? 0;

    const esp = $('[data-kpi="especialistas"]');
    if (esp) esp.textContent = stats.especialistas ?? 0;

    const vac = $('[data-kpi="vacunas"]');
    if (vac) vac.textContent = stats.vacunas_alerta ?? 0;

    const vacMeta = $('[data-kpi-meta="vacunas"]');
    if (vacMeta) vacMeta.textContent = `${stats.vacunas_mes ?? 0} aplicadas este mes`;
}

/* -------------------------------------------------------------------------
   Citas Pendientes de Aprobación
   ------------------------------------------------------------------------- */
function renderPendingAppointments(citas) {
    const container = $('[data-admin-pending-appointments]');
    const counter = $('[data-pending-count]');

    if (counter) {
        counter.textContent = `${citas?.length ?? 0} pendiente(s)`;
    }

    if (!container) return;

    if (!citas || citas.length === 0) {
        container.innerHTML = emptyState(
            'check_circle',
            'Al día: No hay citas pendientes',
            'Todas las solicitudes han sido gestionadas. Las nuevas reservas de clientes aparecerán aquí.'
        );
        return;
    }

    const rows = citas.map((cita) => `
        <tr>
            <td>
                <strong>${escapeHtml(formatLongDate(cita.fecha_hora))}</strong>
                <div class="cell-muted">${escapeHtml(formatTime(cita.fecha_hora))} (${cita.duracion_minutos} min)</div>
            </td>
            <td>
                <span class="patient-name">
                    <span aria-hidden="true">${speciesIcon(cita.especie)}</span>
                    <strong>${escapeHtml(cita.mascota)}</strong>
                </span>
                <div class="cell-muted">${escapeHtml(cita.especie)}</div>
            </td>
            <td>
                <div><strong>${escapeHtml(cita.tutor)}</strong></div>
                <div class="cell-muted">${escapeHtml(cita.tutor_telefono || 'Sin teléfono')}</div>
            </td>
            <td>
                <strong>${escapeHtml(cita.servicio)}</strong>
                <div class="cell-muted">$${escapeHtml(cita.precio_usd || '0.00')} · ${escapeHtml(cita.sede)}</div>
            </td>
            <td>
                <div>${escapeHtml(cita.especialista)}</div>
                <div class="cell-muted">${escapeHtml(cita.especialidad)}</div>
            </td>
            <td>
                <div style="display: flex; gap: 0.4rem;">
                    <button type="button" class="btn btn-primary btn-sm" data-action-approve="${cita.id}">
                        ✓ Aprobar
                    </button>
                    <button type="button" class="btn btn-secondary btn-sm" style="color: var(--color-danger, #B91C1C);" data-action-cancel="${cita.id}">
                        ✕ Cancelar
                    </button>
                </div>
            </td>
        </tr>
    `).join('');

    container.innerHTML = `
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th scope="col">Fecha & Hora</th>
                        <th scope="col">Mascota</th>
                        <th scope="col">Tutor / Contacto</th>
                        <th scope="col">Servicio & Sede</th>
                        <th scope="col">Especialista</th>
                        <th scope="col">Gestión</th>
                    </tr>
                </thead>
                <tbody>${rows}</tbody>
            </table>
        </div>
    `;

    // Escuchadores para Aprobar y Cancelar
    container.querySelectorAll('[data-action-approve]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const id = btn.dataset.actionApprove;
            btn.disabled = true;
            try {
                await postJSON('admin/citas', { cita_id: id, estado: 'confirmada' });
                showToast('¡Cita aprobada y confirmada con éxito!', { type: 'success' });
                await load();
            } catch (err) {
                showToast(err?.message || 'Error al aprobar la cita.', { type: 'error' });
                btn.disabled = false;
            }
        });
    });

    container.querySelectorAll('[data-action-cancel]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const id = btn.dataset.actionCancel;
            if (!confirm('¿Estás seguro de cancelar esta cita?')) return;
            btn.disabled = true;
            try {
                await postJSON('admin/citas', { cita_id: id, estado: 'cancelada' });
                showToast('Cita cancelada correctamente.', { type: 'info' });
                await load();
            } catch (err) {
                showToast(err?.message || 'Error al cancelar la cita.', { type: 'error' });
                btn.disabled = false;
            }
        });
    });
}

/* -------------------------------------------------------------------------
   Especialistas de la Clínica
   ------------------------------------------------------------------------- */
function renderSpecialistsList(especialistas) {
    const container = $('[data-admin-specialists-list]');
    const counter = $('[data-specialists-count]');

    if (counter) {
        counter.textContent = `${especialistas?.length ?? 0} médico(s)`;
    }

    if (!container) return;

    if (!especialistas || especialistas.length === 0) {
        container.innerHTML = emptyState(
            'stethoscope',
            'Sin especialistas registrados',
            'Agrega al primer especialista de la clínica con el botón "+ Agregar Especialista".'
        );
        return;
    }

    const rows = especialistas.map((esp) => {
        const photo = esp.foto_url
            ? `<img src="${escapeHtml(esp.foto_url)}" alt="${escapeHtml(esp.nombre)}" class="specialist-avatar" style="width: 44px; height: 44px; border-radius: 50%; object-fit: cover;">`
            : `<span class="material-symbols-outlined" style="font-size: 2.2rem; color: var(--color-primary);">account_circle</span>`;

        return `
            <tr>
                <td style="display: flex; align-items: center; gap: 0.75rem;">
                    ${photo}
                    <div>
                        <strong>${escapeHtml(esp.nombre)}</strong>
                        <div class="cell-muted">${escapeHtml(esp.especialidad)}</div>
                    </div>
                </td>
                <td>
                    <div>${escapeHtml(esp.email)}</div>
                    <div class="cell-muted">${escapeHtml(esp.telefono || 'Sin teléfono')}</div>
                </td>
                <td><strong>${esp.consultas_realizadas ?? 0}</strong> atendidas</td>
                <td>
                    <span class="chip chip-${esp.estado === 'disponible' ? 'success' : 'info'}">
                        ${escapeHtml(esp.estado === 'disponible' ? 'Disponible' : (esp.estado === 'en_consulta' ? 'En consulta' : 'Activo'))}
                    </span>
                </td>
            </tr>
        `;
    }).join('');

    container.innerHTML = `
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th scope="col">Especialista</th>
                        <th scope="col">Contacto</th>
                        <th scope="col">Historial</th>
                        <th scope="col">Estado</th>
                    </tr>
                </thead>
                <tbody>${rows}</tbody>
            </table>
        </div>
    `;
}

function initAddSpecialistForm() {
    const form = $('[data-add-specialist-form]');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const submit = form.querySelector('[data-specialist-submit]');
        const feedback = form.querySelector('[data-specialist-feedback]');

        if (feedback) feedback.hidden = true;

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        const payload = Object.fromEntries(new FormData(form).entries());
        submit?.setAttribute('disabled', 'disabled');

        try {
            const res = await postJSON('admin/especialistas', payload);
            showToast(`¡Especialista ${res?.data?.especialista?.nombre} registrado con éxito!`, { type: 'success' });
            closeModal($('#addSpecialistModal'));
            form.reset();
            await load();
        } catch (err) {
            if (feedback) {
                feedback.hidden = false;
                feedback.textContent = err?.message || 'Error al guardar especialista.';
                feedback.classList.add('is-error');
            }
        } finally {
            submit?.removeAttribute('disabled');
        }
    });
}

/* -------------------------------------------------------------------------
   Gestión de Servicios (Añadir / Eliminar)
   ------------------------------------------------------------------------- */
function renderServices(servicios) {
    const container = $('[data-admin-services-list]');
    const counter = $('[data-services-count]');

    if (counter) counter.textContent = `${servicios?.length ?? 0} servicio(s)`;
    if (!container) return;

    if (!servicios || servicios.length === 0) {
        container.innerHTML = emptyState(
            'medical_services',
            'No hay servicios registrados',
            'Comienza añadiendo el primer servicio clínico o estético con el botón superior.'
        );
        return;
    }

    const rows = servicios.map((srv) => {
        const isMed = srv.categoria === 'medico';
        const badgeCat = isMed
            ? '<span class="badge badge-brand">🩺 Médico</span>'
            : '<span class="badge badge-accent">✂️ Estético</span>';

        const isActivo = Number(srv.activo) === 1;

        return `
            <tr style="${isActivo ? '' : 'opacity: 0.6;'}">
                <td>
                    <div style="font-weight: 700; font-size: 0.95rem;">${escapeHtml(srv.nombre)}</div>
                    <div class="cell-muted">${escapeHtml(srv.etiqueta || srv.descripcion || 'Sin descripción')}</div>
                </td>
                <td>${badgeCat}</td>
                <td>
                    <strong style="color: var(--color-primary); font-size: 1rem;">$${escapeHtml(srv.precio_usd || '0.00')}</strong>
                    <div class="cell-muted">${srv.duracion_minutos} min</div>
                </td>
                <td>
                    ${srv.badge ? `<span class="chip chip-neutral">${escapeHtml(srv.badge)}</span>` : '<span class="cell-muted">—</span>'}
                </td>
                <td>
                    <strong>${srv.total_citas ?? 0}</strong>
                    <span class="cell-muted">citas</span>
                </td>
                <td>
                    <span class="chip ${isActivo ? 'chip-success' : 'chip-neutral'}">
                        ${isActivo ? 'Activo' : 'Desactivado'}
                    </span>
                </td>
                <td>
                    <button
                        type="button"
                        class="btn btn-secondary btn-sm"
                        style="color: var(--color-danger, #DC2626); border-color: rgba(220, 38, 38, 0.3);"
                        data-action-delete-service="${srv.id}"
                        data-service-name="${escapeHtml(srv.nombre)}"
                        title="Eliminar servicio"
                    >
                        <span class="material-symbols-outlined" style="font-size: 1rem;">delete</span>
                        Eliminar
                    </button>
                </td>
            </tr>
        `;
    }).join('');

    container.innerHTML = `
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th scope="col">Servicio</th>
                        <th scope="col">Categoría</th>
                        <th scope="col">Precio & Duración</th>
                        <th scope="col">Badge</th>
                        <th scope="col">Historial</th>
                        <th scope="col">Estado</th>
                        <th scope="col">Acción</th>
                    </tr>
                </thead>
                <tbody>${rows}</tbody>
            </table>
        </div>
    `;

    container.querySelectorAll('[data-action-delete-service]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const id = btn.dataset.actionDeleteService;
            const name = btn.dataset.serviceName;

            const confirmacion = window.confirm(`¿Estás seguro de que deseas eliminar el servicio "${name}"?`);
            if (!confirmacion) return;

            btn.disabled = true;
            try {
                const res = await postJSON('admin/servicios', {
                    accion: 'eliminar',
                    servicio_id: id,
                });
                showToast(res?.message || `Servicio "${name}" eliminado del catálogo.`, { type: 'success' });
                await load();
            } catch (err) {
                showToast(err?.message || 'Error al eliminar el servicio.', { type: 'error' });
                btn.disabled = false;
            }
        });
    });
}

function initAddServiceForm() {
    const form = $('[data-add-service-form]');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const submit = form.querySelector('[data-service-submit]');
        const feedback = form.querySelector('[data-service-feedback]');

        if (feedback) feedback.hidden = true;

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        const payload = Object.fromEntries(new FormData(form).entries());
        submit?.setAttribute('disabled', 'disabled');

        try {
            const res = await postJSON('admin/servicios', payload);
            showToast(res?.message || '¡Servicio añadido exitosamente!', { type: 'success' });
            closeModal($('#addServiceModal'));
            form.reset();
            const dur = form.querySelector('[name="duracion_minutos"]');
            if (dur) dur.value = '30';
            await load();
        } catch (err) {
            if (feedback) {
                feedback.hidden = false;
                feedback.textContent = err?.message || 'Error al guardar el servicio.';
                feedback.classList.add('is-error');
            }
            showToast(err?.message || 'Error al añadir servicio.', { type: 'error' });
        } finally {
            submit?.removeAttribute('disabled');
        }
    });
}

function renderAgenda(agenda) {
    const container = $('[data-admin-agenda]');
    const counter = $('[data-agenda-count]');

    if (counter) counter.textContent = `${agenda?.length ?? 0} cita(s)`;
    if (!container) return;

    if (!agenda || agenda.length === 0) {
        container.innerHTML = emptyState(
            'event_available',
            'Sin citas para hoy',
            'La agenda del día está libre. Las citas confirmadas para hoy aparecerán aquí.'
        );
        return;
    }

    const rows = agenda.map((cita) => {
        const status = STATUS[cita.estado] || { label: cita.estado, chip: 'neutral' };

        return `
            <tr>
                <td class="cell-time">${escapeHtml(formatTime(cita.fecha_hora))}</td>
                <td>
                    <span class="patient-name">
                        <span aria-hidden="true">${speciesIcon(cita.especie)}</span>
                        ${escapeHtml(cita.mascota)}
                    </span>
                    <span class="cell-muted">${escapeHtml(cita.servicio)}</span>
                </td>
                <td>
                    ${escapeHtml(cita.tutor)}
                    <span class="cell-muted">${escapeHtml(cita.tutor_telefono || '')}</span>
                </td>
                <td>${escapeHtml(cita.especialista)}</td>
                <td>${escapeHtml(cita.sede)}</td>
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
                        <th scope="col">Paciente / Servicio</th>
                        <th scope="col">Tutor</th>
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

function renderAlerts(alerts) {
    const container = $('[data-admin-alerts]');
    if (!container) return;

    if (!alerts || alerts.length === 0) {
        container.innerHTML = emptyState(
            'verified',
            'Sin alertas de vacunas',
            'Todos los pacientes tienen sus esquemas de vacunación al día.'
        );
        return;
    }

    const items = alerts.map((alert) => {
        const days = Number(alert.dias ?? 0);
        let chip = 'warning';
        let label = `En ${days} día(s)`;

        if (days < 0) {
            chip = 'danger';
            label = `Vencida (${Math.abs(days)}d)`;
        } else if (days === 0) {
            chip = 'danger';
            label = 'Vence hoy';
        }

        return `
            <div class="alert-item">
                <div class="alert-item-meta">
                    <strong>${escapeHtml(alert.vacuna)} · ${escapeHtml(alert.mascota)}</strong>
                    <p>${escapeHtml(alert.tutor)} · ${escapeHtml(alert.tutor_telefono || '')}</p>
                </div>
                <span class="chip chip-${chip}">${escapeHtml(label)}</span>
            </div>
        `;
    }).join('');

    container.innerHTML = `<div class="alert-list">${items}</div>`;
}

function render(data) {
    renderStats(data.stats || {});
    renderPendingAppointments(data.citas_pendientes || []);
    renderSpecialistsList(data.especialistas || []);
    renderServices(data.servicios || []);
    renderAgenda(data.agenda || []);
    renderAlerts(data.alertas || []);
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
            showToast('Panel actualizado.', { type: 'success' });
        }
    } catch (error) {
        if (handleAuthError(error)) return;
        showToast(error?.message || 'Error al cargar información.', { type: 'error' });
    } finally {
        if (refresh) {
            refresh.disabled = false;
            refresh.classList.remove('is-loading');
        }
    }
}

function boot() {
    if (!$('[data-admin-page]')) return;
    $('[data-admin-refresh]')?.addEventListener('click', () => load({ notify: true }));
    initAddSpecialistForm();
    initAddServiceForm();
    load();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot, { once: true });
} else {
    boot();
}
