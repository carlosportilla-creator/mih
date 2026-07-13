<?php
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxFormapago
{

    use HttpRequestHandlerTrait;

    public function obtformapago()
    {
        echo $this->makeHttpRequest('GET', "formapago");
    }

    public function obtformapagoselect()
    {
        echo $this->makeHttpRequest('GET', "formapagoselect");
    }

    public function obtformapagodet()
    {
        echo $this->makeHttpRequest('GET', "formapago/" . $_POST["id"]);
    }

    public function nuevoformapago()
    {
        $arreglo = array();
        $arreglo[0][0] = "nombre";
        $arreglo[0][1] = $_POST["nombre"];
        $arreglo[1][0] = "codigo";
        $arreglo[1][1] = $_POST["codigo"];
        $arreglo[2][0] = "usuario";
        $arreglo[2][1] = $_SESSION["idusuario"];
        echo $this->makeHttpRequest('POST', "formapago", $arreglo);
    }

    public function actformapago()
    {
        $arreglo[0][0] = "nombre";
        $arreglo[0][1] = $_POST["nombre"];
        $arreglo[1][0] = "codigo";
        $arreglo[1][1] = $_POST["codigo"];
        $arreglo[2][0] = "estado";
        $arreglo[2][1] = $_POST["estado"];
        $arreglo[3][0] = "id";
        $arreglo[3][1] = $_POST["id"];
        $arreglo[4][0] = "usuario";
        $arreglo[4][1] = $_SESSION["idusuario"];
        echo $this->makeHttpRequest('POST', "formapagoupdate", $arreglo);
    }

    public function eliminarformapago()
    {
        echo $this->makeHttpRequest('DELETE', "formapago/" . $_POST["id"]);
    }
}

foreach ($_POST as $campo => $valor) {
    $items = new AjaxFormapago();
    if (method_exists(AjaxFormapago::class, $campo)) {
        $items->$campo();
    }
}
