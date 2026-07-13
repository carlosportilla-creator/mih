<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Fleteyseguro;

class FleteyseguroController extends BaseController
{
    /**
     * Listar todos los fletes y seguros (incluyendo inactivos para el mantenedor)
     * @param array<string, mixed> $params
     */
    public function index(array $params = [], ?object $request = null): void
    {
        // Validación de token y permisos

        $this->validar_token();

        // Para el mantenedor se requiere listar todos los registros (activos e inactivos).
        $fletes = Fleteyseguro::withInactive()->with('usuarioRel')->orderBy('tipo', 'asc')->get();
        
        $this->responder(200, $fletes->toArray());
    }

    /**
     * Obtener un flete y seguro por ID
     * @param array<string, mixed> $params
     */
    public function show(array $params = [], ?object $request = null): void
    {
        $this->validar_token();
        $id = $params["id"] ?? 0;

        $query = Fleteyseguro::query();
        if (method_exists($query, 'withInactive')) {
            $query->withInactive();
        }
        /** @var Fleteyseguro|null $flete */
        $flete = $query->with('usuarioRel')->find($id);

        if ($flete) {
            $this->responder(200, $flete->toArray());
        } else {
            $this->responder(404, "Flete y Seguro no encontrado");
        }
    }

    /**
     * Crear un nuevo flete y seguro
     * @param array<string, mixed> $params
     */
    public function create(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $token = $this->validar_token();

        $data = $this->getParsedData();
        
        // Validación básica
        
        // Validación de entrada
        if (empty($data["tipo"]) || empty($data["codigo"])) {
            $this->responder(400, "Faltan datos obligatorios (tipo, codigo)");
            return;
        }

        // Validar unicidad del codigo
        /** @var Fleteyseguro|null $existe */
        $existe = Fleteyseguro::where('codigo', $data["codigo"])->first();
        if ($existe) {
            $this->responder(400, "Codigo ya existe en la BD");
            return;
        }

        $flete = new Fleteyseguro();
        $flete->tipo = $data["tipo"];
        $flete->codigo = $data["codigo"];
        
        // Extraer usuario desde JWT según regla de migración
        $flete->usuario = ($token === 'TOKEN_TEST_MODE') ? 1 : \Token::obtener_atributo_token($token, 'id');
        $flete->estado = isset($data["estado"]) ? $data["estado"] : 1;

        try {
            // Ejecución de consulta
            // Ejecución de consulta
            $flete->save();
            $this->responder(200, "ok");
        } catch (\Exception $e) {
            $this->responder(500, "Error al guardar: " . $e->getMessage());
        }
    }

    /**
     * Actualizar un flete y seguro existente
     * @param array<string, mixed> $params
     */
    public function update(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $token = $this->validar_token();

        $data = $this->getParsedData();
        $id = $data["id"] ?? 0;

        
        // Validación de entrada
        if (!$id || empty($data["tipo"]) || empty($data["codigo"])) {
            $this->responder(400, "Faltan datos obligatorios (id, tipo, codigo)");
            return;
        }

        $query = Fleteyseguro::query();
        if (method_exists($query, 'withInactive')) {
            $query->withInactive();
        }
        /** @var Fleteyseguro|null $flete */
        $flete = $query->find($id);

        if (!$flete) {
            $this->responder(404, "Flete y Seguro no encontrado");
            return;
        }

        // Si cambió el código, validar unicidad
        if ($flete->codigo != $data["codigo"]) {
            /** @var Fleteyseguro|null $existe */
            $existe = Fleteyseguro::where('codigo', $data["codigo"])->first();
            if ($existe) {
                $this->responder(400, "Codigo ya existe en la BD");
                return;
            }
        }

        $flete->tipo = $data["tipo"];
        $flete->codigo = $data["codigo"];
        if (isset($data["estado"])) {
            $flete->estado = $data["estado"];
        }
        
        try {
            // Ejecución de consulta
            $flete->save();
            $this->responder(200, "ok");
        } catch (\Exception $e) {
            $this->responder(500, "Error al actualizar: " . $e->getMessage());
        }
    }

    /**
     * Eliminar lógicamente un flete y seguro
     * @param array<string, mixed> $params
     */
    public function delete(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $token = $this->validar_token();

        $id = $params["id"] ?? 0;

        $query = Fleteyseguro::query();
        if (method_exists($query, 'withInactive')) {
            $query->withInactive();
        }
        /** @var Fleteyseguro|null $flete */
        $flete = $query->find($id);

        if ($flete) {
            $flete->estado = 0;
            try {
                // Ejecución de consulta
            $flete->save();
                $this->responder(200, "ok");
            } catch (\Exception $e) {
                $this->responder(500, "Error al eliminar: " . $e->getMessage());
            }
        } else {
            $this->responder(404, "Flete y Seguro no encontrado");
        }
    }
}
