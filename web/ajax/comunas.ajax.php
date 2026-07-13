<?php
session_start();
class AjaxComunas{



     /*=============================================
     NUEVA COMUNA
	=============================================*/	
	public function ajaxNuevaComuna(){

       

        $uno    = $_POST["codigo"];
        $dos    = $_POST["region"];
        $tres   = $_POST["provincia"];
        $cuatro = $_POST["comuna"];
        $cinco  = $_SESSION["idusuario"];

      
        $curl = curl_init();

        curl_setopt_array($curl, array(
          CURLOPT_URL => $_SESSION["rapi"] . '/comunas',
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS => 'codigo='.$uno .'&region='.$dos.'&provincia='.$tres.'&comuna='.$cuatro.'&usuario='.$cinco,
          CURLOPT_HTTPHEADER => array(
            'Authorization: Bearer ' . $_SESSION["token"]
          ),
        ));
        
        $response = curl_exec($curl);
        
        curl_close($curl);
        echo $response;
      
            
    }
    
  /*=============================================
  OBTENER PROVINCIA
	=============================================*/	
  public function ajaxObtenerComuna(){

    $uno    = $_POST["id"];


    $curl = curl_init();

    curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] . '/comunas/'.$uno,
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
  ACTUALIZAR comuna
	=============================================*/	
  public function ajaxActComuna(){

    $uno      = $_POST["codigo"];
    $dos      = $_POST["region"];
    $tres     = $_POST["provincia"];
    $cuatro   = $_POST["comuna"];
    $cinco    = $_POST["id"];
    $seis     = $_SESSION["idusuario"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/comunas/'.$cinco,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'PUT',
      CURLOPT_POSTFIELDS => 'codigo='.$uno.'&region='.$dos.'&provincia='.$tres.'&comuna='.$cuatro.'&usuario='.$seis,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));
    
    $response = curl_exec($curl);
    
    curl_close($curl);
    echo $response;


  }



     /*=============================================
  ELIMINAR PROVINCIA
	=============================================*/	
	public function ajaxEliminarComuna(){

		
		    $uno   = $_POST["id"];
		
        $curl = curl_init();

            curl_setopt_array($curl, array(
            CURLOPT_URL => $_SESSION["rapi"] . '/comunas/'.$uno,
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
  OBTENER PROVINCIA
	=============================================*/	
  public function  ajaxObtProvinciasRegion(){

 
      $curl = curl_init();
      curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/provincias',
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
                
      $array = json_decode($response, true);
      $respuesta="";    
      
      foreach ($array as $value) {
        
        if ($value["region"]==  $_POST["region"]){
          $respuesta = $respuesta . ' <option value="'.$value["codigo"].'">'.$value["nombre"].'</option>';
        }
        
                                                     
       }     
                                                 
      echo $respuesta;



}

    /*=============================================
  OBTENER COMUNAS PROVINCIA
	=============================================*/	
  public function  ajaxObtComunasProvincia(){

 
    $curl = curl_init();
    curl_setopt_array($curl, array(
    CURLOPT_URL =>  $_SESSION["rapi"] . '/comunas',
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
              
    $array = json_decode($response, true);
    $respuesta="";    
    
    foreach ($array as $value) {
      
      if ($value["provincia"]==  $_POST["provincia"]){
        $respuesta = $respuesta . ' <option value="'.$value["codigo"].'">'.$value["nombre"].'</option>';
      }
      
                                                   
     }     
                                               
    echo $respuesta;



}
  

}

/*=============================================
NUEVA comuna
=============================================*/	

if(isset($_POST["nuevaComuna"])){
  
   

	$comuna = new AjaxComunas();
	$comuna -> ajaxNuevaComuna();

}
/*=============================================
OBTENER comuna
=============================================*/	

if(isset($_POST["obtenerComuna"])){
  
	$comuna = new AjaxComunas();
	$comuna -> ajaxObtenerComuna();

}


/*=============================================
OBTENER comuna
=============================================*/	

if(isset($_POST["actComuna"])){
  
	$comuna = new AjaxComunas();
	$comuna -> ajaxActComuna();

}


/*=============================================
ELIMINAR comuna
=============================================*/	

if(isset($_POST["eliminarComuna"])){
  
	$comuna = new AjaxComunas();
	$comuna -> ajaxEliminarComuna();

}

/*=============================================
OBTENER PROVINCIAS REGION
=============================================*/	

if(isset($_POST["obtProvinciasRegion"])){
  
	$comunas = new AjaxComunas();
	$comunas -> ajaxObtProvinciasRegion();

}

/*=============================================
OBTENER COMUNAS PROVINCIAS
=============================================*/	

if(isset($_POST["obtComunasProvincia"])){
  
	$comunas = new AjaxComunas();
	$comunas -> ajaxObtComunasProvincia();

}
