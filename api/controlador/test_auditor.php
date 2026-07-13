<?php

declare(strict_types=1);

require_once 'SoftlandExportController.php';

echo "--- Auditoría de Transformación (Datos Simulados) ---\n";

$controller = new SoftlandExportController();

// Simulamos los objetos que retornaría ModeloLiquidacion::obtliquidacionfinal
$record1 = new stdClass();
$record1->factura = "1001";
$record1->fechaedt = "2026-03-02";
$record1->referencia = "Ref-Embarque-01";
$record1->nombreexportador = "EXPORTADORA MIH LTDA";
$record1->nombrenave = "MSC FLAVIA";
$record1->codigo_producto = "PROD-100";
$record1->cantidad = 500;

$record2 = new stdClass();
$record2->factura = "1002";
$record2->fechaedt = "02-03-2026"; // Formato incorrecto para PHP strtotime pero pasará al transformador
$record2->referencia = "Ref-Embarque-02";
$record2->nombreexportador = "CLIENTE INTERNACIONAL S.A.";
$record2->nombrenave = "MAERSK LINE";
// Missing some fields to test robustness

$controller->setMockData([$record1, $record2]);

try {
    $result = $controller->auditLiquidacion(1);

    echo "Estado: " . $result['status'] . "\n";
    echo "Mensaje: " . $result['message'] . "\n";
    echo "Filas Procesadas: " . $result['processed_rows'] . "\n";
    echo "Filas Inválidas: " . $result['invalid_rows'] . "\n";

    if (!empty($result['errors'])) {
        echo "\nDetalle de Errores:\n";
        foreach ($result['errors'] as $error) {
            echo sprintf(
                "Fila %d, Col %d (%s): %s\n",
                $error['fila'],
                $error['columna'],
                $error['campo'],
                $error['motivo']
            );
        }
    } else {
        echo "\n✅ Mapeo y validación completados sin errores.\n";
    }
} catch (Exception $e) {
    echo "❌ Fallo en ejecución: " . $e->getMessage() . "\n";
}
