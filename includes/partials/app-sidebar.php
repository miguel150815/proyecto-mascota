<?php
/** @var array $appUser */
/** @var array $navItems */
/** @var string $activeNav */
?>
<aside class="app-sidebar" data-sidebar aria-label="Navegación del panel">
    <div class="app-sidebar-head">
        <a href="<?= e(url()) ?>" class="app-brand" aria-label="Ir a la web principal">
            <img
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuCCJCbZM9tU1VNQJtIXENGcGqpPXxJ79C-39Aqh2HT0LGF_4hbae-i2CzHcS1yjeXzDgOKGE72YAgBgP0CHCp-9xV3d2Autkhomrni0bYyjWbxkNnKR6zbaxNWvzlal39eDfb0C_kT3ffT2_uDwnboolWAVl01WTd0aeJyOnAYiTwXXDAZcdyTgmvcRanvgiDl9i43ExlR5m6dXLSBM1Egl24HLR6TQIaMKEW0ZY4i1gFF4GRH5z2uccg"
                alt="Logo El Placer de la Mascota"
                width="40"
                height="40"
            >
            <span>
                <strong>Salud Veterinaria</strong>
                <small>El Placer de la Mascota</small>
            </span>
        </a>

        <button type="button" class="app-sidebar-close" data-sidebar-close aria-label="Cerrar menú">
            <span class="material-symbols-outlined">close</span>
        </button>
    </div>

    <nav class="app-nav">
        <p class="app-nav-label"><?= $appUser['rol'] === 'admin' ? 'Administración' : 'Mi cuenta' ?></p>

        <?php foreach ($navItems as $item): ?>
            <a
                href="<?= e(url($item['href'])) ?>"
                class="app-nav-link<?= $activeNav === $item['key'] ? ' is-active' : '' ?>"
                <?= $activeNav === $item['key'] ? 'aria-current="page"' : '' ?>
            >
                <span class="material-symbols-outlined" aria-hidden="true"><?= e($item['icon']) ?></span>
                <span><?= e($item['label']) ?></span>
            </a>
        <?php endforeach; ?>

        <p class="app-nav-label app-nav-label-spaced">Clínica</p>
        <a href="<?= e(url('index.php#citas')) ?>" class="app-nav-link">
            <span class="material-symbols-outlined" aria-hidden="true">event_available</span>
            <span>Reservar cita</span>
        </a>
        <a href="tel:+584129607767" class="app-nav-link">
            <span class="material-symbols-outlined" aria-hidden="true">emergency</span>
            <span>Urgencias 24h</span>
        </a>
    </nav>

    <div class="app-sidebar-foot">
        <div class="app-user-card">
            <div class="app-avatar"><?= e(initials($appUser['nombre'])) ?></div>
            <div class="app-user-meta">
                <strong><?= e($appUser['nombre']) ?></strong>
                <span><?= e(role_label($appUser['rol'])) ?></span>
            </div>
            <button type="button" class="app-logout-icon" data-logout aria-label="Cerrar sesión" title="Cerrar sesión">
                <span class="material-symbols-outlined">logout</span>
            </button>
        </div>
    </div>
</aside>

<button type="button" class="app-sidebar-backdrop" data-sidebar-close aria-label="Cerrar menú" tabindex="-1"></button>
