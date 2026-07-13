<?php
session_start();
require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxControl
{
    use HttpRequestHandlerTrait;

    public function obtsolicitudes()
    {
        try {
            $params = [];
            if (!empty($_POST['fecha_inicio'])) $params[] = 'fecha_inicio=' . urlencode($_POST['fecha_inicio']);
            if (!empty($_POST['fecha_fin'])) $params[] = 'fecha_fin=' . urlencode($_POST['fecha_fin']);
            $queryString = !empty($params) ? '?' . implode('&', $params) : '';
            echo (string) $this->makeHttpRequest('GET', "controlsolimpo" . $queryString);
        } catch (\Exception $e) {
            header('Content-Type: application/json');
            echo json_encode([
                "status" => 500,
                "detalle" => [],
                "mensaje" => "Error al obtener solicitudes: " . $e->getMessage()
            ]);
        }
    }

    public function exportarExcel()
    {
        try {
            $params = [];
            if (!empty($_POST['fecha_inicio'])) $params[] = 'fecha_inicio=' . urlencode($_POST['fecha_inicio']);
            if (!empty($_POST['fecha_fin'])) $params[] = 'fecha_fin=' . urlencode($_POST['fecha_fin']);
            $queryString = !empty($params) ? '?' . implode('&', $params) : '';

            $responseBody = (string) $this->makeHttpRequest('GET', "controlsolimpo/export" . $queryString);

            // Emitir cabeceras para descarga
            $filename = "Reporte_Solicitudes_Pago_" . date('Y-m-d_His') . ".xlsx";
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Cache-Control: max-age=0');
            
            while (ob_get_level() > 0) ob_end_clean();

            echo $responseBody;
            exit;
        } catch (\Exception $e) {
            header('Content-Type: application/json');
            echo json_encode([
                "status" => 500,
                "mensaje" => "Error al exportar a Excel: " . $e->getMessage()
            ]);
        }
    }

    public function exportarExcelJson()
    {
        try {
            $params = [];
            if (!empty($_POST['fecha_inicio'])) $params[] = 'fecha_inicio=' . urlencode($_POST['fecha_inicio']);
            if (!empty($_POST['fecha_fin'])) $params[] = 'fecha_fin=' . urlencode($_POST['fecha_fin']);
            $queryString = !empty($params) ? '?' . implode('&', $params) : '';

            header('Content-Type: application/json');
            echo (string) $this->makeHttpRequest('GET', "controlsolimpo/export-json" . $queryString);
        } catch (\Exception $e) {
            header('Content-Type: application/json');
            echo json_encode([
                "status" => 500,
                "mensaje" => "Error al obtener datos: " . $e->getMessage()
            ]);
        }
    }
}

foreach ($_POST as $campo => $valor) {
    $items = new AjaxControl();
    if (method_exists(AjaxControl::class, $campo)) {
        $items->$campo();
    }
}
