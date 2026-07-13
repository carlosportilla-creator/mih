<?php
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxAduanas
{

    use HttpRequestHandlerTrait;

    public function obtaduanas()
    {

        echo $this->makeHttpRequest('GET', "aduanas");
    }

    public function obtaduanasselect()
    {

        echo $this->makeHttpRequest('GET', "aduanasselect");
    }

    public function obtaduanasdet()
    {

        echo $this->makeHttpRequest('GET', "aduanas/" . $_POST["id"]);
    }

    public function nuevoaduanas()
    {

        $arreglo = array();
        $arreglo[0][0] = "nombre";
        $arreglo[0][1] = $_POST["nombre"];
        $arreglo[1][0] = "codigo";
        $arreglo[1][1] = $_POST["codigo"];
        $arreglo[2][0] = "usuario";
        $arreglo[2][1] = $_SESSION["idusuario"];


        echo $this->makeHttpRequest('POST', "aduanas", $arreglo);
    }


    public function actAduanas()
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

        echo $this->makeHttpRequest('POST', "aduanasupdate", $arreglo);
    }

    public function eliminaraduanas()
    {

        echo $this->makeHttpRequest('DELETE', "aduanas/" . $_POST["id"]);
    }
}

foreach ($_POST as $campo => $valor) {

    $items = new AjaxAduanas();
    if (method_exists(AjaxAduanas::class, $campo)) {
        $items->$campo();
    }
}
