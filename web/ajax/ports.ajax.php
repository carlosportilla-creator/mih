<?php  
session_start();  
  
class AjaxPorts{   
    /*=============================================  
    /*======== ELI  ports===============  
    =============================================*/  
    public function ajaxEliminarPorts(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/ports/".$uno,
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
    /*======== ACT  ports===============  
    =============================================*/  
    public function ajaxActPorts(){  
  
        $codigo =  $_POST["codigo"];  
        $nombre =  $_POST["nombre"];  
        $pais =  $_POST["pais"];  
        $id =  $_POST["id"];  
        $usuario =  $_SESSION["idusuario"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/ports/".$id,
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'PUT',
          CURLOPT_POSTFIELDS =>'codigo='. $codigo.'&nombre='. $nombre.'&pais='. $pais.'&id='. $id.'&usuario='. $usuario,
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 
  
 }  
    /*=============================================  
    /*======== OBT  ports===============  
    =============================================*/  
    public function ajaxObtPorts(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/ports/".$uno,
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
    /*======== NUEVA  ports===============  
    =============================================*/  
    public function ajaxNewPorts(){  
  
        $codigo =  $_POST["codigo"];  
        $nombre =  $_POST["nombre"];  
        $pais =  $_POST["pais"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . '/ports', 
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS =>'codigo='. $codigo.'&nombre='. $nombre.'&pais='. $pais.'&usuario='.$_SESSION["idusuario"],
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
/*======== NEW  ports=============== */ 
/*=============================================*/
if(isset($_POST["newPorts"])){  
    $ports = new AjaxPorts();  
    $ports -> ajaxNewPorts();  
}  
/*=============================================*/
/*======== OBT  ports=============== */ 
/*=============================================*/
if(isset($_POST["obtPorts"])){  
    $ports = new AjaxPorts();  
    $ports -> ajaxObtPorts();  
}  
/*=============================================*/
/*======== ACT  ports=============== */ 
/*=============================================*/
if(isset($_POST["actPorts"])){  
    $ports = new AjaxPorts();  
    $ports -> ajaxActPorts();  
}  
/*=============================================*/
/*======== ELI  ports=============== */ 
/*=============================================*/
if(isset($_POST["eliminarPorts"])){  
    $ports = new AjaxPorts();  
    $ports -> ajaxEliminarPorts();  
}  
