<?php  
session_start();  
  
class AjaxDespachador{   
    /*=============================================  
    /*======== ELI  despachador===============  
    =============================================*/  
    public function ajaxEliminarDespachador(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/despachador/".$uno,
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
    /*======== ACT  despachador===============  
    =============================================*/  
    public function ajaxActDespachador(){  
  
        $codigo =  $_POST["codigo"];  
        $nombre =  $_POST["nombre"];  
        $clave =  $_POST["clave"];  
        $id =  $_POST["id"];  
        $usuario =  $_SESSION["idusuario"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/despachador/".$id,
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'PUT',
          CURLOPT_POSTFIELDS =>'codigo='. $codigo.'&nombre='. $nombre.'&clave='. $clave.'&id='. $id.'&usuario='. $usuario,
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 
  
 }  
    /*=============================================  
    /*======== OBT  despachador===============  
    =============================================*/  
    public function ajaxObtDespachador(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/despachador/".$uno,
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
    /*======== NUEVA  despachador===============  
    =============================================*/  
    public function ajaxNewDespachador(){  
  
        $codigo =  $_POST["codigo"];  
        $nombre =  $_POST["nombre"];  
        $clave =  $_POST["clave"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . '/despachador', 
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS =>'codigo='. $codigo.'&nombre='. $nombre.'&clave='. $clave.'&usuario='.$_SESSION["idusuario"],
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
/*======== NEW  despachador=============== */ 
/*=============================================*/
if(isset($_POST["newDespachador"])){  
    $despachador = new AjaxDespachador();  
    $despachador -> ajaxNewDespachador();  
}  
/*=============================================*/
/*======== OBT  despachador=============== */ 
/*=============================================*/
if(isset($_POST["obtDespachador"])){  
    $despachador = new AjaxDespachador();  
    $despachador -> ajaxObtDespachador();  
}  
/*=============================================*/
/*======== ACT  despachador=============== */ 
/*=============================================*/
if(isset($_POST["actDespachador"])){  
    $despachador = new AjaxDespachador();  
    $despachador -> ajaxActDespachador();  
}  
/*=============================================*/
/*======== ELI  despachador=============== */ 
/*=============================================*/
if(isset($_POST["eliminarDespachador"])){  
    $despachador = new AjaxDespachador();  
    $despachador -> ajaxEliminarDespachador();  
}  
