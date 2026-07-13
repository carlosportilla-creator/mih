<?php
session_start();
class AjaxMenu{ 



     /*=============================================
     NUEVA MENU
	=============================================*/	
	public function ajaxNuevoMenu(){

        $uno    = $_POST["nombre"];
        $dos    = $_POST["padre"];
        $tres   = $_SESSION["idusuario"];
        $cuatro = $_POST["icono"];
        $cinco  = $_POST["titulo"];

      
        $curl = curl_init();

        curl_setopt_array($curl, array(
          CURLOPT_URL => $_SESSION["rapi"] . '/menu',
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS => 'nombre='.$uno .'&padre='.$dos.'&usuario='.$tres.'&icono='.$cuatro.'&titulo='.$cinco,
          CURLOPT_HTTPHEADER => array(
            'Authorization: Bearer ' . $_SESSION["token"]
          ),
        ));
        
        $response = curl_exec($curl);
        
        curl_close($curl);
        echo $response;
            
    }
    
  /*=============================================
  OBTENER MENU
	=============================================*/	
  public function ajaxObtenerMenu(){

    $uno    = $_POST["id"];


    $curl = curl_init();

    curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] .  '/menu/'.$uno,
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
  ACTUALIZAR MENU
	=============================================*/	
  public function ajaxActMenu(){

    $uno      = $_POST["nombre"];
    $dos      = $_POST["padre"];
    $tres     = $_POST["id"];
    $cuatro   = $_SESSION["idusuario"];
    $cinco    = $_POST["icono"];
    $seis     = $_POST["titulo"];
    $siete    = $_POST["orden"];


    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/menu/'.$tres,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'PUT',
      CURLOPT_POSTFIELDS => 'nombre='.$uno.'&padre='.$dos.'&usuario='.$cuatro.'&icono='.$cinco.'&titulo='.$seis .'&orden='.$siete,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));
    
    $response = curl_exec($curl);
    
    curl_close($curl);
    echo $response;


  }



     /*=============================================
  ELIMINAR MENU
	=============================================*/	
	public function ajaxEliminarMenu(){

		
		    $uno   = $_POST["id"];
		
        $curl = curl_init();

            curl_setopt_array($curl, array(
            CURLOPT_URL => $_SESSION["rapi"] . '/menu/'.$uno,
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
NUEVO MENU
=============================================*/	

if(isset($_POST["nuevoMenu"])){
  
	$menu = new AjaxMenu();
	$menu -> ajaxNuevoMenu();

}
/*=============================================
OBTENER MENU
=============================================*/	

if(isset($_POST["obtenerMenu"])){
  
	$menu = new AjaxMenu();
	$menu -> ajaxObtenerMenu();

}


/*=============================================
OBTENER MENU
=============================================*/	

if(isset($_POST["actMenu"])){
  
	$menu = new AjaxMenu();
	$menu -> ajaxActMenu();

}

/*=============================================
ELIMINAR MENU
=============================================*/	

if(isset($_POST["eliminarMenu"])){
  
	$menu = new AjaxMenu();
	$menu -> ajaxEliminarMenu();

}