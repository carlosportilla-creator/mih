<?php
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxNaves
{

  use HttpRequestHandlerTrait;

  public function obtnaves()
  {

    echo $this->makeHttpRequest('GET', "naves");
  }

  public function obtnavesselect()
  {


    echo $this->makeHttpRequest('GET', "navesselect");
  }

  public function obtnave()
  {

    echo $this->makeHttpRequest('GET', "naves/" . $_POST["id"]);
  }

  public function obtNavesVia()
  {
    $aux = intval($_POST["id"]);
    $aux = strval($aux);
    echo $this->makeHttpRequest('GET', "navesvia/" . $aux);
  }

  public function nuevonaves()
  {
    $arreglo = array();
    $arreglo[0][0] = "nombre";
    $arreglo[0][1] = $_POST["nombre"];
    $arreglo[1][0] = "codigo";
    $arreglo[1][1] = $_POST["codigo"];
    $arreglo[2][0] = "tipo";
    $arreglo[2][1] = $_POST["tipo"];
    $arreglo[3][0] = "usuario";
    $arreglo[3][1] = $_SESSION["idusuario"];
    echo $this->makeHttpRequest('POST', "naves", $arreglo);
  }

  public function actnaves()
  {
    $arreglo[0][0] = "nombre";
    $arreglo[0][1] = $_POST["nombre"];
    $arreglo[1][0] = "codigo";
    $arreglo[1][1] = $_POST["codigo"];
    $arreglo[2][0] = "tipo";
    $arreglo[2][1] = $_POST["tipo"];
    $arreglo[3][0] = "estado";
    $arreglo[3][1] = $_POST["estado"];
    $arreglo[4][0] = "id";
    $arreglo[4][1] = $_POST["id"];
    $arreglo[5][0] = "usuario";
    $arreglo[5][1] = $_SESSION["idusuario"];
    echo $this->makeHttpRequest('POST', "navesupdate", $arreglo);
  }

  public function eliminarnaves()
  {

    echo $this->makeHttpRequest('DELETE', "naves/" . $_POST["id"]);
  }
}

foreach ($_POST as $campo => $valor) {

  $items = new AjaxNaves();
  if (method_exists(AjaxNaves::class, $campo)) {
    $items->$campo();
  }
}
