<?php
require_once "conexion.php";

class ModeloCertificacion
{

  static public function index($tabla)
  {
    // Consulta optimizada - Usa subqueries para evitar duplicados
    // Obtiene la primera declaración y primer puerto para cada OT
    $stmt = Conexion::conectar()->prepare("SELECT
                a.id,
                a.fechamodificacion,
                a.puertoembarque,
                a.nave,
                (SELECT b_sub.manifiesto
                 FROM declaracioncarga b_sub
                 WHERE b_sub.ot = a.id
                 ORDER BY b_sub.id ASC
                 LIMIT 1) AS manifiesto,
                (SELECT c_sub.nombre
                 FROM declaracioncarga b_sub2
                 INNER JOIN clientes c_sub ON b_sub2.cliente = c_sub.id
                 WHERE b_sub2.ot = a.id
                 ORDER BY b_sub2.id ASC
                 LIMIT 1) AS nombrecliente,
                a.id AS ot,
                (SELECT e_sub.puerto
                 FROM ot_puertoembarque e_sub
                 WHERE e_sub.ot = a.id
                   AND e_sub.estado = 1
                 ORDER BY e_sub.id ASC
                 LIMIT 1) AS puerto,
                (SELECT d_sub.nombre
                 FROM ot_puertoembarque e_sub2
                 INNER JOIN puertos d_sub ON e_sub2.puerto = d_sub.codigo
                 WHERE e_sub2.ot = a.id
                   AND e_sub2.estado = 1
                 ORDER BY e_sub2.id ASC
                 LIMIT 1) AS nombrepuerto,
                (SELECT b_sub3.id
                 FROM declaracioncarga b_sub3
                 WHERE b_sub3.ot = a.id
                 ORDER BY b_sub3.id ASC
                 LIMIT 1) AS declaracion,
                f.nombre AS nombrenave
            FROM ot a
            LEFT JOIN naves f ON a.nave = f.id
            WHERE a.estado = 1
            ORDER BY a.id DESC");

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
  }

  static public function index2($tabla)
  {

    $stmt = Conexion::conectar()->prepare("SELECT a.*, b.nombre as nombreservicio
                                                            FROM solicitudesdepago a, tiposervicioproveedores b
                                                            WHERE a.tiposervicio = b.id
                                                            ");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->close();
    $stmt -= null;
  }

  static public function indexdetalle($tabla, $ot)
  {


    $stmt = Conexion::conectar()->prepare("SELECT a.id AS ot, b.id AS instructivo, c.aduanadespacho, c.aduanadv, d.resolucion, d.serie, d.fechavb, d.glosa, d.id as vb, e.nombre as cliente
                                                      FROM ot a, dus b, dus_encabezado c, dus_vistosbuenos d, dus_exportador e
                                                      WHERE a.id = :ot
                                                      AND a.id = b.ot
                                                      AND b.estado > 0
                                                      AND b.id = c.instructivo
                                                      AND c.estado = 2
                                                      AND b.id = d.instructivo
                                                      AND d.estado = 1
                                                      AND b.id = e.instructivo
                                                      AND e.estado = 1");
    $stmt->bindParam(":ot", $ot, PDO::PARAM_INT);

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->close();
    $stmt -= null;
  }

  static public function showdetalle($tabla, $id)
  {


    $stmt = Conexion::conectar()->prepare("SELECT a.codigo, a.instructivo, a.emision, a.item,a.notas, a.glosa, a.fechavb, a.serie, b.aduanadespacho, b.aduanadv, c.nombre as exportador, d.glosapuertoembarque51 as embarque, d.glosapuertodesembarque51 as destino
                                                   FROM dus_vistosbuenos a, dus_encabezado b, dus_exportador c, dus_destino_y_transporte d
                                                   WHERE a.id = :id
                                                   AND a.instructivo = b.instructivo
                                                   AND b.estado > 0
                                                   AND a.instructivo = c.instructivo
                                                   AND c.estado > 0
                                                   AND a.instructivo = d.instructivo
                                                   AND d.estado > 0
                                                  ");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->close();
    $stmt -= null;
  }

  static public function showdetalledus($tabla, $id)
  {


    $stmt = Conexion::conectar()->prepare("SELECT  b.aduanadespacho, b.aduanadv, c.nombre as exportador, d.glosapuertoembarque51 as embarque, d.glosapuertodesembarque51 as destino
                                                   FROM  dus_encabezado b, dus_exportador c, dus_destino_y_transporte d
                                                   WHERE b.instructivo = :id
                                                   AND b.instructivo = c.instructivo
                                                   AND c.estado > 0
                                                   AND b.instructivo = d.instructivo
                                                   AND d.estado > 0
                                                  ");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->close();
    $stmt -= null;
  }



  static public function update($tabla, $datos)
  {


    $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET  glosa=:tipo, codigo=:codigo,  fechavb=:fecha, serie=:serie, resolucion=:resolucion, emision=:emision, item=:item, notas=:notas, seleccionado=:seleccionado    WHERE id = :id");

    $stmt->bindParam(":tipo", $datos["tipo"], PDO::PARAM_STR);
    $stmt->bindParam(":codigo", $datos["tipocodigo"], PDO::PARAM_INT);
    $stmt->bindParam(":fecha", $datos["fecha"], PDO::PARAM_STR);
    $stmt->bindParam(":serie", $datos["serie"], PDO::PARAM_STR);
    $stmt->bindParam(":resolucion", $datos["serie"], PDO::PARAM_STR);
    $stmt->bindParam(":emision", $datos["emision"], PDO::PARAM_INT);
    $stmt->bindParam(":item", $datos["item"], PDO::PARAM_INT);
    $stmt->bindParam(":notas", $datos["notas"], PDO::PARAM_STR);
    $stmt->bindParam(":seleccionado", $datos["seleccionado"], PDO::PARAM_INT);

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

    $stmt = null;
  }

  static public function create($tabla, $datos)
  {


    $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(glosa,instructivo,fechavb,serie,secuencia,estado,dus,codigo,item,notas,resolucion,emision, seleccionado) VALUES (:tipo,:dus,:fecha,:serie,
                                                      (SELECT COALESCE(MAX(a.secuencia), 0) + 1 FROM (SELECT secuencia FROM dus_vistosbuenos WHERE instructivo = :instructivo AND estado = 1) AS a),
                                                       1,0,:codigo,:item,:notas,:resolucion,:emision, :seleccionado)");



    $stmt->bindParam(":tipo", $datos["tipo"], PDO::PARAM_STR);
    $stmt->bindParam(":dus", $datos["dus"], PDO::PARAM_INT);
    $stmt->bindParam(":fecha", $datos["fecha"], PDO::PARAM_STR);
    $stmt->bindParam(":serie", $datos["serie"], PDO::PARAM_STR);
    $stmt->bindParam(":instructivo", $datos["dus"], PDO::PARAM_INT);
    $stmt->bindParam(":codigo", $datos["tipocodigo"], PDO::PARAM_STR);
    $stmt->bindParam(":item", $datos["item"], PDO::PARAM_INT);
    $stmt->bindParam(":notas", $datos["notas"], PDO::PARAM_STR);
    $stmt->bindParam(":resolucion", $datos["serie"], PDO::PARAM_STR);
    $stmt->bindParam(":emision", $datos["emision"], PDO::PARAM_INT);
    $stmt->bindParam(":seleccionado", $datos["seleccionado"], PDO::PARAM_INT);

    /*
            INSERT INTO productos (codigo, id_producto, nombre)
                  VALUES (
                  'A',
                  (SELECT COALESCE(MAX(id_producto), 0) + 1 FROM productos WHERE codigo = 'A'),
                  'Nuevo producto A'
                  );
        */
    if ($stmt->execute()) {

      $stmt2 = Conexion::conectar()->prepare("SELECT id FROM $tabla order by id desc limit 1 ");

      $stmt2->execute();

      return $stmt2->fetchAll(PDO::FETCH_CLASS);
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

    $stmt2->close();

    $stmt2 = null;
  }
}
