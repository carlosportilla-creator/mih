<?php  
session_start();  
  
class AjaxCargos{   
    /*=============================================  
    /*======== ELI  cargos===============  
    =============================================*/  
    public function ajaxEliminarCargos(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/cargos/".$uno,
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
    /*======== ACT  cargos===============  
    =============================================*/  
    public function ajaxActCargos(){  
  
        $codigo =  $_POST["codigo"];  
        $nombre =  $_POST["nombre"];  
        $id =  $_POST["id"];  
        $estado =  $_POST["estado"];  
        $usuario =  $_SESSION["idusuario"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/cargos/".$id,
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'PUT',
          CURLOPT_POSTFIELDS =>'codigo='. $codigo.'&nombre='. $nombre.'&id='. $id.'&estado='. $estado.'&usuario='. $usuario,
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 
  
 }  
    /*=============================================  
    /*======== OBT  cargos===============  
    =============================================*/  
    public function ajaxObtCargos(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/cargos/".$uno,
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
    /*======== NUEVA  cargos===============  
    =============================================*/  
    public function ajaxNewCargos(){  
  
        $codigo =  $_POST["codigo"];  
        $nombre =  $_POST["nombre"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . '/cargos', 
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS =>'codigo='. $codigo.'&nombre='. $nombre.'&usuario='.$_SESSION["idusuario"],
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
/*======== NEW  cargos=============== */ 
/*=============================================*/
if(isset($_POST["newCargos"])){  
    $cargos = new AjaxCargos();  
    $cargos -> ajaxNewCargos();  
}  
/*=============================================*/
/*======== OBT  cargos=============== */ 
/*=============================================*/
if(isset($_POST["obtCargos"])){  
    $cargos = new AjaxCargos();  
    $cargos -> ajaxObtCargos();  
}  
/*=============================================*/
/*======== ACT  cargos=============== */ 
/*=============================================*/
if(isset($_POST["actCargos"])){  
    $cargos = new AjaxCargos();  
    $cargos -> ajaxActCargos();  
}  
/*=============================================*/
/*======== ELI  cargos=============== */ 
/*=============================================*/
if(isset($_POST["eliminarCargos"])){  
    $cargos = new AjaxCargos();  
    $cargos -> ajaxEliminarCargos();  
}  
