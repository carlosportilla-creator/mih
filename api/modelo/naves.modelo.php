<?php
require_once "conexion.php";

class ModeloNaves {

    /*=============================================
    /*======== ELIMINAR UNO naves   ===============
    =============================================*/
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

    /*=============================================
    /*======== CREAR naves   ===============
    =============================================*/
    static public function create($tabla, $datos){

        $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(
                            codigo,
                            nombre,
                            tipo,
                            usuario,estado
                            ) VALUES (:codigo,:nombre,:tipo,:usuario,1)");

        $stmt -> bindParam(":codigo", $datos["codigo"], PDO::PARAM_STR);
        $stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
        $stmt -> bindParam(":tipo", $datos["tipo"], PDO::PARAM_STR);
        $stmt -> bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);

        if($stmt -> execute()){
            $stmt2 = Conexion::conectar()->prepare("SELECT id FROM naves order by id desc limit 1 ");
            $stmt2 -> execute();
            return $stmt2 -> fetchAll(PDO::FETCH_CLASS);
        }else{
            $error3 = $stmt -> execute();
            $json = array(
            "status"=>404,
            "detalle"=>$error3
            );
             echo json_encode($json, true);
            return;
        }

        $stmt -> close();
        $stmt -= null;
        $stmt2 -> close();
        $stmt2 -= null;
    }

    /*=============================================
    /*======== ACTUALIZAR naves   ===============
    =============================================*/
    static public function update($tabla, $datos){

        $stmt = Conexion::conectar()->prepare("UPDATE $tabla
                            SET   codigo = :codigo,
                            nombre = :nombre,
                            tipo = :tipo
                            , estado = :estado
                            WHERE id = :id");

        $stmt -> bindParam(":codigo", $datos["codigo"], PDO::PARAM_STR);
        $stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
        $stmt -> bindParam(":tipo", $datos["tipo"], PDO::PARAM_STR);
        $stmt -> bindParam(":estado", $datos["estado"], PDO::PARAM_INT);
        $stmt -> bindParam(":id", $datos["id"], PDO::PARAM_INT);

        if($stmt -> execute()){
            return "ok";
        }else{
            $error3 = $stmt -> execute();
            $json = array(
            "status"=>404,
            "detalle"=>$error3
            );
             echo json_encode($json, true);
            return;
        }

        $stmt -> close();
        $stmt -= null;
    }

    /*=============================================
    /*======== DESPLEGAR UNO naves   ===============
    =============================================*/
    static public function show($tabla, $id){

        $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE id=:id");
        $stmt -> bindParam(":id", $id, PDO::PARAM_INT);
        $stmt -> execute();
        return $stmt -> fetchAll(PDO::FETCH_CLASS);
        $stmt -> close();
        $stmt -= null;
    }

    static public function showvias($tabla, $id){

      $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE tipo=:id");
      $stmt -> bindParam(":id", $id, PDO::PARAM_INT);
      $stmt -> execute();
      return $stmt -> fetchAll(PDO::FETCH_CLASS);
      $stmt -> close();
      $stmt -= null;
  }

    /*=============================================
    /*======== DESPLEGAR  naves   ===============
    =============================================*/
    static public function index($tabla){

        $stmt = Conexion::conectar()->prepare("SELECT  a.*
                                                FROM $tabla a
                                                 ");
        $stmt -> execute();
        return $stmt -> fetchAll(PDO::FETCH_CLASS);
        $stmt -> close();
        $stmt -= null;
    }


}
