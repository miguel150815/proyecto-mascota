<?php
declare(strict_types=1);

final class ClienteRepository
{
    public function __construct(private readonly PDO $db)
    {
    }

    public function tutorByUser(int $userId): ?array
    {
        $statement = $this->db->prepare(
            'SELECT id, usuario_id, cedula, direccion
             FROM tutores
             WHERE usuario_id = :usuario_id
             LIMIT 1'
        );

        $statement->execute(['usuario_id' => $userId]);

        $tutor = $statement->fetch();

        return $tutor ?: null;
    }

    public function mascotas(int $tutorId): array
    {
        $statement = $this->db->prepare(
            'SELECT m.id, m.nombre, m.especie, m.raza, m.fecha_nacimiento, m.peso_kg,
                    m.microchip, m.foto_url, s.nombre AS sede
             FROM mascotas m
             LEFT JOIN sedes s ON s.id = m.sede_preferida_id
             WHERE m.tutor_id = :tutor_id AND m.activo = 1
             ORDER BY m.nombre ASC'
        );

        $statement->execute(['tutor_id' => $tutorId]);

        return $statement->fetchAll();
    }

    public function resumen(int $userId): array
    {
        $tutor = $this->tutorByUser($userId);

        if ($tutor === null) {
            return [
                'tutor'    => null,
                'mascotas' => [],
                'citas'    => [],
                'vacunas'  => [],
                'stats'    => [
                    'mascotas'           => 0,
                    'citas_proximas'     => 0,
                    'proximo_refuerzo'   => null,
                    'vacunas_por_vencer' => 0,
                    'vacunas_aplicadas'  => 0,
                ],
            ];
        }

        $tutorId = (int) $tutor['id'];

        return [
            'tutor'     => $tutor,
            'mascotas'  => $this->mascotas($tutorId),
            'citas'     => $this->proximasCitas($tutorId),
            'vacunas'   => $this->vacunaciones($tutorId),
            'historial' => $this->historial($tutorId),
            'stats'     => $this->stats($tutorId),
        ];
    }

    public function proximasCitas(int $tutorId): array
    {
        $statement = $this->db->prepare(
            "SELECT c.id, c.fecha_hora, c.duracion_minutos, c.estado, c.motivo,
                    m.nombre AS mascota, m.especie, m.foto_url AS mascota_foto,
                    s.nombre AS servicio, s.categoria,
                    COALESCE(u.nombre, 'Por asignar') AS especialista,
                    e.especialidad,
                    sd.nombre AS sede
             FROM citas c
             INNER JOIN mascotas m ON m.id = c.mascota_id
             INNER JOIN servicios s ON s.id = c.servicio_id
             INNER JOIN sedes sd ON sd.id = c.sede_id
             LEFT JOIN especialistas e ON e.id = c.especialista_id
             LEFT JOIN usuarios u ON u.id = e.usuario_id
             WHERE m.tutor_id = :tutor_id
               AND c.fecha_hora >= NOW()
               AND c.estado IN ('pendiente', 'confirmada')
             ORDER BY c.fecha_hora ASC
             LIMIT 10"
        );

        $statement->execute(['tutor_id' => $tutorId]);

        return $statement->fetchAll();
    }

    public function vacunaciones(int $tutorId): array
    {
        $statement = $this->db->prepare(
            "SELECT va.id, m.nombre AS mascota, v.nombre AS vacuna, va.dosis,
                    va.fecha_aplicacion, va.proximo_refuerzo, va.certificado_codigo,
                    va.estado, DATEDIFF(va.proximo_refuerzo, CURDATE()) AS dias_para_refuerzo
             FROM vacunaciones va
             INNER JOIN mascotas m ON m.id = va.mascota_id
             INNER JOIN vacunas v ON v.id = va.vacuna_id
             WHERE m.tutor_id = :tutor_id
             ORDER BY (va.proximo_refuerzo IS NULL), va.proximo_refuerzo ASC
             LIMIT 20"
        );

        $statement->execute(['tutor_id' => $tutorId]);

        return $statement->fetchAll();
    }

    public function historial(int $tutorId): array
    {
        $statement = $this->db->prepare(
            "SELECT c.id, c.fecha_hora, c.duracion_minutos, c.estado, c.motivo, c.notas,
                    m.nombre AS mascota, m.especie, m.foto_url AS mascota_foto,
                    s.nombre AS servicio, s.categoria, s.precio_usd,
                    COALESCE(u.nombre, 'Por asignar') AS especialista,
                    COALESCE(e.especialidad, 'Medicina General') AS especialidad,
                    sd.nombre AS sede
             FROM citas c
             INNER JOIN mascotas m ON m.id = c.mascota_id
             INNER JOIN servicios s ON s.id = c.servicio_id
             INNER JOIN sedes sd ON sd.id = c.sede_id
             LEFT JOIN especialistas e ON e.id = c.especialista_id
             LEFT JOIN usuarios u ON u.id = e.usuario_id
             WHERE m.tutor_id = :tutor_id
             ORDER BY c.fecha_hora DESC
             LIMIT 50"
        );

        $statement->execute(['tutor_id' => $tutorId]);

        return $statement->fetchAll();
    }

    /**
     * Permite a un tutor registrar una nueva mascota a su nombre.
     *
     * @throws InvalidArgumentException
     */
    public function agregarMascota(int $usuarioId, array $data): array
    {
        $tutor = $this->tutorByUser($usuarioId);

        if ($tutor === null) {
            throw new InvalidArgumentException('No existe un perfil de tutor asociado a tu cuenta.');
        }

        $tutorId = (int) $tutor['id'];
        $nombre = trim((string) ($data['nombre'] ?? ''));

        if ($nombre === '' || mb_strlen($nombre) > 80) {
            throw new InvalidArgumentException('El nombre de la mascota es requerido y no puede superar 80 caracteres.');
        }

        $especie = trim((string) ($data['especie'] ?? 'canino'));
        if (!in_array($especie, ['canino', 'felino', 'ave', 'otro'], true)) {
            throw new InvalidArgumentException('Selecciona una especie válida.');
        }

        $raza = isset($data['raza']) && trim((string) $data['raza']) !== ''
            ? mb_substr(trim((string) $data['raza']), 0, 80)
            : null;

        $fechaNac = isset($data['fecha_nacimiento']) && trim((string) $data['fecha_nacimiento']) !== ''
            ? trim((string) $data['fecha_nacimiento'])
            : null;

        if ($fechaNac !== null && !parse_iso_date($fechaNac)) {
            throw new InvalidArgumentException('La fecha de nacimiento no es válida.');
        }

        $peso = isset($data['peso_kg']) && trim((string) $data['peso_kg']) !== ''
            ? (float) $data['peso_kg']
            : null;

        if ($peso !== null && $peso < 0) {
            throw new InvalidArgumentException('El peso debe ser mayor o igual a 0.');
        }

        $microchip = isset($data['microchip']) && trim((string) $data['microchip']) !== ''
            ? mb_substr(trim((string) $data['microchip']), 0, 40)
            : null;

        if ($microchip !== null) {
            $chk = $this->db->prepare('SELECT id FROM mascotas WHERE microchip = :chip LIMIT 1');
            $chk->execute(['chip' => $microchip]);
            if ($chk->fetchColumn() !== false) {
                throw new InvalidArgumentException('El microchip ingresado ya se encuentra registrado.');
            }
        }

        $sedeId = isset($data['sede_preferida_id']) && (int) $data['sede_preferida_id'] > 0
            ? (int) $data['sede_preferida_id']
            : 1;

        $fotoUrl = isset($data['foto_url']) && trim((string) $data['foto_url']) !== ''
            ? mb_substr(trim((string) $data['foto_url']), 0, 500)
            : null;

        $statement = $this->db->prepare(
            'INSERT INTO mascotas
                (tutor_id, nombre, especie, raza, fecha_nacimiento, peso_kg, microchip, foto_url, sede_preferida_id, activo)
             VALUES
                (:tutor_id, :nombre, :especie, :raza, :fecha_nac, :peso, :microchip, :foto, :sede, 1)'
        );

        $statement->execute([
            'tutor_id'   => $tutorId,
            'nombre'     => $nombre,
            'especie'    => $especie,
            'raza'       => $raza,
            'fecha_nac'  => $fechaNac,
            'peso'       => $peso,
            'microchip'  => $microchip,
            'foto'       => $fotoUrl,
            'sede'       => $sedeId,
        ]);

        return [
            'id'               => (int) $this->db->lastInsertId(),
            'tutor_id'         => $tutorId,
            'nombre'           => $nombre,
            'especie'          => $especie,
            'raza'             => $raza,
            'fecha_nacimiento' => $fechaNac,
            'peso_kg'          => $peso,
            'microchip'        => $microchip,
            'foto_url'         => $fotoUrl,
            'sede_preferida_id'=> $sedeId,
        ];
    }

    private function stats(int $tutorId): array
    {
        $pets = $this->db->prepare('SELECT COUNT(*) FROM mascotas WHERE tutor_id = :tutor_id AND activo = 1');
        $pets->execute(['tutor_id' => $tutorId]);

        $appointments = $this->db->prepare(
            "SELECT COUNT(*)
             FROM citas c
             INNER JOIN mascotas m ON m.id = c.mascota_id
             WHERE m.tutor_id = :tutor_id
               AND c.fecha_hora >= NOW()
               AND c.estado IN ('pendiente', 'confirmada')"
        );
        $appointments->execute(['tutor_id' => $tutorId]);

        $boosters = $this->db->prepare(
            "SELECT MIN(va.proximo_refuerzo), COUNT(*)
             FROM vacunaciones va
             INNER JOIN mascotas m ON m.id = va.mascota_id
             WHERE m.tutor_id = :tutor_id
               AND va.proximo_refuerzo IS NOT NULL
               AND va.proximo_refuerzo >= CURDATE()"
        );
        $boosters->execute(['tutor_id' => $tutorId]);
        $boosterRow = $boosters->fetch(PDO::FETCH_NUM);

        $due = $this->db->prepare(
            "SELECT COUNT(*)
             FROM vacunaciones va
             INNER JOIN mascotas m ON m.id = va.mascota_id
             WHERE m.tutor_id = :tutor_id
               AND va.proximo_refuerzo IS NOT NULL
               AND va.proximo_refuerzo <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)"
        );
        $due->execute(['tutor_id' => $tutorId]);

        $applied = $this->db->prepare(
            "SELECT COUNT(*)
             FROM vacunaciones va
             INNER JOIN mascotas m ON m.id = va.mascota_id
             WHERE m.tutor_id = :tutor_id AND va.estado = 'aplicada'"
        );
        $applied->execute(['tutor_id' => $tutorId]);
        $appliedCount = (int) $applied->fetchColumn();

        return [
            'mascotas'           => (int) $pets->fetchColumn(),
            'citas_proximas'     => (int) $appointments->fetchColumn(),
            'proximo_refuerzo'   => $boosterRow[0] ?? null,
            'vacunas_por_vencer' => (int) $due->fetchColumn(),
            'vacunas_aplicadas'  => $appliedCount,
        ];
    }

    /**
     * Crea una cita validando propiedad de la mascota, catálogo y disponibilidad.
     *
     * @throws InvalidArgumentException
     */
    public function crearCita(int $usuarioId, array $data): array
    {
        $tutor = $this->tutorByUser($usuarioId);

        if ($tutor === null) {
            throw new InvalidArgumentException('No existe un perfil de tutor asociado a tu cuenta.');
        }

        $tutorId = (int) $tutor['id'];
        $mascotaId = (int) ($data['mascota_id'] ?? 0);
        $servicioId = (int) ($data['servicio_id'] ?? 0);
        $sedeId = (int) ($data['sede_id'] ?? 0);
        $especialistaId = isset($data['especialista_id']) && $data['especialista_id'] !== ''
            ? (int) $data['especialista_id']
            : null;

        $pet = $this->db->prepare('SELECT id FROM mascotas WHERE id = :id AND tutor_id = :tutor_id AND activo = 1');
        $pet->execute(['id' => $mascotaId, 'tutor_id' => $tutorId]);

        if ($pet->fetchColumn() === false) {
            throw new InvalidArgumentException('La mascota seleccionada no pertenece a tu cuenta.');
        }

        $service = $this->db->prepare('SELECT id, duracion_minutos FROM servicios WHERE id = :id AND activo = 1');
        $service->execute(['id' => $servicioId]);
        $serviceRow = $service->fetch();

        if ($serviceRow === false) {
            throw new InvalidArgumentException('El servicio seleccionado no está disponible.');
        }

        $sede = $this->db->prepare('SELECT id FROM sedes WHERE id = :id AND activa = 1');
        $sede->execute(['id' => $sedeId]);

        if ($sede->fetchColumn() === false) {
            throw new InvalidArgumentException('La sede seleccionada no está disponible.');
        }

        if ($especialistaId !== null) {
            $specialist = $this->db->prepare(
                "SELECT id FROM especialistas WHERE id = :id AND estado <> 'inactivo'"
            );
            $specialist->execute(['id' => $especialistaId]);

            if ($specialist->fetchColumn() === false) {
                throw new InvalidArgumentException('El especialista seleccionado no está disponible.');
            }
        }

        $fecha = trim((string) ($data['fecha'] ?? ''));
        $hora = trim((string) ($data['hora'] ?? ''));
        $datetime = DateTimeImmutable::createFromFormat('Y-m-d H:i', $fecha . ' ' . $hora);
        $errors = DateTimeImmutable::getLastErrors();

        if ($datetime === false
            || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))) {
            throw new InvalidArgumentException('La fecha u hora de la cita no es válida.');
        }

        if ($datetime <= new DateTimeImmutable('now')) {
            throw new InvalidArgumentException('La cita debe programarse para una fecha y hora futuras.');
        }

        $duration = max(15, (int) $serviceRow['duracion_minutos']);
        $start = $datetime->format('Y-m-d H:i:s');
        $end = $datetime->modify("+{$duration} minutes")->format('Y-m-d H:i:s');

        if ($especialistaId !== null) {
            $overlap = $this->db->prepare(
                "SELECT COUNT(*)
                 FROM citas
                 WHERE especialista_id = :especialista_id
                   AND estado IN ('pendiente', 'confirmada', 'en_curso')
                   AND fecha_hora < :end
                   AND DATE_ADD(fecha_hora, INTERVAL duracion_minutos MINUTE) > :start"
            );
            $overlap->execute([
                'especialista_id' => $especialistaId,
                'end'             => $end,
                'start'           => $start,
            ]);

            if ((int) $overlap->fetchColumn() > 0) {
                throw new InvalidArgumentException('El especialista ya tiene una cita en ese horario. Elige otro turno.');
            }
        }

        $motivo = isset($data['motivo']) && trim((string) $data['motivo']) !== ''
            ? mb_substr(trim((string) $data['motivo']), 0, 255)
            : null;

        $insert = $this->db->prepare(
            "INSERT INTO citas
                (mascota_id, especialista_id, servicio_id, sede_id, fecha_hora, duracion_minutos,
                 estado, motivo, creada_por_usuario_id)
             VALUES
                (:mascota_id, :especialista_id, :servicio_id, :sede_id, :fecha_hora, :duracion,
                 'pendiente', :motivo, :creador)"
        );

        $insert->execute([
            'mascota_id'     => $mascotaId,
            'especialista_id' => $especialistaId,
            'servicio_id'    => $servicioId,
            'sede_id'        => $sedeId,
            'fecha_hora'     => $start,
            'duracion'       => $duration,
            'motivo'         => $motivo,
            'creador'        => $usuarioId,
        ]);

        return [
            'id'         => (int) $this->db->lastInsertId(),
            'fecha_hora' => $start,
            'estado'     => 'pendiente',
        ];
    }
}
