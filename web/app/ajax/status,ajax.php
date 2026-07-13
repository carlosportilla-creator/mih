<?php
session_start();
require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";
class AjaxStatus{
      use HttpRequestHandlerTrait;
      public function actstatus(){
       
         $arreglo[0][0] = "id";
         $arreglo[0][1] = $_POST["id"];
         $arreglo[1][0] = "tipo";
         $arreglo[1][1] = $_POST["tipo"];
         $arreglo[2][0] = "status";
         $arreglo[2][1] = $_POST["status"];
       //  $arreglo[3][0] = "usuario";
        // $arreglo[3][1] = $_SESSION["idusuario"];
         echo $this->makeHttpRequest('POST', "statusact", $arreglo);
       }
}
foreach ($_POST as $campo => $valor) {
     $items = new AjaxStatus();
     if (method_exists(AjaxStatus::class, $campo)) { $items->$campo(); }
}
