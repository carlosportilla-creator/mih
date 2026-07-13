<?php
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

/**
 * AJAX Bridge para Dashboard Cliente
 */
class AjaxDashboardCliente
{
    use HttpRequestHandlerTrait;

    /**
     * Obtiene los datos del dashboard desde la API
     */
    public function obtdashboardcliente()
    {
        $params = [];

        if (!empty($_POST['fecha_inicio'])) {
            $params[] = 'fecha_inicio=' . urlencode($_POST['fecha_inicio']);
        }
        if (!empty($_POST['fecha_fin'])) {
            $params[] = 'fecha_fin=' . urlencode($_POST['fecha_fin']);
        }
        if (!empty($_POST['cliente'])) {
            $params[] = 'cliente=' . urlencode($_POST['cliente']);
        }
        
        // Agregar usuario_id desde la sesion para la autorizacion
        if (!empty($_SESSION['idusuario'])) {
            $params[] = 'usuario_id=' . urlencode($_SESSION['idusuario']);
        }

        $queryString = !empty($params) ? '?' . implode('&', $params) : '';

        try {
            $respuesta = $this->makeHttpRequest('GET', "dashboardcliente" . $queryString);

            
            if (empty($respuesta)) {
                echo json_encode(["status" => 500, "detalle" => "La API no retorno respuesta"]);
            } else {
                echo $respuesta;
            }
        } catch (Exception $e) {
            echo json_encode(["status" => 500, "detalle" => "Error en el puente AJAX: " . $e->getMessage()]);
        }
    }
}

// Escuchar peticiones
foreach ($_POST as $campo => $valor) {
    if (method_exists(AjaxDashboardCliente::class, $campo)) {
        $items = new AjaxDashboardCliente();
        $items->$campo();
    }
}
