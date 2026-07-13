<?php

require_once "conexion.php";

class ModeloDashboardCliente
{

    /**
     * Consulta de datos para el dashboard de cliente exportador
     *
     * @param string $cliente Nombre del cliente (DDC por defecto)
     * @param string $inicio Fecha ETD inicio
     * @param string $fin Fecha ETD fin
     * @return array
     */
    static public function index($cliente, $inicio, $fin)
    {
        $sql = "SELECT DISTINCT
                    ope.ot,
                    cc.motonave,
                    p.nombre AS puerto_embarque,
                    ope.fechaedt AS etd
                FROM 
                    ot_puertoembarque ope
                    INNER JOIN puertos p ON ope.puerto = p.id
                    INNER JOIN declaracioncarga dc ON ope.ot = dc.ot AND ope.manifiesto = dc.manifiesto
                    INNER JOIN controlembarque_cab cc ON dc.id = cc.declarado
                    INNER JOIN clientes cl ON dc.cliente = cl.id
                WHERE 
                    (cl.giro = :cliente OR cl.nombre = :cliente OR cl.razon LIKE :clienteLike)
                    AND ope.fechaedt BETWEEN :inicio AND :fin
                    AND ope.estado = 1
                    AND cc.estado > 0
                ORDER BY 
                    ope.fechaedt DESC,
                    ope.ot DESC";

        $stmt = Conexion::conectar()->prepare($sql);

        $clienteLike = "%" . $cliente . "%";
        $stmt->bindParam(":cliente", $cliente, PDO::PARAM_STR);
        $stmt->bindParam(":clienteLike", $clienteLike, PDO::PARAM_STR);
        $stmt->bindParam(":inicio", $inicio, PDO::PARAM_STR);
        $stmt->bindParam(":fin", $fin, PDO::PARAM_STR);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
}
