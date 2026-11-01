<?php
/** @var array $appUser */
/** @var array $navItems */
/** @var string $activeNav */

$current = null;
foreach ($navItems as $item) {
    if ($item['key'] === $activeNav) {
        $current = $item;
        break;
    }
}

$heading = $current['label'] ?? 'Panel';
$today = date_es(date('Y-m-d'));
?>
<header class="app-topbar">
    <div class="app-topbar-left">
        <button type="button" class="app-menu-toggle" data-sidebar-toggle aria-label="Abrir menú" aria-expanded="false">
            <span class="material-symbols-outlined">menu</span>
        </button>

        <div class="app-topbar-title">
            <span class="app-breadcrumb">Portal <?= match ($appUser['rol']) {
                'admin'        => 'administrativo',
                'especialista' => 'médico especialista',
                default        => 'del tutor',
            } ?></span>
            <h1><?= e($heading) ?></h1>
        </div>
    </div>

    <div class="app-topbar-actions">
        <span class="app-date"><?= e($today) ?></span>

        <a href="tel:+584129607767" class="app-emergency" title="Emergencias 24 horas">
            <span class="material-symbols-outlined" aria-hidden="true">call</span>
            <span>Urgencias</span>
        </a>

        <div class="app-topbar-user">
            <div class="app-avatar app-avatar-sm"><?= e(initials($appUser['nombre'])) ?></div>
            <div class="app-topbar-user-meta">
                <strong><?= e($appUser['nombre']) ?></strong>
                <span><?= e(role_label($appUser['rol'])) ?></span>
            </div>
        </div>

        <button type="button" class="app-logout" data-logout title="Cerrar sesión" aria-label="Cerrar sesión">
            <span class="material-symbols-outlined">logout</span>
        </button>
    </div>
</header>
