<?php
session_start();
require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxPanelservicios
{
  
    use HttpRequestHandlerTrait;

    public function obtpanelservicios(){
      
          echo $this->makeHttpRequest('GET', "obtpanel");

    }

     public function obtsolicitudesservicio(){
                 
                 $arreglo = array();
                 $arreglo[0][0] = "ot";
                 $arreglo[0][1] = $_POST["ot"];
                 $arreglo[1][0] = "cliente";
                 $arreglo[1][1] = $_POST["cliente"];
                 $arreglo[2][0] = "usuario";
                 $arreglo[2][1] = $_SESSION["idusuario"];
                
                echo $this->makeHttpRequest('POST', "soliserv", $arreglo);
     }
}

foreach ($_POST as $campo => $valor) {

    $items = new AjaxPanelservicios();
    if (method_exists(AjaxPanelservicios::class, $campo)) {
        $items->$campo();
    }
}
