<?php
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxItems
{

    use HttpRequestHandlerTrait;

    public function obtitemshtml()
    {
        echo $this->makeHttpRequest('GET', "itemshtml");
    }

    public function obtcategoriashtml()
    {
        echo $this->makeHttpRequest('GET', "categoriashtml");
    }

    public function obtsubcategoriashtml()
    {
        echo $this->makeHttpRequest('GET', "subcategoriashtml");
    }

    public function obtcategoriasselect()
    {
        echo $this->makeHttpRequest('GET', "categoriasselect");
    }

    public function obtsubcategoriasselect()
    {
        echo $this->makeHttpRequest('GET', "subcategoriasselect/" . $_POST["id"]);
    }

    public function nuevoCategoria()
    {

        $arreglo[0][0] = "nombre";
        $arreglo[0][1] = $_POST["nombre"];
        $arreglo[1][0] = "usuario";
        $arreglo[1][1] = $_SESSION["idusuario"];

        echo $this->makeHttpRequest('POST', "itemscategoria", $arreglo);
    }

    public function nuevosubcategoria()
    {

        $arreglo[0][0] = "nombre";
        $arreglo[0][1] = $_POST["nombre"];
        $arreglo[1][0] = "categoria";
        $arreglo[1][1] = $_POST["categoria"];
        $arreglo[2][0] = "usuario";
        $arreglo[2][1] = $_SESSION["idusuario"];

        echo $this->makeHttpRequest('POST', "itemssubcategoria", $arreglo);
    }

    public function nuevoItem()
    {

        $arreglo[0][0] = "nombre";
        $arreglo[0][1] = $_POST["nombre"];
        $arreglo[1][0] = "categoria";
        $arreglo[1][1] = $_POST["categoria"];
        $arreglo[2][0] = "subcategoria";
        $arreglo[2][1] = $_POST["subcategoria"];
        $arreglo[3][0] = "usuario";
        $arreglo[3][1] = $_SESSION["idusuario"];
        $arreglo[4][0] = "precio";
        $arreglo[4][1] = $_POST["precio"];

        echo $this->makeHttpRequest('POST', "items", $arreglo);
    }
}

foreach ($_POST as $campo => $valor) {

    $items = new AjaxItems();
    if (method_exists(AjaxItems::class, $campo)) {
        $items->$campo();
    }
}
