<?php
/** @var array $site */

$currentUser = auth_user();
$panelUrl = auth_home_for_role($currentUser['rol'] ?? null);
$firstName = $currentUser !== null ? explode(' ', $currentUser['nombre'])[0] : '';
?>
<header class="navbar" data-navbar>
    <div class="container navbar-inner">
        <a href="<?= e(url()) ?>" class="brand-logo-container" aria-label="<?= e($site['brand']['name'] . ' ' . $site['brand']['subtitle']) ?>">
            <img
                src="<?= e($site['brand']['logo']) ?>"
                alt="Logo <?= e($site['brand']['subtitle']) ?>"
                class="brand-logo-img"
                width="46"
                height="46"
                fetchpriority="high"
            >
            <div class="brand-meta">
                <p class="brand-name"><?= e($site['brand']['name']) ?></p>
                <span><?= e($site['brand']['subtitle']) ?></span>
            </div>
        </a>

        <nav class="nav-menu" id="primaryNav" data-nav-menu aria-label="Navegación principal">
            <?php foreach ($site['navigation'] as $item): ?>
                <a href="<?= e($item['href']) ?>" class="nav-link" data-nav-link><?= e($item['label']) ?></a>
            <?php endforeach; ?>

            <div class="nav-mobile-actions">
                <?php if ($currentUser !== null): ?>
                    <a href="<?= e($panelUrl) ?>" class="btn btn-primary">Mi panel</a>
                    <button type="button" class="btn btn-secondary" data-logout>Cerrar sesión</button>
                <?php else: ?>
                    <button type="button" class="btn btn-secondary" data-modal-target="loginModal">Iniciar Sesión</button>
                    <button type="button" class="btn btn-primary" data-modal-target="bookingModal">Gestionar Citas</button>
                <?php endif; ?>
            </div>
        </nav>

        <div class="nav-actions">
            <?php if ($currentUser !== null): ?>
                <span class="nav-session">Hola, <?= e($firstName) ?></span>
                <a href="<?= e($panelUrl) ?>" class="btn btn-secondary">Mi panel</a>
                <button type="button" class="btn btn-primary" data-logout>Cerrar sesión</button>
            <?php else: ?>
                <button type="button" class="btn btn-secondary" data-modal-target="loginModal">Iniciar Sesión</button>
                <button type="button" class="btn btn-primary" data-modal-target="bookingModal">Gestionar Citas</button>
            <?php endif; ?>
        </div>

        <button
            type="button"
            class="nav-toggle"
            data-nav-toggle
            aria-controls="primaryNav"
            aria-expanded="false"
            aria-label="Abrir menú de navegación"
        >
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
</header>
