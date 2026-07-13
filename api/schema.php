<?php
require_once "testing/bootstrap_local.php";
$tablas = ["impo_expediente", "impo_logistica", "impo_solicitud_pago", "ot", "naves"];
foreach ($tablas as $t) {
    try {
        $stmt = Conexion::conectar()->prepare("DESCRIBE $t");
        $stmt->execute();
        $res = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo "--- $t ---\n";
        foreach ($res as $r) {
            echo $r['Field'] . " " . $r['Type'] . "\n";
        }
        echo "\n";
    } catch(Exception $e) { echo $e->getMessage() . "\n"; }
}
