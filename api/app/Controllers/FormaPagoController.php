<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\FormaPago;
use Log;
use Token;

/**
 * Controlador V2 para Forma de Pago
 *
 * @api V2
 */
class FormaPagoController extends BaseController
{
    /**
     * Lista todas las formas de pago.
     */
    public function index(): void
    {
        $token = $this->validar_token();
        if (class_exists('Log')) {
            Log::create($token, "Tipo bulto", "Listar Todo", "Listar Registros INDEX", "N/A");
        }

        $formaspago = FormaPago::withInactive()
            ->from('formapago as a')
            ->join('usuarios as b', 'a.usuario', '=', 'b.id')
            ->select('a.id', 'a.codigo', 'a.nombre', 'a.fecha', 'a.fechamodificacion', 'a.usuario', 'b.nombre as nombreusuario', 'a.estado')
            ->where('a.estado', '>=', 0)
            ->orderBy('a.id', 'asc')
            ->get();

        $this->responder(200, $formaspago);
    }

    /**
     * Lista formas de pago para select (estado = 1)
     */
    public function indexselect(): void
    {
        $token = $this->validar_token();
        if (class_exists('Log')) {
            Log::create($token, "Tipo bulto", "Listar Todo", "Listar Registros INDEX", "N/A");
        }

        $formaspago = FormaPago::where('estado', 1)->orderBy('id', 'asc')->get();

        $html = '<option value="0">Seleccione</option>';
        foreach ($formaspago as $fp) {
            $html .= '<option value="' . $fp->codigo . '">' . $fp->nombre . '</option>';
        }

        echo $html;
    }

    /**
     * Muestra una sola forma de pago.
     *
     * @param array<string, mixed> $args
     */
    public function show(array $args): void
    {
        $id = (int) $args['id'];
        $token = $this->validar_token();
        if (class_exists('Log')) {
            Log::create($token, "Tipo bulto", "Ver Registro", "N/A", " id " . $id);
        }

        $fp = FormaPago::withInactive()->find($id);

        if ($fp) {
            $this->responder(200, [$fp]);
        } else {
            $this->responder(404, "No hay ningún  registrado", ["total_registros" => 0]);
        }
    }

    /**
     * Crea una forma de pago.
     */
    public function create(): void
    {
        $token = $this->validar_token();

        $data = $this->getParsedData();
        $codigo = $data['codigo'] ?? '';
        $nombre = $data['nombre'] ?? '';
        $usuario = Token::obtener_atributo_token($token, 'id');

        $datosParaValidar = ['codigo' => $codigo, 'nombre' => $nombre];
        foreach ($datosParaValidar as $key => $value) {
            if (!preg_match('/^[(\\)\\=\\&\\$\\;\\-\\_\\*\\"\\<\\>\\?\\¿\\!\\¡\\:\\,\\.\\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', (string)$value)) {
                $this->responder(404, "Error en el campo " . $key);
                return;
            }
        }

        if (FormaPago::where('codigo', $codigo)->exists()) {
            $this->responder(404, "El Codigo de region ya existe en la base de datos");
            return;
        }
        if (FormaPago::where('nombre', $nombre)->exists()) {
            $this->responder(404, "El Nombre de Region ya existe en la base de datos");
            return;
        }

        $datosLog = ["codigo" => $codigo, "nombre" => $nombre, "usuario" => $usuario];
        if (class_exists('Log')) {
            Log::create($token, "Tipo bulto", "Nuevo", "N/A", json_encode($datosLog));
        }

        $fp = FormaPago::create([
            'codigo' => $codigo,
            'nombre' => $nombre,
            'usuario' => $usuario,
            'estado' => 1
        ]);

        $this->responder(200, [[$fp]]);
    }

    /**
     * Actualiza una forma de pago.
     */
    public function update(): void
    {
        $token = $this->validar_token();

        $data = $this->getParsedData();
        $id = (int) ($data['id'] ?? 0);
        $codigo = $data['codigo'] ?? '';
        $nombre = $data['nombre'] ?? '';
        $estado = (int) ($data['estado'] ?? 1);
        $usuario = Token::obtener_atributo_token($token, 'id');

        $datosParaValidar = ['codigo' => $codigo, 'nombre' => $nombre];
        foreach ($datosParaValidar as $key => $value) {
            if (!preg_match('/^[(\\)\\=\\&\\$\\;\\-\\_\\*\\"\\<\\>\\?\\¿\\!\\¡\\:\\,\\.\\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', (string)$value)) {
                $this->responder(404, "Error en el campo " . $key);
                return;
            }
        }

        if (FormaPago::where('codigo', $codigo)->where('id', '!=', $id)->exists()) {
            $this->responder(404, "El Codigo de region ya existe en la base de datos");
            return;
        }
        if (FormaPago::where('nombre', $nombre)->where('id', '!=', $id)->exists()) {
            $this->responder(404, "El Nombre de Region ya existe en la base de datos");
            return;
        }

        /** @var FormaPago|null $fp */
        $fp = FormaPago::withInactive()->find($id);
        if (!$fp) {
            $this->responder(404, "Registro no encontrado");
            return;
        }

        $antes = json_encode([$fp]);

        $fp->codigo = $codigo;
        $fp->nombre = $nombre;
        $fp->estado = $estado;
        
        $datosUpdate = [
            "codigo" => $codigo,
            "nombre" => $nombre,
            "id" => $id,
            "estado" => $estado,
            "usuario" => $usuario
        ];

        if (class_exists('Log')) {
            Log::create($token, "Fomrma Pago", "Actualizar", $antes !== false ? $antes : '', json_encode($datosUpdate));
        }

        $fp->save();

        $this->responder(200, "ok");
    }

    /**
     * Realiza un borrado lógico.
     *
     * @param array<string, mixed> $args
     */
    public function delete(array $args): void
    {
        $id = (int) $args['id'];
        $token = $this->validar_token();

        /** @var FormaPago|null $fp */
        $fp = FormaPago::withInactive()->find($id);
        if (!$fp) {
            $this->responder(404, "Registro no encontrado");
            return;
        }

        $antes = json_encode([$fp]);
        
        $fp->estado = 0;
        $fp->save();

        if (class_exists('Log')) {
            Log::create($token, "Tipo Bulto", "Eliminar", $antes !== false ? $antes : '', " id: " . $id);
        }

        $this->responder(200, "ok");
    }
}
