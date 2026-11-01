<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/init.php';

auth_require_role(['cliente']);

$appUser = auth_user();
$firstName = explode(' ', $appUser['nombre'])[0];
$seccion = trim((string) ($_GET['seccion'] ?? 'inicio'));

$seccionesValidas = ['inicio', 'mascotas', 'vacunas', 'historial', 'perfil'];
if (!in_array($seccion, $seccionesValidas, true)) {
    $seccion = 'inicio';
}

$pageTitle = match ($seccion) {
    'mascotas'  => 'Mis Mascotas | ' . APP_NAME,
    'vacunas'   => 'Vacunas y Refuerzos | ' . APP_NAME,
    'historial' => 'Historial de Servicios | ' . APP_NAME,
    'perfil'    => 'Mi Perfil | ' . APP_NAME,
    default     => 'Mi Panel de Tutor | ' . APP_NAME,
};

$pageDescription = 'Panel del tutor en El Placer de la Mascota.';
$pageStyles = ['css/pages/cliente.css'];
$pageScripts = ['js/pages/cliente.js'];
$activeNav = $seccion;

$navItems = [
    ['key' => 'inicio',    'label' => 'Menú Principal', 'icon' => 'home',            'href' => 'cliente.php'],
    ['key' => 'mascotas',  'label' => 'Mis Mascotas',   'icon' => 'pets',            'href' => 'cliente.php?seccion=mascotas'],
    ['key' => 'vacunas',   'label' => 'Vacunas',        'icon' => 'vaccines',        'href' => 'cliente.php?seccion=vacunas'],
    ['key' => 'historial', 'label' => 'Historial',      'icon' => 'history',         'href' => 'cliente.php?seccion=historial'],
    ['key' => 'perfil',    'label' => 'Mi Perfil',      'icon' => 'account_circle',  'href' => 'cliente.php?seccion=perfil'],
];

require __DIR__ . '/../includes/app-header.php';
?>

<div data-client-page data-user-name="<?= e($appUser['nombre']) ?>" data-user-email="<?= e($appUser['email']) ?>" data-current-section="<?= e($seccion) ?>">

    <?php if ($seccion === 'inicio'): ?>
        <!-- ====================================================================
             1. MENÚ PRINCIPAL / RESUMEN
             ==================================================================== -->
        <section class="page-heading">
            <div>
                <span class="badge badge-brand">Portal del Tutor</span>
                <h1>Hola, <?= e($firstName) ?> 👋</h1>
                <p>Resumen general de salud y citas para tus mascotas.</p>
            </div>

            <div class="page-heading-actions">
                <button type="button" class="btn btn-primary" data-modal-target="clientBookingModal">
                    <span class="material-symbols-outlined" aria-hidden="true">event_available</span>
                    Agendar cita
                </button>
            </div>
        </section>

        <!-- Indicadores clave -->
        <section class="kpi-grid" aria-label="Resumen de mi cuenta">
            <a href="<?= e(url('cliente.php?seccion=mascotas')) ?>" class="kpi-card kpi-card-link">
                <div class="kpi-top">
                    <span class="kpi-label">Mis mascotas</span>
                    <span class="kpi-icon" aria-hidden="true"><span class="material-symbols-outlined">pets</span></span>
                </div>
                <div class="kpi-value" data-kpi="mascotas"><span class="kpi-skeleton"></span></div>
                <div class="kpi-meta" data-kpi-meta="mascotas">Registradas en el sistema</div>
            </a>

            <div class="kpi-card">
                <div class="kpi-top">
                    <span class="kpi-label">Próximas citas</span>
                    <span class="kpi-icon accent" aria-hidden="true"><span class="material-symbols-outlined">event</span></span>
                </div>
                <div class="kpi-value" data-kpi="citas"><span class="kpi-skeleton"></span></div>
                <div class="kpi-meta" data-kpi-meta="citas">Consultas activas</div>
            </div>

            <a href="<?= e(url('cliente.php?seccion=vacunas')) ?>" class="kpi-card kpi-card-link">
                <div class="kpi-top">
                    <span class="kpi-label">Próximo refuerzo</span>
                    <span class="kpi-icon info" aria-hidden="true"><span class="material-symbols-outlined">vaccines</span></span>
                </div>
                <div class="kpi-value kpi-value-date" data-kpi="refuerzo"><span class="kpi-skeleton"></span></div>
                <div class="kpi-meta" data-kpi-meta="refuerzo">Próxima inmunización</div>
            </a>

            <a href="<?= e(url('cliente.php?seccion=historial')) ?>" class="kpi-card kpi-card-link">
                <div class="kpi-top">
                    <span class="kpi-label">Servicios hechos</span>
                    <span class="kpi-icon warn" aria-hidden="true"><span class="material-symbols-outlined">history</span></span>
                </div>
                <div class="kpi-value" data-kpi="historial-count"><span class="kpi-skeleton"></span></div>
                <div class="kpi-meta">Ver historial completo →</div>
            </a>
        </section>

        <!-- Próximas Citas y Acceso Rápido a Mascotas -->
        <section class="dashboard-grid">
            <div class="panel col-span-2">
                <div class="panel-header">
                    <h2 class="panel-title">
                        <span class="material-symbols-outlined" aria-hidden="true">calendar_month</span>
                        Próximas citas programadas
                    </h2>
                    <button type="button" class="btn btn-secondary btn-sm" data-modal-target="clientBookingModal">
                        + Nueva cita
                    </button>
                </div>

                <div class="panel-body" data-appointments>
                    <div class="loading-block" aria-hidden="true">
                        <div class="skeleton skeleton-row"></div>
                        <div class="skeleton skeleton-row"></div>
                    </div>
                </div>
            </div>

            <div class="panel">
                <div class="panel-header">
                    <h2 class="panel-title">
                        <span class="material-symbols-outlined" aria-hidden="true">pets</span>
                        Mis Mascotas
                    </h2>
                    <a href="<?= e(url('cliente.php?seccion=mascotas')) ?>" class="panel-link">Ver todas</a>
                </div>

                <div class="panel-body" data-pets-preview>
                    <div class="loading-block" aria-hidden="true">
                        <div class="skeleton skeleton-row"></div>
                    </div>
                </div>
            </div>
        </section>

    <?php elseif ($seccion === 'mascotas'): ?>
        <!-- ====================================================================
             2. PANTALLA EXCLUSIVA: MIS MASCOTAS (CON AGREGAR MASCOTA)
             ==================================================================== -->
        <section class="page-heading">
            <div>
                <span class="badge badge-brand">Gestión de Pacientes</span>
                <h1>Mis Mascotas</h1>
                <p>Registra y administra a cada uno de tus compañeros para su atención veterinaria.</p>
            </div>

            <div class="page-heading-actions">
                <button type="button" class="btn btn-primary" data-modal-target="addPetModal">
                    <span class="material-symbols-outlined" aria-hidden="true">add_circle</span>
                    + Registrar nueva mascota
                </button>
            </div>
        </section>

        <section class="panel">
            <div class="panel-header">
                <h2 class="panel-title">
                    <span class="material-symbols-outlined" aria-hidden="true">pets</span>
                    Mascotas registradas a tu nombre
                </h2>
            </div>
            <div class="panel-body" data-pets-full>
                <div class="loading-block" aria-hidden="true">
                    <div class="skeleton skeleton-row"></div>
                    <div class="skeleton skeleton-row"></div>
                </div>
            </div>
        </section>

    <?php elseif ($seccion === 'vacunas'): ?>
        <!-- ====================================================================
             3. PANTALLA EXCLUSIVA: VACUNAS Y REFUERZOS
             ==================================================================== -->
        <section class="page-heading">
            <div>
                <span class="badge badge-accent">Inmunización Certificada</span>
                <h1>Vacunas y Refuerzos</h1>
                <p>Registro oficial de vacunas aplicadas en la clínica y fechas estimadas de próximos refuerzos.</p>
            </div>
        </section>

        <section class="panel">
            <div class="panel-header">
                <h2 class="panel-title">
                    <span class="material-symbols-outlined" aria-hidden="true">vaccines</span>
                    Carnet de Inmunización
                </h2>
                <span class="panel-link" data-vaccine-count>—</span>
            </div>

            <div class="panel-body panel-body-flush" data-vaccines>
                <div class="loading-block" aria-hidden="true" style="padding: 1.15rem;">
                    <div class="skeleton skeleton-row"></div>
                    <div class="skeleton skeleton-row"></div>
                </div>
            </div>
        </section>

    <?php elseif ($seccion === 'historial'): ?>
        <!-- ====================================================================
             4. PANTALLA EXCLUSIVA: HISTORIAL DE SERVICIOS
             ==================================================================== -->
        <section class="page-heading">
            <div>
                <span class="badge badge-brand">Historial Médico</span>
                <h1>Historial de Servicios y Consultas</h1>
                <p>Registro de todas las atenciones médicas, consultas y servicios realizados a tus mascotas.</p>
            </div>
        </section>

        <section class="panel">
            <div class="panel-header">
                <h2 class="panel-title">
                    <span class="material-symbols-outlined" aria-hidden="true">history</span>
                    Atenciones clínicas realizadas
                </h2>
            </div>

            <div class="panel-body panel-body-flush" data-client-history>
                <div class="loading-block" aria-hidden="true" style="padding: 1.15rem;">
                    <div class="skeleton skeleton-row"></div>
                    <div class="skeleton skeleton-row"></div>
                </div>
            </div>
        </section>

    <?php elseif ($seccion === 'perfil'): ?>
        <!-- ====================================================================
             5. PANTALLA EXCLUSIVA: MI PERFIL
             ==================================================================== -->
        <section class="page-heading">
            <div>
                <span class="badge badge-brand">Cuenta de Usuario</span>
                <h1>Mi Perfil de Tutor</h1>
                <p>Tus datos de contacto registrados para avisos de citas y emergencias.</p>
            </div>
        </section>

        <section class="panel" style="max-width: 700px;">
            <div class="panel-header">
                <h2 class="panel-title">
                    <span class="material-symbols-outlined" aria-hidden="true">person</span>
                    Información personal
                </h2>
            </div>

            <div class="panel-body" data-profile>
                <div class="loading-block" aria-hidden="true">
                    <div class="skeleton skeleton-line"></div>
                    <div class="skeleton skeleton-line"></div>
                </div>
            </div>
        </section>
    <?php endif; ?>

</div>

<?php
render('partials/client-booking-modal.php');
render('partials/add-pet-modal.php');
require __DIR__ . '/../includes/app-footer.php';
