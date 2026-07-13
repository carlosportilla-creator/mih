<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Region;
use App\Models\Pais;

class RegionController extends BaseController
{
    /**
     * @api {get} /v2/regiones Listar Regiones
     * @param array<string, mixed> $params
     */
    public function index(array $params = [], ?object $request = null): void
    {
        // Validación de token y permisos

        try {
            $body = $request ? $request->getParsedBody() : [];
            if (is_object($body)) $body = (array) $body;
            // Ejecución de consulta
            $regiones = Region::withInactive()->with(['paisRel' => function ($query) {
                $query->withoutGlobalScope('active');
            }])->orderBy('id', 'desc')->get();
            // Retorno de respuesta
            $this->responder(200, $regiones);
            return;
        } catch (\Exception $e) {
            // Retorno de respuesta
            $this->responder(500, ["error" => $e->getMessage()]);
            return;
        }
    }

    /**
     * @api {get} /v2/regiones/{id} Mostrar Región
     * @param array<string, mixed> $params
     */
    public function show(array $params = [], ?object $request = null): void
    {
        try {
            $body = $request ? $request->getParsedBody() : [];
            if (is_object($body)) $body = (array) $body;
            $id = $params['id'] ?? null;
            if (!$id) { // Retorno de respuesta
                $this->responder(400, ["error" => "ID requerido"]);
            return;
            }

            /** @var Region|null $region */
            $region = Region::withInactive()->with(['paisRel' => function ($query) {
                $query->withoutGlobalScope('active');
            }])->find($id);

            if (!$region) { // Retorno de respuesta
                $this->responder(404, ["error" => "Registro no encontrado"]);
            return;
            }

            // Retorno de respuesta
            $this->responder(200, $region);
            return;
        } catch (\Exception $e) {
            // Retorno de respuesta
            $this->responder(500, ["error" => $e->getMessage()]);
            return;
        }
    }

    /**
     * @api {post} /v2/regiones Crear Región
     * @param array<string, mixed> $params
     */
    public function create(array $params = [], ?object $request = null): void
    {
        try {
            $body = $request ? $request->getParsedBody() : [];
            if (is_object($body)) $body = (array) $body;
            if ($body['nombre'] === '' || $body['codigo'] === '') {
                // Retorno de respuesta
                $this->responder(400, ["error" => "Campos obligatorios faltantes"]);
            return;
            }

            // Según la regla v2-migrator, el usuario debe extraerse del Token JWT
            $token = $this->validar_token();
            $usuarioId = \Token::obtener_atributo_token($token, 'id');

            $region = Region::create([
                'nombre' => $body['nombre'],
                'codigo' => $body['codigo'],
                'iso'    => $body['iso'],
                'pais'   => $body['pais'],
                'usuario' => $usuarioId ?? 1, // Fallback safe
                'estado' => 1
            ]);

            // Retorno de respuesta
            $this->responder(201, $region);
            return;
        } catch (\Exception $e) {
            // Retorno de respuesta
            $this->responder(500, ["error" => $e->getMessage()]);
            return;
        }
    }

    /**
     * @api {post} /v2/regiones/update Actualizar Región
     * @param array<string, mixed> $params
     */
    public function update(array $params = [], ?object $request = null): void
    {
        try {
            $body = $request ? $request->getParsedBody() : [];
            if (is_object($body)) $body = (array) $body;
        // Validación de entrada
            if (empty($body['id']) || !isset($body['nombre']) || $body['nombre'] === '' || !isset($body['codigo']) || $body['codigo'] === '') {
                // Retorno de respuesta
                $this->responder(400, ["error" => "Campos obligatorios faltantes"]);
            return;
            }

            /** @var Region|null $region */
            $region = Region::withInactive()->find($body['id']);
            if (!$region) { // Retorno de respuesta
                $this->responder(404, ["error" => "Registro no encontrado"]);
            return;
            }

            $region->update([
                'nombre' => $body['nombre'],
                'codigo' => $body['codigo'],
                'iso'    => $body['iso'],
                'pais'   => $body['pais'],
                'estado' => isset($body['estado']) ? (int)$body['estado'] : $region->estado
            ]);

            // Retorno de respuesta
            $this->responder(200, $region);
            return;
        } catch (\Exception $e) {
            // Retorno de respuesta
            $this->responder(500, ["error" => $e->getMessage()]);
            return;
        }
    }

    /**
     * @api {delete} /v2/regiones/{id} Eliminar Región (Soft Delete)
     * @param array<string, mixed> $params
     */
    public function delete(array $params = [], ?object $request = null): void
    {
        try {
            $body = $request ? $request->getParsedBody() : [];
            if (is_object($body)) $body = (array) $body;
            $id = $params['id'] ?? null;
            if (!$id) { // Retorno de respuesta
                $this->responder(400, ["error" => "ID requerido"]);
            return;
            }

            /** @var Region|null $region */
            $region = Region::withInactive()->find($id);
            if (!$region) { // Retorno de respuesta
                $this->responder(404, ["error" => "Registro no encontrado"]);
            return;
            }

            $region->update(['estado' => 0]);

            // Retorno de respuesta
            $this->responder(200, ["success" => true]);
            return;
        } catch (\Exception $e) {
            // Retorno de respuesta
            $this->responder(500, ["error" => $e->getMessage()]);
            return;
        }
    }

    /**
     * @api {get} /v2/regiones/paises Listar Países Activos para Select
     * @param array<string, mixed> $params
     */
    public function paises(array $params = [], ?object $request = null): void
    {
        try {
            $body = $request ? $request->getParsedBody() : [];
            if (is_object($body)) $body = (array) $body;
            $paises = Pais::withInactive()->orderBy('nombre', 'asc')->get();
            // Retorno de respuesta
            $this->responder(200, $paises);
            return;
        } catch (\Exception $e) {
            // Retorno de respuesta
            $this->responder(500, ["error" => $e->getMessage()]);
            return;
        }
    }
}
