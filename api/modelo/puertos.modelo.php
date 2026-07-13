<?php
// DEPRECATED: Reemplazado por Arquitectura V2

require_once "conexion.php";

/**
 * Modelo de datos para la gestión de Puertos.
 * 
 * @author Refactorización V2
 * @version MIHSystem v1
 */
class ModeloPuertos
{

	/**
	 * Obtiene el listado completo de puertos.
	 *
	 * @param string $tabla Nombre de la tabla.
	 * @return array
	 */
	static public function index($tabla)
	{
		$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla ORDER BY nombre ASC");
		$stmt->execute();

		$resultado = $stmt->fetchAll(PDO::FETCH_CLASS);

		// Liberación de recursos
		$stmt->closeCursor();
		$stmt = null;

		return $resultado;
	}

	/**
	 * Obtiene el listado de puertos exclusivamente chilenos.
	 *
	 * @param string $tabla Nombre de la tabla.
	 * @return array
	 */
	static public function indexchile($tabla)
	{
		$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE pais = 41 ORDER BY nombre ASC");
		$stmt->execute();

		$resultado = $stmt->fetchAll(PDO::FETCH_CLASS);

		// Liberación de recursos
		$stmt->closeCursor();
		$stmt = null;

		return $resultado;
	}

	/**
	 * Crea un nuevo registro de puerto.
	 *
	 * @param string $tabla Nombre de la tabla.
	 * @param array $datos Arreglo asociativo con los datos.
	 * @return array|void
	 */
	static public function create($tabla, $datos)
	{
		$conexion = Conexion::conectar();
		$stmt = $conexion->prepare("INSERT INTO $tabla(pais, nombre, codigo, usuario, estado) VALUES (:pais, :nombre, :codigo, :usuario, 1)");

		$stmt->bindParam(":pais", $datos["pais"], PDO::PARAM_STR);
		$stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
		$stmt->bindParam(":codigo", $datos["codigo"], PDO::PARAM_STR);
		$stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_STR);

		if ($stmt->execute()) {
			// Captura segura del último ID insertado
			$id = $conexion->lastInsertId();

			$obj = new stdClass();
			$obj->id = $id;
			$resultado = array($obj);

			$stmt->closeCursor();
			$stmt = null;

			return $resultado;
		} else {
			// Prevención de re-ejecución en error
			$errorInfo = $stmt->errorInfo();

			$stmt->closeCursor();
			$stmt = null;

			$json = array(
				"status" => 500,
				"detalle" => $errorInfo
			);

			echo json_encode($json, true);
			return;
		}
	}

	/**
	 * Muestra un puerto específico filtrado por ID.
	 *
	 * @param string $tabla Nombre de la tabla.
	 * @param int $id Identificador del puerto.
	 * @return array
	 */
	static public function show($tabla, $id)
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
	 * Muestra un puerto específico filtrado por su código aduanero.
	 *
	 * @param string $tabla Nombre de la tabla.
	 * @param string|int $id Código aduanero.
	 * @return array
	 */
	static public function showcodigo($tabla, $id)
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
	 * Obtiene el puerto de embarque asociado a una Orden de Trabajo.
	 *
	 * @param string $tabla Nombre de la tabla ignorada en el query actual.
	 * @param int $id ID de la Orden de Trabajo.
	 * @return array
	 */
	static public function showembarque($tabla, $id)
	{
		// JOIN estricto por código para mantener compatibilidad hacia atrás
		$stmt = Conexion::conectar()->prepare("SELECT a.id, a.codigo, a.nombre as nombre, b.manifiesto, b.fechaedt, b.horaedt, b.idpuerto 
												FROM puertos a
												INNER JOIN ot_puertoembarque b ON (a.id = b.idpuerto OR (b.idpuerto = 0 AND a.codigo = b.puerto)) 
												WHERE b.ot = :id
												AND b.estado = 1");

		$stmt->bindParam(":id", $id, PDO::PARAM_INT);
		$stmt->execute();

		$resultado = $stmt->fetchAll(PDO::FETCH_CLASS);

		$stmt->closeCursor();
		$stmt = null;

		return $resultado;
	}

	/**
	 * Obtiene el puerto de destino asociado a una Orden de Trabajo.
	 *
	 * @param string $tabla Nombre de la tabla ignorada en el query actual.
	 * @param int $id ID de la Orden de Trabajo.
	 * @return array
	 */
	static public function showdestino($tabla, $id)
	{
		// JOIN estricto por código para mantener compatibilidad hacia atrás
		$stmt = Conexion::conectar()->prepare("SELECT a.id, a.codigo, a.nombre as nombre, a.pais, b.fechaeta, b.horaeta, b.idpuerto
												FROM puertos a
												INNER JOIN ot_puertodestino b ON (a.id = b.idpuerto OR (b.idpuerto = 0 AND a.codigo = b.puerto)) 
												WHERE b.ot = :id
												AND a.estado = 1
												AND b.estado = 1");

		$stmt->bindParam(":id", $id, PDO::PARAM_INT);
		$stmt->execute();

		$resultado = $stmt->fetchAll(PDO::FETCH_CLASS);

		$stmt->closeCursor();
		$stmt = null;

		return $resultado;
	}

	/**
	 * Obtiene la compañía transportadora asociada a una Orden de Trabajo.
	 *
	 * @param string $tabla Nombre de la tabla.
	 * @param int $id ID de la Orden de Trabajo.
	 * @return array
	 */
	static public function showcompaniaot($tabla, $id)
	{
		$stmt = Conexion::conectar()->prepare("SELECT a.id, b.compania, a.nombre as nombre, a.rut, a.pais as codigopais 
												FROM companiatransportadora a
												INNER JOIN ot_compania b ON a.id = b.compania 
												WHERE b.ot = :id
												AND b.estado = 1");

		$stmt->bindParam(":id", $id, PDO::PARAM_INT);
		$stmt->execute();

		$resultado = $stmt->fetchAll(PDO::FETCH_CLASS);

		$stmt->closeCursor();
		$stmt = null;

		return $resultado;
	}

	/**
	 * Actualiza los datos de un puerto existente.
	 *
	 * @param string $tabla Nombre de la tabla.
	 * @param array $datos Arreglo con datos a actualizar.
	 * @return string|void
	 */
	static public function update($tabla, $datos)
	{
		// Auditoría pasiva actualizando fechamodificacion
		$stmt = Conexion::conectar()->prepare("UPDATE $tabla SET pais = :pais, nombre = :nombre, codigo = :codigo, estado = :estado, fechamodificacion = NOW() WHERE id = :id");

		$stmt->bindParam(":pais", $datos["pais"], PDO::PARAM_STR);
		$stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
		$stmt->bindParam(":codigo", $datos["codigo"], PDO::PARAM_STR);
		$stmt->bindParam(":estado", $datos["estado"], PDO::PARAM_INT);
		$stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);

		if ($stmt->execute()) {
			$stmt->closeCursor();
			$stmt = null;
			return "ok";
		} else {
			$errorInfo = $stmt->errorInfo();

			$stmt->closeCursor();
			$stmt = null;

			$json = array(
				"status" => 500,
				"detalle" => $errorInfo
			);

			echo json_encode($json, true);
			return;
		}
	}

	/**
	 * Realiza un borrado lógico (estado = 0) del puerto indicado.
	 *
	 * @param string $tabla Nombre de la tabla.
	 * @param int $id ID del puerto.
	 * @return string|void
	 */
	static public function delete($tabla, $id)
	{
		// Auditoría pasiva actualizando fechamodificacion en borrado lógico
		$stmt = Conexion::conectar()->prepare("UPDATE $tabla SET estado = 0, fechamodificacion = NOW() WHERE id = :id");

		$stmt->bindParam(":id", $id, PDO::PARAM_INT);

		if ($stmt->execute()) {
			$stmt->closeCursor();
			$stmt = null;
			return "ok";
		} else {
			$errorInfo = $stmt->errorInfo();
			print_r($errorInfo);

			$stmt->closeCursor();
			$stmt = null;
		}
	}
}
