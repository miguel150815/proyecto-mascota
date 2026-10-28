<?php
declare(strict_types=1);

/**
 * Punto de entrada común. Cargar siempre con require_once.
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/repositories/UsuarioRepository.php';
require_once __DIR__ . '/repositories/ServicioRepository.php';
require_once __DIR__ . '/repositories/EspecialistaRepository.php';
require_once __DIR__ . '/repositories/ClienteRepository.php';
require_once __DIR__ . '/repositories/AdminRepository.php';
require_once __DIR__ . '/auth.php';
