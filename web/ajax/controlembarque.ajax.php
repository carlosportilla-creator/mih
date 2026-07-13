<?php  
session_start();  
  
class AjaxControlembarque{   
    /*=============================================  
    /*======== ELI  controlembarque===============  
    =============================================*/  
    public function ajaxEliminarControlembarque(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/controlembarque/".$uno,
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
    /*======== ELI  controlembarque===============  
    =============================================*/  
    public function ajaxEliminarControlembarqueDet(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/controlembarquedet/".$uno,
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
    /*======== ACT  controlembarque===============  
    =============================================*/  
    public function ajaxActControlembarquedet(){  
  
        $codigovariedad =  $_POST["codigovariedad"];  
        $codigoarancel =  $_POST["codigoarancel"];  
        $especie =  $_POST["especie"];  
        $numerodepallet =  $_POST["numerodepallet"];  
        $secuenciapallet =  $_POST["secuenciapallet"];  
        $codigobasepallet =  $_POST["codigobasepallet"];  
        $descripcionbasepallet =  $_POST["descripcionbasepallet"];  
        $unidades =  $_POST["unidades'"];
        $calibre =  $_POST["calibre"];
        $categoria =  $_POST["categoria"];
        $kilosnc =  $_POST["kilosnc"];
        $kilosbc =  $_POST["kilosbc"];
        $contenedor =  $_POST["contenedor"];
        $sellocia =  $_POST["sellocia"];
        $noac =  $_POST["noac"];
        $termografo =  $_POST["termografo"];
        $id =  $_POST["id"];  
        $usuario =  $_SESSION["idusuario"];  

  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/controlembarquedet/".$id,
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'PUT',
          CURLOPT_POSTFIELDS =>'codigovariedad='. $codigovariedad.'&codigoarancel='. $codigoarancel.'&especie='. $especie.'&numerodepallet='. $numerodepallet.'&secuenciapallet='. $secuenciapallet.'&codigobasepallet='. $codigobasepallet.'&descripcionbasepallet='. $descripcionbasepallet.
          '&unidades='. $unidades. '&calibre='. $calibre. '&categoria='. $categoria. '&kilosnc='. $kilosnc. '&kilosbc='. $kilosbc.'&contenedor ='. $contenedor . '&sellocia='. $sellocia . '&noac='. $noac . '&termografo='. $termografo. '&id='. $id.'&usuario='. $usuario,
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 
  
 }  
      /*=============================================  
    /*======== ACT  controlembarque===============  
    =============================================*/  
    public function ajaxActControlembarque(){  
  
        

       
        $foliosag =  $_POST["foliosag"];  
        $guiadespacho =  $_POST["guiadespacho"];  
        $descripcioninspeccion =  $_POST["descripcioninspeccion"];  
        $tipocarga =  $_POST["tipocarga"];  
        $patente =  $_POST["patente"];  
        $fecha =  $_POST["fecha"];  
        $hora =  $_POST["hora"];  
        $pallets =  $_POST["pallets"];  
        $totalkn =  $_POST["totalkn"];
        $cajas =  $_POST["cajas"];
        $totalkb =  $_POST["totalkb"];
        $contenedor =  $_POST["contenedor"];
        $sellocia =  $_POST["sellocia"];
        $sellousda =  $_POST["sellousda"];
        $noac =  $_POST["noac"];
        $id =  $_POST["id"];  
        $usuario =  $_SESSION["idusuario"];  

        echo "aca";
 
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/controlembarque/".$id,
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'PUT',
          CURLOPT_POSTFIELDS =>'foliosag='. $foliosag. '&guiadespacho='. $guiadespacho .'&descripcioninspeccion='. $descripcioninspeccion.'&tipocarga='. $tipocarga.'&patente='. $patente.'&fecha='. $fecha.'&hora='. $hora.'&pallets='. $pallets.
          '&totalkn='. $totalkn. '&cajas='. $cajas. '&totalkb='. $totalkb. '&contenedor='. $contenedor. '&sellocia='. $sellocia.'&sellousda='. $sellousda. '&noac='. $noac. '&id='. $id.'&usuario='. $usuario,
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 

      echo "0000";
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 
  
 }  
    /*=============================================  
    /*======== OBT  controlembarque===============  
    =============================================*/  
    public function ajaxObtControlembarque(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/controlembarque/".$uno,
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
    /*======== NUEVA  controlembarque===============  
    =============================================*/  
    public function ajaxNewControlembarque(){  
  
        $referencia =  $_POST["referencia"];  
        $dus =  $_POST["dus"];  
        $guia =  $_POST["guia"];
        $instructivo =  $_POST["instructivo"];  
       
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . '/controlembarque', 
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS =>'referencia='. $referencia.'&dus='. $dus.'&guia='. $guia .'&instructivo='. $instructivo .'&usuario='.$_SESSION["idusuario"],
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 
  
 }  
 
 
   /*=============================================
  OBTENER  DETALLE CABECERA
	=============================================*/	
    public function ajaxObtenerDetCab(){

        $uno    = $_POST["id"];
    
       
        $curl = curl_init();
     
        curl_setopt_array($curl, array(
        CURLOPT_URL => $_SESSION["rapi"] .  '/controldet/'.$uno,  
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_HTTPHEADER => array(
          'Authorization: Bearer ' . $_SESSION["token"]
        ),
        ));
      
        
        $response = curl_exec($curl);
    
        curl_close($curl);
        echo $response;
    
    
    }

       /*=============================================
ACTUALIZAR ESTADO
	=============================================*/	
    public function ajaxActCuadrado(){

        $uno    = $_POST["id"];
    
       
        $curl = curl_init();
     
        curl_setopt_array($curl, array(
        CURLOPT_URL => $_SESSION["rapi"] .  '/actcuadrado/'.$uno,  
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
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
/*======== NEW  controlembarque=============== */ 
/*=============================================*/
if(isset($_POST["newControlembarque"])){  
    $controlembarque = new AjaxControlembarque();  
    $controlembarque -> ajaxNewControlembarque();  
}  
/*=============================================*/
/*======== OBT  controlembarque=============== */ 
/*=============================================*/
if(isset($_POST["obtControlembarque"])){  
    $controlembarque = new AjaxControlembarque();  
    $controlembarque -> ajaxObtControlembarque();  
}  
/*=============================================*/
/*======== ACT  controlembarque=============== */ 
/*=============================================*/
if(isset($_POST["actControlembarque"])){  
  
    $controlembarque = new AjaxControlembarque();  
    $controlembarque -> ajaxActControlembarque();  
}  
/*=============================================*/
/*======== ACT  controlembarque=============== */ 
/*=============================================*/
if(isset($_POST["actControlembarquedet"])){  
    $controlembarque = new AjaxControlembarque();  
    $controlembarque -> ajaxActControlembarquedet();  
}  
/*=============================================*/
/*======== ELI  controlembarque=============== */ 
/*=============================================*/
if(isset($_POST["eliminarControlembarque"])){  
    $controlembarque = new AjaxControlembarque();  
    $controlembarque -> ajaxEliminarControlembarque();  
}  


/*=============================================
OBTENER items
=============================================*/	

if(isset($_POST["obtenerDetCab"])){
  
	$dus = new AjaxControlembarque();
	$dus -> ajaxObtenerDetCab();

}

/*=============================================*/
/*======== ELI  controlembarque=============== */ 
/*=============================================*/
if(isset($_POST["eliminarControlembarqueDet"])){  
    $controlembarque = new AjaxControlembarque();  
    $controlembarque -> ajaxEliminarControlembarqueDet();  
}  


/*=============================================*/
/*======== ELI  controlembarque=============== */ 
/*=============================================*/
if(isset($_POST["actCuadrado"])){  
    $controlembarque = new AjaxControlembarque();  
    $controlembarque -> ajaxActCuadrado();  
}  
