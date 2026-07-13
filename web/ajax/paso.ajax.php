<?php  
session_start();  
  
class AjaxPaso{   
    /*=============================================  
    /*======== ELI  paso===============  
    =============================================*/  
    public function ajaxEliminarPaso(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/paso/".$uno,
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
    /*======== ACT  paso===============  
    =============================================*/  
    public function ajaxActPaso(){  
  
        $crud =  $_POST["crud"];  
        $usuario =  $_POST["usuario"];  
        $campo =  $_POST["campo"];  
        $opcion =  $_POST["opcion"];  
        $valor =  $_POST["valor"];  
        $id =  $_POST["id"];  
        $usuario =  $_SESSION["idusuario"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/paso/".$id,
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'PUT',
          CURLOPT_POSTFIELDS =>'crud='. $crud.'&usuario='. $usuario.'&campo='. $campo.'&opcion='. $opcion.'&valor='. $valor.'&id='. $id.'&usuario='. $usuario,
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 
  
 }  
    /*=============================================  
    /*======== OBT  paso===============  
    =============================================*/  
    public function ajaxObtPaso(){  
   
     $uno =    $_SESSION["idusuario"]; 
     
    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/paso/".$uno,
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
    /*======== NUEVA  paso===============  
    =============================================*/  
    public function ajaxNewPaso(){  

          
        $crud =  $_POST["crud"];  
        $usuario =  $_SESSION["usuario"];  
        $campo =  $_POST["campo"];  
        $opcion =  $_POST["opcion"];  
        $valor =  $_POST["valor"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . '/paso', 
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS =>'crud='. $crud.'&campo='. $campo.'&opcion='. $opcion.'&valor='. $valor.'&usuario='.$_SESSION["idusuario"],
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
/*======== NEW  paso=============== */ 
/*=============================================*/
if(isset($_POST["newPaso"])){  
    $paso = new AjaxPaso();  
    $paso -> ajaxNewPaso();  
}  
/*=============================================*/
/*======== OBT  paso=============== */ 
/*=============================================*/
if(isset($_POST["obtPaso"])){  
    $paso = new AjaxPaso();  
    $paso -> ajaxObtPaso();  
}  
/*=============================================*/
/*======== ACT  paso=============== */ 
/*=============================================*/
if(isset($_POST["actPaso"])){  
    $paso = new AjaxPaso();  
    $paso -> ajaxActPaso();  
}  
/*=============================================*/
/*======== ELI  paso=============== */ 
/*=============================================*/
if(isset($_POST["eliminarPaso"])){  
    $paso = new AjaxPaso();  
    $paso -> ajaxEliminarPaso();  
}  
