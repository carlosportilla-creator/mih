<?php
require_once "conexion.php";

class ModeloServiciossubcategoria {

   
    static public function index($tabla){

      $stmt = Conexion::conectar()->prepare("SELECT  a.*, b.nombre as nombrecategoria  
                                             FROM $tabla a, servicios_categorias b
                                             WHERE a.categoria = b.id ");
      $stmt -> execute();
      return $stmt -> fetchAll(PDO::FETCH_CLASS);
      $stmt -> close();

    }
   
    static public function indexselect($tabla, $id){

        $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE categoria=:id");
    
    
       $stmt -> bindParam(":id", $id, PDO::PARAM_INT);
    
       $stmt -> execute();
    
       return $stmt -> fetchAll(PDO::FETCH_CLASS);
    
       $stmt -> close();
    
       $stmt -= null;
    
    }

  static public function create($tabla, $datos){

    
    $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(nombre,categoria,usuario,estado) VALUES (:nombre,:categoria,:usuario, 1)");

    $stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
    $stmt -> bindParam(":categoria", $datos["categoria"], PDO::PARAM_INT);
    $stmt -> bindParam(":usuario", $datos["usuario"], PDO::PARAM_STR);

    if($stmt -> execute()){

      $stmt2 = Conexion::conectar()->prepare("SELECT id FROM $tabla order by id desc limit 1 ");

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

    $stmt-> close();

    $stmt = null;

    $stmt2-> close();

    $stmt2 = null;

  }

  

  static public function show($tabla, $id){

    $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE id=:id");


    $stmt -> bindParam(":id", $id, PDO::PARAM_INT);

    $stmt -> execute();

    return $stmt -> fetchAll(PDO::FETCH_CLASS);

    $stmt -> close();

    $stmt -= null;

  }

  static public function update($tabla, $datos){


$stmt = Conexion::conectar()->prepare("UPDATE $tabla SET  nombre=:nombre, categoria=:categoria, estado =:estado  WHERE id = :id");


    $stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
    $stmt -> bindParam(":categoria", $datos["categoria"], PDO::PARAM_INT);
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

    $stmt-> close();

    $stmt = null;

  }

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

}
?>