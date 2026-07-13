<?php
// DEPRECATED: Reemplazado por Arquitectura V2
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxRegiones
{

    use HttpRequestHandlerTrait;

    public function obtregiones()
    {
        echo $this->makeHttpRequest('GET', "regiones");
    }

    public function obtregionesselect()
    {
        echo $this->makeHttpRequest('GET', "regionesselect");
    }

    public function obtregionesdet()
    {
        echo $this->makeHttpRequest('GET', "regiones/" . $_POST["id"]);
    }

    public function nuevoregiones()
    {
        $arreglo = array();
        $arreglo[0][0] = "iso";
        $arreglo[0][1] = $_POST["iso"];
        $arreglo[1][0] = "nombre";
        $arreglo[1][1] = $_POST["nombre"];
        $arreglo[2][0] = "codigo";
        $arreglo[2][1] = $_POST["codigo"];
        $arreglo[3][0] = "usuario";
        $arreglo[3][1] = $_SESSION["idusuario"];
        $arreglo[4][0] = "pais";
        $arreglo[4][1] =  $_POST["pais"];
        
        echo $this->makeHttpRequest('POST', "regiones", $arreglo);
    }

    public function actregiones()
    {
        $arreglo[0][0] = "iso";
        $arreglo[0][1] = $_POST["iso"];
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
        $arreglo[6][0] = "pais";
        $arreglo[6][1] =  $_POST["pais"];
        echo $this->makeHttpRequest('POST', "regionesupdate", $arreglo);
    }

    public function eliminarregiones()
    {
        echo $this->makeHttpRequest('DELETE', "regiones/" . $_POST["id"]);
    }
}

foreach ($_POST as $campo => $valor) {
    $items = new AjaxRegiones();
    if (method_exists(AjaxRegiones::class, $campo)) {
        $items->$campo();
    }
}
