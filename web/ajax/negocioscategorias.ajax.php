<?php  
session_start();  
  
class AjaxNegocioscategorias{   
    /*=============================================  
    /*======== ELI  negocioscategorias===============  
    =============================================*/  
    public function ajaxEliminarNegocioscategorias(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/negocioscategorias/".$uno,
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
    /*======== ACT  negocioscategorias===============  
    =============================================*/  
    public function ajaxActNegocioscategorias(){  
  
        $nombre =  $_POST["nombre"];  
        $id =  $_POST["id"];  
        $usuario =  $_SESSION["idusuario"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/negocioscategorias/".$id,
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'PUT',
          CURLOPT_POSTFIELDS =>'nombre='. $nombre.'&id='. $id.'&usuario='. $usuario,
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 
  
 }  
    /*=============================================  
    /*======== OBT  negocioscategorias===============  
    =============================================*/  
    public function ajaxObtNegocioscategorias(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/negocioscategorias/".$uno,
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
    /*======== NUEVA  negocioscategorias===============  
    =============================================*/  
    public function ajaxNewNegocioscategorias(){  
  
        $nombre =  $_POST["nombre"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . '/negocioscategorias', 
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS =>'nombre='. $nombre.'&usuario='.$_SESSION["idusuario"],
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
/*======== NEW  negocioscategorias=============== */ 
/*=============================================*/
if(isset($_POST["newNegocioscategorias"])){  
    $negocioscategorias = new AjaxNegocioscategorias();  
    $negocioscategorias -> ajaxNewNegocioscategorias();  
}  
/*=============================================*/
/*======== OBT  negocioscategorias=============== */ 
/*=============================================*/
if(isset($_POST["obtNegocioscategorias"])){  
    $negocioscategorias = new AjaxNegocioscategorias();  
    $negocioscategorias -> ajaxObtNegocioscategorias();  
}  
/*=============================================*/
/*======== ACT  negocioscategorias=============== */ 
/*=============================================*/
if(isset($_POST["actNegocioscategorias"])){  
    $negocioscategorias = new AjaxNegocioscategorias();  
    $negocioscategorias -> ajaxActNegocioscategorias();  
}  
/*=============================================*/
/*======== ELI  negocioscategorias=============== */ 
/*=============================================*/
if(isset($_POST["eliminarNegocioscategorias"])){  
    $negocioscategorias = new AjaxNegocioscategorias();  
    $negocioscategorias -> ajaxEliminarNegocioscategorias();  
}  
