<?php  
session_start();  
  
class AjaxNaves{   
    /*=============================================  
    /*======== ELI  naves===============  
    =============================================*/  
    public function ajaxEliminarNaves(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/naves/".$uno,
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
    /*======== ACT  naves===============  
    =============================================*/  
    public function ajaxActNaves(){  
  
        $codigo =  $_POST["codigo"];  
        $nombre =  $_POST["nombre"];  
        $tipo =  $_POST["tipo"];  
        $id =  $_POST["id"];  
        $estado =  $_POST["estado"];  
        $usuario =  $_SESSION["idusuario"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/naves/".$id,
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'PUT',
          CURLOPT_POSTFIELDS =>'codigo='. $codigo.'&nombre='. $nombre.'&tipo='. $tipo.'&id='. $id.'&estado='. $estado.'&usuario='. $usuario,
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 
  
 }  
    /*=============================================  
    /*======== OBT  naves===============  
    =============================================*/  
    public function ajaxObtNaves(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/naves/".$uno,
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
    /*======== NUEVA  naves===============  
    =============================================*/  
    public function ajaxNewNaves(){  
  
        $codigo =  $_POST["codigo"];  
        $nombre =  $_POST["nombre"];  
        $tipo =  $_POST["tipo"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . '/naves', 
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS =>'codigo='. $codigo.'&nombre='. $nombre.'&tipo='. $tipo.'&usuario='.$_SESSION["idusuario"],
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
/*======== NEW  naves=============== */ 
/*=============================================*/
if(isset($_POST["newNaves"])){  
    $naves = new AjaxNaves();  
    $naves -> ajaxNewNaves();  
}  
/*=============================================*/
/*======== OBT  naves=============== */ 
/*=============================================*/
if(isset($_POST["obtNaves"])){  
    $naves = new AjaxNaves();  
    $naves -> ajaxObtNaves();  
}  
/*=============================================*/
/*======== ACT  naves=============== */ 
/*=============================================*/
if(isset($_POST["actNaves"])){  
    $naves = new AjaxNaves();  
    $naves -> ajaxActNaves();  
}  
/*=============================================*/
/*======== ELI  naves=============== */ 
/*=============================================*/
if(isset($_POST["eliminarNaves"])){  
    $naves = new AjaxNaves();  
    $naves -> ajaxEliminarNaves();  
}  
