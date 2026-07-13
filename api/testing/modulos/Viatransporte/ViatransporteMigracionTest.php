<?php

declare(strict_types=1);

require_once __DIR__ . '/../../bootstrap_local.php';
require_once __DIR__ . '/../../TestBase.php';

use App\Controllers\ViaTransporteController;

class ViaTransporteMigracionTest extends TestBase
{
    public function run(): void
    {
        echo "Iniciando test de migración para ViaTransporte...\n";
        
        $this->startTransaction();

        try {
            $t0 = hrtime(true);
            
            // Invocar V2
            ob_start();
            $controladorV2 = new ViaTransporteController();
            $controladorV2->index([], null); 
            $v2Output = ob_get_clean();
            $t1 = hrtime(true);

            // Comparar
            echo "V2 Time: " . (($t1 - $t0) / 1e6) . " ms\n";
            
            if (empty($v2Output)) {
                throw new \Exception("El endpoint index() devolvió vacío.");
            }

            echo "✅ SUCCESS: El controlador V2 (index) responde sin errores.\n";
            
        } catch (\Throwable $e) {
            echo "❌ FAILED: " . $e->getMessage() . "\n";
            echo $e->getTraceAsString() . "\n";
        } finally {
            $this->rollBack();
        }
    }
}

$test = new ViaTransporteMigracionTest();
$test->run();
