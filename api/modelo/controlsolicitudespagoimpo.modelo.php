<?php
require_once "conexion.php";

/**
 * Modelo de Control de Solicitudes de Pago
 *
 * Gestiona las operaciones de base de datos para reportes y exportación.
 *
 * @package Modelos
 * @author MIHSystem
 * @version 1.0
 * @since 2024
 */
class ModeloControlsolicitudespagoimpo
{
    /**
     * Lista las solicitudes de pago (LIGERO - Para Datatable)
     */
    static public function index($tabla, $fechaInicio = null, $fechaFin = null)
    {
        $stmt = null;
        $prefijoExpo = \App\Services\PrefixDictionary::PAGO_EXPORTACION;
        $prefijoImpo = \App\Services\PrefixDictionary::PAGO_IMPORTACION;

        try {
            $sql = "
                SELECT * FROM (
                    SELECT 
                        a.id, 
                        a.booking, 
                        a.cliente, 
                        COALESCE(NULLIF(a.rut_cliente, ''), c.rut) AS rut_exportador,
                        a.motonave, 
                        tsp.nombre AS nombreservicio, 
                        a.cantidad, 
                        a.monto, 
                        a.estado, 
                        a.fechacreacion,
                        CASE 
                            WHEN ot.tipo = 1 THEN 'IMPORTACION'
                            WHEN ot.tipo = 2 THEN 'EXPORTACION'
                            ELSE 'S/I'
                        END AS tipoembarque_mapeado,
                        '$prefijoExpo' AS prefijo,
                        'expo' AS origen,
                        a.ot,
                        a.instructivo AS num_ie_impo
                    FROM $tabla a 
                    LEFT JOIN tiposolicitudpago tsp ON a.servicio = tsp.id 
                    LEFT JOIN clientes c ON TRIM(a.cliente) = TRIM(c.razon) 
                    LEFT JOIN ot ON a.ot = ot.id
                    WHERE a.estado != 3
                    
                    UNION ALL
                    
                    SELECT 
                        sp.id, 
                        '' AS booking, 
                        c.nombre AS cliente, 
                        c.rut AS rut_exportador,
                        '' AS motonave, 
                        tsp.nombre AS nombreservicio, 
                        sp.cantidad, 
                        sp.monto, 
                        sp.estado, 
                        DATE(sp.fecha_creacion) AS fechacreacion,
                        'IMPORTACION' AS tipoembarque_mapeado,
                        '$prefijoImpo' AS prefijo,
                        'impo' AS origen,
                        sp.impo_expediente_id AS ot,
                        sp.impo_expediente_id AS num_ie_impo
                    FROM impo_solicitud_pago sp
                    LEFT JOIN tiposolicitudpago tsp ON sp.servicio_id = tsp.id
                    LEFT JOIN impo_expediente e ON sp.impo_expediente_id = e.id
                    LEFT JOIN clientes c ON e.rut_importador = c.rut OR e.rut_importador = c.id
                    WHERE sp.estado != 3
                ) AS uni
            ";

            if ($fechaInicio != null && $fechaFin != null) {
                $sql .= " WHERE fechacreacion BETWEEN :fechaInicio AND :fechaFin";
            }

            $sql .= " ORDER BY id ASC";

            $stmt = Conexion::conectar()->prepare($sql);

            if ($fechaInicio != null && $fechaFin != null) {
                $stmt->bindParam(":fechaInicio", $fechaInicio, PDO::PARAM_STR);
                $stmt->bindParam(":fechaFin", $fechaFin, PDO::PARAM_STR);
            }

            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_CLASS);
        } finally {
            if ($stmt) {
                $stmt->closeCursor();
                $stmt = null;
            }
        }
    }

    /**
     * Obtiene datos extendidos para la exportación a Excel (PESADO - Para el Botón)
     */
    static public function exportData($tabla, $fechaInicio = null, $fechaFin = null)
    {
        $stmt = null;
        $prefijoExpo = \App\Services\PrefixDictionary::PAGO_EXPORTACION;
        $prefijoImpo = \App\Services\PrefixDictionary::PAGO_IMPORTACION;

        try {
            $sql = "
                SELECT * FROM (
                    SELECT 
                        a.id,
                        CASE a.estado WHEN 1 THEN 'BORRADOR' WHEN 2 THEN 'ENVIADO' WHEN 3 THEN 'ANULADO' WHEN 4 THEN 'PAGADO' ELSE 'DESCONOCIDO' END AS nombre_estado,
                        a.fechacreacion,
                        CASE WHEN ot.tipo = 1 THEN 'IMPORTACION' WHEN ot.tipo = 2 THEN 'EXPORTACION' ELSE 'S/I' END AS tipoembarque_mapeado,
                        a.cliente,
                        REPLACE(COALESCE(NULLIF(a.rut_cliente, ''), c.rut), '.', '') AS rut_exportador,
                        p.nombre AS nombre_proveedor,
                        REPLACE(a.rut, '.', '') AS rut_proveedor_limpio,
                        COALESCE(ts.nombre, tsp.nombre) AS nombretiposervicio,
                        a.cantidad,
                        CEIL(a.monto) AS monto_redondeado,
                        pc.numero AS numerocuenta,
                        a.correo,
                        de.booking AS booking_final,
                        a.motonave,
                        a.fechapagado,
                        u.nombre AS nombre_usuario,
                        a.notadecobro,
                        CAST(a.obs AS BINARY) AS obs,
                        '$prefijoExpo' AS prefijo,
                        'expo' AS origen,
                        a.instructivo AS num_ie_impo
                    FROM $tabla a 
                    LEFT JOIN tiposolicitudpago tsp ON a.servicio = tsp.id 
                    LEFT JOIN clientes c ON TRIM(a.cliente) = TRIM(c.razon)
                    LEFT JOIN proveedores p ON a.proveedor = p.id
                    LEFT JOIN usuarios u ON a.usuario = u.id
                    LEFT JOIN bancos b ON a.banco = b.id
                    LEFT JOIN tipocuenta tc ON a.tipocuenta = tc.id
                    LEFT JOIN proveedores_cuentas pc ON a.cuenta = pc.id
                    LEFT JOIN dus_exportador de ON a.instructivo = de.instructivo
                    LEFT JOIN ot ON a.ot = ot.id
                    LEFT JOIN tiposervicioproveedores ts ON a.tiposervicio = ts.id
                    WHERE a.estado != 3
                    
                    UNION ALL
                    
                    SELECT 
                        sp.id,
                        CASE sp.estado WHEN 1 THEN 'BORRADOR' WHEN 2 THEN 'ENVIADO' WHEN 3 THEN 'ANULADO' WHEN 4 THEN 'PAGADO' ELSE 'DESCONOCIDO' END AS nombre_estado,
                        DATE(sp.fecha_creacion) AS fechacreacion,
                        'IMPORTACION' AS tipoembarque_mapeado,
                        c.nombre AS cliente,
                        REPLACE(c.rut, '.', '') AS rut_exportador,
                        p.nombre AS nombre_proveedor,
                        REPLACE(p.rut, '.', '') AS rut_proveedor_limpio,
                        tsp.nombre AS nombretiposervicio,
                        sp.cantidad,
                        CEIL(sp.monto) AS monto_redondeado,
                        pc.numero AS numerocuenta,
                        p.email AS correo,
                        '' AS booking_final,
                        '' AS motonave,
                        sp.fecha_pagado AS fechapagado,
                        u.nombre AS nombre_usuario,
                        sp.notadecobro,
                        CAST(sp.observaciones AS BINARY) AS obs,
                        '$prefijoImpo' AS prefijo,
                        'impo' AS origen,
                        sp.impo_expediente_id AS num_ie_impo
                    FROM impo_solicitud_pago sp
                    LEFT JOIN tiposolicitudpago tsp ON sp.servicio_id = tsp.id
                    LEFT JOIN impo_expediente e ON sp.impo_expediente_id = e.id
                    LEFT JOIN clientes c ON e.rut_importador = c.rut OR e.rut_importador = c.id
                    LEFT JOIN proveedores p ON sp.proveedor_id = p.id
                    LEFT JOIN proveedores_cuentas pc ON sp.cuenta_id = pc.id
                    LEFT JOIN usuarios u ON sp.usuario_creacion = u.id
                    WHERE sp.estado != 3
                ) AS uni
            ";

            if ($fechaInicio != null && $fechaFin != null) {
                $sql .= " WHERE fechacreacion BETWEEN :fechaInicio AND :fechaFin";
            }

            $sql .= " ORDER BY id ASC";

            $stmt = Conexion::conectar()->prepare($sql);

            if ($fechaInicio != null && $fechaFin != null) {
                $stmt->bindParam(":fechaInicio", $fechaInicio, PDO::PARAM_STR);
                $stmt->bindParam(":fechaFin", $fechaFin, PDO::PARAM_STR);
            }

            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_CLASS);
        } finally {
            if ($stmt) {
                $stmt->closeCursor();
                $stmt = null;
            }
        }
    }
}
