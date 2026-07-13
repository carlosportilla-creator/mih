<?php
require_once "conexion.php";
require_once __DIR__ . "/../app/Services/PrefixDictionary.php";
use App\Services\PrefixDictionary;

class ModeloReportesContables
{

    /**
     * Extrae el reporte contable estructurado de Solicitudes de Pago (SP).
     * Fusiona cruces con clientes, brokers, proveedores, cuentas y categorización.
     * Incorpora tanto las SP de Exportación como las de Importación.
     * 
     * @return array Matriz asociativa con las columnas de contabilidad.
     */
    static public function obtenerSPContabilidad()
    {
        $pdo = Conexion::conectar();

        $sql = "
            SELECT * FROM (
                -- ==========================================
                -- BLOQUE A: SOLICITUDES DE PAGO (EXPORTACIÓN / GENERAL)
                -- ==========================================
                SELECT 
                    sp.id AS `ID_NUM_SP`,
                    CAST(CASE 
                        WHEN ot.tipo = 1 THEN '" . PrefixDictionary::get('pago_impo') . "' 
                        WHEN ot.tipo = 2 THEN '" . PrefixDictionary::get('pago_expo') . "'
                        ELSE ''
                    END AS CHAR) AS `Prefijo_SP`,
                    
                    UPPER(CAST(sp.ot AS CHAR)) AS `ID_OT`,
                    CAST(DATE_FORMAT(sp.fechacreacion, '%d-%m-%Y') AS CHAR) AS `Fecha_Corta`,
                    sp.fechacreacion AS `raw_fecha_creacion`,
                    
                    CAST(CASE 
                        WHEN ot.tipo = 1 THEN 'IMPORTACION' 
                        WHEN ot.tipo = 2 THEN 'EXPORTACION'
                        ELSE 'S/I'
                    END AS CHAR) AS `Tipo_Viaje`,
                    
                    CAST(CASE 
                        WHEN sp.estado = 4 THEN 'PAGADO' 
                        ELSE 'PENDIENTE' 
                    END AS CHAR) AS `Estado_Pago`,
                    
                    CAST(CASE 
                        WHEN sp.estado = 4 AND sp.notadecobro > 0 THEN 'CONTABILIZADO'
                        WHEN sp.notadecobro > 0 THEN 'LIQUIDADO'
                        WHEN sp.estado = 4 THEN 'CERRADO'
                        ELSE 'PENDIENTE'
                    END AS CHAR) AS `Estado_SP`,

                    UPPER(CAST(sp.cliente AS CHAR)) AS `Razon_Social_Cliente`,
                    UPPER(CAST(sp.rut_cliente AS CHAR)) AS `RUT_Cliente`,
                    
                    UPPER(CAST(CASE 
                        WHEN dus.broker IS NOT NULL AND dus.broker != '' AND dus.broker != '0' THEN IFNULL(NULLIF(tbl_broker.nombre, ''), 'BROKER DESCONOCIDO')
                        ELSE 'DIRECTO'
                    END AS CHAR)) AS `Identificacion_Cliente`,
                    
                    UPPER(CAST(CASE 
                            WHEN tbl_broker.nombre IS NULL OR tbl_broker.nombre = 'MIH' THEN sp.cliente
                            WHEN broker_cli.razon IS NOT NULL THEN broker_cli.razon
                            ELSE tbl_broker.nombre
                        END AS CHAR)) AS `Razon_Social_Pagador`,
                    
                    UPPER(CAST(CASE 
                            WHEN tbl_broker.nombre IS NULL OR tbl_broker.nombre = 'MIH' THEN sp.rut_cliente
                            WHEN broker_cli.rut IS NOT NULL THEN broker_cli.rut
                            ELSE 'S/R'
                        END AS CHAR)) AS `RUT_Pagador`,

                    UPPER(CAST(prov.nombre AS CHAR)) AS `Proveedor_Nombre_Largo`,
                    UPPER(CAST(sp.rut AS CHAR)) AS `Proveedor_RUT`,
                    LOWER(CAST(sp.correo AS CHAR)) AS `Email_Proveedor`,
                    
                    UPPER(CAST(COALESCE(cta.numero, (SELECT numero FROM proveedores_cuentas WHERE proveedor = sp.proveedor AND estado = 1 LIMIT 1), 'S/I') AS CHAR)) AS `Cuenta_Corriente`,
                    
                    UPPER(CAST(IFNULL(serv_item.item, 'S/I') AS CHAR)) AS `Servicio_Estandarizado`,
                    
                    CAST('TBD - PENDIENTE' AS CHAR) AS `Num_Doc_Compra`,
                    CAST('TBD - PENDIENTE' AS CHAR) AS `Tipo_Doc_Compra`,

                    1 AS `Cantidad_SP`,
                    sp.monto AS `Monto_Total_SP`,
                    
                    CAST(CASE
                        WHEN sp.servicio = 1 THEN 'COSTO'
                        WHEN sp.servicio = 2 THEN 'GASTO'
                        WHEN sp.servicio = 3 THEN 'RECUPERO NC'
                        ELSE 'S/I'
                    END AS CHAR) AS `Categorizacion`,

                    IFNULL(sp.notadecobro, 0) AS `Num_NC_Folio`,
                    CAST(CASE 
                        WHEN ot.tipo = 1 THEN '" . PrefixDictionary::get('nota_cobro_impo') . "' 
                        WHEN ot.tipo = 2 THEN '" . PrefixDictionary::get('nota_cobro_expo') . "'
                        ELSE ''
                    END AS CHAR) AS `Prefijo_NC`,

                    CASE WHEN sp.notadecobro > 0 THEN 1 ELSE 0 END AS `Cantidad_NC_por_Linea`,
                    CASE WHEN sp.notadecobro > 0 THEN sp.monto ELSE 0 END AS `Monto_NC_por_Linea`,
                    CAST(DATE_FORMAT(sp.fechapagado, '%d-%m-%Y') AS CHAR) AS `Fecha_Pago_Finanzas`,

                    UPPER(CAST(usr.nombre AS CHAR)) AS `Usuario`,
                    UPPER(CAST(sp.obs AS CHAR)) AS `Nota_Individual`

                FROM solicitudesdepago sp
                LEFT JOIN ot ot ON sp.ot = ot.id
                LEFT JOIN dus_encabezado dus ON sp.instructivo = dus.instructivo
                LEFT JOIN broker tbl_broker ON dus.broker = tbl_broker.id
                LEFT JOIN clientes broker_cli ON tbl_broker.titular = broker_cli.id
                LEFT JOIN proveedores prov ON sp.proveedor = prov.id
                LEFT JOIN proveedores_cuentas cta ON sp.cuenta = cta.id
                LEFT JOIN servicios_items serv_item ON sp.tiposervicio = serv_item.id
                LEFT JOIN usuarios usr ON sp.usuario = usr.id

                UNION ALL

                -- ==========================================
                -- BLOQUE B: SOLICITUDES DE PAGO (IMPORTACIÓN)
                -- ==========================================
                SELECT 
                    sp.id AS `ID_NUM_SP`,
                    CAST('" . PrefixDictionary::get('pago_impo') . "' AS CHAR) AS `Prefijo_SP`,
                    
                    UPPER(CAST(e.codigo_expediente AS CHAR)) AS `ID_OT`,
                    CAST(DATE_FORMAT(sp.fecha_creacion, '%d-%m-%Y') AS CHAR) AS `Fecha_Corta`,
                    sp.fecha_creacion AS `raw_fecha_creacion`,
                    
                    CAST('IMPORTACION' AS CHAR) AS `Tipo_Viaje`,
                    
                    CAST(CASE 
                        WHEN sp.estado = 4 THEN 'PAGADO' 
                        ELSE 'PENDIENTE' 
                    END AS CHAR) AS `Estado_Pago`,
                    
                    CAST(CASE 
                        WHEN sp.estado = 4 THEN 'CERRADO'
                        ELSE 'PENDIENTE'
                    END AS CHAR) AS `Estado_SP`,

                    UPPER(CAST(c.nombre AS CHAR)) AS `Razon_Social_Cliente`,
                    UPPER(CAST(c.rut AS CHAR)) AS `RUT_Cliente`,
                    
                    CAST('DIRECTO' AS CHAR) AS `Identificacion_Cliente`,
                    
                    UPPER(CAST(c.nombre AS CHAR)) AS `Razon_Social_Pagador`,
                    UPPER(CAST(c.rut AS CHAR)) AS `RUT_Pagador`,

                    UPPER(CAST(prov.nombre AS CHAR)) AS `Proveedor_Nombre_Largo`,
                    UPPER(CAST(prov.rut AS CHAR)) AS `Proveedor_RUT`,
                    LOWER(CAST(prov.email AS CHAR)) AS `Email_Proveedor`,
                    
                    UPPER(CAST(COALESCE(cta.numero, 'S/I') AS CHAR)) AS `Cuenta_Corriente`,
                    
                    UPPER(CAST(IFNULL(ts.nombre, 'S/I') AS CHAR)) AS `Servicio_Estandarizado`,
                    
                    CAST('TBD - PENDIENTE' AS CHAR) AS `Num_Doc_Compra`,
                    CAST('TBD - PENDIENTE' AS CHAR) AS `Tipo_Doc_Compra`,

                    1 AS `Cantidad_SP`,
                    sp.monto AS `Monto_Total_SP`,
                    
                    CAST('S/I' AS CHAR) AS `Categorizacion`,

                    IFNULL(sp.notadecobro, 0) AS `Num_NC_Folio`,
                    CAST('" . PrefixDictionary::get('nota_cobro_impo') . "' AS CHAR) AS `Prefijo_NC`,

                    CASE WHEN sp.notadecobro > 0 THEN 1 ELSE 0 END AS `Cantidad_NC_por_Linea`,
                    CASE WHEN sp.notadecobro > 0 THEN sp.monto ELSE 0 END AS `Monto_NC_por_Linea`,
                    CAST(DATE_FORMAT(sp.fecha_pagado, '%d-%m-%Y') AS CHAR) AS `Fecha_Pago_Finanzas`,

                    UPPER(CAST(usr.nombre AS CHAR)) AS `Usuario`,
                    UPPER(CAST(sp.observaciones AS CHAR)) AS `Nota_Individual`

                FROM impo_solicitud_pago sp
                LEFT JOIN impo_expediente e ON sp.impo_expediente_id = e.id
                LEFT JOIN clientes c ON e.rut_importador = c.rut OR e.rut_importador = c.id
                LEFT JOIN proveedores prov ON sp.proveedor_id = prov.id
                LEFT JOIN proveedores_cuentas cta ON sp.cuenta_id = cta.id
                LEFT JOIN tiposolicitudpago ts ON sp.servicio_id = ts.id
                LEFT JOIN usuarios usr ON sp.usuario_creacion = usr.id
            ) AS tabla_consolidada
            ORDER BY `raw_fecha_creacion` DESC, `ID_NUM_SP` DESC
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $stmt->closeCursor();
        $stmt = null;

        return $resultados;
    }
}
