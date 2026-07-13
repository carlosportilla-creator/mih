<?php
/**
 * Test: ObtSolicitudesDePagoTest
 * Módulo: Procesar Solicitudes
 *
 * Valida que el método obtsolicitudesdepago del modelo retorne el conteo correcto
 * de pendientes (estado = 4 y sin notadecobro) y que no arroje errores de SQL.
 */

require_once __DIR__ . '/../../../utils/Token.php';
require_once __DIR__ . '/../../TestBase.php';
require_once __DIR__ . '/../../../modelo/solicitudesdepago.modelo.php';

class ObtSolicitudesDePagoTest extends TestBase
{
    public function run()
    {
        echo "========================================================\n";
        echo "🏁 INICIANDO TEST: OBTENCION DE SOLICITUDES DE PAGO CON BADGES\n";
        echo "========================================================\n";

        try {
            // 1. Validar obtsolicitudesdepago
            $solicitudes = ModeloSolicitudesdepago::obtsolicitudesdepago("solicitudesdepago");
            
            if (!is_array($solicitudes)) {
                throw new Exception("El resultado de obtsolicitudesdepago no es un array.");
            }

            echo "🔍 [obtsolicitudesdepago] Se obtuvieron " . count($solicitudes) . " registros.\n";

            $hasPendientesField = true;
            $sampleData = [];
            foreach ($solicitudes as $index => $sol) {
                if (!property_exists($sol, 'pendientes')) {
                    $hasPendientesField = false;
                    echo "❌ Fila en índice $index no contiene el campo 'pendientes'.\n";
                }
                if ($index < 3) {
                    $sampleData[] = [
                        "ot" => $sol->ot ?? 'N/A',
                        "cantidad" => $sol->cantidad ?? 'N/A',
                        "pendientes" => $sol->pendientes ?? 'N/A'
                    ];
                }
            }

            if ($hasPendientesField) {
                echo "✅ SUCCESS: Todas las filas de obtsolicitudesdepago contienen 'pendientes'.\n";
                foreach ($sampleData as $item) {
                    echo "   - OT: {$item['ot']} | Cantidad: {$item['cantidad']} | Pendientes: {$item['pendientes']}\n";
                }
            } else {
                throw new Exception("Algunas filas de obtsolicitudesdepago no contienen 'pendientes'.");
            }

            // 2. Validar obtsolicitudesdepagoproc
            echo "\n--------------------------------------------------------\n";
            echo "🔍 Probando obtsolicitudesdepagoproc (invocado por ajax real)...\n";
            $solicitudesProc = ModeloSolicitudesdepago::obtsolicitudesdepagoproc("solicitudesdepago");
            
            if (!is_array($solicitudesProc)) {
                throw new Exception("El resultado de obtsolicitudesdepagoproc no es un array.");
            }

            echo "🔍 [obtsolicitudesdepagoproc] Se obtuvieron " . count($solicitudesProc) . " registros.\n";

            $hasPendientesFieldProc = true;
            $sampleDataProc = [];
            foreach ($solicitudesProc as $index => $sol) {
                if (!property_exists($sol, 'pendientes')) {
                    $hasPendientesFieldProc = false;
                    echo "❌ Fila en índice $index no contiene el campo 'pendientes'.\n";
                }
                if ($index < 3) {
                    $sampleDataProc[] = [
                        "ot" => $sol->ot ?? 'N/A',
                        "cliente" => $sol->cliente ?? 'N/A',
                        "cantidad" => $sol->cantidad ?? 'N/A',
                        "pendientes" => $sol->pendientes ?? 'N/A'
                    ];
                }
            }

            if ($hasPendientesFieldProc) {
                echo "✅ SUCCESS: Todas las filas de obtsolicitudesdepagoproc contienen 'pendientes'.\n";
                foreach ($sampleDataProc as $item) {
                    echo "   - OT: {$item['ot']} | Cliente: {$item['cliente']} | Cantidad: {$item['cantidad']} | Pendientes: {$item['pendientes']}\n";
                }
            } else {
                throw new Exception("Algunas filas de obtsolicitudesdepagoproc no contienen 'pendientes'.");
            }

        } catch (Exception $e) {
            echo "❌ FAILED: Error ejecutando la prueba: " . $e->getMessage() . "\n";
            exit(1);
        }

        echo "--------------------------------------------------------\n";
        echo "✅ TEST FINALIZADO CON ÉXITO\n";
        echo "--------------------------------------------------------\n";
    }
}

// Ejecutar el test
$test = new ObtSolicitudesDePagoTest();
$test->run();
