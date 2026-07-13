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
class ModeloSolicitudesdepago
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
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET correo = :correo, rut_cliente = :rut_cliente, obs = :notas, cantidad = :cantidad, monto = :monto WHERE id = :id");

        $stmt->bindParam(":correo", $datos['correo'], PDO::PARAM_STR);
        $stmt->bindParam(":rut_cliente", $datos['rut_cliente'], PDO::PARAM_STR);
        $stmt->bindParam(":notas", $datos['notas'], PDO::PARAM_STR);
        $stmt->bindParam(":cantidad", $datos['cantidad'], PDO::PARAM_STR);
        $stmt->bindParam(":monto", $datos['monto'], PDO::PARAM_STR);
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
                MAX(a.id) AS ot,
                s.cliente AS cliente,
                COUNT(*) AS cantidad,
                MAX(a.fechamodificacion) as fechamodificacion,
                MAX(a.puertoembarque) as puertoembarque,
                MAX(n.nombre) AS motonave,
                MAX(dc.manifiesto) AS manifiesto,
                MAX(br.nombre) AS broker,
                s.notadecobro as id
            FROM solicitudesdepago s
            INNER JOIN ot a ON s.ot = a.id
            LEFT JOIN naves n ON a.nave = n.id
            LEFT JOIN (
                SELECT ot, manifiesto, id,
                       ROW_NUMBER() OVER(PARTITION BY ot ORDER BY id) as rn
                FROM declaracioncarga
            ) dc ON a.id = dc.ot AND dc.rn = 1
            LEFT JOIN dus_encabezado de ON de.instructivo = s.instructivo AND de.estado > 0
            LEFT JOIN broker br ON de.broker = br.id
            WHERE s.estado IN (1,2,3,4)
              AND a.estado = 1
              AND s.notadecobro > 0
            GROUP BY s.notadecobro, s.cliente
            ORDER BY s.notadecobro DESC;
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
                a.fechamodificacion,
                a.puertoembarque,
                a.nave,
                dc.manifiesto,
                dc.nombrecliente,
                dc.declaracion,
                a.id AS ot,
                pe.puerto,
                pe.nombrepuerto,
                IF(a.tipoviaje = 7, CONCAT('T', DATE_FORMAT(a.fecha, '%Y%m%d')), IF(a.tipoviaje = 4, COALESCE(NULLIF(a.nave_nombre_manual, ''), f.nombre), f.nombre)) AS nombrenave,
                COALESCE(sp.cantidad, 0) AS cantidad,
                COALESCE(sp.pendientes, 0) AS pendientes
            FROM ot a
            LEFT JOIN naves f ON a.nave = f.id
            LEFT JOIN (
                SELECT 
                    dc1.ot,
                    dc1.manifiesto,
                    dc1.id AS declaracion,
                    c.nombre AS nombrecliente
                FROM declaracioncarga dc1
                INNER JOIN clientes c ON dc1.cliente = c.id
                INNER JOIN (
                    SELECT ot, MIN(id) AS min_id
                    FROM declaracioncarga
                    GROUP BY ot
                ) dc_min ON dc1.ot = dc_min.ot AND dc1.id = dc_min.min_id
            ) dc ON a.id = dc.ot
            LEFT JOIN (
                SELECT 
                    pe1.ot,
                    pe1.puerto,
                    p.nombre AS nombrepuerto
                FROM ot_puertoembarque pe1
                INNER JOIN puertos p ON pe1.puerto = p.codigo
                INNER JOIN (
                    SELECT ot, MIN(id) AS min_id
                    FROM ot_puertoembarque
                    WHERE estado = 1
                    GROUP BY ot
                ) pe_min ON pe1.ot = pe_min.ot AND pe1.id = pe_min.min_id
                WHERE pe1.estado = 1
            ) pe ON a.id = pe.ot
            LEFT JOIN (
                SELECT ot, 
                       COUNT(*) AS cantidad,
                       SUM(IF(estado = 4 AND (notadecobro = 0 OR notadecobro IS NULL), 1, 0)) AS pendientes
                FROM solicitudesdepago
                WHERE estado IN (1,2,3,4)
                GROUP BY ot
            ) sp ON a.id = sp.ot
            WHERE a.estado = 1
            ORDER BY cantidad DESC, a.id DESC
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
            SELECT a.ot, a.cliente, a.motonave, COUNT(*) AS cantidad, b.glosapuertoembarque51 AS puerto, d.nombre AS broker,
                   SUM(IF(a.notadecobro = 0 OR a.notadecobro IS NULL, 1, 0)) AS pendientes 
            FROM solicitudesdepago a
            INNER JOIN dus_destino_y_transporte b ON a.instructivo = b.instructivo
            INNER JOIN dus_encabezado c ON a.instructivo = c.instructivo
            INNER JOIN broker d ON c.broker = d.id
            WHERE a.estado = 4
            AND b.estado = 1 
            AND c.estado > 0 
            GROUP BY a.ot, a.cliente, a.motonave, b.glosapuertoembarque51, d.nombre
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
    

    static public function delete($tabla, $id)
    {
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET estado = 0 WHERE id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        if ($stmt->execute()) {
            $stmt = null;
            return "ok";
        } else {
            return $stmt->errorInfo();
        }
    }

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
        try {
            $pdo->exec("ALTER TABLE $tabla MODIFY cliente VARCHAR(255)");
            $pdo->exec("ALTER TABLE $tabla MODIFY rut_cliente VARCHAR(50)");
        } catch (Exception $e) {
        }
        $stmt = $pdo->prepare("
            INSERT INTO $tabla(booking, estado, prioridad, instructivo, cliente, rut_cliente, motonave, tipoembarque, ot, servicio, cantidad, monto, proveedor, correo,
            rut, banco, tipocuenta, cuenta, tiposervicio, usuario, obs, fechacreacion) 
            VALUES (:booking, :estado, :prioridad, :instructivo, :cliente, :rut_cliente, :motonave, :tipoembarque, :ot, :servicio, :cantidad, :monto, :proveedor, :correo, 
            :rut, :banco, :tipocuenta, :cuenta, :tiposervicio, :usuario, :notas, NOW())
        ");

        $stmt->bindParam(":booking", $datos["booking"], PDO::PARAM_STR);
        $stmt->bindParam(":estado", $datos["estado"], PDO::PARAM_INT);
        $stmt->bindParam(":prioridad", $datos["prioridad"], PDO::PARAM_STR);
        $stmt->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_STR);
        $stmt->bindParam(":cliente", $datos["cliente"], PDO::PARAM_STR);
        $stmt->bindParam(":rut_cliente", $datos["rut_cliente"], PDO::PARAM_STR);
        $stmt->bindParam(":motonave", $datos["motonave"], PDO::PARAM_STR);
        $stmt->bindParam(":tipoembarque", $datos["tipoembarque"], PDO::PARAM_STR);
        $stmt->bindParam(":ot", $datos["ot"], PDO::PARAM_STR);
        $stmt->bindParam(":servicio", $datos["servicio"], PDO::PARAM_STR);
        $stmt->bindParam(":cantidad", $datos["cantidad"], PDO::PARAM_STR);
        $stmt->bindParam(":monto", $datos["monto"], PDO::PARAM_STR);
        $stmt->bindParam(":proveedor", $datos["proveedor"], PDO::PARAM_STR);
        $stmt->bindParam(":correo", $datos["correo"], PDO::PARAM_STR);
        $stmt->bindParam(":rut", $datos["rut"], PDO::PARAM_STR);
        $stmt->bindParam(":banco", $datos["banco"], PDO::PARAM_STR);
        $stmt->bindParam(":tipocuenta", $datos["tipocuenta"], PDO::PARAM_STR);
        $stmt->bindParam(":cuenta", $datos["cuenta"], PDO::PARAM_STR);
        $stmt->bindParam(":tiposervicio", $datos["tiposervicio"], PDO::PARAM_STR);
        $stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_STR);
        $stmt->bindParam(":notas", $datos["notas"], PDO::PARAM_STR);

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
            SELECT c.instructivo, c.booking 
            FROM ot a
            INNER JOIN dus b ON a.id = b.ot AND b.estado > 0
            INNER JOIN dus_exportador c ON b.id = c.instructivo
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
     * Obtiene booking por ID de solicitud
     */
    static public function solicitudesdepagobooking2($tabla, $id)
    {
        $stmt = Conexion::conectar()->prepare("SELECT a.instructivo, a.booking FROM solicitudesdepago a WHERE a.id = :id");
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
            SELECT c.instructivo, c.booking 
            FROM ot a
            INNER JOIN dus b ON a.id = b.ot AND b.estado > 0
            INNER JOIN dus_exportador c ON b.id = c.instructivo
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
     * Obtiene instructivos por ID de solicitud
     */
    static public function solicitudesdepagoinstructivos2($tabla, $id)
    {
        $stmt = Conexion::conectar()->prepare("SELECT a.instructivo, a.booking FROM solicitudesdepago a WHERE a.id = :id");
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
            SELECT a.*, b.booking AS bookingfinal,
                   e.nombre AS nombrebroker, e.id AS idbroker
            FROM solicitudesdepago a
            LEFT JOIN dus_exportador b ON a.instructivo = b.instructivo
            LEFT JOIN dus_encabezado d ON d.instructivo = a.instructivo AND d.estado > 0
            LEFT JOIN broker e ON e.id = d.broker
            WHERE a.ot = :id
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
        $stmt = Conexion::conectar()->prepare("
            SELECT a.*, b.booking AS bookingfinal, c.nombre AS nombrebanco, d.nombre AS nombretipocuenta, e.numero,
                   h.nombre AS nombrebroker, h.id AS idbroker
            FROM solicitudesdepago a
            LEFT JOIN dus_exportador b ON a.instructivo = b.instructivo
            LEFT JOIN proveedores_cuentas e ON e.id = COALESCE(NULLIF(NULLIF(a.cuenta, '0'), ''), (SELECT MIN(pc.id) FROM proveedores_cuentas pc WHERE pc.proveedor = a.proveedor))
            LEFT JOIN bancos c ON c.id = COALESCE(NULLIF(a.banco, 0), e.banco)
            LEFT JOIN tipocuenta d ON d.id = COALESCE(NULLIF(a.tipocuenta, 0), e.tipo)
            LEFT JOIN dus_encabezado g ON g.instructivo = a.instructivo AND g.estado > 0
            LEFT JOIN broker h ON h.id = g.broker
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
     * Obtiene detalle completo para nota de cobro
     */
    static public function solicituddetallenota($tabla, $id)
    {
        $stmt = Conexion::conectar()->prepare("
            SELECT a.*, b.booking AS bookingfinal, c.nombre AS nombrebanco, d.nombre AS nombretipocuenta, e.numero, b.referencia, 
                   f.nombre AS tiposol, g.nombre AS tipserv, h.rut, h.correo AS mailcliente, h.direccion, i.nombre AS comunacliente, h.fono AS fonocliente,
                   de.broker AS broker_id, b.rutexportador AS rutexportador
            FROM solicitudesdepago a
            LEFT JOIN dus_exportador b ON a.instructivo = b.instructivo
            LEFT JOIN proveedores_cuentas e ON e.id = COALESCE(NULLIF(NULLIF(a.cuenta, '0'), ''), (SELECT MIN(pc.id) FROM proveedores_cuentas pc WHERE pc.proveedor = a.proveedor))
            LEFT JOIN bancos c ON c.id = COALESCE(NULLIF(a.banco, 0), e.banco)
            LEFT JOIN tipocuenta d ON d.id = COALESCE(NULLIF(a.tipocuenta, 0), e.tipo)
            LEFT JOIN tiposolicitudpago f ON a.servicio = f.id
            LEFT JOIN tiposervicioproveedores g ON a.tiposervicio = g.id
            LEFT JOIN clientes h ON a.cliente = h.razon
            LEFT JOIN comunas i ON h.comuna = i.id
            LEFT JOIN dus_encabezado de ON de.instructivo = a.instructivo AND de.estado > 0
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
            SELECT a.nombreexportador, b.nombrenave, a.rutexportador, c.id AS idcliente,
                   e.nombre AS nombrebroker, e.id AS idbroker, a.booking
            FROM dus_exportador a
            INNER JOIN dus_documentos_de_transporte b ON a.instructivo = b.instructivo
            INNER JOIN clientes c ON c.rut = a.rutexportador
            LEFT JOIN dus_encabezado d ON d.instructivo = a.instructivo AND d.estado > 0
            LEFT JOIN broker e ON e.id = d.broker
            WHERE a.instructivo = :instructivo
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
