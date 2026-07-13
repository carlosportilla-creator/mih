<?php  
require_once "conexion.php";
  
class ModeloPorts {   
  
    /*============================================= 
    /*======== ELIMINAR UNO ports   =============== 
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
    /*======== CREAR ports   =============== 
    =============================================*/ 
    static public function create($tabla, $datos){

        $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla( 
                            codigo,
                            nombre,
                            pais,
                            usuario,estado
                            ) VALUES (:codigo,:nombre,:pais,:usuario,1)");

        $stmt -> bindParam(":codigo", $datos["codigo"], PDO::PARAM_INT);
        $stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
        $stmt -> bindParam(":pais", $datos["pais"], PDO::PARAM_INT);
        $stmt -> bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);

        if($stmt -> execute()){
            $stmt2 = Conexion::conectar()->prepare("SELECT id FROM ports order by id desc limit 1 ");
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
    /*======== ACTUALIZAR ports   =============== 
    =============================================*/ 
    static public function update($tabla, $datos){

        $stmt = Conexion::conectar()->prepare("UPDATE $tabla 
                            SET   codigo = :codigo,
                            nombre = :nombre,
                            pais = :pais
                            WHERE id = :id");

        $stmt -> bindParam(":codigo", $datos["codigo"], PDO::PARAM_INT);
        $stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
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
    /*======== DESPLEGAR UNO ports   =============== 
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
    /*======== DESPLEGAR  ports   =============== 
    =============================================*/ 
    static public function index($tabla){

        $stmt = Conexion::conectar()->prepare("SELECT  a.id, a.codigo, a.nombre, a.pais, a.fecha, a.fechamodificacion, b.nombre as nombrepais 
                                                FROM $tabla a, paises b 
                                                where a.estado = 1 
                                                and a.pais = b.id
                                                order by a.nombre asc ");
        $stmt -> execute();
        return $stmt -> fetchAll(PDO::FETCH_CLASS);
        $stmt -> close();
        $stmt -= null;
    }
 
 
} 
