<?php

require_once "conexion.php";

class ModeloOT
{

  /*=============================================
	Mostrar todos las regiones
	=============================================*/

  static public function index($tabla, $datos = null)
  {
    $condicionFecha = "";
    if ($datos && !empty($datos["fechaInicio"]) && !empty($datos["fechaFin"])) {
      $condicionFecha = " AND DATE(a.fecha) BETWEEN :fechaInicio AND :fechaFin ";
    }
    $stmt = Conexion::conectar()->prepare("SELECT  a.id,
													   a.tipo,
													   a.usuario,
													   a.fecha,
													   a.fechamodificacion,
													   b.nombre as nombreusuario,
													   d.fechaedt,
													   d.horaedt,
													   IF(a.nave = 1, CONCAT('T', DATE_FORMAT(a.fecha, '%Y%m%d')), c.nombre) as nave,
													   d.manifiesto,
													   'S/I' as dus,
													   e.nombre as nombrepuerto,
													   (SELECT IF(EXISTS(
													       SELECT 1 
													       FROM dus 
													       INNER JOIN dus_encabezado ON dus.id = dus_encabezado.instructivo
													       WHERE dus.ot = a.id 
													         AND dus.estado = 1
													         AND dus_encabezado.aduanadespacho IS NOT NULL
													   ), 1, 0)) AS tiene_despacho
												FROM $tabla a, usuarios b, naves c, ot_puertoembarque d, puertos e
												where a.estado = 1
												and  a.usuario = b.id
												and a.nave = c.id
												and a.id = d.ot
												and ( (d.puerto != 0 AND e.codigo = d.puerto) OR (d.puerto = 0 AND d.idpuerto != 0 AND e.id = d.idpuerto) OR (d.puerto = 0 AND d.idpuerto = 0 AND e.codigo = d.puerto) )
												and d.estado=1
                        $condicionFecha
												order by a.id desc ");

    if ($condicionFecha != "") {
      $fInicio = $datos["fechaInicio"];
      $fFin = $datos["fechaFin"];
      $stmt->bindParam(":fechaInicio", $fInicio, PDO::PARAM_STR);
      $stmt->bindParam(":fechaFin", $fFin, PDO::PARAM_STR);
    }

    $stmt->execute();
    $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
    return $resultado;
  }


  /*=============================================
	Creación
	=============================================*/

  static public function create($tabla, $datos)
  {


    $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(tipo, usuario, operador,tipoviaje,nave,puertoembarque,puertodestino,compania,obs,estado)
													VALUES (:tipo, :usuario,:operador,:tipoviaje,:nave,:puertoembarque,:puertodestino,:compania,:obs, 1)");

    $stmt->bindParam(":tipo", $datos["tipo"], PDO::PARAM_INT);
    $stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);
    $stmt->bindParam(":operador", $datos["operador"], PDO::PARAM_INT);
    $stmt->bindParam(":tipoviaje", $datos["tipoviaje"], PDO::PARAM_INT);
    $stmt->bindParam(":nave", $datos["nave"], PDO::PARAM_INT);
    $stmt->bindParam(":puertoembarque", $datos["puertoembarque"], PDO::PARAM_INT);
    $stmt->bindParam(":puertodestino", $datos["puertodestino"], PDO::PARAM_INT);
    $stmt->bindParam(":compania", $datos["compania"], PDO::PARAM_INT);
    $stmt->bindParam(":obs", $datos["obs"], PDO::PARAM_STR);



    if ($stmt->execute()) {
      $stmt2 = Conexion::conectar()->prepare("SELECT id FROM ot order by id desc limit 1 ");
      $stmt2->execute();
      $resultado = $stmt2->fetchAll(PDO::FETCH_CLASS);
      $stmt->closeCursor();
      $stmt = null;
      $stmt2->closeCursor();
      $stmt2 = null;
      return $resultado;
    } else {
      $error3 = $stmt->errorInfo();
      $json = array(
        "status" => 404,
        "detalle" => $error3
      );
      echo json_encode($json, true);
      $stmt->closeCursor();
      $stmt = null;
      return;
    }
  }
  /*=============================================
	Creación det
	=============================================*/

  static public function createdet($tabla, $datos)
  {



    if ($datos["tipo"] == "1") {

      $check = Conexion::conectar()->prepare("SELECT id FROM ot_puertoembarque WHERE ot = :ot AND idpuerto = :idcodigo LIMIT 1");
      $check->bindParam(":ot", $datos["ot"], PDO::PARAM_INT);
      $check->bindParam(":idcodigo", $datos["idcodigo"], PDO::PARAM_INT);
      $check->execute();
      $existing = $check->fetch();
      $check->closeCursor();

      if ($existing) {
        $stmt = Conexion::conectar()->prepare("UPDATE ot_puertoembarque SET estado = 1, idpuerto = :idcodigo, manifiesto = :manifiesto, fechaedt = :fecha, horaedt = :hora WHERE id = :id");
        $stmt->bindParam(":id", $existing["id"], PDO::PARAM_INT);
      } else {
        $stmt = Conexion::conectar()->prepare("INSERT INTO ot_puertoembarque(ot,puerto,idpuerto,manifiesto,fechaedt,horaedt,estado) VALUES (:ot, :codigo, :idcodigo, :manifiesto, :fecha, :hora, 1)");
        $stmt->bindParam(":ot", $datos["ot"], PDO::PARAM_INT);
        $stmt->bindParam(":codigo", $datos["codigo"], PDO::PARAM_INT);
      }
      
      $stmt->bindParam(":idcodigo", $datos["idcodigo"], PDO::PARAM_INT);
      $stmt->bindParam(":manifiesto", $datos["manifiesto"], PDO::PARAM_INT);
      $stmt->bindParam(":fecha", $datos["fechamanifiesto"], PDO::PARAM_STR);
      $stmt->bindParam(":hora", $datos["horamanifiesto"], PDO::PARAM_STR);
      if ($stmt->execute()) {

        // ==========================================
        // CASCADA A DUS (DOCUMENTOS DE TRANSPORTE)
        // ==========================================
        // Sincroniza manifiesto hacia DUS activo (Restricción: NO debe estar legalizado ni transmitido)
        if (!empty($datos["manifiesto"])) {
          try {
            $stmtTrigger = Conexion::conectar()->prepare("
                UPDATE dus_documentos_de_transporte ddt
                INNER JOIN dus d ON d.id = ddt.instructivo
                INNER JOIN ot o ON o.id = d.ot
                LEFT JOIN naves n ON n.id = o.nave
                SET 
                    ddt.rutanumerodenave = :manifiesto,
                    ddt.nombrenave = IF(o.nave = 1, CONCAT('T', DATE_FORMAT(o.fecha, '%Y%m%d')), n.nombre)
                WHERE d.ot = :ot 
                AND d.estado = 1 
                AND ddt.estado = 1
                AND d.status NOT IN (3, 4, 5)
            ");
            $stmtTrigger->bindParam(":manifiesto", $datos["manifiesto"], PDO::PARAM_STR);
            $stmtTrigger->bindParam(":ot", $datos["ot"], PDO::PARAM_INT);
            $stmtTrigger->execute();
            $stmtTrigger->closeCursor();
            $stmtTrigger = null;
          } catch (Exception $e) {
            error_log("Error en cascada DUS desde createdet: " . $e->getMessage());
          }
        }

        $stmt->closeCursor();
        $stmt = null;
        return "ok";
      } else {
        $error3 = $stmt->errorInfo();
        $json = array(
          "status" => 404,
          "detalle" => $error3
        );
        echo json_encode($json, true);
        $stmt->closeCursor();
        $stmt = null;
        return;
      }
    }

    if ($datos["tipo"] == "2") {

      $check = Conexion::conectar()->prepare("SELECT id FROM ot_puertodestino WHERE ot = :ot AND idpuerto = :idcodigo LIMIT 1");
      $check->bindParam(":ot", $datos["ot"], PDO::PARAM_INT);
      $check->bindParam(":idcodigo", $datos["idcodigo"], PDO::PARAM_INT);
      $check->execute();
      $existing = $check->fetch();
      $check->closeCursor();

      if ($existing) {
        $stmt = Conexion::conectar()->prepare("UPDATE ot_puertodestino SET estado = 1, idpuerto = :idcodigo, fechaeta = :fecha, horaeta = :hora WHERE id = :id");
        $stmt->bindParam(":id", $existing["id"], PDO::PARAM_INT);
      } else {
        $stmt = Conexion::conectar()->prepare("INSERT INTO ot_puertodestino(ot,puerto,idpuerto,fechaeta,horaeta,estado) VALUES (:ot, :codigo,:idcodigo,:fecha,:hora, 1)");
        $stmt->bindParam(":ot", $datos["ot"], PDO::PARAM_INT);
        $stmt->bindParam(":codigo", $datos["codigo"], PDO::PARAM_INT);
      }

      $stmt->bindParam(":idcodigo", $datos["idcodigo"], PDO::PARAM_INT);
      $stmt->bindParam(":fecha", $datos["fechamanifiesto"], PDO::PARAM_STR);
      $stmt->bindParam(":hora", $datos["horamanifiesto"], PDO::PARAM_STR);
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
      $stmt->closeCursor();
      $stmt = null;
    }

    if ($datos["tipo"] == "3") {

      $check = Conexion::conectar()->prepare("SELECT id FROM ot_compania WHERE ot = :ot AND compania = :codigo LIMIT 1");
      $check->bindParam(":ot", $datos["ot"], PDO::PARAM_INT);
      $check->bindParam(":codigo", $datos["codigo"], PDO::PARAM_INT);
      $check->execute();
      $existing = $check->fetch();
      $check->closeCursor();

      if ($existing) {
        $stmt = Conexion::conectar()->prepare("UPDATE ot_compania SET estado = 1 WHERE id = :id");
        $stmt->bindParam(":id", $existing["id"], PDO::PARAM_INT);
      } else {
        $stmt = Conexion::conectar()->prepare("INSERT INTO ot_compania(ot,compania,estado) VALUES (:ot, :codigo, 1)");
        $stmt->bindParam(":ot", $datos["ot"], PDO::PARAM_INT);
        $stmt->bindParam(":codigo", $datos["codigo"], PDO::PARAM_INT);
      }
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
      $stmt->closeCursor();
      $stmt = null;
    }
  }

  static public function consultaclaracion($tabla, $datos)
  {


    $stmt = Conexion::conectar()->prepare("SELECT count(*) as cantidad
												FROM $tabla a
												WHERE a.estado = 1
												AND a.ot = :ot
												AND a.manifiesto = :manifiesto
												AND a.cliente = :cliente ");


    $stmt->bindParam(":ot", $datos["ot"], PDO::PARAM_INT);
    $stmt->bindParam(":manifiesto", $datos["manifiesto"], PDO::PARAM_INT);
    $stmt->bindParam(":cliente", $datos["cliente"], PDO::PARAM_INT);


    $stmt->execute();
    $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
    return $resultado;
  }

  static public function consultamanifiesto($tabla, $datos)
  {

    $stmt = Conexion::conectar()->prepare("SELECT count(a.id) as cantidad FROM ot_puertoembarque a INNER JOIN ot b ON a.ot = b.id WHERE a.manifiesto = :manifiesto AND a.estado = 1 AND b.estado = 1;");
    $stmt->bindParam(":manifiesto", $datos["manifiesto"], PDO::PARAM_INT);

    $stmt->execute();
    $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
    return $resultado;
  }

  static public function consultamanifiestoot($tabla, $datos)
  {

    $stmt = Conexion::conectar()->prepare("SELECT count(*) as cantidad FROM ot_puertoembarque WHERE manifiesto = :manifiesto AND ot = :ot AND estado = 1; ");
    $stmt->bindParam(":manifiesto", $datos["manifiesto"], PDO::PARAM_INT);
    $stmt->bindParam(":ot", $datos["ot"], PDO::PARAM_INT);

    $stmt->execute();
    $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
    return $resultado;
  }

  static public function obtdeclarados($tabla, $datos)
  {

    //DESPLEGUE DE TODOS LOS ESTADOS DE DECLARADOS
    $stmt = Conexion::conectar()->prepare("SELECT a.*, b.nombre as clientenombre
												FROM $tabla a, clientes b
												WHERE a.estado in (1,2,3)
												AND a.ot = :ot
												AND a.manifiesto = :manifiesto
												AND a.cliente = b.id ");


    $stmt->bindParam(":ot", $datos["ot"], PDO::PARAM_INT);
    $stmt->bindParam(":manifiesto", $datos["manifiesto"], PDO::PARAM_INT);


    $stmt->execute();
    $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
    return $resultado;
  }

  static public function createdeclaracion($tabla, $datos)
  {

    $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(ot,manifiesto,cliente,tipocarga,unidades,fecha,fechamodicacion,estado)
			VALUES (:ot, :manifiesto, :cliente, :tipo, :unidades, :fecha,:fechamodicacion, 1)");
    $stmt->bindParam(":ot", $datos["ot"], PDO::PARAM_INT);
    $stmt->bindParam(":manifiesto", $datos["manifiesto"], PDO::PARAM_INT);
    $stmt->bindParam(":cliente", $datos["cliente"], PDO::PARAM_STR);
    $stmt->bindParam(":tipo", $datos["tipo"], PDO::PARAM_STR);
    $stmt->bindParam(":unidades", $datos["unidades"], PDO::PARAM_INT);
    $stmt->bindParam(":fecha", $datos["fecha"], PDO::PARAM_STR);
    $stmt->bindParam(":fechamodicacion", $datos["fecha"], PDO::PARAM_STR);

    if ($stmt->execute()) {
      $stmt->closeCursor();
      $stmt = null;
      return "ok";
    } else {
      $error3 = $stmt->errorInfo();
      $json = array(
        "status" => 404,
        "detalle" => $error3
      );
      echo json_encode($json, true);
      $stmt->closeCursor();
      $stmt = null;
      return;
    }
  }

  static public function updatedeclaracion($tabla, $datos)
  {

    $stmt = Conexion::conectar()->prepare("UPDATE $tabla
												SET    tipocarga = :tipo,
													   unidades = :unidades
												WHERE ot = :ot
												AND manifiesto = :manifiesto
												AND cliente = :cliente ");


    $stmt->bindParam(":tipo", $datos["tipo"], PDO::PARAM_INT);
    $stmt->bindParam(":unidades", $datos["unidades"], PDO::PARAM_INT);
    $stmt->bindParam(":ot", $datos["ot"], PDO::PARAM_INT);
    $stmt->bindParam(":manifiesto", $datos["manifiesto"], PDO::PARAM_INT);
    $stmt->bindParam(":cliente", $datos["cliente"], PDO::PARAM_INT);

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

    $stmt->closeCursor();
    $stmt = null;
  }

  /*=============================================
	Mostrar solo una regiones
	=============================================*/

  static public function show($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("SELECT a.id,
		                                              a.tipo,
                                                  a.operador,
                                                  a.tipoviaje,
                                                  a.nave,
                                                  b.nombre as nombrenave,
                                                  a.puertoembarque,
                                                  (select aa.nombre from puertos aa where aa.codigo = a.puertoembarque limit 1) as nombrepembarque,
                                                  a.puertodestino,
                                                  (select bb.nombre from puertos bb where bb.codigo = a.puertodestino limit 1) as nombrepdestino,
                                                  a.compania,
                                                  (select cc.razon from clientes cc where cc.id = a.compania limit 1 ) as nombrecompania,
                                                  a.obs
                                              FROM $tabla a, naves b
                                              WHERE a.id=:id
                                              AND a.nave = b.id
                                              order by a.id desc
                                              ");

    /*
   (select nombre from puertos aa where aa.id = a.puertoembarque limit 1) as nombrepembarque,
    (select nombre from uesrtos bb where bb.id = a.puertodestino limit 1) as nombrepdestino
  */
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);

    $stmt->execute();
    $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
    return $resultado;
  }
  static public function showmanifiesto($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla a WHERE a.id=:id ");

    $stmt->bindParam(":id", $id, PDO::PARAM_INT);

    $stmt->execute();
    $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
    return $resultado;
  }
  /*=============================================
	ACUALIZACION de una region
	=============================================*/
  static public function elidet($tabla, $id)
  {

    $stmt2 = Conexion::conectar()->prepare("UPDATE ot_compania SET estado = 0 WHERE ot = :id");
    $stmt2->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt2->execute();

    $stmt3 = Conexion::conectar()->prepare("UPDATE ot_puertodestino SET estado = 0 WHERE ot = :id");
    $stmt3->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt3->execute();

    $stmt4 = Conexion::conectar()->prepare("UPDATE ot_puertoembarque SET estado = 0 WHERE ot = :id");
    $stmt4->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt4->execute();

    return "ok";
  }
  static public function update($tabla, $datos)
  {


    $stmt = Conexion::conectar()->prepare("UPDATE $tabla
				SET   operador = :operador,
				      tipoviaje = :tipoviaje,
				      nave = :nave,
				      obs = :obs
				WHERE id = :id");

    $stmt->bindParam(":operador", $datos["operador"], PDO::PARAM_STR);
    $stmt->bindParam(":tipoviaje", $datos["tipoviaje"], PDO::PARAM_STR);
    $stmt->bindParam(":nave", $datos["nave"], PDO::PARAM_STR);
    $stmt->bindParam(":obs", $datos["obs"], PDO::PARAM_STR);
    $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);


    if ($stmt->execute()) {
      $stmt->closeCursor();
      $stmt = null;
      return "ok";
    } else {
      $error3 = $stmt->errorInfo();
      $json = array(
        "status" => 404,
        "detalle" => $error3
      );
      echo json_encode($json, true);
      $stmt->closeCursor();
      $stmt = null;
      return;
    }
  }

  /*=============================================
	ACUALIZACION
	=============================================*/
  /**
   * Actualiza manifiesto de puerto por OT y sincroniza documento de transporte DUS.
   *
   * @param string $tabla
   * @param array $datos
   * @return string|void
   */
  static public function updatemanifiesto($tabla, $datos)
  {
    $db = Conexion::conectar();

    // Actualiza manifiesto en tabla base
    $stmt = $db->prepare("UPDATE $tabla
                          SET manifiesto = :manifiesto
                          WHERE puerto = :id
                          AND ot = :ot");

    $stmt->bindParam(":manifiesto", $datos["manifiesto"], PDO::PARAM_INT);
    $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);
    $stmt->bindParam(":ot", $datos["ot"], PDO::PARAM_INT);

    if ($stmt->execute()) {
      // Sincroniza manifiesto hacia DUS activo (Restricción: NO debe estar legalizado)
      if (!empty($datos["manifiesto"])) {
        try {
          // Extraer nombre de la nave desde la OT para actualizar ambos campos en cascada
          $stmtTrigger = $db->prepare("
              UPDATE dus_documentos_de_transporte ddt
              INNER JOIN dus d ON d.id = ddt.instructivo
              INNER JOIN ot o ON o.id = d.ot
              LEFT JOIN naves n ON n.id = o.nave
              SET 
                  ddt.rutanumerodenave = :manifiesto,
                  ddt.nombrenave = IF(o.nave = 1, CONCAT('T', DATE_FORMAT(o.fecha, '%Y%m%d')), n.nombre)
              WHERE d.ot = :ot 
              AND d.estado = 1 
              AND ddt.estado = 1
              AND d.status NOT IN (3, 4, 5) -- NO actualizar instructivos ya legalizados o transmitidos
          ");
          $stmtTrigger->bindParam(":manifiesto", $datos["manifiesto"], PDO::PARAM_STR);
          $stmtTrigger->bindParam(":ot", $datos["ot"], PDO::PARAM_INT);
          $stmtTrigger->execute();
          
          $stmtTrigger->closeCursor();
          $stmtTrigger = null;
        } catch (Exception $e) {
          error_log("Error en ModeloOrdenTrabajo::updatemanifiesto (Sincronización DUS) - " . $e->getMessage());
        }
      }

      $stmt->closeCursor();
      $stmt = null;
      return "ok";
    } else {
      $errorInfo = $stmt->errorInfo();
      $json = array(
        "status" => 404,
        "detalle" => $errorInfo
      );
      echo json_encode($json, true);

      $stmt->closeCursor();
      $stmt = null;
      return;
    }
  }

  /*=============================================
	Borrar REGIONs
	=============================================*/

  static public function delete($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET estado = 0 WHERE id = :id");

    $stmt->bindParam(":id", $id, PDO::PARAM_INT);

    if ($stmt->execute()) {
      $stmt->closeCursor();
      $stmt = null;
      return "ok";
    } else {
      print_r(Conexion::conectar()->errorInfo());
      $stmt->closeCursor();
      $stmt = null;
      return "error";
    }
  }

  /**
   * Función para mover (rolear) TODOS los instructivos (DUS) activos de una OT a otra.
   * Incluye validaciones de negocio antes de realizar la actualización.
   */
  static public function RoleoIntructivos($tabla, $datos)
  {
    $ot_origen = $datos["ot_origen"];
    $ot_destino = $datos["ot_destino"];

    // 1. Validación: evitar que origen y destino sean iguales
    if ($ot_origen == $ot_destino) {
      return array("error" => true, "mensaje" => "La OT destino no puede ser igual a la OT origen");
    }

    $pdo = Conexion::conectar();

    // 2. Validación: verificar que existan registros en la OT origen
    $stmtCheck = $pdo->prepare("SELECT count(*) FROM dus WHERE ot = :ot_origen AND estado = 1");
    $stmtCheck->bindParam(":ot_origen", $ot_origen, PDO::PARAM_INT);
    $stmtCheck->execute();
    $count = $stmtCheck->fetchColumn();
    $stmtCheck = null;

    if ($count == 0) {
      return array("error" => true, "mensaje" => "No existen registros activos en la OT origen");
    }

    // 3. Actualización: mover todos los registros activos
    $stmt = $pdo->prepare("UPDATE dus SET ot = :ot_destino WHERE ot = :ot_origen AND estado = 1");
    $stmt->bindParam(":ot_destino", $ot_destino, PDO::PARAM_INT);
    $stmt->bindParam(":ot_origen", $ot_origen, PDO::PARAM_INT);

    if ($stmt->execute()) {
      $rows = $stmt->rowCount();
      $stmt = null;
      return array("ok" => true, "mensaje" => "Se movieron $rows registros de OT $ot_origen a OT $ot_destino");
    } else {
      $error = $stmt->errorInfo();
      $stmt = null;
      return array("error" => true, "mensaje" => $error);
    }
  }

  /**
   * Función para mover (rolear) UN instructivo (DUS) específico de una OT a otra.
   * Incluye validaciones de existencia y estado del DUS.
   */
  static public function RoleoUnico($tabla, $datos)
  {
    $id_dus = $datos["id_dus"];
    $ot_destino = $datos["ot_destino"];

    $pdo = Conexion::conectar();

    // 1. Validar que el registro exista y esté activo, y obtener su OT actual
    $stmtCheck = $pdo->prepare("SELECT ot FROM dus WHERE id = :id_dus AND estado = 1 LIMIT 1");
    $stmtCheck->bindParam(":id_dus", $id_dus, PDO::PARAM_INT);
    $stmtCheck->execute();
    $result = $stmtCheck->fetch(PDO::FETCH_ASSOC);
    $stmtCheck = null;

    if (!$result) {
      return array("error" => true, "mensaje" => "El instructivo no existe o no está activo");
    }

    $ot_origen = $result['ot'];

    // 2. Validar que destino sea distinto
    if ($ot_origen == $ot_destino) {
      return array("error" => true, "mensaje" => "La OT destino no puede ser igual a la OT origen");
    }

    // 3. Actualizar solo ese registro
    $stmt = $pdo->prepare("UPDATE dus SET ot = :ot_destino WHERE id = :id_dus AND estado = 1");
    $stmt->bindParam(":ot_destino", $ot_destino, PDO::PARAM_INT);
    $stmt->bindParam(":id_dus", $id_dus, PDO::PARAM_INT);

    if ($stmt->execute()) {
      $stmt = null;
      return array("ok" => true, "mensaje" => "Se movió el instructivo id = $id_dus de OT $ot_origen a OT $ot_destino");
    } else {
      $error = $stmt->errorInfo();
      $stmt = null;
      return array("error" => true, "mensaje" => $error);
    }
  }


  /**
   * Cuenta cuántos instructivos (DUS) activos tiene una OT
   */
  public static function contarInstructivosPorOT($tabla, $otId)
  {
    $stmt = Conexion::conectar()->prepare("SELECT COUNT(*) as total FROM dus WHERE ot = :otId AND estado = 1");

    $stmt->bindParam(":otId", $otId, PDO::PARAM_INT);
    $stmt->execute();

    $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
    $stmt->closeCursor();
    $stmt = null;

    return $resultado['total'];
  }

  public static function actdeclarados($tabla, $datos)
  {
    $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET unidades = :unidades WHERE id = :id");

    $stmt->bindParam(":unidades", $datos["unidades"], PDO::PARAM_INT);
    $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);

    if ($stmt->execute()) {
      $stmt->closeCursor();
      $stmt = null;
      return "ok";
    } else {
      $stmt->closeCursor();
      $stmt = null;
      return "error";
    }
  }
}
