<?php

require_once "conexion.php";

class ModeloImpoProvisionFondos
{

    static public function index($impo_expediente_id)
    {
        $stmt = Conexion::conectar()->prepare("SELECT * FROM impo_provision_fondos WHERE impo_expediente_id = :id ORDER BY fecha DESC, id DESC");
        $stmt->bindParam(":id", $impo_expediente_id, PDO::PARAM_INT);
        $stmt->execute();
        $resultados = $stmt->fetchAll();
        $stmt->closeCursor();
        $stmt = null;
        return $resultados;
    }

    static public function create($datos)
    {
        $stmt = Conexion::conectar()->prepare("INSERT INTO impo_provision_fondos (impo_expediente_id, monto, fecha, comprobante, observaciones, usuario_creacion) VALUES (:impo_expediente_id, :monto, :fecha, :comprobante, :observaciones, :usuario_creacion)");
        $stmt->bindParam(":impo_expediente_id", $datos["impo_expediente_id"], PDO::PARAM_INT);
        $stmt->bindParam(":monto", $datos["monto"], PDO::PARAM_STR);
        $stmt->bindParam(":fecha", $datos["fecha"], PDO::PARAM_STR);
        $stmt->bindParam(":comprobante", $datos["comprobante"], PDO::PARAM_STR);
        $stmt->bindParam(":observaciones", $datos["observaciones"], PDO::PARAM_STR);
        $stmt->bindParam(":usuario_creacion", $datos["usuario_creacion"], PDO::PARAM_INT);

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

    static public function delete($id)
    {
        $stmt = Conexion::conectar()->prepare("DELETE FROM impo_provision_fondos WHERE id = :id");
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

    static public function obtenerCodigoAgentePorExpediente($impo_expediente_id)
    {
        try {
            $stmt = Conexion::conectar()->prepare("
            SELECT a.codigoagente 
            FROM impo_expediente e
            INNER JOIN usuarios u ON e.usuario_creacion = u.id
            INNER JOIN agentes a ON a.usuario = u.id
            WHERE e.id = :id
            LIMIT 1
        ");
            $stmt->bindParam(":id", $impo_expediente_id, PDO::PARAM_INT);
            $stmt->execute();
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

            $stmt->closeCursor();
            $stmt = null;

            return $resultado ? $resultado["codigoagente"] : "DEFAULT";
        } catch (\PDOException $e) {
            return "DEFAULT";
        }
    }

    static public function totalIngresos($impo_expediente_id)
    {
        try {
            $stmt = Conexion::conectar()->prepare("SELECT SUM(monto) as total FROM impo_provision_fondos WHERE impo_expediente_id = :id");
            $stmt->bindParam(":id", $impo_expediente_id, PDO::PARAM_INT);
            $stmt->execute();
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            $stmt->closeCursor();
            $stmt = null;
            return $resultado["total"] ? (float)$resultado["total"] : 0.00;
        } catch (\PDOException $e) {
            return 0.00;
        }
    }

    static public function totalEgresos($impo_expediente_id)
    {
        try {
            // Se suman las solicitudes de pago del expediente, ignorando los borradores (1) y anulados (3)
            // Solo descuentan los que comprometen flujo de caja: Pendientes (2) y Pagados (4)
            $stmt = Conexion::conectar()->prepare("SELECT SUM(monto) as total FROM impo_solicitud_pago WHERE impo_expediente_id = :id AND estado IN (2, 4)");
            $stmt->bindParam(":id", $impo_expediente_id, PDO::PARAM_INT);
            $stmt->execute();
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            $stmt->closeCursor();
            $stmt = null;
            return $resultado["total"] ? (float)$resultado["total"] : 0.00;
        } catch (\PDOException $e) {
            return 0.00;
        }
    }
}
