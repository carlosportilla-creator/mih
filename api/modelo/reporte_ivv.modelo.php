<?php

require_once "conexion.php";

/**
 * Modelo para el Reporte de Informe de Valor y Variación (IVV)
 * 
 * Este modelo gestiona la extracción de datos relacionados con la legalización
 * de los DUS, calculando los plazos restantes para la presentación del informe
 * de variación de valor ante la aduana.
 */
class ModeloReporteIVV
{
    /**
     * Obtiene los datos para el reporte de Informe de Valor y Variación (IVV)
     *
     * @param string $fechaInicio Fecha de legalización inicio (YYYY-MM-DD)
     * @param string $fechaFin Fecha de legalización fin (YYYY-MM-DD)
     * @param string|null $ot Número de Orden de Trabajo opcional para filtrar por una OT específica
     * @param int|null $cliente ID del cliente para filtrar resultados (estricto)
     * @param int|null $usuario ID del usuario para aplicar filtros de seguridad por sesión
     * @return array Lista de objetos con los datos del reporte
     */
    static public function index($fechaInicio, $fechaFin, $ot = null, $cliente = null, $usuario = null)
    {
        // Inicialización de parámetros básicos para la consulta (rango de fechas)
        $params = [
            ":inicio" => $fechaInicio,
            ":fin"    => $fechaFin
        ];

        // Definición de la cláusula WHERE base: Filtrado por fecha de legalización y estado = 2 (DUS Asociado)
        $where = "WHERE de.fechaleg BETWEEN :inicio AND :fin AND de.estado = 2";

        // Si se proporciona una OT específica, se ignora el rango de fechas y se filtra por el ID del instructivo
        if ($ot) {
            $where = "WHERE de.instructivo = :ot AND de.estado = 2";
            $params = [":ot" => $ot];
        }

        // 1. Filtro Estricto de Cliente: Utilizado principalmente cuando se accede desde el dashboard de un cliente específico
        if ($cliente) {
            $where .= " AND dc.cliente = :clienteFilter";
            $params[":clienteFilter"] = $cliente;
        }

        // 2. Filtro de Seguridad: Restringe los datos según la asociación del usuario con los clientes
        // Permite ver datos si el usuario tiene el cliente asociado, si es dueño de la OT, o si es un usuario administrador (sin restricciones en usuariosclientes)
        if ($usuario) {
            $where .= " AND (
                (dc.cliente IS NOT NULL AND dc.cliente IN (SELECT idcliente FROM usuariosclientes WHERE usuario = :usuarioSeg1))
                OR (dc.cliente IS NULL AND o.usuario = :usuarioSeg2)
                OR NOT EXISTS (SELECT 1 FROM usuariosclientes WHERE usuario = :usuarioSeg3)
            )";
            $params[":usuarioSeg1"] = $usuario;
            $params[":usuarioSeg2"] = $usuario;
            $params[":usuarioSeg3"] = $usuario;
        }

        // Consulta SQL Principal: Une múltiples tablas de la estructura DUS y Control Operativo
        $sql = "SELECT DISTINCT
                    dex.referencia AS ref_cliente,
                    dc.manifiesto AS manifiesto_real,
                    COALESCE(n.nombre, cc.motonave, 'N/A') AS nave,
                    CONCAT(de.aduanadespacho, '-', de.aduanadv) AS dus,
                    COALESCE(dcon.nombreconsignatario, cc.nombreconsignatario, 'N/A') AS recibidor,
                    de.fechaleg AS fec_legal,
                    de.instructivo AS ot,
                    COALESCE(dt.valorfobtotal, 0) AS total_fob,
                    COALESCE(mv.nombre, 'N/A') AS venta,
                    COALESCE(mon.nombre, 'N/A') AS tipo_cambio,
                    -- Cálculo de días restantes: 210 días es el tiempo máximo legal para presentar el IVV
                    (210 - DATEDIFF(CURDATE(), de.fechaleg)) AS dias_restantes,
                    cl.nombre as cliente_nombre,
                    p.nombre as puerto_nombre
                FROM 
                    dus_encabezado de
                    LEFT JOIN dus_exportador dex ON de.instructivo = dex.instructivo
                    LEFT JOIN dus_totales dt ON de.instructivo = dt.instructivo
                    LEFT JOIN dus_antecedentes_financieros df ON de.instructivo = df.instructivo
                    LEFT JOIN modalidadventa mv ON df.modalidadventa = mv.codigo
                    LEFT JOIN monedas mon ON df.codigomoneda51 = mon.codigo
                    LEFT JOIN declaracioncarga dc ON de.instructivo = dc.ot
                    LEFT JOIN clientes cl ON dc.cliente = cl.id
                    LEFT JOIN ot o ON de.instructivo = o.id
                    LEFT JOIN naves n ON o.nave = n.id
                    LEFT JOIN puertos p ON o.puertoembarque = p.id
                    LEFT JOIN controlembarque_cab cc ON dc.id = cc.declarado
                    LEFT JOIN dus_consignatario dcon ON de.instructivo = dcon.instructivo
                $where
                ORDER BY 
                    de.fechaleg DESC,
                    dex.referencia ASC";

        // Preparación y ejecución de la sentencia usando PDO para prevenir inyecciones SQL
        $stmt = Conexion::conectar()->prepare($sql);

        // Vinculación dinámica de parámetros acumulados
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }

        $stmt->execute();

        // Retorno de resultados como un array de objetos
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
}
