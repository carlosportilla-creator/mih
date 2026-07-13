<?php
// DEPRECATED: Reemplazado por App\Models\Unidadmedida (ORM V2) y ApiClient
require_once "conexion.php";

class ModeloUM{

     /*=============================================
	Mostrar todos las UM
	=============================================*/

    static public function index($tabla){

            $stmt = Conexion::conectar()->prepare("SELECT  *  FROM $tabla a
													where a.estado >= 0
													order by a.id asc ");

            $stmt -> execute();

            return $stmt -> fetchAll(PDO::FETCH_CLASS);

              $stmt -> close();

              $stmt -= null;

    }


    	  /*=============================================
	Creación de una UM
	=============================================*/

	static public function create($tabla, $datos){


		$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(codigo,nombre, descripcion, usuario, estado) VALUES (:codigo, :nombre, :descripcion, :usuario, 1)");

		$stmt -> bindParam(":codigo", $datos["codigo"], PDO::PARAM_INT);
		$stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
		$stmt -> bindParam(":descripcion", $datos["descripcion"], PDO::PARAM_STR);
		$stmt -> bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);


		if($stmt -> execute()){

			$stmt2 = Conexion::conectar()->prepare("SELECT id FROM unidadmedida order by id desc limit 1 ");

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
	Mostrar solo una UM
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
		                                        SET   codigo = :codigo,
												      nombre = :nombre,
													  descripcion = :descripcion,
													  estado = :estado
												WHERE id = :id");

		$stmt -> bindParam(":codigo", $datos["codigo"], PDO::PARAM_INT);
		$stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
		$stmt -> bindParam(":descripcion", $datos["descripcion"], PDO::PARAM_STR);
		$stmt -> bindParam(":estado", $datos["estado"], PDO::PARAM_INT);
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
	Borrar UM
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
