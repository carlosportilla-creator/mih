<?php
session_start();

// Interceptor para descarga directa de TXT (GET)
if (isset($_GET['generar_rae_txt'])) {
    // La arquitectura Legacy asume que el controlador está en prod-api-v1. 
    // Como estamos en prod-client1, debemos hacer un GET directo vía Guzzle y devolver el Stream.
    require_once "../Controllers/guzzlecontroladorajax.php";
    
    $ot = isset($_GET['ot']) ? $_GET['ot'] : '';
    $cliente = isset($_GET['cliente']) ? $_GET['cliente'] : '';
    $referencia = isset($_GET['referencia']) ? $_GET['referencia'] : '';
    $puerto = isset($_GET['puerto']) ? $_GET['puerto'] : '';
    
    $solicitudes = new guzzleControlador();
    // Reutilizamos el endpoint que crearemos en prod-api-v1
    $url = "ratificacionembarque/txt?ot=" . urlencode($ot) . "&cliente=" . urlencode($cliente) . "&referencia=" . urlencode($referencia);
    
    // El backend ahora devuelve un JSON con la estructura {"filename": "...", "content": "..."}
    $respuesta = $solicitudes->useGet($url);
    $datos = json_decode($respuesta, true);
    
    if (is_array($datos) && isset($datos['filename']) && isset($datos['content'])) {
        header('Content-Type: text/plain');
        header('Content-Disposition: attachment; filename="' . $datos['filename'] . '"');
        echo $datos['content'];
    } else {
        // Fallback en caso de que el backend falle o devuelva texto plano por error (ej. excepciones)
        header('Content-Type: text/plain');
        header('Content-Disposition: attachment; filename="RAE_ERROR.TXT"');
        echo $respuesta;
    }
    exit;
}

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

/**
 * Puente AJAX para el Reporte RAE (Ratificación de Embarque)
 */
class AjaxReporteRAE
{
    use HttpRequestHandlerTrait;

    /**
     * Obtiene los datos del Reporte RAE desde la API
     */
    public function obtreporterae()
    {
        $params = [];

        if (!empty($_POST['ot'])) {
            $params[] = 'ot=' . urlencode($_POST['ot']);
        }
        
        // El cliente_id se toma del POST o de la sesión
        $clienteId = !empty($_POST['cliente']) ? $_POST['cliente'] : (isset($_SESSION['idusuario']) ? $_SESSION['idusuario'] : "");
        
        if (!empty($clienteId)) {
            $params[] = 'cliente=' . urlencode($clienteId);
        }

        $queryString = !empty($params) ? '?' . implode('&', $params) : '';

        try {
            $respuesta = $this->makeHttpRequest('GET', "ratificacionembarque" . $queryString);
            if (empty($respuesta)) {
                echo json_encode(["status" => 500, "detalle" => "La API no retorno respuesta"]);
            } else { 
                echo $respuesta; 
            }
        } catch (Exception $e) {
            echo json_encode(["status" => 500, "detalle" => "Error en el puente AJAX (RAE): " . $e->getMessage()]);
        }
    }
}

// Invocación dinámica basada en los campos POST recibidos
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST as $campo => $valor) {
        if (method_exists(AjaxReporteRAE::class, $campo)) {
            $ajax = new AjaxReporteRAE();
            $ajax->$campo();
            break; // Solo invocamos el primer método válido encontrado
        }
    }
}
