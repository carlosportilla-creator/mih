<?php
session_start();
class AjaxCarga{


     /*=============================================
     CREAR CABECERA
	 =============================================*/	
	public function ajaxCargaCab(){

         echo "entro"; 

    }

}


/*=============================================
CREAR CABECERA
=============================================*/	

if(isset($_POST["cargaCab"])){
  
	$carga = new AjaxCargos();
	$carga -> ajaxCargaCab();

}