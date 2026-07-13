<?php
// DEPRECATED: Reemplazado por Arquitectura V2
session_start();
class AjaxViaTransporte{



     /*=============================================
     NUEVO 
	=============================================*/	
	public function ajaxNuevoViat(){
        
       
        $uno    = $_POST["codigo"];
        $dos    = $_POST["nombre"];
        $tres   = $_SESSION["idusuario"];
        
      
      
        $curl = curl_init();

        curl_setopt_array($curl, array(
          CURLOPT_URL => $_SESSION["rapi"] . '/viatransporte',
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS => 'codigo='.$uno .'&nombre='.$dos.'&usuario='.$tres,
          CURLOPT_HTTPHEADER => array(
            'Authorization: Bearer ' . $_SESSION["token"]
          ),
        ));
        
        $response = curl_exec($curl);
        
        curl_close($curl);
        echo $response;
            
    }
    
  /*=============================================
  OBTENER 
	=============================================*/	
  public function ajaxObtenerViat(){

    $uno    = $_POST["id"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] . '/viatransporte/'.$uno,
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
    
    // Adaptador V2 -> V1
    $json = json_decode($response, true);
    if(isset($json['detalle']) && is_array($json['detalle'])) {
        if(array_keys($json['detalle']) !== range(0, count($json['detalle']) - 1)) {
            $json['detalle'] = [$json['detalle']];
        }
        echo json_encode($json);
    } else {
        echo $response;
    }


}


  /*=============================================
  ACTUALIZAR 
	=============================================*/	
  public function ajaxActViat(){

    $uno      = $_POST["codigo"];
    $dos      = $_POST["nombre"];
    $tres     = $_POST["id"];
    $cuatro   = $_SESSION["idusuario"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/viatransporte/'.$tres,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'PUT',
      CURLOPT_POSTFIELDS => 'codigo='.$uno.'&nombre='.$dos.'&usuario='.$cuatro,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));
    
    $response = curl_exec($curl);
    
    curl_close($curl);
    echo $response;


  }



     /*=============================================
  ELIMINAR 
	=============================================*/	
	public function ajaxEliminarViat(){

		
		    $uno   = $_POST["id"];
		
        $curl = curl_init();

            curl_setopt_array($curl, array(
            CURLOPT_URL => $_SESSION["rapi"] . '/viatransporte/'.$uno,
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

/*=============================================
NUEVA 
=============================================*/	

if(isset($_POST["nuevoViat"])){
  
	$viat = new AjaxViaTransporte();
	$viat -> ajaxNuevoViat();

}
/*=============================================
OBTENER CARGO
=============================================*/	

if(isset($_POST["obtenerViat"])){
  
	$viat = new AjaxViaTransporte();
	$viat -> ajaxObtenerViat();

}


/*=============================================
ACT
=============================================*/	

if(isset($_POST["actViat"])){
  
	$viat = new AjaxViaTransporte();
	$viat -> ajaxActViat();

}

/*=============================================
ELIMINAR 
=============================================*/	

if(isset($_POST["eliminarViat"])){
  
	$viat = new AjaxViaTransporte();
	$viat -> ajaxEliminarViat();

}