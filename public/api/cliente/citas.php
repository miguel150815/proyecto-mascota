<?php
declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

require_method('POST');
require_csrf();

$user = require_api_auth(['cliente']);
$data = read_json_body();

$payload = [
    'mascota_id'      => (int) ($data['mascota_id'] ?? 0),
    'servicio_id'     => (int) ($data['servicio_id'] ?? 0),
    'sede_id'         => (int) ($data['sede_id'] ?? 0),
    'especialista_id' => isset($data['especialista_id']) && $data['especialista_id'] !== ''
        ? (int) $data['especialista_id']
        : null,
    'fecha'           => sanitize_text($data['fecha'] ?? '', 10),
    'hora'            => sanitize_text($data['hora'] ?? '', 5),
    'motivo'          => sanitize_text($data['motivo'] ?? '', 255),
];

$errors = [];

if ($payload['mascota_id'] <= 0) {
    $errors['mascota_id'] = 'Selecciona una mascota.';
}

if ($payload['servicio_id'] <= 0) {
    $errors['servicio_id'] = 'Selecciona un servicio.';
}

if ($payload['sede_id'] <= 0) {
    $errors['sede_id'] = 'Selecciona una sede.';
}

if ($payload['fecha'] === '' || $payload['hora'] === '') {
    $errors['fecha'] = 'Indica la fecha y la hora de la cita.';
}

if ($errors !== []) {
    json_error('Revisa los datos de la cita.', 422, $errors);
}

$repository = new ClienteRepository(db());
$cita = $repository->crearCita((int) $user['id'], $payload);

audit_log('cita_creada', 'citas', (int) $cita['id']);

json_ok($cita, 201);
