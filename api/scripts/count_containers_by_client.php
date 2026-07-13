<?php

// Definir constantes si no están definidas, para evitar errores si config.php intenta redefinirlas sin verificar
// Aunque config.php usa define(), que tiraría notice si ya existen.
// Mejor incluimos config.php directamente.

// Ajustar ruta para incluir config.php desde la raíz
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../modelo/conexion.php';

// Silenciar errores de PHP para limpiar la salida
error_reporting(0);

$strategies = [
    ['host' => BD_HOST, 'user' => BD_USER, 'pass' => BD_PASS, 'name' => 'Original Config'],
    ['host' => '127.0.0.1', 'user' => BD_USER, 'pass' => BD_PASS, 'name' => '127.0.0.1 Config'],
    ['host' => 'localhost', 'user' => 'root', 'pass' => '', 'name' => 'Local Root (No Pass)'],
    ['host' => '127.0.0.1', 'user' => 'root', 'pass' => '', 'name' => 'Local Root IP (No Pass)'],
    ['host' => 'localhost', 'user' => 'root', 'pass' => 'root', 'name' => 'Local Root (Pass: root)'],
];

$pdo = null;

foreach ($strategies as $strategy) {
    try {
        $dsn = "mysql:host={$strategy['host']};dbname=" . BD_NAME . ";charset=utf8";
        $opciones = array(
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false,
        );
        $pdo = new PDO($dsn, $strategy['user'], $strategy['pass'], $opciones);
        // echo "Conectado exitosamente usando: {$strategy['name']}\n";
        break;
    } catch (PDOException $e) {
        continue;
    }
}

if (!$pdo) {
    echo "Error fatal: No se pudo conectar a la base de datos. Verifique sus credenciales en .env o la configuración local.\n";
    exit(1);
}

try {
    // Fecha de corte
    $fechaCorte = '2025-11-15';

    $sql = "
        SELECT 
            cl.nombre AS nombre_cliente,
            COUNT(c.id) AS cantidad_contenedores
        FROM dus_contenedores c
        JOIN dus_encabezado e ON c.instructivo = e.instructivo
        JOIN dus_exportador cl ON c.instructivo = cl.instructivo
        WHERE e.aduanafecha >= :fecha
        GROUP BY cl.nombre
        ORDER BY cantidad_contenedores DESC
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':fecha', $fechaCorte);
    $stmt->execute();

    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "\nResultados desde $fechaCorte:\n";
    echo str_pad("CLIENTE", 40) . " | " . "CANTIDAD\n";
    echo str_repeat("-", 55) . "\n";

    if (count($resultados) > 0) {
        foreach ($resultados as $row) {
            echo str_pad(substr($row['nombre_cliente'], 0, 40), 40) . " | " . $row['cantidad_contenedores'] . "\n";
        }
    } else {
        echo "No se encontraron registros para la fecha indicada.\n";

        // Consultar la última fecha disponible para dar contexto
        $sqlMax = "SELECT MAX(aduanafecha) as max_fecha FROM dus_encabezado";
        $stmtMax = $pdo->query($sqlMax);
        $maxFecha = $stmtMax->fetchColumn();

        if ($maxFecha) {
            echo "\nNota: La última fecha registrada en el sistema es: $maxFecha\n";
        } else {
            echo "\nNota: No hay fechas registradas en el sistema.\n";
        }
    }
} catch (Exception $e) {
    echo "Error en la consulta: " . $e->getMessage() . "\n";
}
