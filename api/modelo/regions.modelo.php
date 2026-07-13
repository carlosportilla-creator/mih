<?php

// DEPRECATED: Reemplazado por Arquitectura V2

require_once "conexion.php";

class ModeloRegions {

    /*=============================================
    /*======== ELIMINAR UNO regions   ===============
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
    /*======== CREAR regions   ===============
    =============================================*/
    static public function create($tabla, $datos){

        $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(
                            nombre,
                            codigo,
                            pais,
                            usuario,estado
                            ) VALUES (:nombre,:codigo,:pais,:usuario,1)");

        $stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
        $stmt -> bindParam(":codigo", $datos["codigo"], PDO::PARAM_STR);
        $stmt -> bindParam(":pais", $datos["pais"], PDO::PARAM_INT);
        $stmt -> bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);

        if($stmt -> execute()){
            $stmt2 = Conexion::conectar()->prepare("SELECT id FROM regiones order by id desc limit 1 ");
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
    /*======== ACTUALIZAR regions   ===============
    =============================================*/
    static public function update($tabla, $datos){

        $stmt = Conexion::conectar()->prepare("UPDATE $tabla
                            SET   nombre = :nombre,
                            codigo = :codigo,
                            estado = :estado,
                            pais = :pais
                            WHERE id = :id");

        $stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
        $stmt -> bindParam(":codigo", $datos["codigo"], PDO::PARAM_STR);
        $stmt -> bindParam(":estado", $datos["estado"], PDO::PARAM_INT);
        $stmt -> bindParam(":pais", $datos["pais"], PDO::PARAM_INT);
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
    /*======== DESPLEGAR UNO regions   ===============
    =============================================*/
    static public function show($tabla, $id){

        $stmt = Conexion::conectar()->prepare("SELECT a.* FROM $tabla a WHERE a.id=:id");
        $stmt -> bindParam(":id", $id, PDO::PARAM_INT);
        $stmt -> execute();
        return $stmt -> fetchAll(PDO::FETCH_CLASS);
        $stmt -> close();
        $stmt -= null;
    }

    /*=============================================
    /*======== DESPLEGAR  regions   ===============
    =============================================*/
    static public function index($tabla){

        $stmt = Conexion::conectar()->prepare("SELECT  a.*, 'CHILE' as nombrepais  FROM $tabla a where (a.estado = 1 or a.estado=2) order by a.id asc ");
        $stmt -> execute();
        return $stmt -> fetchAll(PDO::FETCH_CLASS);
        $stmt -> close();
        $stmt -= null;
    }


}
