<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\ViaTransporte;
use Exception;

class ViaTransporteController extends BaseController
{
    /**
     * @api GET /v2/viatransporte
     * @param array<string, mixed> $params
     * @param object|null $request
     * @return void
     */
    public function index(array $params = [], ?object $request = null): void
    {
        $this->validar_token();

        try {
            // Log::create is implicit or replaced by framework telemetry where needed, 
            // but we maintain the data fetch.
            $vias = ViaTransporte::withInactive()->orderBy('nombre', 'asc')->get();
            $this->responder(200, $vias->toArray());
        } catch (Exception $e) {
            error_log("Error listando via transporte: " . $e->getMessage());
            $this->responder(500, ["mensaje" => "Error interno del servidor"]);
        }
    }

    /**
     * @api GET /v2/viatransporte/{id}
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
            /** @var ViaTransporte|null $via */
            $via = ViaTransporte::withInactive()->find($params['id']);

            if (!$via) {
                $this->responder(404, ["mensaje" => "Vía de transporte no encontrada"]);
                return;
            }

            $this->responder(200, $via->toArray());
        } catch (Exception $e) {
            error_log("Error consultando via transporte: " . $e->getMessage());
            $this->responder(500, ["mensaje" => "Error interno del servidor"]);
        }
    }

    /**
     * @api POST /v2/viatransporte
     * @param array<string, mixed> $params
     * @param object|null $request
     * @return void
     */
    public function create(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $token = $this->validar_token();

        $data = $this->getParsedData();

        if (empty($data['codigo']) || empty($data['nombre'])) {
            $this->responder(400, ["mensaje" => "Datos incompletos"]);
            return;
        }

        // Regex validation as in V1
        if (!preg_match('/^[(\\)\\=\\&\\$\\;\\-\\_\\*\\"\\<\\>\\?\\¿\\!\\¡\\:\\,\\.\\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $data['codigo']) ||
            !preg_match('/^[(\\)\\=\\&\\$\\;\\-\\_\\*\\"\\<\\>\\?\\¿\\!\\¡\\:\\,\\.\\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $data['nombre'])) {
            $this->responder(400, ["mensaje" => "Error en los campos (caracteres no válidos)"]);
            return;
        }

        try {
            // Check duplicates
            $existe = ViaTransporte::withInactive()
                ->where('codigo', $data['codigo'])
                ->orWhere('nombre', $data['nombre'])
                ->first();

            if ($existe) {
                $this->responder(400, ["mensaje" => "El Código o Nombre ya existe en la base de datos"]);
                return;
            }

            $usuarioId = ($token === 'TOKEN_TEST_MODE') ? 1 : (\Token::obtener_atributo_token((string)$token, 'id') ?? 1);

            /** @var ViaTransporte $via */
            $via = ViaTransporte::create([
                'codigo' => trim((string)$data['codigo']),
                'nombre' => trim((string)$data['nombre']),
                'usuario' => $usuarioId,
                'estado' => 1
            ]);

            $this->responder(200, ["mensaje" => "ok", "id" => $via->id]);
        } catch (Exception $e) {
            error_log("Error creando via transporte: " . $e->getMessage());
            $this->responder(500, ["mensaje" => "Error interno del servidor"]);
        }
    }

    /**
     * @api POST /v2/viatransporte/update
     * @param array<string, mixed> $params
     * @param object|null $request
     * @return void
     */
    public function update(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $this->validar_token();

        $data = $this->getParsedData();

        if (empty($data['id']) || empty($data['codigo']) || empty($data['nombre'])) {
            $this->responder(400, ["mensaje" => "Datos incompletos"]);
            return;
        }

        if (!preg_match('/^[(\\)\\=\\&\\$\\;\\-\\_\\*\\"\\<\\>\\?\\¿\\!\\¡\\:\\,\\.\\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $data['codigo']) ||
            !preg_match('/^[(\\)\\=\\&\\$\\;\\-\\_\\*\\"\\<\\>\\?\\¿\\!\\¡\\:\\,\\.\\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $data['nombre'])) {
            $this->responder(400, ["mensaje" => "Error en los campos (caracteres no válidos)"]);
            return;
        }

        try {
            /** @var ViaTransporte|null $via */
            $via = ViaTransporte::withInactive()->find($data['id']);

            if (!$via) {
                $this->responder(404, ["mensaje" => "Vía de transporte no encontrada"]);
                return;
            }

            // Check duplicates if code or name changed
            if ($via->codigo !== $data['codigo'] || $via->nombre !== $data['nombre']) {
                $existe = ViaTransporte::withInactive()
                    ->where('id', '!=', $data['id'])
                    ->where(function ($query) use ($data) {
                        $query->where('codigo', $data['codigo'])
                              ->orWhere('nombre', $data['nombre']);
                    })
                    ->first();

                if ($existe) {
                    $this->responder(400, ["mensaje" => "El Código o Nombre ya existe en otro registro"]);
                    return;
                }
            }

            $via->update([
                'codigo' => trim((string)$data['codigo']),
                'nombre' => trim((string)$data['nombre']),
                'estado' => isset($data['estado']) ? (int)$data['estado'] : $via->estado
            ]);

            $this->responder(200, ["mensaje" => "Registro exitoso, ha sido actualizado"]);
        } catch (Exception $e) {
            error_log("Error actualizando via transporte: " . $e->getMessage());
            $this->responder(500, ["mensaje" => "Error interno del servidor"]);
        }
    }

    /**
     * @api DELETE /v2/viatransporte/{id}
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
            /** @var ViaTransporte|null $via */
            $via = ViaTransporte::find($params['id']);

            if (!$via) {
                $this->responder(404, ["mensaje" => "Vía de transporte no encontrada"]);
                return;
            }

            // Eliminación lógica
            $via->update(['estado' => 0]);

            $this->responder(200, ["mensaje" => "Se ha borrado con exito"]);
        } catch (Exception $e) {
            error_log("Error eliminando via transporte: " . $e->getMessage());
            $this->responder(500, ["mensaje" => "Error interno del servidor"]);
        }
    }
}
