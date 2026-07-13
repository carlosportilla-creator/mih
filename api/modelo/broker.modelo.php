<?php
require_once "conexion.php";

class ModeloBroker {

    /*=============================================
    /*======== DESPLEGAR  broker   ===============
    =============================================*/
    static public function index($tabla){

      $stmt = Conexion::conectar()->prepare("SELECT a.*, b.nombre as titular 
                                                FROM $tabla a
                                                LEFT JOIN clientes b ON a.titular = b.id;  ");
      $stmt -> execute();
      return $stmt -> fetchAll(PDO::FETCH_CLASS);
      $stmt -> close();

    }

  /*============================================= */
  /*CREACION broker                                */
  /*==============================================*/

  static public function create($tabla, $datos){


     $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(nombre,titular,usuario,estado) VALUES (:nombre,:titular,:usuario, 1)");

     $stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
     $stmt -> bindParam(":titular", $datos["titular"], PDO::PARAM_INT);
     $stmt -> bindParam(":usuario", $datos["usuario"], PDO::PARAM_STR);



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
  Mostrar solo uno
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


$stmt = Conexion::conectar()->prepare("UPDATE $tabla SET  nombre=:nombre, titular=:titular, estado =:estado  WHERE id = :id");


    $stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
    $stmt -> bindParam(":titular", $datos["titular"], PDO::PARAM_INT);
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
?>