<?php  
session_start();  
  
class AjaxAcuerdocomercial{   
    /*=============================================  
    /*======== ELI  acuerdocomercial===============  
    =============================================*/  
    public function ajaxEliminarAcuerdocomercial(){  
  


     $curl = curl_init();  
  
     curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/acuerdocomercial/".$_POST["id"],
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
    /*======== ACT  acuerdocomercial===============  
    =============================================*/  
    public function ajaxActAcuerdocomercial(){  
  
        $nombre =  $_POST["nombre"];  
        $descripcion =  $_POST["descripcion"];  
        $id =  $_POST["id"];  
        $usuario =  $_SESSION["idusuario"]; 
        $estado =  $_POST["estado"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/acuerdocomercial/".$id,
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'PUT',
          CURLOPT_POSTFIELDS =>'nombre='. $nombre.'&descripcion='. $descripcion.'&id='. $id.'&usuario='. $usuario .'&estado='. $estado,
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 
  
 }  
    /*=============================================  
    /*======== OBT  acuerdocomercial===============  
    =============================================*/  
    public function ajaxObtAcuerdocomercial(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/acuerdocomercial/".$uno,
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
    /*======== NUEVA  acuerdocomercial===============  
    =============================================*/  
    public function ajaxNewAcuerdocomercial(){  
  
        $nombre =  $_POST["nombre"];  
        $descripcion =  $_POST["descripcion"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . '/acuerdocomercial', 
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS =>'nombre='. $nombre.'&descripcion='. $descripcion.'&usuario='.$_SESSION["idusuario"],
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
/*======== NEW  acuerdocomercial=============== */ 
/*=============================================*/
if(isset($_POST["newAcuerdocomercial"])){  
    $acuerdocomercial = new AjaxAcuerdocomercial();  
    $acuerdocomercial -> ajaxNewAcuerdocomercial();  
}  
/*=============================================*/
/*======== OBT  acuerdocomercial=============== */ 
/*=============================================*/
if(isset($_POST["obtAcuerdocomercial"])){  
    $acuerdocomercial = new AjaxAcuerdocomercial();  
    $acuerdocomercial -> ajaxObtAcuerdocomercial();  
}  
/*=============================================*/
/*======== ACT  acuerdocomercial=============== */ 
/*=============================================*/
if(isset($_POST["actAcuerdocomercial"])){  
    $acuerdocomercial = new AjaxAcuerdocomercial();  
    $acuerdocomercial -> ajaxActAcuerdocomercial();  
}  
/*=============================================*/
/*======== ELI  acuerdocomercial=============== */ 
/*=============================================*/
if(isset($_POST["eliminarAcuerdocomercial"])){  
    $acuerdocomercial = new AjaxAcuerdocomercial();  
    $acuerdocomercial -> ajaxEliminarAcuerdocomercial();  
}  
