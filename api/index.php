<?php
/////////////////////////////////////////////////////////////////
//////////////////// AMBIENTE DE TESTING ////////////////////////
/////////////////////////////////////////////////////////////////


// require 'vendor/autoload.php';
// OBS
ini_set('session.cookie_lifetime', 0);

require 'config.php';
require 'rutas/rutas.php';

// Intercepción temprana para solicitudes OPTIONS (CORS Preflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

//define("RUTA_CONTROLLERS", __DIR__ . "/controlador/");

try {
    // Intercepción para la arquitectura V2 (ORM)
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (defined('URL_BASE')) {
        $base_path = rtrim(parse_url(URL_BASE, PHP_URL_PATH), '/');
        if (!empty($base_path) && strpos($uri, $base_path) === 0) {
            $uri = substr($uri, strlen($base_path));
        }
    }
    if (strpos($uri, '/v2/') !== false) {
        require_once __DIR__ . '/bootstrap/app.php';
        
        // Cargar archivo de rutas V2 dedicado
        require_once __DIR__ . '/rutas/api_v2.php';

        \App\Providers\RouteProvider::dispatch();
        exit;
    }

    // Fallback al sistema de rutas legacy
    rutas();
} catch (Throwable $e) {
  $msg = $e->getMessage() . " in " . $e->getFile() . " on line " . $e->getLine();
  echo json_encode(
    [
      "cd_error" => -1,
      "txt_error" => "Ruta no encontrada ($msg)"
    ]
  );
}
