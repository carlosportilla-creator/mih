<?php

require_once "conexion.php";

class ModeloUsuarioClienteReporte
{
    /**
     * Obtener los clientes asignados a un usuario específico
     * @param int $usuario_id
     * @return array
     */
    static public function obtenerClientesPorUsuario($usuario_id)
    {
        $stmt = Conexion::conectar()->prepare("SELECT cliente_id FROM usuario_cliente_reporte WHERE usuario_id = :usuario_id");
        $stmt->bindParam(":usuario_id", $usuario_id, PDO::PARAM_INT);
        $stmt->execute();
        
        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $clientes = [];
        foreach ($resultados as $row) {
            $clientes[] = $row['cliente_id'];
        }
        return $clientes;
    }

    /**
     * Reemplazar los clientes asignados a un usuario
     * @param int $usuario_id
     * @param array $clientes_ids
     * @return string
     */
    static public function guardarAsignaciones($usuario_id, $clientes_ids)
    {
        $conexion = Conexion::conectar();
        
        try {
            $conexion->beginTransaction();

            // Eliminar asignaciones actuales
            $stmt = $conexion->prepare("DELETE FROM usuario_cliente_reporte WHERE usuario_id = :usuario_id");
            $stmt->bindParam(":usuario_id", $usuario_id, PDO::PARAM_INT);
            $stmt->execute();

            // Insertar nuevas asignaciones
            if (!empty($clientes_ids) && is_array($clientes_ids)) {
                $stmtInsert = $conexion->prepare("INSERT INTO usuario_cliente_reporte (usuario_id, cliente_id) VALUES (:usuario_id, :cliente_id)");
                foreach ($clientes_ids as $cliente_id) {
                    $stmtInsert->bindParam(":usuario_id", $usuario_id, PDO::PARAM_INT);
                    $stmtInsert->bindParam(":cliente_id", $cliente_id, PDO::PARAM_INT);
                    $stmtInsert->execute();
                }
            }

            $conexion->commit();
            return "ok";
        } catch (Exception $e) {
            $conexion->rollBack();
            return "error: " . $e->getMessage();
        }
    }
}
