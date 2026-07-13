<?php
require_once "conexion.php";

class ModeloConsignatarios
{

  /**
   * Elimina un consignatario
   * @param string $tabla
   * @param int $id
   * @return string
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
      $stmt->closeCursor();
      $stmt = null;
      return "error";
    }
  }

  /**
   * Crea un consignatario
   * @param string $tabla
   * @param array $datos
   * @return array|null
   */
  static public function create($tabla, $datos)
  {
    try {
      $pdo = Conexion::conectar();
      $stmt = $pdo->prepare("INSERT INTO $tabla(
                              nombre,
                              direccion,
                              pais,
                              usuario,
                              estado
                              ) VALUES (:nombre, :direccion, :pais, :usuario, 1)");

      $stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
      $stmt->bindParam(":direccion", $datos["direccion"], PDO::PARAM_STR);
      $stmt->bindParam(":pais", $datos["pais"], PDO::PARAM_INT);
      $stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);

      if ($stmt->execute()) {
        $lastId = $pdo->lastInsertId();
        $stmt->closeCursor();
        $stmt = null;
        return [(object)["id" => $lastId]];
      } else {
        $stmt->closeCursor();
        $stmt = null;
        return null;
      }
    } catch (PDOException $e) {
      error_log("Excepción al crear consignatario: " . $e->getMessage());
      return null;
    }
  }

  /**
   * Actualiza un consignatario
   * @param string $tabla
   * @param array $datos
   * @return string
   */
  static public function update($tabla, $datos)
  {
    try {
      $stmt = Conexion::conectar()->prepare("UPDATE $tabla
                              SET nombre = :nombre,
                              direccion = :direccion,
                              pais = :pais,
                              estado = :estado,
                              fechamodificacion = NOW()
                              WHERE id = :id");

      $stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
      $stmt->bindParam(":direccion", $datos["direccion"], PDO::PARAM_STR);
      $stmt->bindParam(":pais", $datos["pais"], PDO::PARAM_INT);
      $stmt->bindParam(":estado", $datos["estado"], PDO::PARAM_INT);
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
    } catch (PDOException $e) {
      error_log("Excepción al actualizar consignatario: " . $e->getMessage());
      return "error";
    }
  }

  /**
   * Muestra un consignatario
   * @param string $tabla
   * @param int $id
   * @return array
   */
  static public function show($tabla, $id)
  {
    $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE id = :id");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    $detalle = $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
    return $detalle;
  }

  /**
   * Lista consignatarios
   * @param string $tabla
   * @return array
   */
  static public function index($tabla)
  {
    $stmt = Conexion::conectar()->prepare("SELECT
                                              a.id,
                                              a.nombre,
                                              a.direccion,
                                              a.pais,
                                              p.nombre AS paisnombre,
                                              a.usuario,
                                              a.estado,
                                              a.fecha,
                                              a.fechamodificacion
                                            FROM $tabla a
                                            LEFT JOIN paises p ON a.pais = p.id
                                            WHERE a.estado IN (1, 2)
                                            ORDER BY a.nombre ASC");
    $stmt->execute();
    $detalle = $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
    return $detalle;
  }
}
