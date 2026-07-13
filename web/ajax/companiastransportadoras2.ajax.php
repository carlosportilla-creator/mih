<?php  
session_start();  
  
class AjaxCompaniastransportadoras{    
    /*=============================================  
    /*======== ELI  companiastransportadoras===============  
    =============================================*/  
    public function ajaxEliminarCompaniastransportadoras(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/companiastransportadoras/".$uno,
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
    /*======== ACT  companiastransportadoras===============  
    =============================================*/  
    public function ajaxActCompaniastransportadoras(){  
  
        $nombre =  $_POST["nombre"];  
        $pais =  $_POST["pais"];  
        $abreviatura =  $_POST["abreviatura"];  
        $rut =  $_POST["rut"];  
        $tipo =  $_POST["tipo"];  
        $id =  $_POST["id"];  
        $usuario =  $_SESSION["idusuario"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/companiastransportadoras/".$id,
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'PUT',
          CURLOPT_POSTFIELDS =>'nombre='. $nombre.'&pais='. $pais.'&abreviatura='. $abreviatura.'&rut='. $rut.'&tipo='. $tipo.'&id='. $id.'&usuario='. $usuario,
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 
  
 }  
    /*=============================================  
    /*======== OBT  companiastransportadoras===============  s
    =============================================*/  
    public function ajaxObtCompaniastransportadoras(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/companiastransportadoras/".$uno,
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
    /*======== NUEVA  companiastransportadoras===============  
    =============================================*/  
    public function ajaxNewCompaniastransportadoras(){  
  
        $nombre =  $_POST["nombre"];  
        $pais =  $_POST["pais"];  
        $abreviatura =  $_POST["abreviatura"];  
        $rut =  $_POST["rut"];  
        $tipo =  $_POST["tipo"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . '/companiastransportadoras', 
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS =>'nombre='. $nombre.'&pais='. $pais.'&abreviatura='. $abreviatura.'&rut='. $rut.'&tipo='. $tipo.'&usuario='.$_SESSION["idusuario"],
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
/*======== NEW  companiastransportadoras=============== */ 
/*=============================================*/
if(isset($_POST["newCompaniastransportadoras"])){  
    $companiastransportadoras = new AjaxCompaniastransportadoras();  
    $companiastransportadoras -> ajaxNewCompaniastransportadoras();  
}  
/*=============================================*/
/*======== OBT  companiastransportadoras=============== */ 
/*=============================================*/
if(isset($_POST["obtCompaniastransportadoras"])){  
    $companiastransportadoras = new AjaxCompaniastransportadoras();  
    $companiastransportadoras -> ajaxObtCompaniastransportadoras();  
}  
/*=============================================*/
/*======== ACT  companiastransportadoras=============== */ 
/*=============================================*/
if(isset($_POST["actCompaniastransportadoras"])){  
    $companiastransportadoras = new AjaxCompaniastransportadoras();  
    $companiastransportadoras -> ajaxActCompaniastransportadoras();  
}  
/*=============================================*/
/*======== ELI  companiastransportadoras=============== */ 
/*=============================================*/
if(isset($_POST["eliminarCompaniastransportadoras"])){  
    $companiastransportadoras = new AjaxCompaniastransportadoras();  
    $companiastransportadoras -> ajaxEliminarCompaniastransportadoras();  
}  
