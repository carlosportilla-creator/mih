<?php 

require_once "conexion.php";

class ModeloProvincias{
     
     /*=============================================
	Mostrar todos las provincias
	=============================================*/

    static public function index($tabla){

       

		$stmt = Conexion::conectar()->prepare("SELECT  a.id, 
													   a.codigo, 
													   a.region, 
													   a.nombre, 
													   a.fecha,
													   a.fechamodificacion, 
													   b.nombre as nombreregion,
													   c.nombre as nombreusuario
												FROM $tabla a, regiones b, usuarios c
												where a.estado = 1
												and a.region = b.codigo
												and a.usuario = c.id
												order by a.id asc ");

		
		 $stmt -> execute();

		 return $stmt -> fetchAll(PDO::FETCH_CLASS);

	     $stmt -> close();

	     $stmt -= null;

    }

     	  /*=============================================
	Creación de una provincia
	=============================================*/

	static public function create($tabla, $datos){
     

		$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(codigo,region,nombre, usuario,fecha, estado) VALUES (:codigo, :region, :nombre, :usuario,:fecha, 1)");

		$stmt -> bindParam(":codigo", $datos["codigo"], PDO::PARAM_INT);
		$stmt -> bindParam(":region", $datos["region"], PDO::PARAM_INT);
        $stmt -> bindParam(":nombre", $datos["provincia"], PDO::PARAM_STR);
		$stmt -> bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);
		$stmt -> bindParam(":fecha", $datos["fecha"], PDO::PARAM_STR);
		

		if($stmt -> execute()){

			$stmt2 = Conexion::conectar()->prepare("SELECT id FROM provincias order by id desc limit 1 ");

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
	Mostrar solo una  provincias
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
	ACUALIZACION de una provincia
	=============================================*/

	static public function update($tabla, $datos){
     

		$stmt = Conexion::conectar()->prepare("UPDATE $tabla 
		                                        SET   codigo = :codigo,
												      region = :region,
													  nombre = :provincia,
													  fechamodificacion = :fecha
												WHERE id = :id");

		$stmt -> bindParam(":codigo", $datos["codigo"], PDO::PARAM_INT);
		$stmt -> bindParam(":region", $datos["region"], PDO::PARAM_INT);
		$stmt -> bindParam(":provincia", $datos["provincia"], PDO::PARAM_STR);
		$stmt -> bindParam(":fecha", $datos["fecha"], PDO::PARAM_STR);
		$stmt -> bindParam(":id", $datos["id"], PDO::PARAM_INT);
		

		if($stmt -> execute()){

			return "ok";

		}else{

		//	print_r(Conexion::conectar()->errorInfo());

            $error3 = $stmt -> execute();
            $json = array(
                "status"=>404,
               "detalle"=>$error3 ."-". $datos["codigo"] ."-". $datos["region"] ."-". $datos["provincia"] ."-". $datos["fecha"] ."-". $datos["id"]

           ); 
           
           echo json_encode($json, true); 

           return;  
		}

		$stmt-> close();

		$stmt = null;

	}

	  /*=============================================
	Borrar PROVINCIAS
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
