<?php
session_start();
require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";
class AjaxDus
{
    use HttpRequestHandlerTrait;

    public function correoDus()
    {
        $arreglo = array();
        $arreglo[0][0] = "interno";
        $arreglo[0][1] = $_POST["interno"];
        $arreglo[1][0] = "tipo";
        $arreglo[1][1] = $_POST["tipo"];
        $arreglo[2][0] = "usuario";
        $arreglo[2][1] = $_SESSION["idusuario"];

        echo $this->makeHttpRequest('POST', "avisosdus", $arreglo);
    }
    public function registraLegalizacion()
    {

        $arreglo = array();
        $arreglo[0][0] = "instructivo";
        $arreglo[0][1] = $_POST["interno"];
        $arreglo[1][0] = "fechaleg";
        $arreglo[1][1] = $_POST["fechaleg"];
        $arreglo[2][0] = "textoleg";
        $arreglo[2][1] = $_POST["textoleg"];
        $arreglo[3][0] = "usuario";
        $arreglo[3][1] = $_SESSION["idusuario"];

        echo $this->makeHttpRequest('POST', "dusencabezadoactleg", $arreglo);
    }


    public function avisosDus()
    {

        $arreglo = array();
        $arreglo[0][0] = "interno";
        $arreglo[0][1] = $_POST["interno"];
        $arreglo[1][0] = "aviso";
        $arreglo[1][1] = $_POST["aviso"];
        $arreglo[2][0] = "usuario";
        $arreglo[2][1] = "0";

        echo $this->makeHttpRequest('POST', "enviar_correo", $arreglo);
    }


    public function obtCodDespAg()
    {

        $arreglo = array();
        $arreglo[0][0] = "agente";
        $arreglo[0][1] = $_POST["agente"];
        $arreglo[1][0] = "usuario";
        $arreglo[1][1] = $_SESSION["idusuario"];

        echo $this->makeHttpRequest('POST', "piscinadag", $arreglo);
    }

    public function regcoddesp()
    {

        $arreglo = array();
        $arreglo[0][0] = "instructivo";
        $arreglo[0][1] = $_POST["instructivo"];
        $arreglo[1][0] = "numero";
        $arreglo[1][1] = $_POST["numero"];
        $arreglo[2][0] = "usuario";
        $arreglo[2][1] = $_SESSION["idusuario"];

        echo $this->makeHttpRequest('POST', "regcoddesp", $arreglo);
    }

    public function eliminarItemBultosins()
    {

        echo $this->makeHttpRequest('DELETE', "dusitemins/" . $_POST["instructivo"]);
    }

    public function eliminarItemBultos()
    {

        echo $this->makeHttpRequest('DELETE', "dusitem/" . $_POST["instructivo"]);
    }

    public function eliminardus()
    {

        echo $this->makeHttpRequest('DELETE', "dus/" . $_POST["id"]);
    }
}

foreach ($_POST as $campo => $valor) {

    $items = new AjaxDus();
    if (method_exists(AjaxDus::class, $campo)) {
        $items->$campo();
    }
}
