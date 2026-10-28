<?php /** Modal de agenda para clientes autenticados. Los catálogos se cargan vía API. */ ?>
<div class="modal-overlay" id="clientBookingModal" data-modal aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="clientBookingTitle">
    <div class="modal-box modal-box-wide" role="document">
        <button type="button" class="modal-close" data-modal-close aria-label="Cerrar">×</button>

        <div class="modal-header">
            <span class="badge badge-accent">Agenda en línea</span>
            <h3 id="clientBookingTitle">Solicitar una cita</h3>
            <p>Selecciona a tu mascota, el servicio y el horario que prefieras.</p>
        </div>

        <form class="form" data-client-booking-form novalidate>
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="clientBookingPet">Mascota *</label>
                    <select id="clientBookingPet" name="mascota_id" class="form-input" data-select-pet required>
                        <option value="">Cargando mascotas…</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="clientBookingService">Servicio *</label>
                    <select id="clientBookingService" name="servicio_id" class="form-input" data-select-service required>
                        <option value="">Cargando servicios…</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="clientBookingSede">Sede *</label>
                    <select id="clientBookingSede" name="sede_id" class="form-input" data-select-sede required>
                        <option value="">Cargando sedes…</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="clientBookingSpecialist">Especialista</label>
                    <select id="clientBookingSpecialist" name="especialista_id" class="form-input" data-select-specialist>
                        <option value="">Sin preferencia</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="clientBookingDate">Fecha *</label>
                    <input type="date" id="clientBookingDate" name="fecha" class="form-input" data-booking-date required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="clientBookingTime">Hora *</label>
                    <input type="time" id="clientBookingTime" name="hora" class="form-input" value="09:00" step="900" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="clientBookingReason">Motivo de la consulta</label>
                <textarea
                    id="clientBookingReason"
                    name="motivo"
                    class="form-input"
                    rows="3"
                    maxlength="255"
                    placeholder="Ej. Control post-operatorio, vacunación, revisión general…"
                ></textarea>
            </div>

            <p class="booking-hint" data-booking-hint hidden></p>

            <button type="submit" class="btn btn-primary btn-block" data-booking-submit>
                Confirmar solicitud
            </button>

            <p class="form-note" data-form-feedback hidden></p>
        </form>
    </div>
</div>
