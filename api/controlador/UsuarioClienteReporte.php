<?php

require_once __DIR__ . "/../modelo/usuarioclientereporte.modelo.php";

class UsuarioClienteReporte
{
    /**
     * Listar clientes asignados a un usuario
     * Ruta: /usuario_cliente_reporte/listar
     * Método: GET
     */
    public function listar()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            echo json_encode(["status" => 405, "detalle" => "Método no permitido"]);
            return;
        }

        $usuario_id = isset($_GET['usuario_id']) ? $_GET['usuario_id'] : null;

        if (empty($usuario_id)) {
            echo json_encode(["status" => 400, "detalle" => "El parámetro usuario_id es requerido"]);
            return;
        }

        try {
            $clientes = ModeloUsuarioClienteReporte::obtenerClientesPorUsuario($usuario_id);
            echo json_encode(["status" => 200, "detalle" => $clientes]);
        } catch (Exception $e) {
            echo json_encode(["status" => 500, "detalle" => $e->getMessage()]);
        }
    }

    /**
     * Guardar clientes asignados a un usuario
     * Ruta: /usuario_cliente_reporte/guardar
     * Método: POST
     */
    public function guardar()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(["status" => 405, "detalle" => "Método no permitido"]);
            return;
        }

        $datos = json_decode(file_get_contents("php://input"), true);
        
        // Soporte tanto para JSON payload como form-data
        $usuario_id = isset($datos['usuario_id']) ? $datos['usuario_id'] : (isset($_POST['usuario_id']) ? $_POST['usuario_id'] : null);
        $clientes = isset($datos['clientes']) ? $datos['clientes'] : (isset($_POST['clientes']) ? $_POST['clientes'] : []);

        if (empty($usuario_id)) {
            echo json_encode(["status" => 400, "detalle" => "El parámetro usuario_id es requerido"]);
            return;
        }

        // Si envían una lista separada por comas (form-data), convertirla a arreglo
        if (!is_array($clientes)) {
            $clientes = $clientes === "" ? [] : explode(',', $clientes);
        }

        $respuesta = ModeloUsuarioClienteReporte::guardarAsignaciones($usuario_id, $clientes);

        if ($respuesta === "ok") {
            echo json_encode(["status" => 200, "detalle" => "Asignaciones guardadas correctamente"]);
        } else {
            echo json_encode(["status" => 500, "detalle" => $respuesta]);
        }
    }
}
