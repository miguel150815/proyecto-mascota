<?php /** Modal para que el administrador agregue nuevos servicios a la clínica. */ ?>
<div class="modal-overlay" id="addServiceModal" data-modal aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="addServiceTitle">
    <div class="modal-box modal-box-wide" role="document">
        <button type="button" class="modal-close" data-modal-close aria-label="Cerrar">×</button>

        <div class="modal-header">
            <span class="badge badge-brand">Catálogo Clínico</span>
            <h3 id="addServiceTitle">Añadir Nuevo Servicio</h3>
            <p>Registra un nuevo procedimiento médico o estético disponible para los pacientes.</p>
        </div>

        <form class="form" data-add-service-form novalidate>
            <div class="form-grid">
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label class="form-label" for="serviceNombre">Nombre del Servicio *</label>
                    <input
                        type="text"
                        id="serviceNombre"
                        name="nombre"
                        class="form-input"
                        placeholder="Ej. Ecografía Abdominal de Alta Resolución"
                        maxlength="120"
                        required
                    >
                </div>

                <div class="form-group">
                    <label class="form-label" for="serviceCategoria">Categoría *</label>
                    <select id="serviceCategoria" name="categoria" class="form-input" required>
                        <option value="medico">🩺 Área Médica y Especialidades</option>
                        <option value="estetico">✂️ Área Estética & Bienestar</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="servicePrecio">Precio ($ USD) *</label>
                    <input
                        type="number"
                        id="servicePrecio"
                        name="precio_usd"
                        class="form-input"
                        placeholder="Ej. 35.00"
                        step="0.01"
                        min="0"
                        required
                    >
                </div>

                <div class="form-group">
                    <label class="form-label" for="serviceDuracion">Duración estimada (minutos) *</label>
                    <input
                        type="number"
                        id="serviceDuracion"
                        name="duracion_minutos"
                        class="form-input"
                        value="30"
                        min="5"
                        max="360"
                        step="5"
                        required
                    >
                </div>

                <div class="form-group">
                    <label class="form-label" for="serviceBadge">Badge / Distintivo</label>
                    <input
                        type="text"
                        id="serviceBadge"
                        name="badge"
                        class="form-input"
                        placeholder="Ej. Diagnóstico, Quirúrgico, Spa"
                        maxlength="40"
                    >
                </div>

                <div class="form-group" style="grid-column: 1 / -1;">
                    <label class="form-label" for="serviceEtiqueta">Etiqueta descriptiva breve</label>
                    <input
                        type="text"
                        id="serviceEtiqueta"
                        name="etiqueta"
                        class="form-input"
                        placeholder="Ej. Ultrasonido digital con informe inmediato"
                        maxlength="60"
                    >
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="serviceDescripcion">Descripción del servicio</label>
                <textarea
                    id="serviceDescripcion"
                    name="descripcion"
                    class="form-input"
                    rows="3"
                    placeholder="Detalles sobre lo que incluye el servicio, preparación requerida, etc."
                ></textarea>
            </div>

            <button type="submit" class="btn btn-primary btn-block" data-service-submit>
                <span class="material-symbols-outlined" aria-hidden="true">add_circle</span>
                Guardar y Publicar Servicio
            </button>

            <p class="form-note" data-service-feedback hidden></p>
        </form>
    </div>
</div>

