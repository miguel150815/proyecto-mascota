-- =============================================================================
-- El Placer de la Mascota — Esquema relacional (MySQL 8+)
-- Paso 2: DDL con llaves primarias, foráneas, índices y restricciones.
-- =============================================================================

CREATE DATABASE IF NOT EXISTS el_placer_mascota
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE el_placer_mascota;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS auditoria;
DROP TABLE IF EXISTS vacunaciones;
DROP TABLE IF EXISTS lotes_biologicos;
DROP TABLE IF EXISTS vacunas;
DROP TABLE IF EXISTS citas;
DROP TABLE IF EXISTS servicios;
DROP TABLE IF EXISTS mascotas;
DROP TABLE IF EXISTS especialistas;
DROP TABLE IF EXISTS tutores;
DROP TABLE IF EXISTS usuarios;
DROP TABLE IF EXISTS sedes;
DROP TABLE IF EXISTS roles;

SET FOREIGN_KEY_CHECKS = 1;

-- -----------------------------------------------------------------------------
-- Roles y usuarios
-- -----------------------------------------------------------------------------
CREATE TABLE roles (
    id          TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre      VARCHAR(30)  NOT NULL,
    descripcion VARCHAR(150) NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_roles_nombre (nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE usuarios (
    id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    rol_id         TINYINT UNSIGNED NOT NULL,
    nombre         VARCHAR(120) NOT NULL,
    usuario        VARCHAR(50)  NOT NULL,
    email          VARCHAR(150) NOT NULL,
    password_hash  VARCHAR(255) NOT NULL,
    telefono       VARCHAR(25)  NULL,
    activo         TINYINT(1)   NOT NULL DEFAULT 1,
    ultimo_acceso  DATETIME     NULL,
    created_at     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_usuarios_usuario (usuario),
    UNIQUE KEY uq_usuarios_email (email),
    KEY idx_usuarios_rol (rol_id),
    CONSTRAINT fk_usuarios_rol
        FOREIGN KEY (rol_id) REFERENCES roles (id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tutores (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    usuario_id  INT UNSIGNED NOT NULL,
    cedula      VARCHAR(20)  NOT NULL,
    direccion   VARCHAR(255) NULL,
    created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_tutores_usuario (usuario_id),
    UNIQUE KEY uq_tutores_cedula (cedula),
    CONSTRAINT fk_tutores_usuario
        FOREIGN KEY (usuario_id) REFERENCES usuarios (id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Sedes y especialistas
-- -----------------------------------------------------------------------------
CREATE TABLE sedes (
    id        TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre    VARCHAR(80)  NOT NULL,
    direccion VARCHAR(255) NOT NULL,
    telefono  VARCHAR(25)  NULL,
    activa    TINYINT(1)   NOT NULL DEFAULT 1,
    PRIMARY KEY (id),
    UNIQUE KEY uq_sedes_nombre (nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE especialistas (
    id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    usuario_id   INT UNSIGNED NOT NULL,
    especialidad VARCHAR(120) NOT NULL,
    biografia    TEXT         NULL,
    foto_url     VARCHAR(500) NULL,
    etiquetas    VARCHAR(255) NULL,
    estado       ENUM('disponible', 'en_consulta', 'quirofano', 'inactivo')
                 NOT NULL DEFAULT 'disponible',
    created_at   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_especialistas_usuario (usuario_id),
    KEY idx_especialistas_estado (estado),
    CONSTRAINT fk_especialistas_usuario
        FOREIGN KEY (usuario_id) REFERENCES usuarios (id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Pacientes (mascotas)
-- -----------------------------------------------------------------------------
CREATE TABLE mascotas (
    id                INT UNSIGNED NOT NULL AUTO_INCREMENT,
    tutor_id          INT UNSIGNED NOT NULL,
    nombre            VARCHAR(80)  NOT NULL,
    especie           ENUM('canino', 'felino', 'ave', 'otro') NOT NULL,
    raza              VARCHAR(80)  NULL,
    fecha_nacimiento  DATE         NULL,
    peso_kg           DECIMAL(5,2) NULL,
    microchip         VARCHAR(40)  NULL,
    foto_url          VARCHAR(500) NULL,
    sede_preferida_id TINYINT UNSIGNED NULL,
    activo            TINYINT(1)   NOT NULL DEFAULT 1,
    created_at        TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at        TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_mascotas_microchip (microchip),
    KEY idx_mascotas_tutor (tutor_id),
    KEY idx_mascotas_sede (sede_preferida_id),
    CONSTRAINT chk_mascotas_peso CHECK (peso_kg IS NULL OR peso_kg >= 0),
    CONSTRAINT fk_mascotas_tutor
        FOREIGN KEY (tutor_id) REFERENCES tutores (id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_mascotas_sede
        FOREIGN KEY (sede_preferida_id) REFERENCES sedes (id)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Catálogo de servicios
-- -----------------------------------------------------------------------------
CREATE TABLE servicios (
    id               SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
    categoria        ENUM('medico', 'estetico') NOT NULL,
    nombre           VARCHAR(120) NOT NULL,
    descripcion      TEXT         NULL,
    etiqueta         VARCHAR(60)  NULL,
    badge            VARCHAR(40)  NULL,
    imagen_url       VARCHAR(500) NULL,
    precio_usd       DECIMAL(10,2) NULL,
    duracion_minutos SMALLINT UNSIGNED NOT NULL DEFAULT 30,
    activo           TINYINT(1)   NOT NULL DEFAULT 1,
    orden            SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    created_at       TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_servicios_categoria (categoria, activo, orden),
    CONSTRAINT chk_servicios_precio CHECK (precio_usd IS NULL OR precio_usd >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Agenda de citas
-- -----------------------------------------------------------------------------
CREATE TABLE citas (
    id                     INT UNSIGNED NOT NULL AUTO_INCREMENT,
    mascota_id             INT UNSIGNED NOT NULL,
    especialista_id        INT UNSIGNED NULL,
    servicio_id            SMALLINT UNSIGNED NOT NULL,
    sede_id                TINYINT UNSIGNED NOT NULL,
    fecha_hora             DATETIME     NOT NULL,
    duracion_minutos       SMALLINT UNSIGNED NOT NULL DEFAULT 30,
    estado                 ENUM('pendiente', 'confirmada', 'en_curso', 'completada', 'cancelada', 'no_asistio')
                           NOT NULL DEFAULT 'pendiente',
    motivo                 VARCHAR(255) NULL,
    notas                  TEXT         NULL,
    creada_por_usuario_id  INT UNSIGNED NULL,
    created_at             TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at             TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_citas_fecha (fecha_hora),
    KEY idx_citas_estado (estado),
    KEY idx_citas_mascota (mascota_id),
    KEY idx_citas_especialista (especialista_id),
    KEY idx_citas_sede (sede_id),
    KEY idx_citas_servicio (servicio_id),
    CONSTRAINT fk_citas_mascota
        FOREIGN KEY (mascota_id) REFERENCES mascotas (id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_citas_especialista
        FOREIGN KEY (especialista_id) REFERENCES especialistas (id)
        ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT fk_citas_servicio
        FOREIGN KEY (servicio_id) REFERENCES servicios (id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_citas_sede
        FOREIGN KEY (sede_id) REFERENCES sedes (id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_citas_creador
        FOREIGN KEY (creada_por_usuario_id) REFERENCES usuarios (id)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Inmunización: catálogo, lotes y aplicaciones
-- -----------------------------------------------------------------------------
CREATE TABLE vacunas (
    id             SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre         VARCHAR(100) NOT NULL,
    especie        ENUM('canino', 'felino', 'ave', 'otro', 'todas') NOT NULL DEFAULT 'todas',
    fabricante     VARCHAR(100) NULL,
    intervalo_dias SMALLINT UNSIGNED NULL,
    activo         TINYINT(1)   NOT NULL DEFAULT 1,
    PRIMARY KEY (id),
    UNIQUE KEY uq_vacunas_nombre_especie (nombre, especie)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE lotes_biologicos (
    id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    vacuna_id        SMALLINT UNSIGNED NOT NULL,
    codigo           VARCHAR(50) NOT NULL,
    dosis_disponibles SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    fecha_vencimiento DATE NOT NULL,
    created_at       TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_lotes_vacuna_codigo (vacuna_id, codigo),
    KEY idx_lotes_vencimiento (fecha_vencimiento),
    CONSTRAINT fk_lotes_vacuna
        FOREIGN KEY (vacuna_id) REFERENCES vacunas (id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE vacunaciones (
    id                 INT UNSIGNED NOT NULL AUTO_INCREMENT,
    mascota_id         INT UNSIGNED NOT NULL,
    vacuna_id          SMALLINT UNSIGNED NOT NULL,
    especialista_id    INT UNSIGNED NULL,
    lote_id            INT UNSIGNED NULL,
    dosis              VARCHAR(30) NULL,
    fecha_aplicacion   DATE NOT NULL,
    proximo_refuerzo   DATE NULL,
    certificado_codigo VARCHAR(40) NOT NULL,
    estado             ENUM('aplicada', 'programada', 'vencida') NOT NULL DEFAULT 'aplicada',
    notas              VARCHAR(255) NULL,
    created_at         TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_vacunaciones_certificado (certificado_codigo),
    KEY idx_vacunaciones_mascota (mascota_id),
    KEY idx_vacunaciones_refuerzo (proximo_refuerzo),
    KEY idx_vacunaciones_vacuna (vacuna_id),
    KEY idx_vacunaciones_especialista (especialista_id),
    KEY idx_vacunaciones_lote (lote_id),
    CONSTRAINT fk_vacunaciones_mascota
        FOREIGN KEY (mascota_id) REFERENCES mascotas (id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_vacunaciones_vacuna
        FOREIGN KEY (vacuna_id) REFERENCES vacunas (id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_vacunaciones_especialista
        FOREIGN KEY (especialista_id) REFERENCES especialistas (id)
        ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT fk_vacunaciones_lote
        FOREIGN KEY (lote_id) REFERENCES lotes_biologicos (id)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Auditoría (seguridad / trazabilidad)
-- -----------------------------------------------------------------------------
CREATE TABLE auditoria (
    id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    usuario_id INT UNSIGNED NULL,
    accion     VARCHAR(60)  NOT NULL,
    entidad    VARCHAR(60)  NULL,
    entidad_id INT UNSIGNED NULL,
    ip         VARCHAR(45)  NULL,
    user_agent VARCHAR(255) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_auditoria_usuario (usuario_id),
    KEY idx_auditoria_accion (accion),
    KEY idx_auditoria_fecha (created_at),
    CONSTRAINT fk_auditoria_usuario
        FOREIGN KEY (usuario_id) REFERENCES usuarios (id)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
