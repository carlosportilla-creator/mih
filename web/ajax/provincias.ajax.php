<?php
session_start();
class AjaxProvincias{

 

     /*=============================================
     NUEVA PROVINCIA
	=============================================*/	
	public function ajaxNuevaProvincia(){

       

        $uno    = $_POST["codigo"];
        $dos    = $_POST["region"];
        $tres   = $_POST["provincia"];
        $cuatro = $_SESSION["idusuario"];

      
        $curl = curl_init();

        curl_setopt_array($curl, array(
          CURLOPT_URL => $_SESSION["rapi"] . '/provincias',
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS => 'codigo='.$uno .'&region='.$dos.'&provincia='.$tres.'&usuario='.$cuatro,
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
  public function ajaxObtenerProvincia(){

    $uno    = $_POST["id"];


    $curl = curl_init();

    curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] . '/provincias/'.$uno,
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
  ACTUALIZAR PROVINCIA
	=============================================*/	
  public function ajaxActProvincia(){

    $uno      = $_POST["codigo"];
    $dos      = $_POST["region"];
    $tres     = $_POST["provincia"];
    $cuatro   = $_POST["id"];
    $cinco    = $_SESSION["idusuario"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/provincias/'.$cuatro,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'PUT',
      CURLOPT_POSTFIELDS => 'codigo='.$uno.'&region='.$dos.'&provincia='.$tres.'&usuario='.$cinco,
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
	public function ajaxEliminarProvincia(){

		
		    $uno   = $_POST["id"];
		
        $curl = curl_init();

            curl_setopt_array($curl, array(
            CURLOPT_URL => $_SESSION["rapi"] . '/provincias/'.$uno,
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
NUEVA PROVINCI
=============================================*/	

if(isset($_POST["nuevaProvincia"])){
  
   

	$provincia = new AjaxProvincias();
	$provincia -> ajaxNuevaProvincia();

}
/*=============================================
OBTENER REGION
=============================================*/	

if(isset($_POST["obtenerProvincia"])){
  
	$provincia = new AjaxProvincias();
	$provincia -> ajaxObtenerProvincia();

}


/*=============================================
OBTENER PROVINCIA
=============================================*/	

if(isset($_POST["actProvincia"])){
  
	$provincia = new AjaxProvincias();
	$provincia -> ajaxActProvincia();

}


/*=============================================
ELIMINAR PROVINCIA
=============================================*/	

if(isset($_POST["eliminarProvincia"])){
  
	$provincia = new AjaxProvincias();
	$provincia -> ajaxEliminarProvincia();

}
