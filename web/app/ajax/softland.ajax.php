<?php
session_start();
require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxSoftland
{
    use HttpRequestHandlerTrait;

    public function softlandExportStructure()
    {
        try {
            $arreglo[0][0] = "accion";
            $arreglo[0][1] = "estructura";
            $response = $this->makeHttpRequest('POST', "softland/export/structure", $arreglo);
            error_log("SoftlandAjax: ExportStructure Response: " . substr((string)$response, 0, 100));
            echo $response;
        } catch (Exception $e) {
            error_log("SoftlandAjax Error (Structure): " . $e->getMessage());
            echo json_encode(['status' => 'ERROR', 'message' => 'Error de comunicación con el servidor API: ' . $e->getMessage()]);
        }
    }

    public function softlandExportRange()
    {
        try {
            $arreglo[0][0] = "fecha_inicio";
            $arreglo[0][1] = $_POST["fecha_inicio"];
            $arreglo[1][0] = "fecha_fin";
            $arreglo[1][1] = $_POST["fecha_fin"];
            $response = $this->makeHttpRequest('POST', "softland/export/range", $arreglo);
            error_log("SoftlandAjax: ExportRange Response: " . substr((string)$response, 0, 100));
            echo $response;
        } catch (Exception $e) {
            error_log("SoftlandAjax Error (Range): " . $e->getMessage());
            echo json_encode(['status' => 'ERROR', 'message' => 'Error de comunicación: ' . $e->getMessage()]);
        }
    }

    public function softlandExportIds()
    {
        try {
            $arreglo[0][0] = "ids";
            $arreglo[0][1] = $_POST["ids"];
            $response = $this->makeHttpRequest('POST', "softland/export/ids", $arreglo);
            error_log("SoftlandAjax: ExportIds Response: " . substr((string)$response, 0, 100));
            echo $response;
        } catch (Exception $e) {
            error_log("SoftlandAjax Error (Ids): " . $e->getMessage());
            echo json_encode(['status' => 'ERROR', 'message' => 'Error de comunicación: ' . $e->getMessage()]);
        }
    }

    public function download()
    {
        error_log("SoftlandAjax: Triggering download for " . $_POST['filename']);
        $csv = base64_decode($_POST['csv_data']);
        $filename = $_POST['filename'];
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        echo $csv;
        exit();
    }
}

$actionFound = false;
foreach ($_POST as $campo => $valor) {
    if (in_array($campo, ['softlandExportStructure', 'softlandExportRange', 'softlandExportIds', 'download'])) {
        if (method_exists(AjaxSoftland::class, $campo)) {
            $items = new AjaxSoftland();
            $items->$campo();
            $actionFound = true;
            exit();
        }
    }
}

if (!$actionFound) {
    error_log("SoftlandAjax: No action found in POST: " . print_r($_POST, true));
    echo json_encode(['status' => 'ERROR', 'message' => 'Acción no válida']);
}
