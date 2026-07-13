<?php

require_once "conexion.php";

class ModeloLog
{



	/*=============================================
	Creación log
	=============================================*/

	static public function create($tabla, $nombre, $usuario, $fecha, $hora, $tipo, $funcion,  $antes, $despues, $ip)
	{


		$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(nombre,usuario,fecha,hora,tipo, funcion,antes,despues,ip, estado) 
												VALUES (:nombre, :usuario, :fecha, :hora,:tipo, :funcion,:antes, :despues,:ip, 1)");


		$stmt->bindParam(":nombre", $nombre, PDO::PARAM_STR);
		$stmt->bindParam(":usuario", $usuario, PDO::PARAM_INT);
		$stmt->bindParam(":fecha", $fecha, PDO::PARAM_STR);
		$stmt->bindParam(":hora", $hora, PDO::PARAM_STR);
		$stmt->bindParam(":tipo", $tipo, PDO::PARAM_STR);
		$stmt->bindParam(":funcion", $funcion, PDO::PARAM_STR);
		$stmt->bindParam(":antes", $antes, PDO::PARAM_STR);
		$stmt->bindParam(":despues", $despues, PDO::PARAM_STR);
		$stmt->bindParam(":ip", $ip, PDO::PARAM_STR);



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

		$stmt->close();

		$stmt = null;
	}


	/*=============================================
	Mostrar log
	=============================================*/

	static public function mdlMostrarLog($tabla, $item, $valor)
	{

		if ($item != null) {

			$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE $item = :$item ORDER BY id DESC LIMIT 10");

			$stmt->bindParam(":" . $item, $valor, PDO::PARAM_STR);

			$stmt->execute();

			return $stmt->fetchAll();
		} else {

			$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla ORDER BY id DESC LIMIT 10");

			$stmt->execute();

			return $stmt->fetchAll();
		}

		$stmt->close();

		$stmt = null;
	}

	/*=============================================
	Mostrar log Auditoria (Filtrado)
	=============================================*/
	static public function mdlMostrarLogAudit($tabla, $item, $valor)
	{
		$filtro = " AND (tipo LIKE '%creac%' OR tipo LIKE '%insert%' OR tipo LIKE '%act%' OR tipo LIKE '%update%') ";

		if ($item != null) {

			$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE $item = :$item $filtro ORDER BY id DESC LIMIT 7");

			$stmt->bindParam(":" . $item, $valor, PDO::PARAM_STR);

			$stmt->execute();

			return $stmt->fetchAll();
		} else {

			$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE 1=1 $filtro ORDER BY id DESC LIMIT 7");

			$stmt->execute();

			return $stmt->fetchAll();
		}

		$stmt->close();

		$stmt = null;
	}
}
