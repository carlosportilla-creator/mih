<?php
session_start();
require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxPaginas
{

    use HttpRequestHandlerTrait;

    public function obtpaginas()
    {

        echo $this->makeHttpRequest('GET', "paginas");
    }

    public function obtpaginasselect()
    {
        echo $this->makeHttpRequest('GET', "paginasselect");
    }

    public function obtpaginasdet()
    {
        echo $this->makeHttpRequest('GET', "paginas/" . $_POST["id"]);
    }

    public function nuevopaginas()
    {
        $arreglo = array();
        $arreglo[0][0] = "nombre";
        $arreglo[0][1] = $_POST["nombre"];
        $arreglo[1][0] = "url";
        $arreglo[1][1] = $_POST["url"];
        $arreglo[2][0] = "menu";
        $arreglo[2][1] = $_POST["menu"];
        $arreglo[3][0] = "usuario";
        $arreglo[3][1] = $_SESSION["idusuario"];
        $arreglo[4][0] = "estado";
        $arreglo[4][1] = $_POST["estado"];
        echo $this->makeHttpRequest('POST', "paginas", $arreglo);
    }

    public function actpaginas()
    {
        $arreglo[0][0] = "nombre";
        $arreglo[0][1] = $_POST["nombre"];
        $arreglo[1][0] = "url";
        $arreglo[1][1] = $_POST["url"];
        $arreglo[2][0] = "menu";
        $arreglo[2][1] = $_POST["menu"];
        $arreglo[3][0] = "estado";
        $arreglo[3][1] = $_POST["estado"];
        $arreglo[4][0] = "id";
        $arreglo[4][1] = $_POST["id"];
        $arreglo[5][0] = "usuario";
        $arreglo[5][1] = $_SESSION["idusuario"];

        echo $this->makeHttpRequest('POST', "paginasupdate", $arreglo);
    }

    public function eliminarpaginas()
    {
        echo $this->makeHttpRequest('DELETE', "paginas/" . $_POST["id"]);
    }
}

foreach ($_POST as $campo => $valor) {
    $items = new AjaxPaginas();
    if (method_exists(AjaxPaginas::class, $campo)) {
        $items->$campo();
    }
}
