<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/init.php';

auth_require_role(['especialista']);

$appUser = auth_user();
$firstName = explode(' ', $appUser['nombre'])[0];
$seccion = trim((string) ($_GET['seccion'] ?? 'consultas'));

$seccionesValidas = ['consultas', 'vacunas', 'historial', 'perfil'];
if (!in_array($seccion, $seccionesValidas, true)) {
    $seccion = 'consultas';
}

$pageTitle = match ($seccion) {
    'vacunas'   => 'Control de Vacunas y Dosis | ' . APP_NAME,
    'historial' => 'Historial de Servicios | ' . APP_NAME,
    'perfil'    => 'Mi Perfil Clínico | ' . APP_NAME,
    default     => 'Panel del Especialista | ' . APP_NAME,
};

$pageDescription = 'Panel de atención médica y consultas para especialistas.';
$pageStyles = ['css/pages/admin.css'];
$pageScripts = ['js/pages/especialista.js'];
$activeNav = $seccion;

$navItems = [
    ['key' => 'consultas', 'label' => 'Mis Consultas',          'icon' => 'stethoscope',    'href' => 'especialista.php'],
    ['key' => 'vacunas',   'label' => 'Vacunas y Dosis',        'icon' => 'vaccines',       'href' => 'especialista.php?seccion=vacunas'],
    ['key' => 'historial', 'label' => 'Historial de Servicios', 'icon' => 'history',        'href' => 'especialista.php?seccion=historial'],
    ['key' => 'perfil',    'label' => 'Mi Perfil Médico',       'icon' => 'account_circle', 'href' => 'especialista.php?seccion=perfil'],
];

require __DIR__ . '/../includes/app-header.php';
?>

<div data-especialista-page data-current-section="<?= e($seccion) ?>">

    <?php if ($seccion === 'consultas'): ?>
        <!-- ====================================================================
             1. MIS CONSULTAS ASIGNADAS (ACEPTAR / COMPLETAR)
             ==================================================================== -->
        <section class="page-heading">
            <div>
                <span class="badge badge-brand">Cuerpo Médico</span>
                <h1>Buen día, <?= e($firstName) ?> 🩺</h1>
                <p>Aquí puedes revisar y aceptar las consultas asignadas a tu especialidad.</p>
            </div>

            <div class="page-heading-actions">
                <button type="button" class="btn btn-secondary" data-especialista-refresh>
                    <span class="material-symbols-outlined" aria-hidden="true">refresh</span>
                    Actualizar
                </button>
            </div>
        </section>

        <!-- Indicadores -->
        <section class="kpi-grid" aria-label="Indicadores del especialista">
            <div class="kpi-card" style="border-left: 4px solid var(--color-warning, #D97706);">
                <div class="kpi-top">
                    <span class="kpi-label">Pendientes por aceptar</span>
                    <span class="kpi-icon warn" aria-hidden="true"><span class="material-symbols-outlined">pending_actions</span></span>
                </div>
                <div class="kpi-value" data-kpi="pendientes"><span class="kpi-skeleton"></span></div>
                <div class="kpi-meta">Requieren tu confirmación</div>
            </div>

            <div class="kpi-card">
                <div class="kpi-top">
                    <span class="kpi-label">Consultas activas</span>
                    <span class="kpi-icon accent" aria-hidden="true"><span class="material-symbols-outlined">event</span></span>
                </div>
                <div class="kpi-value" data-kpi="confirmadas"><span class="kpi-skeleton"></span></div>
                <div class="kpi-meta">Aceptadas y programadas</div>
            </div>

            <div class="kpi-card">
                <div class="kpi-top">
                    <span class="kpi-label">Consultas para hoy</span>
                    <span class="kpi-icon info" aria-hidden="true"><span class="material-symbols-outlined">today</span></span>
                </div>
                <div class="kpi-value" data-kpi="hoy"><span class="kpi-skeleton"></span></div>
                <div class="kpi-meta">Agenda del día</div>
            </div>

            <a href="<?= e(url('especialista.php?seccion=historial')) ?>" class="kpi-card kpi-card-link">
                <div class="kpi-top">
                    <span class="kpi-label">Servicios realizados</span>
                    <span class="kpi-icon" aria-hidden="true"><span class="material-symbols-outlined">check_circle</span></span>
                </div>
                <div class="kpi-value" data-kpi="completadas"><span class="kpi-skeleton"></span></div>
                <div class="kpi-meta">Ver historial completo →</div>
            </a>
        </section>

        <!-- Listado de Consultas Asignadas -->
        <section class="panel">
            <div class="panel-header">
                <h2 class="panel-title">
                    <span class="material-symbols-outlined" aria-hidden="true">stethoscope</span>
                    Consultas Asignadas a Tu Atención
                </h2>
                <span class="panel-link" data-consultas-count>—</span>
            </div>

            <div class="panel-body panel-body-flush" data-especialista-consultas>
                <div class="loading-block" aria-hidden="true" style="padding: 1.15rem;">
                    <div class="skeleton skeleton-row"></div>
                    <div class="skeleton skeleton-row"></div>
                </div>
            </div>
        </section>

    <?php elseif ($seccion === 'vacunas'): ?>
        <!-- ====================================================================
             2. CONTROL Y REGISTRO DE VACUNAS APLICADAS
             ==================================================================== -->
        <section class="page-heading">
            <div>
                <span class="badge badge-accent">Inmunización Médica</span>
                <h1>Control y Aplicación de Vacunas</h1>
                <p>Registro de dosis biológicas aplicadas y emisión de certificados para pacientes.</p>
            </div>

            <div class="page-heading-actions">
                <button type="button" class="btn btn-primary" data-modal-target="registerVaccineModal">
                    <span class="material-symbols-outlined" aria-hidden="true">vaccines</span>
                    + Registrar Vacuna Aplicada
                </button>
            </div>
        </section>

        <section class="panel">
            <div class="panel-header">
                <h2 class="panel-title">
                    <span class="material-symbols-outlined" aria-hidden="true">verified</span>
                    Historial de Vacunaciones Registradas
                </h2>
                <span class="panel-link" data-vaccines-count>—</span>
            </div>

            <div class="panel-body panel-body-flush" data-especialista-vaccines>
                <div class="loading-block" aria-hidden="true" style="padding: 1.15rem;">
                    <div class="skeleton skeleton-row"></div>
                    <div class="skeleton skeleton-row"></div>
                </div>
            </div>
        </section>

    <?php elseif ($seccion === 'historial'): ?>
        <!-- ====================================================================
             2. HISTORIAL DE SERVICIOS HECHOS POR EL ESPECIALISTA
             ==================================================================== -->
        <section class="page-heading">
            <div>
                <span class="badge badge-brand">Registro Clínico</span>
                <h1>Historial de Servicios Hechos</h1>
                <p>Consultas y procedimientos atendidos y finalizados por tu persona.</p>
            </div>
        </section>

        <section class="panel">
            <div class="panel-header">
                <h2 class="panel-title">
                    <span class="material-symbols-outlined" aria-hidden="true">history</span>
                    Consultas Médicas Finalizadas
                </h2>
                <span class="panel-link" data-historial-count>—</span>
            </div>

            <div class="panel-body panel-body-flush" data-especialista-history>
                <div class="loading-block" aria-hidden="true" style="padding: 1.15rem;">
                    <div class="skeleton skeleton-row"></div>
                    <div class="skeleton skeleton-row"></div>
                </div>
            </div>
        </section>

    <?php elseif ($seccion === 'perfil'): ?>
        <!-- ====================================================================
             3. PERFIL CLÍNICO DEL ESPECIALISTA
             ==================================================================== -->
        <section class="page-heading">
            <div>
                <span class="badge badge-brand">Cuerpo Médico</span>
                <h1>Mi Perfil Clínico</h1>
                <p>Información profesional y especialidad médica registrada.</p>
            </div>
        </section>

        <section class="panel" style="max-width: 700px;">
            <div class="panel-header">
                <h2 class="panel-title">
                    <span class="material-symbols-outlined" aria-hidden="true">person</span>
                    Datos del Médico Especialista
                </h2>
            </div>

            <div class="panel-body" data-especialista-profile>
                <div class="loading-block" aria-hidden="true">
                    <div class="skeleton skeleton-line"></div>
                    <div class="skeleton skeleton-line"></div>
                </div>
            </div>
        </section>
    <?php endif; ?>

</div>

<?php
render('partials/complete-consultation-modal.php');
render('partials/register-vaccine-modal.php');
require __DIR__ . '/../includes/app-footer.php';

