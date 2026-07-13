<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Pais;
use App\Helpers\SchemaValidator;

/**
 * Modelo/Controlador PaisController
 */
class PaisController extends BaseController
{
    /**
     * @api {get} /v2/paises Listar todos los países
     * @param array<string, mixed> $params
     */
    public function index(array $params = [], ?object $request = null): void
    {
        // Validación de token y permisos
        $this->request = $request;
        $token = $this->validar_token();

        // Ejecución de consulta
        // Para el mantenedor se requiere listar todos los registros (activos e inactivos).
        $paises = Pais::withInactive()->with('usuarioRel')->orderBy('nombre', 'asc')->get();

        if (class_exists('Log')) {
            \Log::create($token, "Paises", "Listar Todo", "N/A", "N/A");
        }

        // Retorno de respuesta
        if ($paises->isNotEmpty()) {
            $this->responder(200, $paises);
        } else {
            $this->responder(404, "No hay registros");
        }
    }

    /**
     * @api {get} /v2/paises/:id Mostrar un solo país por código
     * @param array<string, mixed> $params
     */
    public function show(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $token = $this->validar_token();
        $idReal = $params["paises"] ?? $params["id"] ?? 0;

        // Ejecución de consulta
        $pais = Pais::withInactive()->where('codigo', $idReal)->get();

        if (class_exists('Log')) {
            \Log::create($token, "Paises", "Ver Registro", "N/A", "codigo " . $idReal);
        }

        // Retorno de respuesta
        if ($pais->isNotEmpty()) {
            $this->responder(200, $pais);
        } else {
            $this->responder(404, "País no encontrado");
        }
    }

    /**
     * @api {post} /v2/paises Crear un nuevo país
     * @param array<string, mixed> $params
     */
    public function create(array $params = [], ?object $request = null): void
    {
        // Validación de entrada
        $this->request = $request;
        $token = $this->validar_token();
        $body = $this->getParsedData($request);

        $schema = [
            "codigo" => ["required", "string"],
            "nombre" => ["required", "string"],
            "nombrecorto" => ["string"],
            "iso" => ["string"],
        ];

        $errors = SchemaValidator::validate($body, $schema);
        if ($errors) {
            $this->responder(400, ["errores" => $errors]);
            return;
        }

        $usuario_id = \Token::obtener_atributo_token($token, 'id');
        if ($usuario_id === "NO_ENCONTRADO") $usuario_id = 1;

        $datos = [
            "codigo" => $body["codigo"],
            "nombre" => strtoupper($body["nombre"]),
            "nombrecorto" => !empty($body["nombrecorto"]) ? strtoupper($body["nombrecorto"]) : '',
            "iso" => !empty($body["iso"]) ? strtoupper($body["iso"]) : '',
            "estado" => 1,
            "usuario" => $usuario_id
        ];

        if (Pais::where('codigo', $datos["codigo"])->exists()) {
            $this->responder(404, "El Código ya existe");
            return;
        }

        if (Pais::where('nombre', $datos["nombre"])->exists()) {
            $this->responder(404, "El Nombre ya existe");
            return;
        }

        if (class_exists('Log')) {
            \Log::create($token, "Paises", "Nuevo", "N/A", json_encode($datos));
        }

        // Ejecución de consulta
        $nuevoPais = Pais::create($datos);
        
        // Retorno de respuesta
        $this->responder(200, [$nuevoPais]);
    }

    /**
     * @api {put} /v2/paises Actualizar un país existente
     * @param array<string, mixed> $params
     */
    public function update(array $params = [], ?object $request = null): void
    {
        // Validación de entrada
        $this->request = $request;
        $token = $this->validar_token();
        $body = $this->getParsedData($request);

        $schema = [
            "id" => ["required", "int"],
            "codigo" => ["required", "string"],
            "nombre" => ["required", "string"],
            "nombrecorto" => ["string"],
            "iso" => ["string"],
            "estado" => ["int"]
        ];

        $errors = SchemaValidator::validate($body, $schema);
        if ($errors) {
            $this->responder(400, ["errores" => $errors]);
            return;
        }

        $id = $body["id"];
        $usuario_id = \Token::obtener_atributo_token($token, 'id');
        if ($usuario_id === "NO_ENCONTRADO") $usuario_id = 1;

        $datos = [
            "codigo" => $body["codigo"],
            "nombre" => strtoupper($body["nombre"]),
            "nombrecorto" => !empty($body["nombrecorto"]) ? strtoupper($body["nombrecorto"]) : '',
            "iso" => !empty($body["iso"]) ? strtoupper($body["iso"]) : '',
            "estado" => $body["estado"] ?? 1,
            "usuario" => $usuario_id
        ];

        if (Pais::withInactive()->where('codigo', $datos["codigo"])->where('id', '!=', $id)->exists()) {
            $this->responder(404, "El Código ya existe");
            return;
        }

        if (Pais::withInactive()->where('nombre', $datos["nombre"])->where('id', '!=', $id)->exists()) {
            $this->responder(404, "El Nombre ya existe");
            return;
        }

        $pais = Pais::withInactive()->find($id);
        if (!$pais) {
            $this->responder(404, "Error al actualizar (No encontrado)");
            return;
        }

        if (class_exists('Log')) {
            \Log::create($token, "Paises", "Actualizar", json_encode($pais), json_encode($datos));
        }

        // Ejecución de consulta
        $pais->update($datos);
        
        // Retorno de respuesta
        $this->responder(200, "Actualizado con éxito");
    }

    /**
     * @api {delete} /v2/paises Eliminar (desactivar) un país
     * @param array<string, mixed> $params
     */
    public function delete(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $token = $this->validar_token();
        $idReal = $params["paises"] ?? $params["id"] ?? 0;

        if (class_exists('Log')) {
            \Log::create($token, "Paises", "Eliminar", "N/A", "id " . $idReal);
        }

        $pais = Pais::find($idReal);
        if ($pais) {
            // Ejecución de consulta
            $pais->update(['estado' => 0]);
            // Retorno de respuesta
            $this->responder(200, "Borrado con éxito");
        } else {
            $this->responder(404, "No se pudo borrar");
        }
    }

    /**
     * Listar países para select HTML
     * Genera string crudo HTML para retrocompatibilidad con frontend antiguo.
     * @param array<string, mixed> $params
     */
    public function indexselect(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $this->validar_token();

        $paises = Pais::where('estado', 1)->orderBy('nombre', 'asc')->get();

        $respuesta = '<option value="0">Seleccione</option>';
        foreach ($paises as $pais) {
            $respuesta .= '<option value="' . $pais->id . '">' . htmlspecialchars($pais->nombre) . '</option>';
        }

        echo $respuesta;
        if (!defined('DUS_TEST_MODE') || DUS_TEST_MODE !== true) {
            exit;
        }
    }

    /**
     * Mostrar un solo país por ID
     * @param array<string, mixed> $params
     */
    public function showid(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $token = $this->validar_token();
        $idReal = $params["paisesid"] ?? $params["id"] ?? 0;

        $pais = Pais::withInactive()->find($idReal);

        if (class_exists('Log')) {
            \Log::create($token, "Paises", "Ver Registro", "N/A", "id " . $idReal);
        }

        if ($pais) {
            $this->responder(200, [$pais]); // Array para compatibilidad con fetchAll de PDO
        } else {
            $this->responder(404, "País no encontrado");
        }
    }

    /**
     * Mostrar país de destino por OT (Mantenido por retrocompatibilidad)
     * @param array<string, mixed> $params
     */
    public function showdestino(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $token = $this->validar_token();
        $idReal = $params["paisesdestino"] ?? $params["id"] ?? 0;

        $paises = \Illuminate\Database\Capsule\Manager::table('ot_puertodestino as b')
            ->join('puertos as c', 'c.codigo', '=', 'b.puerto')
            ->join('paises as d', 'c.pais', '=', 'd.id')
            ->where('b.ot', $idReal)
            ->select('d.codigo', 'd.nombre')
            ->limit(1)
            ->get();

        if (class_exists('Log')) {
            \Log::create($token, "Paises", "Ver Registro Destino", "N/A", "OT " . $idReal);
        }

        if ($paises->isNotEmpty()) {
            $this->responder(200, $paises);
        } else {
            $this->responder(404, "Destino no encontrado");
        }
    }
}
