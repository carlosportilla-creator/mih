
<?php

require_once "conexion.php";
require_once "app/Traits/RUTValidator.php";

class ModeloClientes
{
  use RUTValidator;


  /*=============================================
	 Mostrar todos las clientes
	=============================================*/

  static public function index($tabla)
  {


    //SELECT a.*, b.codigo as codigocomuna FROM clientes a, comunas b where a.comuna = b.id;
    $stmt = Conexion::conectar()->prepare("SELECT  a.*, b.codigo as codigocomuna
												FROM $tabla a, comunas b
												where a.estado >= 0
												and a.comuna = b.id
												order by a.razon asc ");


    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_CLASS);

    $stmt->closeCursor();

    $stmt = null;
  }

  static public function indexot($tabla, $manifiesto)
  {

    $stmt = Conexion::conectar()->prepare("SELECT clientes.id, clientes.nombre
                                                FROM ot, dus, dus_exportador, clientes, dus_encabezado, ot_puertoembarque
                                                WHERE ot_puertoembarque.manifiesto = :manifiesto
                                                AND ot.id = ot_puertoembarque.ot
                                                AND ot_puertoembarque.estado = 1
                                                AND dus.ot = ot.id
                                                AND dus.estado > 0
                                                AND dus_exportador.instructivo = dus.id
                                                AND (clientes.nombre = dus_exportador.nombre OR clientes.codigo = dus_exportador.rutexportador OR clientes.nombre LIKE CONCAT(dus_exportador.nombre, '%'))
                                                AND dus_encabezado.instructivo =  dus.id
                                                AND dus_encabezado.estado = 2
                                                GROUP BY clientes.id");

    $stmt->bindParam(":manifiesto", $manifiesto, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_CLASS);

    $stmt->closeCursor();

    $stmt = null;
  }


  static public function create($tabla, $datos)
  {

    // Procesar RUT usando el Trait
    /*
    $procesamientoRUT = self::procesarRUT($datos["rut"], $tabla);

    if (!$procesamientoRUT['exito']) {
      $json = array(
        "status" => self::obtenerCodigoErrorRUT($procesamientoRUT['error']),
        "detalle" => $procesamientoRUT['error']
      );
      echo json_encode($json, true);
      return;
    }

    */

    $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(rut,nombre,razon,giro,correo,fono,pais,region,comuna,direccion, usuario, estado) VALUES (:rut, :nombre, :razon,:giro,:correo,:fono,:pais,:region,:comuna,:direccion, :usuario, 1)");

    $stmt->bindParam(":rut", $datos["rut"], PDO::PARAM_STR);
    $stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
    $stmt->bindParam(":razon", $datos["razon"], PDO::PARAM_STR);
    $stmt->bindParam(":giro", $datos["giro"], PDO::PARAM_STR);
    $stmt->bindParam(":correo", $datos["correo"], PDO::PARAM_STR);
    $stmt->bindParam(":fono", $datos["fono"], PDO::PARAM_STR);
    $stmt->bindParam(":pais", $datos["pais"], PDO::PARAM_STR);
    $stmt->bindParam(":region", $datos["region"], PDO::PARAM_STR);
    $stmt->bindParam(":comuna", $datos["comuna"], PDO::PARAM_STR);
    $stmt->bindParam(":direccion", $datos["direccion"], PDO::PARAM_STR);
    $stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);


    if ($stmt->execute()) {

      $stmt2 = Conexion::conectar()->prepare("SELECT id FROM clientes order by id desc limit 1 ");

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

    $stmt->closeCursor();

    $stmt = null;

    $stmt2->closeCursor();

    $stmt2 = null;
  }


  static public function createconsig($tabla, $datos)
  {


    $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(cliente,idconsignatario, codigo, usuario, estado) VALUES (:cliente, :consignatario, :codigo, :usuario, 1)");

    $stmt->bindParam(":cliente", $datos["cliente"], PDO::PARAM_INT);
    $stmt->bindParam(":consignatario", $datos["consignatario"], PDO::PARAM_INT);
    $stmt->bindParam(":codigo", $datos["codigo"], PDO::PARAM_STR);
    $stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);


    if ($stmt->execute()) {

      $stmt2 = Conexion::conectar()->prepare("SELECT id FROM clientes_consignatarios order by id desc limit 1 ");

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

    $stmt->closeCursor();

    $stmt = null;

    $stmt2->closeCursor();

    $stmt2 = null;
  }


  static public function createavisos($tabla, $datos)
  {


    $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(cliente,nombre,correo,aviso, estado) VALUES (:cliente, :nombre, :correo, :tipo, 1)");

    $stmt->bindParam(":cliente", $datos["cliente"], PDO::PARAM_INT);
    $stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
    $stmt->bindParam(":correo", $datos["correo"], PDO::PARAM_STR);
    $stmt->bindParam(":tipo", $datos["tipo"], PDO::PARAM_INT);
    //$stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);


    if ($stmt->execute()) {

      $stmt2 = Conexion::conectar()->prepare("SELECT id FROM clientes_avisos order by id desc limit 1 ");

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

    $stmt->closeCursor();

    $stmt = null;

    $stmt2->closeCursor();

    $stmt2 = null;
  }


  static public function createvariedad($tabla, $datos)
  {


    $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(cliente,variedad,homologacion,homologacion_especie, usuario, estado) VALUES (:cliente, :variedad, :homologacion, :homologacion_especie, :usuario, 1)");

    $stmt->bindParam(":cliente", $datos["cliente"], PDO::PARAM_INT);
    $stmt->bindParam(":variedad", $datos["variedad"], PDO::PARAM_INT);
    $stmt->bindParam(":homologacion", $datos["homologacion"], PDO::PARAM_STR);
    $stmt->bindParam(":homologacion_especie", $datos["homologacion_especie"], PDO::PARAM_STR);
    $stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);

    if ($stmt->execute()) {

      $stmt2 = Conexion::conectar()->prepare("SELECT id FROM clientes_variedades order by id desc limit 1 ");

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

    $stmt->closeCursor();

    $stmt = null;

    $stmt2->closeCursor();

    $stmt2 = null;
  }
  static public function createagentepuerto($tabla, $datos)
  {


    $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(cliente,agente, puerto, usuario, estado) VALUES (:cliente, :agente, :puerto, :usuario, 1)");

    $stmt->bindParam(":cliente", $datos["cliente"], PDO::PARAM_INT);
    $stmt->bindParam(":agente", $datos["agente"], PDO::PARAM_STR);
    $stmt->bindParam(":puerto", $datos["puerto"], PDO::PARAM_INT);
    $stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);


    if ($stmt->execute()) {

      $stmt2 = Conexion::conectar()->prepare("SELECT id FROM clientes_agente_puerto order by id desc limit 1 ");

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

    $stmt->closeCursor();

    $stmt = null;

    $stmt2->closeCursor();

    $stmt2 = null;
  }
  static public function existeprecioitem($tabla, $datos)
  {

    $stmt = Conexion::conectar()->prepare("SELECT COUNT(*) as cantidad 
                                          FROM  $tabla
                                          WHERE cliente = :cliente
                                          AND item = :item
                                          AND estado = 1");

    $stmt->bindParam(":cliente", $datos["cliente"], PDO::PARAM_INT);
    $stmt->bindParam(":item", $datos["item"], PDO::PARAM_INT);
    $stmt->execute();


    return $stmt->fetchAll(PDO::FETCH_CLASS);

    $stmt->closeCursor();

    $stmt = null;
  }

  static public function createprecioitem($tabla, $datos)
  {

    $stmt = Conexion::conectar()->prepare("UPDATE $tabla
                                                    SET   estadoitem = 0, estado = 0
                                                    WHERE cliente = :cliente
                                                    AND item = :item");

    $stmt->bindParam(":cliente", $datos["cliente"], PDO::PARAM_INT);
    $stmt->bindParam(":item", $datos["item"], PDO::PARAM_INT);
    $stmt->execute();

    $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(precio,item,cliente, usuario, estadoitem, estado)
                                                      VALUES (:precio, :item, :cliente, :usuario,1, 1)");

    $stmt->bindParam(":precio", $datos["precio"], PDO::PARAM_INT);
    $stmt->bindParam(":item", $datos["item"], PDO::PARAM_INT);
    $stmt->bindParam(":cliente", $datos["cliente"], PDO::PARAM_INT);
    $stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);


    if ($stmt->execute()) {

      $stmt2 = Conexion::conectar()->prepare("SELECT id FROM clientes_cierrenegocio order by id desc limit 1 ");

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

    $stmt->closeCursor();

    $stmt = null;

    $stmt2->closeCursor();

    $stmt2 = null;
  }


  static public function showitemcierre($tabla, $datos)
  {

    $stmt = Conexion::conectar()->prepare("SELECT a.*
                                              FROM $tabla a
                                            WHERE a.cliente=:cliente
                                            AND   a.item = :item
                                            ");


    $stmt->bindParam(":cliente", $datos["cliente"], PDO::PARAM_INT);

    $stmt->bindParam(":item", $datos["item"], PDO::PARAM_INT);

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_CLASS);

    $stmt->closeCursor();

    $stmt = null;
  }


  /**
   * Obtiene la informacion de un cliente buscando por su ID correlativo
   *
   * @param string $tabla Nombre de la tabla
   * @param int $id ID unico del cliente
   * @return array Datos del cliente incluyendo comuna
   */
  static public function show($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("SELECT a.*, b.nombre as nombrecomuna
                                           FROM $tabla a
                                           LEFT JOIN comunas b ON a.comuna = b.id
                                           WHERE a.id=:id
                                            ");


    $stmt->bindParam(":id", $id, PDO::PARAM_INT);

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_CLASS);

    $stmt->closeCursor();

    $stmt = null;
  }

  static public function showconsig($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("SELECT a.*, b.nombre as nombreconsig
                                           FROM $tabla a, consignatarios b
                                           WHERE a.cliente=:id
                                           AND   a.estado=1
                                           AND a.idconsignatario = b.id
                                           ORDER BY b.nombre ASC ");


    $stmt->bindParam(":id", $id, PDO::PARAM_INT);

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_CLASS);

    $stmt->closeCursor();

    $stmt = null;
  }


  static public function showavisos($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("SELECT a.*, b.nombre as nombreaviso
                                           FROM $tabla a, avisos b
                                           WHERE a.cliente=:id
                                           AND a.aviso = b.id
                                           AND   a.estado=1
                                           ");


    $stmt->bindParam(":id", $id, PDO::PARAM_INT);

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_CLASS);

    $stmt->closeCursor();

    $stmt = null;
  }


  static public function showvariedades($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("SELECT a.id,  b.descripcion as variedad, c.descripcion as especie, b.arancel, a.homologacion, a.homologacion_especie
												FROM clientes_variedades a, variedades b, especiesvariedades c
												where a.cliente = :id
												and a.variedad = b.id
												and b.especie = c.id
												and a.estado = 1");


    $stmt->bindParam(":id", $id, PDO::PARAM_INT);

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_CLASS);

    $stmt->closeCursor();

    $stmt = null;
  }

  static public function showagentepuerto($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("SELECT a.*, b.razonsocial, c.nombre
                                          FROM $tabla a, agentes b, puertos c
                                          where a.cliente = :id
                                          and a.estado = 1
                                          AND a.agente = b.codigoagente
                                          AND b.estado = 1
                                          AND a.puerto = c.codigo
                                          AND c.estado = 1");


    $stmt->bindParam(":id", $id, PDO::PARAM_INT);

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_CLASS);

    $stmt->closeCursor();

    $stmt = null;
  }

  /*=============================================
	ACUALIZACION
	=============================================*/

  static public function update($tabla, $datos)
  {

    // Procesar RUT usando el Trait si se está actualizando
    if (isset($datos["rut"])) {
      $procesamientoRUT = self::procesarRUT($datos["rut"], $tabla, $datos["id"]);

      if (!$procesamientoRUT['exito']) {
        return $procesamientoRUT;
      }

      // Actualizar el RUT con el valor formateado
      $datos["rut"] = $procesamientoRUT['rut_formateado'];
    }

    $stmt = Conexion::conectar()->prepare("UPDATE $tabla
                                                SET   rut = :rut,
                                                      nombre = :nombre,
                                                      razon = :razon,
                                                      giro = :giro,
                                                      correo = :correo,
                                                      fono = :fono,
                                                      pais = :pais,
                                                      region = :region,
                                                      comuna = :comuna,
                                                      direccion = :direccion,
                                                      credito = :credito,
                                                      stat = :stat
                                                WHERE id = :id");

    $stmt->bindParam(":rut", $datos["rut"], PDO::PARAM_STR);
    $stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
    $stmt->bindParam(":razon", $datos["razon"], PDO::PARAM_STR);
    $stmt->bindParam(":giro", $datos["giro"], PDO::PARAM_STR);
    $stmt->bindParam(":correo", $datos["correo"], PDO::PARAM_STR);
    $stmt->bindParam(":fono", $datos["fono"], PDO::PARAM_STR);
    $stmt->bindParam(":pais", $datos["pais"], PDO::PARAM_INT);
    $stmt->bindParam(":region", $datos["region"], PDO::PARAM_INT);
    $stmt->bindParam(":comuna", $datos["comuna"], PDO::PARAM_INT);
    $stmt->bindParam(":direccion", $datos["direccion"], PDO::PARAM_STR);
    $stmt->bindParam(":credito", $datos["credito"], PDO::PARAM_STR);
    $stmt->bindParam(":stat", $datos["stat"], PDO::PARAM_INT);
    $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);

    if ($stmt->execute()) {
      return "ok";
    } else {
      return array(
        "exito" => false,
        "error" => "Error en la base de datos"
      );
    }


    $stmt->closeCursor();

    $stmt = null;
  }


  static public function acttipoembalaje($tabla, $datos)
  {

    $stmt = Conexion::conectar()->prepare("UPDATE $tabla  SET tipoembalaje = :tipo WHERE id = :id");

    $stmt->bindParam(":tipo", $datos["tipo"], PDO::PARAM_INT);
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

    $stmt->closeCursor();

    $stmt = null;
  }


  /*=============================================
	Borrar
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

    $stmt->closeCursor();

    $stmt = null;
  }

  /**
   * Obtiene la informacion de un cliente buscando por su RUT
   *
   * @param string $tabla Nombre de la tabla
   * @param string $rut RUT a consultar
   * @return array Datos del cliente
   */
  static public function showbyrut($tabla, $rut)
  {
    $stmt = Conexion::conectar()->prepare("SELECT a.*, b.nombre as nombrecomuna
                                           FROM $tabla a
                                           LEFT JOIN comunas b ON a.comuna = b.id
                                           WHERE a.rut = :rut
                                           AND a.estado >= 0");

    $stmt->bindParam(":rut", $rut, PDO::PARAM_STR);
    $stmt->execute();
    $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
    return $resultado;
  }

    static public function actConsigHomo($tabla, $id, $codigo, $usuario) {
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET codigo = :codigo WHERE id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->bindParam(":codigo", $codigo, PDO::PARAM_STR);
        if ($stmt->execute()) {
            $stmt->closeCursor();
            $stmt = null;
            return "ok";
        } else {
            return "error";
        }
    }

    static public function actVarHomo($tabla, $id, $homologacion, $homologacion_especie, $usuario) {
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET homologacion = :homologacion, homologacion_especie = :homologacion_especie WHERE id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->bindParam(":homologacion", $homologacion, PDO::PARAM_STR);
        $stmt->bindParam(":homologacion_especie", $homologacion_especie, PDO::PARAM_STR);
        if ($stmt->execute()) {
            $stmt->closeCursor();
            $stmt = null;
            return "ok";
        } else {
            return "error";
        }
    }

    /**
     * Modifica el crédito de un cliente usando bloqueo FOR UPDATE para concurrencia.
     * Si $monto es negativo se resta (consumo), si es positivo se suma (devolución).
     * 
     * @param int $id ID del cliente
     * @param float $monto Monto a sumar/restar
     * @param PDO $pdo Instancia de conexión PDO (opcional)
     * @return array exito y nuevoCredito
     */
    static public function modificarCreditoTransaction($id, $monto, $pdo = null)
    {
        if (!$pdo) {
            $pdo = Conexion::conectar();
        }

        try {
            $stmt = $pdo->prepare("SELECT credito FROM clientes WHERE id = :id FOR UPDATE");
            $stmt->bindParam(":id", $id, PDO::PARAM_INT);
            $stmt->execute();
            $cliente = $stmt->fetch(PDO::FETCH_ASSOC);
            $stmt->closeCursor();

            if (!$cliente) {
                return ["exito" => false, "error" => "Cliente no encontrado"];
            }

            $nuevoCredito = $cliente['credito'] + $monto;

            $stmtUpd = $pdo->prepare("UPDATE clientes SET credito = :credito WHERE id = :id");
            $stmtUpd->bindParam(":credito", $nuevoCredito, PDO::PARAM_STR);
            $stmtUpd->bindParam(":id", $id, PDO::PARAM_INT);
            
            if ($stmtUpd->execute()) {
                $stmtUpd->closeCursor();
                return ["exito" => true, "nuevoCredito" => $nuevoCredito];
            } else {
                $stmtUpd->closeCursor();
                return ["exito" => false, "error" => "Error al actualizar el crédito"];
            }
        } catch (Exception $e) {
            return ["exito" => false, "error" => $e->getMessage()];
        }
    }
}

