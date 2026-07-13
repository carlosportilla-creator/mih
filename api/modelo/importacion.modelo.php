<?php
require_once "conexion.php";

/**
 * Modelo Importacion
 * 
 * Gestiona el Expediente Maestro de Importación mediante transacciones
 * para garantizar la integridad de los dominios normalizados (impo_*).
 */
class ModeloImportacion
{
    /**
     * Crea un expediente maestro de importación y todos sus dominios hijos
     * utilizando una transacción atómica.
     *
     * @param string $tabla No se usa directamente debido a múltiples tablas, se mantiene por compatibilidad de firma.
     * @param array $datos Arreglo multidimensional con los datos de cada dominio.
     * @return array|bool Retorna array con el status o error.
     */
    static public function create($tabla, $datos)
    {
        $db = Conexion::conectar();

        try {
            // Iniciar transacción atómica
            $db->beginTransaction();

            // ============================================
            // 0. GENERAR CODIGO DE EXPEDIENTE TEMPORAL
            // ============================================
            // El código real se actualizará tras obtener el ID autoincremental
            $datos["codigo_expediente"] = "TEMP-" . uniqid();

            // ============================================
            // 1. DOMINIO: CABECERA (impo_expediente)
            // ============================================
            $stmtExp = $db->prepare("INSERT INTO impo_expediente(
                codigo_expediente, rut_importador, eta_fecha, semana_planificacion, 
                estado_operativo, fecha_retiro, proforma_id, tema_regulatorio_id, usuario_creacion
            ) VALUES (
                :codigo_expediente, :rut_importador, :eta_fecha, :semana_planificacion, 
                :estado_operativo, :fecha_retiro, :proforma_id, :tema_regulatorio_id, :usuario_creacion
            )");

            $stmtExp->bindParam(":codigo_expediente", $datos["codigo_expediente"], PDO::PARAM_STR);
            $stmtExp->bindParam(":rut_importador", $datos["rut_importador"], PDO::PARAM_STR);
            $stmtExp->bindParam(":eta_fecha", $datos["eta_fecha"], PDO::PARAM_STR);
            $stmtExp->bindParam(":semana_planificacion", $datos["semana_planificacion"], PDO::PARAM_INT);
            $stmtExp->bindParam(":estado_operativo", $datos["estado_operativo"], PDO::PARAM_STR);
            $stmtExp->bindParam(":fecha_retiro", $datos["fecha_retiro"], PDO::PARAM_STR);
            
            $proforma = isset($datos["proforma_id"]) ? $datos["proforma_id"] : null;
            $temaReg = isset($datos["tema_regulatorio_id"]) ? $datos["tema_regulatorio_id"] : null;
            $stmtExp->bindParam(":proforma_id", $proforma, PDO::PARAM_INT);
            $stmtExp->bindParam(":tema_regulatorio_id", $temaReg, PDO::PARAM_INT);
            
            $stmtExp->bindParam(":usuario_creacion", $datos["usuario_creacion"], PDO::PARAM_INT);

            $stmtExp->execute();
            $idExpediente = $db->lastInsertId();
            $stmtExp->closeCursor();
            $stmtExp = null;

            // Actualizar el código de expediente final (Prefijo + ID)
            $codigoFinal = \App\Services\PrefixDictionary::EXPEDIENTE_IMPORTACION . $idExpediente;
            $stmtUpdCod = $db->prepare("UPDATE impo_expediente SET codigo_expediente = :cod WHERE id = :id");
            $stmtUpdCod->bindParam(":cod", $codigoFinal, PDO::PARAM_STR);
            $stmtUpdCod->bindParam(":id", $idExpediente, PDO::PARAM_INT);
            $stmtUpdCod->execute();
            $stmtUpdCod->closeCursor();
            $stmtUpdCod = null;

            // ============================================
            // 2. DOMINIO: ADUANA (impo_aduana)
            // ============================================
            $stmtAdu = $db->prepare("INSERT INTO impo_aduana(
                id_expediente, agente_aduana_id, numero_di, fecha_aceptacion_din, 
                numero_dapi, estado_documental
            ) VALUES (
                :id_expediente, :agente_aduana_id, :numero_di, :fecha_aceptacion_din, 
                :numero_dapi, :estado_documental
            )");

            $stmtAdu->bindParam(":id_expediente", $idExpediente, PDO::PARAM_INT);
            $stmtAdu->bindParam(":agente_aduana_id", $datos["agente_aduana_id"], PDO::PARAM_INT);
            $stmtAdu->bindParam(":numero_di", $datos["numero_di"], PDO::PARAM_STR);
            $stmtAdu->bindParam(":fecha_aceptacion_din", $datos["fecha_aceptacion_din"], PDO::PARAM_STR);
            $stmtAdu->bindParam(":numero_dapi", $datos["numero_dapi"], PDO::PARAM_STR);
            $stmtAdu->bindParam(":estado_documental", $datos["estado_documental"], PDO::PARAM_STR);

            $stmtAdu->execute();
            $stmtAdu->closeCursor();
            $stmtAdu = null;

            // ============================================
            // 3. DOMINIO: COMERCIAL (impo_comercial)
            // ============================================
            $stmtCom = $db->prepare("INSERT INTO impo_comercial(
                id_expediente, consignante, numero_invoice, intercom_id, 
                moneda_id, valor_fob, valor_total
            ) VALUES (
                :id_expediente, :consignante, :numero_invoice, :intercom_id, 
                :moneda_id, :valor_fob, :valor_total
            )");

            $stmtCom->bindParam(":id_expediente", $idExpediente, PDO::PARAM_INT);
            $stmtCom->bindParam(":consignante", $datos["consignante"], PDO::PARAM_STR);
            $stmtCom->bindParam(":numero_invoice", $datos["numero_invoice"], PDO::PARAM_STR);
            $stmtCom->bindParam(":intercom_id", $datos["intercom_id"], PDO::PARAM_INT);
            $stmtCom->bindParam(":moneda_id", $datos["moneda_id"], PDO::PARAM_INT);
            
            $valorFob = isset($datos["valor_fob"]) ? $datos["valor_fob"] : null;
            $stmtCom->bindParam(":valor_fob", $valorFob, PDO::PARAM_STR);
            
            $stmtCom->bindParam(":valor_total", $datos["valor_total"], PDO::PARAM_STR);

            $stmtCom->execute();
            $stmtCom->closeCursor();
            $stmtCom = null;

            // ============================================
            // 4. DOMINIO: LOGISTICA (impo_logistica)
            // ============================================
            $stmtLog = $db->prepare("INSERT INTO impo_logistica(
                id_expediente, tipo_documento_transporte, numero_documento_transporte, 
                nave_id, puerto_origen_id, puerto_destino_id, tipo_carga_id, 
                cantidad_bultos, peso_bruto
            ) VALUES (
                :id_expediente, :tipo_documento_transporte, :numero_documento_transporte, 
                :nave_id, :puerto_origen_id, :puerto_destino_id, :tipo_carga_id, 
                :cantidad_bultos, :peso_bruto
            )");

            $stmtLog->bindParam(":id_expediente", $idExpediente, PDO::PARAM_INT);
            $stmtLog->bindParam(":tipo_documento_transporte", $datos["tipo_documento_transporte"], PDO::PARAM_STR);
            $stmtLog->bindParam(":numero_documento_transporte", $datos["numero_documento_transporte"], PDO::PARAM_STR);
            $stmtLog->bindParam(":nave_id", $datos["nave_id"], PDO::PARAM_STR);
            $stmtLog->bindParam(":puerto_origen_id", $datos["puerto_origen_id"], PDO::PARAM_INT);
            $stmtLog->bindParam(":puerto_destino_id", $datos["puerto_destino_id"], PDO::PARAM_INT);
            $stmtLog->bindParam(":tipo_carga_id", $datos["tipo_carga_id"], PDO::PARAM_INT);
            $stmtLog->bindParam(":cantidad_bultos", $datos["cantidad_bultos"], PDO::PARAM_INT);
            $stmtLog->bindParam(":peso_bruto", $datos["peso_bruto"], PDO::PARAM_STR);

            $stmtLog->execute();
            $stmtLog->closeCursor();
            $stmtLog = null;

            // ============================================
            // 5. DOMINIO: FINANCIERO (impo_financiero)
            // ============================================
            $stmtFin = $db->prepare("INSERT INTO impo_financiero(
                id_expediente, valor_cif, tributos_iva, tributos_derechos, 
                estado_pago, fecha_pago
            ) VALUES (
                :id_expediente, :valor_cif, :tributos_iva, :tributos_derechos, 
                :estado_pago, :fecha_pago
            )");

            $stmtFin->bindParam(":id_expediente", $idExpediente, PDO::PARAM_INT);
            $stmtFin->bindParam(":valor_cif", $datos["valor_cif"], PDO::PARAM_STR);
            $stmtFin->bindParam(":tributos_iva", $datos["tributos_iva"], PDO::PARAM_STR);
            $stmtFin->bindParam(":tributos_derechos", $datos["tributos_derechos"], PDO::PARAM_STR);
            $stmtFin->bindParam(":estado_pago", $datos["estado_pago"], PDO::PARAM_STR);
            $stmtFin->bindParam(":fecha_pago", $datos["fecha_pago"], PDO::PARAM_STR);

            $stmtFin->execute();
            $stmtFin->closeCursor();
            $stmtFin = null;

            // ============================================
            // 6. DOMINIO: REGULATORIO (impo_cda múltiple)
            // ============================================
            if (isset($datos["cdas"]) && is_array($datos["cdas"]) && count($datos["cdas"]) > 0) {
                $stmtReg = $db->prepare("INSERT INTO impo_cda(
                    id_expediente, tipo_cda, numero_cda, estado_cda, observaciones
                ) VALUES (
                    :id_expediente, :tipo_cda, :numero_cda, :estado_cda, :observaciones
                )");

                foreach ($datos["cdas"] as $cda) {
                    $stmtReg->bindParam(":id_expediente", $idExpediente, PDO::PARAM_INT);
                    $stmtReg->bindParam(":tipo_cda", $cda["tipo_cda"], PDO::PARAM_STR);
                    $stmtReg->bindParam(":numero_cda", $cda["numero_cda"], PDO::PARAM_STR);
                    $stmtReg->bindParam(":estado_cda", $cda["estado_cda"], PDO::PARAM_STR);
                    $stmtReg->bindParam(":observaciones", $cda["observaciones"], PDO::PARAM_STR);
                    $stmtReg->execute();
                }
                $stmtReg->closeCursor();
                $stmtReg = null;
            }

            // ============================================
            // 7. DOMINIO: SEGURO (impo_seguro)
            // ============================================
            $stmtSeg = $db->prepare("INSERT INTO impo_seguro(
                id_expediente, tiene_poliza, valor_poliza, numero_poliza, detalle_poliza
            ) VALUES (
                :id_expediente, :tiene_poliza, :valor_poliza, :numero_poliza, :detalle_poliza
            )");

            $stmtSeg->bindParam(":id_expediente", $idExpediente, PDO::PARAM_INT);
            $stmtSeg->bindParam(":tiene_poliza", $datos["tiene_poliza"], PDO::PARAM_INT);
            $stmtSeg->bindParam(":valor_poliza", $datos["valor_poliza"], PDO::PARAM_STR);
            $stmtSeg->bindParam(":numero_poliza", $datos["numero_poliza"], PDO::PARAM_STR);
            $stmtSeg->bindParam(":detalle_poliza", $datos["detalle_poliza"], PDO::PARAM_STR);

            $stmtSeg->execute();
            $stmtSeg->closeCursor();
            $stmtSeg = null;

            // Confirmar transacción si todo salió bien
            $db->commit();

            // Retornar objeto con id tal como lo espera el controlador general
            $obj = new stdClass();
            $obj->id = $idExpediente;
            return array($obj);
        } catch (Exception $e) {
            // Deshacer todos los inserts si falla cualquiera
            $db->rollBack();
            return array(
                "status" => 500,
                "detalle" => "Error de transacción: " . $e->getMessage()
            );
        }
    }

    /**
     * Obtener listado de expedientes (Vista General)
     *
     * @param string $tabla
     * @return array
     */
    static public function index($tabla = "impo_expediente")
    {
        $db = Conexion::conectar();
        $stmt = $db->prepare("
            SELECT e.*, c.nombre AS importador, l.numero_documento_transporte, a.numero_di, f.estado_pago 
            FROM impo_expediente e
            LEFT JOIN impo_proformas p ON e.proforma_id = p.id
            LEFT JOIN clientes c ON p.cliente_id = c.id
            LEFT JOIN impo_logistica l ON e.id = l.id_expediente
            LEFT JOIN impo_aduana a ON e.id = a.id_expediente
            LEFT JOIN impo_financiero f ON e.id = f.id_expediente
            ORDER BY e.id DESC
        ");
        $stmt->execute();
        $resultados = $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
        return $resultados;
    }

    /**
     * Obtener el detalle completo de un expediente
     */
    static public function show($tabla, $id)
    {
        $db = Conexion::conectar();
        $stmt = $db->prepare("
            SELECT e.*, 
                   c.nombre AS importador, 
                   a.numero_di, a.agente_aduana_id, a.fecha_aceptacion_din, a.numero_dapi, a.estado_documental,
                   co.numero_invoice, co.valor_fob, co.valor_total, co.moneda_id, co.consignante, co.intercom_id,
                   l.tipo_documento_transporte, l.numero_documento_transporte, l.nave_id, l.tipo_carga_id, l.puerto_origen_id, l.puerto_destino_id, l.cantidad_bultos, l.peso_bruto,
                   f.valor_cif, f.tributos_iva, f.tributos_derechos, f.estado_pago, f.fecha_pago,
                   s.tiene_poliza, s.valor_poliza, s.numero_poliza, s.detalle_poliza
            FROM impo_expediente e
            LEFT JOIN impo_proformas p ON e.proforma_id = p.id
            LEFT JOIN clientes c ON p.cliente_id = c.id
            LEFT JOIN impo_aduana a ON e.id = a.id_expediente
            LEFT JOIN impo_comercial co ON e.id = co.id_expediente
            LEFT JOIN impo_logistica l ON e.id = l.id_expediente
            LEFT JOIN impo_financiero f ON e.id = f.id_expediente
            LEFT JOIN impo_seguro s ON e.id = s.id_expediente
            WHERE e.id = :id
        ");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        $stmt->closeCursor();

        // Si se encontró el expediente, buscar sus CDAs
        if ($resultado) {
            $stmtCda = $db->prepare("SELECT * FROM impo_cda WHERE id_expediente = :id");
            $stmtCda->bindParam(":id", $id, PDO::PARAM_INT);
            $stmtCda->execute();
            $resultado["cdas"] = $stmtCda->fetchAll(PDO::FETCH_ASSOC);
            $stmtCda->closeCursor();
            $stmtCda = null;
        }
        
        $stmt = null;
        return $resultado;
    }

    /**
     * Actualiza el expediente y todos sus dominios
     */
    static public function update($tabla, $datos)
    {
        $db = Conexion::conectar();
        try {
            $db->beginTransaction();
            $idExpediente = $datos["id"];

            // 1. Cabecera
            $stmtExp = $db->prepare("UPDATE impo_expediente SET 
                rut_importador = :rut_importador,
                eta_fecha = :eta_fecha,
                semana_planificacion = :semana_planificacion,
                proforma_id = :proforma_id,
                tema_regulatorio_id = :tema_regulatorio_id
                WHERE id = :id");
            $stmtExp->bindParam(":rut_importador", $datos["rut_importador"], PDO::PARAM_STR);
            $stmtExp->bindParam(":eta_fecha", $datos["eta_fecha"], PDO::PARAM_STR);
            $stmtExp->bindParam(":semana_planificacion", $datos["semana_planificacion"], PDO::PARAM_INT);
            
            $proforma = isset($datos["proforma_id"]) ? $datos["proforma_id"] : null;
            $temaReg = isset($datos["tema_regulatorio_id"]) ? $datos["tema_regulatorio_id"] : null;
            $stmtExp->bindParam(":proforma_id", $proforma, PDO::PARAM_INT);
            $stmtExp->bindParam(":tema_regulatorio_id", $temaReg, PDO::PARAM_INT);
            
            $stmtExp->bindParam(":id", $idExpediente, PDO::PARAM_INT);
            $stmtExp->execute();
            $stmtExp->closeCursor();

            // 2. Aduana
            $stmtAdu = $db->prepare("UPDATE impo_aduana SET 
                agente_aduana_id = :agente_aduana_id,
                numero_di = :numero_di,
                fecha_aceptacion_din = :fecha_aceptacion_din
                WHERE id_expediente = :id");
            $stmtAdu->bindParam(":agente_aduana_id", $datos["agente_aduana_id"], PDO::PARAM_INT);
            $stmtAdu->bindParam(":numero_di", $datos["numero_di"], PDO::PARAM_STR);
            $stmtAdu->bindParam(":fecha_aceptacion_din", $datos["fecha_aceptacion_din"], PDO::PARAM_STR);
            $stmtAdu->bindParam(":id", $idExpediente, PDO::PARAM_INT);
            $stmtAdu->execute();
            $stmtAdu->closeCursor();

            // 3. Comercial
            $stmtCom = $db->prepare("UPDATE impo_comercial SET 
                consignante = :consignante,
                numero_invoice = :numero_invoice,
                intercom_id = :intercom_id,
                moneda_id = :moneda_id,
                valor_fob = :valor_fob,
                valor_total = :valor_total
                WHERE id_expediente = :id");
            $stmtCom->bindParam(":consignante", $datos["consignante"], PDO::PARAM_STR);
            $stmtCom->bindParam(":numero_invoice", $datos["numero_invoice"], PDO::PARAM_STR);
            $stmtCom->bindParam(":intercom_id", $datos["intercom_id"], PDO::PARAM_INT);
            $stmtCom->bindParam(":moneda_id", $datos["moneda_id"], PDO::PARAM_INT);
            
            $valorFob = isset($datos["valor_fob"]) ? $datos["valor_fob"] : null;
            $stmtCom->bindParam(":valor_fob", $valorFob, PDO::PARAM_STR);
            
            $stmtCom->bindParam(":valor_total", $datos["valor_total"], PDO::PARAM_STR);
            $stmtCom->bindParam(":id", $idExpediente, PDO::PARAM_INT);
            $stmtCom->execute();
            $stmtCom->closeCursor();

            // 4. Logística
            $stmtLog = $db->prepare("UPDATE impo_logistica SET 
                tipo_documento_transporte = :tipo_documento_transporte,
                numero_documento_transporte = :numero_documento_transporte,
                nave_id = :nave_id,
                tipo_carga_id = :tipo_carga_id,
                puerto_origen_id = :puerto_origen_id,
                puerto_destino_id = :puerto_destino_id,
                cantidad_bultos = :cantidad_bultos,
                peso_bruto = :peso_bruto
                WHERE id_expediente = :id");
            $stmtLog->bindParam(":tipo_documento_transporte", $datos["tipo_documento_transporte"], PDO::PARAM_STR);
            $stmtLog->bindParam(":numero_documento_transporte", $datos["numero_documento_transporte"], PDO::PARAM_STR);
            $stmtLog->bindParam(":nave_id", $datos["nave_id"], PDO::PARAM_STR);
            $stmtLog->bindParam(":tipo_carga_id", $datos["tipo_carga_id"], PDO::PARAM_INT);
            $stmtLog->bindParam(":puerto_origen_id", $datos["puerto_origen_id"], PDO::PARAM_INT);
            $stmtLog->bindParam(":puerto_destino_id", $datos["puerto_destino_id"], PDO::PARAM_INT);
            $stmtLog->bindParam(":cantidad_bultos", $datos["cantidad_bultos"], PDO::PARAM_INT);
            $stmtLog->bindParam(":peso_bruto", $datos["peso_bruto"], PDO::PARAM_STR);
            $stmtLog->bindParam(":id", $idExpediente, PDO::PARAM_INT);
            $stmtLog->execute();
            $stmtLog->closeCursor();

            // 5. Financiero
            $stmtFin = $db->prepare("UPDATE impo_financiero SET 
                valor_cif = :valor_cif,
                tributos_iva = :tributos_iva,
                tributos_derechos = :tributos_derechos,
                estado_pago = :estado_pago,
                fecha_pago = :fecha_pago
                WHERE id_expediente = :id");
            $stmtFin->bindParam(":valor_cif", $datos["valor_cif"], PDO::PARAM_STR);
            $stmtFin->bindParam(":tributos_iva", $datos["tributos_iva"], PDO::PARAM_STR);
            $stmtFin->bindParam(":tributos_derechos", $datos["tributos_derechos"], PDO::PARAM_STR);
            $stmtFin->bindParam(":estado_pago", $datos["estado_pago"], PDO::PARAM_STR);
            $stmtFin->bindParam(":fecha_pago", $datos["fecha_pago"], PDO::PARAM_STR);
            $stmtFin->bindParam(":id", $idExpediente, PDO::PARAM_INT);
            $stmtFin->execute();
            $stmtFin->closeCursor();

            // 6. Regulatorio (CDA múltiple)
            // Eliminamos los actuales e insertamos los nuevos
            $stmtDelCda = $db->prepare("DELETE FROM impo_cda WHERE id_expediente = :id");
            $stmtDelCda->bindParam(":id", $idExpediente, PDO::PARAM_INT);
            $stmtDelCda->execute();
            $stmtDelCda->closeCursor();

            if (isset($datos["cdas"]) && is_array($datos["cdas"]) && count($datos["cdas"]) > 0) {
                $stmtReg = $db->prepare("INSERT INTO impo_cda(
                    id_expediente, tipo_cda, numero_cda, estado_cda, observaciones
                ) VALUES (
                    :id_expediente, :tipo_cda, :numero_cda, :estado_cda, :observaciones
                )");

                foreach ($datos["cdas"] as $cda) {
                    $stmtReg->bindParam(":id_expediente", $idExpediente, PDO::PARAM_INT);
                    $stmtReg->bindParam(":tipo_cda", $cda["tipo_cda"], PDO::PARAM_STR);
                    $stmtReg->bindParam(":numero_cda", $cda["numero_cda"], PDO::PARAM_STR);
                    $stmtReg->bindParam(":estado_cda", $cda["estado_cda"], PDO::PARAM_STR);
                    $stmtReg->bindParam(":observaciones", $cda["observaciones"], PDO::PARAM_STR);
                    $stmtReg->execute();
                }
                $stmtReg->closeCursor();
                $stmtReg = null;
            }

            // 7. Seguro
            $stmtSeg = $db->prepare("UPDATE impo_seguro SET 
                tiene_poliza = :tiene_poliza,
                valor_poliza = :valor_poliza,
                numero_poliza = :numero_poliza,
                detalle_poliza = :detalle_poliza
                WHERE id_expediente = :id");
            $stmtSeg->bindParam(":tiene_poliza", $datos["tiene_poliza"], PDO::PARAM_INT);
            $stmtSeg->bindParam(":valor_poliza", $datos["valor_poliza"], PDO::PARAM_STR);
            $stmtSeg->bindParam(":numero_poliza", $datos["numero_poliza"], PDO::PARAM_STR);
            $stmtSeg->bindParam(":detalle_poliza", $datos["detalle_poliza"], PDO::PARAM_STR);
            $stmtSeg->bindParam(":id", $idExpediente, PDO::PARAM_INT);
            $stmtSeg->execute();
            $stmtSeg->closeCursor();

            $db->commit();
            return "ok";
        } catch (Exception $e) {
            $db->rollBack();
            return array(
                "status" => 500,
                "detalle" => "Error de transacción (Update): " . $e->getMessage()
            );
        }
    }
}
