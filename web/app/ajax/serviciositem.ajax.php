<?php
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxServiciositem
{

  use HttpRequestHandlerTrait;

  public function obtserviciositem()
  {
    echo $this->makeHttpRequest('GET', "serviciositem");
  }

  public function obtserviciositemselect()
  {
    echo $this->makeHttpRequest('GET', "serviciositemselect");
  }

  public function obtserviciositemdet()
  {
    echo $this->makeHttpRequest('GET', "serviciositem/" . $_POST["id"]);
  }
 
  public function obtserviciositemdetselect()
  {
    echo $this->makeHttpRequest('GET', "serviciositemselectsub/" . $_POST["id"]);
  }


  public function nuevoserviciositem()
  {
    $arreglo = array();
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
    $arreglo[5][0] = "puerto";
    $arreglo[5][1] = $_POST["puerto"];
    $arreglo[6][0] = "moneda";
    $arreglo[6][1] = $_POST["moneda"];
    echo $this->makeHttpRequest('POST', "serviciositem", $arreglo);
  }

  public function actserviciositem()
  {


    $arreglo[0][0] = "nombre";
    $arreglo[0][1] = $_POST["nombre"];
    $arreglo[1][0] = "categoria";
    $arreglo[1][1] = $_POST["categoria"];
    $arreglo[2][0] = "subcategoria";
    $arreglo[2][1] = $_POST["subcategoria"];
    $arreglo[3][0] = "estado";
    $arreglo[3][1] = $_POST["estado"];
    $arreglo[4][0] = "id";
    $arreglo[4][1] = $_POST["id"];
    $arreglo[5][0] = "usuario";
    $arreglo[5][1] = $_SESSION["idusuario"];
    $arreglo[6][0] = "precio";
    $arreglo[6][1] = $_POST["precio"];
    $arreglo[7][0] = "puerto";
    $arreglo[7][1] = $_POST["puerto"];
    $arreglo[8][0] = "moneda";
    $arreglo[8][1] = $_POST["moneda"];



    echo $this->makeHttpRequest('POST', "serviciositemupdate", $arreglo);
  }

  public function eliminarserviciositem()
  {
    echo $this->makeHttpRequest('DELETE', "serviciositem/" . $_POST["id"]);
  }
}

foreach ($_POST as $campo => $valor) {
  $items = new AjaxServiciositem();
  if (method_exists(AjaxServiciositem::class, $campo)) {
    $items->$campo();
  }
}
