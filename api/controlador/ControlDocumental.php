<?php

require_once "modelo/controldocumental.modelo.php";

/**
 * Controlador para Control de Documentos
 */
class ControlDocumental
{
    /**
     * Endpoint para generar el reporte de Control de Documentos
     * Método: GET
     * Ruta esperada: /controldocumental?ot=123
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

        // 2. Obtener Parámetros
        $ot = isset($_GET['ot']) ? $_GET['ot'] : null;
        if (!$ot && isset($params['controldocumental'])) {
            $ot = $params['controldocumental'];
        }

        if (empty($ot)) {
            $json = array(
                "status" => 400,
                "detalle" => "Falta el parámetro OT"
            );
            echo json_encode($json, true);
            return;
        }

        // 3. Ejecutar Modelo
        try {
            $datos = ModeloControlDocumental::mostrarDocumentosOt($ot);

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
