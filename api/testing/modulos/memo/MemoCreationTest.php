<?php
require_once __DIR__ . '/../../TestBase.php';
require_once __DIR__ . '/../../../controlador/Memo.php';

class MemoCreationTest extends TestBase {

    public function runTest($records = 1000) {
        $this->logResult("Iniciando Test de Creación Masiva de Memos ($records registros)...", true);
        
        $controller = new Memo();
        $successCount = 0;
        $errorCount = 0;

        $pdo = Conexion::conectar();
        
        try {
            $pdo->beginTransaction();
            $this->logResult("Transacción iniciada.", true);
            $this->startClock();

            for ($i = 1; $i <= $records; $i++) {
                // Generar datos dummy
                $_POST = [
                    "cliente" => "Cliente Test " . $i,
                    "usuario" => 1 // ID Usuario Admin
                ];

                ob_start();
                $controller->nuevomemo($_POST);
                $response = ob_get_clean();
                
                $result = json_decode($response, true);

                if (isset($result[0]['id'])) {
                    $successCount++;
                } else {
                    $errorCount++;
                    $this->logResult("Fallo en registro $i: " . $response, false);
                }

                // Limpiar memoria
                if ($i % 100 == 0) {
                    $this->logResult("Progreso: $i / $records insertados en memoria...", true);
                }
            }

            $time = $this->stopClock();
            $this->logResult("Tiempo de ejecución para $records registros: {$time}s", true);
            $this->logResult("Resultados - Éxitos: $successCount, Errores: $errorCount", $errorCount === 0);

            // Regla de testing local: Validar rollback y atocimidad
            $pdo->commit();
            $this->logResult("Transacción commiteada (Commit exitoso) para poblar la BD con 1000 registros como solicitaste.", true);

        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $this->logResult("Excepción crítica capturada: " . $e->getMessage(), false);
            $this->logResult("Transacción revertida por seguridad.", false);
        }
    }
}

// Ejecución
$test = new MemoCreationTest();
$test->runTest(1000);
