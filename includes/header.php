<?php
/**
 * Cabecera común del documento.
 *
 * Variables esperadas (opcionales):
 *   $pageTitle, $pageDescription, $pageStyles[], $pageBodyClass
 */
$pageTitle = $pageTitle ?? APP_NAME . ' | ' . APP_TAGLINE;
$pageDescription = $pageDescription ?? 'Clínica veterinaria y centro de especialidades en Caracas. Urgencias 24 horas, cirugía, diagnóstico avanzado y estética profesional.';
$pageBodyClass = $pageBodyClass ?? '';

$styles = array_merge(
    [
        'css/tokens.css',
        'css/base.css',
        'css/components.css',
        'css/layout.css',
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

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= e(APP_NAME) ?>">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDescription) ?>">
    <meta property="og:locale" content="es_VE">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <?php foreach ($styles as $style): ?>
        <link rel="stylesheet" href="<?= e(asset($style)) ?>?v=<?= e(APP_VERSION) ?>">
    <?php endforeach; ?>
</head>
<body class="<?= e($pageBodyClass) ?>">
