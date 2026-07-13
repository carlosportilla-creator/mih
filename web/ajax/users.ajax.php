<?php  
session_start();  
  
class AjaxUsers{   
    /*=============================================  
    /*======== ELI  users===============  
    =============================================*/  
    public function ajaxEliminarUsers(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();   
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/users/".$uno,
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
    /*======== ACT  users===============  
    =============================================*/  
    public function ajaxActUsers(){  
  
        $nombre =  $_POST["nombre"];  
        $usuario =  $_POST["usuario"];  
        $rol =  $_POST["rol"];  
        $tipo =  $_POST["tipo"];  
        $id =  $_POST["id"];  
        $estado =  $_POST["estado"];  
     //  $usuario =  $_SESSION["idusuario"];  
   
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/users/".$id,
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'PUT',
          CURLOPT_POSTFIELDS =>'nombre='. $nombre.'&usuario='. $usuario.'&rol='. $rol.'&tipo='. $tipo.'&id='. $id.'&estado='. $estado,
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 
  
 }  
    /*=============================================  
    /*======== OBT  users===============  
    =============================================*/  
    public function ajaxObtUsers(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/users/".$uno,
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
    /*======== NUEVA  users===============  
    =============================================*/  
    public function ajaxNewUsers(){  
  
        $nombre =  $_POST["nombre"];  
        $usuario =  $_POST["usuario"];  
        $rol =  $_POST["rol"];  
        $tipo =  $_POST["tipo"];  
   
  

        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . '/users', 
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS =>'nombre='. $nombre.'&usuario='. $usuario.'&rol='. $rol.'&tipo='. $tipo.'&usuario2='.$_SESSION["idusuario"],
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 
  
 }  

   /*=============================================  */
    /*======== ACT  PASS USERS     =============== */ 
    /*=============================================*/  
    public function ajaxActPassUsers(){  
  
      
        $pass1 =  $_POST["pass1"];  
        $id =  $_POST["id"];  
        $usuario =  $_SESSION["idusuario"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/usersp/".$id,
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'PUT',
          CURLOPT_POSTFIELDS =>'id='. $id.'&pass='. $pass1.'&usuario='. $usuario,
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
/*======== NEW  users=============== */ 
/*=============================================*/
if(isset($_POST["newUsers"])){  
    $users = new AjaxUsers();  
    $users -> ajaxNewUsers();  
}  
/*=============================================*/
/*======== OBT  users=============== */ 
/*=============================================*/
if(isset($_POST["obtUsers"])){  
    $users = new AjaxUsers();  
    $users -> ajaxObtUsers();  
}  
/*=============================================*/
/*======== ACT  users=============== */ 
/*=============================================*/
if(isset($_POST["actUsers"])){  
    $users = new AjaxUsers();  
    $users -> ajaxActUsers();  
}  
/*=============================================*/
/*======== ELI  users=============== */ 
/*=============================================*/
if(isset($_POST["eliminarUsers"])){  
    $users = new AjaxUsers();  
    $users -> ajaxEliminarUsers();  
}  

/*=============================================*/
/*======== ACT PASS users     =============== */ 
/*=============================================*/
if(isset($_POST["actPassUsers"])){  
    $Base = new AjaxUsers();  
    $Base -> ajaxActPassUsers();  
}  