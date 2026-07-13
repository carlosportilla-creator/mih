<?php  
session_start();  
  
class AjaxTipocompaniatransportadora{   
    /*=============================================  
    /*======== ELI  tipocompaniatransportadora===============  
    =============================================*/  
    public function ajaxEliminarTipocompaniatransportadora(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/tipocompaniatransportadora/".$uno,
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
    /*======== ACT  tipocompaniatransportadora===============  
    =============================================*/  
    public function ajaxActTipocompaniatransportadora(){  
  
        $nombre =  $_POST["nombre"];  
        $id =  $_POST["id"];  
        $usuario =  $_SESSION["idusuario"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/tipocompaniatransportadora/".$id,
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
    /*======== OBT  tipocompaniatransportadora===============  
    =============================================*/  
    public function ajaxObtTipocompaniatransportadora(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/tipocompaniatransportadora/".$uno,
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
    /*======== NUEVA  tipocompaniatransportadora===============  
    =============================================*/  
    public function ajaxNewTipocompaniatransportadora(){  
  
        $nombre =  $_POST["nombre"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . '/tipocompaniatransportadora', 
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
/*======== NEW  tipocompaniatransportadora=============== */ 
/*=============================================*/
if(isset($_POST["newTipocompaniatransportadora"])){  
    $tipocompaniatransportadora = new AjaxTipocompaniatransportadora();  
    $tipocompaniatransportadora -> ajaxNewTipocompaniatransportadora();  
}  
/*=============================================*/
/*======== OBT  tipocompaniatransportadora=============== */ 
/*=============================================*/
if(isset($_POST["obtTipocompaniatransportadora"])){  
    $tipocompaniatransportadora = new AjaxTipocompaniatransportadora();  
    $tipocompaniatransportadora -> ajaxObtTipocompaniatransportadora();  
}  
/*=============================================*/
/*======== ACT  tipocompaniatransportadora=============== */ 
/*=============================================*/
if(isset($_POST["actTipocompaniatransportadora"])){  
    $tipocompaniatransportadora = new AjaxTipocompaniatransportadora();  
    $tipocompaniatransportadora -> ajaxActTipocompaniatransportadora();  
}  
/*=============================================*/
/*======== ELI  tipocompaniatransportadora=============== */ 
/*=============================================*/
if(isset($_POST["eliminarTipocompaniatransportadora"])){  
    $tipocompaniatransportadora = new AjaxTipocompaniatransportadora();  
    $tipocompaniatransportadora -> ajaxEliminarTipocompaniatransportadora();  
}  
