<?php
require_once "conexion.php";

class ModeloCorreosCola
{
    static public function encolar($datos)
    {
        $stmt = Conexion::conectar()->prepare("INSERT INTO correos_cola (
            remitente, destinatarios, asunto, cuerpo, adjuntos, estado
        ) VALUES (
            :remitente, :destinatarios, :asunto, :cuerpo, :adjuntos, 'P'
        )");

        $stmt->bindParam(":remitente", $datos["remitente"], PDO::PARAM_STR);
        $stmt->bindParam(":destinatarios", $datos["destinatarios"], PDO::PARAM_STR);
        $stmt->bindParam(":asunto", $datos["asunto"], PDO::PARAM_STR);
        $stmt->bindParam(":cuerpo", $datos["cuerpo"], PDO::PARAM_STR);
        $stmt->bindParam(":adjuntos", $datos["adjuntos"], PDO::PARAM_STR);

        if ($stmt->execute()) {
            return "ok";
        } else {
            return $stmt->errorInfo();
        }
    }

    static public function obtenerPendientes($limite = 20)
    {
        $stmt = Conexion::conectar()->prepare("SELECT * FROM correos_cola WHERE estado = 'P' ORDER BY id ASC LIMIT :limite");
        $stmt->bindParam(":limite", $limite, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    static public function actualizarEstado($id, $estado, $error = null)
    {
        $stmt = Conexion::conectar()->prepare("UPDATE correos_cola SET 
            estado = :estado, 
            error_msg = :error,
            intentos = intentos + 1,
            fecha_envio = IF(:estado = 'E', NOW(), fecha_envio)
            WHERE id = :id");

        $stmt->bindParam(":estado", $estado, PDO::PARAM_STR);
        $stmt->bindParam(":error", $error, PDO::PARAM_STR);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);

        return $stmt->execute();
    }
}
