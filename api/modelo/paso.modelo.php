<?php  
require_once "conexion.php";
  
class ModeloPaso {   
  
    /*============================================= 
    /*======== ELIMINAR UNO paso   =============== 
    =============================================*/ 
    static public function delete($tabla, $id){

        $stmt = Conexion::conectar()->prepare("DELETE FROM $tabla WHERE id = :id");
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
    /*======== CREAR paso   =============== 
    =============================================*/ 
    static public function create($tabla, $datos){

        $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla( 
                            crud,
                            campo,
                            opcion,
                            valor,
                            usuario,estado
                            ) VALUES (:crud,:campo,:opcion,:valor,:usuario,1)");

        $stmt -> bindParam(":crud", $datos["crud"], PDO::PARAM_INT);
        $stmt -> bindParam(":campo", $datos["campo"], PDO::PARAM_INT);
        $stmt -> bindParam(":opcion", $datos["opcion"], PDO::PARAM_STR);
        $stmt -> bindParam(":valor", $datos["valor"], PDO::PARAM_STR);
        $stmt -> bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);

        if($stmt -> execute()){
            $stmt2 = Conexion::conectar()->prepare("SELECT * FROM paso where crud = :crud and usuario = :usuario and campo = :campo order by opcion ");
            $stmt2 -> bindParam(":crud", $datos["crud"], PDO::PARAM_INT);
            $stmt2 -> bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);
            $stmt2 -> bindParam(":campo", $datos["campo"], PDO::PARAM_INT);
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
    /*======== ACTUALIZAR paso   =============== 
    =============================================*/ 
    static public function update($tabla, $datos){

        $stmt = Conexion::conectar()->prepare("UPDATE $tabla 
                            SET   crud = :crud,
                            usuario = :usuario,
                            campo = :campo,
                            opcion = :opcion,
                            valor = :valor
                            WHERE id = :id");

        $stmt -> bindParam(":crud", $datos["crud"], PDO::PARAM_INT);
        $stmt -> bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);
        $stmt -> bindParam(":campo", $datos["campo"], PDO::PARAM_INT);
        $stmt -> bindParam(":opcion", $datos["opcion"], PDO::PARAM_STR);
        $stmt -> bindParam(":valor", $datos["valor"], PDO::PARAM_STR);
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
    /*======== DESPLEGAR UNO paso   =============== 
    =============================================*/ 
    static public function show($tabla, $id){

        $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE usuario=:id");
        $stmt -> bindParam(":id", $id, PDO::PARAM_INT);
        $stmt -> execute();
        return $stmt -> fetchAll(PDO::FETCH_CLASS);
        $stmt -> close();
        $stmt -= null;
    }
  
    /*============================================= 
    /*======== DESPLEGAR  paso   =============== 
    =============================================*/ 
    static public function index($tabla){

        $stmt = Conexion::conectar()->prepare("SELECT  * FROM $tabla a where a.estado = 1 order by a.id asc ");
        $stmt -> execute();
        return $stmt -> fetchAll(PDO::FETCH_CLASS);
        $stmt -> close();
        $stmt -= null;
    }
 
 
} 
