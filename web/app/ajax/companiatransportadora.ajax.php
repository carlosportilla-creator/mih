<?php
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxCompaniatransportadora
{

    use HttpRequestHandlerTrait;

    public function obtcompaniatransportadora()
    {
        $url = "companiatransportadora";
        if (isset($_POST["estado"])) {
            $url .= "?estado=" . $_POST["estado"];
        }
        echo $this->makeHttpRequest('GET', $url);
    }

    public function obtcompaniatransportadoraselect()
    {
        echo $this->makeHttpRequest('GET', "companiatransportadoraselect");
    }

    public function obtcompaniatransportadoraselecttipo()
    {

        echo $this->makeHttpRequest('GET', "companiatransportadoraselecttipo");
    }

    public function obtcompaniatransportadoradet()
    {
        echo $this->makeHttpRequest('GET', "companiatransportadora/" . $_POST["id"]);
    }

    public function nuevocompaniatransportadora()
    {
        $arreglo = array();
        $arreglo[0][0] = "nombre";
        $arreglo[0][1] = $_POST["nombre"];
        $arreglo[1][0] = "abreviatura";
        $arreglo[1][1] = $_POST["abreviatura"];
        $arreglo[2][0] = "rut";
        $arreglo[2][1] = str_replace('.', '', $_POST["rut"]);
        $arreglo[3][0] = "tipo";
        $arreglo[3][1] = $_POST["tipo"];
        $arreglo[4][0] = "pais";
        $arreglo[4][1] = $_POST["pais"];
        $arreglo[5][0] = "usuario";
        $arreglo[5][1] = $_SESSION["idusuario"];
        echo $this->makeHttpRequest('POST', "companiatransportadora", $arreglo);
    }

    public function actcompaniatransportadora()
    {


        $arreglo[0][0] = "nombre";
        $arreglo[0][1] = $_POST["nombre"];
        $arreglo[1][0] = "abreviatura";
        $arreglo[1][1] = $_POST["abreviatura"];
        $arreglo[2][0] = "rut";
        $arreglo[2][1] = str_replace('.', '', $_POST["rut"]);
        $arreglo[3][0] = "tipo";
        $arreglo[3][1] = $_POST["tipo"];
        $arreglo[4][0] = "pais";
        $arreglo[4][1] = $_POST["pais"];
        $arreglo[5][0] = "estado";
        $arreglo[5][1] = $_POST["estado"];
        $arreglo[6][0] = "id";
        $arreglo[6][1] = $_POST["id"];
        $arreglo[7][0] = "usuario";
        $arreglo[7][1] = $_SESSION["idusuario"];

        echo $this->makeHttpRequest('POST', "companiatransportadoraupdate", $arreglo);
    }

    public function eliminarcompaniatransportadora()
    {
        echo $this->makeHttpRequest('DELETE', "companiatransportadora/" . $_POST["id"]);
    }
}

foreach ($_POST as $campo => $valor) {
    $items = new AjaxCompaniatransportadora();
    if (method_exists(AjaxCompaniatransportadora::class, $campo)) {
        $items->$campo();
    }
}
