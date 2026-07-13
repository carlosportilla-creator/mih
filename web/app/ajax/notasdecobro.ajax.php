<?php
session_start(); 
require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";
class AjaxNotasdecobro{
 
       use HttpRequestHandlerTrait;
     
       public function obtnotasdecobro(){
       
              $arreglo[0][0] = "usuario";
              $arreglo[0][1] = "1";
              echo $this->makeHttpRequest('POST', "obtnotacobro", $arreglo);
               
        }

        public function eliminarnota(){ echo $this->makeHttpRequest('DELETE', "notasdecobro/" . $_POST["id"]); }
    
 }

  foreach ($_POST as $campo => $valor){

   $items = new AjaxNotasdecobro();
   if(method_exists(AjaxNotasdecobro::class, $campo)){ $items -> $campo(); }
 }