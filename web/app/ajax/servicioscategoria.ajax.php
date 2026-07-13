<?php
session_start();
require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";
class AjaxServicioscategoria
{

   use HttpRequestHandlerTrait;

   public function obtservicioscategoria()
   {
      echo $this->makeHttpRequest('GET', "servicioscategoria");
   }
   public function obtservicioscategoriaselect()
   {
      echo $this->makeHttpRequest('GET', "servicioscategoriaselect");
   }

   public function obtservicioscategoriadet()
   {
      echo $this->makeHttpRequest('GET', "servicioscategoria/" . $_POST["id"]);
   }

   public function nuevoservicioscategoria()
   {
      $arreglo = array();
      $arreglo[0][0] = "nombre";
      $arreglo[0][1] = $_POST["nombre"];
      $arreglo[1][0] = "usuario";
      $arreglo[1][1] = $_SESSION["idusuario"];
      echo $this->makeHttpRequest('POST', "servicioscategoria", $arreglo);
   }

   public function actservicioscategoria()
   {
      $arreglo[0][0] = "nombre";
      $arreglo[0][1] = $_POST["nombre"];
      $arreglo[1][0] = "estado";
      $arreglo[1][1] = $_POST["estado"];
      $arreglo[2][0] = "id";
      $arreglo[2][1] = $_POST["id"];
      $arreglo[3][0] = "usuario";
      $arreglo[3][1] = $_SESSION["idusuario"];
      echo $this->makeHttpRequest('POST', "servicioscategoriaupdate", $arreglo);
   }

   public function eliminarservicioscategoria()
   {
      echo $this->makeHttpRequest('DELETE', "servicioscategoria/" . $_POST["id"]);
   }
}

foreach ($_POST as $campo => $valor) {
   $items = new AjaxServicioscategoria();
   if (method_exists(AjaxServicioscategoria::class, $campo)) {
      $items->$campo();
   }
}
