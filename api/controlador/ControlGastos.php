<?php

require_once "modelo/controlgastos.modelo.php";

/**
 * Controlador para Control de Gastos
 */
class ControlGastos
{
    /**
     * Endpoint para generar el reporte de Control de Gastos
     * Método: GET
     * Ruta esperada: /controlgastos?ot=123
     */
    public function index($params = [])
    {
        // 1. Validar Método
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            $json = array(
                "status" => 405,
                "detalle" => "Metodo no permitido"
            );
            echo json_encode($json, true);
            return;
        }

        // 2. Obtener y validar el ID del cliente
        $cliente = isset($_GET["cliente"]) ? filter_var($_GET["cliente"], FILTER_VALIDATE_INT) : false;
        
        // 2. Obtener y validar fechas (opcionales) y OT
        $inicio = isset($_GET["inicio"]) ? preg_replace('/[^0-9-]/', '', $_GET["inicio"]) : date('Y-m-d', strtotime('-3 months'));
        $fin = isset($_GET["fin"]) ? preg_replace('/[^0-9-]/', '', $_GET["fin"]) : date('Y-m-d');
        $ot = isset($_GET["ot"]) ? preg_replace('/[^0-9a-zA-Z-]/', '', $_GET["ot"]) : null;
        
        if ($cliente === false) {
            http_response_code(400);
            echo json_encode(["status" => 400, "detalle" => "ID de cliente inválido"]);
            return;
        }
        
        // 3. Ejecutar modelo con fechas y ot
        try {
            $datos = ModeloControlGastos::mostrarGastosCliente($cliente, $inicio, $fin, $ot);

            if ($datos && count($datos) > 0) {
                echo json_encode([
                    "status" => 200,
                    "detalle" => $datos
                ]);
            } else {
                echo json_encode([
                    "status" => 404,
                    "detalle" => "No se encontraron gastos para la OT indicada."
                ]);
            }
        } catch (Exception $e) {
            echo json_encode([
                "status" => 500,
                "detalle" => "Error interno: " . $e->getMessage()
            ]);
        }
    }
}
