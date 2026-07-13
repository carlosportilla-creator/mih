<?php 

require_once "conexion.php";

class ModeloRlog{
     
  

   
    	  /*=============================================
	Creación respaldp log
	=============================================*/

	static public function create($tabla, $usuario){
     

		$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(usuario, estado) 
												VALUES (:usuario,  1)");

		
		
		$stmt -> bindParam(":usuario", $usuario, PDO::PARAM_INT);
	
		
		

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

    	  /*=============================================
	ACUALIZACION estado registro log
	=============================================*/

	static public function updateEstado($tabla,$estado1, $estado2){
     

		$stmt = Conexion::conectar()->prepare("UPDATE $tabla 
		                                        SET   estado = :estado2
												WHERE estado = :estado1");

		$stmt -> bindParam(":estado2", $estado2, PDO::PARAM_INT);
		$stmt -> bindParam(":estado1", $estado1, PDO::PARAM_INT);
	
		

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

	  /*=============================================
	Mostrar todos registros para respaldo
	=============================================*/

    static public function indexdet($tabla){

       
 
		$stmt = Conexion::conectar()->prepare("SELECT  *
												FROM $tabla a
												where a.estado = 2
												order by a.id asc ");

		
		 $stmt -> execute();

		 return $stmt -> fetchAll();

	     $stmt -> close();

	     $stmt -= null;

    }

	 /*=============================================
	Mostrar todos registros para respaldo
	=============================================*/

    static public function index($tabla){

       
 
		$stmt = Conexion::conectar()->prepare("SELECT  a.id, 
													   a.fecha, 
													   a.usuario, 
													   b.nombre
												FROM $tabla a, usuarios b
												where a.estado = 1
												and a.usuario = b.id
												order by a.id asc ");

		
		 $stmt -> execute();

		 return $stmt -> fetchAll();

	     $stmt -> close();

	     $stmt -= null;

    }
    
}