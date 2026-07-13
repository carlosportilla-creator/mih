<?php
session_start();
require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxVariedades
{

    use HttpRequestHandlerTrait;

    public function obtvariedades()
    {
        echo $this->makeHttpRequest('GET', "variedades");
    }

    public function obtvariedadesselect()
    {
        echo $this->makeHttpRequest('GET', "variedadesselect/" . $_POST["id"]);
    }

    public function obtvariedadesselectcliente()
    {
        echo $this->makeHttpRequest('GET', "variedadesselect/" . $_POST["id"]);
    }

 
    public function obtvariedadesdet()
    {
        echo $this->makeHttpRequest('GET', "variedades/" . $_POST["id"]);
    }

    public function obtvaridadselectcliente33()
    {

        $arreglo = array();
        $arreglo[0][0] = "rut";
        $arreglo[0][1] = $_POST["rut"];
        $arreglo[1][0] = "especie";
        $arreglo[1][1] = $_POST["especie"];
        $arreglo[2][0] = "usuario";
        $arreglo[2][1] = $_SESSION["idusuario"];



        echo $this->makeHttpRequest('POST', "variedadesselectcliente", $arreglo);
    }

     public function obtvaridadselectclienteLEG()
    {

        $arreglo = array();
        $arreglo[0][0] = "rut";
        $arreglo[0][1] = $_POST["rut"];
        $arreglo[1][0] = "especie";
        $arreglo[1][1] = $_POST["especie"];
        $arreglo[2][0] = "usuario";
        $arreglo[2][1] = $_SESSION["idusuario"];



        echo $this->makeHttpRequest('POST', "variedadesselectclienteleg", $arreglo);
    }


    public function obtvaridadcliente()
    {
        $arreglo = array();
        $arreglo[0][0] = "rut";
        $arreglo[0][1] = $_POST["rut"];
        $arreglo[1][0] = "especie";
        $arreglo[1][1] = $_POST["especie"];
        $arreglo[2][0] = "usuario";
        $arreglo[2][1] = $_SESSION["idusuario"];

        echo $this->makeHttpRequest('POST', "variedadescliente", $arreglo);
    }

    public function nuevovariedades()
    {
        $arreglo = array();
        $arreglo[0][0] = "arancel";
        $arreglo[0][1] = $_POST["arancel"];
        $arreglo[1][0] = "descripcion";
        $arreglo[1][1] = $_POST["descripcion"];
        $arreglo[2][0] = "especie";
        $arreglo[2][1] = $_POST["especie"];
        $arreglo[3][0] = "usuario";
        $arreglo[3][1] = $_SESSION["idusuario"];
        echo $this->makeHttpRequest('POST', "variedades", $arreglo);
    }

    public function actvariedades()
    {
        $arreglo[0][0] = "arancel";
        $arreglo[0][1] = $_POST["arancel"];
        $arreglo[1][0] = "descripcion";
        $arreglo[1][1] = $_POST["descripcion"];
        $arreglo[2][0] = "especie";
        $arreglo[2][1] = $_POST["especie"];
        $arreglo[3][0] = "estado";
        $arreglo[3][1] = $_POST["estado"];
        $arreglo[4][0] = "id";
        $arreglo[4][1] = $_POST["id"];
        $arreglo[5][0] = "usuario";
        $arreglo[5][1] = $_SESSION["idusuario"];
        echo $this->makeHttpRequest('POST', "variedadesupdate", $arreglo);
    }

    public function eliminarvariedades()
    {
        echo $this->makeHttpRequest('DELETE', "variedades/" . $_POST["id"]);
    }
}

foreach ($_POST as $campo => $valor) {
    $items = new AjaxVariedades();
    if (method_exists(AjaxVariedades::class, $campo)) {
        $items->$campo();
    }
}
