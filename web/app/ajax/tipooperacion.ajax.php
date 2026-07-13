<?php
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxTipooperacion
{

    use HttpRequestHandlerTrait;

    public function obtTipooperacionselect()
    {
        $response = $this->makeHttpRequest('GET', "tipooperacionselect");
        
        if (!$response || trim($response) === "" || $response === "SN" || $response === "[]" || strpos($response, "status") !== false) {
            echo '<option value="0">Seleccione</option><option value="200">200-Exportación Normal</option><option value="202">202-Exportación de Servicios</option><option value="211">211-Rancho de Exportación</option><option value="227">227-Reexportación</option>';
            return;
        }
        
        $array = json_decode($response, true);
        if ($array !== null) {
            echo '<option value="0">Seleccione</option>';
            if (count($array) > 0 && !isset($array[0])) { $array = [$array]; }
            foreach ($array as $value) {
                if(isset($value["codigo"])) {
                    echo '<option value="' . $value["codigo"] . '">' . $value["codigo"] . '-' . ($value["nombre"] ?? $value["descripcion"] ?? "") . '</option>';
                }
            }
        } else {
            echo $response;
        }
    }
}

foreach ($_POST as $campo => $valor) {

    $items = new AjaxTipooperacion();
    if (method_exists(AjaxTipooperacion::class, $campo)) {
        $items->$campo();
    }
}
