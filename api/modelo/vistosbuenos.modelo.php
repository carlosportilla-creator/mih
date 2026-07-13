<?php
require_once "conexion.php";

class ModeloVistosbuenos
{

  /*=============================================
    /*======== ELIMINAR UNO vistosbuenos   ===============
    =============================================*/
  static public function delete($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET estado = 0 WHERE id = :id");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    if ($stmt->execute()) {
      return "ok";
    } else {
      print_r(Conexion::conectar()->errorInfo());
    }
    $stmt->close();
    $stmt -= null;
  }

  /*=============================================
    /*======== CREAR vistosbuenos   ===============
    =============================================*/
  static public function create($tabla, $datos)
  {

    $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(
                            secuencia,
                            codigo,
                            resolucion,
                            glosa,
                            tipo,
                            usuario,estado
                            ) VALUES (:secuencia,:codigo,:resolucion,:glosa,:envio,:usuario,1)");

    $stmt->bindParam(":secuencia", $datos["secuencia"], PDO::PARAM_INT);
    $stmt->bindParam(":codigo", $datos["codigo"], PDO::PARAM_INT);
    $stmt->bindParam(":resolucion", $datos["resolucion"], PDO::PARAM_STR);
    $stmt->bindParam(":glosa", $datos["glosa"], PDO::PARAM_STR);
    $stmt->bindParam(":envio", $datos["envio"], PDO::PARAM_INT);
    $stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);

    if ($stmt->execute()) {
      $stmt2 = Conexion::conectar()->prepare("SELECT id FROM vistosbueno order by id desc limit 1 ");
      $stmt2->execute();
      return $stmt2->fetchAll(PDO::FETCH_CLASS);
    } else {
      $error3 = $stmt->execute();
      $json = array(
        "status" => 404,
        "detalle" => $error3
      );
      echo json_encode($json, true);
      return;
    }

    $stmt->close();
    $stmt -= null;
    $stmt2->close();
    $stmt2 -= null;
  }

  /*=============================================
    /*======== ACTUALIZAR vistosbuenos   ===============
    =============================================*/
  static public function update($tabla, $datos)
  {

    $stmt = Conexion::conectar()->prepare("UPDATE $tabla
                            SET   secuencia = :secuencia,
                            codigo = :codigo,
                            resolucion = :resolucion,
                            glosa = :glosa,
                            envio = :envio
                            WHERE id = :id");

    $stmt->bindParam(":secuencia", $datos["secuencia"], PDO::PARAM_INT);
    $stmt->bindParam(":codigo", $datos["codigo"], PDO::PARAM_INT);
    $stmt->bindParam(":resolucion", $datos["resolucion"], PDO::PARAM_STR);
    $stmt->bindParam(":glosa", $datos["glosa"], PDO::PARAM_STR);
    $stmt->bindParam(":envio", $datos["envio"], PDO::PARAM_INT);
    $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);

    if ($stmt->execute()) {
      return "ok";
    } else {
      $error3 = $stmt->execute();
      $json = array(
        "status" => 404,
        "detalle" => $error3
      );
      echo json_encode($json, true);
      return;
    }

    $stmt->close();
    $stmt -= null;
  }

  /*=============================================
    /*======== DESPLEGAR UNO vistosbuenos   ===============
    =============================================*/
  static public function show($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE id=:id and estado = 1");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->close();
    $stmt -= null;
  }

  /*=============================================
    /*======== DESPLEGAR UNO vistosbuenos   ===============
    =============================================*/
  static public function showdus($tabla, $id)
  {


    $stmt = Conexion::conectar()->prepare("SELECT * FROM dus_vistosbuenos WHERE instructivo=:id and estado = 1");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->close();
    $stmt -= null;
  }

  /*=============================================
    /*======== DESPLEGAR  vistosbuenos   ===============
    =============================================*/
  static public function index($tabla)
  {

    $stmt = Conexion::conectar()->prepare("SELECT  * FROM $tabla a where a.estado = 1 order by a.id asc ");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->close();
    $stmt -= null;
  }
}
