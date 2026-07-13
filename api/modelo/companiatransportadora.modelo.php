<?php

require_once "conexion.php";

/**
 * Modelo de Compañía Transportadora
 *
 * Gestiona las operaciones de base de datos para compañías transportadoras del sistema.
 *
 * @package Modelos
 * @author MIHSystem
 * @version 1.0
 * @since 2024
 */
class ModeloCompaniatransportadora
{

  /**
   * Eliminar una compañía transportadora (cambio de estado a 0)
   *
   * @param string $tabla Nombre de la tabla
   * @param int $id ID de la compañía
   * @return string "ok" si es exitoso
   */
  static public function delete($tabla, $id)
  {
    $stmt = null;
    try {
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
        return "error";
      }
    } catch (Exception $e) {
      if ($stmt) {
        $stmt->closeCursor();
        $stmt = null;
      }
      return "error";
    }
  }

  /**
   * Crear una nueva compañía transportadora
   *
   * @param string $tabla Nombre de la tabla
   * @param array $datos Datos de la compañía
   * @return array Objeto con el ID insertado
   */
  static public function create($tabla, $datos)
  {
    $link = Conexion::conectar();
    $stmt = $link->prepare("INSERT INTO $tabla(
                            nombre,
                            abreviatura,
                            rut,
                            tipo,
                            pais,
                            usuario,
                            estado
                            ) VALUES (:nombre, :abreviatura, :rut, :tipo, :pais, :usuario, 1)");

    $nombre_upper = mb_strtoupper($datos["nombre"], 'UTF-8');
    $abreviatura_upper = mb_strtoupper($datos["abreviatura"], 'UTF-8');

    $stmt->bindParam(":nombre", $nombre_upper, PDO::PARAM_STR);
    $stmt->bindParam(":abreviatura", $abreviatura_upper, PDO::PARAM_STR);
    $stmt->bindParam(":rut", $datos["rut"], PDO::PARAM_STR);
    $stmt->bindParam(":tipo", $datos["tipo"], PDO::PARAM_STR);
    $stmt->bindParam(":pais", $datos["pais"], PDO::PARAM_STR);
    $stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);

    if ($stmt->execute()) {
      $id = $link->lastInsertId();
      $stmt->closeCursor();
      $stmt = null;
      return [(object)["id" => $id]];
    } else {
      $error = $stmt->errorInfo();
      $stmt->closeCursor();
      $stmt = null;
      echo json_encode(["status" => 404, "detalle" => $error], true);
      return;
    }
  }

  /**
   * Actualizar una compañía transportadora
   *
   * @param string $tabla Nombre de la tabla
   * @param array $datos Datos de la compañía
   * @return string "ok" si es exitoso
   */
  static public function update($tabla, $datos)
  {
    $stmt = Conexion::conectar()->prepare("UPDATE $tabla
                            SET     nombre = :nombre,
                                    abreviatura = :abreviatura,
                                    rut = :rut,
                                    tipo = :tipo,
                                    pais = :pais,
                                    estado = :estado
                                    WHERE id = :id");

    $nombre_upper = mb_strtoupper($datos["nombre"], 'UTF-8');
    $abreviatura_upper = mb_strtoupper($datos["abreviatura"], 'UTF-8');

    $stmt->bindParam(":nombre", $nombre_upper, PDO::PARAM_STR);
    $stmt->bindParam(":abreviatura", $abreviatura_upper, PDO::PARAM_STR);
    $stmt->bindParam(":rut", $datos["rut"], PDO::PARAM_STR);
    $stmt->bindParam(":tipo", $datos["tipo"], PDO::PARAM_STR);
    $stmt->bindParam(":pais", $datos["pais"], PDO::PARAM_STR);
    $stmt->bindParam(":estado", $datos["estado"], PDO::PARAM_INT);
    $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);

    if ($stmt->execute()) {
      $stmt->closeCursor();
      $stmt = null;
      return "ok";
    } else {
      $error = $stmt->errorInfo();
      $stmt->closeCursor();
      $stmt = null;
      echo json_encode(["status" => 404, "detalle" => $error], true);
      return;
    }
  }

  /**
   * Mostrar una compañía transportadora por ID
   *
   * @param string $tabla Nombre de la tabla
   * @param int $id ID de la compañía
   * @return array
   */
  static public function show($tabla, $id)
  {
    $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE id=:id");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
    foreach ($resultado as $row) {
        if (isset($row->nombre)) {
            $row->nombre = mb_strtoupper($row->nombre, 'UTF-8');
        }
    }
    $stmt->closeCursor();
    $stmt = null;
    return $resultado;
  }

  /**
   * Mostrar compañías transportadoras activas
   *
   * @param string $tabla Nombre de la tabla
   * @param mixed $id No utilizado
   * @return array
   */
  static public function showt($tabla, $id)
  {
    $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE estado = 1");
    $stmt->execute();
    $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
    foreach ($resultado as $row) {
        if (isset($row->nombre)) {
            $row->nombre = mb_strtoupper($row->nombre, 'UTF-8');
        }
    }
    $stmt->closeCursor();
    $stmt = null;
    return $resultado;
  }

  /**
   * Listar todas las compañías con relaciones
   *
   * @param string $tabla Nombre de la tabla
   * @return array
   */
  /**
   * Listar compañías con relaciones y filtros
   *
   * @param string $tabla Nombre de la tabla
   * @param array $filtros Filtros opcionales (estado)
   * @return array
   */
  static public function index($tabla, $filtros = [])
  {
    $whereConditions = [];
    $params = [];

    // Filtro por estado
    if (isset($filtros['estado']) && $filtros['estado'] !== "") {
      $whereConditions[] = "a.estado = :estado";
      $params[":estado"] = (int)$filtros['estado'];
    } else {
      // Comportamiento por defecto: mostrar activos, inactivos y pendientes (excepto eliminados si fuera el caso, pero legacy mostraba 0,1,2)
      // La consulta original era: WHERE (a.estado = 1 OR a.estado = 2 OR a.estado = 0)
      // Si queremos optimizar, podríamos default a estado=1, pero mantendremos compatibilidad si no se envía filtro.
      // Si no hay filtro, traemos todo (excepto soft-deleted si usamos otra lógica, pero aquí 0 es inactivo visible)
      $whereConditions[] = "(a.estado = 1 OR a.estado = 2 OR a.estado = 0)";
    }

    $whereClause = "WHERE " . implode(" AND ", $whereConditions);

    $sql = "SELECT a.*, b.nombre as nombretipo, c.codigo as codigopais
            FROM companiatransportadora a
            INNER JOIN tipocompaniatransportadora b ON a.tipo = b.id
            INNER JOIN paises c ON a.pais = c.id
            $whereClause
            ORDER BY a.nombre ASC";

    $stmt = Conexion::conectar()->prepare($sql);

    foreach ($params as $key => $value) {
      $stmt->bindValue($key, $value, PDO::PARAM_INT);
    }

    $stmt->execute();
    $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
    foreach ($resultado as $row) {
        if (isset($row->nombre)) {
            $row->nombre = mb_strtoupper($row->nombre, 'UTF-8');
        }
    }
    $stmt->closeCursor();
    $stmt = null;
    return $resultado;
  }

  /**
   * Listar compañías para select (solo activas)
   *
   * @param string $tabla Nombre de la tabla
   * @return array
   */
  static public function indexselect($tabla)
  {
    $stmt = Conexion::conectar()->prepare("SELECT a.*
                                                FROM $tabla a
                                                WHERE a.estado = 1
                                                ORDER BY a.nombre ASC");
    $stmt->execute();
    $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
    foreach ($resultado as $row) {
        if (isset($row->nombre)) {
            $row->nombre = mb_strtoupper($row->nombre, 'UTF-8');
        }
    }
    $stmt->closeCursor();
    $stmt = null;
    return $resultado;
  }
}
