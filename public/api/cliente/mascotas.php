<?php
declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

$user = require_api_auth(['cliente']);
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$repo = new ClienteRepository(db());

if ($method === 'GET') {
    $tutor = $repo->tutorByUser((int) $user['id']);
    if ($tutor === null) {
        json_ok(['mascotas' => []]);
    }

    $mascotas = $repo->mascotas((int) $tutor['id']);
    json_ok(['mascotas' => $mascotas]);
}

if ($method === 'POST') {
    require_csrf();
    $data = read_json_body();

    try {
        $mascota = $repo->agregarMascota((int) $user['id'], $data);
        audit_log('crear_mascota', 'mascotas', (int) $mascota['id'], (int) $user['id']);

        json_ok([
            'mascota' => $mascota,
            'message' => '¡Mascota registrada exitosamente!',
        ], 201);
    } catch (InvalidArgumentException $e) {
        json_error($e->getMessage(), 422);
    } catch (Throwable $e) {
        error_log('[API] Error agregando mascota: ' . $e->getMessage());
        json_error('No se pudo registrar la mascota. Intenta nuevamente.', 500);
    }
}

json_error('Método no permitido', 405);

