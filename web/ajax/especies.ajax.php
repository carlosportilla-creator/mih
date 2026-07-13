<?php  
session_start();  
  
class AjaxEspecies{   
    /*=============================================  
    /*======== ELI  especies===============  
    =============================================*/  
    public function ajaxEliminarEspecies(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/especies/".$uno,
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'DELETE',
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 
      }  
    /*=============================================  
    /*======== ACT  especies===============  
    =============================================*/  
    public function ajaxActEspecies(){  
  
        $codigoarancel =  $_POST["codigoarancel"];  
        $descripcion =  $_POST["descripcion"];  
        $descripcioningles =  $_POST["descripcioningles"];  
        $nombrecientifico =  $_POST["nombrecientifico"];  
        $unidadmedida =  $_POST["unidadmedida"];  
        $carozo =  $_POST["carozo"];  
        $tipo =  $_POST["tipo"];  
        $tratamientovino =  $_POST["tratamientovino"];  
        $id =  $_POST["id"];  
        $estado =  $_POST["estado"];  
        $usuario =  $_SESSION["idusuario"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/especies/".$id,
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'PUT',
          CURLOPT_POSTFIELDS =>'codigoarancel='. $codigoarancel.'&descripcion='. $descripcion.'&descripcioningles='. $descripcioningles.'&nombrecientifico='. $nombrecientifico.'&unidadmedida='. $unidadmedida.'&carozo='. $carozo.'&tipo='. $tipo.'&tratamientovino='. $tratamientovino.'&id='. $id.'&estado='. $estado.'&usuario='. $usuario,
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 
  
 }  
    /*=============================================  
    /*======== OBT  especies===============  
    =============================================*/  
    public function ajaxObtEspecies(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/especies/".$uno,
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'GET',          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 
      }  
    /*=============================================  
    /*======== NUEVA  especies===============  
    =============================================*/  
    public function ajaxNewEspecies(){  
  
        $codigoarancel =  $_POST["codigoarancel"];  
        $descripcion =  $_POST["descripcion"];  
        $descripcioningles =  $_POST["descripcioningles"];  
        $nombrecientifico =  $_POST["nombrecientifico"];  
        $unidadmedida =  $_POST["unidadmedida"];  
        $carozo =  $_POST["carozo"];  
        $tipo =  $_POST["tipo"];  
        $tratamientovino =  $_POST["tratamientovino"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . '/especies', 
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS =>'codigoarancel='. $codigoarancel.'&descripcion='. $descripcion.'&descripcioningles='. $descripcioningles.'&nombrecientifico='. $nombrecientifico.'&unidadmedida='. $unidadmedida.'&carozo='. $carozo.'&tipo='. $tipo.'&tratamientovino='. $tratamientovino.'&usuario='.$_SESSION["idusuario"],
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 
  
 }  
 
 
} 
/*=============================================*/
/*======== NEW  especies=============== */ 
/*=============================================*/
if(isset($_POST["newEspecies"])){  
    $especies = new AjaxEspecies();  
    $especies -> ajaxNewEspecies();  
}  
/*=============================================*/
/*======== OBT  especies=============== */ 
/*=============================================*/
if(isset($_POST["obtEspecies"])){  
    $especies = new AjaxEspecies();  
    $especies -> ajaxObtEspecies();  
}  
/*=============================================*/
/*======== ACT  especies=============== */ 
/*=============================================*/
if(isset($_POST["actEspecies"])){  
    $especies = new AjaxEspecies();  
    $especies -> ajaxActEspecies();  
}  
/*=============================================*/
/*======== ELI  especies=============== */ 
/*=============================================*/
if(isset($_POST["eliminarEspecies"])){  
    $especies = new AjaxEspecies();  
    $especies -> ajaxEliminarEspecies();  
}  
