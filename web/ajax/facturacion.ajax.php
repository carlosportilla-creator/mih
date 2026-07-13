<?php  
session_start();  
  
class AjaxFacturacion{   
    /*=============================================  
    /*======== ELI  facturacion===============  
    =============================================*/  
    public function ajaxEliminarFacturacion(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/facturacion/".$uno,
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
    /*======== ACT  facturacion===============  
    =============================================*/  
    public function ajaxActFacturacion(){  
  
        $ot =  $_POST["ot"];  
        $cliente =  $_POST["cliente"];  
        $agente =  $_POST["agente"];  
        $id =  $_POST["id"];  
        $usuario =  $_SESSION["idusuario"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/facturacion/".$id,
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'PUT',
          CURLOPT_POSTFIELDS =>'ot='. $ot.'&cliente='. $cliente.'&agente='. $agente.'&id='. $id.'&usuario='. $usuario,
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 
  
 }  
    /*=============================================  
    /*======== OBT  facturacion===============  
    =============================================*/  
    public function ajaxObtFacturacion(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/facturacion/".$uno,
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
    /*======== NUEVA  facturacion===============  
    =============================================*/  
    public function ajaxNewFacturacion(){  
  
        $ot =  $_POST["ot"];  
        $cliente =  $_POST["cliente"];  
        $agente =  $_POST["agente"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . '/facturacion', 
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS =>'ot='. $ot.'&cliente='. $cliente.'&agente='. $agente.'&usuario='.$_SESSION["idusuario"],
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
/*======== NEW  facturacion=============== */ 
/*=============================================*/
if(isset($_POST["newFacturacion"])){  
    $facturacion = new AjaxFacturacion();  
    $facturacion -> ajaxNewFacturacion();  
}  
/*=============================================*/
/*======== OBT  facturacion=============== */ 
/*=============================================*/
if(isset($_POST["obtFacturacion"])){  
    $facturacion = new AjaxFacturacion();  
    $facturacion -> ajaxObtFacturacion();  
}  
/*=============================================*/
/*======== ACT  facturacion=============== */ 
/*=============================================*/
if(isset($_POST["actFacturacion"])){  
    $facturacion = new AjaxFacturacion();  
    $facturacion -> ajaxActFacturacion();  
}  
/*=============================================*/
/*======== ELI  facturacion=============== */ 
/*=============================================*/
if(isset($_POST["eliminarFacturacion"])){  
    $facturacion = new AjaxFacturacion();  
    $facturacion -> ajaxEliminarFacturacion();  
}  
