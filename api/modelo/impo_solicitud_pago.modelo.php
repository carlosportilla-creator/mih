<?php

require_once "conexion.php";

class ModeloImpoSolicitudPago
{
    /**
     * Obtiene las solicitudes de pago asociadas a un expediente de importación
     */
    static public function indexByExpediente($expedienteId)
    {
        try {
            $stmt = Conexion::conectar()->prepare("
                SELECT 
                    sp.id,
                    sp.impo_expediente_id,
                    sp.proveedor_id,
                    p.nombre AS nombre_proveedor,
                    sp.banco_id,
                    b.nombre AS nombre_banco,
                    sp.tipocuenta_id,
                    tc.nombre AS nombre_tipocuenta,
                    sp.cuenta_id,
                    pc.numero AS numero_cuenta,
                    sp.servicio_id,
                    ts.nombre AS nombre_servicio,
                    sp.monto,
                    sp.moneda_id,
                    m.nombre AS nombre_moneda,
                    sp.estado,
                    sp.observaciones,
                    sp.fecha_creacion,
                    sp.fecha_pagado
                FROM impo_solicitud_pago sp
                LEFT JOIN proveedores p ON sp.proveedor_id = p.id
                LEFT JOIN bancos b ON sp.banco_id = b.id
                LEFT JOIN tipocuenta tc ON sp.tipocuenta_id = tc.id
                LEFT JOIN proveedores_cuentas pc ON sp.cuenta_id = pc.id
                LEFT JOIN tiposolicitudpago ts ON sp.servicio_id = ts.id
                LEFT JOIN monedas m ON sp.moneda_id = m.id
                WHERE sp.impo_expediente_id = :impo_expediente_id
                ORDER BY sp.id DESC
            ");

            $stmt->bindParam(":impo_expediente_id", $expedienteId, PDO::PARAM_INT);
            $stmt->execute();
            $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $stmt->closeCursor();
            $stmt = null;

            return $resultado;
        } catch (PDOException $e) {
            return "error_" . $e->getMessage();
        }
    }

    /**
     * Obtiene una solicitud de pago específica
     */
    static public function show($id)
    {
        $stmt = Conexion::conectar()->prepare("
            SELECT * FROM impo_solicitud_pago WHERE id = :id
        ");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

        $stmt->closeCursor();
        $stmt = null;

        return $resultado;
    }

    /**
     * Obtiene una solicitud de pago específica con todos sus detalles (JOINs)
     * Utilizado para envío de correos (Aviso 7)
     */
    static public function showConDetalles($id)
    {
        $stmt = Conexion::conectar()->prepare("
            SELECT 
                sp.*,
                p.nombre AS nombre_proveedor,
                p.rut AS rut_proveedor,
                p.email AS correo_proveedor,
                b.nombre AS nombre_banco,
                tc.nombre AS nombre_tipocuenta,
                pc.numero AS numero_cuenta,
                ts.nombre AS nombre_servicio,
                m.nombre AS nombre_moneda,
                e.codigo_expediente,
                e.eta_fecha,
                c.nombre AS nombre_cliente,
                c.rut AS rut_cliente
            FROM impo_solicitud_pago sp
            LEFT JOIN proveedores p ON sp.proveedor_id = p.id
            LEFT JOIN bancos b ON sp.banco_id = b.id
            LEFT JOIN tipocuenta tc ON sp.tipocuenta_id = tc.id
            LEFT JOIN proveedores_cuentas pc ON sp.cuenta_id = pc.id
            LEFT JOIN tiposolicitudpago ts ON sp.servicio_id = ts.id
            LEFT JOIN monedas m ON sp.moneda_id = m.id
            LEFT JOIN impo_expediente e ON sp.impo_expediente_id = e.id
            LEFT JOIN clientes c ON e.rut_importador = c.rut OR e.rut_importador = c.id
            WHERE sp.id = :id
        ");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

        $stmt->closeCursor();
        $stmt = null;

        return $resultado;
    }

    /**
     * Crea una nueva solicitud de pago
     */
    static public function create($datos)
    {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare("
            INSERT INTO impo_solicitud_pago (
                impo_expediente_id, 
                proveedor_id, 
                banco_id, 
                tipocuenta_id, 
                cuenta_id, 
                servicio_id, 
                tipo_servicio_id,
                cantidad,
                monto, 
                monto_cubierto_anticipo,
                monto_cubierto_credito,
                moneda_id, 
                observaciones,
                estado,
                usuario_creacion
            ) VALUES ( 
                :impo_expediente_id, 
                :proveedor_id, 
                :banco_id, 
                :tipocuenta_id, 
                :cuenta_id, 
                :servicio_id, 
                :tipo_servicio_id,
                :cantidad,
                :monto, 
                :monto_cubierto_anticipo,
                :monto_cubierto_credito,
                :moneda_id, 
                :observaciones,
                1,
                :usuario_creacion
            )
        ");

        $stmt->bindParam(":impo_expediente_id", $datos["impo_expediente_id"], PDO::PARAM_INT);
        $stmt->bindParam(":proveedor_id", $datos["proveedor_id"], PDO::PARAM_INT);
        $stmt->bindParam(":banco_id", $datos["banco_id"], PDO::PARAM_INT);
        $stmt->bindParam(":tipocuenta_id", $datos["tipocuenta_id"], PDO::PARAM_INT);
        $stmt->bindParam(":cuenta_id", $datos["cuenta_id"], PDO::PARAM_INT);
        $stmt->bindParam(":servicio_id", $datos["servicio_id"], PDO::PARAM_INT);
        $stmt->bindParam(":tipo_servicio_id", $datos["tipo_servicio_id"], PDO::PARAM_INT);
        $stmt->bindParam(":cantidad", $datos["cantidad"], PDO::PARAM_INT);
        $stmt->bindParam(":monto", $datos["monto"], PDO::PARAM_STR);
        
        $monto_anticipo = isset($datos["monto_cubierto_anticipo"]) ? $datos["monto_cubierto_anticipo"] : 0;
        $monto_credito = isset($datos["monto_cubierto_credito"]) ? $datos["monto_cubierto_credito"] : 0;
        $stmt->bindParam(":monto_cubierto_anticipo", $monto_anticipo, PDO::PARAM_STR);
        $stmt->bindParam(":monto_cubierto_credito", $monto_credito, PDO::PARAM_STR);
        
        $stmt->bindParam(":moneda_id", $datos["moneda_id"], PDO::PARAM_INT);
        $stmt->bindParam(":observaciones", $datos["observaciones"], PDO::PARAM_STR);
        $stmt->bindParam(":usuario_creacion", $datos["usuario_creacion"], PDO::PARAM_INT);

        if ($stmt->execute()) {
            $lastId = $pdo->lastInsertId();
            $stmt->closeCursor();
            $stmt = null;
            return "ok_" . $lastId;
        } else {
            $error = $stmt->errorInfo();
            $stmt->closeCursor();
            $stmt = null;
            throw new Exception("Error SQL al crear solicitud: " . json_encode($error));
        }
    }

    /**
     * Actualiza el estado de una solicitud
     */
    static public function updateStatus($id, $estado)
    {
        $sql = "UPDATE impo_solicitud_pago SET estado = :estado";
        if ($estado == 4) {
            $sql .= ", fecha_pagado = CURDATE()";
        } elseif ($estado == 1) {
            $sql .= ", fecha_pagado = NULL";
        }
        $sql .= " WHERE id = :id";

        $stmt = Conexion::conectar()->prepare($sql);
        $stmt->bindParam(":estado", $estado, PDO::PARAM_INT);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            $stmt->closeCursor();
            $stmt = null;
            return "ok";
        } else {
            $error = $stmt->errorInfo();
            $stmt->closeCursor();
            $stmt = null;
            throw new Exception("Error SQL al actualizar estado de solicitud: " . json_encode($error));
        }
    }

    /**
     * Guarda un documento asociado a la solicitud de pago
     */
    static public function guardarDocumento($solicitud_pago_id, $tipo_documento, $ruta_archivo, $usuario_creacion)
    {
        $stmt = Conexion::conectar()->prepare("
            INSERT INTO impo_documentos 
            (solicitud_pago_id, tipo_documento, ruta_archivo, usuario_creacion) 
            VALUES (:solicitud_pago_id, :tipo_documento, :ruta_archivo, :usuario_creacion)
        ");

        $stmt->bindParam(":solicitud_pago_id", $solicitud_pago_id, PDO::PARAM_INT);
        $stmt->bindParam(":tipo_documento", $tipo_documento, PDO::PARAM_STR);
        $stmt->bindParam(":ruta_archivo", $ruta_archivo, PDO::PARAM_STR);
        $stmt->bindParam(":usuario_creacion", $usuario_creacion, PDO::PARAM_INT);

        if ($stmt->execute()) {
            $stmt->closeCursor();
            $stmt = null;
            return "ok";
        } else {
            $error = $stmt->errorInfo();
            $stmt->closeCursor();
            $stmt = null;
            throw new Exception("Error SQL al guardar documento: " . json_encode($error));
        }
    }

    /**
     * Obtiene el código del agente asociado a la solicitud (para rutas de archivos)
     */
    static public function obtenerCodigoAgentePorSolicitud($id)
    {
        $stmt = Conexion::conectar()->prepare("
            SELECT a.codigoagente AS codigo 
            FROM impo_solicitud_pago sp
            JOIN impo_aduana ad ON sp.impo_expediente_id = ad.id_expediente
            JOIN agentes a ON ad.agente_aduana_id = a.id
            WHERE sp.id = :id
        ");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

        $stmt->closeCursor();
        $stmt = null;

        return $resultado ? $resultado['codigo'] : 'DEFAULT';
    }

    /**
     * Obtiene los documentos asociados a una solicitud de pago
     */
    static public function obtenerDocumentos($solicitud_pago_id)
    {
        $stmt = Conexion::conectar()->prepare("SELECT * FROM impo_documentos WHERE solicitud_pago_id = :id");
        $stmt->bindParam(":id", $solicitud_pago_id, PDO::PARAM_INT);
        $stmt->execute();
        $resultado = $stmt->fetchAll(PDO::FETCH_OBJ);

        $stmt->closeCursor();
        $stmt = null;

        return $resultado;
    }

    /**
     * Elimina (o anula) una solicitud
     */
    static public function delete($id)
    {
        // En lugar de borrar físicamente, cambiamos estado a 3 (Anulado)
        $stmt = Conexion::conectar()->prepare("UPDATE impo_solicitud_pago SET estado = 3 WHERE id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            $stmt->closeCursor();
            $stmt = null;
            return "ok";
        } else {
            $error = $stmt->errorInfo();
            $stmt->closeCursor();
            $stmt = null;
            throw new Exception("Error SQL al eliminar solicitud: " . json_encode($error));
        }
    }

    /**
     * Obtiene las carpetas de importación que tienen SP pendientes de Nota de Cobro
     */
    static public function obtsolicitudesdepagoproc()
    {
        $stmt = Conexion::conectar()->prepare("
            SELECT 
                e.id AS indice, 
                e.codigo_expediente AS ot, 
                c.nombre AS cliente, 
                COUNT(*) AS cantidad, 
                SUM(IF(sp.notadecobro = 0 OR sp.notadecobro IS NULL, 1, 0)) AS pendientes 
            FROM impo_solicitud_pago sp
            INNER JOIN impo_expediente e ON sp.impo_expediente_id = e.id
            LEFT JOIN clientes c ON e.rut_importador = c.rut OR e.rut_importador = c.id
            WHERE sp.estado = 1 
            GROUP BY e.id, c.nombre, e.codigo_expediente
        ");

        $stmt->execute();
        $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
        return $resultado;
    }

    /**
     * Crea un nuevo registro de nota de cobro (reutilizando la tabla notadecobro)
     */
    static public function createnota($datos)
    {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare("INSERT INTO notadecobro (ot, total, usuario, estado) VALUES (:indice, :total, :usuario, 1)");

        $stmt->bindParam(":indice", $datos["indice"], PDO::PARAM_INT);
        $stmt->bindParam(":total", $datos["total"], PDO::PARAM_INT);
        $stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);

        if ($stmt->execute()) {
            $lastId = $pdo->lastInsertId();
            $stmt->closeCursor();
            $stmt = null;
            return [(object)["id" => $lastId]];
        } else {
            $error = $stmt->errorInfo();
            $stmt->closeCursor();
            $stmt = null;
            return $error;
        }
    }

    /**
     * Actualiza la Solicitud de Pago de Importación asignándole el ID de la Nota de Cobro
     */
    static public function updatenota($datos)
    {
        $stmt = Conexion::conectar()->prepare("UPDATE impo_solicitud_pago SET notadecobro = :nota WHERE id = :id AND notadecobro = 0");

        $stmt->bindParam(":nota", $datos['nota'], PDO::PARAM_INT);
        $stmt->bindParam(":id", $datos['id'], PDO::PARAM_INT);

        if ($stmt->execute()) {
            if ($stmt->rowCount() > 0) {
                $stmt->closeCursor();
                $stmt = null;
                return "ok";
            } else {
                $stmt->closeCursor();
                $stmt = null;
                return "item_ya_asignado_o_inexistente";
            }
        } else {
            $error = $stmt->errorInfo();
            $stmt->closeCursor();
            $stmt = null;
            return $error;
        }
    }

    /**
     * Obtiene el total de anticipos ingresados para el expediente
     * (Retorna 0 por ahora hasta definir modelo de anticipos para importaciones)
     * 
     * @param int $impo_expediente_id
     * @return float
     */
    static public function obtenerAnticipoTotal($impo_expediente_id)
    {
        $stmt = Conexion::conectar()->prepare("SELECT SUM(monto) as total FROM impo_provision_fondos WHERE impo_expediente_id = :id");
        $stmt->bindParam(":id", $impo_expediente_id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch();
        $stmt->closeCursor();
        $stmt = null;
        return $row["total"] ? $row["total"] : 0;
    }

    /**
     * Obtiene el total de anticipos ya consumidos en otras solicitudes de pago
     * 
     * @param int $impo_expediente_id
     * @return float
     */
    static public function obtenerAnticipoConsumido($impo_expediente_id)
    {
        $stmt = Conexion::conectar()->prepare("SELECT SUM(monto_cubierto_anticipo) as consumido FROM impo_solicitud_pago WHERE impo_expediente_id = :id AND estado != 2");
        $stmt->bindParam(":id", $impo_expediente_id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch();
        $stmt->closeCursor();
        $stmt = null;
        return $row["consumido"] ? $row["consumido"] : 0;
    }
}
