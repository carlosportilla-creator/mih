<?php
require_once "conexion.php";

class SoftlandModelo
{
    static public function obtExportPorRango($fechaInicio, $fechaFin)
    {
        $stmt = Conexion::conectar()->prepare("SELECT a.*, b.tipocarga as tipofinal, d.nombre as broker, e.nombreexportador, f.nombrenave, f.rutanumerodenave, h.fechaedt, e.booking, 
                                                e.referencia, c.numerointernodedespacho as despacho, i.factura, i.dolar, h.puerto, k.nombre as nombrepuerto,
                                                cl.rut as rutcliente, cl.giro as girocliente, cl.direccion as direccioncliente, co.nombre as comunacliente, co.nombre as ciudadcliente,
                                                j.tarifa, j.cajas
                                                FROM controlembarque_cab a, declaracioncarga b, dus_encabezado c, broker d, dus_exportador e, dus_documentos_de_transporte f, dus g, 
                                                ot_puertoembarque h, liquidado i, liquidado_detalle j, puertos k, clientes cl, comunas co
                                               WHERE h.fechaedt BETWEEN :inicio AND :fin
                                                AND i.id = j.liquidado
                                                AND j.item = a.id
                                                AND a.estado = 2
                                                AND b.id = a.declarado
                                                AND b.ot = i.ot
                                                AND b.cliente = cl.id
                                                AND cl.comuna = co.id
                                                AND SUBSTRING_INDEX(a.dus, '-', 1) = c.aduanadespacho 
                                                AND c.broker = d.id
                                                AND c.instructivo = e.instructivo
                                                AND c.instructivo = f.instructivo
                                                AND f.estado = 1
                                                AND f.secuencia = 1
                                                AND c.instructivo = g.id
                                                AND g.ot = h.ot
                                                AND h.estado = 1
                                                AND k.codigo = h.puerto");
        error_log("SoftlandModelo: Querying range $fechaInicio to $fechaFin");
        $stmt->bindParam(":inicio", $fechaInicio, PDO::PARAM_STR);
        $stmt->bindParam(":fin", $fechaFin, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_CLASS);
    }

    static public function obtExportPorIds($ids)
    {
        if (empty($ids)) return [];
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        error_log("SoftlandModelo: Executing obtExportPorIds with " . count($ids) . " IDs.");
        $stmt = Conexion::conectar()->prepare("SELECT a.*, b.tipocarga as tipofinal, d.nombre as broker, e.nombreexportador, f.nombrenave, f.rutanumerodenave, h.fechaedt, e.booking, 
                                               e.referencia, c.numerointernodedespacho as despacho, i.factura, i.dolar, h.puerto, k.nombre as nombrepuerto,
                                               cl.rut as rutcliente, cl.giro as girocliente, cl.direccion as direccioncliente, co.nombre as comunacliente, co.nombre as ciudadcliente,
                                               j.tarifa, j.cajas
                                               FROM controlembarque_cab a, declaracioncarga b, dus_encabezado c, broker d, dus_exportador e, dus_documentos_de_transporte f, dus g, 
                                               ot_puertoembarque h, liquidado i, liquidado_detalle j, puertos k, clientes cl, comunas co
                                              WHERE i.id IN ($placeholders)
                                               AND i.id = j.liquidado
                                               AND j.item = a.id
                                               AND a.estado = 2
                                               AND b.id = a.declarado
                                               AND b.ot = i.ot
                                               AND b.cliente = cl.id
                                               AND cl.comuna = co.id
                                               AND SUBSTRING_INDEX(a.dus, '-', 1) = c.aduanadespacho 
                                               AND c.broker = d.id
                                               AND c.instructivo = e.instructivo
                                               AND c.instructivo = f.instructivo
                                               AND f.estado = 1
                                               AND f.secuencia = 1
                                               AND c.instructivo = g.id
                                               AND g.ot = h.ot
                                               AND h.estado = 1
                                               AND k.codigo = h.puerto");
        $stmt->execute($ids);
        $results = $stmt->fetchAll(PDO::FETCH_CLASS);
        error_log("SoftlandModelo: obtExportPorIds query complete. Found " . count($results) . " matching records.");
        return $results;
    }
}
