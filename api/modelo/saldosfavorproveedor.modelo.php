<?php

require_once "conexion.php";

/**
 * Modelo para el Reporte de Saldos a Favor de Proveedores
 * 
 * Este modelo gestiona la visualización de créditos y saldos pendientes 
 * originados por reversas de solicitudes de pago.
 */
class ModeloSaldosFavorProveedor
{
    /**
     * Repara estados inconsistentes en la tabla de reversas antes de consultar
     */
    static public function repararEstadosReversas($tabla)
    {
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET estado = 1 WHERE estado = 0 OR estado IS NULL");
        $stmt->execute();
        $stmt = null;
    }

    /**
     * Obtiene el resumen de todos los proveedores con saldo a favor
     */
    static public function index($tabla)
    {
        $stmt = Conexion::conectar()->prepare("
            SELECT 
                r.id_proveedor, 
                p.nombre as nombre_proveedor, 
                SUM(r.monto) as total_saldo
            FROM $tabla r
            INNER JOIN proveedores p ON r.id_proveedor = p.id
            WHERE r.metodo_aplicacion = 2 
            AND r.estado = 1
            GROUP BY r.id_proveedor, p.nombre
            HAVING total_saldo > 0
            ORDER BY total_saldo DESC
        ");

        $stmt->execute();
        $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
        return $resultado;
    }

    /**
     * Obtiene el detalle de saldos a favor (créditos) pendientes para un proveedor específico
     */
    static public function show($tabla, $id_proveedor)
    {
        $stmt = Conexion::conectar()->prepare("
            SELECT id, id_solicitud_pago, monto, motivo, fecha as fechacreacion, 'REVERSA' as tipo
            FROM $tabla
            WHERE id_proveedor = :id_proveedor 
            AND metodo_aplicacion = 2 
            AND estado = 1
            ORDER BY fechacreacion DESC
        ");

        $stmt->bindParam(":id_proveedor", $id_proveedor, PDO::PARAM_INT);
        $stmt->execute();
        $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
        return $resultado;
    }
}
