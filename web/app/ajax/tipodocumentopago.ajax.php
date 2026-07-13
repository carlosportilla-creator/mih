<?php
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxTipodocumentopago
{

  use HttpRequestHandlerTrait;

  public function obttipodocumentopago()
  {
    echo $this->makeHttpRequest('GET', "tipodocumentopago");
  }

  public function obttipodocumentopagoselect()
  {
    echo $this->makeHttpRequest('GET', "tipodocumentopagoselect");
  }

  public function obttipodocumentopagodet()
  {
    echo $this->makeHttpRequest('GET', "tipodocumentopago/" . $_POST["id"]);
  }

  public function nuevotipodocumentopago()
  {
    $arreglo = array();
    $arreglo[0][0] = "tipo";
    $arreglo[0][1] = $_POST["tipo"];
    $arreglo[1][0] = "codigo";
    $arreglo[1][1] = $_POST["codigo"];
    $arreglo[2][0] = "usuario";
    $arreglo[2][1] = $_SESSION["idusuario"];
    echo $this->makeHttpRequest('POST', "tipodocumentopago", $arreglo);
  }

  public function acttipodocumentopago()
  {
    $arreglo[0][0] = "tipo";
    $arreglo[0][1] = $_POST["tipo"];
    $arreglo[1][0] = "codigo";
    $arreglo[1][1] = $_POST["codigo"];
    $arreglo[2][0] = "estado";
    $arreglo[2][1] = $_POST["estado"];
    $arreglo[3][0] = "id";
    $arreglo[3][1] = $_POST["id"];
    $arreglo[4][0] = "usuario";
    $arreglo[4][1] = $_SESSION["idusuario"];
    echo $this->makeHttpRequest('POST', "tipodocumentopagoupdate", $arreglo);
  }

  public function eliminartipodocumentopago()
  {
    echo $this->makeHttpRequest('DELETE', "tipodocumentopago/" . $_POST["id"]);
  }
}

foreach ($_POST as $campo => $valor) {
  $items = new AjaxTipodocumentopago();
  if (method_exists(AjaxTipodocumentopago::class, $campo)) {
    $items->$campo();
  }
}
