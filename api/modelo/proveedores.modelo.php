<?php
require_once "conexion.php";
require_once "app/Traits/RUTValidator.php";
require_once "app/Helpers/TextNormalizer.php";
/**
 * Modelo de Proveedores
 *
 * Gestiona las operaciones de base de datos para los proveedores del sistema.
 *
 * @package Modelos
 * @author MIHSystem
 * @version 1.0
 * @since 2024
 */
class ModeloProveedores
{
  use RUTValidator;

  /*=============================================
    /*======== DESPLEGAR  PROVEEDORES   ===============
    =============================================*/
  /**
   * Listar todos los proveedores
   *
   * @param string $tabla Nombre de la tabla
   * @return array Listado de proveedores
   */
  static public function index($tabla)
  {

    $stmt = Conexion::conectar()->prepare("SELECT  *  FROM $tabla  ");
    $stmt->execute();
    $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
    return $resultado;
  }

  /*============================================= */
  /*CREACION BANCO                                */
  /*==============================================*/

  static public function create($tabla, $datos)
  {
    $pdo = Conexion::conectar();
    $pdo->beginTransaction();

    try {
      if (isset($datos["nombre"])) {
        $datos["nombre"] = mb_strtoupper(TextNormalizer::normalize($datos["nombre"]), 'UTF-8');
      }

      /** 1. Procesar RUT, Sin Validador de unicidad, ya que se realiza por tabla específica */
      $procesamientoRUT = self::procesarRUT($datos["rut"], $tabla, null, false);

      if (!$procesamientoRUT['exito']) {
        $pdo->rollBack();
        return array(
          "error" => true,
          "status" => self::obtenerCodigoErrorRUT($procesamientoRUT['error']),
          "detalle" => $procesamientoRUT['error']
        );
      }

      /** 2. Insertar en Tabla proveedores */
      $stmt = $pdo->prepare("INSERT INTO $tabla(nombre, rut, email, instituciones, usuario, estado, fechamodificacion)
                              VALUES (:nombre, :rut, :email, :instituciones, :usuario, 1, NOW())");

      $stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
      $stmt->bindParam(":rut", $procesamientoRUT['rut_formateado'], PDO::PARAM_STR);
      $stmt->bindParam(":email", $datos["email"], PDO::PARAM_STR);
      $stmt->bindParam(":instituciones", $datos["instituciones"], PDO::PARAM_INT);
      $stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);

      if (!$stmt->execute()) {
        $pdo->rollBack();
        return array("error" => true, "status" => 404, "detalle" => $stmt->errorInfo());
      }

      $lastId = $pdo->lastInsertId();

      /** 3. Insertar en Tabla proveedores_cuentas */
      if (!empty($datos["cuentas"])) {
        $cuentas = json_decode($datos["cuentas"], true);
        if (is_array($cuentas) && count($cuentas) > 0) {
          $stmtCuenta = $pdo->prepare("INSERT INTO proveedores_cuentas (proveedor, banco, tipo, numero, usuario, fecha, estado) 
                                        VALUES (:proveedor, :banco, :tipo, :numero, :usuario, NOW(), 1)");
          foreach ($cuentas as $cta) {
            $stmtCuenta->bindParam(":proveedor", $lastId, PDO::PARAM_INT);
            $stmtCuenta->bindParam(":banco", $cta["banco"], PDO::PARAM_INT);
            $stmtCuenta->bindParam(":tipo", $cta["tipo"], PDO::PARAM_INT);
            $stmtCuenta->bindParam(":numero", $cta["numero"], PDO::PARAM_STR);
            $stmtCuenta->bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);
            if (!$stmtCuenta->execute()) {
              $pdo->rollBack();
              return array("error" => true, "status" => 404, "detalle" => "Error en datos bancarios: " . implode(" ", $stmtCuenta->errorInfo()));
            }
          }
        }
      }

      $pdo->commit();

      // Devolver el ID en el formato esperado por el controlador
      return [(object)["id" => $lastId]];
    } catch (Exception $e) {
      $pdo->rollBack();
      return array("error" => true, "status" => 500, "detalle" => $e->getMessage());
    }
  }

  /*=============================================
	Mostrar solo un banco
	=============================================*/

  static public function show($tabla, $id)
  {
    $stmt = Conexion::conectar()->prepare("
      SELECT a.*, 
             b.banco as bancos, 
             b.tipo as tipocuenta, 
             b.numero as cuenta
      FROM $tabla a
      LEFT JOIN proveedores_cuentas b ON a.id = b.proveedor
      WHERE a.id = :id
    ");

    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
    return $resultado;
  }

  static public function update($tabla, $datos)
  {
    $pdo = Conexion::conectar();
    $pdo->beginTransaction();

    try {
      if (isset($datos["nombre"])) {
        $datos["nombre"] = mb_strtoupper(TextNormalizer::normalize($datos["nombre"]), 'UTF-8');
      }

      /** 1. Procesar RUT */
      if (isset($datos["rut"])) {
        $procesamientoRUT = self::procesarRUT($datos["rut"], $tabla, $datos["id"], false);
        if (!$procesamientoRUT['exito']) {
          $pdo->rollBack();
          return array(
            "error" => true,
            "status" => self::obtenerCodigoErrorRUT($procesamientoRUT['error']),
            "detalle" => $procesamientoRUT['error']
          );
        }
        $datos["rut"] = $procesamientoRUT['rut_formateado'];
      }

      /** 2. Actualizar Tabla proveedores (Datos Básicos) */
      // NOTA: Excluimos bancos, tipocuenta, cuenta e instituciones si no existen en esta tabla
      $stmt = $pdo->prepare("UPDATE $tabla 
                              SET nombre = :nombre, 
                                  rut = :rut, 
                                  email = :email, 
                                  instituciones = :instituciones,
                                  estado = :estado,
                                  usuario = :usuario,
                                  fechamodificacion = NOW()
                              WHERE id = :id");

      $stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
      $stmt->bindParam(":rut", $datos["rut"], PDO::PARAM_STR);
      $stmt->bindParam(":email", $datos["email"], PDO::PARAM_STR);
      $stmt->bindParam(":instituciones", $datos["instituciones"], PDO::PARAM_INT);
      $stmt->bindParam(":estado", $datos["estado"], PDO::PARAM_INT);
      $stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);
      $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);

      if (!$stmt->execute()) {
        $pdo->rollBack();
        return array("error" => true, "status" => 404, "detalle" => $stmt->errorInfo());
      }

      /** 3. Actualizar Tabla proveedores_cuentas (Datos Bancarios) */
      if (isset($datos["cuentas"])) {
        // Borrar las cuentas actuales
        $stmtDelete = $pdo->prepare("DELETE FROM proveedores_cuentas WHERE proveedor = :proveedor");
        $stmtDelete->bindParam(":proveedor", $datos["id"], PDO::PARAM_INT);
        $stmtDelete->execute();

        $cuentas = json_decode($datos["cuentas"], true);
        if (is_array($cuentas) && count($cuentas) > 0) {
          $stmtCuenta = $pdo->prepare("INSERT INTO proveedores_cuentas (proveedor, banco, tipo, numero, usuario, fecha, estado) 
                                        VALUES (:proveedor, :banco, :tipo, :numero, :usuario, NOW(), 1)");
          foreach ($cuentas as $cta) {
            $stmtCuenta->bindParam(":proveedor", $datos["id"], PDO::PARAM_INT);
            $stmtCuenta->bindParam(":banco", $cta["banco"], PDO::PARAM_INT);
            $stmtCuenta->bindParam(":tipo", $cta["tipo"], PDO::PARAM_INT);
            $stmtCuenta->bindParam(":numero", $cta["numero"], PDO::PARAM_STR);
            $stmtCuenta->bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);
            if (!$stmtCuenta->execute()) {
              $pdo->rollBack();
              return array("error" => true, "status" => 404, "detalle" => "Error en datos bancarios: " . implode(" ", $stmtCuenta->errorInfo()));
            }
          }
        }
      }

      $pdo->commit();
      return "ok";
    } catch (Exception $e) {
      $pdo->rollBack();
      return array("error" => true, "status" => 500, "detalle" => $e->getMessage());
    }
  }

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
   * Verificar si un valor es único en una columna
   *
   * @param string $columna Nombre de la columna
   * @param mixed $valor Valor a verificar
   * @param int|null $id ID a excluir (para updates)
   * @return bool True si es único, False si ya existe
   */
  static public function verificarUnicidad($columna, $valor, $id = null)
  {
    $sql = "SELECT COUNT(*) as total FROM proveedores WHERE $columna = :valor";
    if ($id !== null) {
      $sql .= " AND id != :id";
    }

    $stmt = Conexion::conectar()->prepare($sql);
    $stmt->bindParam(":valor", $valor, PDO::PARAM_STR);
    if ($id !== null) {
      $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    }

    $stmt->execute();
    $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
    $stmt->closeCursor();
    $stmt = null;

    return (int)$resultado['total'] === 0;
  }
}
