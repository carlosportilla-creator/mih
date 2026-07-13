<?php
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxEspecies
{

    use HttpRequestHandlerTrait;

    public function obtespeciesselectcliente()
    {

        echo $this->makeHttpRequest('GET', "especiesselectcliente/" . $_POST["id"]);
    }
    public function obtespeciesselectcliente2()
    {

        echo $this->makeHttpRequest('GET', "especiesselectcliente2/" . $_POST["id"]);
    }

    public function obtespecies()
    {
        echo $this->makeHttpRequest('GET', "especies");
    }

    public function obtespeciesselect()
    {
        echo $this->makeHttpRequest('GET', "especiesselect");
    }

    public function obtespeciesdet()
    {
        echo $this->makeHttpRequest('GET', "especies/" . $_POST["id"]);
    }

    public function nuevoespecies()
    {
        $arreglo = array();
        $arreglo[0][0] = "tratamientovino";
        $arreglo[0][1] = $_POST["tratamientovino"];
        $arreglo[1][0] = "tipo";
        $arreglo[1][1] = $_POST["tipo"];
        $arreglo[2][0] = "carozo";
        $arreglo[2][1] = $_POST["carozo"];
        $arreglo[3][0] = "unidadmedida";
        $arreglo[3][1] = $_POST["unidadmedida"];
        $arreglo[4][0] = "nombrecientifico";
        $arreglo[4][1] = $_POST["nombrecientifico"];
        $arreglo[5][0] = "descripcioningles";
        $arreglo[5][1] = $_POST["descripcioningles"];
        $arreglo[6][0] = "descripcion";
        $arreglo[6][1] = $_POST["descripcion"];
        $arreglo[7][0] = "codigoarancel";
        $arreglo[7][1] = $_POST["codigoarancel"];
        $arreglo[8][0] = "nombre";
        $arreglo[8][1] = $_POST["nombre"];
        $arreglo[9][0] = "codigo";
        $arreglo[9][1] = $_POST["codigo"];
        $arreglo[10][0] = "usuario";
        $arreglo[10][1] = $_SESSION["idusuario"];
        echo $this->makeHttpRequest('POST', "especies", $arreglo);
    }

    public function actespecies()
    {


        $arreglo[0][0] = "tratamientovino";
        $arreglo[0][1] = $_POST["tratamientovino"];
        $arreglo[1][0] = "tipo";
        $arreglo[1][1] = $_POST["tipo"];
        $arreglo[2][0] = "carozo";
        $arreglo[2][1] = $_POST["carozo"];
        $arreglo[3][0] = "unidadmedida";
        $arreglo[3][1] = $_POST["unidadmedida"];
        $arreglo[4][0] = "nombrecientifico";
        $arreglo[4][1] = $_POST["nombrecientifico"];
        $arreglo[5][0] = "descripcioningles";
        $arreglo[5][1] = $_POST["descripcioningles"];
        $arreglo[6][0] = "descripcion";
        $arreglo[6][1] = $_POST["descripcion"];
        $arreglo[7][0] = "codigoarancel";
        $arreglo[7][1] = $_POST["codigoarancel"];
        $arreglo[8][0] = "nombre";
        $arreglo[8][1] = $_POST["nombre"];
        $arreglo[9][0] = "codigo";
        $arreglo[9][1] = $_POST["codigo"];
        $arreglo[10][0] = "estado";
        $arreglo[10][1] = $_POST["estado"];
        $arreglo[11][0] = "id";
        $arreglo[11][1] = $_POST["id"];
        $arreglo[12][0] = "usuario";
        $arreglo[12][1] = $_SESSION["idusuario"];
        echo $this->makeHttpRequest('POST', "especiesupdate", $arreglo);
    }

    public function eliminarespecies()
    {
        echo $this->makeHttpRequest('DELETE', "especies/" . $_POST["id"]);
    }
}

foreach ($_POST as $campo => $valor) {
    $items = new AjaxEspecies();
    if (method_exists(AjaxEspecies::class, $campo)) {
        $items->$campo();
    }
}
