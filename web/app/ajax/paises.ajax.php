<?php
// DEPRECATED: Reemplazado por Arquitectura V2
// DEPRECATED: Reemplazado por ApiClient (V2)

session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxPaises
{

   use HttpRequestHandlerTrait;

   public function obtpaises()
   {

      echo $this->makeHttpRequest('GET', "paises");
   }

   public function obtpaisesselect()
   {

      echo $this->makeHttpRequest('GET', "paisesselect");
   }

   public function obtPaisesdet()
   {


      echo $this->makeHttpRequest('GET', "paisesid/" . $_POST["id"]);
   }

   public function nuevopaises()
   {

      $arreglo = array();
      $arreglo[0][0] = "nombre";
      $arreglo[0][1] = $_POST["nombre"];
      $arreglo[1][0] = "codigo";
      $arreglo[1][1] = $_POST["codigo"];
      $arreglo[2][0] = "usuario";
      $arreglo[2][1] = $_SESSION["idusuario"];


      echo $this->makeHttpRequest('POST', "paises", $arreglo);
   }


   public function actPaises()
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

      echo $this->makeHttpRequest('POST', "paisesupdate", $arreglo);
   }

   public function eliminarpaises()
   {

      echo $this->makeHttpRequest('DELETE', "paises/" . $_POST["id"]);
   }
}

foreach ($_POST as $campo => $valor) {

   $items = new AjaxPaises();
   if (method_exists(AjaxPaises::class, $campo)) {
      $items->$campo();
   }
}
