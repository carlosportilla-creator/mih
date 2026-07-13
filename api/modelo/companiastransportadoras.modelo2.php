<?php  
require_once "conexion.php";
  
class ModeloCompaniastransportadoras {   
  
    /*============================================= 
    /*======== ELIMINAR UNO companiastransportadoras   =============== 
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
    /*======== CREAR companiastransportadoras   =============== 
    =============================================*/ 
    static public function create($tabla, $datos){

        $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla( 
                            nombre,
                            pais,
                            abreviatura,
                            rut,
                            tipo,
                            usuario,estado
                            ) VALUES (:nombre,:pais,:abreviatura,:rut,:tipo,:usuario,1)");

        $stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
        $stmt -> bindParam(":pais", $datos["pais"], PDO::PARAM_INT);
        $stmt -> bindParam(":abreviatura", $datos["abreviatura"], PDO::PARAM_STR);
        $stmt -> bindParam(":rut", $datos["rut"], PDO::PARAM_STR);
        $stmt -> bindParam(":tipo", $datos["tipo"], PDO::PARAM_INT);
        $stmt -> bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);

        if($stmt -> execute()){
            $stmt2 = Conexion::conectar()->prepare("SELECT id FROM companiastransportadoras order by id desc limit 1 ");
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
    /*======== ACTUALIZAR companiastransportadoras   =============== 
    =============================================*/ 
    static public function update($tabla, $datos){

        $stmt = Conexion::conectar()->prepare("UPDATE $tabla 
                            SET   nombre = :nombre,
                                  pais = :pais,
                                  abreviatura = :abreviatura,
                                  rut = :rut,
                            tipo = :tipo
                            WHERE id = :id");

        $stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
        $stmt -> bindParam(":pais", $datos["pais"], PDO::PARAM_INT);
        $stmt -> bindParam(":abreviatura", $datos["abreviatura"], PDO::PARAM_STR);
        $stmt -> bindParam(":rut", $datos["rut"], PDO::PARAM_STR);
        $stmt -> bindParam(":tipo", $datos["tipo"], PDO::PARAM_INT);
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
    /*======== DESPLEGAR UNO companiastransportadoras   =============== 
    =============================================*/ 
    static public function show($tabla, $id){

        $stmt = Conexion::conectar()->prepare("SELECT a.id, 
                                                      a.nombre,
                                                      a.abreviatura, 
                                                      a.rut, 
                                                      a.fecha, 
                                                      a.fechamodificacion,
                                                     a.pais,
                                                     a.tipo
                                                      FROM $tabla a
                                                      WHERE a.id=:id
                                                      ");
        $stmt -> bindParam(":id", $id, PDO::PARAM_INT);
        $stmt -> execute();
        return $stmt -> fetchAll(PDO::FETCH_CLASS);
        $stmt -> close();
        $stmt -= null;
    }
  
    /*============================================= 
    /*======== DESPLEGAR  companiastransportadoras   =============== 
    =============================================*/ 
    static public function index($tabla){

        $stmt = Conexion::conectar()->prepare("SELECT a.id, 
                                                a.nombre,
                                                a.abreviatura, 
                                                a.rut, 
                                                a.fecha, 
                                                a.fechamodificacion,
                                                b.nombre as nombrepais,
                                                c.nombre as tiponombre 
                                                FROM $tabla a, paises b, tipocompaniatransportadora c
                                                WHERE a.pais= b.codigo
                                                and a.tipo = c.id");
        $stmt -> execute();
        return $stmt -> fetchAll(PDO::FETCH_CLASS);
        $stmt -> close();
        $stmt -= null;
    }
 
 
} 
