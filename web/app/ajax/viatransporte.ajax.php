<?php
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxViatransporte
{

  use HttpRequestHandlerTrait;

  public function obtviatransporte()
  {
    echo $this->makeHttpRequest('GET', "viatransporte");
  }

  public function obtviatransporteselect()
  {

    echo $this->makeHttpRequest('GET', "viatransporteselect");
  }

  public function obtviatransportedet()
  {
    echo $this->makeHttpRequest('GET', "viatransporte/" . $_POST["id"]);
  }

  public function nuevoviatransporte()
  {
    $arreglo = array();
    $arreglo[0][0] = "nombre";
    $arreglo[0][1] = $_POST["nombre"];
    $arreglo[1][0] = "codigo";
    $arreglo[1][1] = $_POST["codigo"];
    $arreglo[2][0] = "usuario";
    $arreglo[2][1] = $_SESSION["idusuario"];
    echo $this->makeHttpRequest('POST', "viatransporte", $arreglo);
  }

  public function actviatransporte()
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
    echo $this->makeHttpRequest('POST', "viatransporteupdate", $arreglo);
  }

  public function eliminarviatransporte()
  {
    echo $this->makeHttpRequest('DELETE', "viatransporte/" . $_POST["id"]);
  }
}

foreach ($_POST as $campo => $valor) {
  $items = new AjaxViatransporte();
  if (method_exists(AjaxViatransporte::class, $campo)) {
    $items->$campo();
  }
}
