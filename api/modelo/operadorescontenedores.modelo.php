<?php  
require_once "conexion.php";
  
class ModeloOperadorescontenedores {   
  
    /*============================================= 
    /*======== ELIMINAR UNO operadorescontenedores   =============== 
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
    /*======== CREAR operadorescontenedores   =============== 
    =============================================*/ 
    static public function create($tabla, $datos){

        $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla( 
                            codigo,
                            nresol,
                            fecharesol,
                            nombre,
                            usuario,estado
                            ) VALUES (:codigo,:nresol,:fecharesol,:nombre,:usuario,1)");

        $stmt -> bindParam(":codigo", $datos["codigo"], PDO::PARAM_INT);
        $stmt -> bindParam(":nresol", $datos["nresol"], PDO::PARAM_STR);
        $stmt -> bindParam(":fecharesol", $datos["fecharesol"], PDO::PARAM_STR);
        $stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
        $stmt -> bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);

        if($stmt -> execute()){
            $stmt2 = Conexion::conectar()->prepare("SELECT id FROM operadorescontenedores order by id desc limit 1 ");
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
    /*======== ACTUALIZAR operadorescontenedores   =============== 
    =============================================*/ 
    static public function update($tabla, $datos){

        $stmt = Conexion::conectar()->prepare("UPDATE $tabla 
                            SET   codigo = :codigo,
                            nresol = :nresol,
                            fecharesol = :fecharesol,
                            nombre = :nombre
                            WHERE id = :id");

        $stmt -> bindParam(":codigo", $datos["codigo"], PDO::PARAM_INT);
        $stmt -> bindParam(":nresol", $datos["nresol"], PDO::PARAM_STR);
        $stmt -> bindParam(":fecharesol", $datos["fecharesol"], PDO::PARAM_STR);
        $stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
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
    /*======== DESPLEGAR UNO operadorescontenedores   =============== 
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
    /*======== DESPLEGAR  operadorescontenedores   =============== 
    =============================================*/ 
    static public function index($tabla){

        $stmt = Conexion::conectar()->prepare("SELECT  * FROM $tabla a where a.estado = 1 order by a.id asc ");
        $stmt -> execute();
        return $stmt -> fetchAll(PDO::FETCH_CLASS);
        $stmt -> close();
        $stmt -= null;
    }
 
 
} 
