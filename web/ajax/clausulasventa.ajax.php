<?php
session_start();
class AjaxClausulasventa{



     /*=============================================
     NUEVO 
	=============================================*/	
	public function ajaxNuevoClausulasventa(){
        
       
        $uno    = $_POST["codigo"];
        $dos    = $_POST["nombre"];
        $tres   = $_SESSION["idusuario"];
        
      
      
        $curl = curl_init();

        curl_setopt_array($curl, array(
          CURLOPT_URL => $_SESSION["rapi"] . '/clausulasventa',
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
  public function ajaxObtenerClausulasV(){

    $uno    = $_POST["id"];


    $curl = curl_init();

    curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] . '/clausulasventa/'.$uno,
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
  ACTUALIZAR 
  =============================================*/	
  public function ajaxActClausulasV(){

    $uno      = $_POST["codigo"];
    $dos      = $_POST["nombre"];
    $tres     = $_POST["id"];
    $cuatro   = $_SESSION["idusuario"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/clausulasventa/'.$tres,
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
	public function ajaxEliminarClausulasV(){

		
		    $uno   = $_POST["id"];
		
        $curl = curl_init();

            curl_setopt_array($curl, array(
            CURLOPT_URL => $_SESSION["rapi"] . '/clausulasventa/'.$uno,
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

if(isset($_POST["nuevoClausulasV"])){
  
	$clausulasv = new AjaxClausulasventa();
	$clausulasv -> ajaxNuevoClausulasventa();

}
/*=============================================
OBTENER 
=============================================*/	

if(isset($_POST["obtenerClausulasV"])){
  
	$clausulasv = new AjaxClausulasventa();
	$clausulasv -> ajaxObtenerClausulasV();

}


/*=============================================
ACT
=============================================*/	

if(isset($_POST["actClausulasV"])){
  
	$clausulasv = new AjaxClausulasventa();
	$clausulasv -> ajaxActClausulasV();

}

/*=============================================
ELIMINAR 
=============================================*/	

if(isset($_POST["eliminarClausulasV"])){
  
	$clausulasv = new AjaxClausulasventa();
	$clausulasv -> ajaxEliminarClausulasV();

}