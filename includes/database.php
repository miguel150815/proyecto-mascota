<?php
declare(strict_types=1);

/**
 * Conexión PDO única (lazy) con MySQL.
 */
function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        DB_HOST,
        DB_PORT,
        DB_NAME
    );

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_STRINGIFY_FETCHES  => false,
        ]);
    } catch (PDOException $exception) {
        error_log('[DB] ' . $exception->getMessage());

        if (APP_DEBUG) {
            throw new RuntimeException('No se pudo conectar a MySQL: ' . $exception->getMessage(), 0, $exception);
        }

        throw new RuntimeException('El servicio de base de datos no está disponible.');
    }

    return $pdo;
}
