<?php  
require_once "conexion.php";
  
class ModeloRoles {   
  
    /*============================================= 
    /*======== ELIMINAR UNO roles   =============== 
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
    /*======== CREAR roles   =============== 
    =============================================*/ 
    static public function create($tabla, $datos){

        $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla( 
                            nombre,
                            usuario,estado
                            ) VALUES (:nombre,:usuario,1)");

        $stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
        $stmt -> bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);

        if($stmt -> execute()){
            $stmt2 = Conexion::conectar()->prepare("SELECT id FROM roles order by id desc limit 1 ");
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
    /*======== ACTUALIZAR roles   =============== 
    =============================================*/ 
    static public function update($tabla, $datos){

        $stmt = Conexion::conectar()->prepare("UPDATE $tabla 
                            SET   nombre = :nombre
                            , estado = :estado
                            WHERE id = :id");

        $stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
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
    /*======== DESPLEGAR UNO roles   =============== 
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
    /*======== DESPLEGAR  roles   =============== 
    =============================================*/ 
    static public function index($tabla){

        $stmt = Conexion::conectar()->prepare("SELECT  * FROM $tabla a where a.estado = 1 or a.estado = 2 order by a.id asc ");
        $stmt -> execute();
        return $stmt -> fetchAll(PDO::FETCH_CLASS);
        $stmt -= null;
    }

    /*============================================= 
    /*======== CLONAR roles y páginas   =========== 
    =============================================*/ 
    /**
     * Clona un rol y todas sus páginas asociadas.
     * @param string $tabla
     * @param int $id_original
     * @param string $nuevo_nombre
     * @param int|string $usuario
     * @return array|void
     */
    static public function clonar($tabla, $id_original, $nuevo_nombre, $usuario){

        $conexion = Conexion::conectar();
        
        try {
            $conexion->beginTransaction();

            // Insertar el nuevo rol
            $stmt = $conexion->prepare("INSERT INTO $tabla (nombre, usuario, estado) VALUES (:nombre, :usuario, 1)");
            $stmt->bindParam(":nombre", $nuevo_nombre, PDO::PARAM_STR);
            $stmt->bindParam(":usuario", $usuario, PDO::PARAM_INT); // O PARAM_STR según tipo real, lo dejamos seguro
            $stmt->execute();

            $nuevo_rol_id = $conexion->lastInsertId();

            // Clonar los permisos de paginasrol
            $stmt2 = $conexion->prepare("INSERT INTO paginasrol (rol, pagina, crear, leer, actualizar, borrar, estado) 
                                        SELECT :new_rol, pagina, crear, leer, actualizar, borrar, estado 
                                        FROM paginasrol WHERE rol = :old_rol");
            $stmt2->bindParam(":new_rol", $nuevo_rol_id, PDO::PARAM_INT);
            $stmt2->bindParam(":old_rol", $id_original, PDO::PARAM_INT);
            $stmt2->execute();

            $conexion->commit();

            $stmt->closeCursor();
            $stmt = null;
            $stmt2->closeCursor();
            $stmt2 = null;
            
            // Retornamos estructura similar al create para mantener compatibilidad
            $obj = new stdClass();
            $obj->id = $nuevo_rol_id;
            return array($obj); 

        } catch (Exception $e) {
            $conexion->rollBack();
            $json = array(
                "status" => 500,
                "detalle" => $e->getMessage()
            );
            echo json_encode($json, true);
            return;
        }
    }
 
 
} 
