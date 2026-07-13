<?php
require_once "conexion.php";

class ModeloTipooperacion {

     static public function index($tabla){

         $stmt = Conexion::conectar()->prepare("SELECT  *  
                                                FROM $tabla 
                                                WHERE estado=1 ");
         $stmt->execute();
         $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
         $stmt->closeCursor();
         $stmt = null;
         
         return $resultado;
    }
}
?>