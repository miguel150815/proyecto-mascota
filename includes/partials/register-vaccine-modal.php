<?php /** Modal para que el médico especialista registre una vacuna aplicada. */ ?>
<div class="modal-overlay" id="registerVaccineModal" data-modal aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="registerVaccineTitle">
    <div class="modal-box modal-box-wide" role="document">
        <button type="button" class="modal-close" data-modal-close aria-label="Cerrar">×</button>

        <div class="modal-header">
            <span class="badge badge-accent">Inmunización Médica</span>
            <h3 id="registerVaccineTitle">Registrar Vacuna Aplicada</h3>
            <p>Registra la dosis biológica y emite el certificado para el carnet del paciente.</p>
        </div>

        <form class="form" data-register-vaccine-form novalidate>
            <input type="hidden" name="accion" value="registrar_vacuna">

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="vaccinePetSelect">Paciente / Mascota *</label>
                    <select id="vaccinePetSelect" name="mascota_id" class="form-input" data-select-vaccine-pet required>
                        <option value="">Cargando pacientes…</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="vaccineTypeSelect">Vacuna / Biológico *</label>
                    <select id="vaccineTypeSelect" name="vacuna_id" class="form-input" data-select-vaccine-type required>
                        <option value="">Cargando biológicos…</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="vaccineDose">Dosis *</label>
                    <input
                        type="text"
                        id="vaccineDose"
                        name="dosis"
                        class="form-input"
                        placeholder="Ej. 1ra Dosis, Refuerzo anual, Única"
                        value="1ra Dosis"
                        required
                    >
                </div>

                <div class="form-group">
                    <label class="form-label" for="vaccineDate">Fecha de Aplicación *</label>
                    <input
                        type="date"
                        id="vaccineDate"
                        name="fecha_aplicacion"
                        class="form-input"
                        value="<?= date('Y-m-d') ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label class="form-label" for="vaccineNextDate">Próximo Refuerzo (opcional)</label>
                    <input
                        type="date"
                        id="vaccineNextDate"
                        name="proximo_refuerzo"
                        class="form-input"
                    >
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="vaccineNotes">Observaciones Clínicas / Reacción</label>
                <textarea
                    id="vaccineNotes"
                    name="notas"
                    class="form-input"
                    rows="2"
                    maxlength="255"
                    placeholder="Ej. Paciente toleró adecuadamente el biológico. Sin reacciones adversas inmediatas."
                ></textarea>
            </div>

            <button type="submit" class="btn btn-primary btn-block" data-vaccine-submit>
                <span class="material-symbols-outlined" aria-hidden="true">save</span>
                Guardar y Certificar Vacuna
            </button>

            <p class="form-note" data-vaccine-feedback hidden></p>
        </form>
    </div>
</div>

