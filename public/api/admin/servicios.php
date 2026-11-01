<?php
declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

$user = require_api_auth(['admin']);
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$repo = new AdminRepository(db());

if ($method === 'GET') {
    json_ok([
        'servicios' => $repo->todosServicios(),
    ]);
}

if ($method === 'POST') {
    require_csrf();
    $data = read_json_body();
    $accion = trim((string) ($data['accion'] ?? ''));

    if ($accion === 'eliminar' || $accion === 'delete') {
        $servicioId = (int) ($data['servicio_id'] ?? 0);
        if ($servicioId <= 0) {
            json_error('ID de servicio inválido.', 422);
        }

        try {
            $resultado = $repo->eliminarServicio($servicioId);
            audit_log('servicio_eliminado', 'servicios', $servicioId, (int) $user['id']);
            json_ok($resultado);
        } catch (InvalidArgumentException $e) {
            json_error($e->getMessage(), 422);
        } catch (Throwable $e) {
            error_log('[ADMIN] Error eliminando servicio: ' . $e->getMessage());
            json_error('No se pudo eliminar el servicio.', 500);
        }
    }

    try {
        $nuevo = $repo->crearServicio($data);
        audit_log('servicio_creado', 'servicios', $nuevo['id'], (int) $user['id']);

        json_ok([
            'message'  => "El servicio '{$nuevo['nombre']}' fue añadido con éxito.",
            'servicio' => $nuevo,
        ], 201);
    } catch (InvalidArgumentException $e) {
        json_error($e->getMessage(), 422);
    } catch (Throwable $e) {
        error_log('[ADMIN] Error creando servicio: ' . $e->getMessage());
        json_error('No se pudo registrar el nuevo servicio.', 500);
    }
}

json_error('Método no permitido.', 405);

