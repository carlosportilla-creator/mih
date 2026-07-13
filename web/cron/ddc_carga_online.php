<?php
header('Content-Type: application/json'); // Indicar que la respuesta es JSON

require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;

// Objeto de respuesta inicial
$response = [
    "status" => "success",
    "files" => [],
    "message" => "",
    "logs" => [] // Para guardar los mensajes detallados que antes hacías con echo
];

try {
    $dotenv = Dotenv::createImmutable(__DIR__ . '/../');
    $dotenv->load();

    $ftp_server = 'ftp.mih.cl';
    $ftp_user   = 'delcurto@mih.cl';
    $ftp_pass   = 'GKFVQiQlzLt754LV';
    $ftp_client = "delcurto";


    $remote_dir_source    = $ftp_client . "/";
    $remote_dir_processed = $ftp_client . "/procesados/";
    $local_dir            = $ftp_client . "/";

    if (!file_exists($local_dir)) {
        mkdir($local_dir, 0777, true);
    }

    // CONEXIÓN
    $conn_id = ftp_connect($ftp_server);
    if (!$conn_id) throw new Exception("No se pudo conectar a $ftp_server");

    $login_result = ftp_login($conn_id, $ftp_user, $ftp_pass);
    if (!$login_result) throw new Exception("Error de autenticación FTP.");

    ftp_pasv($conn_id, true);
    $response['logs'][] = "Conectado exitosamente.";

    // OBTENER ARCHIVOS
    $files = ftp_nlist($conn_id, $remote_dir_source);

    if (is_array($files) && count($files) > 0) {
        foreach ($files as $file) {
            $filename = basename($file);
            if ($filename == '.' || $filename == '..') continue;

            $remote_file_path = $remote_dir_source . $filename;
            $local_file_path  = $local_dir . $filename;
            $processed_path   = $remote_dir_processed . $filename;

            // DESCARGAR
            if (ftp_get($conn_id, $local_file_path, $remote_file_path, FTP_BINARY)) {

                // MOVER
                if (ftp_rename($conn_id, $remote_file_path, $processed_path)) {
                    $response['files'][] = $filename;
                    $response['logs'][] = "Procesado: $filename";
                } else {
                    $response['logs'][] = "Error al mover: $filename";
                }
            } else {
                $response['logs'][] = "Error al descargar: $filename";
            }
        }
    } else {
        $response['message'] = "No hay archivos en la carpeta de origen.";
    }
} catch (Exception $e) {
    $response['status'] = "error";
    $response['message'] = $e->getMessage();
} finally {
    if (isset($conn_id) && $conn_id) {
        ftp_close($conn_id);
    }
}

// Única salida de datos
echo json_encode($response);
