<?php

require_once "conexion.php";

class ModeloDashboardCliente
{

    /**
     * Consulta de datos para el dashboard de cliente exportador
     *
     * @param string|int|null $usuario_id ID del usuario autenticado para aplicar restricciones
     * @param string|array|null $cliente Filtro solicitado de cliente (ID, nombre o giro)
     * @param string $inicio Fecha ETD inicio
     * @param string $fin Fecha ETD fin
     * @return array
     */
    static public function index($usuario_id, $cliente, $inicio, $fin)
    {
        // 1. Obtener restricciones del usuario
        require_once __DIR__ . "/usuarioclientereporte.modelo.php";
        $clientesAutorizados = [];
        if (!empty($usuario_id)) {
            try {
                $clientesAutorizados = ModeloUsuarioClienteReporte::obtenerClientesPorUsuario($usuario_id);
            } catch (Exception $e) {
                // Si falla, se asume que no hay restricciones o se registra el error
            }
        }

        $sql = "SELECT DISTINCT
                    ope.ot,
                    COALESCE(n.nombre, cc.motonave, 'N/A') AS motonave,
                    COALESCE(p.nombre, cc.puertodeembarque, 'N/A') AS puerto_embarque,
                    ope.fechaedt AS etd,
                    cl.nombre as cliente_nombre,
                    dc.cliente as cliente_id
                FROM 
                    ot_puertoembarque ope
                    INNER JOIN ot o ON ope.ot = o.id
                    LEFT JOIN naves n ON o.nave = n.id
                    LEFT JOIN puertos p ON ope.puerto = p.codigo
                    INNER JOIN declaracioncarga dc ON ope.ot = dc.ot AND ope.manifiesto = dc.manifiesto
                    LEFT JOIN controlembarque_cab cc ON dc.id = cc.declarado
                    LEFT JOIN clientes cl ON dc.cliente = cl.id
                WHERE 
                    ope.fechaedt BETWEEN :inicio AND :fin
                    AND ope.estado = 1";

        // 2. Aplicar restricciones de usuario si existen
        if (!empty($usuario_id)) {
            if (!empty($clientesAutorizados)) {
                $inAuthPlaceholders = [];
                foreach ($clientesAutorizados as $k => $c) {
                    $inAuthPlaceholders[] = ":auth_cliente_in_" . $k;
                }
                $sql .= " AND cl.id IN (" . implode(',', $inAuthPlaceholders) . ")";
            } else {
                // FALLO CERRADO: Si el usuario requiere restricción ($usuario_id != null) 
                // pero NO tiene clientes vinculados en la tabla, se fuerza una consulta vacía.
                $sql .= " AND 1 = 0";
            }
        }

        // 3. Aplicar filtro solicitado por el usuario si existe
        if (!empty($cliente)) {
            if (is_array($cliente)) {
                $inPlaceholders = [];
                foreach ($cliente as $k => $c) {
                    $inPlaceholders[] = ":cliente_in_" . $k;
                }
                $sql .= " AND cl.id IN (" . implode(',', $inPlaceholders) . ")";
            } elseif (is_numeric($cliente)) {
                $sql .= " AND cl.id = :cliente_id";
            } else {
                $sql .= " AND (cl.giro = :cliente_giro OR cl.nombre = :cliente_nombre OR cl.razon LIKE :clienteLike)";
            }
        }

        $sql .= " ORDER BY ope.fechaedt DESC, ope.ot DESC";

        $stmt = Conexion::conectar()->prepare($sql);

        $stmt->bindParam(":inicio", $inicio, PDO::PARAM_STR);
        $stmt->bindParam(":fin", $fin, PDO::PARAM_STR);

        // Bindings de restricciones de usuario
        if (!empty($clientesAutorizados)) {
            foreach ($clientesAutorizados as $k => $c) {
                $stmt->bindValue(":auth_cliente_in_" . $k, $c, PDO::PARAM_INT);
            }
        }

        // Bindings de filtro solicitado
        if (!empty($cliente)) {
            if (is_array($cliente)) {
                foreach ($cliente as $k => $c) {
                    $stmt->bindValue(":cliente_in_" . $k, $c, PDO::PARAM_INT);
                }
            } elseif (is_numeric($cliente)) {
                $stmt->bindValue(":cliente_id", $cliente, PDO::PARAM_INT);
            } else {
                $stmt->bindParam(":cliente_giro", $cliente, PDO::PARAM_STR);
                $stmt->bindParam(":cliente_nombre", $cliente, PDO::PARAM_STR);
                $clienteLike = "%" . $cliente . "%";
                $stmt->bindParam(":clienteLike", $clienteLike, PDO::PARAM_STR);
            }
        }

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
}
