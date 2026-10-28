<?php /** Portal de acceso para tutores y administradores. */ ?>
<div class="modal-overlay" id="loginModal" data-modal aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="loginModalTitle">
    <div class="modal-box" role="document">
        <button type="button" class="modal-close" data-modal-close aria-label="Cerrar">×</button>

        <div class="modal-header">
            <span class="badge badge-brand">Portal Clínico</span>
            <h3 id="loginModalTitle">Iniciar Sesión</h3>
            <p>Accede al panel de gestión y control veterinario</p>
        </div>

        <form id="loginForm" class="form" data-login-form novalidate>
            <fieldset class="role-switch">
                <legend class="form-label">Accede como</legend>

                <div class="role-switch-options">
                    <label class="role-option">
                        <input type="radio" name="role" value="cliente" checked>
                        <span class="role-option-body">
                            <span class="role-option-icon" aria-hidden="true">🐾</span>
                            <strong>Tutor</strong>
                            <small>Mis mascotas y citas</small>
                        </span>
                    </label>

                    <label class="role-option">
                        <input type="radio" name="role" value="admin">
                        <span class="role-option-body">
                            <span class="role-option-icon" aria-hidden="true">🩺</span>
                            <strong>Administrador</strong>
                            <small>Gestión de la clínica</small>
                        </span>
                    </label>
                </div>

                <p class="form-error" data-error-for="role" hidden></p>
            </fieldset>

            <div class="form-group">
                <label class="form-label" for="loginEmail">Correo o Usuario</label>
                <input
                    type="text"
                    id="loginEmail"
                    name="identifier"
                    class="form-input"
                    placeholder="ej. cliente@demo.com"
                    autocomplete="username"
                    autocapitalize="none"
                    spellcheck="false"
                    required
                >
                <p class="form-error" data-error-for="identifier" hidden></p>
            </div>

            <div class="form-group">
                <label class="form-label" for="loginPassword">Contraseña</label>
                <input
                    type="password"
                    id="loginPassword"
                    name="password"
                    class="form-input"
                    placeholder="••••••••"
                    autocomplete="current-password"
                    minlength="8"
                    required
                >
                <p class="form-error" data-error-for="password" hidden></p>
            </div>

            <button type="submit" class="btn btn-primary btn-block" data-login-submit>
                Ingresar al panel
            </button>

            <p class="form-note" data-form-feedback hidden></p>

            <?php if (APP_DEBUG): ?>
                <div class="login-demo">
                    <span class="login-demo-label">Cuentas de demostración</span>
                    <div class="login-demo-actions">
                        <button
                            type="button"
                            class="login-demo-btn"
                            data-demo-login="cliente"
                            data-demo-identifier="cliente@demo.com"
                            data-demo-password="Cliente1234!"
                        >
                            🐾 Tutor
                        </button>
                        <button
                            type="button"
                            class="login-demo-btn"
                            data-demo-login="admin"
                            data-demo-identifier="admin@elplacerdelamascota.com"
                            data-demo-password="Admin1234!"
                        >
                            🩺 Administrador
                        </button>
                    </div>
                </div>
            <?php endif; ?>
        </form>
    </div>
</div>
