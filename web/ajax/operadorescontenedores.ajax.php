<?php  
session_start();  
  
class AjaxOperadorescontenedores{   
    /*=============================================  
    /*======== ELI  operadorescontenedores===============  
    =============================================*/  
    public function ajaxEliminarOperadorescontenedores(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/operadorescontenedores/".$uno,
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
    /*======== ACT  operadorescontenedores===============  
    =============================================*/  
    public function ajaxActOperadorescontenedores(){  
  
        $codigo =  $_POST["codigo"];  
        $nresol =  $_POST["nresol"];  
        $fecharesol =  $_POST["fecharesol"];  
        $nombre =  $_POST["nombre"];  
        $id =  $_POST["id"];  
        $usuario =  $_SESSION["idusuario"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/operadorescontenedores/".$id,
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'PUT',
          CURLOPT_POSTFIELDS =>'codigo='. $codigo.'&nresol='. $nresol.'&fecharesol='. $fecharesol.'&nombre='. $nombre.'&id='. $id.'&usuario='. $usuario,
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 
  
 }  
    /*=============================================  
    /*======== OBT  operadorescontenedores===============  
    =============================================*/  
    public function ajaxObtOperadorescontenedores(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/operadorescontenedores/".$uno,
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
    /*======== NUEVA  operadorescontenedores===============  
    =============================================*/  
    public function ajaxNewOperadorescontenedores(){  
  
        $codigo =  $_POST["codigo"];  
        $nresol =  $_POST["nresol"];  
        $fecharesol =  $_POST["fecharesol"];  
        $nombre =  $_POST["nombre"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . '/operadorescontenedores', 
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS =>'codigo='. $codigo.'&nresol='. $nresol.'&fecharesol='. $fecharesol.'&nombre='. $nombre.'&usuario='.$_SESSION["idusuario"],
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
/*======== NEW  operadorescontenedores=============== */ 
/*=============================================*/
if(isset($_POST["newOperadorescontenedores"])){  
    $operadorescontenedores = new AjaxOperadorescontenedores();  
    $operadorescontenedores -> ajaxNewOperadorescontenedores();  
}  
/*=============================================*/
/*======== OBT  operadorescontenedores=============== */ 
/*=============================================*/
if(isset($_POST["obtOperadorescontenedores"])){  
    $operadorescontenedores = new AjaxOperadorescontenedores();  
    $operadorescontenedores -> ajaxObtOperadorescontenedores();  
}  
/*=============================================*/
/*======== ACT  operadorescontenedores=============== */ 
/*=============================================*/
if(isset($_POST["actOperadorescontenedores"])){  
    $operadorescontenedores = new AjaxOperadorescontenedores();  
    $operadorescontenedores -> ajaxActOperadorescontenedores();  
}  
/*=============================================*/
/*======== ELI  operadorescontenedores=============== */ 
/*=============================================*/
if(isset($_POST["eliminarOperadorescontenedores"])){  
    $operadorescontenedores = new AjaxOperadorescontenedores();  
    $operadorescontenedores -> ajaxEliminarOperadorescontenedores();  
}  
