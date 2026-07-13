<?php
require_once "ControladorBase.php";
require_once "modelo/reportescontables.modelo.php";
require_once "Log.php";

class Reportescontables extends ControladorBase {
    
    /**
     * Endpoint API: Obtiene y retorna el listado de Solicitudes de Pago procesado
     * para el área de contabilidad.
     */
    public function obtenerReporteContableSP() {
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = "N/A";
        $tipo = "Reporte Contable SP";
        $funcion = "Listar Reporte";
        
        Log::create($token, $tipo, $funcion, $antes, $despues);

        // Auto-fix for production DB missing columns
        try {
            $pdo = Conexion::conectar();
            $pdo->exec("ALTER TABLE solicitudesdepago ADD COLUMN categorizacion INT DEFAULT 0 COMMENT '1=Costo Cliente, 2=Gasto MIH'");
        } catch (\Exception $e) {
            // Ignore if column already exists
        }
        
        try {
            $pdo = Conexion::conectar();
            $pdo->exec("ALTER TABLE impo_solicitud_pago ADD COLUMN notadecobro INT NOT NULL DEFAULT 0 AFTER estado");
        } catch (\Exception $e) {
            // Ignore if column already exists
        }

        try {
            $respuesta = ModeloReportesContables::obtenerSPContabilidad();

            if (!empty($respuesta)) {
                $json = array(
                    "status" => 200,
                    "detalle" => $respuesta
                );
                echo json_encode($json, true);
            } else {
                $json = array(
                    "status" => 404,
                    "total_registros" => 0,
                    "detalles" => "No hay ningún registro"
                );
                echo json_encode($json, true);
            }
        } catch (\Exception $e) {
            // Logear el error interno
            $errorMsg = $e->getMessage();
            Log::create($token, "Error SQL Reportes", "obtenerSPContabilidad", "Fallo SQL", $errorMsg);
            
            // Retornar código de error controlado para el Frontend
            $json = array(
                "status" => 500,
                "total_registros" => 0,
                "detalles" => "Error interno en la BD al unir registros: " . $errorMsg
            );
            echo json_encode($json, true);
        }
    }
}
?>
