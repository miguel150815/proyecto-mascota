<?php
/**
 * Cabecera de las pantallas privadas (cliente / administrador).
 *
 * Variables esperadas:
 *   $pageTitle, $pageDescription, $pageStyles[], $activeNav, $navItems[], $appUser
 */
$appUser = $appUser ?? auth_user();
$activeNav = $activeNav ?? 'inicio';
$pageTitle = $pageTitle ?? 'Panel | ' . APP_NAME;
$pageDescription = $pageDescription ?? 'Panel de gestión clínica de El Placer de la Mascota.';

if (!isset($navItems) || !is_array($navItems)) {
    $navItems = match ($appUser['rol']) {
        'admin' => [
            ['key' => 'inicio',        'label' => 'Citas Pendientes', 'icon' => 'pending_actions',  'href' => 'admin.php'],
            ['key' => 'especialistas', 'label' => 'Especialistas',    'icon' => 'stethoscope',      'href' => 'admin.php?seccion=especialistas'],
            ['key' => 'servicios',     'label' => 'Servicios',        'icon' => 'medical_services', 'href' => 'admin.php?seccion=servicios'],
            ['key' => 'agenda',        'label' => 'Agenda de hoy',    'icon' => 'calendar_month',   'href' => 'admin.php?seccion=agenda'],
        ],
        'especialista' => [
            ['key' => 'consultas', 'label' => 'Mis Consultas',        'icon' => 'stethoscope',     'href' => 'especialista.php'],
            ['key' => 'vacunas',   'label' => 'Vacunas y Dosis',      'icon' => 'vaccines',        'href' => 'especialista.php?seccion=vacunas'],
            ['key' => 'historial', 'label' => 'Historial de Servicios', 'icon' => 'history',       'href' => 'especialista.php?seccion=historial'],
            ['key' => 'perfil',    'label' => 'Mi Perfil Médico',     'icon' => 'account_circle',  'href' => 'especialista.php?seccion=perfil'],
        ],
        default => [
            ['key' => 'inicio',    'label' => 'Menú Principal',       'icon' => 'home',            'href' => 'cliente.php'],
            ['key' => 'mascotas',  'label' => 'Mis Mascotas',         'icon' => 'pets',            'href' => 'cliente.php?seccion=mascotas'],
            ['key' => 'vacunas',   'label' => 'Vacunas',              'icon' => 'vaccines',        'href' => 'cliente.php?seccion=vacunas'],
            ['key' => 'historial', 'label' => 'Historial',            'icon' => 'history',         'href' => 'cliente.php?seccion=historial'],
            ['key' => 'perfil',    'label' => 'Mi Perfil',            'icon' => 'account_circle',  'href' => 'cliente.php?seccion=perfil'],
        ],
    };
}

$styles = array_merge(
    [
        'css/tokens.css',
        'css/base.css',
        'css/components.css',
        'css/app.css',
    ],
    $pageStyles ?? []
);
?>
<!DOCTYPE html>
<html lang="es" data-api-base="<?= e(url('api')) ?>" data-env="<?= e(APP_ENV) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="theme-color" content="#75147C">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">

    <title><?= e($pageTitle) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap" rel="stylesheet">

    <?php foreach ($styles as $style): ?>
        <link rel="stylesheet" href="<?= e(asset($style)) ?>?v=<?= e(APP_VERSION) ?>">
    <?php endforeach; ?>
</head>
<body class="app-body">
<a class="skip-link" href="#main">Saltar al contenido principal</a>

<div class="app-shell">
    <?php render('partials/app-sidebar.php', [
        'appUser'   => $appUser,
        'navItems'  => $navItems,
        'activeNav' => $activeNav,
    ]); ?>

    <div class="app-main">
        <?php render('partials/app-topbar.php', [
            'appUser'     => $appUser,
            'activeNav'   => $activeNav,
            'navItems'    => $navItems,
        ]); ?>

        <main class="app-content" id="main">
