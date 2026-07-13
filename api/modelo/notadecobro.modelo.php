<?php  
require_once "conexion.php"; 
  
class ModeloNotadecobro{   


     static public function index($tabla){
              $stmt = Conexion::conectar()->prepare("SELECT a.* 
                                                      FROM $tabla a  
                                                      WHERE a.estado = 1 ");
              //  $stmt->bindParam(":id", $id, PDO::PARAM_INT);
              $stmt->execute();
              return $stmt->fetchAll();
              $stmt->close();
              $stmt -= null;
     }
     static public function nuevonotacobro($tabla, $datos){

         $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(ot, total, usuario, estado) VALUES (:ot,:total,:usuario,1)");
    
         $stmt->bindParam(":ot", $datos["ot"], PDO::PARAM_INT);
         $stmt->bindParam(":total", $datos["total"], PDO::PARAM_INT);
         $stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);
    
         if ($stmt->execute()) {
          $stmt2 = Conexion::conectar()->prepare("SELECT id FROM $tabla order by id desc limit 1 ");
          $stmt2->execute();
          return $stmt2->fetchAll(PDO::FETCH_CLASS);
         } else {
          $error3 = $stmt->execute();
          $json = array(
            "status" => 404,
            "detalle" => $error3
          );
          echo json_encode($json, true);
          return;
        }
    
        $stmt->close();
        $stmt -= null;
        $stmt2->close();
        $stmt2 -= null;
      }

     
      static public function actservicionota($tabla, $datos){


               $stmt = Conexion::conectar()->prepare("UPDATE servicios a
                                            SET a.nota = :nota 
                                            WHERE a.id = :id ; ");

                    $stmt->bindParam(":nota", $datos["nota"], PDO::PARAM_INT);
                    $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);
                   


                    if ($stmt->execute()) {
                    return "ok";
                    } else {
                    $error3 = $stmt->execute();
                    $json = array(
                        "status" => 404,
                        "detalle" => $error3
                    );
                    echo json_encode($json, true);
                    return;
                    }

                    $stmt->close();
                    $stmt -= null;
     }

     static public function delete($tabla, $id){

        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare("UPDATE $tabla SET estado = 0 WHERE id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
             $stmt->closeCursor();
             $stmt = null;

             // Liberar la tabla servicios
             $stmt2 = $pdo->prepare("UPDATE servicios SET nota = 0 WHERE nota = :id");
             $stmt2->bindParam(":id", $id, PDO::PARAM_INT);
             $res2 = $stmt2->execute();
             $stmt2->closeCursor();
             $stmt2 = null;

             // Liberar también las solicitudes de pago de esta nota de cobro
             $stmt3 = $pdo->prepare("UPDATE solicitudesdepago SET notadecobro = 0 WHERE notadecobro = :id");
             $stmt3->bindParam(":id", $id, PDO::PARAM_INT);
             $stmt3->execute();
             $stmt3->closeCursor();
             $stmt3 = null;

             if ($res2) {
                 return "ok";
             } else {
                 return "Error al Actualizar Nota";
             }
        } else {
          $err = $stmt->errorInfo();
          $stmt->closeCursor();
          $stmt = null;
          print_r($err);
          return "error";
        }
    }

}