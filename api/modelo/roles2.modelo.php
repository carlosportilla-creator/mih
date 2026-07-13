<?php 

require_once "conexion.php";

class ModeloRoles{

   /*=============================================
	 Mostrar todos los roles
	=============================================*/

    static public function index($tabla){

       

		$stmt = Conexion::conectar()->prepare("SELECT *
												FROM $tabla
												where estado = 1
												");

		
		 $stmt -> execute();

		 return $stmt -> fetchAll(PDO::FETCH_CLASS);

	     $stmt -> close();

	     $stmt -= null;

    }

	  /*=============================================
	Creación de un rol
	=============================================*/

	static public function create($tabla, $datos){
     

		$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(nombre, usuario, estado) VALUES (:nombre, :usuario, 1)");

		
		$stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
		$stmt -> bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);
		

		if($stmt -> execute()){

			$stmt2 = Conexion::conectar()->prepare("SELECT max(id) as id FROM $tabla ");

		
		    $stmt2 -> execute();

		    return $stmt2 -> fetchAll(PDO::FETCH_CLASS);

	        $stmt2 -> close();

	        $stmt2 -= null;
            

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
	Borrar ROL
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
	Mostrar solo un rol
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
	Actualizar ROL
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