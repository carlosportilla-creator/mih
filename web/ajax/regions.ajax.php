<?php  
session_start();  
  
class AjaxRegions{   
    /*=============================================  
    /*======== ELI  regions===============  
    =============================================*/  
    public function ajaxEliminarRegions(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/regions/".$uno,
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
    /*======== ACT  regions===============  
    =============================================*/  
    public function ajaxActRegions(){  
  
        $nombre =  $_POST["nombre"];  
        $codigo =  $_POST["codigo"];  
        $pais =  $_POST["pais"];  
        $id =  $_POST["id"];  
        $usuario =  $_SESSION["idusuario"];  
        $estado =  $_POST["estado"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/regions/".$id,
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'PUT',
          CURLOPT_POSTFIELDS =>'nombre='. $nombre.'&codigo='. $codigo.'&pais='. $pais.'&id='. $id.'&usuario='. $usuario.'&estado='. $estado,
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 
  
 }  
    /*=============================================  
    /*======== OBT  regions===============  
    =============================================*/  
    public function ajaxObtRegions(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/regions/".$uno,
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
    /*======== NUEVA  regions===============  
    =============================================*/  
    public function ajaxNewRegions(){  
  
        $nombre =  $_POST["nombre"];  
        $codigo =  $_POST["codigo"];  
        $pais =  $_POST["pais"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . '/regions', 
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS =>'nombre='. $nombre.'&codigo='. $codigo.'&pais='. $pais.'&usuario='.$_SESSION["idusuario"],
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
/*======== NEW  regions=============== */ 
/*=============================================*/
if(isset($_POST["newRegions"])){  
    $regions = new AjaxRegions();  
    $regions -> ajaxNewRegions();  
}  
/*=============================================*/
/*======== OBT  regions=============== */ 
/*=============================================*/
if(isset($_POST["obtRegions"])){  
    $regions = new AjaxRegions();  
    $regions -> ajaxObtRegions();  
}  
/*=============================================*/
/*======== ACT  regions=============== */ 
/*=============================================*/
if(isset($_POST["actRegions"])){  
    $regions = new AjaxRegions();  
    $regions -> ajaxActRegions();  
}  
/*=============================================*/
/*======== ELI  regions=============== */ 
/*=============================================*/
if(isset($_POST["eliminarRegions"])){  
    $regions = new AjaxRegions();  
    $regions -> ajaxEliminarRegions();  
}  
