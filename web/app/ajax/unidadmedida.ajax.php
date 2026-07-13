<?php
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxUnidadmedida
{

   use HttpRequestHandlerTrait;

   public function obtunidadmedida()
   {

      echo $this->makeHttpRequest('GET', "unidadmedida");
   }

   public function obtunidadmedidaselect()
   {

      echo $this->makeHttpRequest('GET', "unidadmedidaselect");
   }

   public function obtUnidadmedidadet()
   {


      echo $this->makeHttpRequest('GET', "unidadmedida/" . $_POST["id"]);
   }

   public function nuevounidadmedida()
   {

      $arreglo = array();
      $arreglo[0][0] = "nombre";
      $arreglo[0][1] = $_POST["nombre"];
      $arreglo[1][0] = "codigo";
      $arreglo[1][1] = $_POST["codigo"];
      $arreglo[2][0] = "descripcion";
      $arreglo[2][1] = $_POST["descripcion"];
      $arreglo[3][0] = "usuario";
      $arreglo[3][1] = $_SESSION["idusuario"];


      echo $this->makeHttpRequest('POST', "unidadmedida", $arreglo);
   }


   public function actUnidadmedida()
   {

      $arreglo[0][0] = "nombre";
      $arreglo[0][1] = $_POST["nombre"];
      $arreglo[1][0] = "codigo";
      $arreglo[1][1] = $_POST["codigo"];
      $arreglo[2][0] = "descripcion";
      $arreglo[2][1] = $_POST["descripcion"];
      $arreglo[3][0] = "estado";
      $arreglo[3][1] = $_POST["estado"];
      $arreglo[4][0] = "id";
      $arreglo[4][1] = $_POST["id"];
      $arreglo[5][0] = "usuario";
      $arreglo[5][1] = $_SESSION["idusuario"];

      echo $this->makeHttpRequest('POST', "unidadmedidaupdate", $arreglo);
   }

   public function eliminarunidadmedida()
   {

      echo $this->makeHttpRequest('DELETE', "unidadmedida/" . $_POST["id"]);
   }
}

foreach ($_POST as $campo => $valor) {

   $items = new AjaxUnidadmedida();
   if (method_exists(AjaxUnidadmedida::class, $campo)) {
      $items->$campo();
   }
}
