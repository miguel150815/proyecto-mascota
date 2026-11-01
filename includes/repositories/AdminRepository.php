<?php
declare(strict_types=1);

final class AdminRepository
{
    public function __construct(private readonly PDO $db)
    {
    }

    public function resumen(): array
    {
        return [
            'stats'            => $this->stats(),
            'citas_pendientes' => $this->citasPendientes(),
            'agenda'           => $this->agendaHoy(),
            'alertas'          => $this->alertasVacunas(),
            'especialistas'    => $this->todosEspecialistas(),
            'servicios'        => $this->todosServicios(),
        ];
    }

    public function stats(): array
    {
        $citasPendientes = (int) $this->db->query(
            "SELECT COUNT(*) FROM citas WHERE estado = 'pendiente'"
        )->fetchColumn();

        $citasHoy = (int) $this->db->query(
            "SELECT COUNT(*) FROM citas
             WHERE DATE(fecha_hora) = CURDATE()
               AND estado NOT IN ('cancelada', 'no_asistio')"
        )->fetchColumn();

        $pacientes = (int) $this->db->query(
            'SELECT COUNT(*) FROM mascotas WHERE activo = 1'
        )->fetchColumn();

        $vacunasAlerta = (int) $this->db->query(
            'SELECT COUNT(*) FROM vacunaciones
             WHERE proximo_refuerzo IS NOT NULL
               AND proximo_refuerzo <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)'
        )->fetchColumn();

        $especialistas = (int) $this->db->query(
            "SELECT COUNT(*) FROM especialistas WHERE estado <> 'inactivo'"
        )->fetchColumn();

        $vacunasMes = (int) $this->db->query(
            "SELECT COUNT(*) FROM vacunaciones
             WHERE fecha_aplicacion >= DATE_FORMAT(CURDATE(), '%Y-%m-01')"
        )->fetchColumn();

        return [
            'citas_pendientes' => $citasPendientes,
            'citas_hoy'        => $citasHoy,
            'pacientes'        => $pacientes,
            'vacunas_alerta'   => $vacunasAlerta,
            'especialistas'    => $especialistas,
            'vacunas_mes'      => $vacunasMes,
        ];
    }

    public function citasPendientes(): array
    {
        $statement = $this->db->query(
            "SELECT c.id, c.fecha_hora, c.duracion_minutos, c.estado, c.motivo, c.notas,
                    m.nombre AS mascota, m.especie,
                    tu.nombre AS tutor, tu.telefono AS tutor_telefono, tu.email AS tutor_email,
                    s.nombre AS servicio, s.precio_usd,
                    c.especialista_id,
                    COALESCE(eu.nombre, 'Por asignar') AS especialista,
                    COALESCE(e.especialidad, 'Sin asignar') AS especialidad,
                    sd.nombre AS sede
             FROM citas c
             INNER JOIN mascotas m ON m.id = c.mascota_id
             INNER JOIN tutores t ON t.id = m.tutor_id
             INNER JOIN usuarios tu ON tu.id = t.usuario_id
             INNER JOIN servicios s ON s.id = c.servicio_id
             INNER JOIN sedes sd ON sd.id = c.sede_id
             LEFT JOIN especialistas e ON e.id = c.especialista_id
             LEFT JOIN usuarios eu ON eu.id = e.usuario_id
             WHERE c.estado = 'pendiente'
             ORDER BY c.fecha_hora ASC"
        );

        return $statement->fetchAll();
    }

    public function agendaHoy(): array
    {
        $statement = $this->db->query(
            "SELECT c.id, c.fecha_hora, c.duracion_minutos, c.estado, c.motivo,
                    m.id AS mascota_id, m.nombre AS mascota, m.especie, m.foto_url,
                    tu.nombre AS tutor, tu.telefono AS tutor_telefono,
                    s.nombre AS servicio,
                    COALESCE(eu.nombre, 'Por asignar') AS especialista,
                    sd.nombre AS sede
             FROM citas c
             INNER JOIN mascotas m ON m.id = c.mascota_id
             INNER JOIN tutores t ON t.id = m.tutor_id
             INNER JOIN usuarios tu ON tu.id = t.usuario_id
             INNER JOIN servicios s ON s.id = c.servicio_id
             INNER JOIN sedes sd ON sd.id = c.sede_id
             LEFT JOIN especialistas e ON e.id = c.especialista_id
             LEFT JOIN usuarios eu ON eu.id = e.usuario_id
             WHERE DATE(c.fecha_hora) = CURDATE()
             ORDER BY c.fecha_hora ASC"
        );

        return $statement->fetchAll();
    }

    public function alertasVacunas(): array
    {
        $statement = $this->db->query(
            "SELECT va.id, va.proximo_refuerzo,
                    DATEDIFF(va.proximo_refuerzo, CURDATE()) AS dias,
                    m.nombre AS mascota, m.especie,
                    v.nombre AS vacuna,
                    tu.nombre AS tutor, tu.telefono AS tutor_telefono
             FROM vacunaciones va
             INNER JOIN mascotas m ON m.id = va.mascota_id
             INNER JOIN vacunas v ON v.id = va.vacuna_id
             INNER JOIN tutores t ON t.id = m.tutor_id
             INNER JOIN usuarios tu ON tu.id = t.usuario_id
             WHERE va.proximo_refuerzo IS NOT NULL
               AND va.proximo_refuerzo <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)
             ORDER BY va.proximo_refuerzo ASC
             LIMIT 8"
        );

        return $statement->fetchAll();
    }

    public function todosEspecialistas(): array
    {
        $statement = $this->db->query(
            "SELECT e.id, e.usuario_id, e.especialidad, e.biografia, e.foto_url, e.estado,
                    u.nombre, u.email, u.telefono,
                    (SELECT COUNT(*) FROM citas c WHERE c.especialista_id = e.id AND c.estado = 'completada') AS consultas_realizadas
             FROM especialistas e
             INNER JOIN usuarios u ON u.id = e.usuario_id
             WHERE u.activo = 1
             ORDER BY u.nombre ASC"
        );

        return $statement->fetchAll();
    }

    public function actualizarEstadoCita(int $citaId, string $estado, ?int $especialistaId = null): bool
    {
        $estadosPermitidos = ['pendiente', 'confirmada', 'en_curso', 'completada', 'cancelada'];
        if (!in_array($estado, $estadosPermitidos, true)) {
            throw new InvalidArgumentException('Estado de cita no válido.');
        }

        if ($especialistaId !== null && $especialistaId > 0) {
            $stmt = $this->db->prepare(
                'UPDATE citas SET estado = :estado, especialista_id = :especialista_id WHERE id = :id'
            );
            return $stmt->execute([
                'estado'          => $estado,
                'especialista_id' => $especialistaId,
                'id'              => $citaId,
            ]);
        }

        $stmt = $this->db->prepare('UPDATE citas SET estado = :estado WHERE id = :id');
        return $stmt->execute([
            'estado' => $estado,
            'id'     => $citaId,
        ]);
    }

    public function agregarEspecialista(array $datos): array
    {
        $nombre = trim((string) ($datos['nombre'] ?? ''));
        $apellido = trim((string) ($datos['apellido'] ?? ''));
        $nombreCompleto = trim($nombre . ' ' . $apellido);
        if ($nombreCompleto === '') {
            $nombreCompleto = trim((string) ($datos['nombre_completo'] ?? ''));
        }

        if (mb_strlen($nombreCompleto) < 3) {
            throw new InvalidArgumentException('El nombre y apellido son requeridos (mínimo 3 caracteres).');
        }

        $email = trim(filter_var($datos['email'] ?? '', FILTER_SANITIZE_EMAIL));
        if (!is_valid_email($email)) {
            throw new InvalidArgumentException('El correo electrónico no es válido.');
        }

        $chk = $this->db->prepare('SELECT id FROM usuarios WHERE email = :email LIMIT 1');
        $chk->execute(['email' => $email]);
        if ($chk->fetchColumn() !== false) {
            throw new InvalidArgumentException('El correo electrónico ya está registrado.');
        }

        $password = (string) ($datos['password'] ?? '');
        if (strlen($password) < 8) {
            throw new InvalidArgumentException('La contraseña debe tener al menos 8 caracteres.');
        }

        $especialidad = trim((string) ($datos['especialidad'] ?? 'Medicina Veterinaria General'));
        if ($especialidad === '') {
            $especialidad = 'Medicina Veterinaria General';
        }

        $telefono = isset($datos['telefono']) && trim((string) $datos['telefono']) !== ''
            ? mb_substr(trim((string) $datos['telefono']), 0, 25)
            : null;

        $biografia = isset($datos['biografia']) && trim((string) $datos['biografia']) !== ''
            ? trim((string) $datos['biografia'])
            : null;

        $fotoUrl = isset($datos['foto_url']) && trim((string) $datos['foto_url']) !== ''
            ? mb_substr(trim((string) $datos['foto_url']), 0, 500)
            : 'https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&w=300&q=80';

        $this->db->beginTransaction();

        try {
            $baseUser = strtolower(explode('@', $email)[0]);
            $username = preg_replace('/[^a-z0-9_]/', '', $baseUser);
            if (strlen($username) < 3) {
                $username = 'vet_' . bin2hex(random_bytes(3));
            }

            $uCheck = $this->db->prepare('SELECT id FROM usuarios WHERE usuario = :u LIMIT 1');
            $uCheck->execute(['u' => $username]);
            if ($uCheck->fetchColumn() !== false) {
                $username .= '_' . random_int(100, 999);
            }

            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            // Insertar usuario con rol_id = 2 (especialista)
            $stmtUser = $this->db->prepare(
                'INSERT INTO usuarios (rol_id, nombre, usuario, email, password_hash, telefono, activo)
                 VALUES (2, :nombre, :usuario, :email, :password_hash, :telefono, 1)'
            );
            $stmtUser->execute([
                'nombre'        => $nombreCompleto,
                'usuario'       => $username,
                'email'         => $email,
                'password_hash' => $passwordHash,
                'telefono'      => $telefono,
            ]);

            $userId = (int) $this->db->lastInsertId();

            // Insertar en tabla especialistas
            $stmtEsp = $this->db->prepare(
                'INSERT INTO especialistas (usuario_id, especialidad, biografia, foto_url, estado)
                 VALUES (:usuario_id, :especialidad, :biografia, :foto_url, :estado)'
            );
            $stmtEsp->execute([
                'usuario_id'   => $userId,
                'especialidad' => $especialidad,
                'biografia'    => $biografia,
                'foto_url'     => $fotoUrl,
                'estado'       => 'disponible',
            ]);

            $espId = (int) $this->db->lastInsertId();

            $this->db->commit();

            return [
                'id'           => $espId,
                'usuario_id'   => $userId,
                'nombre'       => $nombreCompleto,
                'email'        => $email,
                'especialidad' => $especialidad,
                'foto_url'     => $fotoUrl,
            ];
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Listado completo de servicios para el panel administrativo.
     */
    public function todosServicios(): array
    {
        $stmt = $this->db->query(
            "SELECT s.id, s.categoria, s.nombre, s.descripcion, s.etiqueta, s.badge,
                    s.imagen_url, s.precio_usd, s.duracion_minutos, s.activo, s.orden,
                    (SELECT COUNT(*) FROM citas c WHERE c.servicio_id = s.id) AS total_citas
             FROM servicios s
             ORDER BY s.activo DESC, s.categoria ASC, s.nombre ASC"
        );

        return $stmt->fetchAll();
    }

    /**
     * Crear un nuevo servicio en el catálogo.
     */
    public function crearServicio(array $datos): array
    {
        $nombre = trim((string) ($datos['nombre'] ?? ''));
        if ($nombre === '') {
            throw new InvalidArgumentException('El nombre del servicio es obligatorio.');
        }

        $categoria = trim((string) ($datos['categoria'] ?? 'medico'));
        if (!in_array($categoria, ['medico', 'estetico'], true)) {
            $categoria = 'medico';
        }

        $duracion = (int) ($datos['duracion_minutos'] ?? 30);
        if ($duracion <= 0) {
            $duracion = 30;
        }

        $precio = isset($datos['precio_usd']) && $datos['precio_usd'] !== ''
            ? (float) $datos['precio_usd']
            : 0.00;

        $descripcion = isset($datos['descripcion']) && trim((string) $datos['descripcion']) !== ''
            ? trim((string) $datos['descripcion'])
            : null;

        $etiqueta = isset($datos['etiqueta']) && trim((string) $datos['etiqueta']) !== ''
            ? mb_substr(trim((string) $datos['etiqueta']), 0, 60)
            : ($categoria === 'estetico' ? 'Bienestar y Estética' : 'Atención Clínica');

        $badge = isset($datos['badge']) && trim((string) $datos['badge']) !== ''
            ? mb_substr(trim((string) $datos['badge']), 0, 40)
            : ($categoria === 'estetico' ? 'Estético' : 'Clínico');

        $imagenUrl = isset($datos['imagen_url']) && trim((string) $datos['imagen_url']) !== ''
            ? mb_substr(trim((string) $datos['imagen_url']), 0, 500)
            : null;

        $stmt = $this->db->prepare(
            "INSERT INTO servicios (categoria, nombre, descripcion, etiqueta, badge, imagen_url, precio_usd, duracion_minutos, activo)
             VALUES (:categoria, :nombre, :descripcion, :etiqueta, :badge, :imagen_url, :precio_usd, :duracion_minutos, 1)"
        );

        $stmt->execute([
            'categoria'        => $categoria,
            'nombre'           => $nombre,
            'descripcion'      => $descripcion,
            'etiqueta'         => $etiqueta,
            'badge'            => $badge,
            'imagen_url'       => $imagenUrl,
            'precio_usd'       => $precio,
            'duracion_minutos' => $duracion,
        ]);

        $id = (int) $this->db->lastInsertId();

        return [
            'id'               => $id,
            'nombre'           => $nombre,
            'categoria'        => $categoria,
            'precio_usd'       => $precio,
            'duracion_minutos' => $duracion,
        ];
    }

    /**
     * Eliminar o desactivar un servicio de forma segura.
     */
    public function eliminarServicio(int $servicioId): array
    {
        if ($servicioId <= 0) {
            throw new InvalidArgumentException('ID de servicio inválido.');
        }

        // Verificar si existen citas asociadas para no romper integridad referencial
        $check = $this->db->prepare("SELECT COUNT(*) FROM citas WHERE servicio_id = :id");
        $check->execute(['id' => $servicioId]);
        $totalCitas = (int) $check->fetchColumn();

        if ($totalCitas > 0) {
            $stmt = $this->db->prepare("UPDATE servicios SET activo = 0 WHERE id = :id");
            $stmt->execute(['id' => $servicioId]);

            return [
                'id'          => $servicioId,
                'accion'      => 'desactivado',
                'total_citas' => $totalCitas,
                'message'     => 'El servicio tiene historial de citas clínicas, por lo que fue desactivado del catálogo sin alterar el historial.',
            ];
        }

        $stmt = $this->db->prepare("DELETE FROM servicios WHERE id = :id");
        $stmt->execute(['id' => $servicioId]);

        return [
            'id'          => $servicioId,
            'accion'      => 'eliminado',
            'total_citas' => 0,
            'message'     => 'El servicio fue eliminado definitivamente del catálogo.',
        ];
    }
}
