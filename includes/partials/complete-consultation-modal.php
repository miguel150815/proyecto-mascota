<div class="modal-overlay" id="completeConsultationModal" data-modal aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="completeConsultationModalTitle">
    <div class="modal-box" role="document">
        <button type="button" class="modal-close" data-modal-close aria-label="Cerrar">×</button>

        <div class="modal-header">
            <span class="badge badge-brand">Atención Médica</span>
            <h3 id="completeConsultationModalTitle">Finalizar Consulta</h3>
            <p>Registra las observaciones y el diagnóstico clínico para el historial del paciente.</p>
        </div>

        <form class="form" id="completeConsultationForm" data-complete-consultation-form novalidate>
            <input type="hidden" name="cita_id" id="completeCitaId">

            <div class="form-group">
                <label class="form-label" for="completeNotas">Diagnóstico / Observaciones clínicas</label>
                <textarea id="completeNotas" name="notas" class="form-input" rows="4" placeholder="Detalla el diagnóstico, tratamiento prescrito o recomendaciones..."></textarea>
            </div>

            <div style="display: flex; gap: 0.75rem; justify-content: flex-end; margin-top: 1.25rem;">
                <button type="button" class="btn btn-secondary" data-modal-close>Cancelar</button>
                <button type="submit" class="btn btn-primary" data-complete-submit>
                    Marcar como Atendida
                </button>
            </div>

            <p class="form-note" data-complete-feedback hidden></p>
        </form>
    </div>
</div>

