<?php
// DEPRECATED: Reemplazado por Arquitectura V2

require_once "ControladorBase.php";
require_once "modelo/paises.modelo.php";
require_once "Log.php";

/**
 * Controlador de Paises
 *
 * Gestiona las operaciones CRUD para países del sistema.
 *
 * @package Controladores
 * @author MIHSystem
 * @version 1.0
 * @since 2024
 */
class Paises extends ControladorBase
{
    /**
     * Mostrar un solo país por código
     * @api
     */
    public function show($id)
    {
        $idPais = $id["paises"];
        $token = $this->validar_token();

        $paises = ModeloPaises::show("paises", $idPais);

        // Registrar Log
        Log::create($token, "Paises", "Ver Registro", "N/A", "id " . $idPais);

        if (!empty($paises)) {
            $json = [
                "status" => 200,
                "detalle" => $paises
            ];
        } else {
            $json = [
                "status" => 404,
                "detalle" => "País no encontrado"
            ];
        }

        echo json_encode($json);
        return;
    }

    /**
     * Mostrar un solo país por ID
     * @api
     */
    public function showid($id)
    {
        $idPais = $id["paisesid"];
        $token = $this->validar_token();

        $paises = ModeloPaises::showid("paises", $idPais);

        // Registrar Log
        Log::create($token, "Paises", "Ver Registro", "N/A", "id " . $idPais);

        if (!empty($paises)) {
            $json = [
                "status" => 200,
                "detalle" => $paises
            ];
        } else {
            $json = [
                "status" => 404,
                "detalle" => "País no encontrado"
            ];
        }

        echo json_encode($json);
        return;
    }

    /**
     * Mostrar país de destino por OT
     * @api
     */
    public function showdestino($id)
    {
        $idOt = $id["paisesdestino"];
        $token = $this->validar_token();

        $paises = ModeloPaises::showdestino("paises", $idOt);

        // Registrar Log
        Log::create($token, "Paises", "Ver Registro Destino", "N/A", "OT " . $idOt);

        if (!empty($paises)) {
            $json = [
                "status" => 200,
                "detalle" => $paises
            ];
        } else {
            $json = [
                "status" => 404,
                "detalle" => "Destino no encontrado"
            ];
        }

        echo json_encode($json);
        return;
    }

    /**
     * Listar países para select HTML
     * @api
     */
    public function indexselect()
    {
        $this->validar_token();
        $paises = ModeloPaises::index("paises");

        $respuesta = '<option value="0">Seleccione</option>';
        foreach ($paises as $value) {
            $respuesta .= '<option value="' . $value->id . '">' . $value->nombre . '</option>';
        }

        echo $respuesta;
        return;
    }

    /**
     * Listar todos los países (JSON)
     * @api
     */
    public function index()
    {
        $token = $this->validar_token();
        $paises = ModeloPaises::index("paises");

        // Registrar Log
        Log::create($token, "Paises", "Listar Todo", "N/A", "N/A");

        if (!empty($paises)) {
            $json = [
                "status" => 200,
                "detalle" => $paises
            ];
        } else {
            $json = [
                "status" => 404,
                "detalle" => "No hay registros"
            ];
        }

        echo json_encode($paises); // Mantener compatibilidad con retorno directo
        return;
    }

    /**
     * Crear un nuevo país
     * @api
     */
    public function create($datos)
    {
        $datos = [
            "codigo" => $_POST["codigo"],
            "nombre" => strtoupper($_POST["nombre"]),
            "usuario" => $_POST["usuario"]
        ];

        // Validar Regex
        foreach ($datos as $key => $value) {
            if (isset($value) && !preg_match('/^[(\\)\\=\\&\\$\\;\\-\\_\\*\\"\\<\\>\\?\\¿\\!\\¡\\:\\,\\.\\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $value)) {
                $json = ["status" => 404, "detalle" => "Error en el campo " . $key];
                echo json_encode($json);
                return;
            }
        }

        // Validar Unicidad (Código y Nombre)
        if (!ModeloPaises::verificarUnicidad("codigo", $datos["codigo"])) {
            echo json_encode(["status" => 404, "detalle" => "El Código ya existe"]);
            return;
        }

        if (!ModeloPaises::verificarUnicidad("nombre", $datos["nombre"])) {
            echo json_encode(["status" => 404, "detalle" => "El Nombre ya existe"]);
            return;
        }

        $token = $this->validar_token();
        $datos["fecha"] = date('Y-m-d H:i:s');

        // Registrar Log
        Log::create($token, "Paises", "Nuevo", "N/A", json_encode($datos));

        $create = ModeloPaises::create("paises", $datos);

        $json = [
            "status" => 200,
            "detalle" => $create
        ];

        echo json_encode($json);
        return;
    }

    /**
     * Actualizar un país existente
     * @api
     */
    public function update($datos)
    {
        $datos = [
            "id" => $_POST["id"],
            "codigo" => $_POST["codigo"],
            "nombre" => strtoupper($_POST["nombre"]),
            "estado" => $_POST["estado"],
            "usuario" => $_POST["usuario"]
        ];

        // Validar Unicidad (Código y Nombre excluyendo el actual)
        if (!ModeloPaises::verificarUnicidad("codigo", $datos["codigo"], $datos["id"])) {
            echo json_encode(["status" => 404, "detalle" => "El Código ya existe"]);
            return;
        }

        if (!ModeloPaises::verificarUnicidad("nombre", $datos["nombre"], $datos["id"])) {
            echo json_encode(["status" => 404, "detalle" => "El Nombre ya existe"]);
            return;
        }

        $token = $this->validar_token();
        $actual = ModeloPaises::showid("paises", $datos["id"]);

        // Registrar Log
        Log::create($token, "Paises", "Actualizar", json_encode($actual), json_encode($datos));

        $update = ModeloPaises::update("paises", $datos);

        if ($update == "ok") {
            $json = ["status" => 200, "detalle" => "Actualizado con éxito"];
        } else {
            $json = ["status" => 404, "detalle" => "Error al actualizar"];
        }

        echo json_encode($json);
        return;
    }

    /**
     * Eliminar (desactivar) un país
     * @api
     */
    public function delete($params)
    {
        $id = $params["paises"];
        $token = $this->validar_token();

        // Registrar Log
        Log::create($token, "Paises", "Eliminar", "N/A", "id " . $id);

        $delete = ModeloPaises::delete("paises", $id);

        if ($delete == "ok") {
            $json = ["status" => 200, "detalle" => "Borrado con éxito"];
        } else {
            $json = ["status" => 404, "detalle" => "No se pudo borrar"];
        }

        echo json_encode($json);
        return;
    }
}
