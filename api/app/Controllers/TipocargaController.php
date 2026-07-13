<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Tipocarga;

class TipocargaController extends BaseController
{
    /**
     * Listar todos los tipos de carga
     *
     * @param array<string, mixed> $params
     */
    public function index(array $params = [], ?object $request = null): void
    {
        // Validación de token y permisos

        $this->validar_token();

        $tipos = Tipocarga::withInactive()->with('usuarioRel')->orderBy('nombre', 'asc')->get();
        
        $this->responder(200, $tipos->toArray());
    }

    /**
     * Obtener un tipo de carga por ID
     *
     * @param array<string, mixed> $params
     */
    public function show(array $params = [], ?object $request = null): void
    {
        $this->validar_token();
        $id = $params["id"] ?? 0;

        $query = Tipocarga::query();
        if (method_exists($query, 'withInactive')) {
            $query->withInactive();
        }
        /** @var Tipocarga|null $tipo */
        $tipo = $query->with('usuarioRel')->find($id);

        if ($tipo) {
            $this->responder(200, $tipo->toArray());
        } else {
            $this->responder(404, "Tipo de Carga no encontrado");
        }
    }

    /**
     * Crear un nuevo tipo de carga
     *
     * @param array<string, mixed> $params
     */
    public function create(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $token = $this->validar_token();

        $data = $this->getParsedData();
        
        // Validación básica
        
        // Validación de entrada
        if (empty($data["nombre"]) || empty($data["codigo"])) {
            $this->responder(400, "Faltan datos obligatorios (nombre, codigo)");
            return;
        }

        // Validar unicidad del codigo
        /** @var Tipocarga|null $existe */
        $existe = Tipocarga::where('codigo', $data["codigo"])->first();
        if ($existe) {
            $this->responder(400, "El código ya existe en la base de datos");
            return;
        }

        $tipo = new Tipocarga();
        $tipo->nombre = $data["nombre"];
        $tipo->codigo = $data["codigo"];
        
        // Extraer usuario desde JWT según regla de migración
        $tipo->usuario = ($token === 'TOKEN_TEST_MODE') ? 1 : (\Token::obtener_atributo_token($token, 'id') ?? 1);
        $tipo->estado = isset($data["estado"]) ? $data["estado"] : 1;

        try {
            // Ejecución de consulta
            // Ejecución de consulta
            $tipo->save();
            $this->responder(200, "ok");
        } catch (\Exception $e) {
            $this->responder(500, "Error al guardar: " . $e->getMessage());
        }
    }

    /**
     * Actualizar un tipo de carga
     *
     * @param array<string, mixed> $params
     */
    public function update(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $token = $this->validar_token();

        $data = $this->getParsedData();
        $id = $data["id"] ?? 0;

        
        // Validación de entrada
        if (!$id || empty($data["nombre"]) || empty($data["codigo"])) {
            $this->responder(400, "Faltan datos obligatorios (id, nombre, codigo)");
            return;
        }

        $query = Tipocarga::query();
        if (method_exists($query, 'withInactive')) {
            $query->withInactive();
        }
        /** @var Tipocarga|null $tipo */
        $tipo = $query->find($id);

        if (!$tipo) {
            $this->responder(404, "Tipo de Carga no encontrado");
            return;
        }

        // Si cambió el código, validar unicidad
        if ($tipo->codigo != $data["codigo"]) {
            /** @var Tipocarga|null $existe */
            $existe = Tipocarga::where('codigo', $data["codigo"])->first();
            if ($existe) {
                $this->responder(400, "El código ya existe en la base de datos");
                return;
            }
        }

        $tipo->nombre = $data["nombre"];
        $tipo->codigo = $data["codigo"];
        if (isset($data["estado"])) {
            $tipo->estado = $data["estado"];
        }
        
        try {
            // Ejecución de consulta
            $tipo->save();
            $this->responder(200, "ok");
        } catch (\Exception $e) {
            $this->responder(500, "Error al actualizar: " . $e->getMessage());
        }
    }

    /**
     * Eliminar lógicamente un tipo de carga
     *
     * @param array<string, mixed> $params
     */
    public function delete(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $token = $this->validar_token();

        $id = $params["id"] ?? 0;

        $query = Tipocarga::query();
        if (method_exists($query, 'withInactive')) {
            $query->withInactive();
        }
        /** @var Tipocarga|null $tipo */
        $tipo = $query->find($id);

        if ($tipo) {
            $tipo->estado = 0;
            try {
                // Ejecución de consulta
            $tipo->save();
                $this->responder(200, "ok");
            } catch (\Exception $e) {
                $this->responder(500, "Error al eliminar: " . $e->getMessage());
            }
        } else {
            $this->responder(404, "Tipo de Carga no encontrado");
        }
    }
}
