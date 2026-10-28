<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/init.php';

$site = require __DIR__ . '/../includes/data/site.php';

/*
 * El contenido clínico se sirve desde MySQL. Si la base de datos no está
 * disponible, la landing conserva el contenido editorial de respaldo en
 * includes/data/site.php (modo degradado, sin romper la página pública).
 */
try {
    $serviceRepository = new ServicioRepository(db());
    $serviceGroups = $serviceRepository->gruposParaLanding();

    if ($serviceGroups !== []) {
        $site['service_groups'] = $serviceGroups;
    }

    $specialistRepository = new EspecialistaRepository(db());
    $doctors = $specialistRepository->paraLanding();

    if ($doctors !== []) {
        $site['doctors'] = $doctors;
    }
} catch (Throwable $exception) {
    error_log('[LANDING] No se pudo cargar el contenido desde MySQL: ' . $exception->getMessage());
}

if (auth_check() && isset($_GET['login'])) {
    header('Location: ' . auth_home_for_role(auth_user()['rol']));
    exit;
}

$serviceOptions = [];
foreach ($site['service_groups'] as $group) {
    foreach ($group['items'] as $item) {
        $serviceOptions[] = $item['title'];
    }
}

$pageTitle = 'El Placer de la Mascota | Salud Veterinaria Especializada';
$pageDescription = 'Clínica veterinaria y centro de especialidades en Caracas. Urgencias 24 horas, cirugía, diagnóstico avanzado y estética profesional.';
$pageStyles = ['css/pages/home.css'];
$pageModals = ['partials/booking-modal.php'];

require __DIR__ . '/../includes/header.php';

render('partials/topbar.php', ['site' => $site]);
render('partials/navbar.php', ['site' => $site]);
?>

<a class="skip-link" href="#main">Saltar al contenido principal</a>

<main id="main">
    <!-- Hero Banner Principal -->
    <section class="hero-section">
        <div class="container hero-grid">
            <div class="hero-content">
                <div class="hero-badges">
                    <span class="badge badge-brand"><?= e($site['hero']['badge']) ?></span>
                    <span class="badge badge-emergency"><span class="pulse-dot"></span> Guardia 24 Horas Activa</span>
                </div>

                <h1 class="hero-title">
                    <?= e($site['hero']['title']) ?>
                    <span class="text-gradient"><?= e($site['hero']['title_highlight']) ?></span>
                </h1>

                <p class="hero-description"><?= e($site['hero']['description']) ?></p>

                <div class="hero-actions">
                    <button type="button" class="btn btn-primary hero-cta-primary" data-modal-target="bookingModal">
                        📅 Agendar Cita Veterinaria
                    </button>
                    <a href="tel:<?= e($site['contact']['emergency_phone_link']) ?>" class="btn btn-secondary hero-cta-secondary">
                        📞 Llamar a Urgencias (24h)
                    </a>
                </div>

                <div class="hero-metrics-pill">
                    <?php foreach ($site['hero']['metrics'] as $metric): ?>
                        <div class="hero-metric-item">
                            <div class="hero-metric-number"><?= e($metric['value']) ?></div>
                            <div class="hero-metric-label"><?= e($metric['label']) ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="hero-visual-wrapper">
                <div class="hero-visual-card">
                    <img
                        src="<?= e($site['hero']['image']) ?>"
                        alt="Atención de emergencia veterinaria 24 horas"
                        class="hero-img"
                        width="480"
                        height="380"
                        fetchpriority="high"
                    >

                    <div class="floating-emergency-tag">
                        <div class="emergency-text">
                            <h4>Atención Inmediata</h4>
                            <p>Equipo veterinario de guardia en Baruta y La Trinidad</p>
                        </div>
                        <a href="tel:<?= e($site['contact']['emergency_phone_link']) ?>" class="btn btn-primary btn-xs">
                            Contactar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Servicios: Área Médica y Área Estética -->
    <section class="services-section" id="servicios-medicos">
        <div class="container">
            <div class="section-header">
                <span class="badge badge-accent">Todo en un sólo lugar</span>
                <h2>Servicios Veterinarios Integrales</h2>
                <p>Contamos con infraestructura moderna y tecnología diagnóstica avanzada para acompañar a tu mascota en cada etapa de su vida.</p>
            </div>

            <?php foreach ($site['service_groups'] as $index => $group): ?>
                <div
                    class="category-divider<?= $index > 0 ? ' category-divider--spaced' : '' ?>"
                    <?php if ($index > 0): ?>id="<?= e($group['id']) ?>"<?php endif; ?>
                >
                    <h3><?= e($group['icon']) ?> <?= e($group['title']) ?></h3>
                    <div class="line"></div>
                </div>

                <div class="service-grid">
                    <?php foreach ($group['items'] as $service): ?>
                        <?php render('components/service-card.php', ['service' => $service]); ?>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Equipo Médico -->
    <section class="team-section" id="equipo-medico">
        <div class="container">
            <div class="section-header">
                <span class="badge badge-brand">Cuerpo Médico de Élite</span>
                <h2>Nuestros Especialistas</h2>
                <p>Médicos veterinarios con amplia trayectoria clínica dedicados a brindar una atención cálida, precisa y basada en la evidencia.</p>
            </div>

            <div class="team-grid">
                <?php foreach ($site['doctors'] as $doctor): ?>
                    <?php render('components/doctor-card.php', ['doctor' => $doctor]); ?>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Llamado a la acción -->
    <div class="container" id="citas">
        <div class="cta-banner">
            <div class="cta-inner">
                <h3>Tu mascota merece la mejor atención médica hoy</h3>
                <p>Agenda tu consulta presencial o accede a nuestro panel de control si eres especialista o administrador de la clínica.</p>
                <div class="cta-buttons">
                    <button type="button" class="btn btn-glass cta-glass" data-modal-target="bookingModal">
                        🗓️ Reservar Cita en Línea
                    </button>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
