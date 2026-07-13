<?php
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxTipoespecie
{
 
  use HttpRequestHandlerTrait;

  public function obttipoespecieselect()
  {
    echo $this->makeHttpRequest('GET', "tipoespecies");
  }

  public function obttipoespecie()
  {
    echo $this->makeHttpRequest('GET', "tipoespecie");
  }


  public function obttipoespeciedet()
  {
    echo $this->makeHttpRequest('GET', "tipoespecie/" . $_POST["id"]);
  }

  public function nuevotipoespecie()
  {
    $arreglo = array();
    $arreglo[0][0] = "nombre";
    $arreglo[0][1] = $_POST["nombre"];
    $arreglo[1][0] = "usuario";
    $arreglo[1][1] = $_SESSION["idusuario"];
    echo $this->makeHttpRequest('POST', "tipoespecie", $arreglo);
  }

  public function acttipoespecie()
  {
    $arreglo[0][0] = "nombre";
    $arreglo[0][1] = $_POST["nombre"];
    $arreglo[1][0] = "estado";
    $arreglo[1][1] = $_POST["estado"];
    $arreglo[2][0] = "id";
    $arreglo[2][1] = $_POST["id"];
    $arreglo[3][0] = "usuario";
    $arreglo[3][1] = $_SESSION["idusuario"];
    echo $this->makeHttpRequest('POST', "tipoespecieupdate", $arreglo);
  }

  public function eliminartipoespecie()
  {
    echo $this->makeHttpRequest('DELETE', "tipoespecie/" . $_POST["id"]);
  }
}

foreach ($_POST as $campo => $valor) {
  $items = new AjaxTipoespecie();
  if (method_exists(AjaxTipoespecie::class, $campo)) {
    $items->$campo();
  }
}
