<?php
/**
 * Formulario de solicitud de cita desde la landing.
 * La solicitud se envía prellenada por WhatsApp.
 *
 * @var array $serviceOptions Lista plana de servicios disponibles.
 */
?>
<div class="modal-overlay" id="bookingModal" data-modal aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="bookingModalTitle">
    <div class="modal-box modal-box-wide" role="document">
        <button type="button" class="modal-close" data-modal-close aria-label="Cerrar">×</button>

        <div class="modal-header">
            <span class="badge badge-accent">Agenda en línea</span>
            <h3 id="bookingModalTitle">Solicitar una cita</h3>
            <p>Completa los datos y confirma tu solicitud por WhatsApp. Si ya eres paciente, agenda desde tu panel.</p>
        </div>

        <form class="form" data-booking-form novalidate>
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="bookingTutor">Nombre del tutor *</label>
                    <input type="text" id="bookingTutor" name="tutor" class="form-input" autocomplete="name" placeholder="Nombre y apellido" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="bookingPhone">Teléfono / WhatsApp *</label>
                    <input type="tel" id="bookingPhone" name="telefono" class="form-input" autocomplete="tel" placeholder="+58 412 1234567" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="bookingPet">Nombre de la mascota *</label>
                    <input type="text" id="bookingPet" name="mascota" class="form-input" placeholder="Ej. Toby" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="bookingSpecies">Especie *</label>
                    <select id="bookingSpecies" name="especie" class="form-input" required>
                        <option value="canino">Canino</option>
                        <option value="felino">Felino</option>
                        <option value="ave">Ave / Exótico</option>
                        <option value="otro">Otro</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="bookingDoctor">Especialista</label>
                    <input type="text" id="bookingDoctor" name="especialista" class="form-input" placeholder="Sin preferencia" readonly>
                </div>

                <div class="form-group">
                    <label class="form-label" for="bookingService">Servicio *</label>
                    <select id="bookingService" name="servicio" class="form-input" required>
                        <?php foreach ($serviceOptions as $option): ?>
                            <option value="<?= e($option) ?>"><?= e($option) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="bookingSede">Sede *</label>
                    <select id="bookingSede" name="sede" class="form-input" required>
                        <option value="baruta">Sede Baruta</option>
                        <option value="trinidad">Sede La Trinidad</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="bookingDate">Fecha preferida *</label>
                    <input type="date" id="bookingDate" name="fecha" class="form-input" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                Enviar solicitud por WhatsApp
            </button>

            <p class="form-note" data-form-feedback hidden></p>
        </form>
    </div>
</div>
