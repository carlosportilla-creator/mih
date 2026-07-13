<?php
// DEPRECATED: Reemplazado por Arquitectura V2
session_start();
require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxClausulasventa
{

    use HttpRequestHandlerTrait;

    public function obtclausulasventa()
    {
        echo $this->makeHttpRequest('GET', "clausulasventa");
    }

    public function obtclausulasventaselect()
    {
        echo $this->makeHttpRequest('GET', "clausulasventaselect");
    }

    public function obtclausulasventadet()
    {
        echo $this->makeHttpRequest('GET', "clausulasventa/" . $_POST["id"]);
    }

    public function nuevoclausulasventa()
    {
        $arreglo = array();
        $arreglo[0][0] = "nombre";
        $arreglo[0][1] = $_POST["nombre"];
        $arreglo[1][0] = "codigo";
        $arreglo[1][1] = $_POST["codigo"];
        $arreglo[2][0] = "usuario";
        $arreglo[2][1] = $_SESSION["idusuario"];
        echo $this->makeHttpRequest('POST', "clausulasventa", $arreglo);
    }

    public function actclausulasventa()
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
        echo $this->makeHttpRequest('POST', "clausulasventaupdate", $arreglo);
    }

    public function eliminarclausulasventa()
    {
        echo $this->makeHttpRequest('DELETE', "clausulasventa/" . $_POST["id"]);
    }
}

foreach ($_POST as $campo => $valor) {
    $items = new AjaxClausulasventa();
    if (method_exists(AjaxClausulasventa::class, $campo)) {
        $items->$campo();
    }
}
