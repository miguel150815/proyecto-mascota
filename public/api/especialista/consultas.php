<?php
declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

$user = require_api_auth(['especialista']);
$repo = new EspecialistaRepository(db());

$esp = $repo->porUsuarioId((int) $user['id']);
if ($esp === null) {
    json_error('No se encontró el perfil de especialista asociado a tu usuario.', 404);
}

$espId = (int) $esp['id'];
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
    $stats = $repo->stats($espId);
    $consultas = $repo->consultasAsignadas($espId);
    $historial = $repo->historialServicios($espId);
    $vacunas = $repo->vacunaciones($espId);
    $catalogoVacunas = $repo->catalogoVacunas();
    $mascotas = $repo->mascotasParaVacunacion();

    json_ok([
        'especialista'      => $esp,
        'stats'             => $stats,
        'consultas'         => $consultas,
        'historial'         => $historial,
        'vacunas'           => $vacunas,
        'catalogo_vacunas'  => $catalogoVacunas,
        'mascotas'          => $mascotas,
    ]);
}

if ($method === 'POST') {
    require_csrf();
    $data = read_json_body();
    $accion = trim((string) ($data['accion'] ?? ''));

    if ($accion === 'registrar_vacuna') {
        try {
            $resultado = $repo->registrarVacunacion($espId, $data);
            audit_log('especialista_aplico_vacuna', 'vacunaciones', $resultado['id'], (int) $user['id']);
            json_ok([
                'message'            => '¡Vacuna registrada con éxito en el carnet del paciente!',
                'certificado_codigo' => $resultado['certificado_codigo'],
            ]);
        } catch (InvalidArgumentException $e) {
            json_error($e->getMessage(), 422);
        } catch (Throwable $e) {
            error_log('[ESPECIALISTA] Error registrando vacuna: ' . $e->getMessage());
            json_error('No se pudo registrar la vacunación.', 500);
        }
    }

    $citaId = (int) ($data['cita_id'] ?? 0);

    if ($citaId <= 0) {
        json_error('ID de cita inválido.', 422);
    }

    if ($accion === 'aceptar') {
        $ok = $repo->aceptarConsulta($citaId, $espId);
        if ($ok) {
            audit_log('especialista_acepto_consulta', 'citas', $citaId, (int) $user['id']);
            json_ok(['message' => '¡Consulta aceptada y confirmada con éxito!']);
        }
        json_error('No se pudo aceptar la consulta.', 400);
    }

    if ($accion === 'completar') {
        $notas = isset($data['notas']) && trim((string) $data['notas']) !== ''
            ? trim((string) $data['notas'])
            : null;

        $ok = $repo->completarConsulta($citaId, $espId, $notas);
        if ($ok) {
            audit_log('especialista_completo_consulta', 'citas', $citaId, (int) $user['id']);
            json_ok(['message' => '¡Consulta marcada como completada!']);
        }
        json_error('No se pudo completar la consulta.', 400);
    }

    json_error('Acción no válida.', 422);
}

json_error('Método no permitido.', 405);

