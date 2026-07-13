<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\ClausulaVenta;

class ClausulaVentaController extends BaseController {

    /**
     * Listar todas las clausulas de venta
     * @param array<string, mixed> $params
     */
    public function index(array $params = [], ?object $request = null): void
    {
        // Validación de token y permisos
        
        $this->request = $request;
        $token = $this->validar_token();

        // Para el mantenedor se requiere listar todos los registros (activos e inactivos).
        $clausulas = ClausulaVenta::withInactive()->with('usuarioRel')->orderBy('nombre', 'asc')->get();
        
        $this->responder(200, $clausulas->toArray());
    }

    /**
     * Mostrar una clausula de venta específica
     * @param array<string, mixed> $params
     */
    public function show(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $id = $params["id"] ?? 0;
        $token = $this->validar_token();

        $query = ClausulaVenta::query();
        if (method_exists($query, 'withInactive')) {
            $query->withInactive();
        }

        /** @var ClausulaVenta|null $clausula */
        $clausula = $query->find($id);

        if (!$clausula) {
            $this->responder(404, ["mensaje" => "Clausula de Venta no encontrada"]);
            return;
        }

        $this->responder(200, [$clausula->toArray()]);
    }

    /**
     * Crear una nueva clausula de venta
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
        
        // Validación de unicidad de código opcional (si aplica)
        // Revisando el viejo código, alertaba "Codigo ya existe en la BD" 
        /** @var ClausulaVenta|null $existe */
        $existe = ClausulaVenta::where('codigo', $data["codigo"])->first();
        if ($existe) {
            $this->responder(400, "Codigo ya existe en la BD");
            return;
        }

        $datos = [
            "nombre"      => $data["nombre"],
            "codigo"      => $data["codigo"],
            "usuario"     => \Token::obtener_atributo_token($token, 'id'),
            "estado"      => 1
        ];

        try {
            // Ejecución de consulta
            $nuevaClausula = ClausulaVenta::create($datos);
            $this->responder(200, [$nuevaClausula->toArray()]);
        } catch (\Exception $e) {
            $this->responder(500, "Error al crear: " . $e->getMessage());
        }
    }

    /**
     * Actualizar una clausula de venta existente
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

        $query = ClausulaVenta::query();
        if (method_exists($query, 'withInactive')) {
            $query->withInactive();
        }
        /** @var ClausulaVenta|null $clausula */
        $clausula = $query->find($id);

        if (!$clausula) {
            $this->responder(404, "Clausula de Venta no encontrada");
            return;
        }

        // Si cambió el código, validar unicidad
        if ($clausula->codigo != $data["codigo"]) {
            /** @var ClausulaVenta|null $existe */
            $existe = ClausulaVenta::where('codigo', $data["codigo"])->first();
            if ($existe) {
                $this->responder(400, "Codigo ya existe en la BD");
                return;
            }
        }

        $clausula->nombre = $data["nombre"];
        $clausula->codigo = $data["codigo"];
        if (isset($data["estado"])) {
            $clausula->estado = $data["estado"];
        }
        
        try {
            // Ejecución de consulta
            $clausula->save();
            $this->responder(200, "ok");
        } catch (\Exception $e) {
            $this->responder(500, "Error al actualizar: " . $e->getMessage());
        }
    }

    /**
     * Eliminar lógicamente una clausula de venta
     * @param array<string, mixed> $params
     */
    public function delete(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $token = $this->validar_token();

        $id = $params["id"] ?? 0;

        $query = ClausulaVenta::query();
        if (method_exists($query, 'withInactive')) {
            $query->withInactive();
        }
        /** @var ClausulaVenta|null $clausula */
        $clausula = $query->find($id);

        if (!$clausula) {
            $this->responder(404, "Clausula de Venta no encontrada");
            return;
        }

        $clausula->estado = 0;
        
        try {
            // Ejecución de consulta
            $clausula->save();
            $this->responder(200, "ok");
        } catch (\Exception $e) {
            $this->responder(500, "Error al eliminar: " . $e->getMessage());
        }
    }
}
