<?php
session_start();
require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxReportesContables
{
    use HttpRequestHandlerTrait;

    public function obtenerReporteContable()
    {
        try {
            header('Content-Type: application/json');
            echo (string) $this->makeHttpRequest('GET', "obtenerReporteContableSP");
        } catch (\Throwable $e) {
            header('Content-Type: application/json');
            echo json_encode([
                "status" => 500,
                "detalle" => [],
                "mensaje" => "Error al obtener reporte contable: " . $e->getMessage()
            ]);
        }
    }
}

foreach ($_POST as $campo => $valor) {
    $items = new AjaxReportesContables();
    if (method_exists(AjaxReportesContables::class, $campo)) {
        $items->$campo();
    }
}
