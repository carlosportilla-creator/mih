<?php

require_once "conexion.php";

/**
 * Modelo para el Reporte de Ratificación de Embarque (RAE)
 * 
 * Este modelo gestiona la información necesaria para confirmar los detalles
 * finales del embarque, incluyendo la nave, el puerto y la fecha efectiva de zarpe.
 */
class ModeloReporteRAE
{
    /**
     * Obtiene los datos del reporte RAE filtrados por OT y Cliente
     * 
     * @param string $ot Número de Orden de Trabajo (ID de la OT)
     * @param int $clienteId ID del cliente para filtrar sus operaciones
     * @return array Lista de objetos con los datos de ratificación de embarque
     */
    static public function getReporte($ot, $clienteId)
    {
        // Consulta SQL para obtener la información de ratificación
        // Se une la OT con sus detalles de puerto y manifiesto, integrando datos del control de embarque
        $sql = "SELECT 
                    dex.referencia,
                    MAX(o.id) AS viaje,
                    MAX(n.nombre) AS nave,
                    COALESCE(MAX(ddt.glosapuertoembarque51), MAX(pe.nombre), 'N/A') AS puerto_embarque,
                    MAX(ope.fechaedt) AS fecha_zarpe,
                    MAX(cc.id) AS id_control,
                    SUM(CASE WHEN dcont.sigla != '' AND dcont.sigla IS NOT NULL THEN 1 ELSE 0 END) AS total_contenedores,
                    MAX(cl.nombre) as cliente_nombre
                FROM dus d
                JOIN dus_exportador dex ON d.id = dex.instructivo
                JOIN clientes cl ON dex.rutexportador = cl.rut
                LEFT JOIN dus_destino_y_transporte ddt ON d.id = ddt.instructivo
                LEFT JOIN dus_contenedores dcont ON d.id = dcont.instructivo AND dcont.estado = 1
                LEFT JOIN controlembarque_cab cc ON TRIM(cc.contenedor) = TRIM(dcont.sigla) AND (cc.estado > 0 OR cc.estado IS NULL)
                LEFT JOIN ot o ON d.ot = o.id
                LEFT JOIN naves n ON o.nave = n.id
                LEFT JOIN ot_puertoembarque ope ON o.id = ope.ot AND ope.estado = 1
                LEFT JOIN puertos pe ON ope.puerto = pe.codigo
                WHERE d.ot = :ot AND cl.id = :clienteId
                GROUP BY dex.referencia
                ORDER BY dex.referencia ASC";

        // Preparación y ejecución mediante PDO
        $stmt = Conexion::conectar()->prepare($sql);
        $stmt->bindParam(":ot", $ot, PDO::PARAM_STR);
        $stmt->bindParam(":clienteId", $clienteId, PDO::PARAM_INT);
        $stmt->execute();

        // Retorno de resultados como un array de objetos
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
    /**
     * Obtiene los datos dinámicos requeridos para la Línea 0 del TXT
     */
    static public function getDatosCabeceraTXT($ot, $clienteId, $referencia)
    {
        $sql = "SELECT 
                    dex.referencia,
                    MAX(ope.puerto) AS puerto_origen_id,
                    COALESCE(MAX(ddt.glosapuertoembarque51), MAX(pe.nombre), 'N/A') AS puerto_origen_nombre,
                    COALESCE(MAX(ddt.glosapuertodesembarque51), MAX(pd.nombre), 'N/A') AS puerto_destino,
                    MAX(ope.fechaedt) AS fecha_etd,
                    MAX(opd.fechaeta) AS fecha_eta
                FROM dus d
                JOIN dus_exportador dex ON d.id = dex.instructivo
                JOIN clientes cl ON dex.rutexportador = cl.rut
                LEFT JOIN dus_destino_y_transporte ddt ON d.id = ddt.instructivo
                LEFT JOIN ot o ON d.ot = o.id
                LEFT JOIN ot_puertoembarque ope ON o.id = ope.ot AND ope.estado = 1
                LEFT JOIN puertos pe ON ope.puerto = pe.codigo
                LEFT JOIN ot_puertodestino opd ON o.id = opd.ot
                LEFT JOIN puertos pd ON opd.puerto = pd.codigo
                WHERE d.ot = :ot 
                AND cl.id = :clienteId 
                AND dex.referencia = :referencia
                GROUP BY dex.referencia
                LIMIT 1";

        $stmt = Conexion::conectar()->prepare($sql);
        $stmt->bindParam(":ot", $ot, PDO::PARAM_STR);
        $stmt->bindParam(":clienteId", $clienteId, PDO::PARAM_INT);
        $stmt->bindParam(":referencia", $referencia, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    /**
     * Obtiene los contenedores asociados a una referencia para la Línea 1
     */
    static public function getContenedoresTXT($ot, $clienteId, $referencia)
    {
        $sql = "SELECT DISTINCT
                    cc.contenedor,
                    cc.patente,
                    cc.sellocia AS sobrecubierta,
                    c_cons.codigo AS recibidor_homologado,
                    cc.especie,
                    cc.arancelvariedad,
                    cc.variedad,
                    cc.totalkn,
                    cc.vgm AS tara_vacio,
                    cc.foliosag AS etiquetas,
                    cc.cajas,
                    cc.pallets,
                    cc.fechaguia,
                    cc.horaguia,
                    cl.nombre AS cliente_nombre,
                    opd.fechaeta AS fecha_llegada,
                    opd.horaeta AS hora_llegada,
                    ope.fechaedt AS fecha_zarpe,
                    ope.horaedt AS hora_zarpe,
                    ope.puerto AS puerto_origen_id,
                    COALESCE(ddt.glosapuertoembarque51, p_orig.nombre, 'N/A') AS puerto_origen_nombre,
                    COALESCE(ddt.glosapuertodesembarque51, p_dest.nombre, 'N/A') AS puerto_destino
                FROM dus d
                JOIN dus_exportador dex ON d.id = dex.instructivo
                JOIN clientes cl ON dex.rutexportador = cl.rut
                LEFT JOIN dus_destino_y_transporte ddt ON d.id = ddt.instructivo
                JOIN dus_contenedores dcont ON d.id = dcont.instructivo AND dcont.estado = 1
                JOIN controlembarque_cab cc ON TRIM(cc.contenedor) = TRIM(dcont.sigla) 
                    AND (cc.estado > 0 OR cc.estado IS NULL) AND cc.contenedor != ''
                LEFT JOIN declaracioncarga dc ON cc.declarado = dc.id
                LEFT JOIN clientes_consignatarios c_cons ON cc.codigoconsignatario = c_cons.idconsignatario 
                    AND dc.cliente = c_cons.cliente AND c_cons.estado = 1
                LEFT JOIN ot o ON d.ot = o.id
                LEFT JOIN (
                    SELECT ot, fechaeta, horaeta, puerto FROM ot_puertodestino WHERE id IN (SELECT MAX(id) FROM ot_puertodestino GROUP BY ot)
                ) opd ON o.id = opd.ot
                LEFT JOIN puertos p_dest ON opd.puerto = p_dest.codigo
                LEFT JOIN (
                    SELECT ot, fechaedt, horaedt, puerto FROM ot_puertoembarque WHERE id IN (SELECT MAX(id) FROM ot_puertoembarque GROUP BY ot)
                ) ope ON o.id = ope.ot
                LEFT JOIN puertos p_orig ON ope.puerto = p_orig.codigo
                WHERE d.ot = :ot 
                AND cl.id = :clienteId 
                AND dex.referencia = :referencia
                ORDER BY cc.contenedor ASC";

        $stmt = Conexion::conectar()->prepare($sql);
        $stmt->bindParam(":ot", $ot, PDO::PARAM_STR);
        $stmt->bindParam(":clienteId", $clienteId, PDO::PARAM_INT);
        $stmt->bindParam(":referencia", $referencia, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
}
