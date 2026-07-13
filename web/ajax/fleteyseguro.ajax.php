<?php  
session_start();  
  
class AjaxFleteyseguro{   
    /*=============================================  
    /*======== ELI  fleteyseguro===============  
    =============================================*/  
    public function ajaxEliminarFleteyseguro(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/fleteyseguro/".$uno,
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
    /*======== ACT  fleteyseguro===============  
    =============================================*/  
    public function ajaxActFleteyseguro(){  
  
        $codigo =  $_POST["codigo"];  
        $tipo =  $_POST["tipo"];  
        $id =  $_POST["id"];  
        $usuario =  $_SESSION["idusuario"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/fleteyseguro/".$id,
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
    /*======== OBT  fleteyseguro===============  
    =============================================*/  
    public function ajaxObtFleteyseguro(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/fleteyseguro/".$uno,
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
    /*======== NUEVA  fleteyseguro===============  
    =============================================*/  
    public function ajaxNewFleteyseguro(){  
  
        $codigo =  $_POST["codigo"];  
        $tipo =  $_POST["tipo"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . '/fleteyseguro', 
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
/*======== NEW  fleteyseguro=============== */ 
/*=============================================*/
if(isset($_POST["newFleteyseguro"])){  
    $fleteyseguro = new AjaxFleteyseguro();  
    $fleteyseguro -> ajaxNewFleteyseguro();  
}  
/*=============================================*/
/*======== OBT  fleteyseguro=============== */ 
/*=============================================*/
if(isset($_POST["obtFleteyseguro"])){  
    $fleteyseguro = new AjaxFleteyseguro();  
    $fleteyseguro -> ajaxObtFleteyseguro();  
}  
/*=============================================*/
/*======== ACT  fleteyseguro=============== */ 
/*=============================================*/
if(isset($_POST["actFleteyseguro"])){  
    $fleteyseguro = new AjaxFleteyseguro();  
    $fleteyseguro -> ajaxActFleteyseguro();  
}  
/*=============================================*/
/*======== ELI  fleteyseguro=============== */ 
/*=============================================*/
if(isset($_POST["eliminarFleteyseguro"])){  
    $fleteyseguro = new AjaxFleteyseguro();  
    $fleteyseguro -> ajaxEliminarFleteyseguro();  
}  
