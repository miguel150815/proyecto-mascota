import { getJSON, postJSON } from '../services/http.js';
import { openModal, closeModal } from '../modules/modal.js';
import { showToast } from '../ui/toast.js';
import {
    SPECIES_ICONS,
    escapeHtml,
    formatLongDate,
    formatTime,
} from '../utils/format.js';

const STATUS = {
    pendiente: { label: 'Por aceptar', chip: 'warning' },
    confirmada: { label: 'Confirmada / Activa', chip: 'success' },
    en_curso: { label: 'En curso', chip: 'info' },
    completada: { label: 'Completada', chip: 'neutral' },
    cancelada: { label: 'Cancelada', chip: 'danger' },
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
    const pend = $('[data-kpi="pendientes"]');
    if (pend) pend.textContent = stats.pendientes ?? 0;

    const conf = $('[data-kpi="confirmadas"]');
    if (conf) conf.textContent = stats.confirmadas ?? 0;

    const hoy = $('[data-kpi="hoy"]');
    if (hoy) hoy.textContent = stats.hoy ?? 0;

    const comp = $('[data-kpi="completadas"]');
    if (comp) comp.textContent = stats.completadas ?? 0;
}

function renderConsultas(consultas) {
    const container = $('[data-especialista-consultas]');
    const counter = $('[data-consultas-count]');

    if (counter) counter.textContent = `${consultas?.length ?? 0} consulta(s)`;
    if (!container) return;

    if (!consultas || consultas.length === 0) {
        container.innerHTML = emptyState(
            'event_available',
            'Sin consultas pendientes ni programadas',
            'No tienes citas en tu agenda activa por el momento.'
        );
        return;
    }

    const rows = consultas.map((cita) => {
        const isPendiente = cita.estado === 'pendiente';
        const isConfirmada = cita.estado === 'confirmada' || cita.estado === 'en_curso';
        const status = STATUS[cita.estado] || { label: cita.estado, chip: 'neutral' };

        let actionBtn = '';
        if (isPendiente) {
            actionBtn = `
                <button type="button" class="btn btn-primary btn-sm" data-action-accept="${cita.id}">
                    ✓ Aceptar Consulta
                </button>
            `;
        } else if (isConfirmada) {
            actionBtn = `
                <button type="button" class="btn btn-secondary btn-sm" data-action-complete="${cita.id}">
                    🩺 Finalizar Atención
                </button>
            `;
        }

        return `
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
                    <div class="cell-muted">${escapeHtml(cita.raza || cita.especie)}</div>
                </td>
                <td>
                    <div><strong>${escapeHtml(cita.tutor)}</strong></div>
                    <div class="cell-muted">${escapeHtml(cita.tutor_telefono || '')}</div>
                </td>
                <td>
                    <strong>${escapeHtml(cita.servicio)}</strong>
                    <div class="cell-muted">${escapeHtml(cita.sede)}</div>
                </td>
                <td>
                    <span class="chip chip-${status.chip}">${escapeHtml(status.label)}</span>
                </td>
                <td>${actionBtn}</td>
            </tr>
        `;
    }).join('');

    container.innerHTML = `
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th scope="col">Horario</th>
                        <th scope="col">Paciente</th>
                        <th scope="col">Tutor</th>
                        <th scope="col">Servicio & Sede</th>
                        <th scope="col">Estado</th>
                        <th scope="col">Acción</th>
                    </tr>
                </thead>
                <tbody>${rows}</tbody>
            </table>
        </div>
    `;

    // Escuchador para ACEPTAR CONSULTA
    container.querySelectorAll('[data-action-accept]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const id = btn.dataset.actionAccept;
            btn.disabled = true;
            try {
                await postJSON('especialista/consultas', { cita_id: id, accion: 'aceptar' });
                showToast('¡Consulta aceptada con éxito! Aparece ahora en tu agenda activa.', { type: 'success' });
                await load();
            } catch (err) {
                showToast(err?.message || 'Error al aceptar consulta.', { type: 'error' });
                btn.disabled = false;
            }
        });
    });

    // Escuchador para FINALIZAR ATENCIÓN (Abre modal de notas)
    container.querySelectorAll('[data-action-complete]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const id = btn.dataset.actionComplete;
            const modal = $('#completeConsultationModal');
            const hiddenInput = $('#completeCitaId');
            if (hiddenInput) hiddenInput.value = id;
            if (modal) openModal(modal);
        });
    });
}

function renderHistory(historial) {
    const container = $('[data-especialista-history]');
    const counter = $('[data-historial-count]');

    if (counter) counter.textContent = `${historial?.length ?? 0} atendida(s)`;
    if (!container) return;

    if (!historial || historial.length === 0) {
        container.innerHTML = emptyState(
            'history',
            'Sin servicios completados todavía',
            'Las consultas que marques como atendidas se guardarán en este historial.'
        );
        return;
    }

    const rows = historial.map((cita) => `
        <tr>
            <td>
                <strong>${escapeHtml(formatLongDate(cita.fecha_hora))}</strong>
                <div class="cell-muted">${escapeHtml(formatTime(cita.fecha_hora))}</div>
            </td>
            <td>
                <span class="patient-name">
                    <span aria-hidden="true">${speciesIcon(cita.especie)}</span>
                    <strong>${escapeHtml(cita.mascota)}</strong>
                </span>
                <div class="cell-muted">${escapeHtml(cita.tutor)}</div>
            </td>
            <td>
                <strong>${escapeHtml(cita.servicio)}</strong>
                <div class="cell-muted">${escapeHtml(cita.sede)}</div>
            </td>
            <td>
                <div>${escapeHtml(cita.notas || 'Sin notas registradas')}</div>
            </td>
            <td><span class="chip chip-neutral">Completada</span></td>
        </tr>
    `).join('');

    container.innerHTML = `
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th scope="col">Fecha & Hora</th>
                        <th scope="col">Paciente & Tutor</th>
                        <th scope="col">Servicio & Sede</th>
                        <th scope="col">Diagnóstico / Observaciones</th>
                        <th scope="col">Estado</th>
                    </tr>
                </thead>
                <tbody>${rows}</tbody>
            </table>
        </div>
    `;
}

function renderProfile(esp) {
    const container = $('[data-especialista-profile]');
    if (!container || !esp) return;

    container.innerHTML = `
        <div style="display: flex; gap: 1.25rem; align-items: center; margin-bottom: 1.5rem;">
            ${esp.foto_url
                ? `<img src="${escapeHtml(esp.foto_url)}" alt="${escapeHtml(esp.nombre)}" style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; box-shadow: var(--shadow-sm);">`
                : `<span class="material-symbols-outlined" style="font-size: 4rem; color: var(--color-primary);">account_circle</span>`
            }
            <div>
                <h3 style="margin: 0; font-size: 1.25rem;">${escapeHtml(esp.nombre)}</h3>
                <span class="badge badge-brand" style="margin-top: 0.35rem;">${escapeHtml(esp.especialidad)}</span>
            </div>
        </div>

        <dl class="profile-list">
            <div class="profile-row">
                <span class="material-symbols-outlined" aria-hidden="true">mail</span>
                <div class="profile-meta"><dt>Correo de acceso</dt><dd>${escapeHtml(esp.email)}</dd></div>
            </div>
            <div class="profile-row">
                <span class="material-symbols-outlined" aria-hidden="true">call</span>
                <div class="profile-meta"><dt>Teléfono</dt><dd>${escapeHtml(esp.telefono || 'No registrado')}</dd></div>
            </div>
            <div class="profile-row">
                <span class="material-symbols-outlined" aria-hidden="true">clinical_notes</span>
                <div class="profile-meta"><dt>Perfil / Biografía</dt><dd>${escapeHtml(esp.biografia || 'Sin descripción')}</dd></div>
            </div>
            <div class="profile-row">
                <span class="material-symbols-outlined" aria-hidden="true">info</span>
                <div class="profile-meta"><dt>Estado actual</dt><dd>${escapeHtml(esp.estado)}</dd></div>
            </div>
        </dl>
    `;
}

function initCompleteForm() {
    const form = $('[data-complete-consultation-form]');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const submit = form.querySelector('[data-complete-submit]');
        const feedback = form.querySelector('[data-complete-feedback]');
        const citaId = $('#completeCitaId')?.value;
        const notas = $('#completeNotas')?.value;

        if (feedback) feedback.hidden = true;
        submit?.setAttribute('disabled', 'disabled');

        try {
            await postJSON('especialista/consultas', {
                cita_id: citaId,
                accion: 'completar',
                notas: notas,
            });
            showToast('¡Consulta finalizada y guardada en el historial!', { type: 'success' });
            closeModal($('#completeConsultationModal'));
            form.reset();
            await load();
        } catch (err) {
            if (feedback) {
                feedback.hidden = false;
                feedback.textContent = err?.message || 'Error al completar consulta.';
                feedback.classList.add('is-error');
            }
        } finally {
            submit?.removeAttribute('disabled');
        }
    });
}

function renderVaccines(vacunas) {
    const container = $('[data-especialista-vaccines]');
    const counter = $('[data-vaccines-count]');

    if (counter) counter.textContent = `${vacunas?.length ?? 0} registro(s)`;
    if (!container) return;

    if (!vacunas || vacunas.length === 0) {
        container.innerHTML = emptyState(
            'vaccines',
            'Sin vacunas registradas',
            'No hay registros de inmunización. Puedes aplicar y certificar una vacuna con el botón superior.'
        );
        return;
    }

    const rows = vacunas.map((vac) => {
        const estadoChip = vac.estado === 'aplicada'
            ? 'chip-success'
            : (vac.estado === 'programada' ? 'chip-info' : 'chip-danger');

        return `
            <tr>
                <td>
                    <div class="patient-name">
                        <span class="appointment-pet-badge" aria-hidden="true">${speciesIcon(vac.especie)}</span>
                        <div>
                            <strong>${escapeHtml(vac.mascota)}</strong>
                            <div class="cell-muted">${escapeHtml(vac.raza || 'Mestizo')} (${escapeHtml(vac.especie)})</div>
                        </div>
                    </div>
                </td>
                <td>
                    <strong>${escapeHtml(vac.tutor)}</strong>
                    <div class="cell-muted">${escapeHtml(vac.tutor_telefono || '')}</div>
                </td>
                <td>
                    <div style="font-weight: 600;">${escapeHtml(vac.vacuna)}</div>
                    <div class="cell-muted">${escapeHtml(vac.dosis)} ${vac.fabricante ? `• ${escapeHtml(vac.fabricante)}` : ''}</div>
                </td>
                <td>
                    <div>${escapeHtml(formatLongDate(vac.fecha_aplicacion))}</div>
                    ${vac.proximo_refuerzo ? `<div class="cell-muted">Refuerzo: ${escapeHtml(formatLongDate(vac.proximo_refuerzo))}</div>` : '<div class="cell-muted">Sin refuerzo pautado</div>'}
                </td>
                <td>
                    <code style="font-size: 0.8rem; background: var(--color-surface-subtle); padding: 0.2rem 0.4rem; border-radius: 4px;">${escapeHtml(vac.certificado_codigo)}</code>
                    <div style="margin-top: 0.35rem;"><span class="chip ${estadoChip}">${escapeHtml(vac.estado)}</span></div>
                </td>
                <td>
                    <div style="font-size: 0.85rem; color: var(--color-text-secondary);">${escapeHtml(vac.notas || 'Sin observaciones')}</div>
                </td>
            </tr>
        `;
    }).join('');

    container.innerHTML = `
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th scope="col">Paciente</th>
                        <th scope="col">Tutor</th>
                        <th scope="col">Vacuna / Dosis</th>
                        <th scope="col">Fecha & Refuerzo</th>
                        <th scope="col">Certificado & Estado</th>
                        <th scope="col">Observaciones</th>
                    </tr>
                </thead>
                <tbody>${rows}</tbody>
            </table>
        </div>
    `;
}

function populateVaccineOptions(catalogo, mascotas) {
    const petSelect = $('[data-select-vaccine-pet]');
    if (petSelect && mascotas) {
        petSelect.innerHTML = '<option value="">Selecciona al paciente…</option>';
        mascotas.forEach((m) => {
            const opt = document.createElement('option');
            opt.value = String(m.id);
            opt.textContent = `${m.nombre} (${m.especie}${m.raza ? ` - ${m.raza}` : ''}) — Tutor: ${m.tutor}`;
            petSelect.appendChild(opt);
        });
    }

    const typeSelect = $('[data-select-vaccine-type]');
    if (typeSelect && catalogo) {
        typeSelect.innerHTML = '<option value="">Selecciona la vacuna / biológico…</option>';
        catalogo.forEach((v) => {
            const opt = document.createElement('option');
            opt.value = String(v.id);
            opt.textContent = `${v.nombre} (${v.especie}) ${v.fabricante ? `— Lab: ${v.fabricante}` : ''}`;
            typeSelect.appendChild(opt);
        });
    }
}

function initRegisterVaccineForm() {
    const form = $('[data-register-vaccine-form]');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const submit = form.querySelector('[data-vaccine-submit]');
        const feedback = form.querySelector('[data-vaccine-feedback]');

        if (feedback) feedback.hidden = true;

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        const payload = Object.fromEntries(new FormData(form).entries());
        submit?.setAttribute('disabled', 'disabled');

        try {
            const res = await postJSON('especialista/consultas', payload);
            showToast(res?.message || '¡Vacuna registrada con éxito!', { type: 'success' });
            closeModal($('#registerVaccineModal'));
            form.reset();
            const dateInput = form.querySelector('[name="fecha_aplicacion"]');
            if (dateInput) dateInput.value = new Date().toISOString().slice(0, 10);
            await load();
        } catch (err) {
            if (feedback) {
                feedback.hidden = false;
                feedback.textContent = err?.message || 'Error al registrar la vacuna.';
                feedback.classList.add('is-error');
            }
            showToast(err?.message || 'Error al registrar la vacuna.', { type: 'error' });
        } finally {
            submit?.removeAttribute('disabled');
        }
    });
}

function render(data) {
    renderStats(data.stats || {});
    renderConsultas(data.consultas || []);
    renderVaccines(data.vacunas || []);
    renderHistory(data.historial || []);
    renderProfile(data.especialista || null);
    populateVaccineOptions(data.catalogo_vacunas || [], data.mascotas || []);
}

async function load() {
    const refresh = $('[data-especialista-refresh]');
    if (refresh) {
        refresh.disabled = true;
        refresh.classList.add('is-loading');
    }

    try {
        const res = await getJSON('especialista/consultas');
        render(res?.data || {});
    } catch (err) {
        if (handleAuthError(err)) return;
        showToast(err?.message || 'Error al cargar consultas.', { type: 'error' });
    } finally {
        if (refresh) {
            refresh.disabled = false;
            refresh.classList.remove('is-loading');
        }
    }
}

function boot() {
    if (!$('[data-especialista-page]')) return;
    $('[data-especialista-refresh]')?.addEventListener('click', () => {
        load();
        showToast('Consultas actualizadas.', { type: 'success' });
    });
    initCompleteForm();
    initRegisterVaccineForm();
    load();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot, { once: true });
} else {
    boot();
}

