<?php
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxUsuarios
{

  use HttpRequestHandlerTrait;


  public function obtusuarios()
  {
    echo $this->makeHttpRequest('GET', "usuarios");
  }

  public function obtusuariosselect()
  {
    echo $this->makeHttpRequest('GET', "usuariosselect");
  }

  public function obtusuariosdet()
  {
    echo $this->makeHttpRequest('GET', "usuarios/" . $_POST["id"]);
  }

  public function actPass()
  {
    $arreglo = array();
    $arreglo[0][0] = "id";
    $arreglo[0][1] = $_POST["id"];
    $arreglo[1][0] = "pass";
    $arreglo[1][1] = $_POST["pass"];
    $arreglo[2][0] = "usuario";
    $arreglo[2][1] = $_SESSION["idusuario"];
    echo $this->makeHttpRequest('POST', "usuariosactpass", $arreglo);
  }

  public function nuevousuarios()
  {
    $arreglo = array();
    $arreglo[0][0] = "tipo";
    $arreglo[0][1] = $_POST["tipo"];
    $arreglo[1][0] = "rol";
    $arreglo[1][1] = $_POST["rol"];
    $arreglo[2][0] = "correo";
    $arreglo[2][1] = $_POST["usuario"];
    $arreglo[3][0] = "nombre";
    $arreglo[3][1] = $_POST["nombre"];
    $arreglo[4][0] = "usuario";
    $arreglo[4][1] = $_POST["usuario"];
    echo $this->makeHttpRequest('POST', "usuarios", $arreglo);
  }

  public function actusuarios()
  {
    $arreglo[0][0] = "tipo";
    $arreglo[0][1] = $_POST["tipo"];
    $arreglo[1][0] = "rol";
    $arreglo[1][1] = $_POST["rol"];
    $arreglo[2][0] = "correo";
    $arreglo[2][1] = $_POST["correo"];
    $arreglo[3][0] = "nombre";
    $arreglo[3][1] = $_POST["nombre"];
    $arreglo[4][0] = "estado";
    $arreglo[4][1] = $_POST["estado"];
    $arreglo[5][0] = "id";
    $arreglo[5][1] = $_POST["id"];
    $arreglo[6][0] = "usuario";
    $arreglo[6][1] = $_SESSION["idusuario"];
    echo $this->makeHttpRequest('POST', "usuariosupdate", $arreglo);
  }

  public function eliminarusuarios()
  {
    echo $this->makeHttpRequest('DELETE', "usuarios/" . $_POST["id"]);
  }
}

foreach ($_POST as $campo => $valor) {
  $items = new AjaxUsuarios();
  if (method_exists(AjaxUsuarios::class, $campo)) {
    $items->$campo();
  }
}
