<?php  
require_once "conexion.php";
  
class ModeloCommunes {   
  
    /*============================================= 
    /*======== ELIMINAR UNO communes   =============== 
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
    /*======== CREAR communes   =============== 
    =============================================*/ 
    static public function create($tabla, $datos){

        $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla( 
                            nombre,
                            codigo,
                            region,
                            provincia,
                            usuario,estado
                            ) VALUES (:nombre,:codigo,:region,:provincia,:usuario,1)");

        $stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
        $stmt -> bindParam(":codigo", $datos["codigo"], PDO::PARAM_STR);
        $stmt -> bindParam(":region", $datos["region"], PDO::PARAM_INT);
        $stmt -> bindParam(":provincia", $datos["provincia"], PDO::PARAM_INT);
        $stmt -> bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);

        if($stmt -> execute()){
            $stmt2 = Conexion::conectar()->prepare("SELECT id FROM comunas order by id desc limit 1 ");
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
    /*======== ACTUALIZAR communes   =============== 
    =============================================*/ 
    static public function update($tabla, $datos){

        $stmt = Conexion::conectar()->prepare("UPDATE $tabla 
                            SET   nombre = :nombre,
                                  codigo = :codigo,
                                  region = :region,
                                  estado = :estado,
                                  provincia = :provincia
                            WHERE id = :id");

        $stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
        $stmt -> bindParam(":codigo", $datos["codigo"], PDO::PARAM_STR);
        $stmt -> bindParam(":region", $datos["region"], PDO::PARAM_INT);
        $stmt -> bindParam(":estado", $datos["estado"], PDO::PARAM_INT);
        $stmt -> bindParam(":provincia", $datos["provincia"], PDO::PARAM_INT);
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
    /*======== DESPLEGAR UNO communes   =============== 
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
    /*======== DESPLEGAR  communes   =============== 
    =============================================*/ 
    static public function index($tabla){

        $stmt = Conexion::conectar()->prepare("SELECT  a.*, b.nombre as nombreregion, 'CHILE' as pais FROM 
                                                $tabla a, regiones b 
                                                where (a.estado = 1 or a.estado=2 )
                                                and a.region = b.id
                                                order by a.id asc ");
        $stmt -> execute();
        return $stmt -> fetchAll(PDO::FETCH_CLASS);
        $stmt -> close();
        $stmt -= null;
    }
 
 
} 
