<?php  
require_once "ControladorBase.php";
require_once "modelo/status.modelo.php";
require_once "Log.php"; 
  
class Status extends ControladorBase{   


    
	public function update($datos){
      
        $datos = array("id"=>$_POST["id"],
            "id"=>$_POST["id"],
            "tipo"=>$_POST["tipo"],
            "status"=>$_POST["status"],
            "usuario"=>$_POST["usuario"] 
        );
         $tabla="";

		 if ($_POST["tipo"]=="1"){$tabla="dus"; }

       
		 $update = ModeloStatus::update($tabla, $datos);
		
		 if($update == "ok"){

			 	$json = array(
					        	 	"status"=>200,
						    		"detalle"=>"Registro exitoso,  ha sido actualizado"
						    	);

						    	echo json_encode($json, true);

						    	return;

		 }
                          


	}


	}    