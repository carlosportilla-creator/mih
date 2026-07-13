<?php

/**
 * Monitor de Consultas Lentas (Slow Query Logger para cPanel)
 * 
 * Script STANDALONE: No requiere cargar el framework (bootstrap.php) ni V1/V2.
 * Es ultra rápido y se conecta directo por PDO.
 */

// Leer credenciales directamente del archivo .env sin cargar el framework
$envFile = __DIR__ . '/../.env';
if (!file_exists($envFile)) {
    die("Error: No se encontró el archivo .env\n");
}

// Parseador robusto para .env (evita errores de parse_ini_file con caracteres especiales)
$env = [];
$lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
foreach ($lines as $line) {
    $line = trim($line);
    // Ignorar comentarios
    if (strpos($line, '#') === 0 || strpos($line, '//') === 0) continue;
    
    if (strpos($line, '=') !== false) {
        list($key, $value) = explode('=', $line, 2);
        $key = trim($key);
        $value = trim(trim($value), '"\''); // Quitar comillas
        $env[$key] = $value;
    }
}

$dbHost = $env['BD_HOST'] ?? 'localhost';
$dbName = $env['BD_NAME'] ?? '';
$dbUser = $env['BD_USER'] ?? '';
$dbPass = $env['BD_PASS'] ?? '';

// Configuración del Monitor
$tiempoMaximoSegundos = 5; // Tiempo en segundos para considerar una consulta como "lenta"
$logFile = __DIR__ . '/../logs/slow_queries.log'; // Ruta donde se guardará el reporte

try {
    // 1. Conexión PDO pura (súper ligera, sin cargar el sistema entero)
    $dsn = "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4";
    $pdo = new PDO($dsn, $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);

    // 2. Obtener la lista de procesos actuales
    $stmt = $pdo->query("SHOW FULL PROCESSLIST");
    $procesos = $stmt->fetchAll();

    $fechaActual = date('Y-m-d H:i:s');
    $consultasRegistradas = 0;

    foreach ($procesos as $proceso) {
        // Ignorar procesos inactivos ("Sleep") o el proceso del propio monitor
        if ($proceso['Command'] === 'Sleep' || $proceso['Info'] === null || strpos($proceso['Info'], 'SHOW FULL PROCESSLIST') !== false) {
            continue;
        }

        // Verificar si el tiempo de ejecución supera el límite
        if ($proceso['Time'] >= $tiempoMaximoSegundos) {

            // Limpiar la consulta para el log (quitar saltos de línea extra)
            $queryLimpia = preg_replace('/\s+/', ' ', trim($proceso['Info']));

            // Armar la línea de registro
            $logEntry = sprintf(
                "[%s] ALERTA: Consulta Lenta (Duración: %s segs) | ID: %s | DB: %s | Query: %s\n",
                $fechaActual,
                $proceso['Time'],
                $proceso['Id'],
                $proceso['db'],
                $queryLimpia
            );

            // Guardar en el archivo de log (append)
            file_put_contents($logFile, $logEntry, FILE_APPEND);
            $consultasRegistradas++;
        }
    }

    if (php_sapi_name() === 'cli') {
        echo "Monitor ejecutado. Consultas lentas encontradas: $consultasRegistradas\n";
    }

} catch (Exception $e) {
    if (php_sapi_name() === 'cli') {
        echo "Error ejecutando el monitor: " . $e->getMessage() . "\n";
    }
}
