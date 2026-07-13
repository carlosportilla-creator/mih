<?php
require_once __DIR__ . '/../../bootstrap_local.php';
require_once __DIR__ . '/../../TestBase.php';
require_once __DIR__ . '/../../../modelo/libro_circunstanciado.modelo.php';
require_once __DIR__ . '/../../../modelo/avisos.modelo.php';

class LibroCircunstanciadoTest extends TestBase {
    
    public function __construct() {
        parent::__construct();
    }
    
    public function testResumenEstadistico() {
        echo "\n=== Test: Resumen Estadístico ===\n";
        
        try {
            // Ejecutamos la consulta
            $resumen = ModeloLibroCircunstanciado::obtenerResumenLibro();
            
            if ($resumen) {
                echo "✅ SUCCESS: Se obtuvo el resumen correctamente.\n";
                echo "Total Registros: " . $resumen->total_registros . "\n";
                echo "Total AT: " . $resumen->total_at . "\n";
                echo "Total AT Zarpados: " . $resumen->total_at_zarpados . "\n";
                echo "Total LEG: " . $resumen->total_leg . "\n";
            } else {
                echo "❌ FAILED: El resumen retornó vacío.\n";
            }
            
            // Validación de integridad
            // El total de registros no debe inflarse artificialmente y debe excluir los anulados (status = 4) de los contadores activos
            $sqlCheck = "SELECT COUNT(*) as real_count FROM dus a 
                         INNER JOIN dus_encabezado b ON a.id = b.instructivo 
                         WHERE a.estado IN (1, 2) AND a.status != 4 AND b.aduanadespacho IS NOT NULL AND b.aduanadespacho != ''";
            
            $stmt = Conexion::conectar()->prepare($sqlCheck);
            $stmt->execute();
            $realCount = $stmt->fetch(PDO::FETCH_OBJ)->real_count;
            
            if ($resumen->total_registros == $realCount) {
                echo "✅ SUCCESS: El total de registros coincide con la base real ($realCount).\n";
            } else {
                echo "❌ FAILED: Producto cartesiano detectado. El resumen dice {$resumen->total_registros}, pero la base tiene $realCount.\n";
            }

        } catch (Exception $e) {
            echo "❌ FAILED: Ocurrió una excepción - " . $e->getMessage() . "\n";
        }
    }

    public function testAnuladosYFiltros() {
        echo "\n=== Test: DUS Anulados y Filtros ===\n";
        
        try {
            // 1. Obtener todos los registros y validar que existan anulados con estado 'ANULADO'
            $datos = ModeloLibroCircunstanciado::obtenerLibroCircunstanciado();
            $cantAnulados = 0;
            foreach ($datos as $reg) {
                if ($reg->Estado === 'ANULADO') {
                    $cantAnulados++;
                }
            }
            echo "Se encontraron $cantAnulados DUS con Estado 'ANULADO' en la consulta general.\n";
            
            // 2. Filtrar explícitamente por 'ANULADO'
            $datosFiltrados = ModeloLibroCircunstanciado::obtenerLibroCircunstanciado(null, null, ['estado' => 'ANULADO']);
            $todosAnulados = true;
            foreach ($datosFiltrados as $reg) {
                if ($reg->Estado !== 'ANULADO') {
                    $todosAnulados = false;
                }
            }
            
            if ($todosAnulados && count($datosFiltrados) > 0) {
                echo "✅ SUCCESS: El filtro 'ANULADO' retornó únicamente registros anulados (" . count($datosFiltrados) . ").\n";
            } else if (count($datosFiltrados) === 0) {
                echo "ℹ️ INFO: No hay DUS anulados en la base de datos de prueba, pero el filtro corrió sin errores.\n";
            } else {
                echo "❌ FAILED: El filtro 'ANULADO' retornó registros con otros estados.\n";
            }
            
        } catch (Exception $e) {
            echo "❌ FAILED: Ocurrió una excepción en testAnuladosYFiltros - " . $e->getMessage() . "\n";
        }
    }

    public function testDUSPendientesLegalizar() {
        echo "\n=== Test: DUS Pendientes por Legalizar (Aviso 10) ===\n";
        
        try {
            $pendientes = ModeloAvisos::obtenerDUSPendientesLegalizar();
            echo "Total DUS pendientes encontrados (plazo <= 10 días): " . count($pendientes) . "\n";
            
            $valid = true;
            foreach ($pendientes as $p) {
                if ((int)$p->DiasPorVencer > 10) {
                    $valid = false;
                    echo "❌ Error: DUS {$p->DUS} tiene {$p->DiasPorVencer} días por vencer (mayor a 10).\n";
                }
            }
            
            if ($valid) {
                echo "✅ SUCCESS: Todos los DUS devueltos tienen un plazo restante menor o igual a 10 días.\n";
            } else {
                echo "❌ FAILED: Se retornaron registros fuera del rango de plazo (<= 10 días).\n";
            }
            
        } catch (Exception $e) {
            echo "❌ FAILED: Ocurrió una excepción en testDUSPendientesLegalizar - " . $e->getMessage() . "\n";
        }
    }
}

// Ejecutar pruebas
$test = new LibroCircunstanciadoTest();
$test->testResumenEstadistico();
$test->testAnuladosYFiltros();
$test->testDUSPendientesLegalizar();
