
<?php
session_start();

//require_once "../Controllers/guzzlecontroladorajax.php";
//require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxPuertos
{
 
 // use HttpRequestHandlerTrait;

  public function obtpuertos()
  {
    echo $this->makeHttpRequest('GET', "puertos");
  }

  public function obtpuertos()
  {  echo "llego puertos chile";
    echo $this->makeHttpRequest('GET', "puertoschile");
  }

  public function obtpuertosselect()
  {
    echo $this->makeHttpRequest('GET', "puertosselect");
  }

  public function puertoschile()
  { 
    echo $this->makeHttpRequest('GET', "puertoschile");
  }

  public function obtpuertosdet()
  {
    echo $this->makeHttpRequest('GET', "puertos/" . $_POST["id"]);
  }

  public function nuevopuertos()
  {
    $arreglo = array();
    $arreglo[0][0] = "pais";
    $arreglo[0][1] = $_POST["pais"];
    $arreglo[1][0] = "nombre";
    $arreglo[1][1] = $_POST["nombre"];
    $arreglo[2][0] = "codigo";
    $arreglo[2][1] = $_POST["codigo"];
    $arreglo[3][0] = "usuario";
    $arreglo[3][1] = $_SESSION["idusuario"];
    echo $this->makeHttpRequest('POST', "puertos", $arreglo);
  }

  public function actpuertos()
  {
    $arreglo[0][0] = "pais";
    $arreglo[0][1] = $_POST["pais"];
    $arreglo[1][0] = "nombre";
    $arreglo[1][1] = $_POST["nombre"];
    $arreglo[2][0] = "codigo";
    $arreglo[2][1] = $_POST["codigo"];
    $arreglo[3][0] = "estado";
    $arreglo[3][1] = $_POST["estado"];
    $arreglo[4][0] = "id";
    $arreglo[4][1] = $_POST["id"];
    $arreglo[5][0] = "usuario";
    $arreglo[5][1] = $_SESSION["idusuario"];
    echo $this->makeHttpRequest('POST', "puertosupdate", $arreglo);
  }

  public function eliminarpuertos()
  {
    echo $this->makeHttpRequest('DELETE', "puertos/" . $_POST["id"]);
  }
}

foreach ($_POST as $campo => $valor) {
  $items = new AjaxPuertos();
  if (method_exists(AjaxPuertos::class, $campo)) {
    $items->$campo();
  }
}
