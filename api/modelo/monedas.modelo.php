

<?php
require_once "conexion.php";

class ModeloMonedas {

    /*=============================================
    /*======== DESPLEGAR  monedas   ===============
    =============================================*/
    static public function index($tabla){

      $stmt = Conexion::conectar()->prepare("SELECT  *  FROM $tabla  ");
      $stmt -> execute();
      $result = $stmt -> fetchAll(PDO::FETCH_CLASS);
      $stmt -> closeCursor();
      $stmt = null;
      return $result;

    }

  /*============================================= */
  /*CREACION monedas                                */
  /*==============================================*/

  static public function create($tabla, $datos){

    $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(nombre,codigo,usuario,estado) VALUES (:nombre,:codigo,:usuario, 1)");

    $stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
    $stmt -> bindParam(":codigo", $datos["codigo"], PDO::PARAM_INT);
    $stmt -> bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);

    if($stmt -> execute()){
      $stmt2 = Conexion::conectar()->prepare("SELECT id FROM $tabla order by id desc limit 1 ");
      $stmt2 -> execute();
      $result = $stmt2 -> fetchAll(PDO::FETCH_CLASS);
      $stmt2 -> closeCursor();
      $stmt2 = null;
      $stmt -> closeCursor();
      $stmt = null;
      return $result;
    }else{
      $errorInfo = $stmt->errorInfo();
      $stmt -> closeCursor();
      $stmt = null;
      $json = array(
        "status"=>404,
        "detalle"=>$errorInfo
      );
      echo json_encode($json, true);
      return;
    }
  }

       /*=============================================
  Mostrar solo uno
  =============================================*/

  static public function show($tabla, $id){

    $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE id=:id");
    $stmt -> bindParam(":id", $id, PDO::PARAM_INT);
    $stmt -> execute();
    $result = $stmt -> fetchAll(PDO::FETCH_CLASS);
    $stmt -> closeCursor();
    $stmt = null;
    return $result;

  }

  static public function update($tabla, $datos){

    $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET nombre=:nombre, codigo=:codigo, estado=:estado WHERE id = :id");

    $stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
    $stmt -> bindParam(":codigo", $datos["codigo"], PDO::PARAM_INT);
    $stmt -> bindParam(":estado", $datos["estado"], PDO::PARAM_INT);
    $stmt -> bindParam(":id", $datos["id"], PDO::PARAM_INT);

    if($stmt -> execute()){
      $stmt -> closeCursor();
      $stmt = null;
      return "ok";
    }else{
      $errorInfo = $stmt->errorInfo();
      $stmt -> closeCursor();
      $stmt = null;
      $json = array(
        "status"=>404,
        "detalle"=>$errorInfo
      );
      echo json_encode($json, true);
      return;
    }
  }

  static public function delete($tabla, $id){

    $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET estado = 0 WHERE id = :id");
    $stmt -> bindParam(":id", $id, PDO::PARAM_INT);
    if($stmt -> execute()){
      $stmt -> closeCursor();
      $stmt = null;
      return "ok";
    }else{
      $errorInfo = $stmt->errorInfo();
      $stmt -> closeCursor();
      $stmt = null;
      return $errorInfo;
    }
  }

}
?>