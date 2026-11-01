<?php
declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

$user = require_api_auth(['admin']);
require_method('POST');
require_csrf();

$data = read_json_body();
$citaId = (int) ($data['cita_id'] ?? 0);
$estado = trim((string) ($data['estado'] ?? ''));
$especialistaId = isset($data['especialista_id']) && $data['especialista_id'] !== '' ? (int) $data['especialista_id'] : null;

if ($citaId <= 0) {
    json_error('ID de cita inválido.', 422);
}

$repo = new AdminRepository(db());

try {
    $repo->actualizarEstadoCita($citaId, $estado, $especialistaId);
    audit_log("cita_estado_{$estado}", 'citas', $citaId, (int) $user['id']);

    json_ok([
        'cita_id' => $citaId,
        'estado'  => $estado,
        'message' => "La cita fue actualizada a '{$estado}' exitosamente.",
    ]);
} catch (InvalidArgumentException $e) {
    json_error($e->getMessage(), 422);
} catch (Throwable $e) {
    error_log('[ADMIN] Error actualizando cita: ' . $e->getMessage());
    json_error('No se pudo actualizar la cita.', 500);
}

