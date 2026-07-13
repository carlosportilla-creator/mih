<?php
session_start();
require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";
class AjaxLegalizacion{

    use HttpRequestHandlerTrait;

    public function obtLegalizaciones()
    {
        echo $this->makeHttpRequest('GET', "legalizacion" );
    }

} 


foreach ($_POST as $campo => $valor) {

    $items = new AjaxLegalizacion();
    if (method_exists(AjaxLegalizacion::class, $campo)) {
        $items->$campo();
    }
}