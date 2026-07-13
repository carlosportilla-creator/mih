<?php 

require_once "conexion.php";

class ModeloUsuariosPaginas{

      
	  /*=============================================
	Creación de un usuario
	=============================================*/

	static public function create($tabla, $datos){
     

		$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(usuario,rol,pagina,crear, leer, actualizar, borrar, estado) 
                                                VALUES (:usuario, :rol, :pagina, :crear, :leer, :actualizar, :borrar, 1)");

		
		
		$stmt -> bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);
        $stmt -> bindParam(":rol", $datos["rol"], PDO::PARAM_INT);
        $stmt -> bindParam(":pagina", $datos["pagina"], PDO::PARAM_INT);
        $stmt -> bindParam(":crear", $datos["crear"], PDO::PARAM_INT);
		$stmt -> bindParam(":leer", $datos["leer"], PDO::PARAM_INT);
		$stmt -> bindParam(":actualizar", $datos["actualizar"], PDO::PARAM_INT);
		$stmt -> bindParam(":borrar", $datos["borrar"], PDO::PARAM_INT);
		

		

		if($stmt -> execute()){

		
		    return "ok";

	       
            

		}else{

		//	print_r(Conexion::conectar()->errorInfo());

            $error3 = $stmt -> execute();
            $json = array(
                "status"=>404,
               "detalle"=>$error3

           ); 
           
           echo json_encode($json, true); 

           return;  
		}

		$stmt-> close();

		$stmt = null;

	}
}
    