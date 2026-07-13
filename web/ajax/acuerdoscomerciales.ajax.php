<?php
session_start();
require_once "../app/Controllers/guzzlecontroladorajax.php";
require_once "app/Traits/carga.php";

class AjaxAcuerdoscomerciales
{

    use HttpRequestHandlerTrait;

    public function obtacuerdoscomerciales()
    {
        echo $this->makeHttpRequest('GET', "acuerdoscomerciales");
    }

    public function nuevoacuerdoscomerciales()
    {
        $arreglo = array();
        $arreglo[0][0] = "tipoacuerdo";
        $arreglo[0][1] = $_POST["tipoacuerdo"];
        $arreglo[1][0] = "pais";
        $arreglo[1][1] = $_POST["pais"];
        $arreglo[2][0] = "sigla";
        $arreglo[2][1] = $_POST["sigla"];
        $arreglo[3][0] = "nombre";
        $arreglo[3][1] = $_POST["nombre"];
        $arreglo[4][0] = "codigo";
        $arreglo[4][1] = $_POST["codigo"];
        $arreglo[5][0] = "usuario";
        $arreglo[5][1] = $_SESSION["idusuario"];
        echo $this->makeHttpRequest('POST', "acuerdoscomerciales", $arreglo);
    }
}

foreach ($_POST as $campo => $valor) {
    $items = new AjaxAcuerdoscomerciales();
    if (method_exists(AjaxAcuerdoscomerciales::class, $campo)) {
        $items->$campo();
    }
}
