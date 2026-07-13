<?php  
session_start();  
  
class AjaxCustomer{   
    /*=============================================  
    /*======== ELI  customer===============  
    =============================================*/  
    public function ajaxEliminarCustomer(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/customer/".$uno,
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
    /*======== ACT  customer===============  
    =============================================*/  
    public function ajaxActCustomer(){  
  
        $razonsocial =  $_POST["razon"];  
        $rut =  $_POST["rut"];  
        $estado = $_POST["estado"];
        $id =  $_POST["id"];  
        $usuario =  $_SESSION["idusuario"];  
        $nombre =  $_POST["nombre"];  
        $giro =  $_POST["giro"];  
        $correo =  $_POST["correo"];  
        $fono =  $_POST["fono"];  
        $pais =  $_POST["pais"];  
        $region =$_POST["region"];  
        $provincia =  $_POST["provincia"];  
        $comuna =  $_POST["comuna"];  
        $direccion =  $_POST["direccion"];  
      
       /*       
nombre
giro
correo
fono
pais
region
provincia
comuna
direccion
*/
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/customer/".$id,
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'PUT',
          CURLOPT_POSTFIELDS =>'razonsocial='. $razonsocial.'&rut='. $rut.'&estado='. $estado.'&id='. $id.'&usuario='. $usuario . '&nombre='.$nombre .'&giro='.$giro .'&correo='.$correo .'&fono='.$fono .'&pais='.$pais .'&region='.$region .'&provincia='.$provincia .'&comuna='.$comuna .'&direccion='.$direccion,
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 
  
 }  
    /*=============================================  
    /*======== OBT  customer===============  
    =============================================*/  
    public function ajaxObtCustomer(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/customer/".$uno,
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
      
      public function ajaxObtCustomerAgentePuerto(){  
  
        $uno =  $_POST["id"]; 
   
       $curl = curl_init();  
     
       curl_setopt_array($curl, array( 
             CURLOPT_URL => $_SESSION["rapi"] . "/customerap/".$uno,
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
    /*======== NUEVA  customer===============  
    =============================================*/  
    public function ajaxNewCustomer(){  
  
        $razon =  $_POST["razon"];  
        $rut =  $_POST["rut"];  
        $nombre =  $_POST["nombre"];  
        $giro =  $_POST["giro"];  
        $correo =  $_POST["correo"];  
        $fono =  $_POST["fono"];  
        $pais =  $_POST["pais"];  
        $region =  $_POST["region"];  
        $provincia =  $_POST["provincia"];  
        $comuna =  $_POST["comuna"];  
        $direccion =  $_POST["direccion"];  
        $estado =  $_POST["estado"];  
  
 

        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . '/customer', 
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS =>'razon='. $razon.'&rut='. $rut.'&nombre='. $nombre.'&giro='. $giro.'&correo='. $correo.'&fono='. $fono.'&pais='. $pais.'&region='. $region.'&provincia='. $provincia.'&comuna='. $comuna.'&direccion='. $direccion.'&usuario='.$_SESSION["idusuario"] .'&estado='.$estado,
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 
  
 }  

     /*=============================================  
    /*======== NUEVA  customer===============  
    =============================================*/  
    public function ajaxNewCustomerAgentePuerto(){  
  
        $agente =  $_POST["agente"];  
        $puerto =  $_POST["puerto"];
        $cliente =  $_POST["cliente"];  
        
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . '/customerap', 
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS =>'agente='. $agente.'&cliente='. $cliente.'&puerto='. $puerto.'&usuario='.$_SESSION["idusuario"],
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 
  
 }  
 
      /*=============================================  
    /*======== NUEVA  customer===============  
    =============================================*/  
    public function ajaxNewCustomerAviso(){  
  
        $agente =  $_POST["agente"];  
        $nombre =  $_POST["nombre"];
        $correo =  $_POST["correo"];
        $tipo   =  $_POST["tipoaviso"];  
        
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . '/customeraviso', 
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS =>'agente='. $agente.'&nombre='. $nombre.'&correo='. $correo  .'&tipo='. $tipo.'&usuario='.$_SESSION["idusuario"],
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 
  
 }  
 

    /*=============================================  
    /*======== ELI  customer===============  
    =============================================*/  
    public function ajaxEliminaraCustomerAgentePuerto(){  
  
        $uno =  $_POST["id"]; 
   
       $curl = curl_init();  
     
       curl_setopt_array($curl, array( 
             CURLOPT_URL => $_SESSION["rapi"] . "/customerap/".$uno,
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

 
} 

/*=============================================*/
/*======== NEW  customer=============== */ 
/*=============================================*/
if(isset($_POST["newCustomerAgentePuerto"])){  
    $customer = new AjaxCustomer();  
    $customer -> ajaxNewCustomerAgentePuerto();  
}  
/*=============================================*/
/*======== NEW  customer=============== */ 
/*=============================================*/
if(isset($_POST["newCustomerAviso"])){  
    $customer = new AjaxCustomer();  
    $customer -> ajaxNewCustomerAviso();  
}  
/*=============================================*/
/*======== NEW  customer=============== */ 
/*=============================================*/
if(isset($_POST["newCustomer"])){  
    $customer = new AjaxCustomer();  
    $customer -> ajaxNewCustomer();  
}  
/*=============================================*/
/*======== OBT  customer=============== */ 
/*=============================================*/
if(isset($_POST["obtCustomer"])){  
    $customer = new AjaxCustomer();  
    $customer -> ajaxObtCustomer();  
}  

/*=============================================*/
/*======== OBT  customer=============== */ 
/*=============================================*/
if(isset($_POST["obtCustomerAgentePuerto"])){  
    $customer = new AjaxCustomer();  
    $customer -> ajaxObtCustomerAgentePuerto();  
}  
/*=============================================*/
/*======== OBT  customer=============== */ 
/*=============================================*/
if(isset($_POST["eliminaraCustomerAgentePuerto"])){  
    $customer = new AjaxCustomer();  
    $customer -> ajaxEliminaraCustomerAgentePuerto();  
}  
/*=============================================*/
/*======== ACT  customer=============== */ 
/*=============================================*/
if(isset($_POST["actCustomer"])){  
    $customer = new AjaxCustomer();  
    $customer -> ajaxActCustomer();  
}  
/*=============================================*/
/*======== ELI  customer=============== */ 
/*=============================================*/
if(isset($_POST["eliminarCustomer"])){  
    $customer = new AjaxCustomer();  
    $customer -> ajaxEliminarCustomer();  
}  
