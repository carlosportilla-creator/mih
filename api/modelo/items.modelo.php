<?php

require_once "conexion.php";

class ModeloItems{


    static public function indexhtml($tabla){

         $stmt = Conexion::conectar()->prepare("SELECT a.*
                                                FROM $tabla a
                                                WHERE a.estado = 1
                                               ");


         $stmt -> execute();

         return $stmt -> fetchAll(PDO::FETCH_CLASS);

         $stmt -> close();

         $stmt -= null;

     }

     static public function indexhtml2($tabla){

        $stmt = Conexion::conectar()->prepare("SELECT a.*, b.nombre as nombrecategoria, c.nombre as nombresubcategoria
                                               FROM $tabla a, items_categoria b, items_subcategoria c
                                               WHERE a.estado = 1
                                               and a.categoria = b.id
                                               and a.subcategoria = c.id");


        $stmt -> execute();

        return $stmt -> fetchAll(PDO::FETCH_CLASS);

        $stmt -> close();

        $stmt -= null;

    }

     static public function indexhtmlsub($tabla){

        $stmt = Conexion::conectar()->prepare("SELECT a.*, b.nombre as nombrecat
                                               FROM $tabla a, items_categoria b
                                               WHERE a.estado = 1
                                               and a.categoria = b.id");


        $stmt -> execute();

        return $stmt -> fetchAll(PDO::FETCH_CLASS);

        $stmt -> close();

        $stmt -= null;

    }

    static public function indexselectsub($tabla, $id){

        $stmt = Conexion::conectar()->prepare("SELECT a.*
                                               FROM $tabla a
                                               WHERE a.estado = 1
                                               and categoria = :id");

        $stmt -> bindParam(":id", $id, PDO::PARAM_INT);

        $stmt -> execute();

        return $stmt -> fetchAll(PDO::FETCH_CLASS);

        $stmt -> close();

        $stmt -= null;

    }

     static public function createcategoria($tabla, $datos){


		$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(nombre,usuario, estado) VALUES (:nombre, :usuario, 1)");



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

    static public function createsubcategoria($tabla, $datos){


		$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(nombre,categoria,usuario, estado) VALUES (:nombre, :categoria, :usuario, 1)");



		$stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
        $stmt -> bindParam(":categoria", $datos["categoria"], PDO::PARAM_STR);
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

    static public function create($tabla, $datos){


		$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(nombre,precio,categoria,subcategoria,usuario, estado) VALUES (:nombre, :precio, :categoria, :subcategoria, :usuario, 1)");



		$stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
        $stmt -> bindParam(":precio", $datos["precio"], PDO::PARAM_STR);
        $stmt -> bindParam(":categoria", $datos["categoria"], PDO::PARAM_STR);
        $stmt -> bindParam(":subcategoria", $datos["subcategoria"], PDO::PARAM_STR);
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

}
