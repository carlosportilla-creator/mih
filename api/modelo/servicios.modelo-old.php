<?php
require_once "conexion.php";

class ModeloServicios {

    /*=============================================
    /*======== DESPLEGAR  SERVICIOS   ===============
    =============================================*/
    static public function indexcategorias($tabla){

      $stmt = Conexion::conectar()->prepare("SELECT  *  FROM $tabla  ");
      $stmt -> execute();
      return $stmt -> fetchAll(PDO::FETCH_CLASS);
      $stmt -> close();

    }

    static public function indexitems($tabla){

      $stmt = Conexion::conectar()->prepare("SELECT  a.*, b.nombre as nombrecategoria, c.nombre as nombresubcategoria
                                              FROM servicios_items a, servicios_categorias b, servicios_subcategorias c
                                              WHERE  a.categoria = b.id
                                              AND a.subcategoria = c.id  ");
      $stmt -> execute();
      return $stmt -> fetchAll(PDO::FETCH_CLASS);
      $stmt -> close();

    }

    static public function indexitemsclientes($tabla, $id){

      $stmt = Conexion::conectar()->prepare("SELECT  a.id, a.estado, a.precio, a.item, b.nombre as nombrecategoria,
                                              c.nombre as nombresubcategoria,
                                              (select sum(precio)
                                                            from clientes_cierrenegocio zz
                                                            where zz.item = a.id
                                                            and zz.cliente = :id
                                                            and zz.estado = 1 ) as preciocliente
                                              FROM servicios_items a, servicios_categorias b, servicios_subcategorias c
                                              WHERE  a.categoria = b.id
                                              AND a.subcategoria = c.id;");



      $stmt -> bindParam(":id", $id, PDO::PARAM_INT);

      $stmt -> execute();
      return $stmt -> fetchAll(PDO::FETCH_CLASS);
      $stmt -> close();

    }
    static public function indexsubcategorias($tabla){

      $stmt = Conexion::conectar()->prepare("SELECT  a.*, b.nombre as nombrecategoria
                                              FROM $tabla a, servicios_categorias b
                                              where a.categoria = b.id");
      $stmt -> execute();
      return $stmt -> fetchAll(PDO::FETCH_CLASS);
      $stmt -> close();

    }
      /*============================================= */
  /*CREACION                            */
	/*==============================================*/

	static public function createcategoria($tabla, $datos){


		$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(nombre, usuario, estado) VALUES (:nombre, :usuario, 1)");


		$stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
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

  static public function createitem($tabla, $datos){


		$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(item, precio, categoria, subcategoria, usuario, estado) VALUES (:item, :precio, :categoria, :subcategoria,:usuario,  1)");


		$stmt -> bindParam(":item", $datos["item"], PDO::PARAM_STR);
    $stmt -> bindParam(":precio", $datos["precio"], PDO::PARAM_INT);
    $stmt -> bindParam(":categoria", $datos["categoria"], PDO::PARAM_INT);
    $stmt -> bindParam(":subcategoria", $datos["subcategoria"], PDO::PARAM_INT);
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

      /*=============================================
	Mostrar solo un banco
	=============================================*/

	static public function showsubcategoriasselect($tabla, $id){

    $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE categoria=:id");


   $stmt -> bindParam(":id", $id, PDO::PARAM_INT);

   $stmt -> execute();

   return $stmt -> fetchAll(PDO::FETCH_CLASS);

   $stmt -> close();

   $stmt -= null;

}

static public function update($tabla, $datos){


        $stmt = Conexion::conectar()->prepare("UPDATE $tabla
                                                SET   nombre = :nombre,
                                                      estado = :estado
                                              WHERE id = :id");


        $stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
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
