<?php
declare(strict_types=1);

final class EspecialistaRepository
{
    private const STATUS_LABELS = [
        'disponible'  => 'Disponible para citas',
        'en_consulta' => 'En consulta',
        'quirofano'   => 'Quirófano activo',
        'inactivo'    => 'Inactivo',
    ];

    public function __construct(private readonly PDO $db)
    {
    }

    public function activos(): array
    {
        $statement = $this->db->query(
            "SELECT e.id, e.especialidad, e.biografia, e.foto_url, e.etiquetas, e.estado,
                    u.nombre, u.email
             FROM especialistas e
             INNER JOIN usuarios u ON u.id = e.usuario_id
             WHERE u.activo = 1 AND e.estado <> 'inactivo'
             ORDER BY e.id ASC"
        );

        return $statement->fetchAll();
    }

    public function porUsuarioId(int $usuarioId): ?array
    {
        $statement = $this->db->prepare(
            "SELECT e.id, e.usuario_id, e.especialidad, e.biografia, e.foto_url, e.estado,
                    u.nombre, u.email, u.telefono
             FROM especialistas e
             INNER JOIN usuarios u ON u.id = e.usuario_id
             WHERE e.usuario_id = :usuario_id
             LIMIT 1"
        );
        $statement->execute(['usuario_id' => $usuarioId]);
        $row = $statement->fetch();

        return $row ?: null;
    }

    public function consultasAsignadas(int $especialistaId): array
    {
        $statement = $this->db->prepare(
            "SELECT c.id, c.fecha_hora, c.duracion_minutos, c.estado, c.motivo, c.notas,
                    m.nombre AS mascota, m.especie, m.raza, m.fecha_nacimiento, m.foto_url AS mascota_foto,
                    tu.nombre AS tutor, tu.telefono AS tutor_telefono, tu.email AS tutor_email,
                    s.nombre AS servicio, s.categoria, s.duracion_minutos AS servicio_duracion,
                    sd.nombre AS sede
             FROM citas c
             INNER JOIN mascotas m ON m.id = c.mascota_id
             INNER JOIN tutores t ON t.id = m.tutor_id
             INNER JOIN usuarios tu ON tu.id = t.usuario_id
             INNER JOIN servicios s ON s.id = c.servicio_id
             INNER JOIN sedes sd ON sd.id = c.sede_id
             WHERE c.especialista_id = :especialista_id
               AND c.estado IN ('pendiente', 'confirmada', 'en_curso')
             ORDER BY c.fecha_hora ASC"
        );
        $statement->execute(['especialista_id' => $especialistaId]);

        return $statement->fetchAll();
    }

    public function historialServicios(int $especialistaId): array
    {
        $statement = $this->db->prepare(
            "SELECT c.id, c.fecha_hora, c.duracion_minutos, c.estado, c.motivo, c.notas,
                    m.nombre AS mascota, m.especie, m.raza,
                    tu.nombre AS tutor, tu.telefono AS tutor_telefono,
                    s.nombre AS servicio, s.precio_usd,
                    sd.nombre AS sede
             FROM citas c
             INNER JOIN mascotas m ON m.id = c.mascota_id
             INNER JOIN tutores t ON t.id = m.tutor_id
             INNER JOIN usuarios tu ON tu.id = t.usuario_id
             INNER JOIN servicios s ON s.id = c.servicio_id
             INNER JOIN sedes sd ON sd.id = c.sede_id
             WHERE c.especialista_id = :especialista_id
               AND c.estado = 'completada'
             ORDER BY c.fecha_hora DESC
             LIMIT 50"
        );
        $statement->execute(['especialista_id' => $especialistaId]);

        return $statement->fetchAll();
    }

    public function stats(int $especialistaId): array
    {
        $pendientes = $this->db->prepare(
            "SELECT COUNT(*) FROM citas WHERE especialista_id = :id AND estado = 'pendiente'"
        );
        $pendientes->execute(['id' => $especialistaId]);

        $confirmadas = $this->db->prepare(
            "SELECT COUNT(*) FROM citas WHERE especialista_id = :id AND estado = 'confirmada'"
        );
        $confirmadas->execute(['id' => $especialistaId]);

        $completadas = $this->db->prepare(
            "SELECT COUNT(*) FROM citas WHERE especialista_id = :id AND estado = 'completada'"
        );
        $completadas->execute(['id' => $especialistaId]);

        $hoy = $this->db->prepare(
            "SELECT COUNT(*) FROM citas WHERE especialista_id = :id AND DATE(fecha_hora) = CURDATE() AND estado <> 'cancelada'"
        );
        $hoy->execute(['id' => $especialistaId]);

        return [
            'pendientes'   => (int) $pendientes->fetchColumn(),
            'confirmadas'  => (int) $confirmadas->fetchColumn(),
            'completadas'  => (int) $completadas->fetchColumn(),
            'hoy'          => (int) $hoy->fetchColumn(),
        ];
    }

    public function aceptarConsulta(int $citaId, int $especialistaId): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE citas SET estado = 'confirmada' WHERE id = :id AND especialista_id = :especialista_id"
        );
        return $stmt->execute([
            'id'              => $citaId,
            'especialista_id' => $especialistaId,
        ]);
    }

    public function completarConsulta(int $citaId, int $especialistaId, ?string $notas = null): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE citas SET estado = 'completada', notas = :notas WHERE id = :id AND especialista_id = :especialista_id"
        );
        return $stmt->execute([
            'notas'           => $notas,
            'id'              => $citaId,
            'especialista_id' => $especialistaId,
        ]);
    }

    /**
     * Listado general de vacunaciones para gestión del especialista.
     */
    public function vacunaciones(?int $especialistaId = null): array
    {
        $sql = "SELECT v.id, v.mascota_id, v.vacuna_id, v.especialista_id, v.dosis,
                       v.fecha_aplicacion, v.proximo_refuerzo, v.certificado_codigo, v.estado, v.notas,
                       m.nombre AS mascota, m.especie, m.raza,
                       tu.nombre AS tutor, tu.telefono AS tutor_telefono,
                       vac.nombre AS vacuna, vac.fabricante,
                       COALESCE(eu.nombre, 'Sin asignar') AS especialista
                FROM vacunaciones v
                INNER JOIN mascotas m ON m.id = v.mascota_id
                INNER JOIN tutores t ON t.id = m.tutor_id
                INNER JOIN usuarios tu ON tu.id = t.usuario_id
                INNER JOIN vacunas vac ON vac.id = v.vacuna_id
                LEFT JOIN especialistas e ON e.id = v.especialista_id
                LEFT JOIN usuarios eu ON eu.id = e.usuario_id
                ORDER BY v.fecha_aplicacion DESC, v.id DESC";

        $statement = $this->db->query($sql);
        return $statement->fetchAll();
    }

    /**
     * Catálogo de vacunas activas disponibles en la clínica.
     */
    public function catalogoVacunas(): array
    {
        $stmt = $this->db->query(
            "SELECT id, nombre, especie, fabricante, intervalo_dias
             FROM vacunas
             WHERE activo = 1
             ORDER BY especie ASC, nombre ASC"
        );
        return $stmt->fetchAll();
    }

    /**
     * Listado de pacientes activos para aplicar vacunas.
     */
    public function mascotasParaVacunacion(): array
    {
        $stmt = $this->db->query(
            "SELECT m.id, m.nombre, m.especie, m.raza, tu.nombre AS tutor
             FROM mascotas m
             INNER JOIN tutores t ON t.id = m.tutor_id
             INNER JOIN usuarios tu ON tu.id = t.usuario_id
             WHERE m.activo = 1
             ORDER BY m.nombre ASC"
        );
        return $stmt->fetchAll();
    }

    /**
     * Registrar una vacuna aplicada por el especialista.
     */
    public function registrarVacunacion(int $especialistaId, array $data): array
    {
        $mascotaId = (int) ($data['mascota_id'] ?? 0);
        $vacunaId = (int) ($data['vacuna_id'] ?? 0);
        $dosis = trim((string) ($data['dosis'] ?? '1ra Dosis'));
        if ($dosis === '') {
            $dosis = 'Dosis estándar';
        }

        $fechaAplicacion = trim((string) ($data['fecha_aplicacion'] ?? date('Y-m-d')));
        if ($fechaAplicacion === '') {
            $fechaAplicacion = date('Y-m-d');
        }

        $proximoRefuerzo = isset($data['proximo_refuerzo']) && trim((string) $data['proximo_refuerzo']) !== ''
            ? trim((string) $data['proximo_refuerzo'])
            : null;

        $notas = isset($data['notas']) && trim((string) $data['notas']) !== ''
            ? mb_substr(trim((string) $data['notas']), 0, 255)
            : null;

        if ($mascotaId <= 0) {
            throw new InvalidArgumentException('Debes seleccionar un paciente / mascota.');
        }

        if ($vacunaId <= 0) {
            throw new InvalidArgumentException('Debes seleccionar el tipo de vacuna.');
        }

        // Generar código único de certificado
        $codigoCertificado = 'VAC-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(3)));

        $stmt = $this->db->prepare(
            "INSERT INTO vacunaciones (mascota_id, vacuna_id, especialista_id, dosis, fecha_aplicacion, proximo_refuerzo, certificado_codigo, estado, notas)
             VALUES (:mascota_id, :vacuna_id, :especialista_id, :dosis, :fecha_aplicacion, :proximo_refuerzo, :certificado_codigo, 'aplicada', :notas)"
        );

        $stmt->execute([
            'mascota_id'         => $mascotaId,
            'vacuna_id'          => $vacunaId,
            'especialista_id'    => $especialistaId,
            'dosis'              => $dosis,
            'fecha_aplicacion'   => $fechaAplicacion,
            'proximo_refuerzo'   => $proximoRefuerzo,
            'certificado_codigo' => $codigoCertificado,
            'notas'              => $notas,
        ]);

        $id = (int) $this->db->lastInsertId();

        return [
            'id'                 => $id,
            'certificado_codigo' => $codigoCertificado,
            'fecha_aplicacion'   => $fechaAplicacion,
        ];
    }

    /**
     * Estructura que consume includes/components/doctor-card.php.
     */
    public function paraLanding(): array
    {
        return array_map(static function (array $row): array {
            $img = $row['foto_url'] ?? '';
            if ($img !== '' && !str_starts_with($img, 'http://') && !str_starts_with($img, 'https://')) {
                $cleanPath = ltrim(str_replace(['/assets/', 'assets/'], '', $img), '/');
                $img = asset($cleanPath);
            }

            return [
                'id'          => (int) $row['id'],
                'name'        => $row['nombre'],
                'specialty'   => $row['especialidad'],
                'description' => $row['biografia'] ?? '',
                'image'       => $img,
                'tags'        => array_values(array_filter(array_map('trim', explode(',', (string) ($row['etiquetas'] ?? ''))))),
                'status'      => self::STATUS_LABELS[$row['estado']] ?? $row['estado'],
            ];
        }, $this->activos());
    }
}
