<?php  
session_start();  
  
class AjaxVistosbuenos{   
    /*=============================================  
    /*======== ELI  vistosbuenos===============  
    =============================================*/  
    public function ajaxEliminarVistosbuenos(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/vistosbuenos/".$uno,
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
    /*======== ACT  vistosbuenos===============  
    =============================================*/  
    public function ajaxActVistosbuenos(){  
  
        $secuencia =  $_POST["secuencia"];  
        $codigo =  $_POST["codigo"];  
        $resolucion =  $_POST["resolucion"];  
        $glosa =  $_POST["glosa"];  
        $envio =  $_POST["envio"];  
        $id =  $_POST["id"];  
        $usuario =  $_SESSION["idusuario"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/vistosbuenos/".$id,
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'PUT',
          CURLOPT_POSTFIELDS =>'secuencia='. $secuencia.'&codigo='. $codigo.'&resolucion='. $resolucion.'&glosa='. $glosa.'&envio='. $envio.'&id='. $id.'&usuario='. $usuario,
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 
  
 }  
    /*=============================================  
    /*======== OBT  vistosbuenos===============  
    =============================================*/  
    public function ajaxObtVistosbuenos(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/vistosbuenos/".$uno,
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
    /*======== NUEVA  vistosbuenos===============  
    =============================================*/  
    public function ajaxNewVistosbuenos(){  
  
        $secuencia =  $_POST["secuencia"];  
        $codigo =  $_POST["codigo"];  
        $resolucion =  $_POST["resolucion"];  
        $glosa =  $_POST["glosa"];  
        $envio =  $_POST["envio"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . '/vistosbuenos', 
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS =>'secuencia='. $secuencia.'&codigo='. $codigo.'&resolucion='. $resolucion.'&glosa='. $glosa.'&envio='. $envio.'&usuario='.$_SESSION["idusuario"],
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
/*======== NEW  vistosbuenos=============== */ 
/*=============================================*/
if(isset($_POST["newVistosbuenos"])){  
    $vistosbuenos = new AjaxVistosbuenos();  
    $vistosbuenos -> ajaxNewVistosbuenos();  
}  
/*=============================================*/
/*======== OBT  vistosbuenos=============== */ 
/*=============================================*/
if(isset($_POST["obtVistosbuenos"])){  
    $vistosbuenos = new AjaxVistosbuenos();  
    $vistosbuenos -> ajaxObtVistosbuenos();  
}  
/*=============================================*/
/*======== ACT  vistosbuenos=============== */ 
/*=============================================*/
if(isset($_POST["actVistosbuenos"])){  
    $vistosbuenos = new AjaxVistosbuenos();  
    $vistosbuenos -> ajaxActVistosbuenos();  
}  
/*=============================================*/
/*======== ELI  vistosbuenos=============== */ 
/*=============================================*/
if(isset($_POST["eliminarVistosbuenos"])){  
    $vistosbuenos = new AjaxVistosbuenos();  
    $vistosbuenos -> ajaxEliminarVistosbuenos();  
}  
