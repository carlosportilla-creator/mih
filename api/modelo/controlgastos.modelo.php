<?php

require_once "conexion.php";

class ModeloControlGastos
{
    /**
     * Devuelve los gastos asociados a una OT cruzando solicitudesservicio con servicios_items, monedas y dus_encabezado.
     */
    public static function mostrarGastosCliente($cliente, $inicio, $fin, $ot = null)
    {
        $sql = "
            SELECT 
                CASE 
                    WHEN s.estado = 2 THEN 'LIQUIDADO'
                    WHEN s.estado = 1 THEN 'PENDIENTE'
                    ELSE 'NO FACTURABLE ACUERDO'
                END AS estado,
                IF(d.aduanadespacho IS NOT NULL, CONCAT(d.aduanadespacho, '-', d.aduanadv), '0') AS dus,
                s.ot,
                IFNULL(s.motonave, 'N/A') AS nave,
                COALESCE(ddt.glosapuertoembarque51, pe.nombre, 'N/A') AS puerto,
                IFNULL(i.item, 'SIN CONCEPTO') AS concepto,
                1 AS cantidad,
                s.monto AS valor,
                IFNULL(m.nombre, 'PESOS') AS moneda
            FROM solicitudesservicio s
            LEFT JOIN servicios_items i ON s.item = i.id
            LEFT JOIN monedas m ON i.moneda = m.id
            LEFT JOIN dus_encabezado d ON s.instructivo = d.instructivo
            LEFT JOIN dus_destino_y_transporte ddt ON d.id = ddt.instructivo
            LEFT JOIN ot o ON s.ot = o.id
            LEFT JOIN (
                SELECT ot, puerto FROM ot_puertoembarque WHERE estado = 1 AND id IN (SELECT MAX(id) FROM ot_puertoembarque WHERE estado = 1 GROUP BY ot)
            ) ope ON o.id = ope.ot
            LEFT JOIN puertos pe ON ope.puerto = pe.codigo
            WHERE (s.id_cliente = :cliente1 OR d.broker = :cliente2)
        ";

        if ($ot) {
            $sql .= " AND s.ot = :ot";
        } else {
            $sql .= " AND DATE(s.fecha) BETWEEN :inicio AND :fin";
        }

        $stmt = Conexion::conectar()->prepare($sql);
        
        $stmt->bindParam(":cliente1", $cliente, PDO::PARAM_INT);
        $stmt->bindParam(":cliente2", $cliente, PDO::PARAM_INT);
        
        if ($ot) {
            $stmt->bindParam(":ot", $ot, PDO::PARAM_STR);
        } else {
            $stmt->bindParam(":inicio", $inicio, PDO::PARAM_STR);
            $stmt->bindParam(":fin", $fin, PDO::PARAM_STR);
        }
        
        $stmt->execute();
        
        $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $stmt->closeCursor();
        $stmt = null;
        
        return $resultado;
    }
}
