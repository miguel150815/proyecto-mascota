<?php
declare(strict_types=1);

/**
 * Escapa cualquier valor antes de imprimirlo en HTML.
 */
function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Construye la URL de un recurso dentro de /public/assets.
 */
function asset(string $path): string
{
    return APP_URL . '/assets/' . ltrim($path, '/');
}

/**
 * Construye una URL interna de la aplicación.
 */
function url(string $path = ''): string
{
    return APP_URL . '/' . ltrim($path, '/');
}

/**
 * Renderiza un partial o componente pasándole variables de forma aislada.
 */
function render(string $template, array $data = []): void
{
    $file = __DIR__ . '/' . ltrim($template, '/');

    if (!is_file($file)) {
        throw new RuntimeException('Template no encontrado: ' . $template);
    }

    extract($data, EXTR_SKIP);

    require $file;
}

/**
 * Indica si una ruta coincide con la página actual (para estados activos).
 */
function is_current(string $path, string $current): bool
{
    return trim($path, '/') === trim($current, '/');
}

/**
 * Normaliza texto proveniente del usuario antes de persistirlo.
 * El escapado HTML se hace siempre en la salida con e().
 */
function sanitize_text(mixed $value, int $maxLength = 255): string
{
    $text = trim((string) $value);
    $text = strip_tags($text);
    $text = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $text) ?? '';
    $text = preg_replace('/\s+/u', ' ', $text) ?? '';

    return mb_substr($text, 0, $maxLength);
}

function is_valid_email(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false && mb_strlen($email) <= 150;
}

function is_valid_phone(string $phone): bool
{
    return preg_match('/^[0-9+\-().\s]{7,25}$/', $phone) === 1;
}

function parse_iso_date(string $date): ?DateTimeImmutable
{
    $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
    $errors = DateTimeImmutable::getLastErrors();

    if ($parsed === false || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))) {
        return null;
    }

    return $parsed;
}

/**
 * Etiqueta legible de edad a partir de la fecha de nacimiento.
 */
function age_label(?string $birthDate): string
{
    if ($birthDate === null || $birthDate === '') {
        return 'Edad no registrada';
    }

    try {
        $birth = new DateTimeImmutable($birthDate);
    } catch (Exception) {
        return 'Edad no registrada';
    }

    $now = new DateTimeImmutable('today');
    $diff = $birth->diff($now);

    if ($diff->y > 0) {
        return $diff->y . ($diff->y === 1 ? ' año' : ' años');
    }

    if ($diff->m > 0) {
        return $diff->m . ($diff->m === 1 ? ' mes' : ' meses');
    }

    return 'Menos de 1 mes';
}

/**
 * Formatea una fecha ISO en español sin depender de la extensión intl.
 */
function date_es(?string $date, bool $withTime = false): string
{
    if ($date === null || $date === '') {
        return '—';
    }

    try {
        $value = new DateTimeImmutable($date);
    } catch (Exception) {
        return '—';
    }

    $months = [
        1 => 'ene', 'feb', 'mar', 'abr', 'may', 'jun',
        'jul', 'ago', 'sep', 'oct', 'nov', 'dic',
    ];

    $formatted = $value->format('j') . ' ' . $months[(int) $value->format('n')] . ' ' . $value->format('Y');

    return $withTime ? $formatted . ' · ' . $value->format('H:i') : $formatted;
}

function species_label(string $species): string
{
    return match ($species) {
        'canino' => 'Canino',
        'felino' => 'Felino',
        'ave'    => 'Ave / Exótico',
        default  => 'Otro',
    };
}

function initials(string $name): string
{
    $parts = preg_split('/\s+/u', trim($name)) ?: [];
    $parts = array_values(array_filter($parts));

    if ($parts === []) {
        return 'EP';
    }

    $first = mb_substr($parts[0], 0, 1);
    $second = isset($parts[1]) ? mb_substr($parts[1], 0, 1) : '';

    return mb_strtoupper($first . $second);
}

function role_label(string $role): string
{
    return match ($role) {
        'admin'        => 'Administrador',
        'especialista' => 'Especialista',
        'cliente'      => 'Tutor / Cliente',
        default        => 'Usuario',
    };
}


