<?php
require_once "conexion.php";

/**
 * Modelo de Avisos
 *
 * Gestiona las operaciones de base de datos para Avisos del sistema.
 *
 * @package Modelos
 * @author MIHSystem
 * @version 1.0
 * @since 2024
 */
class ModeloAvisos
{
  /**
   * Obtiene los adjuntos de una solicitud de pago.
   *
   * @param string $tabla Nombre de la tabla
   * @param int|string $id ID de la solicitud
   * @return array
   */
  static public function showAdjunto($tabla, $id)
  {
    $stmt = Conexion::conectar()->prepare("SELECT a.ruta FROM solicitudesdepago_adjunto a WHERE a.solicitudesdepago = :id");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_OBJ);
    $stmt->closeCursor();
    $stmt = null;
    return $result;
  }

  /**
   * Obtiene los detalles de una solicitud de pago.
   *
   * @param string $tabla Nombre de la tabla
   * @param int|string $id ID de la solicitud
   * @return array
   */
  static public function showSolicitud($tabla, $id)
  {
    $stmt = Conexion::conectar()->prepare("SELECT a.*, c.nombre as nombrepuerto, d.nombre as nombreproveedor, d.rut as rutproveedor, e.nombre as nombrebanco, 
                                                  f.numero as numerocuenta, g.nombre as nombreusuario, h.nombre as nombretipocuenta, i.nombre as nombreservicio, 
                                                  j.nombre as nombretiposervicio, k.referencia, k.rutexportador, m.nombre as nombretipooperacion, n.rut as rutcliente,
                                                  p.nombre as nombrebroker
                                           FROM solicitudesdepago a
                                           INNER JOIN ot_puertoembarque b ON b.ot = a.ot AND b.estado = 1
                                           INNER JOIN puertos c ON b.puerto = c.codigo AND c.estado = 1
                                           INNER JOIN proveedores d ON a.proveedor = d.id
                                           INNER JOIN bancos e ON a.banco = e.id
                                           INNER JOIN proveedores_cuentas f ON a.cuenta = f.id
                                           INNER JOIN usuarios g ON a.usuario = g.id
                                           INNER JOIN tipocuenta h ON a.tipocuenta = h.id
                                           INNER JOIN tiposolicitudpago i ON a.servicio = i.id
                                           INNER JOIN tiposervicioproveedores j ON a.tiposervicio = j.id
                                           LEFT JOIN dus_exportador k ON a.instructivo = k.instructivo AND k.estado = 1
                                           LEFT JOIN dus_encabezado l ON a.instructivo = l.instructivo
                                           LEFT JOIN tipooperacion m ON l.codigotipooperacion = m.codigo
                                           LEFT JOIN clientes n ON a.cliente = n.razon
                                           LEFT JOIN broker p ON l.broker = p.id
                                           WHERE a.id = :id");
    $stmt->bindParam(":id", $id, PDO::PARAM_STR);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_OBJ);
    $stmt->closeCursor();
    $stmt = null;
    return $result;
  }

  /**
   * Obtiene la información de ETD base para un manifiesto (Nave, Fecha, Hora).
   * 
   * Filtra por estado = 1 tanto en la tabla de puerto de embarque como en la tabla de OT.
   *
   * @param string $tabla Nombre de la tabla (legacy)
   * @param string $manifiesto Número de Manifiesto
   * @return array Objetos con Manifiesto, Fecha ETD, Hora ETD y Nombre de Nave.
   */
  static public function showinfoetd($tabla, $manifiesto)
  {
    $stmt = Conexion::conectar()->prepare("SELECT a.manifiesto, DATE_FORMAT(a.fechaedt, '%d-%m-%Y') as fecha, TIME_FORMAT(a.horaedt, '%H:%i') as hora, c.nombre as nombrenave
                                           FROM ot_puertoembarque a
                                           INNER JOIN ot b ON a.ot = b.id AND b.estado = 1
                                           INNER JOIN naves c ON b.nave = c.id
                                           WHERE a.manifiesto = :manifiesto AND a.estado = 1");
    $stmt->bindParam(":manifiesto", $manifiesto, PDO::PARAM_STR);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_OBJ);
    $stmt->closeCursor();
    $stmt = null;
    return $result;
  }

  /**
   * Obtiene los correos configurados para un cliente específico según el RUT.
   *
   * @param string $tabla Nombre de la tabla
   * @param string $rut RUT del cliente
   * @return array Objetos con correo y tipo de aviso asociado.
   */
  static public function showCorreo($tabla, $rut)
  {
    $stmt = Conexion::conectar()->prepare("SELECT b.correo, b.aviso
                                           FROM clientes a
                                           INNER JOIN clientes_avisos b ON a.id = b.cliente AND b.estado = 1
                                           WHERE a.rut = :rut");
    $stmt->bindParam(":rut", $rut, PDO::PARAM_STR);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_OBJ);
    $stmt->closeCursor();
    $stmt = null;
    return $result;
  }

  /**
   * Obtiene la información técnica de zarpe para un manifiesto.
   * 
   * Incluye el nombre corto del exportador (comercial) y la referencia del envío.
   *
   * @param string $tabla Nombre de la tabla
   * @param string $manifiesto Número de Manifiesto
   * @return array Objetos con puerto, OT, RUT, Nombre Exportador, ID Orden y Referencia.
   */
  static public function showinfozarpe($tabla, $manifiesto)
  {
    $stmt = Conexion::conectar()->prepare("SELECT a.puerto, a.ot, b.id, c.glosapuertoembarque51, d.rutexportador as rut, e.nombre as nombreexportador, a.ot as idorden, d.referencia
                                           FROM ot_puertoembarque a
                                           INNER JOIN dus b ON a.ot = b.ot AND b.estado = 1
                                           INNER JOIN dus_destino_y_transporte c ON c.instructivo = b.id AND c.codigopuertoembarque51 = a.puerto
                                           INNER JOIN dus_exportador d ON d.instructivo = b.id AND d.estado = 1
                                           INNER JOIN clientes e ON e.rut = d.rutexportador
                                           WHERE a.manifiesto = :manifiesto AND a.estado = 1");
    $stmt->bindParam(":manifiesto", $manifiesto, PDO::PARAM_STR);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_OBJ);
    $stmt->closeCursor();
    $stmt = null;
    return $result;
  }

  /**
   * Obtiene los datos agrupados de exportadores vinculados a un zarpe.
   *
   * @param string $tabla Nombre de la tabla
   * @param string $manifiesto Número de Manifiesto
   * @return array Listado de exportadores únicos con sus datos base de embarque.
   */
  static public function showrutzarpe($tabla, $manifiesto)
  {
    $stmt = Conexion::conectar()->prepare("SELECT puerto, ot, glosapuertoembarque51, rut, nombreexportador
                                           FROM (
                                               SELECT a.puerto,
                                                   a.ot,
                                                   c.glosapuertoembarque51,
                                                   d.rutexportador as rut,
                                                   d.nombreexportador,
                                                   c.glosapuertodesembarque51,
                                                   c.glosapaisdestino51,
                                                   g.fechaeta,
                                                   g.horaeta
                                               FROM ot_puertoembarque a
                                               INNER JOIN dus b ON a.ot = b.ot AND b.estado = 1
                                               INNER JOIN dus_destino_y_transporte c ON c.instructivo = b.id AND c.codigopuertoembarque51 = a.puerto
                                               INNER JOIN dus_exportador d ON d.instructivo = b.id AND d.estado = 1
                                               INNER JOIN dus_encabezado e ON e.instructivo = b.id AND e.numerointernodedespacho > 0
                                               INNER JOIN puertos f ON f.codigo = c.codigopuertodedesembarque51 AND f.estado = 1
                                               INNER JOIN ot_puertodestino g ON g.idpuerto = f.id AND g.ot = a.ot AND g.estado = 1
                                               WHERE a.manifiesto = :manifiesto AND a.estado = 1
                                           ) AS subquery GROUP BY puerto, ot, glosapuertoembarque51, rut, nombreexportador;");
    $stmt->bindParam(":manifiesto", $manifiesto, PDO::PARAM_STR);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_OBJ);
    $stmt->closeCursor();
    $stmt = null;
    return $result;
  }

  /**
   * Obtiene las ETAs (fechas estimadas) y destinos finales para un exportador y manifiesto específicos.
   * 
   * Incluye el nombre oficial del país de destino mediante un LEFT JOIN con la tabla 'paises'.
   *
   * @param string $manifiesto Número de Manifiesto
   * @param string $rut RUT del Exportador
   * @return array Objetos con Nombre de Puerto, Nombre de País, Fecha ETA y Hora ETA.
   */
  static public function showretazarpe($manifiesto, $rut)
  {
    $stmt = Conexion::conectar()->prepare("SELECT f.nombre as puerto, h.nombre as pais, g.fechaeta as fecha, g.horaeta as hora
                                           FROM ot_puertoembarque a
                                           INNER JOIN dus b ON a.ot = b.ot AND b.estado = 1
                                           INNER JOIN dus_destino_y_transporte c ON c.instructivo = b.id AND c.codigopuertoembarque51 = a.puerto
                                           INNER JOIN dus_exportador d ON d.instructivo = b.id AND d.rutexportador = :rut AND d.estado = 1
                                           INNER JOIN dus_encabezado e ON e.instructivo = b.id AND e.numerointernodedespacho > 0
                                           INNER JOIN puertos f ON f.codigo = c.codigopuertodedesembarque51 AND f.estado = 1
                                           INNER JOIN ot_puertodestino g ON g.idpuerto = f.id AND g.ot = a.ot AND g.estado = 1
                                           LEFT JOIN paises h ON f.pais = h.id
                                           WHERE a.manifiesto = :manifiesto AND a.estado = 1
                                           GROUP BY f.nombre, h.nombre, g.fechaeta, g.horaeta;");
    $stmt->bindParam(":manifiesto", $manifiesto, PDO::PARAM_STR);
    $stmt->bindParam(":rut", $rut, PDO::PARAM_STR);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_OBJ);
    $stmt->closeCursor();
    $stmt = null;
    return $result;
  }

  /**
   * Obtiene el listado total de destinos y ETAs para un manifiesto (uso administrativo).
   * 
   * Filtra por estado = 1 en todas las tablas críticas involucradas.
   *
   * @param string $manifiesto Número de Manifiesto
   * @return array Objetos con Puerto, País, Fecha y Hora.
   */
  static public function showeta($manifiesto)
  {
    $stmt = Conexion::conectar()->prepare("SELECT b.nombre as puerto, '' as pais, DATE_FORMAT(a.fechaeta, '%d-%m-%Y') as fecha, TIME_FORMAT(a.horaeta, '%H:%i') as hora
                                           FROM ot_puertodestino a
                                           INNER JOIN puertos b ON a.idpuerto = b.id AND b.estado = 1
                                           INNER JOIN ot_puertoembarque c ON c.ot = a.ot AND c.manifiesto = :manifiesto AND c.estado = 1
                                           WHERE a.estado = 1
                                           GROUP BY b.nombre, a.fechaeta, a.horaeta;");
    $stmt->bindParam(":manifiesto", $manifiesto, PDO::PARAM_STR);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_OBJ);
    $stmt->closeCursor();
    $stmt = null;
    return $result;
  }

  /**
   * Obtiene los correos base por tipo de aviso.
   *
   * @param string $tabla Nombre de la tabla
   * @param int|string $aviso Tipo de aviso
   * @return array
   */
  static public function showcorreostipoaviso($tabla, $aviso)
  {
    $stmt = Conexion::conectar()->prepare("SELECT a.correo FROM avisos a WHERE a.id = :aviso AND a.estado = 1;");
    $stmt->bindParam(":aviso", $aviso, PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_OBJ);
    $stmt->closeCursor();
    $stmt = null;
    return $result;
  }

  /**
   * Obtiene los clientes (correos) asociados a un RUT.
   *
   * @param string $tabla Nombre de la tabla
   * @param string $rut RUT (antes $manifiesto)
   * @return array
   */
  static public function showClientesManifiesto($tabla, $rut)
  {
    $stmt = Conexion::conectar()->prepare("SELECT b.correo
                                           FROM clientes a
                                           INNER JOIN clientes_avisos b ON a.id = b.cliente AND b.estado = 1
                                           WHERE a.rut = :rut");
    $stmt->bindParam(":rut", $rut, PDO::PARAM_STR);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_OBJ);
    $stmt->closeCursor();
    $stmt = null;
    return $result;
  }

  /**
   * Obtiene los correos de embarque asociados a un RUT.
   *
   * @param string $tabla Nombre de la tabla
   * @param string $rut RUT
   * @return array
   */
  static public function showCorreoEmbarque($tabla, $rut)
  {
    $stmt = Conexion::conectar()->prepare("SELECT b.correo
                                           FROM clientes a
                                           INNER JOIN clientes_avisos b ON a.id = b.cliente AND b.estado = 1
                                           WHERE a.rut = :rut");
    $stmt->bindParam(":rut", $rut, PDO::PARAM_STR);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_OBJ);
    $stmt->closeCursor();
    $stmt = null;
    return $result;
  }

  /**
   * Marca un registro como inactivo (estado = 0).
   *
   * @param string $tabla Nombre de la tabla
   * @param int|string $id ID del registro
   * @return string|array
   */
  static public function delete($tabla, $id)
  {
    $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET estado = 0 WHERE id = :id");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    if ($stmt->execute()) {
      $stmt->closeCursor();
      $stmt = null;
      return "ok";
    } else {
      $error = $stmt->errorInfo();
      $stmt->closeCursor();
      $stmt = null;
      return $error;
    }
  }

  /**
   * Crea un nuevo aviso.
   *
   * @param string $tabla Nombre de la tabla
   * @param array $datos Datos del aviso
   * @return array
   */
  static public function create($tabla, $datos)
  {
    $conexion = Conexion::conectar();
    $stmt = $conexion->prepare("INSERT INTO $tabla(nombre, descripcion, usuario, estado) VALUES (:nombre, :descripcion, :usuario, 1)");
    $stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
    $stmt->bindParam(":descripcion", $datos["descripcion"], PDO::PARAM_STR);
    $stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);

    if ($stmt->execute()) {
      $id = $conexion->lastInsertId();
      $stmt->closeCursor();
      $stmt = null;

      $obj = new stdClass();
      $obj->id = $id;
      return array($obj);
    } else {
      $error = $stmt->errorInfo();
      $stmt->closeCursor();
      $stmt = null;
      return array("status" => 404, "detalle" => $error);
    }
  }

  /**
   * Actualiza un aviso existente.
   *
   * @param string $tabla Nombre de la tabla
   * @param array $datos Datos del aviso
   * @return string|array
   */
  static public function update($tabla, $datos)
  {
    // Si la tabla tuviera fechamodificacion, la agregaríamos asumiendo su existencia:
    // ... SET nombre = :nombre, descripcion = :descripcion, fechamodificacion = NOW() WHERE id = :id
    $stmt = Conexion::conectar()->prepare("UPDATE $tabla
                                           SET nombre = :nombre, descripcion = :descripcion
                                           WHERE id = :id");
    $stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
    $stmt->bindParam(":descripcion", $datos["descripcion"], PDO::PARAM_STR);
    $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);

    if ($stmt->execute()) {
      $stmt->closeCursor();
      $stmt = null;
      return "ok";
    } else {
      $error = $stmt->errorInfo();
      $stmt->closeCursor();
      $stmt = null;
      return $error;
    }
  }

  /**
   * Muestra un aviso por su ID.
   *
   * @param string $tabla Nombre de la tabla
   * @param int|string $id ID del registro
   * @return array
   */
  static public function show($tabla, $id)
  {
    $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE id = :id");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
    return $result;
  }

  /**
   * Lista todos los registros activos.
   *
   * @param string $tabla Nombre de la tabla
   * @return array
   */
  static public function index($tabla)
  {
    $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE estado = 1 ORDER BY id ASC");
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
    return $result;
  }

  /**
   * Actualiza el estado de una solicitud de pago.
   *
   * @param string $tabla Nombre de la tabla (no usado directamente en la query)
   * @param int|string $id ID de la solicitud
   * @param string $estado Nuevo estado
   * @return string|array
   */
  public static function updateestado($tabla, $id, $estado)
  {
    if ($estado == "4") {
      $fecha = date('Y-m-d');
      $stmt = Conexion::conectar()->prepare("UPDATE solicitudesdepago SET estado = :estado, fechapagado = :fecha WHERE id = :id");
      $stmt->bindParam(":estado", $estado, PDO::PARAM_STR);
      $stmt->bindParam(":fecha", $fecha, PDO::PARAM_STR);
      $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    } else {
      $stmt = Conexion::conectar()->prepare("UPDATE solicitudesdepago SET estado = :estado WHERE id = :id");
      $stmt->bindParam(":estado", $estado, PDO::PARAM_STR);
      $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    }

    if ($stmt->execute()) {
      $stmt->closeCursor();
      $stmt = null;
      return "ok...";
    } else {
      $error = $stmt->errorInfo();
      $stmt->closeCursor();
      $stmt = null;
      return $error;
    }
  }

  public static function oficializarSolicitud($id, $estado, $fecha)
  {
    // 1. Actualizamos estado y fechacreacion (oficialización del aviso 7)
    $stmt = Conexion::conectar()->prepare("UPDATE solicitudesdepago SET estado = :estado, fechacreacion = IF(fechacreacion IS NULL OR YEAR(fechacreacion) < 2000, :fecha, fechacreacion) WHERE id = :id");
    $stmt->bindParam(":estado", $estado, PDO::PARAM_STR);
    $stmt->bindParam(":fecha", $fecha, PDO::PARAM_STR);
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    $stmt->closeCursor();

    // 2. Si el estado es 4 (PAGADO), también actualizamos la fechapagado con el día de hoy
    if ($estado == "4") {
      $stmt = Conexion::conectar()->prepare("UPDATE solicitudesdepago SET fechapagado = :fecha WHERE id = :id");
      $stmt->bindParam(":fecha", $fecha, PDO::PARAM_STR);
      $stmt->bindParam(":id", $id, PDO::PARAM_INT);
      $stmt->execute();
      $stmt->closeCursor();
    }

    return "ok";
  }

  /**
   * Obtiene los correos configurados de un cliente asociado a un instructivo.
   *
   * @param int $id ID del instructivo
   * @return array Arreglo de objetos con los correos encontrados
   */
  public static function showcorreoscliente($id)
  {
    $stmt = Conexion::conectar()->prepare("SELECT c.correo 
                                           FROM dus_exportador a
                                           INNER JOIN clientes b ON a.rutexportador = b.rut
                                           INNER JOIN clientes_avisos c ON b.id = c.cliente AND c.estado = 1
                                           WHERE a.instructivo = :id AND a.estado = 1");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_OBJ);
    $stmt->closeCursor();
    $stmt = null;
    return $result;
  }

  /**
   * Obtiene listado de DUS pendientes de legalización con 10 días o menos de plazo.
   *
   * @return array
   */
  static public function obtenerDUSPendientesLegalizar()
  {
    $sql = "SELECT
                COALESCE(cl.nombre, 'SIN ASIGNAR') as NombreCliente,
                acdd.numero as NumeroAceptacion,
                CONCAT(COALESCE(b.aduanadespacho, ''), CASE WHEN b.aduanadv IS NOT NULL THEN CONCAT('-', b.aduanadv) ELSE '' END) as DUS,
                d.id as InstructivoID,
                d.ot as OT,
                b.aduanafecha as FechaAceptacion,
                p.fechaedt as FechaZarpe,
                b.prorroga_activa as ProrrogaActiva,
                CASE 
                    WHEN b.prorroga_activa = 1 THEN (50 - DATEDIFF(NOW(), b.aduanafecha)) 
                    ELSE (25 - DATEDIFF(NOW(), b.aduanafecha)) 
                END as DiasPorVencer
            FROM agentes_codigosdespacho_detalle acdd
            INNER JOIN agentes_codigosdespacho ac ON acdd.codigocarga = ac.id
            INNER JOIN agentes ag ON ac.agente = ag.id
            LEFT JOIN dus d ON acdd.instructivo = d.id
            LEFT JOIN dus_encabezado b ON d.id = b.instructivo
            LEFT JOIN dus_exportador cl ON d.id = cl.instructivo
            LEFT JOIN (
                SELECT ot, MIN(fechaedt) as fechaedt 
                FROM ot_puertoembarque 
                WHERE estado = 1 
                GROUP BY ot
            ) p ON d.ot = p.ot
            WHERE acdd.instructivo > 0 AND d.id IS NOT NULL AND d.status != 4 AND b.fechaleg IS NULL
              AND (CASE WHEN b.prorroga_activa = 1 THEN (50 - DATEDIFF(NOW(), b.aduanafecha)) ELSE (25 - DATEDIFF(NOW(), b.aduanafecha)) END) <= 10
            ORDER BY DiasPorVencer ASC";

    $stmt = Conexion::conectar()->prepare($sql);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_OBJ);
    $stmt->closeCursor();
    $stmt = null;
    return $result;
  }
}
