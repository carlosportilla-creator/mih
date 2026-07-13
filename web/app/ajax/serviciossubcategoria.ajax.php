<?php
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxServiciossubcategoria
{

  use HttpRequestHandlerTrait;
  public function obtsubcatsel()
  {
    echo $this->makeHttpRequest('GET', "serviciosobtsubcatsel/" . $_POST["id"]);
  }
  public function obtserviciossubcategoria()
  {
    echo $this->makeHttpRequest('GET', "serviciossubcategoria");
  }

  public function obtserviciossubcategoriaselect()
  {
    echo $this->makeHttpRequest('GET', "serviciossubcategoriaselect");
  }

  public function obtserviciossubcategoriadet()
  {
    echo $this->makeHttpRequest('GET', "serviciossubcategoria/" . $_POST["id"]);
  }

  public function nuevoserviciossubcategoria()
  {

    $arreglo = array();
    $arreglo[0][0] = "nombre";
    $arreglo[0][1] = $_POST["nombre"];
    $arreglo[1][0] = "categoria";
    $arreglo[1][1] = $_POST["categoria"];
    $arreglo[2][0] = "usuario";
    $arreglo[2][1] = $_SESSION["idusuario"];

    echo $this->makeHttpRequest('POST', "serviciossubcategoria", $arreglo);
  }

  public function actserviciossubcategoria()
  {
    $arreglo[0][0] = "nombre";
    $arreglo[0][1] = $_POST["nombre"];
    $arreglo[1][0] = "estado";
    $arreglo[1][1] = $_POST["estado"];
    $arreglo[2][0] = "id";
    $arreglo[2][1] = $_POST["id"];
    $arreglo[3][0] = "usuario";
    $arreglo[3][1] = $_SESSION["idusuario"];
    $arreglo[4][0] = "categoria";
    $arreglo[4][1] = $_POST["categoria"];
    echo $this->makeHttpRequest('POST', "serviciossubcategoriaupdate", $arreglo);
  }

  public function eliminarserviciossubcategoria()
  {
    echo $this->makeHttpRequest('DELETE', "serviciossubcategoria/" . $_POST["id"]);
  }
}

foreach ($_POST as $campo => $valor) {
  $items = new AjaxServiciossubcategoria();
  if (method_exists(AjaxServiciossubcategoria::class, $campo)) {
    $items->$campo();
  }
}
