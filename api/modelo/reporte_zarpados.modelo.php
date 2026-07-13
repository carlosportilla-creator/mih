<?php

require_once "conexion.php";

class ModeloReporteZarpados
{

    /**
     * Obtiene el reporte de contenedores zarpados
     *
     * @param string $fechaInicio Fecha de inicio (YYYY-MM-DD)
     * @param string $fechaFin Fecha de fin (YYYY-MM-DD)
     * @return array Lista de registros
     */
    static public function index($fechaInicio, $fechaFin)
    {
        $sql = "SELECT DISTINCT
                    dex.nombre AS exportador,
                    cc.dus AS dus_referencia,
                    de.numerointernodedespacho AS despacho,
                    cc.contenedor AS contenedor,
                    ope.fechaedt AS fecha_zarpe,
                    CASE 
                        WHEN de.fechaleg IS NOT NULL AND de.fechaleg != '' THEN 'LEGALIZADO (LEG)'
                        ELSE 'ACEPT. TRAMITE (AT)'
                    END AS estado_legalizacion,
                    de.fechaleg AS fecha_legalizacion
                FROM 
                    ot_puertoembarque ope
                    INNER JOIN declaracioncarga dc ON ope.ot = dc.ot AND ope.manifiesto = dc.manifiesto
                    INNER JOIN controlembarque_cab cc ON dc.id = cc.declarado
                    INNER JOIN dus_encabezado de ON SUBSTRING_INDEX(cc.dus, '-', 1) = de.aduanadespacho
                    INNER JOIN dus_exportador dex ON de.instructivo = dex.instructivo
                WHERE 
                    ope.fechaedt BETWEEN :inicio AND :fin
                    AND cc.dus IS NOT NULL AND cc.dus != '' AND cc.dus != '0'
                    AND ope.estado = 1
                    AND cc.estado > 0
                    AND de.estado > 0
                ORDER BY 
                    ope.fechaedt ASC,
                    dex.nombre ASC,
                    cc.dus ASC,
                    cc.contenedor ASC";

        $stmt = Conexion::conectar()->prepare($sql);

        $stmt->bindParam(":inicio", $fechaInicio, PDO::PARAM_STR);
        $stmt->bindParam(":fin", $fechaFin, PDO::PARAM_STR);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * Obtiene resumen estadístico (KPIs) para el dashboard
     *
     * @param string $fechaInicio
     * @param string $fechaFin
     * @return object
     */
    static public function obtenerResumen($fechaInicio, $fechaFin)
    {
        // 1. Métricas Generales (Eficiencia y Totales)
        $sqlMetrics = "SELECT 
                        COUNT(*) as total_zarpes,
                        SUM(CASE WHEN de.fechaleg IS NOT NULL AND de.fechaleg != '' THEN 1 ELSE 0 END) as total_legalizados,
                        AVG(DATEDIFF(de.fechaleg, ope.fechaedt)) as promedio_dias_legalizacion
                       FROM 
                        ot_puertoembarque ope
                        INNER JOIN declaracioncarga dc ON ope.ot = dc.ot AND ope.manifiesto = dc.manifiesto
                        INNER JOIN controlembarque_cab cc ON dc.id = cc.declarado
                        INNER JOIN dus_encabezado de ON SUBSTRING_INDEX(cc.dus, '-', 1) = de.aduanadespacho
                       WHERE 
                        ope.fechaedt BETWEEN :inicio AND :fin
                        AND cc.dus IS NOT NULL AND cc.dus != '' AND cc.dus != '0'
                        AND ope.estado = 1
                        AND cc.estado > 0
                        AND de.estado > 0";

        $stmtMetrics = Conexion::conectar()->prepare($sqlMetrics);
        $stmtMetrics->bindParam(":inicio", $fechaInicio, PDO::PARAM_STR);
        $stmtMetrics->bindParam(":fin", $fechaFin, PDO::PARAM_STR);
        $stmtMetrics->execute();
        $metrics = $stmtMetrics->fetch(PDO::FETCH_OBJ);

        // 2. Top Exportador
        $sqlTop = "SELECT 
                    dex.nombre as exportador,
                    COUNT(*) as cantidad
                   FROM 
                    ot_puertoembarque ope
                    INNER JOIN declaracioncarga dc ON ope.ot = dc.ot AND ope.manifiesto = dc.manifiesto
                    INNER JOIN controlembarque_cab cc ON dc.id = cc.declarado
                    INNER JOIN dus_encabezado de ON SUBSTRING_INDEX(cc.dus, '-', 1) = de.aduanadespacho
                    INNER JOIN dus_exportador dex ON de.instructivo = dex.instructivo
                   WHERE 
                    ope.fechaedt BETWEEN :inicio AND :fin
                    AND cc.dus IS NOT NULL AND cc.dus != ''
                    AND ope.estado = 1
                   GROUP BY dex.nombre
                   ORDER BY cantidad DESC
                   LIMIT 1";

        $stmtTop = Conexion::conectar()->prepare($sqlTop);
        $stmtTop->bindParam(":inicio", $fechaInicio, PDO::PARAM_STR);
        $stmtTop->bindParam(":fin", $fechaFin, PDO::PARAM_STR);
        $stmtTop->execute();
        $topExporter = $stmtTop->fetch(PDO::FETCH_OBJ);

        // Construir objeto de respuesta
        return (object) [
            "total_zarpes" => $metrics->total_zarpes ?? 0,
            "total_legalizados" => $metrics->total_legalizados ?? 0,
            "porcentaje_cumplimiento" => ($metrics->total_zarpes > 0) ? round(($metrics->total_legalizados / $metrics->total_zarpes) * 100, 1) : 0,
            "promedio_dias" => ($metrics->promedio_dias_legalizacion) ? round($metrics->promedio_dias_legalizacion, 1) : 0,
            "top_exportador" => ($topExporter) ? $topExporter->exportador . " (" . $topExporter->cantidad . ")" : "N/A"
        ];
    }
}
