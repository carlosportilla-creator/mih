<?php
require_once "conexion.php";

class ModeloInstituciones {

    /*=============================================
    /*======== DESPLEGAR  INSTITUCIONES   ===============
    =============================================*/
    static public function index($tabla){

      $stmt = Conexion::conectar()->prepare("SELECT  *  FROM $tabla  ");
      $stmt -> execute();
      return $stmt -> fetchAll(PDO::FETCH_CLASS);
      $stmt -> close();

    }

  /*============================================= */
  /*CREACION BANCO                                */
	/*==============================================*/

	static public function create($tabla, $datos){


		$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(nombre, url, institucion, usuario, estado) VALUES (:nombre, :url2, :institucion, :usuario, 1)");


		$stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
    $stmt -> bindParam(":url2", $datos["url"], PDO::PARAM_STR);
    $stmt -> bindParam(":institucion", $datos["institucion"], PDO::PARAM_STR);
		$stmt -> bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);


		if($stmt -> execute()){

			$stmt2 = Conexion::conectar()->prepare("SELECT id FROM $tabla order by id desc limit 1 ");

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
	Mostrar solo un banco
	=============================================*/

	static public function show($tabla, $id){

    $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE id=:id");


   $stmt -> bindParam(":id", $id, PDO::PARAM_INT);

   $stmt -> execute();

   return $stmt -> fetchAll(PDO::FETCH_CLASS);

   $stmt -> close();

   $stmt -= null;

}

static public function update($tabla, $datos){


  $stmt = Conexion::conectar()->prepare("UPDATE $tabla
                                          SET   nombre = :nombre,
                                                url    = :url,
                                                institucion = :institucion,
                                                estado = :estado
                                        WHERE id = :id");


  $stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
  $stmt -> bindParam(":url", $datos["url"], PDO::PARAM_STR);
  $stmt -> bindParam(":institucion", $datos["institucion"], PDO::PARAM_STR);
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

static public function delete($tabla, $id){

  $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET estado = 0 WHERE id = :id");
  $stmt -> bindParam(":id", $id, PDO::PARAM_INT);
  if($stmt -> execute()){
  return "ok";
  }else{
  print_r(Conexion::conectar()->errorInfo());
  }
  $stmt -> close();
  $stmt -= null;
}

}
