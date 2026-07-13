<?php

class ReporteZarpados
{

    /**
     * Endpoint para generar el reporte de contenedores zarpados
     * Método: GET
     * Ruta esperada: /reportezarpados?fecha_inicio=YYYY-MM-DD&fecha_fin=YYYY-MM-DD
     */
    public function index()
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

        // 2. Obtener y Validar Parámetros
        $fechaInicio = isset($_GET['fecha_inicio']) ? $_GET['fecha_inicio'] : null;
        $fechaFin = isset($_GET['fecha_fin']) ? $_GET['fecha_fin'] : null;

        if (!$fechaInicio || !$fechaFin) {
            $json = array(
                "status" => 400,
                "detalle" => "Faltan parametros de fecha (fecha_inicio, fecha_fin)"
            );
            echo json_encode($json, true);
            return;
        }

        // 3. Llamar al Modelo
        require_once __DIR__ . "/../modelo/reporte_zarpados.modelo.php";

        // LOG DEBUG
        // file_put_contents("debug_log.txt", "Request: " . json_encode($_GET) . "\n", FILE_APPEND);

        $reporte = ModeloReporteZarpados::index($fechaInicio, $fechaFin);
        $resumen = ModeloReporteZarpados::obtenerResumen($fechaInicio, $fechaFin);

        // 4. Respuesta
        if (!empty($reporte)) {
            $json = array(
                "status" => 200,
                "total_registros" => count($reporte),
                "detalle" => $reporte,
                "resumen" => $resumen
            );
        } else {
            $json = array(
                "status" => 200,
                "total_registros" => 0,
                "detalle" => [],
                "resumen" => $resumen, // Enviar resumen incluso si no hay detalle (será 0)
                "mensaje" => "No se encontraron registros para el rango seleccionado",
                "debug_request" => $_GET
            );
        }

        echo json_encode($json, true);
        return;
    }
}
