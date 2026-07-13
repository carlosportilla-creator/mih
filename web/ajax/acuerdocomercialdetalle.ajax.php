<?php  
session_start();  
  
class AjaxAcuerdocomercialdetalle{   
    /*=============================================  
    /*======== ELI  acuerdocomercialdetalle===============  
    =============================================*/  
    public function ajaxEliminarAcuerdocomercialdetalle(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/acuerdocomercialdetalle/".$uno,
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
    /*======== ACT  acuerdocomercialdetalle===============  
    =============================================*/  
    public function ajaxActAcuerdocomercialdetalle(){  
  
        $nombre =  $_POST["nombre"];  
        $descripcion =  $_POST["descripcion"];  
        $acuerdocomercial =  $_POST["acuerdocomercial"];  
        $id =  $_POST["id"];  
        $usuario =  $_SESSION["idusuario"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/acuerdocomercialdetalle/".$id,
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'PUT',
          CURLOPT_POSTFIELDS =>'nombre='. $nombre.'&descripcion='. $descripcion.'&acuerdocomercial='. $acuerdocomercial.'&id='. $id.'&usuario='. $usuario,
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 
  
 }  
    /*=============================================  
    /*======== OBT  acuerdocomercialdetalle===============  
    =============================================*/  
    public function ajaxObtAcuerdocomercialdetalle(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/acuerdocomercialdetalle/".$uno,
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
    /*======== NUEVA  acuerdocomercialdetalle===============  
    =============================================*/  
    public function ajaxNewAcuerdocomercialdetalle(){  
  
        $nombre =  $_POST["nombre"];  
        $descripcion =  $_POST["descripcion"];  
        $acuerdocomercial =  $_POST["acuerdocomercial"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . '/acuerdocomercialdetalle', 
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS =>'nombre='. $nombre.'&descripcion='. $descripcion.'&acuerdocomercial='. $acuerdocomercial.'&usuario='.$_SESSION["idusuario"],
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
/*======== NEW  acuerdocomercialdetalle=============== */ 
/*=============================================*/
if(isset($_POST["newAcuerdocomercialdetalle"])){  
    $acuerdocomercialdetalle = new AjaxAcuerdocomercialdetalle();  
    $acuerdocomercialdetalle -> ajaxNewAcuerdocomercialdetalle();  
}  
/*=============================================*/
/*======== OBT  acuerdocomercialdetalle=============== */ 
/*=============================================*/
if(isset($_POST["obtAcuerdocomercialdetalle"])){  
    $acuerdocomercialdetalle = new AjaxAcuerdocomercialdetalle();  
    $acuerdocomercialdetalle -> ajaxObtAcuerdocomercialdetalle();  
}  
/*=============================================*/
/*======== ACT  acuerdocomercialdetalle=============== */ 
/*=============================================*/
if(isset($_POST["actAcuerdocomercialdetalle"])){  
    $acuerdocomercialdetalle = new AjaxAcuerdocomercialdetalle();  
    $acuerdocomercialdetalle -> ajaxActAcuerdocomercialdetalle();  
}  
/*=============================================*/
/*======== ELI  acuerdocomercialdetalle=============== */ 
/*=============================================*/
if(isset($_POST["eliminarAcuerdocomercialdetalle"])){  
    $acuerdocomercialdetalle = new AjaxAcuerdocomercialdetalle();  
    $acuerdocomercialdetalle -> ajaxEliminarAcuerdocomercialdetalle();  
}  
