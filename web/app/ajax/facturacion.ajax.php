<?php

 session_start(); 
 require_once "../Controllers/guzzlecontroladorajax.php";
 require_once "../Traits/HttpRequestHandlerTrait.php";
 class AjaxFacturas{

  use HttpRequestHandlerTrait;
   
   public function nuevoitemfactura(){
     
        $arreglo[0][0]="item";
        $arreglo[0][1]=$_POST["item"];
        $arreglo[1][0]="cliente";
        $arreglo[1][1]=$_POST["cliente"];
        $arreglo[2][0]="ot";
        $arreglo[2][1]=$_POST["ot"];
        $arreglo[3][0]="dus";
        $arreglo[3][1]=$_POST["dus"];
        $arreglo[4][0] = "usuario";
        $arreglo[4][1] = $_SESSION["idusuario"];

        echo $this->makeHttpRequest('POST', "nuevoitemfactura", $arreglo);

   }

   public function obtitemfactura(){

    
    /* 
     $arreglo[0][0]="item";
     $arreglo[0][1]=$_POST["item"];
     $arreglo[1][0]="cliente";
     $arreglo[1][1]=$_POST["cliente"];
     $arreglo[2][0]="ot";
     $arreglo[2][1]=$_POST["ot"];
     $arreglo[3][0]="dus";
     $arreglo[3][1]=$_POST["dus"];
     */
     $arreglo[0][0] = "usuario";
     $arreglo[0][1] = $_SESSION["idusuario"];

     echo $this->makeHttpRequest('POST', "obtitemfactura", $arreglo);

    }



   public function detalleFactura(){

        $arreglo[0][0]="ot";
        $arreglo[0][1]=$_POST["ot"];
        $arreglo[1][0]="dus";
        $arreglo[1][1]=$_POST["dus"];
        $arreglo[2][0]="cliente";
        $arreglo[2][1]=$_POST["cliente"];
        $arreglo[3][0]="item";
        $arreglo[3][1]=$_POST["item"];
        $arreglo[4][0] = "usuario";
        $arreglo[4][1] = $_SESSION["idusuario"];

        echo $this->makeHttpRequest('POST', "nuevodetalle", $arreglo);

   }

 }
   

foreach ($_POST as $campo => $valor){

  $items = new AjaxFacturas();
  if(method_exists(AjaxFacturas::class, $campo)){ $items -> $campo(); }

}
