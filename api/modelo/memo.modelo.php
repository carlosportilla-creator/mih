<?php
require_once "conexion.php";
require_once "app/Services/PrefixDictionary.php";

class ModeloMemo
{
    static public function indexmemo($tabla, $datos){
        $prefixNota = \App\Services\PrefixDictionary::NOTA_COBRO_EXPORTACION;
        $prefixFactura = \App\Services\PrefixDictionary::LIQUIDACION_EXPORTACION;

        $sql = "SELECT id, documento, tipo, ot, total, cliente, prefijo FROM (
                  SELECT a.id as id, a.id as documento, 'Nota' as tipo , a.ot, a.total, c.nombre as cliente, '$prefixNota' as prefijo
                  FROM notadecobro a, solicitudesdepago b, clientes c 
                  Where a.id = b.notadecobro
                  AND c.rut = b.rut_cliente
                  AND (a.memo = 0 OR a.memo IS NULL)
                  UNION ALL
               SELECT a.id as id, factura as documento, 'Factura' as tipo, a.ot, 
                      IFNULL(NULLIF(a.total, 0), (SELECT ROUND(SUM(honorario) * 1.19) FROM liquidado_detalle WHERE liquidado = a.id)) as total, 
                      e.nombre as cliente, '$prefixFactura' as prefijo 
                  FROM liquidado a, liquidado_detalle b, dus_encabezado c, dus_exportador d, clientes e
                  where memo =0
                  AND a.id = b.liquidado
                  AND c.aduanadespacho =  SUBSTRING_INDEX(b.dus, '-', 1)
                  AND c.instructivo = d.instructivo 
                  AND e.rut = d.rutexportador
                   AND (a.memo = 0 OR a.memo IS NULL)
                ) as t 
                GROUP by id, documento, tipo, ot, total, cliente, prefijo ";
        $stmt = Conexion::conectar()->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
        return $result;
    }

    static public function indexmemoscreados($tabla, $datos){
        $sql = "SELECT *  FROM memo   where estado = 1   ";
        $stmt = Conexion::conectar()->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
        return $result;
    }

    static public function obtnotasmemo($tabla, $datos){
        $sql = "SELECT n.*, 
                       b.rut_cliente, de.broker AS broker_id, de_exp.rutexportador
                FROM notadecobro n
                LEFT JOIN solicitudesdepago b ON n.id = b.notadecobro
                LEFT JOIN dus_encabezado de ON b.instructivo = de.instructivo
                LEFT JOIN dus_exportador de_exp ON de.instructivo = de_exp.instructivo
                WHERE n.memo = :memo AND n.estado = 1";
        $stmt = Conexion::conectar()->prepare($sql);
        $stmt->bindParam(":memo", $datos["id"], PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;

        $unique = array();
        $ids = array();
        foreach($result as $row) {
            if(!in_array($row->id, $ids)) {
                $unique[] = $row;
                $ids[] = $row->id;
            }
        }
        return $unique;
    }

    static public function obtfacturasmemo($tabla, $datos){
        $sql = "SELECT l.*,
                       IFNULL(NULLIF(l.total, 0), (SELECT ROUND(SUM(honorario) * 1.19) FROM liquidado_detalle WHERE liquidado = l.id)) as total,
                       e.rut AS rut_cliente, c.broker AS broker_id, d.rutexportador
                FROM liquidado l
                LEFT JOIN liquidado_detalle b ON l.id = b.liquidado
                LEFT JOIN dus_encabezado c ON c.aduanadespacho = SUBSTRING_INDEX(b.dus, '-', 1)
                LEFT JOIN dus_exportador d ON c.instructivo = d.instructivo
                LEFT JOIN clientes e ON e.rut = d.rutexportador
                WHERE l.memo = :memo AND l.estado = 1";
        $stmt = Conexion::conectar()->prepare($sql);
        $stmt->bindParam(":memo", $datos["id"], PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;

        $unique = array();
        $ids = array();
        foreach($result as $row) {
            if(!in_array($row->id, $ids)) {
                $unique[] = $row;
                $ids[] = $row->id;
            }
        }
        return $unique;
    }

    static public function nuevomemo($tabla, $datos){
        $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(cliente, usuario, estado)  VALUES (:cliente, :usuario,1)");
        $stmt->bindParam(":cliente", $datos["cliente"], PDO::PARAM_STR);
        $stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);

        if ($stmt->execute()) {
            $stmt2 = Conexion::conectar()->prepare("SELECT id FROM memo order by id desc limit 1 ");
            $stmt2->execute();
            $result = $stmt2->fetchAll(PDO::FETCH_CLASS);
            $stmt2->closeCursor();
            $stmt2 = null;
            $stmt->closeCursor();
            $stmt = null;
            return $result;
        } else {
            $stmt->closeCursor();
            $stmt = null;
            throw new Exception(json_encode($stmt->errorInfo()));
        }
    }

    static public function registrarmemofactura($tabla, $datos){
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET   memo = :memo  WHERE id = :id");
        $stmt -> bindParam(":memo", $datos["memo"], PDO::PARAM_INT);
        $stmt -> bindParam(":id", $datos["id"], PDO::PARAM_INT);
        
        if($stmt -> execute()){
            $stmt-> closeCursor();
            $stmt = null;
            return "ok";
        }else{
            $error_info = $stmt->errorInfo();
            $json = array(
                "status"=>404,
                "detalle"=>$error_info
            ); 
            $stmt-> closeCursor();
            $stmt = null;
            echo json_encode($json, true); 
            return;  
        }
    }

    static public function registrarmemonota($tabla, $datos){
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET   memo = :memo  WHERE id = :id");
        $stmt -> bindParam(":memo", $datos["memo"], PDO::PARAM_INT);
        $stmt -> bindParam(":id", $datos["id"], PDO::PARAM_INT);
        
        if($stmt -> execute()){
            $stmt-> closeCursor();
            $stmt = null;
            return "ok";
        }else{
            $error_info = $stmt->errorInfo();
            $json = array(
                "status"=>404,
                "detalle"=>$error_info
            ); 
            $stmt-> closeCursor();
            $stmt = null;
            echo json_encode($json, true); 
            return;  
        }
    }

    static public function eliminarFacturaMemo($tabla, $datos){
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET memo = 0 WHERE id = :id");
        $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);
        
        if($stmt->execute()){
            $stmt->closeCursor();
            $stmt = null;
            return "ok";
        }else{
            $error_info = $stmt->errorInfo();
            $json = array(
                "status"=>404,
                "detalle"=>$error_info
            ); 
            $stmt->closeCursor();
            $stmt = null;
            echo json_encode($json, true); 
            return;  
        }
    }

    static public function eliminarNotaMemo($tabla, $datos){
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET memo = 0 WHERE id = :id");
        $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);
        
        if($stmt->execute()){
            $stmt->closeCursor();
            $stmt = null;
            return "ok";
        }else{
            $error_info = $stmt->errorInfo();
            $json = array(
                "status"=>404,
                "detalle"=>$error_info
            ); 
            $stmt->closeCursor();
            $stmt = null;
            echo json_encode($json, true); 
            return;  
        }
    }

    static public function revertirmemo($tabla, $datos){
        $db = Conexion::conectar();
        
        try {
            $db->beginTransaction();

            $stmt1 = $db->prepare("UPDATE liquidado SET memo = 0 WHERE memo = :id");
            $stmt1->bindParam(":id", $datos["id"], PDO::PARAM_INT);
            $stmt1->execute();
            $stmt1->closeCursor();

            $stmt2 = $db->prepare("UPDATE notadecobro SET memo = 0 WHERE memo = :id");
            $stmt2->bindParam(":id", $datos["id"], PDO::PARAM_INT);
            $stmt2->execute();
            $stmt2->closeCursor();

            $stmt3 = $db->prepare("UPDATE $tabla SET estado = 0 WHERE id = :id");
            $stmt3->bindParam(":id", $datos["id"], PDO::PARAM_INT);
            $stmt3->execute();
            $stmt3->closeCursor();

            $db->commit();
            $db = null;
            return "ok";
            
        } catch (Exception $e) {
            $db->rollBack();
            $db = null;
            $json = array(
                "status"=>404,
                "detalle"=>$e->getMessage()
            ); 
            echo json_encode($json, true); 
            return;  
        }
    }
}
