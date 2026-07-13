<?php
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxInstituciones
{

   use HttpRequestHandlerTrait;

   public function obtinstituciones()
   {

      echo $this->makeHttpRequest('GET', "instituciones");
   }

   public function obtinstitucion()
   {

      echo $this->makeHttpRequest('GET', "instituciones/" . $_POST["id"]);
   }

   public function obtinstitucionesselect()
   {

      echo $this->makeHttpRequest('GET', "institucionesselect");
   }

   public function nuevoinstituciones()
   {

      $arreglo = array();
      $arreglo[0][0] = "nombre";
      $arreglo[0][1] = $_POST["nombre"];
      $arreglo[1][0] = "url";
      $arreglo[1][1] = $_POST["url"];
      $arreglo[2][0] = "institucion";
      $arreglo[2][1] = $_POST["institucion"];
      $arreglo[3][0] = "usuario";
      $arreglo[3][1] = $_SESSION["idusuario"];


      echo $this->makeHttpRequest('POST', "instituciones", $arreglo);
   }


   public function actInstitucion()
   {

      $arreglo[0][0] = "nombre";
      $arreglo[0][1] = $_POST["nombre"];
      $arreglo[1][0] = "url";
      $arreglo[1][1] = $_POST["url"];
      $arreglo[2][0] = "institucion";
      $arreglo[2][1] = $_POST["institucion"];
      $arreglo[3][0] = "estado";
      $arreglo[3][1] = $_POST["estado"];
      $arreglo[4][0] = "id";
      $arreglo[4][1] = $_POST["id"];
      $arreglo[5][0] = "usuario";
      $arreglo[5][1] = $_SESSION["idusuario"];

      echo $this->makeHttpRequest('POST', "institucionesupdate", $arreglo);
   }

   public function eliminarinstituciones()
   {

      echo $this->makeHttpRequest('DELETE', "instituciones/" . $_POST["id"]);
   }
}

foreach ($_POST as $campo => $valor) {

   $items = new AjaxInstituciones();
   if (method_exists(AjaxInstituciones::class, $campo)) {
      $items->$campo();
   }
}
