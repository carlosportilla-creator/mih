<?php
// DEPRECATED: Reemplazado por Arquitectura V2

require_once "conexion.php";

/**
 * Modelo de Paises
 *
 * Gestiona las operaciones de base de datos para los países del sistema.
 *
 * @package Modelos
 * @author MIHSystem
 * @version 1.0
 * @since 2024
 */
class ModeloPaises
{
	/**
	 * Listar todos los países
	 *
	 * @param string $tabla Nombre de la tabla
	 * @return array Listado de países
	 */
	static public function index($tabla)
	{
		$stmt = Conexion::conectar()->prepare("SELECT a.id, a.codigo, a.nombre, a.fecha, a.fechamodificacion, a.usuario, a.estado, b.nombre as nombreusuario
		FROM $tabla a
		INNER JOIN usuarios b ON a.usuario = b.id
		WHERE a.estado >= 0
		ORDER BY a.nombre ASC");

		$stmt->execute();
		$resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
		$stmt->closeCursor();
		$stmt = null;

		return $resultado;
	}

	/**
	 * Crear un nuevo país
	 *
	 * @param string $tabla Nombre de la tabla
	 * @param array $datos Datos del país
	 * @return array|bool ID del registro creado o error
	 */
	static public function create($tabla, $datos)
	{
		$db = Conexion::conectar();
		$stmt = $db->prepare("INSERT INTO $tabla(codigo, nombre, fecha, usuario, estado)
		VALUES (:codigo, :nombre, :fecha, :usuario, 1)");

		$stmt->bindParam(":codigo", $datos["codigo"], PDO::PARAM_INT);
		$stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
		$stmt->bindParam(":fecha", $datos["fecha"], PDO::PARAM_STR);
		$stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);

		if ($stmt->execute()) {
			$lastId = $db->lastInsertId();
			$stmt->closeCursor();
			$stmt = null;

			// Retornar el registro recién creado
			return self::showid($tabla, $lastId);
		} else {
			$error = $stmt->errorInfo();
			$stmt->closeCursor();
			$stmt = null;
			return $error;
		}
	}

	/**
	 * Mostrar un país por su código (arancelario/interno)
	 *
	 * @param string $tabla Nombre de la tabla
	 * @param int $id Código del país
	 * @return array Datos del país
	 */
	static public function show($tabla, $id)
	{
		$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE codigo = :id");
		$stmt->bindParam(":id", $id, PDO::PARAM_INT);
		$stmt->execute();
		$resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
		$stmt->closeCursor();
		$stmt = null;

		return $resultado;
	}

	/**
	 * Mostrar un país por su ID autoincremental
	 *
	 * @param string $tabla Nombre de la tabla
	 * @param int $id ID del país
	 * @return array Datos del país
	 */
	static public function showid($tabla, $id)
	{
		$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE id = :id");
		$stmt->bindParam(":id", $id, PDO::PARAM_INT);
		$stmt->execute();
		$resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
		$stmt->closeCursor();
		$stmt = null;

		return $resultado;
	}

	/**
	 * Obtener país de destino basado en una OT
	 *
	 * @param string $tabla Nombre de la tabla (no utilizada en el query original pero se mantiene por firma)
	 * @param int $id ID de la OT
	 * @return array Datos del país de destino
	 */
	static public function showdestino($tabla, $id)
	{
		$stmt = Conexion::conectar()->prepare("SELECT d.codigo, d.nombre
		FROM ot_puertodestino b
		INNER JOIN puertos c ON c.codigo = b.puerto
		INNER JOIN paises d ON c.pais = d.id
		WHERE b.ot = :id
		LIMIT 1");

		$stmt->bindParam(":id", $id, PDO::PARAM_INT);
		$stmt->execute();
		$resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
		$stmt->closeCursor();
		$stmt = null;

		return $resultado;
	}

	/**
	 * Actualizar un país
	 *
	 * @param string $tabla Nombre de la tabla
	 * @param array $datos Datos a actualizar
	 * @return string|array "ok" o error
	 */
	static public function update($tabla, $datos)
	{
		$stmt = Conexion::conectar()->prepare("UPDATE $tabla
		SET codigo = :codigo,
		nombre = :nombre,
		estado = :estado,
		fechamodificacion = NOW()
		WHERE id = :id");

		$stmt->bindParam(":codigo", $datos["codigo"], PDO::PARAM_STR);
		$stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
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
			return $error;
		}
	}

	/**
	 * Eliminar (desactivar) un país
	 *
	 * @param string $tabla Nombre de la tabla
	 * @param int $id ID del país
	 * @return string|array "ok" o error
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
	 * Verificar si un valor es único en una columna
	 *
	 * @param string $columna Nombre de la columna
	 * @param mixed $valor Valor a verificar
	 * @param int|null $id ID a excluir (para updates)
	 * @return bool True si es único, False si ya existe
	 */
	static public function verificarUnicidad($columna, $valor, $id = null)
	{
		$sql = "SELECT COUNT(*) as total FROM paises WHERE $columna = :valor";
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
