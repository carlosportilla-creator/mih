<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Banco;
use Log;

class BancoController extends BaseController
{
    /**
     * Listar todos los bancos
     *
     * @param array<string, mixed> $params
     */
    public function index(array $params = [], ?object $request = null): void
    {
        // Validación de token y permisos

        $this->request = $request;
        $token = $this->validar_token();

        // Para el mantenedor se requiere listar todos los registros (activos e inactivos).
        $bancos = Banco::withInactive()->with('usuarioRel')->orderBy('nombre', 'asc')->get();

        if (class_exists('Log')) {
            \Log::create($token, "Bancos", "Listar Todo", "N/A", "N/A");
        }

        if ($bancos->isNotEmpty()) {
            $this->responder(200, $bancos);
        } else {
            $this->responder(404, "No hay registros");
        }
    }

    /**
     * Mostrar un banco específico
     *
     * @param array<string, mixed> $params
     */
    public function show(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $id            = $params['bancos'] ?? $params['id'] ?? 0;
        $token = $this->validar_token();

        $banco = Banco::withInactive()->with('usuarioRel')->find($id);

        if ($banco) {
            if (class_exists('Log')) {
                \Log::create($token, "Bancos", "Ver Registro", "N/A", "id $id");
            }
            $this->responder(200, [$banco]);
        } else {
            $this->responder(404, "No se encontró el registro");
        }
    }

    /**
     * Crear un nuevo banco
     *
     * @param array<string, mixed> $params
     */
    public function create(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $token = $this->validar_token();
        $data = $this->getParsedData();

        $schema = [
            "nombre"      => ["required", "string"]
        ];

        $errors = \App\Helpers\SchemaValidator::validate($data, $schema);
        if ($errors) {
            $this->responder(400, "Errores de validación de datos", ["errores" => $errors]);
            return;
        }

        $datos = [
            "nombre"      => $data["nombre"],
            "usuario"     => \Token::obtener_atributo_token($token, 'id'),
            "estado"      => 1
        ];

        try {
            // Ejecución de consulta
            $nuevoBanco = Banco::create($datos);

            if (class_exists('Log')) {
                \Log::create($token, "Bancos", "Nuevo (Eloquent)", "N/A", json_encode($datos));
            }

            $this->responder(200, [$nuevoBanco]);
        } catch (\Exception $e) {
            $this->responder(500, $e->getMessage());
        }
    }

    /**
     * Actualizar un banco existente
     *
     * @param array<string, mixed> $params
     */
    public function update(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $token = $this->validar_token();
        $data = $this->getParsedData();

        $schema = [
            "id"          => ["required", "int"],
            "nombre"      => ["string"],
            "estado"      => ["int"]
        ];

        $errors = \App\Helpers\SchemaValidator::validate($data, $schema);
        if ($errors) {
            $this->responder(400, "Errores de validación de datos", ["errores" => $errors]);
            return;
        }

        $id = $data["id"];

        /** @var Banco|null $banco */
        $banco = Banco::withInactive()->find($id);

        if (!$banco) {
            $this->responder(404, "Registro no encontrado");
            return;
        }

        $datosUpdate = [
            "nombre"      => $data["nombre"] ?? $banco->nombre,
            "estado"      => $data["estado"] ?? $banco->estado,
            "usuario"     => \Token::obtener_atributo_token($token, 'id')
        ];

        try {
            $banco->update($datosUpdate);

            if (class_exists('Log')) {
                \Log::create($token, "Bancos", "Actualizar (Eloquent)", "N/A", json_encode($datosUpdate));
            }

            $this->responder(200, "ok");
        } catch (\Exception $e) {
            $this->responder(500, $e->getMessage());
        }
    }

    /**
     * Eliminar lógicamente un banco
     *
     * @param array<string, mixed> $params
     */
    public function delete(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $token         = $this->validar_token();
        $id            = $params['bancos'] ?? $params['id'] ?? null;

        $banco = Banco::withInactive()->find($id);

        if ($banco) {
            $banco->delete();

            if (class_exists('Log')) {
                \Log::create($token, "Bancos", "Eliminar (Eloquent)", "N/A", "id $id");
            }
            $this->responder(200, "Se ha borrado con exito");
        } else {
            $this->responder(404, "Registro no encontrado");
        }
    }
}
