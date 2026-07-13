<?php  
session_start();  
  
class AjaxCountries{   
    /*=============================================  
    /*======== ELI  countries===============  
    =============================================*/  
    public function ajaxEliminarCountries(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/countries/".$uno,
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
    /*======== ACT  countries===============  
    =============================================*/  
    public function ajaxActCountries(){  
  
        $nombre  =  $_POST["nombre"];  
        $codigo  =  $_POST["codigo"];  
        $id      =  $_POST["id"];  
        $usuario =  $_SESSION["idusuario"];  
        $estado  =  $_POST["estado"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/countries/".$id,
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'PUT',
          CURLOPT_POSTFIELDS =>'nombre='. $nombre.'&codigo='. $codigo.'&id='. $id.'&usuario='. $usuario .'&estado='. $estado,
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 
  
 }  
    /*=============================================  
    /*======== OBT  countries===============  
    =============================================*/  
    public function ajaxObtCountries(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/countries/".$uno,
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
    /*======== NUEVA  countries===============  
    =============================================*/  
    public function ajaxNewCountries(){  
  
        $nombre =  $_POST["nombre"];  
        $codigo =  $_POST["codigo"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . '/countries', 
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS =>'nombre='. $nombre.'&codigo='. $codigo.'&usuario='.$_SESSION["idusuario"],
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
/*======== NEW  countries=============== */ 
/*=============================================*/
if(isset($_POST["newCountries"])){  
    $countries = new AjaxCountries();  
    $countries -> ajaxNewCountries();  
}  
/*=============================================*/
/*======== OBT  countries=============== */ 
/*=============================================*/
if(isset($_POST["obtCountries"])){  
    $countries = new AjaxCountries();  
    $countries -> ajaxObtCountries();  
}  
/*=============================================*/
/*======== ACT  countries=============== */ 
/*=============================================*/
if(isset($_POST["actCountries"])){  
    $countries = new AjaxCountries();  
    $countries -> ajaxActCountries();  
}  
/*=============================================*/
/*======== ELI  countries=============== */ 
/*=============================================*/
if(isset($_POST["eliminarCountries"])){  
    $countries = new AjaxCountries();  
    $countries -> ajaxEliminarCountries();  
}  
