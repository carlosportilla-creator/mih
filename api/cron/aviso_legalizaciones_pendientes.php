<?php

/**
 * Script cron para enviar notificación de legalizaciones pendientes (Aviso 10)
 * Debe ejecutarse vía CRON a las 08:30 AM todos los días.
 * Ejemplo: 30 8 * * * php /ruta/al/proyecto/cron/aviso_legalizaciones_pendientes.php
 */

set_time_limit(300); // 5 minutos máximo

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../modelo/conexion.php';
require_once __DIR__ . '/../modelo/log.modelo.php';
require_once __DIR__ . '/../modelo/avisos.modelo.php';
require_once __DIR__ . '/../controlador/CorreosGraph.php';

echo "[" . date('Y-m-d H:i:s') . "] Iniciando envío diario de aviso de legalizaciones pendientes (Aviso 10).\n";

try {
    $correosGraph = new CorreosGraph();
    $datos = [
        "aviso" => "10",
        "usuario" => "MIHSystem"
    ];

    ob_start();
    $correosGraph->proceso($datos);
    $output = ob_get_clean();

    echo "[" . date('Y-m-d H:i:s') . "] Proceso finalizado. Resultado: " . trim($output) . "\n";
} catch (\Exception $e) {
    echo "[" . date('Y-m-d H:i:s') . "] ERROR: " . $e->getMessage() . "\n";
}
