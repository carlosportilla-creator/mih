<?php  
require_once "conexion.php";
  
class ModeloPiscina {   
  
    /*============================================= 
    /*======== ELIMINAR UNO piscina   =============== 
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
    /*======== CREAR piscina   =============== 
    =============================================*/ 
    static public function create($tabla, $datos){

        $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla( 
                            inicio,
                            fin,
                            total,
                            usuario,agente,estado
                            ) VALUES (:inicio,:fin,:total,:usuario,:agente,1)");

        $stmt -> bindParam(":inicio", $datos["inicio"], PDO::PARAM_STR);
        $stmt -> bindParam(":fin", $datos["fin"], PDO::PARAM_STR);
        $stmt -> bindParam(":total", $datos["total"], PDO::PARAM_STR);
        $stmt -> bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);
        $stmt -> bindParam(":agente", $datos["agente"], PDO::PARAM_INT);

        if($stmt -> execute()){
            $stmt2 = Conexion::conectar()->prepare("SELECT id FROM piscina order by id desc limit 1 ");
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
    /*======== CREAR detallepiscina   =============== 
    =============================================*/ 
    static public function createDetalle($tabla, $piscina,$nro){

        $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(piscina,numero,estado ) VALUES (:piscina,:nro,1)");

        $stmt -> bindParam(":piscina", $piscina, PDO::PARAM_INT);
        $stmt -> bindParam("nro", $nro, PDO::PARAM_INT);
      
        if($stmt -> execute()){
            
            return "ok";
        }else{
            $error3 = $stmt -> execute();
            $json = array(
            "status"=>404,
            "detalle"=>$error3 .$piscina."-".$nro
            );
             echo json_encode($json, true); 
            return; 
        }

        $stmt -> close();
        $stmt -= null;
       
    }
  
    /*============================================= 
    /*======== ACTUALIZAR piscina   =============== 
    =============================================*/ 
    static public function update($tabla, $datos){

        $stmt = Conexion::conectar()->prepare("UPDATE $tabla 
                            SET   inicio = :inicio,
                            fin = :fin,
                            total = :total
                            WHERE id = :id");

        $stmt -> bindParam(":inicio", $datos["inicio"], PDO::PARAM_STR);
        $stmt -> bindParam(":fin", $datos["fin"], PDO::PARAM_STR);
        $stmt -> bindParam(":total", $datos["total"], PDO::PARAM_STR);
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
    /*======== DESPLEGAR UNO piscina   =============== 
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
    /*======== DESPLEGAR UNO piscina   =============== 
    =============================================*/ 
    static public function showagente($tabla, $id){

        $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE agente=:id");
        $stmt -> bindParam(":id", $id, PDO::PARAM_INT);
        $stmt -> execute();
        return $stmt -> fetchAll(PDO::FETCH_CLASS);
        $stmt -> close();
        $stmt -= null;
    }
    /*============================================= 
    /*======== DESPLEGAR  piscina   =============== 
    =============================================*/ 
    static public function index($tabla){

        $stmt = Conexion::conectar()->prepare("SELECT  * FROM $tabla a where a.estado = 1 order by a.id asc ");
        $stmt -> execute();
        return $stmt -> fetchAll(PDO::FETCH_CLASS);
        $stmt -> close();
        $stmt -= null;
    }
 
        /*============================================= 
    /*======== DESPLEGAR  piscina detalle  =============== 
    =============================================*/ 
    static public function indexd($tabla){

        $stmt = Conexion::conectar()->prepare("SELECT a.numero FROM $tabla a where a.estado = 1 order by a.id asc limit 1 ");
        $stmt -> execute();
        return $stmt -> fetchAll(PDO::FETCH_CLASS);
        $stmt -> close();
        $stmt -= null;
    }

            /*============================================= 
    /*======== DESPLEGAR  piscina detalle  =============== 
    =============================================*/ 
    static public function indexdagente ($tabla, $agente){

        $stmt = Conexion::conectar()->prepare("SELECT min(c.numero) as numero
                                                    FROM agentes a, agentes_codigosdespacho b, agentes_codigosdespacho_detalle c
                                                    where a.codigoagente = :agente
                                                    AND a.id = b.agente
                                                    AND b.id = c.codigocarga
                                                    AND c.estado = 1;");
        $stmt -> bindParam(":agente", $agente, PDO::PARAM_INT);                                       
        $stmt -> execute();
        return $stmt -> fetchAll(PDO::FETCH_CLASS);
        $stmt -> close();
        $stmt -= null;
    }
 
} 
