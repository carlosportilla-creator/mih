<?php
session_start();
require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";
class AjaxModalidadventa
{

  use HttpRequestHandlerTrait;

  public function obtmodalidadventa()
  {
    echo $this->makeHttpRequest('GET', "modalidadventa");
  }

  public function obtmodalidadventaselect()
  {
    echo $this->makeHttpRequest('GET', "modalidadventaselect");
  }

  public function obtmodalidadventadet()
  {
    echo $this->makeHttpRequest('GET', "modalidadventa/" . $_POST["id"]);
  }

  public function nuevomodalidadventa()
  {
    $arreglo = array();
    $arreglo[0][0] = "nombre";
    $arreglo[0][1] = $_POST["nombre"];
    $arreglo[1][0] = "codigo";
    $arreglo[1][1] = $_POST["codigo"];
    $arreglo[2][0] = "usuario";
    $arreglo[2][1] = $_SESSION["idusuario"];
    echo $this->makeHttpRequest('POST', "modalidadventa", $arreglo);
  }

  public function actmodalidadventa()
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
    echo $this->makeHttpRequest('POST', "modalidadventaupdate", $arreglo);
  }

  public function eliminarmodalidadventa()
  {
    echo $this->makeHttpRequest('DELETE', "modalidadventa/" . $_POST["id"]);
  }
}

foreach ($_POST as $campo => $valor) {
  $items = new AjaxModalidadventa();
  if (method_exists(AjaxModalidadventa::class, $campo)) {
    $items->$campo();
  }
}
