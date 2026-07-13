<?php

require_once "conexion.php";

class ModeloProformas {

    /*=============================================
    MOSTRAR PROFORMAS
    =============================================*/
    static public function show($item, $valor) {
        if ($item != null) {
            $stmt = Conexion::conectar()->prepare("SELECT p.*, c.nombre as cliente, m.codigo as simbolo 
                                                   FROM impo_proformas p 
                                                   LEFT JOIN clientes c ON p.cliente_id = c.id 
                                                   LEFT JOIN monedas m ON p.moneda_id = m.id 
                                                   WHERE p.$item = :$item");
            $stmt->bindParam(":" . $item, $valor, PDO::PARAM_STR);
            $stmt->execute();
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            $stmt->closeCursor();
            return $resultado;
        } else {
            $stmt = Conexion::conectar()->prepare("SELECT p.*, c.nombre as cliente, m.codigo as simbolo 
                                                   FROM impo_proformas p 
                                                   INNER JOIN clientes c ON p.cliente_id = c.id
                                                   INNER JOIN monedas m ON p.moneda_id = m.id
                                                   ORDER BY p.id DESC");
            $stmt->execute();
            $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $stmt->closeCursor();
            return $resultado;
        }
    }

    /*=============================================
    OBTENER PROFORMAS APROBADAS Y DISPONIBLES
    =============================================*/
    static public function obtenerAprobadasDisponibles() {
        $stmt = Conexion::conectar()->prepare("SELECT p.*, c.nombre as cliente 
                                               FROM impo_proformas p 
                                               LEFT JOIN clientes c ON p.cliente_id = c.id 
                                               WHERE p.estado = 'Aceptada'");
        $stmt->execute();
        $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stmt->closeCursor();
        return $resultado;
    }

    /*=============================================
    GENERAR CODIGO CORRELATIVO
    =============================================*/
    static public function generarCodigo() {
        $stmt = Conexion::conectar()->prepare("SELECT codigo FROM impo_proformas ORDER BY id DESC LIMIT 1");
        $stmt->execute();
        $ultimo = $stmt->fetch(PDO::FETCH_ASSOC);
        $stmt->closeCursor();

        if (!$ultimo) {
            return 'PRF-0001';
        } else {
            $numero = (int) substr($ultimo["codigo"], 4);
            $numero++;
            return 'PRF-' . str_pad($numero, 4, "0", STR_PAD_LEFT);
        }
    }

    /*=============================================
    CREAR PROFORMA
    =============================================*/
    static public function create($datos) {
        $pdo = Conexion::conectar();

        // Check Idempotencia: Evitar dobles clicks desde el frontend (misma proforma en los últimos 5 segundos)
        $stmtCheck = $pdo->prepare("SELECT id FROM impo_proformas WHERE cliente_id = :cliente_id AND valor_total = :valor_total AND creado_por = :creado_por AND creado_en > (NOW() - INTERVAL 5 SECOND) LIMIT 1");
        $stmtCheck->bindParam(":cliente_id", $datos["cliente_id"], PDO::PARAM_INT);
        $stmtCheck->bindParam(":valor_total", $datos["valor_total"], PDO::PARAM_STR);
        $stmtCheck->bindParam(":creado_por", $datos["usuario"], PDO::PARAM_INT);
        $stmtCheck->execute();
        if ($stmtCheck->fetch()) {
            $stmtCheck->closeCursor();
            throw new Exception("Se ha detectado una creación duplicada. Por favor, espera unos segundos antes de intentar nuevamente.");
        }
        $stmtCheck->closeCursor();

        $codigo = self::generarCodigo();
        $stmt = $pdo->prepare("INSERT INTO impo_proformas (codigo, cliente_id, consignante, moneda_id, valor_total, fecha_emision, estado, observaciones, creado_por) VALUES (:codigo, :cliente_id, :consignante, :moneda_id, :valor_total, :fecha_emision, 'Borrador', :observaciones, :creado_por)");

        $stmt->bindParam(":codigo", $codigo, PDO::PARAM_STR);
        $stmt->bindParam(":cliente_id", $datos["cliente_id"], PDO::PARAM_INT);
        $stmt->bindParam(":consignante", $datos["consignante"], PDO::PARAM_STR);
        $stmt->bindParam(":moneda_id", $datos["moneda_id"], PDO::PARAM_INT);
        $stmt->bindParam(":valor_total", $datos["valor_total"], PDO::PARAM_STR);
        $stmt->bindParam(":fecha_emision", $datos["fecha_emision"], PDO::PARAM_STR);
        $stmt->bindParam(":observaciones", $datos["observaciones"], PDO::PARAM_STR);
        $stmt->bindParam(":creado_por", $datos["usuario"], PDO::PARAM_INT);

        if ($stmt->execute()) {
            $id = $pdo->lastInsertId();
            $stmt->closeCursor();
            return $id;
        } else {
            $err = $stmt->errorInfo();
            $stmt->closeCursor();
            throw new Exception("Error al guardar proforma: " . $err[2]);
        }
    }

    /*=============================================
    EDITAR PROFORMA
    =============================================*/
    static public function update($datos) {
        $stmt = Conexion::conectar()->prepare("UPDATE impo_proformas SET cliente_id = :cliente_id, consignante = :consignante, moneda_id = :moneda_id, valor_total = :valor_total, fecha_emision = :fecha_emision, observaciones = :observaciones WHERE id = :id");

        $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);
        $stmt->bindParam(":cliente_id", $datos["cliente_id"], PDO::PARAM_INT);
        $stmt->bindParam(":consignante", $datos["consignante"], PDO::PARAM_STR);
        $stmt->bindParam(":moneda_id", $datos["moneda_id"], PDO::PARAM_INT);
        $stmt->bindParam(":valor_total", $datos["valor_total"], PDO::PARAM_STR);
        $stmt->bindParam(":fecha_emision", $datos["fecha_emision"], PDO::PARAM_STR);
        $stmt->bindParam(":observaciones", $datos["observaciones"], PDO::PARAM_STR);

        if ($stmt->execute()) {
            $stmt->closeCursor();
            return "ok";
        } else {
            $err = $stmt->errorInfo();
            $stmt->closeCursor();
            throw new Exception("Error al actualizar proforma: " . $err[2]);
        }
    }

    /*=============================================
    CAMBIAR ESTADO PROFORMA
    =============================================*/
    static public function updateEstado($id, $estado) {
        $stmt = Conexion::conectar()->prepare("UPDATE impo_proformas SET estado = :estado WHERE id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->bindParam(":estado", $estado, PDO::PARAM_STR);

        if ($stmt->execute()) {
            $stmt->closeCursor();
            return "ok";
        } else {
            $err = $stmt->errorInfo();
            $stmt->closeCursor();
            throw new Exception("Error al actualizar estado proforma: " . $err[2]);
        }
    }
}
