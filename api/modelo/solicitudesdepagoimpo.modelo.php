<?php

require_once "conexion.php";

/**
 * Modelo de Solicitudes de Pago
 *
 * Gestiona las operaciones de base de datos para las solicitudes de pago del sistema.
 *
 * @package Modelos
 * @author MIHSystem
 * @version 1.0
 * @since 2024
 */
class ModeloSolicitudesdepagoimpo
{
    /**
     * Actualiza el número de nota de cobro
     * @param string $tabla Nombre de la tabla
     * @param array $datos Datos de actualización
     * @return string Status
     */
    static public function updatenota($tabla, $datos)
    {
        // Blindaje: Solo permite asignar nota si el ítem está disponible (notadecobro = 0)
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET notadecobro = :nota WHERE id = :id AND notadecobro = 0");

        $stmt->bindParam(":nota", $datos['nota'], PDO::PARAM_STR);
        $stmt->bindParam(":id", $datos['id'], PDO::PARAM_INT);

        if ($stmt->execute()) {
            if ($stmt->rowCount() > 0) {
                $stmt->closeCursor();
                $stmt = null;
                return "ok";
            } else {
                // El ítem ya tenía una nota o no existe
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
     * Actualiza datos generales de la solicitud
     * @param string $tabla Nombre de la tabla
     * @param array $datos Datos de actualización
     * @return string Status
     */
    static public function update($tabla, $datos)
    {
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET observaciones = :observaciones, cantidad = :cantidad, monto = :monto, usuario_creacion = :usuario_creacion WHERE id = :id");

        $stmt->bindParam(":observaciones", $datos['observaciones'], PDO::PARAM_STR);
        $stmt->bindParam(":cantidad", $datos['cantidad'], PDO::PARAM_STR);
        $stmt->bindParam(":monto", $datos['monto'], PDO::PARAM_STR);
        $stmt->bindParam(":usuario_creacion", $datos['usuario_creacion'], PDO::PARAM_INT);
        $stmt->bindParam(":id", $datos['id'], PDO::PARAM_INT);

        if ($stmt->execute()) {
            $stmt->closeCursor();
            $stmt = null;
            return "ok";
        } else {
            $error = $stmt->errorInfo();
            $stmt->closeCursor();
            $stmt = null;
            return $error;
        }
    }

    /**
     * Obtiene notas de cobro activas
     * @param string $tabla Nombre de la tabla
     * @return array Listado de notas
     */
    static public function obtnotasdecobro($tabla)
    {
        $stmt = Conexion::conectar()->prepare("
            SELECT 
                MAX(e.id) AS ot,
                c.nombre AS cliente,
                COUNT(s.id) AS cantidad,
                MAX(e.fecha_creacion) as fechamodificacion,
                MAX(p.nombre) as puertoembarque,
                MAX(n.nombre) AS motonave,
                '-' AS manifiesto,
                '-' AS broker,
                s.notadecobro as id
            FROM impo_solicitud_pago s
            INNER JOIN impo_expediente e ON s.impo_expediente_id = e.id
            LEFT JOIN clientes c ON e.rut_importador = c.rut
            LEFT JOIN impo_logistica l ON e.id = l.id_expediente
            LEFT JOIN naves n ON l.nave_id = n.id
            LEFT JOIN puertos p ON l.puerto_origen_id = p.codigo
            WHERE s.estado = 4 
            AND s.notadecobro > 0
            GROUP BY s.notadecobro, c.nombre
            ORDER BY s.notadecobro DESC
        ");

        $stmt->execute();
        $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
        return $resultado;
    }

    /**
     * Obtiene solicitudes de pago
     * @param string $tabla Nombre de la tabla
     * @return array Listado de solicitudes
     */
    static public function obtsolicitudesdepago($tabla)
    {
        $stmt = Conexion::conectar()->prepare("
            SELECT 
                a.id,
                l.numero_documento_transporte AS bookingfinal,
                c.nombre AS cliente, 
                c.rut AS rut_exportador,
                n.nombre AS motonave,
                s.nombre AS servicio,
                a.cantidad,
                a.monto,
                a.estado,
                a.fecha_creacion AS fechacreacion
            FROM impo_solicitud_pago a
            LEFT JOIN impo_expediente e ON a.impo_expediente_id = e.id
            LEFT JOIN clientes c ON e.rut_importador = c.rut
            LEFT JOIN impo_logistica l ON a.impo_expediente_id = l.id_expediente
            LEFT JOIN naves n ON l.nave_id = n.id
            LEFT JOIN tabladetalles s ON a.servicio_id = s.id AND s.idtabla = 2
            WHERE a.estado IN (1,2,3,4)
            ORDER BY a.id DESC
        ");

        $stmt->execute();
        $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
        return $resultado;
    }

    /**
     * Obtiene solicitudes en estado pagado (4)
     * @param string $tabla Nombre de la tabla
     * @return array Listado de solicitudes
     */
    static public function obtsolicitudesdepagoproc($tabla)
    {
        $stmt = Conexion::conectar()->prepare("
            SELECT 
                a.impo_expediente_id AS ot, 
                c.nombre AS cliente, 
                n.nombre AS motonave, 
                COUNT(*) AS cantidad, 
                p.nombre AS puerto, 
                '-' AS broker,
                SUM(IF(a.notadecobro = 0 OR a.notadecobro IS NULL, 1, 0)) AS pendientes 
            FROM impo_solicitud_pago a
            INNER JOIN impo_expediente e ON a.impo_expediente_id = e.id
            LEFT JOIN clientes c ON e.rut_importador = c.rut
            LEFT JOIN impo_logistica l ON e.id = l.id_expediente
            LEFT JOIN naves n ON l.nave_id = n.id
            LEFT JOIN puertos p ON l.puerto_origen_id = p.codigo
            WHERE a.estado = 4
            GROUP BY a.impo_expediente_id, c.nombre, n.nombre, p.nombre
        ");

        $stmt->execute();
        $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
        return $resultado;
    }

    /**
     * Muestra adjuntos de una solicitud
     * @param string $tabla Nombre de la tabla
     * @param int $id ID de la solicitud
     * @return array Listado de adjuntos
     */
    static public function showadjuntos($tabla, $id)
    {
        $stmt = Conexion::conectar()->prepare("
            SELECT a.*
            FROM $tabla a
            WHERE a.solicitudesdepago = :id
            AND a.estado = 1
        ");

        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
        return $resultado;
    }

    /**
     * Crea un nuevo registro de adjunto
     * @param string $tabla Nombre de la tabla
     * @param array $datos Datos del adjunto
     * @return array ID del registro creado
     */
    static public function createadjunto($tabla, $datos)
    {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare("INSERT INTO $tabla(solicitudesdepago, nombre, ruta, usuario, estado)
                                VALUES (:indice, :nombre, :ruta, :usuario, 1)");

        $stmt->bindParam(":indice", $datos["indice"], PDO::PARAM_INT);
        $stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
        $stmt->bindParam(":ruta", $datos["ruta"], PDO::PARAM_STR);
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
     * Elimina lógicamente un documento adjunto
     * @param string $tabla Nombre de la tabla
     * @param int $id ID del adjunto
     * @return string|array "ok" o errorInfo
     */
    static public function deleteadjunto($tabla, $id)
    {
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET estado = 0 WHERE id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            $stmt->closeCursor();
            $stmt = null;
            return "ok";
        } else {
            $error = $stmt->errorInfo();
            $stmt->closeCursor();
            $stmt = null;
            return $error;
        }
    }

    /**
     * Crea una nueva solicitud de pago
     * @param string $tabla Nombre de la tabla
     * @param array $datos Datos de la solicitud
     * @return array ID del registro creado
     */
    static public function create($tabla, $datos)
    {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare("
            INSERT INTO $tabla(impo_expediente_id, proveedor_id, banco_id, tipocuenta_id, cuenta_id, servicio_id, tipo_servicio_id, cantidad, monto, observaciones, usuario_creacion, estado, fecha_creacion) 
            VALUES (:impo_expediente_id, :proveedor_id, :banco_id, :tipocuenta_id, :cuenta_id, :servicio_id, :tipo_servicio_id, :cantidad, :monto, :observaciones, :usuario_creacion, :estado, NOW())
        ");

        $stmt->bindParam(":impo_expediente_id", $datos["impo_expediente_id"], PDO::PARAM_INT);
        $stmt->bindParam(":proveedor_id", $datos["proveedor_id"], PDO::PARAM_INT);
        $stmt->bindParam(":banco_id", $datos["banco_id"], PDO::PARAM_INT);
        $stmt->bindParam(":tipocuenta_id", $datos["tipocuenta_id"], PDO::PARAM_INT);
        $stmt->bindParam(":cuenta_id", $datos["cuenta_id"], PDO::PARAM_INT);
        $stmt->bindParam(":servicio_id", $datos["servicio_id"], PDO::PARAM_INT);
        $stmt->bindParam(":tipo_servicio_id", $datos["tipo_servicio_id"], PDO::PARAM_INT);
        $stmt->bindParam(":cantidad", $datos["cantidad"], PDO::PARAM_STR);
        $stmt->bindParam(":monto", $datos["monto"], PDO::PARAM_STR);
        $stmt->bindParam(":observaciones", $datos["observaciones"], PDO::PARAM_STR);
        $stmt->bindParam(":usuario_creacion", $datos["usuario_creacion"], PDO::PARAM_INT);
        $stmt->bindParam(":estado", $datos["estado"], PDO::PARAM_INT);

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
     * Crea una nueva nota de cobro
     * @param string $tabla Nombre de la tabla
     * @param array $datos Datos de la nota
     * @return array ID del registro creado
     */
    static public function createnota($tabla, $datos)
    {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare("INSERT INTO $tabla(ot, total, usuario, estado) VALUES (:indice, :total, :usuario, 1)");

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
     * Index general de solicitudes activas
     * @param string $tabla Nombre de la tabla
     * @return array Listado de solicitudes
     */
    static public function index($tabla)
    {
        $stmt = Conexion::conectar()->prepare("SELECT a.* FROM $tabla a WHERE a.estado = 1");
        $stmt->execute();
        $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
        return $resultado;
    }

    /**
     * Obtiene bancos asociados a un proveedor
     */
    static public function solicitudesdepagobancosproveedor($tabla, $id)
    {
        $stmt = Conexion::conectar()->prepare("
            SELECT c.id, c.nombre AS nombrebanco 
            FROM proveedores a
            INNER JOIN proveedores_cuentas b ON a.id = b.proveedor 
            INNER JOIN bancos c ON b.banco = c.id
            WHERE a.id = :id 
            GROUP BY id, nombrebanco
        ");

        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
        return $resultado;
    }

    /**
     * Obtiene booking por OT
     */
    static public function solicitudesdepagobooking($tabla, $id)
    {
        $stmt = Conexion::conectar()->prepare("
            SELECT e.id as instructivo, l.numero_documento_transporte as booking 
            FROM impo_expediente e
            LEFT JOIN impo_logistica l ON e.id = l.id_expediente
            WHERE e.id = :id
        ");

        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
        return $resultado;
    }

    /**
     * Obtiene booking por ID de solicitud
     */
    static public function solicitudesdepagobooking2($tabla, $id)
    {
        $stmt = Conexion::conectar()->prepare("
            SELECT e.id as instructivo, l.numero_documento_transporte as booking 
            FROM impo_solicitud_pago a
            LEFT JOIN impo_expediente e ON a.impo_expediente_id = e.id
            LEFT JOIN impo_logistica l ON e.id = l.id_expediente
            WHERE a.id = :id
        ");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
        return $resultado;
    }

    /**
     * Obtiene instructivos por OT
     */
    static public function solicitudesdepagoinstructivos($tabla, $id)
    {
        $stmt = Conexion::conectar()->prepare("
            SELECT e.id as instructivo, l.numero_documento_transporte as booking 
            FROM impo_expediente e
            LEFT JOIN impo_logistica l ON e.id = l.id_expediente
            WHERE e.id = :id
        ");

        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
        return $resultado;
    }

    /**
     * Obtiene instructivos por ID de solicitud
     */
    static public function solicitudesdepagoinstructivos2($tabla, $id)
    {
        $stmt = Conexion::conectar()->prepare("
            SELECT e.id as instructivo, l.numero_documento_transporte as booking 
            FROM impo_solicitud_pago a
            LEFT JOIN impo_expediente e ON a.impo_expediente_id = e.id
            LEFT JOIN impo_logistica l ON e.id = l.id_expediente
            WHERE a.id = :id
        ");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
        return $resultado;
    }

    /**
     * Obtiene detalle de solicitudes por OT
     */
    static public function solicitidesdetalle($tabla, $id)
    {
        $stmt = Conexion::conectar()->prepare("
            SELECT a.*, a.impo_expediente_id AS ot, c.nombre AS cliente, l.numero_documento_transporte AS bookingfinal,
                   NULL AS nombrebroker, NULL AS idbroker
            FROM impo_solicitud_pago a
            LEFT JOIN impo_expediente e ON a.impo_expediente_id = e.id
            LEFT JOIN clientes c ON e.rut_importador = c.rut
            LEFT JOIN impo_logistica l ON a.impo_expediente_id = l.id_expediente
            WHERE a.impo_expediente_id = :id
        ");

        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
        return $resultado;
    }

    /**
     * Obtiene detalle de una solicitud específica
     */
    static public function solicituddetalle($tabla, $id)
    {
        try {
            $stmt = Conexion::conectar()->prepare("
                SELECT a.*, 
                       a.impo_expediente_id AS expediente_id,
                       a.proveedor_id AS proveedor,
                       a.servicio_id AS servicio,
                       a.tipo_servicio_id AS tiposervicio,
                       a.observaciones AS obs,
                       exp.proforma_id AS impo_proforma,
                       l.numero_documento_transporte AS bookingfinal, 
                       l.numero_documento_transporte AS booking, 
                       cli.nombre AS cliente,
                       cli.rut AS rut_cliente,
                       n.nombre AS motonave,
                       c.nombre AS nombrebanco, 
                       d.nombre AS nombretipocuenta, 
                       e.numero,
                       NULL AS nombrebroker, NULL AS idbroker
                FROM impo_solicitud_pago a
                LEFT JOIN impo_expediente exp ON a.impo_expediente_id = exp.id
                LEFT JOIN clientes cli ON exp.rut_importador = cli.rut OR exp.rut_importador = cli.id
                LEFT JOIN impo_logistica l ON a.impo_expediente_id = l.id_expediente
                LEFT JOIN naves n ON l.nave_id = n.id
                LEFT JOIN proveedores_cuentas e ON e.id = COALESCE(NULLIF(NULLIF(a.cuenta_id, '0'), ''), (SELECT MIN(pc.id) FROM proveedores_cuentas pc WHERE pc.proveedor = a.proveedor_id))
                LEFT JOIN bancos c ON c.id = COALESCE(NULLIF(a.banco_id, 0), e.banco)
                LEFT JOIN tipocuenta d ON d.id = COALESCE(NULLIF(a.tipocuenta_id, 0), e.tipo)
                WHERE a.id = :id
            ");
            $stmt->bindParam(":id", $id, PDO::PARAM_INT);
            $stmt->execute();
            $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
            $stmt->closeCursor();
            $stmt = null;
            return $resultado;
        } catch (PDOException $e) {
            $errorObj = new stdClass();
            $errorObj->error_sql = $e->getMessage();
            return [$errorObj];
        }
    }

    /**
     * Obtiene detalle completo para nota de cobro
     */
    static public function solicituddetallenota($tabla, $id)
    {
        $stmt = Conexion::conectar()->prepare("
            SELECT a.*, l.numero_documento_transporte AS bookingfinal, c.nombre AS nombrebanco, d.nombre AS nombretipocuenta, e.numero, e.numero AS referencia, 
                   f.nombre AS tiposol, g.nombre AS tipserv, h.rut, h.correo AS mailcliente, h.direccion, i.nombre AS comunacliente, h.fono AS fonocliente,
                   NULL AS broker_id, h.rut AS rutexportador
            FROM impo_solicitud_pago a
            LEFT JOIN impo_expediente ex ON a.impo_expediente_id = ex.id
            LEFT JOIN impo_logistica l ON a.impo_expediente_id = l.id_expediente
            LEFT JOIN proveedores_cuentas e ON e.id = COALESCE(NULLIF(NULLIF(a.cuenta_id, '0'), ''), (SELECT MIN(pc.id) FROM proveedores_cuentas pc WHERE pc.proveedor = a.proveedor_id))
            LEFT JOIN bancos c ON c.id = COALESCE(NULLIF(a.banco_id, 0), e.banco)
            LEFT JOIN tipocuenta d ON d.id = COALESCE(NULLIF(a.tipocuenta_id, 0), e.tipo)
            LEFT JOIN tiposolicitudpago f ON a.servicio_id = f.id
            LEFT JOIN tiposervicioproveedores g ON a.tipo_servicio_id = g.id
            LEFT JOIN clientes h ON ex.rut_importador = h.rut
            LEFT JOIN comunas i ON h.comuna = i.id
            WHERE a.notadecobro = :id
        ");

        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
        return $resultado;
    }

    /**
     * Obtiene tipos de cuenta por proveedor y banco
     */
    static public function solicitudesdepagotipo($tabla, $datos)
    {
        $stmt = Conexion::conectar()->prepare("
            SELECT c.id, c.nombre 
            FROM proveedores a
            INNER JOIN proveedores_cuentas b ON a.id = b.proveedor
            INNER JOIN tipocuenta c ON b.tipo = c.id
            WHERE a.id = :proveedor
            AND b.banco = :banco
            GROUP BY id, nombre
        ");

        $stmt->bindParam(":proveedor", $datos["proveedor"], PDO::PARAM_INT);
        $stmt->bindParam(":banco", $datos["banco"], PDO::PARAM_INT);
        $stmt->execute();
        $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
        return $resultado;
    }

    /**
     * Obtiene información base para nueva solicitud
     */
    static public function solicitudesdepagoinfo($tabla, $datos)
    {
        $stmt = Conexion::conectar()->prepare("
            SELECT c.nombre AS nombreexportador, n.nombre AS nombrenave, c.rut AS rutexportador, c.id AS idcliente,
                   NULL AS nombrebroker, NULL AS idbroker, l.numero_documento_transporte AS booking
            FROM impo_expediente e
            INNER JOIN clientes c ON c.rut = e.rut_importador OR c.id = e.rut_importador
            LEFT JOIN impo_logistica l ON e.id = l.id_expediente
            LEFT JOIN naves n ON l.nave_id = n.id
            WHERE e.id = :instructivo
        ");

        $stmt->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_INT);
        $stmt->execute();
        $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
        return $resultado;
    }

    /**
     * Obtiene número de cuenta por proveedor, banco y tipo
     */
    static public function solicitudesdepagocuenta($tabla, $datos)
    {
        $stmt = Conexion::conectar()->prepare("
            SELECT b.id, b.numero
            FROM proveedores a
            INNER JOIN proveedores_cuentas b ON a.id = b.proveedor
            INNER JOIN tipocuenta c ON b.tipo = c.id
            WHERE a.id = :proveedor
            AND b.banco = :banco
            AND c.id = :tipocuenta
        ");

        $stmt->bindParam(":proveedor", $datos["proveedor"], PDO::PARAM_INT);
        $stmt->bindParam(":banco", $datos["banco"], PDO::PARAM_INT);
        $stmt->bindParam(":tipocuenta", $datos["tipocuenta"], PDO::PARAM_INT);
        $stmt->execute();
        $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
        return $resultado;
    }

    /**
     * Reversa una nota de cobro liberando las solicitudes
     */
    static public function reversarNota($tabla, $id)
    {
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET notadecobro = 0 WHERE notadecobro = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        if ($stmt->execute()) {
            $stmt->closeCursor();
            $stmt = null;
            return "ok";
        } else {
            $error = $stmt->errorInfo();
            $stmt->closeCursor();
            $stmt = null;
            return $error;
        }
    }
    /**
     * Actualiza la asignación (cliente, rut, instructivo, booking) de una solicitud (Solo Admin)
     * @param string $tabla Nombre de la tabla
     * @param array $datos Datos de actualización
     * @return string Status
     */
    static public function updateAsignacionAdmin($tabla, $datos)
    {
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET cliente = :cliente, instructivo = :instructivo, booking = :booking WHERE id = :id");

        $stmt->bindParam(":cliente", $datos['cliente'], PDO::PARAM_STR);
        $stmt->bindParam(":instructivo", $datos['instructivo'], PDO::PARAM_STR);
        $stmt->bindParam(":booking", $datos['booking'], PDO::PARAM_STR);
        $stmt->bindParam(":id", $datos['id'], PDO::PARAM_INT);

        if ($stmt->execute()) {
            $stmt->closeCursor();
            $stmt = null;
            return "ok";
        } else {
            $error = $stmt->errorInfo();
            $stmt->closeCursor();
            $stmt = null;
            return $error;
        }
    }
}
