<?php

class DashboardOperaciones
{
    /**
     * Endpoint para el dashboard de operaciones
     * Ruta: /dashboardoperaciones
     * Método: GET
     */
    public function index()
    {
        // 1. Validar Método
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            $json = array("status" => 405, "detalle" => "Metodo no permitido");
            echo json_encode($json);
            return;
        }

        // 3. Obtener Datos
        require_once __DIR__ . "/../modelo/dashboardoperaciones.modelo.php";
        
        try {
            $datos = ModeloDashboardOperaciones::index();

            $json = array(
                "status" => 200,
                "detalle" => $datos
            );
        } catch (Exception $e) {
            $json = array("status" => 500, "detalle" => $e->getMessage());
        }

        echo json_encode($json);
        return;
    }
}
