<?php  
require_once "conexion.php";
  
class ModeloStatus {

      static public function update($tabla, $datos){
  
      
                $stmt = Conexion::conectar()->prepare("UPDATE $tabla 
                        SET   status = :status
                        WHERE id = :id");
                $stmt -> bindParam(":status", $datos["status"], PDO::PARAM_INT);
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

}