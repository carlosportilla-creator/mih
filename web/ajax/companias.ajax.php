<?php  
session_start();  
  
class AjaxCompanias{   
    /*=============================================  
    /*======== ELI  companias===============  
    =============================================*/  
    public function ajaxEliminarCompanias(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/companias/".$uno,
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
    /*======== ACT  companias===============  
    =============================================*/  
    public function ajaxActCompanias(){  
  
        $codigo =  $_POST["codigo"];  
        $nombre =  $_POST["nombre"];  
        $rut =  $_POST["rut"];  
        $pais =  $_POST["pais"];  
        $id =  $_POST["id"];  
        $usuario =  $_SESSION["idusuario"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/companias/".$id,
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'PUT',
          CURLOPT_POSTFIELDS =>'codigo='. $codigo.'&nombre='. $nombre.'&rut='. $rut.'&pais='. $pais.'&id='. $id.'&usuario='. $usuario,
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 
  
 }  
    /*=============================================  
    /*======== OBT  companias===============  
    =============================================*/  
    public function ajaxObtCompanias(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/companias/".$uno,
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
    /*======== NUEVA  companias===============  
    =============================================*/  
    public function ajaxNewCompanias(){  
  
        $codigo =  $_POST["codigo"];  
        $nombre =  $_POST["nombre"];  
        $rut =  $_POST["rut"];  
        $pais =  $_POST["pais"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . '/companias', 
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS =>'codigo='. $codigo.'&nombre='. $nombre.'&rut='. $rut.'&pais='. $pais.'&usuario='.$_SESSION["idusuario"],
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
/*======== NEW  companias=============== */ 
/*=============================================*/
if(isset($_POST["newCompanias"])){  
    $companias = new AjaxCompanias();  
    $companias -> ajaxNewCompanias();  
}  
/*=============================================*/
/*======== OBT  companias=============== */ 
/*=============================================*/
if(isset($_POST["obtCompanias"])){  
    $companias = new AjaxCompanias();  
    $companias -> ajaxObtCompanias();  
}  
/*=============================================*/
/*======== ACT  companias=============== */ 
/*=============================================*/
if(isset($_POST["actCompanias"])){  
    $companias = new AjaxCompanias();  
    $companias -> ajaxActCompanias();  
}  
/*=============================================*/
/*======== ELI  companias=============== */ 
/*=============================================*/
if(isset($_POST["eliminarCompanias"])){  
    $companias = new AjaxCompanias();  
    $companias -> ajaxEliminarCompanias();  
}  
