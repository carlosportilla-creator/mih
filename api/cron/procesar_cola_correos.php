<?php
/**
 * Script para procesar la cola de correos (Mail Queue)
 * Debe ejecutarse vía CRON cada 1-5 minutos.
 * Ejemplo: * * * * * php /ruta/al/proyecto/cron/procesar_cola_correos.php
 */

set_time_limit(300); // 5 minutos máximo

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/Services/MicrosoftGraphService.php';
require_once __DIR__ . '/../modelo/correos_cola.modelo.php';

use App\Services\MicrosoftGraphService;

// Cargar variables de entorno si existe .env
if (file_exists(__DIR__ . '/../.env')) {
    $lines = file(__DIR__ . '/../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        list($name, $value) = explode('=', $line, 2);
        putenv(trim($name) . "=" . trim($value));
    }
}

$graphService = new MicrosoftGraphService();
$pendientes = ModeloCorreosCola::obtenerPendientes(20);

echo "[" . date('Y-m-d H:i:s') . "] Iniciando procesamiento de " . count($pendientes) . " correos.\n";

foreach ($pendientes as $correo) {
    try {
        echo "Enviando ID {$correo->id} a {$correo->destinatarios}... ";
        
        $attachments = !empty($correo->adjuntos) ? json_decode($correo->adjuntos, true) : [];
        
        $graphService->sendMail(
            $correo->remitente,
            $correo->asunto,
            $correo->cuerpo,
            $correo->destinatarios,
            $attachments
        );
        
        ModeloCorreosCola::actualizarEstado($correo->id, 'E');
        echo "OK\n";
        
    } catch (\Exception $e) {
        $errorMsg = $e->getMessage();
        ModeloCorreosCola::actualizarEstado($correo->id, 'F', $errorMsg);
        echo "FALLÓ: $errorMsg\n";
    }
}

echo "[" . date('Y-m-d H:i:s') . "] Fin del proceso.\n";
