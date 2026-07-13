<?php

require_once "conexion.php";

class ModeloEspecies
{

  /*=============================================
	Mostrar todos las EV
	=============================================*/

  static public function index($tabla)
  {



    $stmt = Conexion::conectar()->prepare("SELECT  *
												FROM $tabla a
												where a.estado = 1
												order by a.descripcion asc ");


    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_CLASS);

    $stmt->close();

    $stmt -= null;
  }


  /*=============================================
	Creación de una EV
	=============================================*/

  static public function create($tabla, $datos)
  {


    $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(codigo,codigosizeal,codigosaam,tipo,indice, descripcion, descripcioningles, nombrecientifico, codigoarancel, unidadmedida,carozo, tratamientovino, usuario, estado)
                                                 VALUES (:codigo, :codigosizeal,:codigosaam, :tipo,:indice, :descripcion, :descripcioningl, :nombrecientifico, :arancel, :unidad, :carozo, :vino, :usuario, 1)");

    $stmt->bindParam(":codigo", $datos["codigo"], PDO::PARAM_INT);
    $stmt->bindParam(":codigosizeal", $datos["codigosiz"], PDO::PARAM_STR);
    $stmt->bindParam(":codigosaam", $datos["codigosaam"], PDO::PARAM_STR);
    $stmt->bindParam(":tipo", $datos["tipo"], PDO::PARAM_INT);
    $stmt->bindParam(":indice", $datos["indice"], PDO::PARAM_INT);
    $stmt->bindParam(":descripcion", $datos["descripcion"], PDO::PARAM_STR);
    $stmt->bindParam(":descripcioningl", $datos["descripcioningl"], PDO::PARAM_STR);
    $stmt->bindParam(":nombrecientifico", $datos["nombrecientifico"], PDO::PARAM_STR);
    $stmt->bindParam(":arancel", $datos["arancel"], PDO::PARAM_INT);
    $stmt->bindParam(":unidad", $datos["unidad"], PDO::PARAM_INT);
    $stmt->bindParam(":carozo", $datos["carozo"], PDO::PARAM_INT);
    $stmt->bindParam(":vino", $datos["vino"], PDO::PARAM_INT);
    $stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);


    if ($stmt->execute()) {

      $stmt2 = Conexion::conectar()->prepare("SELECT id FROM especiesvariedades order by id desc limit 1 ");

      $stmt2->execute();

      return $stmt2->fetchAll(PDO::FETCH_CLASS);
    } else {

      //	print_r(Conexion::conectar()->errorInfo());

      $error3 = $stmt->execute();
      $json = array(
        "status" => 404,
        "detalle" => $error3 . "-" . $datos["arancel"]

      );

      echo json_encode($json, true);

      return;
    }

    $stmt->close();

    $stmt = null;

    $stmt2->close();

    $stmt2 = null;
  }

  /*=============================================
	Mostrar solo una regiones
	=============================================*/

  static public function show($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE id=:id");


    $stmt->bindParam(":id", $id, PDO::PARAM_INT);

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_CLASS);

    $stmt->close();

    $stmt -= null;
  }

  /*=============================================
	ACUALIZACION de una region
	=============================================*/

  static public function update($tabla, $datos)
  {


    $stmt = Conexion::conectar()->prepare("UPDATE $tabla
		                                        SET   codigo       = :codigo,
												      codigosizeal = :codigosizeal,
													  codigosaam   = :codigosaam,
													  tipo         = :tipo,
													  indice         = :indice,
													  descripcion  = :descripcion,
													  descripcioningles  = :descripcioningles,
													  nombrecientifico   = :nombrecientifico,
													  codigoarancel    = :codigoarancel,
													  unidadmedida     = :unidadmedida,
													  carozo      = :carozo,
													  tratamientovino      = :tratamientovino
												WHERE id = :id");

    $stmt->bindParam(":codigo", $datos["codigo"], PDO::PARAM_INT);
    $stmt->bindParam(":codigosizeal", $datos["codigosizeal"], PDO::PARAM_STR);
    $stmt->bindParam(":codigosaam", $datos["codigosaam"], PDO::PARAM_STR);
    $stmt->bindParam(":tipo", $datos["tipo"], PDO::PARAM_STR);
    $stmt->bindParam(":indice", $datos["indice"], PDO::PARAM_STR);
    $stmt->bindParam(":descripcion", $datos["descripcion"], PDO::PARAM_STR);
    $stmt->bindParam(":descripcioningles", $datos["descripcioningles"], PDO::PARAM_STR);
    $stmt->bindParam(":nombrecientifico", $datos["nombrecientifico"], PDO::PARAM_STR);
    $stmt->bindParam(":codigoarancel", $datos["codigoarancel"], PDO::PARAM_STR);
    $stmt->bindParam(":unidadmedida", $datos["unidadmedida"], PDO::PARAM_STR);
    $stmt->bindParam(":carozo", $datos["carozo"], PDO::PARAM_STR);
    $stmt->bindParam(":tratamientovino", $datos["tratamientovino"], PDO::PARAM_STR);
    $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);



    if ($stmt->execute()) {

      return "ok";
    } else {

      //	print_r(Conexion::conectar()->errorInfo());

      $error3 = $stmt->execute();
      $json = array(
        "status" => 404,
        "detalle" => $error3

      );

      echo json_encode($json, true);

      return;
    }

    $stmt->close();

    $stmt = null;
  }


  /*=============================================
	Borrar ESPECIE
	=============================================*/

  static public function delete($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET estado = 0 WHERE id = :id");

    $stmt->bindParam(":id", $id, PDO::PARAM_INT);

    if ($stmt->execute()) {

      return "ok";
    } else {

      print_r(Conexion::conectar()->errorInfo());
    }

    $stmt->close();

    $stmt = null;
  }
}
