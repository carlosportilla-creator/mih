<?php  
session_start();  
  
class AjaxCommunes{   
    /*=============================================  
    /*======== ELI  communes===============  
    =============================================*/  
    public function ajaxEliminarCommunes(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/communes/".$uno,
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
    /*======== ACT  communes===============  
    =============================================*/  
    public function ajaxActCommunes(){  
  
        $nombre =  $_POST["nombre"];  
        $codigo =  $_POST["codigo"];  
        $region =  $_POST["region"];  
        $provincia =  $_POST["provincia"];  
        $id =  $_POST["id"];  
        $usuario =  $_SESSION["idusuario"];  
        $estado =  $_POST["estado"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/communes/".$id,
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'PUT',
          CURLOPT_POSTFIELDS =>'nombre='. $nombre.'&codigo='. $codigo.'&region='. $region.'&provincia='. $provincia.'&id='. $id.'&usuario='. $usuario . '&estado='. $estado,
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 
  
 }  
    /*=============================================  
    /*======== OBT  communes===============  
    =============================================*/  
    public function ajaxObtCommunes(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/communes/".$uno,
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
    /*======== NUEVA  communes===============  
    =============================================*/  
    public function ajaxNewCommunes(){  
  
        $nombre =  $_POST["nombre"];  
        $codigo =  $_POST["codigo"];  
        $region =  $_POST["region"];  
        $provincia =  $_POST["provincia"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . '/communes', 
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS =>'nombre='. $nombre.'&codigo='. $codigo.'&region='. $region.'&provincia='. $provincia.'&usuario='.$_SESSION["idusuario"],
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
/*======== NEW  communes=============== */ 
/*=============================================*/
if(isset($_POST["newCommunes"])){  
    $communes = new AjaxCommunes();  
    $communes -> ajaxNewCommunes();  
}  
/*=============================================*/
/*======== OBT  communes=============== */ 
/*=============================================*/
if(isset($_POST["obtCommunes"])){  
    $communes = new AjaxCommunes();  
    $communes -> ajaxObtCommunes();  
}  
/*=============================================*/
/*======== ACT  communes=============== */ 
/*=============================================*/
if(isset($_POST["actCommunes"])){  
    $communes = new AjaxCommunes();  
    $communes -> ajaxActCommunes();  
}  
/*=============================================*/
/*======== ELI  communes=============== */ 
/*=============================================*/
if(isset($_POST["eliminarCommunes"])){  
    $communes = new AjaxCommunes();  
    $communes -> ajaxEliminarCommunes();  
}  
