<?php
session_start();
require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";
class AjaxMonedas
{

  use HttpRequestHandlerTrait;

  public function obtmonedas()
  {
    echo $this->makeHttpRequest('GET', "monedas");
  }

  public function obtmonedasselect()
  {
    echo $this->makeHttpRequest('GET', "monedasselect");
  }

  public function obtmonedasdet()
  {
    echo $this->makeHttpRequest('GET', "monedas/" . $_POST["id"]);
  }

  public function nuevomonedas()
  {
    $arreglo = array();
    $arreglo[0][0] = "nombre";
    $arreglo[0][1] = $_POST["nombre"];
    $arreglo[1][0] = "codigo";
    $arreglo[1][1] = $_POST["codigo"];
    $arreglo[2][0] = "usuario";
    $arreglo[2][1] = $_SESSION["idusuario"];
    echo $this->makeHttpRequest('POST', "monedas", $arreglo);
  }

  public function actmonedas()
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
    echo $this->makeHttpRequest('POST', "monedasupdate", $arreglo);
  }

  public function eliminarmonedas()
  {
    echo $this->makeHttpRequest('DELETE', "monedas/" . $_POST["id"]);
  }
}

foreach ($_POST as $campo => $valor) {
  $items = new AjaxMonedas();
  if (method_exists(AjaxMonedas::class, $campo)) {
    $items->$campo();
  }
}
