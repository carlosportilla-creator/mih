<?php

class ReporteIVV
{
    /**
     * Endpoint para generar el reporte de Informe de Valor y Variación (IVV)
     * Método: GET
     * Ruta esperada: /reporteivv?fecha_inicio=YYYY-MM-DD&fecha_fin=YYYY-MM-DD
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
        $fechaInicio = isset($_GET['fecha_inicio']) ? $_GET['fecha_inicio'] : null;
        $fechaFin    = isset($_GET['fecha_fin'])    ? $_GET['fecha_fin']    : null;
        
        // El OT puede venir por path (/reporteivv/89) o por query param (?ot=89)
        $ot = isset($_GET['ot']) ? $_GET['ot'] : null;
        if (!$ot && isset($params['reporteivv'])) {
            $ot = $params['reporteivv'];
        }

        $cliente = isset($_GET['cliente']) ? $_GET['cliente'] : null;
        $usuario = isset($_GET['usuario']) ? $_GET['usuario'] : null;

        // Si no hay OT, las fechas son obligatorias
        if (!$ot && (!$fechaInicio || !$fechaFin)) {
            $json = array(
                "status" => 400,
                "detalle" => "Faltan parametros de consulta (OT o Fechas)"
            );
            echo json_encode($json, true);
            return;
        }

        // 3. Llamar al Modelo
        require_once __DIR__ . "/../modelo/reporte_ivv.modelo.php";

        try {
            $reporte = ModeloReporteIVV::index($fechaInicio, $fechaFin, $ot, $cliente, $usuario);

            // 4. Respuesta
            if (!empty($reporte)) {
                $json = array(
                    "status" => 200,
                    "total_registros" => count($reporte),
                    "detalle" => $reporte
                );
            } else {
                $json = array(
                    "status" => 200,
                    "total_registros" => 0,
                    "detalle" => [],
                    "mensaje" => "No se encontraron registros.",
                    "debug" => [
                        "ot" => $ot,
                        "cliente" => $cliente,
                        "usuario" => $usuario,
                        "params_received" => $params
                    ]
                );
            }
        } catch (Exception $e) {
            $json = array(
                "status" => 500,
                "detalle" => "Error interno del servidor",
                "txt_error" => $e->getMessage()
            );
        }

        echo json_encode($json, true);
        return;
    }
}
