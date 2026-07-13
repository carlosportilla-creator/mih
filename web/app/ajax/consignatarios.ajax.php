<?php
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxConsignatarios
{

    use HttpRequestHandlerTrait;

    public function obtconsignatarios()
    {
        echo $this->makeHttpRequest('GET', "consignatarios");
    }

    public function obtconsignatarioscliente()
    {
        echo $this->makeHttpRequest('GET', "clientesconsig/" . $_POST["cliente"]);
    }

    public function obtconsignatariosselect()
    {
        echo $this->makeHttpRequest('GET', "consignatariosselect");
    }

    public function obtconsignatario()
    {
        echo $this->makeHttpRequest('GET', "consignatarios/" . $_POST["id"]);
    }

    public function nuevoconsignatario()
    {
        $arreglo = array();
        $arreglo[0][0] = "nombre";
        $arreglo[0][1] = $_POST["nombre"];
        $arreglo[1][0] = "direccion";
        $arreglo[1][1] = strtoupper($_POST["direccion"]);
        $arreglo[2][0] = "pais";
        $arreglo[2][1] = $_POST["pais"];
        $arreglo[3][0] = "usuario";
        $arreglo[3][1] = $_SESSION["idusuario"];
        echo $this->makeHttpRequest('POST', "consignatarios", $arreglo);
    }

    public function actconsignatario()
    {
        $arreglo[0][0] = "nombre";
        $arreglo[0][1] = $_POST["nombre"];
        $arreglo[1][0] = "direccion";
        $arreglo[1][1] = strtoupper($_POST["direccion"]);
        $arreglo[2][0] = "pais";
        $arreglo[2][1] = $_POST["pais"];
        $arreglo[3][0] = "estado";
        $arreglo[3][1] = $_POST["estado"];
        $arreglo[4][0] = "id";
        $arreglo[4][1] = $_POST["id"];
        $arreglo[5][0] = "usuario";
        $arreglo[5][1] = $_SESSION["idusuario"];
        echo $this->makeHttpRequest('POST', "consignatariosupdate", $arreglo);
    }

    public function eliminarconsignatario()
    {
        echo $this->makeHttpRequest('DELETE', "consignatarios/" . $_POST["id"]);
    }
}

foreach ($_POST as $campo => $valor) {
    $items = new AjaxConsignatarios();
    if (method_exists(AjaxConsignatarios::class, $campo)) {
        $items->$campo();
    }
}
