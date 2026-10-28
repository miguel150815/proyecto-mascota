<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/init.php';

auth_require_role(['admin']);

$appUser = auth_user();
$firstName = explode(' ', $appUser['nombre'])[0];

$pageTitle = 'Panel administrativo | ' . APP_NAME;
$pageDescription = 'Agenda, pacientes y alertas de vacunación de la clínica.';
$pageStyles = ['css/pages/admin.css'];
$pageScripts = ['js/pages/admin.js'];
$activeNav = 'inicio';

require __DIR__ . '/../includes/app-header.php';
?>

<div data-admin-page>
    <section class="page-heading">
        <div>
            <span class="badge badge-brand">Administración</span>
            <h1>Resumen operativo</h1>
            <p>Buen día, <?= e($firstName) ?>. Esta es la actividad de la clínica para hoy y los próximos días.</p>
        </div>

        <div class="page-heading-actions">
            <button type="button" class="btn btn-secondary" data-admin-refresh>
                <span class="material-symbols-outlined" aria-hidden="true">refresh</span>
                Actualizar
            </button>
            <a href="<?= e(url()) ?>" class="btn btn-primary">
                <span class="material-symbols-outlined" aria-hidden="true">public</span>
                Ver sitio
            </a>
        </div>
    </section>

    <!-- Indicadores -->
    <section class="kpi-grid" aria-label="Indicadores de la clínica">
        <article class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">Citas de hoy</span>
                <span class="kpi-icon" aria-hidden="true"><span class="material-symbols-outlined">event</span></span>
            </div>
            <div class="kpi-value" data-kpi="citas"><span class="kpi-skeleton"></span></div>
            <div class="kpi-meta">Agenda activa de todas las sedes</div>
        </article>

        <article class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">Pacientes activos</span>
                <span class="kpi-icon accent" aria-hidden="true"><span class="material-symbols-outlined">pets</span></span>
            </div>
            <div class="kpi-value" data-kpi="pacientes"><span class="kpi-skeleton"></span></div>
            <div class="kpi-meta">Mascotas registradas en el sistema</div>
        </article>

        <article class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">Vacunas por vencer</span>
                <span class="kpi-icon warn" aria-hidden="true"><span class="material-symbols-outlined">vaccines</span></span>
            </div>
            <div class="kpi-value" data-kpi="vacunas"><span class="kpi-skeleton"></span></div>
            <div class="kpi-meta" data-kpi-meta="vacunas">Refuerzos en los próximos 30 días</div>
        </article>

        <article class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">Especialistas</span>
                <span class="kpi-icon info" aria-hidden="true"><span class="material-symbols-outlined">stethoscope</span></span>
            </div>
            <div class="kpi-value" data-kpi="especialistas"><span class="kpi-skeleton"></span></div>
            <div class="kpi-meta" data-kpi-meta="especialistas">Cuerpo médico activo</div>
        </article>
    </section>

    <!-- Agenda y alertas -->
    <section class="dashboard-grid">
        <div class="panel col-span-2" id="agenda">
            <div class="panel-header">
                <h2 class="panel-title">
                    <span class="material-symbols-outlined" aria-hidden="true">calendar_today</span>
                    Agenda de hoy
                </h2>
                <span class="panel-link" data-agenda-count>—</span>
            </div>

            <div class="panel-body panel-body-flush" data-admin-agenda>
                <div class="loading-block" aria-hidden="true" style="padding: 1.15rem;">
                    <div class="skeleton skeleton-row"></div>
                    <div class="skeleton skeleton-row"></div>
                    <div class="skeleton skeleton-row"></div>
                </div>
            </div>
        </div>

        <div class="panel" id="vacunas">
            <div class="panel-header">
                <h2 class="panel-title">
                    <span class="material-symbols-outlined" aria-hidden="true">notification_important</span>
                    Alertas de vacunación
                </h2>
            </div>

            <div class="panel-body" data-admin-alerts>
                <div class="loading-block" aria-hidden="true">
                    <div class="skeleton skeleton-row"></div>
                    <div class="skeleton skeleton-row"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pacientes y accesos -->
    <section class="dashboard-grid">
        <div class="panel col-span-2" id="pacientes">
            <div class="panel-header">
                <h2 class="panel-title">
                    <span class="material-symbols-outlined" aria-hidden="true">groups</span>
                    Pacientes recientes
                </h2>
                <span class="panel-link">Últimos registros</span>
            </div>

            <div class="panel-body panel-body-flush" data-admin-patients>
                <div class="loading-block" aria-hidden="true" style="padding: 1.15rem;">
                    <div class="skeleton skeleton-row"></div>
                    <div class="skeleton skeleton-row"></div>
                </div>
            </div>
        </div>

        <div class="panel">
            <div class="panel-header">
                <h2 class="panel-title">
                    <span class="material-symbols-outlined" aria-hidden="true">bolt</span>
                    Accesos rápidos
                </h2>
            </div>

            <div class="panel-body">
                <div class="quick-actions">
                    <a href="#agenda" class="quick-action">
                        <span class="material-symbols-outlined" aria-hidden="true">calendar_month</span>
                        Agenda del día
                    </a>
                    <a href="#pacientes" class="quick-action">
                        <span class="material-symbols-outlined" aria-hidden="true">pets</span>
                        Pacientes
                    </a>
                    <a href="#vacunas" class="quick-action accent">
                        <span class="material-symbols-outlined" aria-hidden="true">vaccines</span>
                        Vacunación
                    </a>
                    <button type="button" class="quick-action" data-logout>
                        <span class="material-symbols-outlined" aria-hidden="true">logout</span>
                        Cerrar sesión
                    </button>
                </div>

                <div class="admin-note">
                    <span class="material-symbols-outlined" aria-hidden="true">info</span>
                    <p>La información se actualiza desde MySQL en tiempo real. Usa “Actualizar” para refrescar los indicadores.</p>
                </div>
            </div>
        </div>
    </section>
</div>

<?php require __DIR__ . '/../includes/app-footer.php'; ?>
