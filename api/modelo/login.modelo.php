<?php 

require_once "conexion.php";

class ModeloLogin{ 

    /*=============================================
	 VALIDAR 
	=============================================*/

    static public function index($tabla){
        
        $stmt = Conexion::conectar()->prepare("SELECT *
                                                FROM $tabla 
                                                where estado = 1
                                                 ");


$stmt -> execute();

return $stmt -> fetchAll(PDO::FETCH_CLASS);

$stmt -> close();

$stmt -= null;



    }

}