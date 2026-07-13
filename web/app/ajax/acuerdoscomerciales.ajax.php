<?php
// DEPRECATED: Reemplazado por Arquitectura V2
session_start();
require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxAcuerdoscomerciales
{

    use HttpRequestHandlerTrait;

    public function obtacuerdoscomerciales()
    {
        $url = "acuerdoscomerciales";
        if (isset($_POST["estado"])) {
            $url .= "?estado=" . $_POST["estado"];
        }
        echo $this->makeHttpRequest('GET', $url);
    }

    public function  obtTipacuerdoscomercialesselect()
    {
        echo $this->makeHttpRequest('GET', "acuerdoscomercialestiposelect");
    }

    public function obtacuerdoscomercialesdet()
    {
        echo $this->makeHttpRequest('GET', "acuerdoscomerciales/" . $_POST["id"]);
    }

    public function obtacuerdoscomercialespais()
    {
        echo $this->makeHttpRequest('GET', "acuerdoscomercialespais/" . $_POST["id"]);
    }

    public function nuevoacuerdoscomerciales()
    {
        $arreglo = array();
        $arreglo[0][0] = "tipoacuerdo";
        $arreglo[0][1] = $_POST["tipoacuerdo"];
        $arreglo[1][0] = "pais";
        $arreglo[1][1] = $_POST["pais"];
        $arreglo[2][0] = "sigla";
        $arreglo[2][1] = $_POST["sigla"];
        $arreglo[3][0] = "nombre";
        $arreglo[3][1] = $_POST["nombre"];
        $arreglo[4][0] = "codigo";
        $arreglo[4][1] = $_POST["codigo"];
        $arreglo[5][0] = "usuario";
        $arreglo[5][1] = $_SESSION["idusuario"];
        echo $this->makeHttpRequest('POST', "acuerdoscomerciales", $arreglo);
    }

    public function actacuerdoscomerciales()
    {
        $arreglo[0][0] = "tipoacuerdo";
        $arreglo[0][1] = $_POST["tipoacuerdo"];
        $arreglo[1][0] = "pais";
        $arreglo[1][1] = $_POST["pais"];
        $arreglo[2][0] = "sigla";
        $arreglo[2][1] = $_POST["sigla"];
        $arreglo[3][0] = "nombre";
        $arreglo[3][1] = $_POST["nombre"];
        $arreglo[4][0] = "codigo";
        $arreglo[4][1] = $_POST["codigo"];
        $arreglo[5][0] = "estado";
        $arreglo[5][1] = $_POST["estado"];
        $arreglo[6][0] = "id";
        $arreglo[6][1] = $_POST["id"];
        $arreglo[7][0] = "usuario";
        $arreglo[7][1] = $_SESSION["idusuario"];
        echo $this->makeHttpRequest('POST', "acuerdoscomercialesupdate", $arreglo);
    }
}

foreach ($_POST as $campo => $valor) {
    $items = new AjaxAcuerdoscomerciales();
    if (method_exists(AjaxAcuerdoscomerciales::class, $campo)) {
        $items->$campo();
    }
}
