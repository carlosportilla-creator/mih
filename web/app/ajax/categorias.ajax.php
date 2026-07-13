<?php
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxCategorias
{

    use HttpRequestHandlerTrait;

    public function obtcategorias()
    {

        echo $this->makeHttpRequest('GET', "categorias");
    }

    public function obtcategoriasselect()
    {

        echo $this->makeHttpRequest('GET', "categoriasselect");
    }

    public function obtcategoria()
    {

        echo $this->makeHttpRequest('GET', "categorias/" . $_POST["id"]);
    }

    public function nuevocategorias()
    {

        $arreglo = array();
        $arreglo[0][0] = "nombre";
        $arreglo[0][1] = $_POST["nombre"];
        $arreglo[1][0] = "usuario";
        $arreglo[1][1] = $_SESSION["idusuario"];


        echo $this->makeHttpRequest('POST', "itemscategoria", $arreglo);
    }


    public function actCategorias()
    {

        $arreglo[0][0] = "nombre";
        $arreglo[0][1] = $_POST["nombre"];
        $arreglo[1][0] = "estado";
        $arreglo[1][1] = $_POST["estado"];
        $arreglo[2][0] = "id";
        $arreglo[2][1] = $_POST["id"];
        $arreglo[3][0] = "usuario";
        $arreglo[3][1] = $_SESSION["idusuario"];

        echo $this->makeHttpRequest('POST', "categoriasupdate", $arreglo);
    }

    public function eliminarcategorias()
    {

        echo $this->makeHttpRequest('DELETE', "categorias/" . $_POST["id"]);
    }
}

foreach ($_POST as $campo => $valor) {

    $items = new AjaxCategorias();
    if (method_exists(AjaxCategorias::class, $campo)) {
        $items->$campo();
    }
}
