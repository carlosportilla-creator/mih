<?php
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxUsuarioClienteReporte
{
    use HttpRequestHandlerTrait;

    public function listar_clientes_usuario()
    {
        $usuario_id = $_POST['usuario_id'] ?? '';
        
        try {
            $respuesta = $this->makeHttpRequest('GET', "usuarioclientereporte?usuario_id=" . urlencode($usuario_id));
            echo $respuesta;
        } catch (Exception $e) {
            echo json_encode(["status" => 500, "detalle" => "Error: " . $e->getMessage()]);
        }
    }

    public function guardar_clientes_usuario()
    {
        $usuario_id = $_POST['usuario_id'] ?? '';
        $clientes = $_POST['clientes'] ?? [];

        $datos = array();
        $datos[0][0] = "usuario_id";
        $datos[0][1] = $usuario_id;
        $datos[1][0] = "clientes";
        $datos[1][1] = $clientes;

        try {
            $respuesta = $this->makeHttpRequest('POST', "usuarioclientereporte", $datos);
            echo $respuesta;
        } catch (Exception $e) {
            echo json_encode(["status" => 500, "detalle" => "Error: " . $e->getMessage()]);
        }
    }
}

foreach ($_POST as $campo => $valor) {
    if (method_exists(AjaxUsuarioClienteReporte::class, $campo)) {
        $items = new AjaxUsuarioClienteReporte();
        $items->$campo();
    }
}
