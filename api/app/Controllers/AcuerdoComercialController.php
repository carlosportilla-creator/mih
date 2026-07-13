<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\AcuerdoComercial;
use Log;

/**
 * Modelo/Controlador class 
 */
class AcuerdoComercialController extends BaseController {

    /**
     * Listar todos los acuerdos comerciales activos e inactivos
     * @param array<string, mixed> $params
     */
    public function index(array $params = [], ?object $request = null): void
    {
        // Validación de token y permisos
        
        $this->request = $request;
        $token = $this->validar_token();

        // Para el mantenedor se requiere listar todos los registros
        // [HITO] Se aplica withInactive() para asegurar carga de eliminados lógicos si los hay.
        $acuerdos = AcuerdoComercial::withInactive()
            ->with(['usuarioRel', 'paisRel', 'tipoAcuerdoRel'])
            ->orderBy('nombre', 'asc')
            ->get();

        if (class_exists('Log')) {
            \Log::create($token, "Acuerdos Comerciales", "Listar Todo", "N/A", "N/A");
        }

        if ($acuerdos->isNotEmpty()) {
            $this->responder(200, $acuerdos);
        } else {
            $this->responder(404, "No hay registros");
        }
    }

    /**
     * Mostrar un acuerdo comercial específico
     * @param array<string, mixed> $params
     */
    public function show(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $id = $params["acuerdoscomerciales"] ?? $params["id"] ?? 0;
        $token = $this->validar_token();

        $acuerdo = AcuerdoComercial::withInactive()
            ->with(['usuarioRel', 'paisRel', 'tipoAcuerdoRel'])
            ->find($id);

        if ($acuerdo) {
            if (class_exists('Log')) {
                \Log::create($token, "Acuerdos Comerciales", "Ver Registro", "N/A", "id $id");
            }
            $this->responder(200, [$acuerdo]);
        } else {
            $this->responder(404, "No se encontró el registro");
        }
    }

    /**
     * Crear un nuevo acuerdo comercial
     * @param array<string, mixed> $params
     */
    public function create(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $token = $this->validar_token();
        $data = $this->getParsedData();
        
        $schema = [
            "tipoacuerdo" => ["required", "int"],
            "pais"        => ["int"],
            "sigla"       => ["required", "string"],
            "nombre"      => ["required", "string"],
            "codigo"      => ["required", "string"] // en bd es int, pero recibimos string del form que el Validator/ORM puede castear, o exigimos "string" si viene texto.
        ];

        $errors = \App\Helpers\SchemaValidator::validate($data, $schema);
        if ($errors) {
            $this->responder(400, "Errores de validación de datos", ["errores" => $errors]);
            return;
        }

        $datos = [
            "tipoacuerdo" => $data["tipoacuerdo"],
            "pais"        => $data["pais"],
            "sigla"       => $data["sigla"],
            "nombre"      => $data["nombre"],
            "codigo"      => $data["codigo"],
            "usuario"     => \Token::obtener_atributo_token($token, 'id'),
            "estado"      => 1
        ];

        try {
            // Ejecución de consulta
            $nuevo = AcuerdoComercial::create($datos);
            
            if (class_exists('Log')) {
                \Log::create($token, "Acuerdos Comerciales", "Nuevo (Eloquent)", "N/A", json_encode($datos));
            }

            $this->responder(200, [$nuevo]);
        } catch (\Exception $e) {
            $this->responder(500, $e->getMessage());
        }
    }

    /**
     * Actualizar un acuerdo comercial existente
     * @param array<string, mixed> $params
     */
    public function update(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $token = $this->validar_token();
        $data = $this->getParsedData();
        
        $schema = [
            "id"          => ["required", "int"],
            "tipoacuerdo" => ["int"],
            "pais"        => ["int"],
            "sigla"       => ["string"],
            "nombre"      => ["string"],
            "codigo"      => ["string"],
            "estado"      => ["int"]
        ];

        $errors = \App\Helpers\SchemaValidator::validate($data, $schema);
        if ($errors) {
            $this->responder(400, "Errores de validación de datos", ["errores" => $errors]);
            return;
        }

        $id = $data["id"];
        /** @var AcuerdoComercial|null $acuerdo */
        $acuerdo = AcuerdoComercial::withInactive()->find($id);

        if (!$acuerdo) {
            $this->responder(404, "Registro no encontrado");
            return;
        }

        $datosUpdate = [
            "tipoacuerdo" => $data["tipoacuerdo"] ?? $acuerdo->tipoacuerdo,
            "pais"        => $data["pais"] ?? $acuerdo->pais,
            "sigla"       => $data["sigla"] ?? $acuerdo->sigla,
            "nombre"      => $data["nombre"] ?? $acuerdo->nombre,
            "codigo"      => $data["codigo"] ?? $acuerdo->codigo,
            "estado"      => $data["estado"] ?? $acuerdo->estado,
            "usuario"     => \Token::obtener_atributo_token($token, 'id')
        ];

        try {
            $acuerdo->update($datosUpdate);
            
            if (class_exists('Log')) {
                \Log::create($token, "Acuerdos Comerciales", "Actualizar (Eloquent)", "N/A", json_encode($datosUpdate));
            }

            $this->responder(200, "ok");
        } catch (\Exception $e) {
            $this->responder(500, $e->getMessage());
        }
    }

    /**
     * Eliminar lógicamente un acuerdo
     * @param array<string, mixed> $params
     */
    public function delete(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $token = $this->validar_token();
        $id = $params["acuerdoscomerciales"] ?? $params["id"] ?? null;

        $acuerdo = AcuerdoComercial::withInactive()->find($id);

        if ($acuerdo) {
            $acuerdo->delete(); // BaseModel ya maneja el update estado=0 lógicamente
            
            if (class_exists('Log')) {
                \Log::create($token, "Acuerdos Comerciales", "Eliminar (Eloquent)", "N/A", "id $id");
            }
            $this->responder(200, "Se ha borrado con exito");
        } else {
            $this->responder(404, "Registro no encontrado");
        }
    }

    /**
     * Obtener tipos de acuerdos comerciales para select
     * @param array<string, mixed> $params
     */
    public function tipos(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $this->validar_token(); // Auth simple
        
        $tipos = \App\Models\TipoAcuerdo::orderBy('nombre', 'asc')->get();
        
        if ($tipos->isNotEmpty()) {
            $this->responder(200, $tipos);
        } else {
            $this->responder(404, "No hay tipos de acuerdos");
        }
    }

    /**
     * Obtener países para select
     * @param array<string, mixed> $params
     */
    public function paises(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $this->validar_token();
        
        $paises = \App\Models\Pais::orderBy('nombre', 'asc')->get();
        
        if ($paises->isNotEmpty()) {
            $this->responder(200, $paises);
        } else {
            $this->responder(404, "No hay países");
        }
    }
}
