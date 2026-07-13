<?php
// DEPRECATED: Reemplazado por Arquitectura V2
session_start();  
  
class AjaxTipodocumentopago{   
    /*=============================================  
    /*======== ELI  tipodocumentopago===============  
    =============================================*/  
    public function ajaxEliminarTipodocumentopago(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/tipodocumentopago/".$uno,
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
    /*======== ACT  tipodocumentopago===============  
    =============================================*/  
    public function ajaxActTipodocumentopago(){  
  
        $codigo =  $_POST["codigo"];  
        $tipo =  $_POST["tipo"];  
        $id =  $_POST["id"];  
        $usuario =  $_SESSION["idusuario"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/tipodocumentopago/".$id,
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'PUT',
          CURLOPT_POSTFIELDS =>'codigo='. $codigo.'&tipo='. $tipo.'&id='. $id.'&usuario='. $usuario,
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 
  
 }  
    /*=============================================  
    /*======== OBT  tipodocumentopago===============  
    =============================================*/  
    public function ajaxObtTipodocumentopago(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/tipodocumentopago/".$uno,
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
      
      // Adaptador V2 -> V1
      $json = json_decode($response, true);
      if(isset($json['detalle'])) {
          echo json_encode($json['detalle']);
      } else {
          echo $response;
      }
      }  
    /*=============================================  
    /*======== NUEVA  tipodocumentopago===============  
    =============================================*/  
    public function ajaxNewTipodocumentopago(){  
  
        $codigo =  $_POST["codigo"];  
        $tipo =  $_POST["tipo"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . '/tipodocumentopago', 
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS =>'codigo='. $codigo.'&tipo='. $tipo.'&usuario='.$_SESSION["idusuario"],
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
/*======== NEW  tipodocumentopago=============== */ 
/*=============================================*/
if(isset($_POST["newTipodocumentopago"])){  
    $tipodocumentopago = new AjaxTipodocumentopago();  
    $tipodocumentopago -> ajaxNewTipodocumentopago();  
}  
/*=============================================*/
/*======== OBT  tipodocumentopago=============== */ 
/*=============================================*/
if(isset($_POST["obtTipodocumentopago"])){  
    $tipodocumentopago = new AjaxTipodocumentopago();  
    $tipodocumentopago -> ajaxObtTipodocumentopago();  
}  
/*=============================================*/
/*======== ACT  tipodocumentopago=============== */ 
/*=============================================*/
if(isset($_POST["actTipodocumentopago"])){  
    $tipodocumentopago = new AjaxTipodocumentopago();  
    $tipodocumentopago -> ajaxActTipodocumentopago();  
}  
/*=============================================*/
/*======== ELI  tipodocumentopago=============== */ 
/*=============================================*/
if(isset($_POST["eliminarTipodocumentopago"])){  
    $tipodocumentopago = new AjaxTipodocumentopago();  
    $tipodocumentopago -> ajaxEliminarTipodocumentopago();  
}  
