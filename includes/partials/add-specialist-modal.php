<div class="modal-overlay" id="addSpecialistModal" data-modal aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="addSpecialistModalTitle">
    <div class="modal-box modal-box-wide" role="document">
        <button type="button" class="modal-close" data-modal-close aria-label="Cerrar">×</button>

        <div class="modal-header">
            <span class="badge badge-brand">Cuerpo Médico</span>
            <h3 id="addSpecialistModalTitle">Registrar Nuevo Especialista</h3>
            <p>Crea el acceso y perfil profesional para un médico veterinario de la clínica.</p>
        </div>

        <form class="form" id="addSpecialistForm" data-add-specialist-form novalidate>
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="espNombre">Nombre *</label>
                    <input type="text" id="espNombre" name="nombre" class="form-input" placeholder="Ej. Roberto" required>
                    <p class="form-error" data-error-for="nombre" hidden></p>
                </div>

                <div class="form-group">
                    <label class="form-label" for="espApellido">Apellido *</label>
                    <input type="text" id="espApellido" name="apellido" class="form-input" placeholder="Ej. Silva" required>
                    <p class="form-error" data-error-for="apellido" hidden></p>
                </div>

                <div class="form-group">
                    <label class="form-label" for="espEmail">Correo de acceso *</label>
                    <input type="email" id="espEmail" name="email" class="form-input" placeholder="nombre@elplacerdelamascota.com" required>
                    <p class="form-error" data-error-for="email" hidden></p>
                </div>

                <div class="form-group">
                    <label class="form-label" for="espPassword">Contraseña de acceso *</label>
                    <input type="password" id="espPassword" name="password" class="form-input" placeholder="••••••••" minlength="8" required>
                    <p class="form-error" data-error-for="password" hidden></p>
                </div>

                <div class="form-group">
                    <label class="form-label" for="espEspecialidad">Especialidad clínica *</label>
                    <input type="text" id="espEspecialidad" name="especialidad" class="form-input" placeholder="Ej. Traumatología, Cirugía, Cardiología" required>
                    <p class="form-error" data-error-for="especialidad" hidden></p>
                </div>

                <div class="form-group">
                    <label class="form-label" for="espTelefono">Teléfono de contacto</label>
                    <input type="tel" id="espTelefono" name="telefono" class="form-input" placeholder="0414-1234567">
                    <p class="form-error" data-error-for="telefono" hidden></p>
                </div>

                <div class="form-group" style="grid-column: 1 / -1;">
                    <label class="form-label" for="espFoto">URL de fotografía médica (opcional)</label>
                    <input type="url" id="espFoto" name="foto_url" class="form-input" placeholder="https://ejemplo.com/doctor.jpg">
                    <small style="color: var(--text-muted); font-size: 0.72rem;">Si se deja en blanco, se asignará un avatar clínico automáticamente.</small>
                    <p class="form-error" data-error-for="foto_url" hidden></p>
                </div>

                <div class="form-group" style="grid-column: 1 / -1;">
                    <label class="form-label" for="espBio">Biografía / Perfil profesional</label>
                    <textarea id="espBio" name="biografia" class="form-input" rows="3" placeholder="Resumen de trayectoria y certificaciones..."></textarea>
                    <p class="form-error" data-error-for="biografia" hidden></p>
                </div>
            </div>

            <div style="display: flex; gap: 0.75rem; justify-content: flex-end; margin-top: 1.25rem;">
                <button type="button" class="btn btn-secondary" data-modal-close>Cancelar</button>
                <button type="submit" class="btn btn-primary" data-specialist-submit>
                    Guardar Especialista
                </button>
            </div>

            <p class="form-note" data-specialist-feedback hidden></p>
        </form>
    </div>
</div>

