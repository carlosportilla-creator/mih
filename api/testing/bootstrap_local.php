<?php
/**
 * Bootstrap oficial de testing para ambiente local
 * Siguiendo regla dus-local-testing-db-rules.md
 */

define('DUS_TEST_MODE', true);
error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
define('BD_HOST', 'localhost');
define('BD_NAME', 'mihsystem_refactor_test');
define('BD_USER', 'root');
define('BD_PASS', '');

// Mock de sesión para el usuario
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$_SESSION["idusuario"] = 1; // Usuario Admin de prueba

// Autoloading básico manual y Composer para el test
require_once __DIR__ . "/../vendor/autoload.php";
require_once __DIR__ . "/../modelo/controlsolicitudespago.modelo.php";

// --- INICIALIZACIÓN DE ELOQUENT PARA TESTING ---
require_once __DIR__ . "/../bootstrap/config.php";

echo "[BOOTSTRAP] Ambiente de testing local cargado: " . BD_NAME . "\n";
