<?php

require_once "conexion.php";

class ModeloDashboardOperaciones
{
    static public function index()
    {
        $pdo = Conexion::conectar();
        $response = array(
            "borradores" => 0,
            "legalizados_mes" => 0,
            "rechazados" => 0
        );

        // 1. DUS Borradores / Pendientes (status_proceso < 2)
        $stmt1 = $pdo->prepare("SELECT count(*) as total FROM dus_encabezado WHERE status_proceso IN (0,1)");
        if ($stmt1->execute()) {
            $row1 = $stmt1->fetch();
            $response["borradores"] = $row1["total"];
        }

        // 2. DUS Legalizados (Mes) (status_proceso = 20)
        $stmt2 = $pdo->prepare("SELECT count(*) as total FROM dus_encabezado WHERE status_proceso = 20 AND fechaleg IS NOT NULL AND MONTH(STR_TO_DATE(fechaleg, '%Y-%m-%d')) = MONTH(CURRENT_DATE()) AND YEAR(STR_TO_DATE(fechaleg, '%Y-%m-%d')) = YEAR(CURRENT_DATE())");
        if ($stmt2->execute()) {
            $row2 = $stmt2->fetch();
            $response["legalizados_mes"] = $row2["total"];
        }

        // 3. DUS Rechazados/Alertas (status_proceso = 3)
        $stmt3 = $pdo->prepare("SELECT count(*) as total FROM dus_encabezado WHERE status_proceso = 3");
        if ($stmt3->execute()) {
            $row3 = $stmt3->fetch();
            $response["rechazados"] = $row3["total"];
        }

        return $response;
    }
}
