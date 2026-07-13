<?php
session_start();
class AjaxPaginas{ 



     /*=============================================
     NUEVA MENU
	=============================================*/	
	public function ajaxNuevaPagina(){

        $uno     = $_POST["nombre"];
        $dos     = $_POST["url"];
        $tres    = $_SESSION["idusuario"];
        $cuatro  = $_POST["menu"];

      
        $curl = curl_init();

        curl_setopt_array($curl, array(
          CURLOPT_URL => $_SESSION["rapi"] . '/paginas',
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS => 'nombre='.$uno .'&url='.$dos.'&usuario='.$tres .'&menu='.$cuatro,
          CURLOPT_HTTPHEADER => array(
            'Authorization: Bearer ' . $_SESSION["token"]
          ),
        ));
        
        $response = curl_exec($curl);
        
        curl_close($curl);
        echo $response;
            
    }
    
  /*=============================================
  OBTENER PAGINA
	=============================================*/	
  public function ajaxObtenerPagina(){

    $uno    = $_POST["id"];


    $curl = curl_init();

    curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] .  '/paginas/'.$uno,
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
  ACTUALIZAR PAGINA
	=============================================*/	
  public function ajaxActPagina(){

    $uno      = $_POST["nombre"];
    $dos      = $_POST["url"];
    $tres     = $_POST["id"];
    $cuatro   = $_SESSION["idusuario"];
    $cinco    = $_POST["menu"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/paginas/'.$tres,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'PUT',
      CURLOPT_POSTFIELDS => 'nombre='.$uno.'&url='.$dos.'&usuario='.$cuatro .'&menu='.$cinco,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));
    
    $response = curl_exec($curl);
    
    curl_close($curl);
    echo $response;


  }



     /*=============================================
  ELIMINAR PAGINA
	=============================================*/	
	public function ajaxEliminarPagina(){

		
		    $uno   = $_POST["id"];
		
        $curl = curl_init();

            curl_setopt_array($curl, array(
            CURLOPT_URL => $_SESSION["rapi"] . '/paginas/'.$uno,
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
NUEVA PAGINA
=============================================*/	

if(isset($_POST["nuevaPagina"])){
  
	$pagina = new AjaxPaginas();
	$pagina -> ajaxNuevaPagina();

}
/*=============================================
OBTENER PAGINA
=============================================*/	

if(isset($_POST["obtenerPagina"])){
  
	$pagina = new AjaxPaginas();
	$pagina -> ajaxObtenerPagina();

}


/*=============================================
ACT PAGINA
=============================================*/	

if(isset($_POST["actPagina"])){
  
	$paginas = new AjaxPaginas();
	$paginas -> ajaxActPagina();

}

/*=============================================
ELIMINAR PAGINA
=============================================*/	

if(isset($_POST["eliminarPagina"])){
  
	$pagina = new AjaxPaginas();
	$pagina -> ajaxEliminarPagina();

}