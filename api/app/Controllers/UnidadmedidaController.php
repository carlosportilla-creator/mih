<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Unidadmedida;
use Exception;

class UnidadmedidaController extends BaseController
{
    /**
     * @api GET /v2/unidadmedida
     * @param array<string, mixed> $params
     * @param object|null $request
     * @return void
     */
    public function index(array $params = [], ?object $request = null): void
    {
        // Validación de token y permisos

        $this->validar_token();

        try {
            // Ejecución de consulta
            $unidades = Unidadmedida::withInactive()->orderBy('id', 'desc')->get();
            $this->responder(200, $unidades->toArray());
        } catch (Exception $e) {
            error_log("Error listando unidades de medida: " . $e->getMessage());
            $this->responder(500, ["mensaje" => "Error interno del servidor"]);
        }
    }

    /**
     * @api GET /v2/unidadmedida/{id}
     * @param array<string, mixed> $params
     * @param object|null $request
     * @return void
     */
    public function show(array $params = [], ?object $request = null): void
    {
        $this->validar_token();

        if (empty($params['id'])) {
            $this->responder(400, ["mensaje" => "ID requerido"]);
            return;
        }

        try {
            /** @var Unidadmedida|null $unidad */
            $unidad = Unidadmedida::withInactive()->find($params['id']);

            if (!$unidad) {
                $this->responder(404, ["mensaje" => "Unidad de medida no encontrada"]);
                return;
            }

            $this->responder(200, $unidad->toArray());
        } catch (Exception $e) {
            error_log("Error consultando unidad de medida: " . $e->getMessage());
            $this->responder(500, ["mensaje" => "Error interno del servidor"]);
        }
    }

    /**
     * @api POST /v2/unidadmedida
     * @param array<string, mixed> $params
     * @param object|null $request
     * @return void
     */
    public function create(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $token = $this->validar_token();

        $data = $this->getParsedData();

        
        // Validación de entrada
        if (empty($data['codigo']) || empty($data['nombre'])) {
            $this->responder(400, ["mensaje" => "Datos incompletos"]);
            return;
        }

        try {
            $usuarioId = \Token::obtener_atributo_token((string)$token, 'id');

            /** @var Unidadmedida $unidad */
            $unidad = Unidadmedida::create([
                'codigo' => trim((string)$data['codigo']),
                'nombre' => trim((string)$data['nombre']),
                'descripcion' => $data['descripcion'] ?? '',
                'usuario' => $usuarioId,
                'estado' => 1
            ]);

            $this->responder(200, ["mensaje" => "ok", "id" => $unidad->id]);
        } catch (Exception $e) {
            error_log("Error creando unidad de medida: " . $e->getMessage());
            $this->responder(500, ["mensaje" => "Error interno del servidor"]);
        }
    }

    /**
     * @api POST /v2/unidadmedida/update
     * @param array<string, mixed> $params
     * @param object|null $request
     * @return void
     */
    public function update(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $this->validar_token();

        $data = $this->getParsedData();

        
        // Validación de entrada
        if (empty($data['id']) || empty($data['codigo']) || empty($data['nombre'])) {
            $this->responder(400, ["mensaje" => "Datos incompletos"]);
            return;
        }

        try {
            /** @var Unidadmedida|null $unidad */
            $unidad = Unidadmedida::withInactive()->find($data['id']);

            if (!$unidad) {
                $this->responder(404, ["mensaje" => "Unidad de medida no encontrada"]);
                return;
            }

            $unidad->update([
                'codigo' => trim((string)$data['codigo']),
                'nombre' => trim((string)$data['nombre']),
                'descripcion' => $data['descripcion'] ?? '',
                'estado' => isset($data['estado']) ? (int)$data['estado'] : $unidad->estado
            ]);

            $this->responder(200, ["mensaje" => "ok"]);
        } catch (Exception $e) {
            error_log("Error actualizando unidad de medida: " . $e->getMessage());
            $this->responder(500, ["mensaje" => "Error interno del servidor"]);
        }
    }

    /**
     * @api DELETE /v2/unidadmedida/{id}
     * @param array<string, mixed> $params
     * @param object|null $request
     * @return void
     */
    public function delete(array $params = [], ?object $request = null): void
    {
        $this->validar_token();

        if (empty($params['id'])) {
            $this->responder(400, ["mensaje" => "ID requerido"]);
            return;
        }

        try {
            /** @var Unidadmedida|null $unidad */
            $unidad = Unidadmedida::find($params['id']);

            if (!$unidad) {
                $this->responder(404, ["mensaje" => "Unidad de medida no encontrada"]);
                return;
            }

            // Eliminación lógica
            $unidad->update(['estado' => 0]);

            $this->responder(200, ["mensaje" => "ok"]);
        } catch (Exception $e) {
            error_log("Error eliminando unidad de medida: " . $e->getMessage());
            $this->responder(500, ["mensaje" => "Error interno del servidor"]);
        }
    }
}
