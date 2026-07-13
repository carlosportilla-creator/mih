<?php

require_once "modelo/control_operativo_cliente.modelo.php";

/**
 * Controlador para el Control Operativo de Carga (Versión Cliente)
 */
class ControlOperativoCliente
{
    /**
     * Endpoint para obtener los datos del reporte
     * Ruta: /controloperativocliente
     * Método: GET
     */
    public function index($params = [])
    {
        // 1. Validar Método
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            $json = array("status" => 405, "detalle" => "Metodo no permitido");
            echo json_encode($json);
            return;
        }

        // 2. Parámetros
        $ot = isset($_GET["ot"]) ? $_GET["ot"] : (isset($params["ot"]) ? $params["ot"] : "");
        $clienteId = isset($_GET["cliente"]) ? $_GET["cliente"] : (isset($params["cliente"]) ? $params["cliente"] : 0);

        // 3. Obtener Datos
        try {
            $resultado = ModeloControlOperativoCliente::getReporte($ot, $clienteId);

            $json = array(
                "status" => 200,
                "detalle" => $resultado
            );
        } catch (Exception $e) {
            $json = array("status" => 500, "detalle" => $e->getMessage());
        }

        echo json_encode($json);
    }
}
