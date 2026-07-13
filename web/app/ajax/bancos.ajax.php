<?php
// DEPRECATED: Reemplazado por Arquitectura V2
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxBancos
{

    use HttpRequestHandlerTrait;

    public function obtbancos(){ echo $this->makeHttpRequest('GET', "bancos"); }

    public function obtbancosselect(){ echo $this->makeHttpRequest('GET', "bancosselect"); }

    public function obtbanco(){echo $this->makeHttpRequest('GET', "bancos/" . $_POST["id"]); }

    public function nuevobancos(){

        $arreglo = array();
        $arreglo[0][0] = "nombre";
        $arreglo[0][1] = $_POST["nombre"];
        $arreglo[1][0] = "usuario";
        $arreglo[1][1] = $_SESSION["idusuario"];


        echo $this->makeHttpRequest('POST', "bancos", $arreglo);
    }


    public function actBanco(){

        $arreglo[0][0] = "nombre";
        $arreglo[0][1] = $_POST["nombre"];
        $arreglo[1][0] = "estado";
        $arreglo[1][1] = $_POST["estado"];
        $arreglo[2][0] = "id";
        $arreglo[2][1] = $_POST["id"];
        $arreglo[3][0] = "usuario";
        $arreglo[3][1] = $_SESSION["idusuario"];

        echo $this->makeHttpRequest('POST', "bancosupdate", $arreglo);
    }

    public function eliminarbancos(){ echo $this->makeHttpRequest('DELETE', "bancos/" . $_POST["id"]); }
}

foreach ($_POST as $campo => $valor) {

    $items = new AjaxBancos();
    if (method_exists(AjaxBancos::class, $campo)) {
        $items->$campo();
    }
}
