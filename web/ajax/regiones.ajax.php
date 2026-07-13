<?php
// DEPRECATED: Reemplazado por Arquitectura V2
session_start();
class AjaxRegiones{ 



     /*=============================================
     NUEVA REGION
	=============================================*/	
	public function ajaxNuevaRegion(){

        $uno    = $_POST["codigo"];
        $dos    = $_POST["nombre"];
        $tres   = $_SESSION["idusuario"];

      
        $curl = curl_init();

        curl_setopt_array($curl, array(
          CURLOPT_URL => $_SESSION["rapi"] . '/regiones',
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
  OBTENER REGION
	=============================================*/	
  public function ajaxObtenerRegion(){

    $uno    = $_POST["id"];


    $curl = curl_init();

    curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] .  '/regiones/'.$uno,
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

    // BACKWARD COMPATIBILITY V1 -> V2
    $decoded = json_decode($response, true);
    if (isset($decoded['detalle']) && is_array($decoded['detalle']) && !isset($decoded['detalle'][0])) {
        $decoded['detalle'] = [$decoded['detalle']];
        $response = json_encode($decoded);
    }

    echo $response;


}


  /*=============================================
  ACTUALIZAR REGION
	=============================================*/	
  public function ajaxActRegion(){

    $uno      = $_POST["codigo"];
    $dos      = $_POST["nombre"];
    $tres     = $_POST["id"];
    $cuatro   = $_SESSION["idusuario"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/regiones/'.$tres,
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
  ELIMINAR REGION
	=============================================*/	
	public function ajaxEliminarRegion(){

		
		    $uno   = $_POST["id"];
		
        $curl = curl_init();

            curl_setopt_array($curl, array(
            CURLOPT_URL => $_SESSION["rapi"] . '/regiones/'.$uno,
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
NUEVA REGION
=============================================*/	

if(isset($_POST["nuevaRegion"])){
  
	$region = new AjaxRegiones();
	$region -> ajaxNuevaRegion();

}
/*=============================================
OBTENER REGION
=============================================*/	

if(isset($_POST["obtenerRegion"])){
  
	$region = new AjaxRegiones();
	$region -> ajaxObtenerRegion();

}


/*=============================================
OBTENER REGION
=============================================*/	

if(isset($_POST["actRegion"])){
  
	$region = new AjaxRegiones();
	$region -> ajaxActRegion();

}

/*=============================================
ELIMINAR REGION
=============================================*/	

if(isset($_POST["eliminarRegion"])){
  
	$region = new AjaxRegiones();
	$region -> ajaxEliminarRegion();

}