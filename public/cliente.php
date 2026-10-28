<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/init.php';

auth_require_role(['cliente']);

$appUser = auth_user();
$firstName = explode(' ', $appUser['nombre'])[0];

$pageTitle = 'Mi panel | ' . APP_NAME;
$pageDescription = 'Consulta las mascotas, citas y vacunas registradas en El Placer de la Mascota.';
$pageStyles = ['css/pages/cliente.css'];
$pageScripts = ['js/pages/cliente.js'];
$activeNav = 'inicio';

require __DIR__ . '/../includes/app-header.php';
?>

<div data-client-page data-user-name="<?= e($appUser['nombre']) ?>" data-user-email="<?= e($appUser['email']) ?>">
    <section class="page-heading">
        <div>
            <span class="badge badge-brand">Portal del tutor</span>
            <h1>Hola, <?= e($firstName) ?> 👋</h1>
            <p>Este es el resumen de salud de tus mascotas. Revisa tus próximas citas y mantén al día sus vacunas.</p>
        </div>

        <div class="page-heading-actions">
            <button type="button" class="btn btn-primary" data-modal-target="clientBookingModal">
                <span class="material-symbols-outlined" aria-hidden="true">add</span>
                Agendar cita
            </button>
            <a href="tel:+584129607767" class="btn btn-secondary">
                <span class="material-symbols-outlined" aria-hidden="true">call</span>
                Urgencias
            </a>
        </div>
    </section>

    <!-- Indicadores -->
    <section class="kpi-grid" aria-label="Resumen de mi cuenta">
        <article class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">Mis mascotas</span>
                <span class="kpi-icon" aria-hidden="true"><span class="material-symbols-outlined">pets</span></span>
            </div>
            <div class="kpi-value" data-kpi="mascotas"><span class="kpi-skeleton"></span></div>
            <div class="kpi-meta" data-kpi-meta="mascotas">Pacientes registrados a tu nombre</div>
        </article>

        <article class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">Próximas citas</span>
                <span class="kpi-icon accent" aria-hidden="true"><span class="material-symbols-outlined">event</span></span>
            </div>
            <div class="kpi-value" data-kpi="citas"><span class="kpi-skeleton"></span></div>
            <div class="kpi-meta" data-kpi-meta="citas">Consultas y controles programados</div>
        </article>

        <article class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">Próximo refuerzo</span>
                <span class="kpi-icon info" aria-hidden="true"><span class="material-symbols-outlined">vaccines</span></span>
            </div>
            <div class="kpi-value kpi-value-date" data-kpi="refuerzo"><span class="kpi-skeleton"></span></div>
            <div class="kpi-meta" data-kpi-meta="refuerzo">Fecha estimada de la próxima dosis</div>
        </article>

        <article class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">Vacunas aplicadas</span>
                <span class="kpi-icon warn" aria-hidden="true"><span class="material-symbols-outlined">verified</span></span>
            </div>
            <div class="kpi-value" data-kpi="vacunas"><span class="kpi-skeleton"></span></div>
            <div class="kpi-meta" data-kpi-meta="vacunas">Certificados emitidos por la clínica</div>
        </article>
    </section>

    <!-- Citas y mascotas -->
    <section class="dashboard-grid">
        <div class="panel col-span-2" id="citas">
            <div class="panel-header">
                <h2 class="panel-title">
                    <span class="material-symbols-outlined" aria-hidden="true">calendar_month</span>
                    Próximas citas
                </h2>
                <span class="panel-link">Agenda personal</span>
            </div>

            <div class="panel-body" data-appointments>
                <div class="loading-block" aria-hidden="true">
                    <div class="skeleton skeleton-row"></div>
                    <div class="skeleton skeleton-row"></div>
                    <div class="skeleton skeleton-row"></div>
                </div>
            </div>
        </div>

        <div class="panel" id="mascotas">
            <div class="panel-header">
                <h2 class="panel-title">
                    <span class="material-symbols-outlined" aria-hidden="true">pets</span>
                    Mis mascotas
                </h2>
                <button type="button" class="icon-btn" data-modal-target="clientBookingModal" aria-label="Agendar cita">
                    <span class="material-symbols-outlined">add</span>
                </button>
            </div>

            <div class="panel-body" data-pets>
                <div class="loading-block" aria-hidden="true">
                    <div class="skeleton skeleton-row"></div>
                    <div class="skeleton skeleton-row"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Vacunas y perfil -->
    <section class="dashboard-grid">
        <div class="panel col-span-2" id="vacunas">
            <div class="panel-header">
                <h2 class="panel-title">
                    <span class="material-symbols-outlined" aria-hidden="true">vaccines</span>
                    Vacunas y refuerzos
                </h2>
                <span class="panel-link" data-vaccine-count>—</span>
            </div>

            <div class="panel-body panel-body-flush" data-vaccines>
                <div class="loading-block" aria-hidden="true" style="padding: 1.15rem;">
                    <div class="skeleton skeleton-row"></div>
                    <div class="skeleton skeleton-row"></div>
                </div>
            </div>
        </div>

        <div class="stack" id="perfil">
            <div class="panel">
                <div class="panel-header">
                    <h2 class="panel-title">
                        <span class="material-symbols-outlined" aria-hidden="true">person</span>
                        Mis datos
                    </h2>
                </div>

                <div class="panel-body" data-profile>
                    <div class="loading-block" aria-hidden="true">
                        <div class="skeleton skeleton-line"></div>
                        <div class="skeleton skeleton-line"></div>
                        <div class="skeleton skeleton-line"></div>
                    </div>
                </div>
            </div>

            <div class="panel">
                <div class="panel-header">
                    <h2 class="panel-title">
                        <span class="material-symbols-outlined" aria-hidden="true">bolt</span>
                        Acciones rápidas
                    </h2>
                </div>

                <div class="panel-body">
                    <div class="quick-actions">
                        <button type="button" class="quick-action" data-modal-target="clientBookingModal">
                            <span class="material-symbols-outlined" aria-hidden="true">event_available</span>
                            Agendar cita
                        </button>
                        <a href="<?= e(url('index.php#servicios-medicos')) ?>" class="quick-action">
                            <span class="material-symbols-outlined" aria-hidden="true">medical_services</span>
                            Ver servicios
                        </a>
                        <a href="<?= e(url('index.php#sedes')) ?>" class="quick-action">
                            <span class="material-symbols-outlined" aria-hidden="true">location_on</span>
                            Nuestras sedes
                        </a>
                        <a href="tel:+584129607767" class="quick-action accent">
                            <span class="material-symbols-outlined" aria-hidden="true">emergency</span>
                            Urgencias 24h
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php
render('partials/client-booking-modal.php');
require __DIR__ . '/../includes/app-footer.php';
