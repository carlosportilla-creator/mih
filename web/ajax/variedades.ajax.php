<?php  
session_start();  
  
class AjaxVariedades{   
    /*=============================================  
    /*======== ELI  variedades===============  
    =============================================*/  
    public function ajaxEliminarVariedades(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/variedades/".$uno,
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
    /*======== ACT  variedades===============  
    =============================================*/  
    public function ajaxActVariedades(){  
  
        $arancel =  $_POST["arancel"];  
        $descripcion =  $_POST["descripcion"];  
        $especie =  $_POST["especie"];  
        $id =  $_POST["id"];  
        $estado =  $_POST["estado"];  
        $usuario =  $_SESSION["idusuario"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/variedades/".$id,
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'PUT',
          CURLOPT_POSTFIELDS =>'arancel='. $arancel.'&descripcion='. $descripcion.'&especie='. $especie.'&id='. $id.'&estado='. $estado.'&usuario='. $usuario,
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 
  
 }  
    /*=============================================  
    /*======== OBT  variedades===============  
    =============================================*/  
    public function ajaxObtVariedades(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/variedades/".$uno,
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
    /*======== NUEVA  variedades===============  
    =============================================*/  
    public function ajaxNewVariedades(){  
  
        $arancel =  $_POST["arancel"];  
        $descripcion =  $_POST["descripcion"];  
        $especie =  $_POST["especie"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . '/variedades', 
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS =>'arancel='. $arancel.'&descripcion='. $descripcion.'&especie='. $especie.'&usuario='.$_SESSION["idusuario"],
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
/*======== NEW  variedades=============== */ 
/*=============================================*/
if(isset($_POST["newVariedades"])){  
    $variedades = new AjaxVariedades();  
    $variedades -> ajaxNewVariedades();  
}  
/*=============================================*/
/*======== OBT  variedades=============== */ 
/*=============================================*/
if(isset($_POST["obtVariedades"])){  
    $variedades = new AjaxVariedades();  
    $variedades -> ajaxObtVariedades();  
}  
/*=============================================*/
/*======== ACT  variedades=============== */ 
/*=============================================*/
if(isset($_POST["actVariedades"])){  
    $variedades = new AjaxVariedades();  
    $variedades -> ajaxActVariedades();  
}  
/*=============================================*/
/*======== ELI  variedades=============== */ 
/*=============================================*/
if(isset($_POST["eliminarVariedades"])){  
    $variedades = new AjaxVariedades();  
    $variedades -> ajaxEliminarVariedades();  
}  
