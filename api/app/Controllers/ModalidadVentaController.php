<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\ModalidadVenta;
use Log;
use Token;

class ModalidadVentaController extends BaseController
{
    /**
     * Listar todos los registros
     */
    public function index(): void
    {
        $token = $this->validar_token();

        // Obtener todos los registros activos (Global Scope de BaseModel se encarga si estado > 0)
        // Pero si es para mantenedores con withInactive(), lo usamos.
        $sql = ModalidadVenta::orderBy('id', 'desc')->get();

        if (class_exists('Log')) {
            Log::create($token, "modalidadventa", "Listar Todo", "Listar Registros INDEX", "N/A");
        }

        $this->responder(200, $sql);
    }

    /**
     * Mostrar un registro específico
     * @param array<string, mixed> $params
     */
    public function show(array $params): void
    {
        $token = $this->validar_token();
        $id = (int) $params['id'];

        // En V1 la busqueda tomaba `$id["modalidadventa"]`
        /** @var ModalidadVenta|null $modalidadVenta */
        $modalidadVenta = ModalidadVenta::find($id);

        if (class_exists('Log')) {
            Log::create($token, "modalidadventa", "Ver Registro", "N/A", " id " . $id);
        }

        if ($modalidadVenta) {
            $this->responder(200, [$modalidadVenta]);
        } else {
            $this->responder(404, "No hay ningún  registrado", ["total_registros" => 0]);
        }
    }

    /**
     * Crear un nuevo registro
     */
    public function create(): void
    {
        $token = $this->validar_token();
        $body = $this->getParsedData();

        // Auditoría Estricta V2
        $usuarioId = Token::obtener_atributo_token($token, 'id');

        $datos = [
            'nombre' => $body['nombre'] ?? '',
            'codigo' => $body['codigo'] ?? '',
            'usuario' => $usuarioId,
            'estado' => 1
        ];

        if (class_exists('Log')) {
            Log::create($token, "modalidadventa", "Nuevo", "N/A", json_encode($datos));
        }

        /** @var ModalidadVenta $create */
        $create = ModalidadVenta::create($datos);

        // V1 devolvía [{ "id": X }] al crear
        if ($create) {
            $this->responder(200, [["id" => $create->getAttribute('id')]]);
        } else {
            $this->responder(404, "Error al crear");
        }
    }

    /**
     * Actualizar un registro existente
     */
    public function update(): void
    {
        $token = $this->validar_token();
        $body = $this->getParsedData();

        $usuarioId = Token::obtener_atributo_token($token, 'id');
        $id = (int) ($body['id'] ?? 0);

        $datos = [
            'id' => $id,
            'nombre' => $body['nombre'] ?? '',
            'codigo' => $body['codigo'] ?? '',
            'estado' => (int) ($body['estado'] ?? 1),
            'usuario' => $usuarioId
        ];

        if (class_exists('Log')) {
            Log::create($token, "modalidadventa", "Actualizar", "N/A", json_encode($datos));
        }

        /** @var ModalidadVenta|null $modalidadVenta */
        $modalidadVenta = ModalidadVenta::find($id);
        
        if ($modalidadVenta) {
            $modalidadVenta->update([
                'nombre' => $datos['nombre'],
                'codigo' => $datos['codigo'],
                'estado' => $datos['estado'],
                'usuario' => $datos['usuario']
            ]);
            $this->responder(200, "ok"); // V1 devolvía "ok"
        } else {
            $this->responder(404, "Registro no encontrado");
        }
    }

    /**
     * Borrado lógico
     * @param array<string, mixed> $params
     */
    public function delete(array $params): void
    {
        $token = $this->validar_token();
        $id = (int) $params['id'];

        if (class_exists('Log')) {
            Log::create($token, "modalidadventa", "Eliminar", "N/A", "id " . $id);
        }

        /** @var ModalidadVenta|null $modalidadVenta */
        $modalidadVenta = ModalidadVenta::find($id);

        if ($modalidadVenta) {
            $modalidadVenta->update(['estado' => 0]);
            $this->responder(200, "Se ha borrado con exito");
        } else {
            $this->responder(404, "No está autorizado para borrar ");
        }
    }
}
