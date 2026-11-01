<?php /** Portal de acceso y registro para tutores, especialistas y administradores. */ ?>
<div class="modal-overlay" id="loginModal" data-modal aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="loginModalTitle">
    <div class="modal-box" role="document">
        <button type="button" class="modal-close" data-modal-close aria-label="Cerrar">×</button>

        <!-- VISTA DE LOGIN -->
        <div id="loginViewContainer">
            <div class="modal-header">
                <span class="badge badge-brand">Portal Clínico</span>
                <h3 id="loginModalTitle">Iniciar Sesión</h3>
                <p>Accede al panel de gestión y control veterinario</p>
            </div>

            <form id="loginForm" class="form" data-login-form novalidate>
                <fieldset class="role-switch">
                    <legend class="form-label">Accede como</legend>

                    <div class="role-switch-options role-switch-options-3">
                        <label class="role-option">
                            <input type="radio" name="role" value="cliente" checked>
                            <span class="role-option-body">
                                <span class="role-option-icon" aria-hidden="true">🐾</span>
                                <strong>Tutor</strong>
                                <small>Mis mascotas</small>
                            </span>
                        </label>

                        <label class="role-option">
                            <input type="radio" name="role" value="especialista">
                            <span class="role-option-body">
                                <span class="role-option-icon" aria-hidden="true">👨‍⚕️</span>
                                <strong>Especialista</strong>
                                <small>Consultas</small>
                            </span>
                        </label>

                        <label class="role-option">
                            <input type="radio" name="role" value="admin">
                            <span class="role-option-body">
                                <span class="role-option-icon" aria-hidden="true">🩺</span>
                                <strong>Administrador</strong>
                                <small>Gestión</small>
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

                <!-- BOTÓN PARA REGISTRARSE (SOLO VISIBLE CUANDO ES ROL CLIENTE / TUTOR) -->
                <div class="login-register-switch" id="clientRegisterSwitch">
                    <span>¿No tienes cuenta?</span>
                    <button type="button" class="btn-text-action" data-switch-view="register">
                        <strong>Regístrate aquí</strong>
                    </button>
                </div>

                <?php if (APP_DEBUG): ?>
                    <div class="login-demo">
                        <span class="login-demo-label">Accesos rápidos de demostración</span>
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
                                data-demo-login="especialista"
                                data-demo-identifier="elena@elplacerdelamascota.com"
                                data-demo-password="Elena1234!"
                            >
                                👩‍⚕️ Dra. Elena
                            </button>
                            <button
                                type="button"
                                class="login-demo-btn"
                                data-demo-login="especialista"
                                data-demo-identifier="elvis@elplacerdelamascota.com"
                                data-demo-password="Vet1234!"
                            >
                                👨‍⚕️ Dr. Elvis
                            </button>
                            <button
                                type="button"
                                class="login-demo-btn"
                                data-demo-login="admin"
                                data-demo-identifier="admin@elplacerdelamascota.com"
                                data-demo-password="Admin1234!"
                            >
                                🩺 Admin
                            </button>
                        </div>
                    </div>
                <?php endif; ?>
            </form>
        </div>

        <!-- VISTA DE REGISTRO DE CLIENTE -->
        <div id="registerViewContainer" hidden>
            <div class="modal-header">
                <span class="badge badge-accent">Nuevo Paciente</span>
                <h3>Crea tu cuenta de Tutor</h3>
                <p>Regístrate para gestionar las citas y el historial médico de tus mascotas</p>
            </div>

            <form id="registerForm" class="form" data-register-form novalidate>
                <div class="form-group">
                    <label class="form-label" for="regNombre">Nombre completo *</label>
                    <input
                        type="text"
                        id="regNombre"
                        name="nombre"
                        class="form-input"
                        placeholder="Ej. Juan Pérez"
                        required
                    >
                    <p class="form-error" data-error-for="nombre" hidden></p>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="regCedula">Cédula de identidad *</label>
                        <input
                            type="text"
                            id="regCedula"
                            name="cedula"
                            class="form-input"
                            placeholder="Ej. V-18456789"
                            required
                        >
                        <p class="form-error" data-error-for="cedula" hidden></p>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="regTelefono">Teléfono / WhatsApp *</label>
                        <input
                            type="tel"
                            id="regTelefono"
                            name="telefono"
                            class="form-input"
                            placeholder="0412-1234567"
                            required
                        >
                        <p class="form-error" data-error-for="telefono" hidden></p>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="regEmail">Correo electrónico *</label>
                    <input
                        type="email"
                        id="regEmail"
                        name="email"
                        class="form-input"
                        placeholder="ejemplo@correo.com"
                        required
                    >
                    <p class="form-error" data-error-for="email" hidden></p>
                </div>

                <div class="form-group">
                    <label class="form-label" for="regPassword">Contraseña (mínimo 8 caracteres) *</label>
                    <input
                        type="password"
                        id="regPassword"
                        name="password"
                        class="form-input"
                        placeholder="••••••••"
                        minlength="8"
                        required
                    >
                    <p class="form-error" data-error-for="password" hidden></p>
                </div>

                <div class="form-group">
                    <label class="form-label" for="regDireccion">Dirección de residencia (opcional)</label>
                    <input
                        type="text"
                        id="regDireccion"
                        name="direccion"
                        class="form-input"
                        placeholder="Sector, calle o urbanización"
                    >
                    <p class="form-error" data-error-for="direccion" hidden></p>
                </div>

                <button type="submit" class="btn btn-primary btn-block" data-register-submit>
                    Crear mi cuenta
                </button>

                <p class="form-note" data-register-feedback hidden></p>

                <div class="login-register-switch">
                    <span>¿Ya tienes una cuenta?</span>
                    <button type="button" class="btn-text-action" data-switch-view="login">
                        <strong>Inicia sesión</strong>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
