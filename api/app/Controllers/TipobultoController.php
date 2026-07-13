<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Tipobulto;

/**
 * Modelo/Controlador class 
 */
class TipobultoController extends BaseController
{
    /**
     * @api GET /v2/tipobulto
     * @param array<string, mixed> $params
     * @return void
     */
    public function index(array $params = [], ?object $request = null): void
    {
        // Validación de token y permisos

        $this->validar_token();

        try {
            // Ejecución de consulta
            $tipos = Tipobulto::orderBy('nombre', 'asc')->get();
            $this->responder(200, $tipos->toArray());
        } catch (\Exception $e) {
            $this->responder(500, ["mensaje" => "Error interno del servidor", "detalle" => $e->getMessage()]);
        }
    }

    /**
     * @api GET /v2/tipobulto/{id}
     * @param array<string, mixed> $params
     * @return void
     */
    public function show(array $params = [], ?object $request = null): void
    {
        $this->validar_token();

        $id = $params['id'] ?? null;

        if (!$id) {
            $this->responder(400, ["mensaje" => "ID no proporcionado"]);
            return;
        }

        try {
            /** @var Tipobulto|null $tipo */
            $tipo = Tipobulto::withInactive()->find($id);

            if (!$tipo) {
                $this->responder(404, ["mensaje" => "Tipo de Bulto no encontrado"]);
                return;
            }

            $this->responder(200, $tipo->toArray());
        } catch (\Exception $e) {
            $this->responder(500, ["mensaje" => "Error interno del servidor", "detalle" => $e->getMessage()]);
        }
    }

    /**
     * @api POST /v2/tipobulto
     * @param array<string, mixed> $params
     * @return void
     */
    public function create(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $token = $this->validar_token();

        $data = $this->getParsedData();

        
        // Validación de entrada
        if (empty($data['nombre']) || empty($data['codigo'])) {
            $this->responder(400, ["mensaje" => "Nombre y código son obligatorios"]);
            return;
        }

        try {
            $tipo = Tipobulto::create([
                'codigo' => $data['codigo'],
                'nombre' => $data['nombre'],
                'usuario' => \Token::obtener_atributo_token($token, 'id') ?? 1,
                'estado' => 1
            ]);

            $this->responder(201, $tipo->toArray());
        } catch (\Exception $e) {
            $this->responder(500, ["mensaje" => "Error interno del servidor", "detalle" => $e->getMessage()]);
        }
    }

    /**
     * @api POST /v2/tipobulto/update
     * @param array<string, mixed> $params
     * @return void
     */
    public function update(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $this->validar_token();

        $data = $this->getParsedData();

        
        // Validación de entrada
        if (empty($data['id']) || empty($data['nombre']) || empty($data['codigo'])) {
            $this->responder(400, ["mensaje" => "Datos incompletos"]);
            return;
        }

        try {
            /** @var Tipobulto|null $tipo */
            $tipo = Tipobulto::withInactive()->find($data['id']);

            if (!$tipo) {
                $this->responder(404, ["mensaje" => "Tipo de Bulto no encontrado"]);
                return;
            }

            $tipo->codigo = $data['codigo'];
            $tipo->nombre = $data['nombre'];
            
            if (isset($data['estado'])) {
                $tipo->estado = $data['estado'];
            }

            // Ejecución de consulta
            $tipo->save();

            $this->responder(200, $tipo->toArray());
        } catch (\Exception $e) {
            $this->responder(500, ["mensaje" => "Error interno del servidor", "detalle" => $e->getMessage()]);
        }
    }

    /**
     * @api DELETE /v2/tipobulto/{id}
     * @param array<string, mixed> $params
     * @return void
     */
    public function delete(array $params = [], ?object $request = null): void
    {
        $this->validar_token();

        $id = $params['id'] ?? null;

        if (!$id) {
            $this->responder(400, ["mensaje" => "ID no proporcionado"]);
            return;
        }

        try {
            /** @var Tipobulto|null $tipo */
            $tipo = Tipobulto::withInactive()->find($id);

            if (!$tipo) {
                $this->responder(404, ["mensaje" => "Tipo de Bulto no encontrado"]);
                return;
            }

            $tipo->estado = 0;
            // Ejecución de consulta
            $tipo->save();

            $this->responder(200, ["mensaje" => "Eliminado correctamente"]);
        } catch (\Exception $e) {
            $this->responder(500, ["mensaje" => "Error interno del servidor", "detalle" => $e->getMessage()]);
        }
    }
}
