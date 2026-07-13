<?php 

require_once "conexion.php";

class ModeloNavesTipo{

     /*=============================================
	Mostrar todos las naves
	=============================================*/

    static public function index($tabla){

        
        

		$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla where estado = 1 order by id asc ");

		
		 $stmt -> execute();

		 return $stmt -> fetchAll(PDO::FETCH_CLASS);

	     $stmt -> close();

	     $stmt -= null;

    }
     
    /*=============================================
	Borrar NAVE
	=============================================*/

	static public function delete($tabla, $id){

		$stmt = Conexion::conectar()->prepare("UPDATE $tabla SET estado = 0 WHERE id = :id");

		$stmt -> bindParam(":id", $id, PDO::PARAM_INT);

		if($stmt -> execute()){

			return "ok";

		}else{

			print_r(Conexion::conectar()->errorInfo());
		}

		$stmt-> close();

		$stmt = null;



	}

	  /*=============================================
	Creación de una nave
	=============================================*/

	static public function create($tabla, $datos){
     

		$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(nombre, usuario, estado) VALUES (:nombre, :usuario, 1)");

		
		$stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
		$stmt -> bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);
		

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
	Mostrar solo un tipo nave
	=============================================*/

	static public function show($tabla, $id){


        
		 $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE id=:id");

	
		$stmt -> bindParam(":id", $id, PDO::PARAM_INT);

		$stmt -> execute();

		return $stmt -> fetchAll(PDO::FETCH_CLASS);

	    $stmt -> close();

	    $stmt -= null;

	}

	  /*=============================================
	Aactualizar tipo nave
	=============================================*/

	static public function update($tabla, $datos){
     

		$stmt = Conexion::conectar()->prepare("UPDATE $tabla 
		                                        SET nombre = :nombre
												WHERE id = :id");

		
		$stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
		$stmt -> bindParam(":id", $datos["id"], PDO::PARAM_INT);
		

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
