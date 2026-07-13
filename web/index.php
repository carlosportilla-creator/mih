<?php
declare(strict_types=1);

// Configuración de sesión segura - La llamada a cookie params debe preceder a session_start
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_lifetime', '0');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => isset($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

require_once __DIR__ . '/vendor/autoload.php';

use Dotenv\Dotenv;

// Carga y validación del entorno
try {
    // Carga el archivo .env
    if (!file_exists(__DIR__ . '/.env')) { 
        throw new RuntimeException('Archivo .env no encontrado');
    }
   
    $dotenv = Dotenv::createImmutable(__DIR__);
    $dotenv->load();

    // Validaciones esenciales de variables obligatorias
    $requiredEnvVars = ['URL_API', 'RUTA_CONTROLLERS'];
    $dotenv->required($requiredEnvVars);

    if (!filter_var($_ENV['URL_API'], FILTER_VALIDATE_URL)) {
        throw new RuntimeException('URL_API no es una URL válida');
    }

    $_SESSION["rapi"] = $_ENV['URL_API'];
} catch (Throwable $e) {
    error_log("Error de configuración inicial: " . $e->getMessage());
    die("Error de configuración inicial: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}

// Configuración y carga secuencial de controladores
try {
    // Normaliza la ruta de controladores
    $ruta_base = rtrim(__DIR__, '/') . '/' . ltrim($_ENV['RUTA_CONTROLLERS'], '/');

    // Lista ordenada de controladores con sus dependencias
    $controladores = [
        'controlador.php' => null,
        'guzzlecontrolador.php' => null,
        'usuarios.controlador.php' => ['controlador.php', 'guzzlecontrolador.php']
    ];

    foreach ($controladores as $archivo => $dependencias) {
        $ruta_completa = $ruta_base . '/' . $archivo;

        // Verifica dependencias primero
        if ($dependencias !== null) {
            foreach ($dependencias as $dep) {
                if (!file_exists($ruta_base . '/' . $dep)) {
                    throw new RuntimeException("Dependencia faltante: $dep necesaria para $archivo");
                }
            }
        }

        if (!file_exists($ruta_completa)) {
            throw new RuntimeException("Controlador no encontrado: $archivo");
        }

        require_once $ruta_completa;
    }

    // Verifica que la clase exista antes de instanciar
    if (!class_exists('ControladorPlantilla')) {
        throw new RuntimeException('Clase ControladorPlantilla no definida');
    }

    $plantilla = new ControladorPlantilla();
    $plantilla->ctrPlantilla();
} catch (Throwable $e) {
    // Registra el error completo para diagnóstico en el servidor
    error_log("Error en index.php: " . $e->getMessage() . "\n" . $e->getTraceAsString());

    // Mensaje amigable para el usuario final con protección XSS
    die("<h2>Error del sistema</h2>
        <p>Ocurrió un error al cargar la aplicación.</p>
        <p><small>Detalle técnico: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "</small></p>");
}
