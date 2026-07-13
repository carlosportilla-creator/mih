<?php  
session_start();  
  
class AjaxFpgravamenes{   
    /*=============================================  
    /*======== ELI  fpgravamenes===============  
    =============================================*/  
    public function ajaxEliminarFpgravamenes(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/fpgravamenes/".$uno,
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
    /*======== ACT  fpgravamenes===============  
    =============================================*/  
    public function ajaxActFpgravamenes(){  
  
        $codigo =  $_POST["codigo"];  
        $tipo =  $_POST["tipo"];  
        $sigla =  $_POST["sigla"];  
        $id =  $_POST["id"];  
        $usuario =  $_SESSION["idusuario"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/fpgravamenes/".$id,
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'PUT',
          CURLOPT_POSTFIELDS =>'codigo='. $codigo.'&tipo='. $tipo.'&sigla='. $sigla.'&id='. $id.'&usuario='. $usuario,
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 
  
 }  
    /*=============================================  
    /*======== OBT  fpgravamenes===============  
    =============================================*/  
    public function ajaxObtFpgravamenes(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/fpgravamenes/".$uno,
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
    /*======== NUEVA  fpgravamenes===============  
    =============================================*/  
    public function ajaxNewFpgravamenes(){  
  
        $codigo =  $_POST["codigo"];  
        $tipo =  $_POST["tipo"];  
        $sigla =  $_POST["sigla"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . '/fpgravamenes', 
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS =>'codigo='. $codigo.'&tipo='. $tipo.'&sigla='. $sigla.'&usuario='.$_SESSION["idusuario"],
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
/*======== NEW  fpgravamenes=============== */ 
/*=============================================*/
if(isset($_POST["newFpgravamenes"])){  
    $fpgravamenes = new AjaxFpgravamenes();  
    $fpgravamenes -> ajaxNewFpgravamenes();  
}  
/*=============================================*/
/*======== OBT  fpgravamenes=============== */ 
/*=============================================*/
if(isset($_POST["obtFpgravamenes"])){  
    $fpgravamenes = new AjaxFpgravamenes();  
    $fpgravamenes -> ajaxObtFpgravamenes();  
}  
/*=============================================*/
/*======== ACT  fpgravamenes=============== */ 
/*=============================================*/
if(isset($_POST["actFpgravamenes"])){  
    $fpgravamenes = new AjaxFpgravamenes();  
    $fpgravamenes -> ajaxActFpgravamenes();  
}  
/*=============================================*/
/*======== ELI  fpgravamenes=============== */ 
/*=============================================*/
if(isset($_POST["eliminarFpgravamenes"])){  
    $fpgravamenes = new AjaxFpgravamenes();  
    $fpgravamenes -> ajaxEliminarFpgravamenes();  
}  
