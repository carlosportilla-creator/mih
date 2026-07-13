<?php
session_start();
class AjaxOrdenTrabajo{ 



   /*=============================================
     NUEVO 
	=============================================*/	
	public function ajaxNuevoInstOT(){

    $uno    = $_POST["id"];
    $tres   = $_SESSION["idusuario"];

  
    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/instructivo',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS => 'ot='.$uno.'&usuario='.$tres,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));
    
    $response = curl_exec($curl);
    
    curl_close($curl);
    echo $response;
        
}

     /*=============================================
     NUEVO OT
	=============================================*/	
	public function ajaxNuevoOrdenTrabajo(){

        $uno     = $_POST["tipo"];
        $dos     = $_POST["operador"];
        $tres    = $_SESSION["idusuario"];
        $cuatro  = $_POST["tipoviaje"];
        $cinco   = $_POST["nave"];
        $seis    = $_POST["puertoembarque"];
        $siete   = $_POST["puertodestino"];
        $ocho    = $_POST["compania"];
        $nueve   = $_POST["obs"];
     

      
        $curl = curl_init();

        curl_setopt_array($curl, array(
          CURLOPT_URL => $_SESSION["rapi"] . '/ordentrabajo',
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS => 'tipo='.$uno.'&usuario='.$tres.'&operador='.$dos.'&tipoviaje='.$cuatro.'&nave='.$cinco.'&puertoembarque='.$seis.'&puertodestino='.$siete.'&compania='.$ocho.'&obs='.$nueve,
          CURLOPT_HTTPHEADER => array(
            'Authorization: Bearer ' . $_SESSION["token"]
          ),
        ));
        
        $response = curl_exec($curl);
        
        curl_close($curl);
        echo $response;
            
    }

    
         /*=============================================
     NUEVO OT DETALLE
	=============================================*/	
	public function ajaxNuevoOrdenTrabajoDet(){

    $tipo   = $_POST["tipo"];
    $ot     = $_POST["ot"];
    $codigo = $_POST["codigo"];
    $manifiesto = $_POST["manifiesto"];
   
 

  
    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/ordentrabajodet',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS => 'tipo='.$tipo.'&ot='.$ot.'&codigo='.$codigo .'&manifiesto='.$manifiesto,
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
  public function ajaxObtenerOrdenTrabajo(){

    $uno    = $_POST["id"];


    $curl = curl_init();

    curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] .  '/ordentrabajo/'.$uno,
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
  OBTENER  
	=============================================*/	
  public function ajaxObtenerInstructivosOT(){

    $uno    = $_POST["id"];


    $curl = curl_init();

    curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] .  '/instructivo/'.$uno,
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
  public function ajaxActOrdenTrabajo(){

        $operador =  $_POST["operador"];  
        $tipoviaje =  $_POST["tipoviaje"];  
        $nave =  $_POST["nave"];  
        $obs =  $_POST["obs"];  
        $id =  $_POST["id"];  
        $usuario =  $_SESSION["idusuario"];  

        

        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . '/ordentrabajo/'.$id,
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'PUT',
          CURLOPT_POSTFIELDS =>'operador='. $operador.'&tipoviaje='. $tipoviaje.'&nave='. $nave.'&obs='. $obs.'&id='. $id.'&usuario='. $usuario,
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
	public function ajaxEliminarOrdenTrabajo(){

		
		    $uno   = $_POST["id"];
		
        $curl = curl_init();

            curl_setopt_array($curl, array(
            CURLOPT_URL => $_SESSION["rapi"] . '/ordentrabajo/'.$uno,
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


  public function ajaxModManifiesto(){
    $id         =  $_POST["id"];  
    $manifiesto =  $_POST["manifiesto"];  
    $ot =  $_POST["ot"];  
  
    $curl = curl_init();  

    curl_setopt_array($curl, array( 
      CURLOPT_URL => $_SESSION["rapi"] . '/modmanifiesto/'.$id,
      CURLOPT_RETURNTRANSFER => true, 
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'PUT',
      CURLOPT_POSTFIELDS =>'manifiesto='. $manifiesto . '&ot='.$ot. '&usuario='. $usuario,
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
NUEVO OT
=============================================*/	
if(isset($_POST["modManifiesto"])){
  
	$ordenTrabajo = new AjaxOrdenTrabajo();
	$ordenTrabajo -> ajaxModManifiesto();

}
/*=============================================
NUEVO OT
=============================================*/	
if(isset($_POST["nuevoOrdenTrabajo"])){
  
	$ordenTrabajo = new AjaxOrdenTrabajo();
	$ordenTrabajo -> ajaxNuevoOrdenTrabajo();

}

/*===============================================
NUEVO DET=> PUERTO DESTINO/EMBARQUE & COMPANIA
=================================================*/	
if(isset($_POST["nuevoOrdenTrabajoDet"])){
  
	$ordenTrabajo = new AjaxOrdenTrabajo();
	$ordenTrabajo -> ajaxNuevoOrdenTrabajoDet();

}

/*=============================================
OBTENER 
=============================================*/	

if(isset($_POST["obtenerOrdenTrabajo"])){
  
	$ordenTrabajo = new AjaxOrdenTrabajo();
	$ordenTrabajo -> ajaxObtenerOrdenTrabajo();

}

/*=============================================
OBTENER INTR
=============================================*/	

if(isset($_POST["obtenerInstructivosOT"])){
  
	$ordenTrabajo = new AjaxOrdenTrabajo();
	$ordenTrabajo -> ajaxObtenerInstructivosOT();

}


/*=============================================
ACTUALIZAR
=============================================*/	

if(isset($_POST["actOrdenTrabajo"])){
  
	$ordenTrabajo = new AjaxOrdenTrabajo();
	$ordenTrabajo -> ajaxActOrdenTrabajo();

}

/*=============================================
ELIMINAR 
=============================================*/	

if(isset($_POST["eliminarOrdenTrabajo"])){
  
	$ordenTrabajo = new AjaxOrdenTrabajo();
	$ordenTrabajo -> ajaxEliminarOrdenTrabajo();

}

/*=============================================
NUEVO INTRS
=============================================*/	

if(isset($_POST["nuevoInstOT"])){
  
	$ordenTrabajo = new AjaxOrdenTrabajo();
	$ordenTrabajo -> ajaxNuevoInstOT();

}