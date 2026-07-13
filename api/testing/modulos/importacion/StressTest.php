<?php

require_once __DIR__ . '/../../TestBase.php';
require_once __DIR__ . '/../../../controlador/Proformas.php';
require_once __DIR__ . '/../../../modelo/proformas.modelo.php';
require_once __DIR__ . '/../../../controlador/Importacion.php';
require_once __DIR__ . '/../../../modelo/importacion.modelo.php';

class ImportacionStressTest extends TestBase {

    public function run() {
        echo "========================================\n";
        echo "🚀 Iniciando Stress Test: Flujo Proforma -> Importación\n";
        echo "========================================\n\n";

        $iterations = 1000;
        $successCount = 0;
        $errorCount = 0;
        
        $this->startClock();

        $proformasCtrl = new Proformas();
        $importacionCtrl = new Importacion();

        for ($i = 1; $i <= $iterations; $i++) {
            // 1. Crear Proforma
            $proformaData = [
                'cliente_id' => 1, // ID Cliente de prueba
                'fecha_emision' => date('Y-m-d'),
                'moneda_id' => 1, // USD
                'valor_total' => 1000.50 + $i,
                'estado' => 'Aceptada', // Creamos aceptada para ir directo a la importación
                'notas' => "Proforma Test Iteración $i"
            ];
            
            // Forzamos creación directa en Modelo para mayor velocidad en el test (o usamos controlador)
            // Ya que el controlador de Proformas v1 suele leer de $_POST o usar su propia validación.
            $codigo = "PRF-TEST-" . time() . "-" . $i;
            $stmt = Conexion::conectar()->prepare("INSERT INTO impo_proformas (codigo, cliente_id, fecha_emision, moneda_id, valor_total, estado) VALUES (:codigo, :cliente_id, :fecha_emision, :moneda_id, :valor_total, :estado)");
            $stmt->bindParam(":codigo", $codigo, PDO::PARAM_STR);
            $stmt->bindParam(":cliente_id", $proformaData["cliente_id"], PDO::PARAM_INT);
            $stmt->bindParam(":fecha_emision", $proformaData["fecha_emision"], PDO::PARAM_STR);
            $stmt->bindParam(":moneda_id", $proformaData["moneda_id"], PDO::PARAM_INT);
            $stmt->bindParam(":valor_total", $proformaData["valor_total"], PDO::PARAM_STR);
            $stmt->bindParam(":estado", $proformaData["estado"], PDO::PARAM_STR);
            
            if ($stmt->execute()) {
                $proformaId = Conexion::conectar()->lastInsertId();
                $stmt->closeCursor();

                // 2. Crear Importación con el payload que ahora sí incluye proforma_id
                $importacionPayload = [
                    "rut_importador" => 1, // Mismo que la proforma
                    "eta_fecha" => date('Y-m-d', strtotime('+15 days')),
                    "semana_planificacion" => date('W'),
                    "estado_operativo" => "En tránsito",
                    "proforma_id" => $proformaId,
                    "tema_regulatorio_id" => 1, // Test
                    "agente_aduana_id" => 1,
                    "numero_di" => "DI-TEST-$i",
                    "proveedor_id" => 1,
                    "numero_invoice" => "INV-TEST-$i",
                    "moneda_id" => 1,
                    "valor_total" => $proformaData["valor_total"],
                    "valor_fob" => $proformaData["valor_total"],
                    "consignante" => "Consignante Test $i",
                    "tipo_documento_transporte" => 1,
                    "numero_documento_transporte" => "BL-TEST-$i",
                    "tiene_poliza" => 0,
                    "valor_prima" => 0,
                    "estado_pago" => "Pendiente",
                    "tributos_iva" => 0,
                    "tributos_derechos" => 0,
                    "usuario_creacion" => 1,
                    "usuario" => 1
                ];

                $response = $this->callControllerMethod($importacionCtrl, 'create', $importacionPayload);

                if (isset($response['status']) && $response['status'] == 200) {
                    $successCount++;
                } else {
                    $errorCount++;
                    if ($i <= 5) {
                        $this->logResult("Iteración $i falló: " . json_encode($response), false);
                    }
                }
            } else {
                $errorCount++;
                if ($i <= 5) {
                    $this->logResult("Iteración $i falló al crear Proforma", false);
                }
            }

            if ($i % 100 == 0) {
                echo "⏳ Procesadas $i / $iterations iteraciones...\n";
            }
        }

        $time = $this->stopClock();

        echo "\n========================================\n";
        echo "📊 Resultados del Stress Test ($iterations iteraciones)\n";
        echo "========================================\n";
        echo "✅ Éxitos: $successCount\n";
        echo "❌ Errores: $errorCount\n";
        echo "⏱️ Tiempo total: {$time} segundos\n";
        echo "🏎️ Rendimiento: " . round($iterations / $time, 2) . " req/segundo\n";
        echo "========================================\n\n";

        if ($errorCount === 0) {
            $this->logResult("STRESS TEST APROBADO: La base de datos y la validación soportaron la carga sin pérdida de la relación.", true);
        } else {
            $this->logResult("STRESS TEST FALLIDO: Hubo errores durante el procesamiento.", false);
        }
    }
}

// Ejecutar el test
$test = new ImportacionStressTest();
$test->run();
