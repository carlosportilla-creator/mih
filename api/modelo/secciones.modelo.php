<?php 

require_once "conexion.php";

class ModeloSecciones{
     
     /*=============================================
	Mostrar todos las secciones
	=============================================*/

    static public function index($tabla){

       

		$stmt = Conexion::conectar()->prepare("SELECT  a.id,
                                                        a.codigo,
                                                        a.nombre,
                                                        a.usuario,
                                                        a.fecha,
                                                        a.fechamodificacion,
                                                        b.nombre as nombreusuario
												FROM $tabla a, usuarios b
												where a.estado = 1
                                                and a.usuario = b.id
												order by a.id asc ");

		
		 $stmt -> execute();

		 return $stmt -> fetchAll(PDO::FETCH_CLASS);

	     $stmt -> close();

	     $stmt -= null;

    }


    	  /*=============================================
	Creación de una seccion
	=============================================*/

	static public function create($tabla, $datos){
     

		$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(codigo,nombre, usuario, estado) VALUES (:codigo, :nombre, :usuario, 1)");

		$stmt -> bindParam(":codigo", $datos["codigo"], PDO::PARAM_INT);
		$stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
		$stmt -> bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);
		

		if($stmt -> execute()){

			$stmt2 = Conexion::conectar()->prepare("SELECT id FROM secciones order by id desc limit 1 ");

			 $stmt2 -> execute();

			 return $stmt2 -> fetchAll(PDO::FETCH_CLASS);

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

        $stmt2-> close();

		$stmt2 = null;

	}

     /*=============================================
	Mostrar solo una seccion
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
	ACUALIZACION de una seccion
	=============================================*/

	static public function update($tabla, $datos){
     

		$stmt = Conexion::conectar()->prepare("UPDATE $tabla 
		                                        SET   codigo = :codigo,
												      nombre = :nombre
												WHERE id = :id");

		$stmt -> bindParam(":codigo", $datos["codigo"], PDO::PARAM_INT);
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


	  /*=============================================
	Borrar seccion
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
    
}