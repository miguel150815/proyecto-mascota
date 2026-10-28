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
    $navItems = $appUser['rol'] === 'admin' ? [
        ['key' => 'inicio', 'label' => 'Resumen', 'icon' => 'dashboard', 'href' => 'admin.php'],
        ['key' => 'agenda', 'label' => 'Agenda de hoy', 'icon' => 'calendar_month', 'href' => 'admin.php#agenda'],
        ['key' => 'pacientes', 'label' => 'Pacientes', 'icon' => 'pets', 'href' => 'admin.php#pacientes'],
        ['key' => 'vacunas', 'label' => 'Vacunas', 'icon' => 'vaccines', 'href' => 'admin.php#vacunas'],
    ] : [
        ['key' => 'inicio', 'label' => 'Inicio', 'icon' => 'home', 'href' => 'cliente.php'],
        ['key' => 'mascotas', 'label' => 'Mis mascotas', 'icon' => 'pets', 'href' => 'cliente.php#mascotas'],
        ['key' => 'citas', 'label' => 'Mis citas', 'icon' => 'calendar_month', 'href' => 'cliente.php#citas'],
        ['key' => 'vacunas', 'label' => 'Vacunas', 'icon' => 'vaccines', 'href' => 'cliente.php#vacunas'],
        ['key' => 'perfil', 'label' => 'Mi perfil', 'icon' => 'person', 'href' => 'cliente.php#perfil'],
    ];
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
