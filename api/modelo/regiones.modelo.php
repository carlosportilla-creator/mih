<?php
// DEPRECATED: Este modelo ha sido reemplazado por la arquitectura V2 (App\Models\Regiones)
require_once "conexion.php";

class ModeloRegiones {

    /*=============================================
    /*======== DESPLEGAR  regiones   ===============
    =============================================*/
    static public function index($tabla){

      $stmt = Conexion::conectar()->prepare("SELECT  *  FROM $tabla  ");
      $stmt -> execute();
      return $stmt -> fetchAll(PDO::FETCH_CLASS);
      $stmt -> close();

    }

  /*============================================= */
  /*CREACION regiones                                */
  /*==============================================*/

  static public function create($tabla, $datos){


    $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(iso,nombre,codigo,usuario,pais,estado) VALUES (:iso,:nombre,:codigo,:usuario,:pais, 1)");



    $stmt -> bindParam(":iso", $datos["iso"], PDO::PARAM_STR);
    $stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
    $stmt -> bindParam(":codigo", $datos["codigo"], PDO::PARAM_STR);
    $stmt -> bindParam(":usuario", $datos["usuario"], PDO::PARAM_STR);
    $stmt -> bindParam(":pais", $datos["pais"], PDO::PARAM_INT);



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


$stmt = Conexion::conectar()->prepare("UPDATE $tabla SET  iso=:iso, nombre=:nombre, codigo=:codigo,  estado =:estado, pais=:pais  WHERE id = :id");


    $stmt -> bindParam(":iso", $datos["iso"], PDO::PARAM_STR);
    $stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
    $stmt -> bindParam(":codigo", $datos["codigo"], PDO::PARAM_STR);
    $stmt -> bindParam(":estado", $datos["estado"], PDO::PARAM_INT);
    $stmt -> bindParam(":pais", $datos["pais"], PDO::PARAM_INT);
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