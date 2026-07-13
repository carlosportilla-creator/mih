<?php
require_once __DIR__ . '/../../../utils/Token.php';
require_once __DIR__ . '/../../TestBase.php';

class CheckOT358 extends TestBase
{
    public function run()
    {
        $db = Conexion::conectar();
        $stmt = $db->prepare("SELECT id, ot, cliente, notadecobro, estado FROM solicitudesdepago WHERE ot = 358");
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "=== SOLICITUDES DE PAGO PARA OT 358 ===\n";
        foreach ($rows as $row) {
            echo "ID: {$row['id']} | OT: {$row['ot']} | Cliente: {$row['cliente']} | Nota: {$row['notadecobro']} | Estado: {$row['estado']}\n";
        }
        
        // Also run the obtsolicitudesdepago query for OT 358
        $stmt2 = $db->prepare("
            SELECT 
                a.id AS ot,
                COALESCE(sp.cantidad, 0) AS cantidad,
                COALESCE(sp.pendientes, 0) AS pendientes
            FROM ot a
            LEFT JOIN (
                SELECT ot, 
                       COUNT(*) AS cantidad,
                       SUM(IF(estado = 4 AND (notadecobro = 0 OR notadecobro IS NULL), 1, 0)) AS pendientes
                FROM solicitudesdepago
                WHERE estado IN (1,2,3,4)
                GROUP BY ot
            ) sp ON a.id = sp.ot
            WHERE a.id = 358
        ");
        $stmt2->execute();
        $res = $stmt2->fetch(PDO::FETCH_ASSOC);
        echo "=== RESULTADO DE LA QUERY INDEX PARA OT 358 ===\n";
        print_r($res);
    }
}

$test = new CheckOT358();
$test->run();
