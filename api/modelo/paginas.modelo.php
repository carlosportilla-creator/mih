<?php

require_once "conexion.php";

/**
 * Modelo de Páginas
 *
 * Gestiona las operaciones de base de datos para páginas del sistema.
 *
 * @package Modelos
 * @author MIHSystem
 * @version 1.0
 * @since 2024
 */
class ModeloPaginas
{
  /**
   * Obtiene todas las páginas activas con información relacionada
   *
   * @param string $tabla Nombre de la tabla
   * @return array Array de objetos con datos de páginas activas
   */
  static public function index($tabla)
  {
    // Consulta optimizada con JOINs modernos para obtener información completa
    $stmt = Conexion::conectar()->prepare("SELECT a.id,
                                                      a.nombre,
                                                      a.urlpagina,
                                                      a.menu,
                                                      b.nombre as nombremenu,
                                                      a.fecha,
                                                      a.fechamodificacion,
                                                      a.usuario,
                                                      c.nombre as nombreusuario
                                                FROM $tabla a
                                                INNER JOIN menu b ON a.menu = b.id
                                                INNER JOIN usuarios c ON a.usuario = c.id
                                                WHERE a.estado = 1
                                                ORDER BY a.nombre");

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
  }

  /**
   * Obtiene los datos de una página específica por ID
   *
   * @param string $tabla Nombre de la tabla
   * @param int $id ID de la página a consultar
   * @return array Array de objetos con datos de la página
   */
  static public function show($tabla, $id)
  {
    $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE id=:id");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
  }

  /**
   * Crea una nueva página en la base de datos
   *
   * @param string $tabla Nombre de la tabla
   * @param array $datos Array con los datos de la página
   * @return array Array con el ID de la página creada o error
   */
  static public function create($tabla, $datos)
  {
    // Preparar consulta de inserción con parámetros seguros
    $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(nombre,urlpagina,menu, usuario, estado) VALUES (:nombre, :urlpagina,:menu, :usuario, :estado)");

    // Vincular parámetros para prevenir inyección SQL
    $stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
    $stmt->bindParam(":urlpagina", $datos["url"], PDO::PARAM_STR);
    $stmt->bindParam(":menu", $datos["menu"], PDO::PARAM_INT);
    $stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);
    $stmt->bindParam(":estado", $datos["estado"], PDO::PARAM_INT);

    if ($stmt->execute()) {
      // Obtener el ID de la página recién creada usando lastInsertId()
      $id = Conexion::conectar()->lastInsertId();
      $stmt->closeCursor();
      $stmt = null;
      return array("id" => $id);
    } else {
      $error3 = $stmt->errorInfo();
      $json = array(
        "status" => 404,
        "detalle" => $error3[2]
      );
      echo json_encode($json, true);
      $stmt->closeCursor();
      $stmt = null;
      return false;
    }
  }

  /**
   * Actualiza los datos de una página existente
   *
   * @param string $tabla Nombre de la tabla
   * @param array $datos Array con los datos actualizados
   * @return string "ok" si la actualización fue exitosa
   */
  static public function update($tabla, $datos)
  {
    $stmt = Conexion::conectar()->prepare("UPDATE $tabla
                                                SET   nombre = :nombre,
                                                      urlpagina = :urlpagina,
                                                      menu = :menu,
                                                      estado = :estado,
                                                      fechamodificacion = NOW()
                                                WHERE id = :id");

    $stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
    $stmt->bindParam(":urlpagina", $datos["url"], PDO::PARAM_STR);
    $stmt->bindParam(":menu", $datos["menu"], PDO::PARAM_INT);
    $stmt->bindParam(":estado", $datos["estado"], PDO::PARAM_INT);
    $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);

    if ($stmt->execute()) {
      $stmt->closeCursor();
      $stmt = null;
      return "ok";
    } else {
      $error3 = $stmt->errorInfo();
      $json = array(
        "status" => 404,
        "detalle" => $error3[2]
      );
      echo json_encode($json, true);
      $stmt->closeCursor();
      $stmt = null;
      return false;
    }
  }

  /**
   * Verifica si un nombre de página es único en el sistema
   *
   * @param string $tabla Nombre de la tabla
   * @param string $nombre Nombre a verificar
   * @param int|null $idExcluir ID a excluir de la verificación (opcional)
   * @return bool true si el nombre es único, false si ya existe
   */
  static public function verificarNombreUnico($tabla, $nombre, $idExcluir = null)
  {
    // Construir consulta base para verificar unicidad
    $sql = "SELECT COUNT(*) as total FROM $tabla WHERE nombre = :nombre AND estado = 1";
    $params = [":nombre" => $nombre];

    // Si se proporciona ID a excluir, agregar condición adicional
    if ($idExcluir !== null) {
      $sql .= " AND id != :id";
      $params[":id"] = $idExcluir;
    }

    // Preparar y ejecutar consulta
    $stmt = Conexion::conectar()->prepare($sql);

    // Vincular parámetros de forma dinámica
    foreach ($params as $key => $value) {
      $stmt->bindParam($key, $value, PDO::PARAM_STR);
    }

    $stmt->execute();
    $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

    $stmt->closeCursor();
    $stmt = null;

    // Retornar true si no hay coincidencias (nombre único)
    return $resultado['total'] == 0;
  }

  /**
   * Elimina lógicamente una página
   *
   * @param string $tabla Nombre de la tabla
   * @param int $id ID de la página a eliminar
   * @return string "ok" si fue exitoso
   */
  static public function delete($tabla, $id)
  {
    $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET estado = 0, fechamodificacion = NOW() WHERE id = :id");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);

    if ($stmt->execute()) {
      return "ok";
    } else {
      print_r(Conexion::conectar()->errorInfo());
    }

    $stmt->closeCursor();
    $stmt = null;
  }
}
