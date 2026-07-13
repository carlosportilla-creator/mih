<?php

declare(strict_types=1);

require_once __DIR__ . '/../../bootstrap_local.php';
require_once __DIR__ . '/../../TestBase.php';

use App\Controllers\TipoDocumentoPagoController;
require_once __DIR__ . '/../../../controlador/Tipodocumentopago.php';

class TipoDocumentoPagoMigracionTest extends TestBase
{
    public function __construct()
    {
        parent::__construct();
    }

    public function runTests(): void
    {
        echo "========================================\n";
        echo "Iniciando Pruebas de Migración V2: TipoDocumentoPago\n";
        echo "========================================\n";

        $this->startTransaction();
        try {
            $this->testIndexEquivalence();
            echo "✅ SUCCESS: Las pruebas pasaron correctamente.\n";
        } catch (Exception $e) {
            echo "❌ FAILED: " . $e->getMessage() . "\n";
        } finally {
            $this->rollBack();
        }
    }

    private function testIndexEquivalence(): void
    {
        echo "[1] Probando equivalencia del método index()...\n";
        
        $inicioV1 = hrtime(true);
        ob_start();
        $controllerV1 = new \Tipodocumentopago();
        $controllerV1->index();
        $responseV1 = json_decode(ob_get_clean(), true);
        $finV1 = hrtime(true);

        $inicioV2 = hrtime(true);
        ob_start();
        $controllerV2 = new TipoDocumentoPagoController();
        $controllerV2->index();
        $responseV2 = json_decode(ob_get_clean(), true);
        $finV2 = hrtime(true);

        $timeV1 = ($finV1 - $inicioV1) / 1e6; // ms
        $timeV2 = ($finV2 - $inicioV2) / 1e6; // ms
        
        echo "    - Tiempo V1: " . number_format($timeV1, 2) . " ms\n";
        echo "    - Tiempo V2 (Eloquent): " . number_format($timeV2, 2) . " ms\n";
        
        if (!isset($responseV2['detalle'])) {
             throw new Exception("La respuesta V2 no tiene el nodo 'detalle' o falló la ejecución.");
        }

        $countV1 = count($responseV1);
        $countV2 = count($responseV2['detalle']);
        
        if ($countV1 !== $countV2) {
            throw new Exception("Discrepancia en cantidad de registros index(). V1: $countV1, V2: $countV2");
        }

        echo "    - Cantidad de registros coinciden ($countV1).\n";
    }
}

$test = new TipoDocumentoPagoMigracionTest();
$test->runTests();
