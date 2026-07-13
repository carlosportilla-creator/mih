<?php
require_once "conexion.php";
class ModeloEspecies {

    /*=============================================
    /*======== DESPLEGAR  especies   ===============
    =============================================*/
    static public function index($tabla){

      $stmt = Conexion::conectar()->prepare("SELECT  a.*, b.nombre as nombreum, c.nombre as nombretipo  
                                              FROM especiesvariedades a, unidadmedida b, tipoespecie c 
                                              where a.unidadmedida = b.id
                                              AND  a.tipo = c.id; ");
      $stmt -> execute();
      return $stmt -> fetchAll(PDO::FETCH_CLASS);
      $stmt -> close();

    }

  /*============================================= */
  /*CREACION especies                                */
  /*==============================================*/

  static public function create($tabla, $datos){


    $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(tratamientovino,tipo,carozo,unidadmedida,nombrecientifico,descripcioningles,descripcion,codigoarancel,codigo,usuario,estado) VALUES (:tratamientovino,:tipo,:carozo,:unidadmedida,:nombrecientifico,:descripcioningles,:descripcion,:codigoarancel,:codigo,:usuario, 1)");



    $stmt -> bindParam(":tratamientovino", $datos["tratamientovino"], PDO::PARAM_STR);
    $stmt -> bindParam(":tipo", $datos["tipo"], PDO::PARAM_STR);
    $stmt -> bindParam(":carozo", $datos["carozo"], PDO::PARAM_STR);
    $stmt -> bindParam(":unidadmedida", $datos["unidadmedida"], PDO::PARAM_STR);
    $stmt -> bindParam(":nombrecientifico", $datos["nombrecientifico"], PDO::PARAM_STR);
    $stmt -> bindParam(":descripcioningles", $datos["descripcioningles"], PDO::PARAM_STR);
    $stmt -> bindParam(":descripcion", $datos["descripcion"], PDO::PARAM_STR);
    $stmt -> bindParam(":codigoarancel", $datos["codigoarancel"], PDO::PARAM_STR);
    $stmt -> bindParam(":codigo", $datos["codigo"], PDO::PARAM_STR);
    $stmt -> bindParam(":usuario", $datos["usuario"], PDO::PARAM_STR);



    if($stmt -> execute()){

      $stmt2 = Conexion::conectar()->prepare("SELECT id FROM $tabla order by id desc limit 1 ");

      $stmt2 -> execute();

      return $stmt2 -> fetchAll(PDO::FETCH_CLASS);

    }else{

    //	print_r(Conexion::conectar()->errorInfo());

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

       /*=============================================
  Mostrar solo uno
  =============================================*/

  static public function show($tabla, $id){

    $stmt = Conexion::conectar()->prepare("SELECT a.*, b.codigo as unidadmedidacodigo FROM $tabla a LEFT JOIN unidadmedida b ON a.unidadmedida = b.id WHERE a.id=:id");


    $stmt -> bindParam(":id", $id, PDO::PARAM_INT);

    $stmt -> execute();

    return $stmt -> fetchAll(PDO::FETCH_CLASS);

    $stmt -> close();

    $stmt -= null;

  }

  static public function update($tabla, $datos){


$stmt = Conexion::conectar()->prepare("UPDATE $tabla SET  tratamientovino=:tratamientovino, tipo=:tipo, carozo=:carozo, unidadmedida=:unidadmedida, nombrecientifico=:nombrecientifico, descripcioningles=:descripcioningles, descripcion=:descripcion, codigoarancel=:codigoarancel, codigo=:codigo,  estado =:estado  WHERE id = :id");


    $stmt -> bindParam(":tratamientovino", $datos["tratamientovino"], PDO::PARAM_STR);
    $stmt -> bindParam(":tipo", $datos["tipo"], PDO::PARAM_STR);
    $stmt -> bindParam(":carozo", $datos["carozo"], PDO::PARAM_STR);
    $stmt -> bindParam(":unidadmedida", $datos["unidadmedida"], PDO::PARAM_STR);
    $stmt -> bindParam(":nombrecientifico", $datos["nombrecientifico"], PDO::PARAM_STR);
    $stmt -> bindParam(":descripcioningles", $datos["descripcioningles"], PDO::PARAM_STR);
    $stmt -> bindParam(":descripcion", $datos["descripcion"], PDO::PARAM_STR);
    $stmt -> bindParam(":codigoarancel", $datos["codigoarancel"], PDO::PARAM_STR);
    $stmt -> bindParam(":codigo", $datos["codigo"], PDO::PARAM_STR);
    $stmt -> bindParam(":estado", $datos["estado"], PDO::PARAM_INT);
    $stmt -> bindParam(":id", $datos["id"], PDO::PARAM_INT);





    if($stmt -> execute()){

      return "ok";

    }else{

    //	print_r(Conexion::conectar()->errorInfo());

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
  //uso general
  static public function indexselectcliente($tabla, $id)
  {
    
    
    $aux = $id . "%";
    $stmt = Conexion::conectar()->prepare("SELECT d.id, d.codigo, d.descripcion
                                                from clientes a, clientes_variedades b, variedades c, especiesvariedades d
                                                where a.rut like :aux
                                                and a.id = b.cliente
                                                and c.id = b.variedad
                                                and c.especie = d.codigo
                                                group by d.id
                                                order by d.descripcion; ");

    $stmt->bindParam(":aux", $aux, PDO::PARAM_STR);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->close();
    $stmt -= null;
  }
    // solo para dsp dus
    static public function indexselectcliente2($tabla, $id)
  {
    
    
    $aux = $id . "%";
    $stmt = Conexion::conectar()->prepare("SELECT d.id, d.codigo, d.descripcion
                                                from clientes a, clientes_variedades b, variedades c, especiesvariedades d
                                                where a.rut like :aux
                                                and a.id = b.cliente
                                                and c.id = b.variedad
                                                and c.especie = d.id
                                                group by d.id
                                                order by d.descripcion; ");

    $stmt->bindParam(":aux", $aux, PDO::PARAM_STR);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->close();
    $stmt -= null;
  }

}
?>