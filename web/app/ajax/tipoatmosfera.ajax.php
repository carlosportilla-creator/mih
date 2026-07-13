<?php
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxAtmosfera
{

    use HttpRequestHandlerTrait;

    public function obtAtmosferaselect(){ echo $this->makeHttpRequest('GET', "atmosferaselect"); }

}

foreach ($_POST as $campo => $valor) {

    $items = new AjaxAtmosfera();
    if (method_exists(AjaxAtmosfera::class, $campo)) {
        $items->$campo();
    }
}
