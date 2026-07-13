<?php
session_start();
class AjaxEV{



     /*=============================================
     NUEVA EV
	=============================================*/	
	public function ajaxNuevaEV(){

        $uno     = $_POST["codigo"];
        $dos     = $_POST["codigosiz"];
        $tres    = $_SESSION["idusuario"];
        $cuatro  = $_POST["codigosaam"];
        $cinco   = $_POST["tipo"];
        $seis    = $_POST["indice"];
        $siete   = $_POST["descripcion"];
        $ocho    = $_POST["descripcioningl"];
        $nueve   = $_POST["nombreCientifico"];
        $diez   = $_POST["codigoArancel"];
        $once   = $_POST["unidad"];
        $doce   = $_POST["carozo"];
        $trece  = $_POST["vino"];

        
      
      
        $curl = curl_init();

        curl_setopt_array($curl, array(
          CURLOPT_URL => $_SESSION["rapi"] . '/especies',
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS => 'codigo='.$uno .'&codigosiz='.$dos.'&usuario='.$tres .'&codigosaam='.$cuatro .'&tipo='.$cinco .'&indice='.$seis 
                                .'&descripcion='.$siete .'&descripcioningl='.$ocho .'&nombrecientifico='.$nueve .'&codigoarancel='.$diez 
                                .'&unidad='.$once.'&carozo='.$doce .'&vino='.$trece,
          CURLOPT_HTTPHEADER => array(
                                  'Authorization: Bearer ' . $_SESSION["token"]
          ),
        ));
        
        $response = curl_exec($curl);
        
        curl_close($curl);
        echo $response;
            
    }
    
  /*=============================================
  OBTENER ESPECIE
	=============================================*/	
  public function ajaxObtenerEspecie(){

    $uno    = $_POST["id"];

   
    $curl = curl_init();

    curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] . '/especies/'.$uno,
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
  ACTUALIZAR ESPECIE
	=============================================*/	
  public function ajaxActEspecie(){

    $uno      = $_POST["codigo"];
    $dos      = $_POST["codigosizeal"];
    $tres     = $_POST["id"];
    $cinco    = $_POST["codigosaam"];
    $seis     = $_POST["tipo"];
    $siete    = $_POST["indice"];
    $ocho     = $_POST["descripcion"];
    $nueve    = $_POST["descripcioningles"];
    $diez     = $_POST["nombrecientifico"];
    $once     = $_POST["codigoarancel"];
    $doce     = $_POST["unidadmedida"];
    $trece    = $_POST["carozo"];
    $cato     = $_POST["tratamientovino"];
    $cuatro   = $_SESSION["idusuario"];


   
   
    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/especies/'.$tres,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'PUT',
      CURLOPT_POSTFIELDS => 'codigo='.$uno.'&codigosizeal='.$dos.'&usuario='.$cuatro .'&codigosaam='.$cinco .'&tipo='.$seis .'&indice='.$siete .
                            '&descripcion='.$ocho . '&descripcioningles='.$nueve .'&nombrecientifico='.$diez .'&codigoarancel='.$once . 
                            '&unidadmedida='.$doce .  '&carozo='.$trece .  '&tratamientovino='.$cato,
       CURLOPT_HTTPHEADER => array(
                              'Authorization: Bearer ' . $_SESSION["token"]
       ),
    ));
    
    $response = curl_exec($curl);
    
    curl_close($curl);
    echo $response;


  }



     /*=============================================
  ELIMINAR ESPECIE
	=============================================*/	
	public function ajaxEliminarEspecie(){

		
		    $uno   = $_POST["id"];
		
        $curl = curl_init();

            curl_setopt_array($curl, array(
            CURLOPT_URL => $_SESSION["rapi"] . '/especies/'.$uno,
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
NUEVA EV
=============================================*/	

if(isset($_POST["nuevaEV"])){
  
	$ev = new AjaxEV();
	$ev -> ajaxNuevaEV();

}
/*=============================================
OBTENER ESPECIE
=============================================*/	

if(isset($_POST["obtenerEspecie"])){
  
	$ev = new AjaxEV();
	$ev -> ajaxObtenerEspecie();

}


/*=============================================
OBTENER ESPECIE
=============================================*/	

if(isset($_POST["actEspecie"])){
  
	$ev = new AjaxEV();
	$ev -> ajaxActEspecie();

}

/*=============================================
ELIMINAR ESPECIE
=============================================*/	

if(isset($_POST["eliminarEspecie"])){
  
	$region = new AjaxEV();
	$region -> ajaxEliminarEspecie();

}