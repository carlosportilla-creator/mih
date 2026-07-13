<?php

require_once "conexion.php";

/**
 * Modelo para el Reporte de Control Operativo de Carga (Versión Cliente)
 * 
 * Este modelo centraliza la lógica de consulta para el seguimiento operativo 
 * de las exportaciones, uniendo información de instructivos (DUS), 
 * declaraciones de carga y controles de embarque.
 */
class ModeloControlOperativoCliente
{
    /**
     * Obtiene los datos detallados del reporte filtrados por OT y Cliente
     * 
     * @param string $ot Número de Orden de Trabajo (ID de la OT)
     * @param int $clienteId ID único del cliente para filtrar sus operaciones
     * @return array Lista de objetos con la información operativa
     */
    static public function getReporte($ot, $clienteId)
    {
        $db = Conexion::conectar();

        // Estructura de la Consulta SQL:
        // Usamos SELECT DISTINCT y JOINS con subconsultas (MAX/GROUP BY) 
        // para garantizar que cada Instructivo/DUS aparezca una sola vez, 
        // evitando duplicados causados por múltiples registros en tablas relacionadas.
        $sql = "SELECT DISTINCT
                    d.ot AS ot,
                    -- Formateo del número DUS (aduana despacho - dígito verificador)
                    COALESCE(CONCAT(de.aduanadespacho, '-', de.aduanadv), 'S/I') AS dus,
                    -- Prioridad en la obtención de datos del consignatario y puerto
                    COALESCE(dcon.nombreconsignatario, cc.nombreconsignatario, 'N/A') AS consignatario,
                    COALESCE(ddt.glosapuertodesembarque51, pdest.nombre, cc.puertodestino, 'N/A') AS puerto_destino,
                    COALESCE(di.nombreespecie, 'N/A') AS especie,
                    COALESCE(dex.booking, 'N/A') AS booking,
                    COALESCE(ddt.emisordocumentotransporte, 'N/A') AS espacio,
                    COALESCE(dex.referencia, 'N/A') AS referencia,
                    -- Selección inteligente de Sigla/Contenedor según tipo de carga (FCL vs LCL/Camión)
                    CASE 
                        WHEN cc.tipocarga = '2' THEN cc.contenedor
                        WHEN cc.tipocarga = '1' THEN CAST(cc.patente AS CHAR)
                        ELSE COALESCE(cc.contenedor, CAST(cc.patente AS CHAR), 'N/A')
                    END AS sigla,
                    COALESCE(cc.fechaguia, 'N/A') AS fecha_despacho,
                    -- Espacios reservados para futuros hitos operativos
                    'N/A' AS fecha_ingreso_zona_primaria,
                    'N/A' AS fecha_disponible,
                    'N/A' AS matriz,
                    'N/A' AS late_arrival,
                    cl.nombre as cliente_nombre,
                    COALESCE(cc.motonave, n.nombre, 'N/A') AS nave,
                    COALESCE(p.nombre, cc.puertodeembarque, ddt.glosapuertoembarque51, 'N/A') AS puerto_embarque
                
                FROM dus_encabezado de
                INNER JOIN dus d ON de.instructivo = d.id
                LEFT JOIN ot o ON d.ot = o.id
                
                -- Vinculación con el Control de Embarque (Cabecera) 
                -- Vinculamos directamente por número de DUS para evitar duplicados por OT
                LEFT JOIN (
                    SELECT dus, 
                           MAX(id) as id,
                           GROUP_CONCAT(DISTINCT contenedor SEPARATOR ', ') as contenedor,
                           MAX(patente) as patente,
                           MAX(fechaguia) as fechaguia,
                           MAX(tipocarga) as tipocarga,
                           MAX(nombreconsignatario) as nombreconsignatario,
                           MAX(puertodestino) as puertodestino,
                           MAX(motonave) as motonave,
                           MAX(puertodeembarque) as puertodeembarque,
                           MAX(declarado) as declarado
                    FROM controlembarque_cab 
                    WHERE estado = 1
                    GROUP BY dus
                ) cc ON CONCAT(TRIM(de.aduanadespacho), '-', TRIM(de.aduanadv)) = TRIM(cc.dus)

                -- Obtenemos la declaración de carga (priorizando la vinculada al control de embarque)
                LEFT JOIN declaracioncarga dc ON (
                    (cc.declarado IS NOT NULL AND dc.id = cc.declarado)
                    OR (cc.declarado IS NULL AND dc.ot = d.ot)
                )
                LEFT JOIN clientes cl ON dc.cliente = cl.id
                
                -- OPTIMIZACIÓN: Subconsultas para obtener el primer/máximo registro 
                -- y evitar la explosión de filas en el JOIN (1:N)
                LEFT JOIN (SELECT instructivo, MAX(booking) as booking, MAX(referencia) as referencia FROM dus_exportador GROUP BY instructivo) dex ON de.instructivo = dex.instructivo
                LEFT JOIN (SELECT instructivo, MAX(nombreconsignatario) as nombreconsignatario FROM dus_consignatario GROUP BY instructivo) dcon ON de.instructivo = dcon.instructivo
                LEFT JOIN (SELECT instructivo, MAX(nombreespecie) as nombreespecie FROM dus_items GROUP BY instructivo) di ON de.instructivo = di.instructivo
                LEFT JOIN (SELECT instructivo, MAX(glosapuertodesembarque51) as glosapuertodesembarque51, MAX(glosapuertoembarque51) as glosapuertoembarque51, MAX(emisordocumentotransporte) as emisordocumentotransporte FROM dus_destino_y_transporte GROUP BY instructivo) ddt ON de.instructivo = ddt.instructivo
                
                -- Nombres de entidades maestras
                LEFT JOIN naves n ON o.nave = n.id
                LEFT JOIN puertos p ON o.puertoembarque = p.id
                LEFT JOIN puertos pdest ON o.puertodestino = pdest.id
                
                -- Filtros: OT específica, Cliente autorizado y estado = 2 (DUS Asociado)
                WHERE d.ot = :ot
                AND dc.cliente = :clienteId
                AND de.estado = 2";

        $stmt = $db->prepare($sql);
        $stmt->bindParam(":ot", $ot, PDO::PARAM_STR);
        $stmt->bindParam(":clienteId", $clienteId, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
}
