<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\TipoDocumentoPago;
use Exception;

class TipoDocumentoPagoController extends BaseController
{
    /**
     * @api GET /v2/tipodocumentopago
     * @param array<string, mixed> $params
     * @param object|null $request
     * @return void
     */
    public function index(array $params = [], ?object $request = null): void
    {
        $this->validar_token();

        try {
            $tipos = TipoDocumentoPago::withInactive()->orderBy('tipo', 'asc')->get();
            $this->responder(200, $tipos->toArray());
        } catch (Exception $e) {
            error_log("Error listando tipodocumentopago: " . $e->getMessage());
            $this->responder(500, ["mensaje" => "Error interno del servidor"]);
        }
    }

    /**
     * @api GET /v2/tipodocumentopago/{id}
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
            /** @var TipoDocumentoPago|null $tipoDoc */
            $tipoDoc = TipoDocumentoPago::withInactive()->find($params['id']);

            if (!$tipoDoc) {
                $this->responder(404, ["mensaje" => "Tipo de documento de pago no encontrado"]);
                return;
            }

            $this->responder(200, $tipoDoc->toArray());
        } catch (Exception $e) {
            error_log("Error consultando tipodocumentopago: " . $e->getMessage());
            $this->responder(500, ["mensaje" => "Error interno del servidor"]);
        }
    }

    /**
     * @api POST /v2/tipodocumentopago
     * @param array<string, mixed> $params
     * @param object|null $request
     * @return void
     */
    public function create(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $token = $this->validar_token();

        $data = $this->getParsedData();

        if (empty($data['codigo']) || empty($data['tipo'])) {
            $this->responder(400, ["mensaje" => "Datos incompletos"]);
            return;
        }

        if (!preg_match('/^[(\\)\\=\\&\\$\\;\\-\\_\\*\\"\\<\\>\\?\\¿\\!\\¡\\:\\,\\.\\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $data['codigo']) ||
            !preg_match('/^[(\\)\\=\\&\\$\\;\\-\\_\\*\\"\\<\\>\\?\\¿\\!\\¡\\:\\,\\.\\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $data['tipo'])) {
            $this->responder(400, ["mensaje" => "Error en los campos (caracteres no válidos)"]);
            return;
        }

        try {
            $existe = TipoDocumentoPago::withInactive()
                ->where('codigo', $data['codigo'])
                ->orWhere('tipo', $data['tipo'])
                ->first();

            if ($existe) {
                $this->responder(400, ["mensaje" => "El Código o Tipo ya existe en la base de datos"]);
                return;
            }

            $usuarioId = ($token === 'TOKEN_TEST_MODE') ? 1 : (\Token::obtener_atributo_token((string)$token, 'id') ?? 1);

            /** @var TipoDocumentoPago $tipoDoc */
            $tipoDoc = TipoDocumentoPago::create([
                'codigo' => trim((string)$data['codigo']),
                'tipo' => trim((string)$data['tipo']),
                'usuario' => $usuarioId,
                'estado' => 1
            ]);

            $this->responder(200, ["mensaje" => "ok", "id" => $tipoDoc->id]);
        } catch (Exception $e) {
            error_log("Error creando tipodocumentopago: " . $e->getMessage());
            $this->responder(500, ["mensaje" => "Error interno del servidor"]);
        }
    }

    /**
     * @api POST /v2/tipodocumentopago/update
     * @param array<string, mixed> $params
     * @param object|null $request
     * @return void
     */
    public function update(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $this->validar_token();

        $data = $this->getParsedData();

        if (empty($data['id']) || empty($data['codigo']) || empty($data['tipo'])) {
            $this->responder(400, ["mensaje" => "Datos incompletos"]);
            return;
        }

        if (!preg_match('/^[(\\)\\=\\&\\$\\;\\-\\_\\*\\"\\<\\>\\?\\¿\\!\\¡\\:\\,\\.\\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $data['codigo']) ||
            !preg_match('/^[(\\)\\=\\&\\$\\;\\-\\_\\*\\"\\<\\>\\?\\¿\\!\\¡\\:\\,\\.\\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $data['tipo'])) {
            $this->responder(400, ["mensaje" => "Error en los campos (caracteres no válidos)"]);
            return;
        }

        try {
            /** @var TipoDocumentoPago|null $tipoDoc */
            $tipoDoc = TipoDocumentoPago::withInactive()->find($data['id']);

            if (!$tipoDoc) {
                $this->responder(404, ["mensaje" => "Tipo de documento de pago no encontrado"]);
                return;
            }

            if ($tipoDoc->codigo !== $data['codigo'] || $tipoDoc->tipo !== $data['tipo']) {
                $existe = TipoDocumentoPago::withInactive()
                    ->where('id', '!=', $data['id'])
                    ->where(function ($query) use ($data) {
                        $query->where('codigo', $data['codigo'])
                              ->orWhere('tipo', $data['tipo']);
                    })
                    ->first();

                if ($existe) {
                    $this->responder(400, ["mensaje" => "El Código o Tipo ya existe en otro registro"]);
                    return;
                }
            }

            $tipoDoc->update([
                'codigo' => trim((string)$data['codigo']),
                'tipo' => trim((string)$data['tipo']),
                'estado' => isset($data['estado']) ? (int)$data['estado'] : $tipoDoc->estado
            ]);

            $this->responder(200, ["mensaje" => "Registro exitoso, ha sido actualizado"]);
        } catch (Exception $e) {
            error_log("Error actualizando tipodocumentopago: " . $e->getMessage());
            $this->responder(500, ["mensaje" => "Error interno del servidor"]);
        }
    }

    /**
     * @api DELETE /v2/tipodocumentopago/{id}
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
            /** @var TipoDocumentoPago|null $tipoDoc */
            $tipoDoc = TipoDocumentoPago::find($params['id']);

            if (!$tipoDoc) {
                $this->responder(404, ["mensaje" => "Tipo de documento de pago no encontrado"]);
                return;
            }

            // Eliminación lógica
            $tipoDoc->update(['estado' => 0]);

            $this->responder(200, ["mensaje" => "Se ha borrado con exito"]);
        } catch (Exception $e) {
            error_log("Error eliminando tipodocumentopago: " . $e->getMessage());
            $this->responder(500, ["mensaje" => "Error interno del servidor"]);
        }
    }
}
