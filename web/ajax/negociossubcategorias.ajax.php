<?php  
session_start();  
  
class AjaxNegociossubcategorias{   
    /*=============================================  
    /*======== ELI  negociossubcategorias===============  
    =============================================*/  
    public function ajaxEliminarNegociossubcategorias(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/negociossubcategorias/".$uno,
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
    /*======== ACT  negociossubcategorias===============  
    =============================================*/  
    public function ajaxActNegociossubcategorias(){  
  
        $nombre =  $_POST["nombre"];  
        $categoria =  $_POST["categoria"];  
        $id =  $_POST["id"];  
        $usuario =  $_SESSION["idusuario"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/negociossubcategorias/".$id,
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'PUT',
          CURLOPT_POSTFIELDS =>'nombre='. $nombre.'&categoria='. $categoria.'&id='. $id.'&usuario='. $usuario,
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 
  
 }  
    /*=============================================  
    /*======== OBT  negociossubcategorias===============  
    =============================================*/  
    public function ajaxObtNegociossubcategorias(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/negociossubcategorias/".$uno,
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
    /*======== NUEVA  negociossubcategorias===============  
    =============================================*/  
    public function ajaxNewNegociossubcategorias(){  
  
        $nombre =  $_POST["nombre"];  
        $categoria =  $_POST["categoria"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . '/negociossubcategorias', 
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS =>'nombre='. $nombre.'&categoria='. $categoria.'&usuario='.$_SESSION["idusuario"],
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
/*======== NEW  negociossubcategorias=============== */ 
/*=============================================*/
if(isset($_POST["newNegociossubcategorias"])){  
    $negociossubcategorias = new AjaxNegociossubcategorias();  
    $negociossubcategorias -> ajaxNewNegociossubcategorias();  
}  
/*=============================================*/
/*======== OBT  negociossubcategorias=============== */ 
/*=============================================*/
if(isset($_POST["obtNegociossubcategorias"])){  
    $negociossubcategorias = new AjaxNegociossubcategorias();  
    $negociossubcategorias -> ajaxObtNegociossubcategorias();  
}  
/*=============================================*/
/*======== ACT  negociossubcategorias=============== */ 
/*=============================================*/
if(isset($_POST["actNegociossubcategorias"])){  
    $negociossubcategorias = new AjaxNegociossubcategorias();  
    $negociossubcategorias -> ajaxActNegociossubcategorias();  
}  
/*=============================================*/
/*======== ELI  negociossubcategorias=============== */ 
/*=============================================*/
if(isset($_POST["eliminarNegociossubcategorias"])){  
    $negociossubcategorias = new AjaxNegociossubcategorias();  
    $negociossubcategorias -> ajaxEliminarNegociossubcategorias();  
}  
