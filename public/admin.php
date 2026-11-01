<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/init.php';

auth_require_role(['admin']);

$appUser = auth_user();
$firstName = explode(' ', $appUser['nombre'])[0];
$seccion = trim((string) ($_GET['seccion'] ?? 'inicio'));

$seccionesValidas = ['inicio', 'especialistas', 'servicios', 'agenda'];
if (!in_array($seccion, $seccionesValidas, true)) {
    $seccion = 'inicio';
}

$pageTitle = match ($seccion) {
    'especialistas' => 'Cuerpo Médico y Especialistas | ' . APP_NAME,
    'servicios'     => 'Gestión de Servicios y Tarifas | ' . APP_NAME,
    'agenda'        => 'Agenda de Hoy | ' . APP_NAME,
    default         => 'Citas Pendientes y Control Clínico | ' . APP_NAME,
};

$pageDescription = 'Panel administrativo principal de El Placer de la Mascota.';
$pageStyles = ['css/pages/admin.css'];
$pageScripts = ['js/pages/admin.js'];
$activeNav = $seccion;

$navItems = [
    ['key' => 'inicio',        'label' => 'Citas Pendientes', 'icon' => 'pending_actions',  'href' => 'admin.php'],
    ['key' => 'especialistas', 'label' => 'Especialistas',    'icon' => 'stethoscope',      'href' => 'admin.php?seccion=especialistas'],
    ['key' => 'servicios',     'label' => 'Servicios',        'icon' => 'medical_services', 'href' => 'admin.php?seccion=servicios'],
    ['key' => 'agenda',        'label' => 'Agenda de hoy',    'icon' => 'calendar_month',   'href' => 'admin.php?seccion=agenda'],
];

require __DIR__ . '/../includes/app-header.php';
?>

<div data-admin-page data-current-section="<?= e($seccion) ?>">

    <?php if ($seccion === 'inicio'): ?>
        <!-- ====================================================================
             1. PANEL PRINCIPAL: TODAS LAS CITAS PENDIENTES
             ==================================================================== -->
        <section class="page-heading">
            <div>
                <span class="badge badge-brand">Administración Principal</span>
                <h1>Citas Pendientes de Aprobación</h1>
                <p>Revisa y confirma las solicitudes de cita recibidas en la clínica.</p>
            </div>

            <div class="page-heading-actions">
                <button type="button" class="btn btn-secondary" data-admin-refresh>
                    <span class="material-symbols-outlined" aria-hidden="true">refresh</span>
                    Actualizar
                </button>
            </div>
        </section>

        <!-- Indicadores -->
        <section class="kpi-grid" aria-label="Indicadores de la clínica">
            <div class="kpi-card" style="border-left: 4px solid var(--color-warning, #D97706);">
                <div class="kpi-top">
                    <span class="kpi-label">Citas pendientes</span>
                    <span class="kpi-icon warn" aria-hidden="true"><span class="material-symbols-outlined">pending_actions</span></span>
                </div>
                <div class="kpi-value" data-kpi="citas-pendientes"><span class="kpi-skeleton"></span></div>
                <div class="kpi-meta">Requieren confirmación</div>
            </div>

            <a href="<?= e(url('admin.php?seccion=agenda')) ?>" class="kpi-card kpi-card-link">
                <div class="kpi-top">
                    <span class="kpi-label">Citas para hoy</span>
                    <span class="kpi-icon" aria-hidden="true"><span class="material-symbols-outlined">event</span></span>
                </div>
                <div class="kpi-value" data-kpi="citas"><span class="kpi-skeleton"></span></div>
                <div class="kpi-meta">Ver agenda de hoy →</div>
            </a>

            <a href="<?= e(url('admin.php?seccion=especialistas')) ?>" class="kpi-card kpi-card-link">
                <div class="kpi-top">
                    <span class="kpi-label">Especialistas</span>
                    <span class="kpi-icon info" aria-hidden="true"><span class="material-symbols-outlined">stethoscope</span></span>
                </div>
                <div class="kpi-value" data-kpi="especialistas"><span class="kpi-skeleton"></span></div>
                <div class="kpi-meta">Gestionar equipo →</div>
            </a>

            <div class="kpi-card">
                <div class="kpi-top">
                    <span class="kpi-label">Alertas de vacunas</span>
                    <span class="kpi-icon accent" aria-hidden="true"><span class="material-symbols-outlined">vaccines</span></span>
                </div>
                <div class="kpi-value" data-kpi="vacunas"><span class="kpi-skeleton"></span></div>
                <div class="kpi-meta" data-kpi-meta="vacunas">Próximos 30 días</div>
            </div>
        </section>

        <!-- Tabla de Citas Pendientes -->
        <section class="panel">
            <div class="panel-header">
                <h2 class="panel-title">
                    <span class="material-symbols-outlined" aria-hidden="true">pending_actions</span>
                    Solicitudes de Citas Pendientes
                </h2>
                <span class="panel-link" data-pending-count>—</span>
            </div>

            <div class="panel-body panel-body-flush" data-admin-pending-appointments>
                <div class="loading-block" aria-hidden="true" style="padding: 1.15rem;">
                    <div class="skeleton skeleton-row"></div>
                    <div class="skeleton skeleton-row"></div>
                    <div class="skeleton skeleton-row"></div>
                </div>
            </div>
        </section>

    <?php elseif ($seccion === 'especialistas'): ?>
        <!-- ====================================================================
             2. GESTIÓN Y AGREGAR ESPECIALISTAS
             ==================================================================== -->
        <section class="page-heading">
            <div>
                <span class="badge badge-brand">Cuerpo Médico</span>
                <h1>Especialistas de la Clínica</h1>
                <p>Gestiona y agrega médicos especialistas con sus credenciales de acceso al portal.</p>
            </div>

            <div class="page-heading-actions">
                <button type="button" class="btn btn-primary" data-modal-target="addSpecialistModal">
                    <span class="material-symbols-outlined" aria-hidden="true">person_add</span>
                    + Agregar Especialista
                </button>
            </div>
        </section>

        <section class="panel">
            <div class="panel-header">
                <h2 class="panel-title">
                    <span class="material-symbols-outlined" aria-hidden="true">stethoscope</span>
                    Médicos Veterinarios Registrados
                </h2>
                <span class="panel-link" data-specialists-count>—</span>
            </div>

            <div class="panel-body panel-body-flush" data-admin-specialists-list>
                <div class="loading-block" aria-hidden="true" style="padding: 1.15rem;">
                    <div class="skeleton skeleton-row"></div>
                    <div class="skeleton skeleton-row"></div>
                </div>
            </div>
        </section>

    <?php elseif ($seccion === 'servicios'): ?>
        <!-- ====================================================================
             3. GESTIÓN DE SERVICIOS (AÑADIR O ELIMINAR)
             ==================================================================== -->
        <section class="page-heading">
            <div>
                <span class="badge badge-brand">Catálogo General</span>
                <h1>Gestión de Servicios de la Clínica</h1>
                <p>Añade nuevos servicios clínicos y estéticos, o elimina servicios del catálogo oficial.</p>
            </div>

            <div class="page-heading-actions">
                <button type="button" class="btn btn-primary" data-modal-target="addServiceModal">
                    <span class="material-symbols-outlined" aria-hidden="true">add_circle</span>
                    + Añadir Servicio
                </button>
            </div>
        </section>

        <section class="panel">
            <div class="panel-header">
                <h2 class="panel-title">
                    <span class="material-symbols-outlined" aria-hidden="true">medical_services</span>
                    Catálogo de Servicios Médicos y Estéticos
                </h2>
                <span class="panel-link" data-services-count>—</span>
            </div>

            <div class="panel-body panel-body-flush" data-admin-services-list>
                <div class="loading-block" aria-hidden="true" style="padding: 1.15rem;">
                    <div class="skeleton skeleton-row"></div>
                    <div class="skeleton skeleton-row"></div>
                </div>
            </div>
        </section>

    <?php elseif ($seccion === 'agenda'): ?>
        <!-- ====================================================================
             3. AGENDA DEL DÍA Y ALERTAS
             ==================================================================== -->
        <section class="page-heading">
            <div>
                <span class="badge badge-accent">Operaciones</span>
                <h1>Agenda de Hoy</h1>
                <p>Citas programadas para la jornada de hoy en ambas sedes.</p>
            </div>

            <div class="page-heading-actions">
                <button type="button" class="btn btn-secondary" data-admin-refresh>
                    <span class="material-symbols-outlined" aria-hidden="true">refresh</span>
                    Actualizar
                </button>
            </div>
        </section>

        <section class="dashboard-grid">
            <div class="panel col-span-2">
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
                    </div>
                </div>
            </div>

            <div class="panel">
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
    <?php endif; ?>

</div>

<?php
render('partials/add-specialist-modal.php');
render('partials/add-service-modal.php');
require __DIR__ . '/../includes/app-footer.php';
