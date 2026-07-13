<?php
session_start(); 

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxComunas
{ 

    use HttpRequestHandlerTrait;

    public function obtcomunas()
    {
        echo $this->makeHttpRequest('GET', "comunas");
    }

    public function obtcomunasselect()
    {
        echo $this->makeHttpRequest('GET', "comunasselect/" . $_POST["id"]);
    }

    public function obtcomunasdet()
    {
        echo $this->makeHttpRequest('GET', "comunas/" . $_POST["id"]);
    }

    public function nuevocomunas()
    {
        $arreglo = array();
        $arreglo[0][0] = "region";
        $arreglo[0][1] = $_POST["region"];
        $arreglo[1][0] = "nombre";
        $arreglo[1][1] = $_POST["nombre"];
        $arreglo[2][0] = "codigo";
        $arreglo[2][1] = $_POST["codigo"];
        $arreglo[3][0] = "usuario";
        $arreglo[3][1] = $_SESSION["idusuario"];
        echo $this->makeHttpRequest('POST', "comunas", $arreglo);
    }

    public function actcomunas()
    {
        $arreglo[0][0] = "region";
        $arreglo[0][1] = $_POST["region"];
        $arreglo[1][0] = "nombre";
        $arreglo[1][1] = $_POST["nombre"];
        $arreglo[2][0] = "codigo";
        $arreglo[2][1] = $_POST["codigo"];
        $arreglo[3][0] = "estado";
        $arreglo[3][1] = $_POST["estado"];
        $arreglo[4][0] = "id";
        $arreglo[4][1] = $_POST["id"];
        $arreglo[5][0] = "usuario";
        $arreglo[5][1] = $_SESSION["idusuario"];
        echo $this->makeHttpRequest('POST', "comunasupdate", $arreglo);
    }

    public function eliminarcomunas()
    {
        echo $this->makeHttpRequest('DELETE', "comunas/" . $_POST["id"]);
    }
}

foreach ($_POST as $campo => $valor) {
    $items = new AjaxComunas();
    if (method_exists(AjaxComunas::class, $campo)) {
        $items->$campo();
    }
}
