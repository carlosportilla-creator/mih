<?php
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

 class AjaxNotasservicios{

     use HttpRequestHandlerTrait;     
     
     public function obtDetalle(){
        
         $arreglo = array();
         $arreglo[0][0] = "indice";
         $arreglo[0][1] = $_POST["indice"];
         $arreglo[1][0] = "usuario";
         $arreglo[1][1] = "1"; //$_SESSION["idusuario"];
         echo $this->makeHttpRequest('POST', "serviciosdetalleot", $arreglo);
          
     }

     public function nuevoNotacobro(){

         $arreglo = array();
         $arreglo[0][0] = "ot";
         $arreglo[0][1] = $_POST["ot"];
         $arreglo[1][0] = "total";
         $arreglo[1][1] = $_POST["total"];
         $arreglo[2][0] = "usuario";
         $arreglo[2][1] = $_SESSION["idusuario"];

         echo $this->makeHttpRequest('POST', "notacobro", $arreglo);
                  
     }

      public function actservicio(){

         $arreglo = array();
         $arreglo[0][0] = "id";
         $arreglo[0][1] = $_POST["id"];
         $arreglo[1][0] = "nota";
         $arreglo[1][1] = $_POST["nota"];
         $arreglo[2][0] = "usuario";
         $arreglo[2][1] = $_SESSION["idusuario"];

         echo $this->makeHttpRequest('POST', "actservicionota", $arreglo);
                  
     }

     

 }

foreach ($_POST as $campo => $valor) {

  $items = new AjaxNotasservicios();
  if (method_exists(AjaxNotasservicios::class, $campo)) {
    $items->$campo();
  }
}
