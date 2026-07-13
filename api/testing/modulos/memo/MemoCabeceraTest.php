<?php
require_once __DIR__ . '/../../TestBase.php';
require_once __DIR__ . '/../../../modelo/memo.modelo.php';
require_once __DIR__ . '/../../../modelo/conexion.php';

class MemoCabeceraTest extends TestBase {
    
    public function runTests() {
        $this->logResult("Iniciando Pruebas de Cabecera Memo (100 operaciones mezcladas)", true);
        
        $pdo = Conexion::conectar();
        
        // Obtener memos con broker
        $stmt = $pdo->prepare("SELECT DISTINCT n.memo FROM notadecobro n LEFT JOIN solicitudesdepago b ON n.id = b.notadecobro LEFT JOIN dus_encabezado de ON b.instructivo = de.instructivo WHERE n.memo > 0 AND de.broker IS NOT NULL AND de.broker != 0 LIMIT 50");
        $stmt->execute();
        $memosBroker = $stmt->fetchAll(PDO::FETCH_COLUMN);

        // Obtener memos directos
        $stmt = $pdo->prepare("SELECT DISTINCT n.memo FROM notadecobro n LEFT JOIN solicitudesdepago b ON n.id = b.notadecobro LEFT JOIN dus_encabezado de ON b.instructivo = de.instructivo WHERE n.memo > 0 AND (de.broker IS NULL OR de.broker = 0) LIMIT 50");
        $stmt->execute();
        $memosDirectos = $stmt->fetchAll(PDO::FETCH_COLUMN);

        $todosLosMemos = array_merge($memosBroker, $memosDirectos);
        shuffle($todosLosMemos); // Mezclar brokers y directos
        
        $exitos = 0;
        $errores = 0;

        foreach ($todosLosMemos as $memoId) {
            $datos_memo = ["memo" => $memoId];
            
            // Probar obtnotasmemo
            $notas = ModeloMemo::obtnotasmemo("notadecobro", $datos_memo);
            
            if (!empty($notas) && is_array($notas) && !isset($notas['status'])) {
                // Verificar que rutexportador o rut_cliente exista
                $primera = $notas[0];
                if (isset($primera['rutexportador']) || isset($primera['rut_cliente'])) {
                    $this->logResult("Memo $memoId (Broker: {$primera['broker_id']}) -> RUT capturado correctamente.", true);
                    $exitos++;
                } else {
                    $this->logResult("Memo $memoId falló: Faltan campos de cliente en Notas", false);
                    $errores++;
                }
            } else {
                // No hay notas validas, probar facturas
                $facturas = ModeloMemo::obtfacturasmemo("liquidado", $datos_memo);
                if (!empty($facturas) && is_array($facturas) && !isset($facturas['status'])) {
                    $primera = $facturas[0];
                    if (isset($primera['rutexportador']) || isset($primera['rut_cliente'])) {
                        $this->logResult("Memo $memoId (Broker: {$primera['broker_id']}) -> RUT capturado correctamente.", true);
                        $exitos++;
                    } else {
                        $this->logResult("Memo $memoId falló: Faltan campos de cliente en Facturas", false);
                        $errores++;
                    }
                }
            }
        }

        $this->logResult("Pruebas completadas. Éxitos: $exitos. Errores: $errores.", $errores === 0);
    }
}

$test = new MemoCabeceraTest();
$test->runTests();
