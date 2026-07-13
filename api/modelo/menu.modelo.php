<?php 

require_once "conexion.php";

class ModeloMenu{
     
     /*=============================================
	Mostrar todos las regiones
	=============================================*/

    static public function index($tabla){

     

		$stmt = Conexion::conectar()->prepare("SELECT  a.id, 
													   a.nombre,
													   a.icono, 
													   a.padre,
													   (select b.nombre from $tabla b where b.id = a.padre) as nombrepadre,
													   a.fechacreacion,
													   a.fechamodificacion,
													   a.usuario,
													   a.titulo,
                                                       a.orden, 
													   c.nombre as nombreusuario 
												FROM $tabla a, usuarios c
												where a.estado = 1
												and a.usuario = c.id
												order by a.orden asc ");

		
		 $stmt -> execute();

		 return $stmt -> fetchAll(PDO::FETCH_CLASS);

	     $stmt -> close();

	     $stmt -= null;

    }


    	  /*=============================================
	Creaci��n menu
	=============================================*/

	static public function create($tabla, $datos){
     

		$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(nombre,padre, usuario, icono, titulo, estado) VALUES (:nombre, :padre, :usuario, :icono, :titulo,  1)");

		
		$stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
		$stmt -> bindParam(":padre", $datos["padre"], PDO::PARAM_INT);
		$stmt -> bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);
		$stmt -> bindParam(":icono", $datos["icono"], PDO::PARAM_STR);
		$stmt -> bindParam(":titulo", $datos["titulo"], PDO::PARAM_STR);
		

		if($stmt -> execute()){

			 $stmt2 = Conexion::conectar()->prepare("SELECT id FROM menu order by id desc limit 1 ");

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
	Mostrar solo una 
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
	ACUALIZACION de una region 
	=============================================*/

	static public function update($tabla, $datos){
     

		$stmt = Conexion::conectar()->prepare("UPDATE $tabla 
		                                        SET   nombre = :nombre,
												      padre  = :padre,
													  icono  = :icono,
													  titulo = :titulo,
                                                      orden  = :orden,
													  fechamodificacion = :fecha
												WHERE id = :id");

		$stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
		$stmt -> bindParam(":padre", $datos["padre"], PDO::PARAM_INT);
		$stmt -> bindParam(":icono", $datos["icono"], PDO::PARAM_STR);
		$stmt -> bindParam(":titulo", $datos["titulo"], PDO::PARAM_STR);
        $stmt -> bindParam(":orden", $datos["orden"], PDO::PARAM_INT);
		$stmt -> bindParam(":fecha", $datos["fecha"], PDO::PARAM_STR);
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
	Borrar REGIONs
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