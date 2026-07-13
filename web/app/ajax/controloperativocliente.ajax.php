<?php
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxControlOperativoCliente
{
    use HttpRequestHandlerTrait;

    /**
     * Obtiene el Reporte de Control Operativo de Carga (Versión Cliente)
     */
    public function obtcontroloperativocliente()
    {
        $params = [];

        if (!empty($_POST['ot'])) {
            $params[] = 'ot=' . urlencode($_POST['ot']);
        }
        
        // El cliente_id se toma de la sesión si no se especifica
        $clienteId = !empty($_POST['cliente']) ? $_POST['cliente'] : $_SESSION['idusuario'];
        $params[] = 'cliente=' . urlencode($clienteId);

        $queryString = !empty($params) ? '?' . implode('&', $params) : '';

        try {
            $respuesta = $this->makeHttpRequest('GET', "controloperativocliente" . $queryString);
            if (empty($respuesta)) {
                echo json_encode(["status" => 500, "detalle" => "La API no retorno respuesta"]);
            } else { echo $respuesta; }
        } catch (Exception $e) {
            echo json_encode(["status" => 500, "detalle" => "Error en el puente AJAX: " . $e->getMessage()]);
        }
    }
}

// Invocación dinámica basada en el campo POST
foreach ($_POST as $campo => $valor) {
    if (method_exists(AjaxControlOperativoCliente::class, $campo)) {
        $ajax = new AjaxControlOperativoCliente();
        $ajax->$campo();
    }
}
