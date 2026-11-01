<?php
declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

$user = require_api_auth(['admin']);
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$repo = new AdminRepository(db());

if ($method === 'GET') {
    json_ok(['especialistas' => $repo->todosEspecialistas()]);
}

if ($method === 'POST') {
    require_csrf();
    $data = read_json_body();

    try {
        $nuevo = $repo->agregarEspecialista($data);
        audit_log('crear_especialista', 'especialistas', (int) $nuevo['id'], (int) $user['id']);

        json_ok([
            'especialista' => $nuevo,
            'message'      => "¡Especialista {$nuevo['nombre']} registrado con éxito!",
        ], 201);
    } catch (InvalidArgumentException $e) {
        json_error($e->getMessage(), 422);
    } catch (Throwable $e) {
        error_log('[ADMIN] Error agregando especialista: ' . $e->getMessage());
        json_error('No se pudo registrar el especialista.', 500);
    }
}

json_error('Método no permitido.', 405);

