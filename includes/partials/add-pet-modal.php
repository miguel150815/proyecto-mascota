<div class="modal-overlay" id="addPetModal" data-modal aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="addPetModalTitle">
    <div class="modal-box modal-box-wide" role="document">
        <button type="button" class="modal-close" data-modal-close aria-label="Cerrar">×</button>

        <div class="modal-header">
            <span class="badge badge-brand">Nuevo Paciente</span>
            <h3 id="addPetModalTitle">Registrar Mascota</h3>
            <p>Agrega los datos de tu compañero para programar sus citas y llevar su control de vacunación.</p>
        </div>

        <form class="form" id="addPetForm" data-add-pet-form novalidate>
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="petNombre">Nombre de la mascota *</label>
                    <input type="text" id="petNombre" name="nombre" class="form-input" placeholder="Ej. Toby, Max, Luna" required>
                    <p class="form-error" data-error-for="nombre" hidden></p>
                </div>

                <div class="form-group">
                    <label class="form-label" for="petEspecie">Especie *</label>
                    <select id="petEspecie" name="especie" class="form-input" required>
                        <option value="canino" selected>🐕 Canino (Perro)</option>
                        <option value="felino">🐈 Felino (Gato)</option>
                        <option value="ave">🦜 Ave / Exótico</option>
                        <option value="otro">🐾 Otro</option>
                    </select>
                    <p class="form-error" data-error-for="especie" hidden></p>
                </div>

                <div class="form-group">
                    <label class="form-label" for="petRaza">Raza</label>
                    <input type="text" id="petRaza" name="raza" class="form-input" placeholder="Ej. Poodle, Mestizo, Siamés">
                    <p class="form-error" data-error-for="raza" hidden></p>
                </div>

                <div class="form-group">
                    <label class="form-label" for="petFechaNac">Fecha de nacimiento aproximada</label>
                    <input type="date" id="petFechaNac" name="fecha_nacimiento" class="form-input">
                    <p class="form-error" data-error-for="fecha_nacimiento" hidden></p>
                </div>

                <div class="form-group">
                    <label class="form-label" for="petPeso">Peso en kg</label>
                    <input type="number" id="petPeso" name="peso_kg" class="form-input" step="0.1" min="0" placeholder="Ej. 6.5">
                    <p class="form-error" data-error-for="peso_kg" hidden></p>
                </div>

                <div class="form-group">
                    <label class="form-label" for="petMicrochip">Código de Microchip (opcional)</label>
                    <input type="text" id="petMicrochip" name="microchip" class="form-input" placeholder="Ej. 9810-CHIP-123">
                    <p class="form-error" data-error-for="microchip" hidden></p>
                </div>

                <div class="form-group">
                    <label class="form-label" for="petSede">Sede preferida</label>
                    <select id="petSede" name="sede_preferida_id" class="form-input">
                        <option value="1">Sede Baruta (Piedra Azul)</option>
                        <option value="2">Sede La Trinidad</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="petFoto">URL de fotografía (opcional)</label>
                    <input type="url" id="petFoto" name="foto_url" class="form-input" placeholder="https://ejemplo.com/foto.jpg">
                    <p class="form-error" data-error-for="foto_url" hidden></p>
                </div>
            </div>

            <div style="display: flex; gap: 0.75rem; justify-content: flex-end; margin-top: 1.25rem;">
                <button type="button" class="btn btn-secondary" data-modal-close>Cancelar</button>
                <button type="submit" class="btn btn-primary" data-pet-submit>
                    Guardar mascota
                </button>
            </div>

            <p class="form-note" data-pet-feedback hidden></p>
        </form>
    </div>
</div>

