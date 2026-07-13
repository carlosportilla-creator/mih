<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\FpGravamen;
use Log;
use Token;

class FpGravamenController extends BaseController
{
    /**
     * Listar todos los registros (estado > 0)
     */
    public function index(): void
    {
        $token = $this->validar_token();

        // Obtener todos los registros con la relación de usuario creador
        $sql = FpGravamen::with('usuarioRel')->orderBy('id', 'desc')->get();

        if (class_exists('Log')) {
            Log::create($token, "fpgravamenes", "Listar Todo", "Listar Registros INDEX", "N/A");
        }

        if ($sql->isNotEmpty()) {
            // Utilizamos responder para estandarizar (el legacy enviaba json directo en vez de usar $json, pero la regla v2 exige usar responder)
            $this->responder(200, $sql);
        } else {
            $this->responder(404, "No hay ningún  registrado", ["total_registros" => 0]);
        }
    }

    /**
     * Mostrar un registro específico
     * @param array<string, mixed> $params
     */
    public function show(array $params): void
    {
        $token = $this->validar_token();
        $id = (int) $params['id'];

        /** @var FpGravamen|null $fpGravamen */
        $fpGravamen = FpGravamen::with('usuarioRel')->find($id);

        if (class_exists('Log')) {
            Log::create($token, "fpgravamenes", "Ver Registro", "N/A", " id " . $id);
        }

        if ($fpGravamen) {
            $this->responder(200, [$fpGravamen]); // En legacy se enviaba un array contenedor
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
        
        // Regla v2 obligatoria: extraer ID del usuario desde JWT, no desde el payload
        $usuario_id = (int) \Token::obtener_atributo_token($token, 'id');

        $datos = [
            "codigo" => isset($body["codigo"]) ? (int) $body["codigo"] : 0,
            "tipo" => $body["tipo"] ?? "",
            "sigla" => $body["sigla"] ?? "",
            "usuario" => $usuario_id
        ];

        // Validación de regex del código legacy
        foreach ($datos as $key => $valueDatos) {
            // El legacy validaba todo el payload (excepto que el regex no es adecuado para enteros o arreglos sin castear a string)
            // Se asume que $valueDatos es string para el preg_match
            if ($key !== 'codigo' && $key !== 'usuario' && !preg_match('/^[(\)\=\&\$\;\-\_\*\"\<\>\?\¿\!\¡\:\,\.\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', (string) $valueDatos)) {
                $this->responder(404, "Error en el campo " . $key);
            }
        }

        if (class_exists('Log')) {
            Log::create($token, "fpgravamenes", "Nuevo", "N/A", json_encode($datos));
        }

        /** @var FpGravamen $fpGravamen */
        $fpGravamen = FpGravamen::create($datos);

        if ($fpGravamen) {
            $this->responder(200, [["id" => $fpGravamen->id]]);
        } else {
            $this->responder(404, "Error al insertar");
        }
    }

    /**
     * Actualizar un registro existente
     * @param array<string, mixed> $params
     */
    public function update(array $params): void
    {
        $token = $this->validar_token();
        $body = $this->getParsedData();
        $id = (int) ($body['id'] ?? 0);

        /** @var FpGravamen|null $fpGravamen */
        $fpGravamen = FpGravamen::find($id);

        if (!$fpGravamen) {
            $this->responder(404, "Registro no encontrado");
        }

        $datosUpdate = [
            "codigo" => isset($body["codigo"]) ? (int) $body["codigo"] : $fpGravamen->codigo,
            "tipo" => $body["tipo"] ?? $fpGravamen->tipo,
            "sigla" => $body["sigla"] ?? $fpGravamen->sigla
        ];

        // Validación de regex
        foreach ($datosUpdate as $key => $valueDatos) {
             if ($key !== 'codigo' && !preg_match('/^[(\)\=\&\$\;\-\_\*\"\<\>\?\¿\!\¡\:\,\.\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', (string) $valueDatos)) {
                $this->responder(404, "Error en el campo " . $key);
            }
        }

        $datosLog = [
            "id" => $id,
            "codigo" => $datosUpdate["codigo"],
            "tipo" => $datosUpdate["tipo"],
            "sigla" => $datosUpdate["sigla"]
        ];

        if (class_exists('Log')) {
            $antes = json_encode([$fpGravamen->toArray()]);
            $despues = json_encode($datosLog);
            Log::create($token, "fpgravamenes", "Actualizar", $antes, $despues);
        }

        $fpGravamen->update($datosUpdate);

        $this->responder(200, "Registro exitoso, ha sido actualizado");
    }

    /**
     * Eliminar (borrado lógico) un registro
     * @param array<string, mixed> $params
     */
    public function delete(array $params): void
    {
        $token = $this->validar_token();
        $id = (int) $params['id'];

        /** @var FpGravamen|null $fpGravamen */
        $fpGravamen = FpGravamen::find($id);

        if (!$fpGravamen) {
            $this->responder(404, "No está autorizado para borrar ");
        }

        if (class_exists('Log')) {
            Log::create($token, "fpgravamenes", "Eliminar", "N/A", "id " . $id);
        }

        $fpGravamen->delete();

        $this->responder(200, "Se ha borrado con exito");
    }
}
