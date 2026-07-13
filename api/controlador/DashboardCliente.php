<?php

class DashboardCliente
{
    /**
     * Endpoint para el dashboard del cliente exportador
     * Ruta: /dashboard_cliente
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

        // 2. Parámetros (Default 3 meses)
        $inicio = isset($_GET['fecha_inicio']) ? $_GET['fecha_inicio'] : date('Y-m-d', strtotime('-90 days'));
        $fin = isset($_GET['fecha_fin']) ? $_GET['fecha_fin'] : date('Y-m-d');
        
        // El filtro de cliente ahora es opcional
        $cliente = isset($_GET['cliente']) ? $_GET['cliente'] : null;
        
        // Autorización segura vía Token JWT
        require_once __DIR__ . "/../utils/Token.php";
        $token = isset($_SERVER['HTTP_AUTHORIZATION']) ? str_replace('Bearer ', '', $_SERVER['HTTP_AUTHORIZATION']) : '';
        $rol_usuario = \Token::obtener_atributo_token($token, 'rol_usuario');
        
        // Aplicar restricción de cartera de clientes: SOLO el Administrador (1) ve todo, el resto debe tener asociación.
        $usuario_id = null;
        if ($rol_usuario != 1) {
            $usuario_id = \Token::obtener_atributo_token($token, 'id');
        }

        // 3. Obtener Datos
        require_once __DIR__ . "/../modelo/dashboardcliente.modelo.php";
        
        try {
            $datos = ModeloDashboardCliente::index($usuario_id, $cliente, $inicio, $fin);

            $json = array(
                "status" => 200,
                "total_registros" => count($datos),
                "detalle" => $datos,
                "filtros" => [
                    "cliente" => $cliente ?? 'Todos',
                    "rango" => ["desde" => $inicio, "hasta" => $fin]
                ]
            );
        } catch (Exception $e) {
            $json = array("status" => 500, "detalle" => $e->getMessage());
        }

        echo json_encode($json);
        return;
    }
}
