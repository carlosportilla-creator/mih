<?php  
session_start();  
  
class AjaxPiscina{   
    /*=============================================  
    /*======== ELI  piscina===============  
    =============================================*/  
    public function ajaxEliminarPiscina(){  
    
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/piscina/".$uno,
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
    /*======== ACT  piscina===============  
    =============================================*/  
    public function ajaxActPiscina(){  
  
        $inicio =  $_POST["inicio"];  
        $fin =  $_POST["fin"];  
        $total =  $_POST["total"];  
        $id =  $_POST["id"];  
        $usuario =  $_SESSION["idusuario"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/piscina/".$id,
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'PUT',
          CURLOPT_POSTFIELDS =>'inicio='. $inicio.'&fin='. $fin.'&total='. $total.'&id='. $id.'&usuario='. $usuario,
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 
  
 }  
    /*=============================================  
    /*======== OBT  piscina===============  
    =============================================*/  
    public function ajaxObtPiscina(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/piscina/".$uno,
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
    /*======== NUEVA  piscina===============  
    =============================================*/  
    public function ajaxNewPiscina(){  
  
        $inicio =  $_POST["inicio"];  
        $fin =  $_POST["fin"];  
        $total =  $_POST["total"];  
        $agente =  $_POST["agente"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . '/piscina', 
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS =>'inicio='. $inicio.'&fin='. $fin.'&total='. $total.'&usuario='.$_SESSION["idusuario"] .'&agente='.$agente,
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
/*======== NEW  piscina=============== */ 
/*=============================================*/
if(isset($_POST["newPiscina"])){  
    $piscina = new AjaxPiscina();  
    $piscina -> ajaxNewPiscina();  
}  
/*=============================================*/
/*======== OBT  piscina=============== */ 
/*=============================================*/
if(isset($_POST["obtPiscina"])){  
    $piscina = new AjaxPiscina();  
    $piscina -> ajaxObtPiscina();  
}  
/*=============================================*/
/*======== ACT  piscina=============== */ 
/*=============================================*/
if(isset($_POST["actPiscina"])){  
    $piscina = new AjaxPiscina();  
    $piscina -> ajaxActPiscina();  
}  
/*=============================================*/
/*======== ELI  piscina=============== */ 
/*=============================================*/
if(isset($_POST["eliminarPiscina"])){  
    $piscina = new AjaxPiscina();  
    $piscina -> ajaxEliminarPiscina();  
}  
