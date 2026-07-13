<?php  
session_start();  
  
class AjaxAgents{   
    /*=============================================  
    /*======== ELI  agents===============  
    =============================================*/  
    public function ajaxEliminarAgents(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/agents/".$uno,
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
    /*======== ACT  agents===============  
    =============================================*/  
    public function ajaxActAgents(){  
  
        $razonsocial =  $_POST["razonsocial"];  
        $rut =  $_POST["rut"];  
        $direccion =  $_POST["direccion"];  
        $representante =  $_POST["representante"];  
        $fono1 =  $_POST["fono1"];  
        $correo =  $_POST["correo"];  
        $region =  $_POST["region"];  
        $comuna =  $_POST["comuna"];  
        $id =  $_POST["id"];  
        $usuario =  $_SESSION["idusuario"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/agents/".$id,
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'PUT',
          CURLOPT_POSTFIELDS =>'razonsocial='. $razonsocial.'&rut='. $rut.'&direccion='. $direccion.'&representante='. $representante.'&fono1='. $fono1.'&correo='. $correo.'&region='. $region.'&comuna='. $comuna.'&id='. $id.'&usuario='. $usuario,
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 

  
 }  
    /*=============================================  
    /*======== OBT  agents===============  
    =============================================*/  
    public function ajaxObtAgents(){  
  
     $uno =  $_POST["id"]; 

     $curl = curl_init();  
  
     curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/agents/".$uno,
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
    /*======== OBT  agents INST===============  
    =============================================*/  
    public function ajaxObtAgentsInst(){  

     
  
        $uno =  $_POST["puerto"]; 
        $dos =  $_POST["exportador"]; 

        echo "-".$_SESSION["token"]."-";
   
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . '/agentsinst', 
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS =>'puerto='. $uno.'&exportador='. $dos.'&usuario='.$_SESSION["idusuario"],
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 

      
         }    
    /*=============================================  
    /*======== NUEVA  agents===============  
    =============================================*/  
    public function ajaxNewAgents(){  

      
  
        $razonsocial =  $_POST["razonsocial"];  
        $rut =  $_POST["rut"];  
        $direccion =  $_POST["direccion"];  
        $representante =  $_POST["representante"];  
        $fono1 =  $_POST["fono1"];  
        $correo =  $_POST["correo"];  
        $region =  $_POST["region"];  
        $comuna =  $_POST["comuna"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . '/agents', 
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS =>'razonsocial='. $razonsocial.'&rut='. $rut.'&direccion='. $direccion.'&representante='. $representante.'&fono1='. $fono1.'&correo='. $correo.'&region='. $region.'&comuna='. $comuna.'&usuario='.$_SESSION["idusuario"],
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 

 }  
 

   /*=============================================  
    /*======== ACT  pass agent ===============  
    =============================================*/  
    public function ajaxActAgentsPass(){  
  
        $id =  $_POST["id"];  
        $user =  $_POST["user"];  
        $pass =  $_POST["pass"];  
        $codigo =  $_POST["codigo"];  
        $usuario =  $_SESSION["idusuario"];  
  
        $curl = curl_init();   
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/agentspass/".$id,
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'PUT',
          CURLOPT_POSTFIELDS =>'id='. $id.'&user='. $user.'&pass='. $pass.'&codigo='. $codigo.'&usuario='. $usuario,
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
/*======== NEW  agents=============== */ 
/*=============================================*/
if(isset($_POST["newAgents"])){  
    $agents = new AjaxAgents();  
    $agents -> ajaxNewAgents();  
}  
/*=============================================*/
/*======== OBT  agents=============== */ 
/*=============================================*/
if(isset($_POST["obtAgents"])){  
    $agents = new AjaxAgents();  
    $agents -> ajaxObtAgents();  
}  
/*==============================================*/
/*======== OBT  agents instructivo ============= */ 
/*==============================================*/
if(isset($_POST["obtAgentsInst"])){  
    $agents = new AjaxAgents();  
    $agents -> ajaxObtAgentsInst();  
} 
/*=============================================*/
/*======== ACT  agents=============== */ 
/*=============================================*/
if(isset($_POST["actAgents"])){  
    $agents = new AjaxAgents();  
    $agents -> ajaxActAgents();  
}  
/*=============================================*/
/*======== ELI  agents=============== */ 
/*=============================================*/
if(isset($_POST["eliminarAgents"])){  
    $agents = new AjaxAgents();  
    $agents -> ajaxEliminarAgents();  
}  

/*=============================================*/
/*======== ACT  AGENTS PASS =============== */ 
/*=============================================*/
if(isset($_POST["actAgentsPass"])){  
    $agents = new AjaxAgents();  
    $agents -> ajaxActAgentsPass();  
}  