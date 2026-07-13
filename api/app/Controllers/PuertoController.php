<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Puerto;
use Illuminate\Database\Capsule\Manager as Capsule;
use Exception;
use Log;

class PuertoController extends BaseController
{
    /**
     * Listar Puertos
     *
     * @param array<string, mixed> $params
     */
    public function index(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $token = $this->validar_token();

        if (class_exists('Log')) {
            \Log::create($token, 'puertos', 'Listar Todo', 'Listar Registros INDEX', 'N/A');
        }

        $puertos = Puerto::withInactive()->orderBy('nombre', 'asc')->get();

        $this->responder(200, $puertos);
    }

    /**
     * Listar Puertos de Chile
     *
     * @param array<string, mixed> $params
     */
    public function indexChile(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $token = $this->validar_token();

        if (class_exists('Log')) {
            \Log::create($token, 'Puertos', 'Listar Todo', 'Listar Registros INDEX', 'N/A');
        }

        $puertos = Puerto::withInactive()->where('pais', 41)->orderBy('nombre', 'asc')->get();

        $this->responder(200, $puertos);
    }

    /**
     * Ver Puerto por ID
     *
     * @param array<string, mixed> $params
     */
    public function show(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $token = $this->validar_token();
        $id = $params['id'] ?? 0;

        if (class_exists('Log')) {
            \Log::create($token, 'puertos', 'Ver Registro', 'N/A', ' id ' . $id);
        }

        $puerto = Puerto::withInactive()->find($id);

        if ($puerto) {
            $this->responder(200, [$puerto]);
        } else {
            $this->responder(404, ['detalles' => 'No hay ningún registrado']);
        }
    }

    /**
     * Ver Puerto por Código Aduanero
     *
     * @param array<string, mixed> $params
     */
    public function showCodigo(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $token = $this->validar_token();
        $codigo = $params['id'] ?? 0;

        if (class_exists('Log')) {
            \Log::create($token, 'puertos', 'Ver Registro', 'N/A', ' id ' . $codigo);
        }

        $puertos = Puerto::withInactive()->where('codigo', $codigo)->get();

        if ($puertos->isNotEmpty()) {
            $this->responder(200, $puertos);
        } else {
            $this->responder(404, ['detalles' => 'No hay ningún registrado']);
        }
    }

    /**
     * Ver Puerto de Embarque por OT
     *
     * @param array<string, mixed> $params
     */
    public function showEmbarque(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $token = $this->validar_token();
        $ot = $params['ot'] ?? 0;

        if (class_exists('Log')) {
            \Log::create($token, 'puertos embarque', 'Ver Registro', 'N/A', ' id ' . $ot);
        }

        $puertos = Capsule::table('puertos as a')
            ->join('ot_puertoembarque as b', function ($join) {
                $join->on('a.id', '=', 'b.idpuerto')
                     ->orWhere(function ($query) {
                         $query->where('b.idpuerto', 0)
                               ->whereColumn('a.codigo', 'b.puerto');
                     });
            })
            ->where('b.ot', $ot)
            ->where('b.estado', 1)
            ->select('a.id', 'a.codigo', 'a.nombre', 'b.manifiesto', 'b.fechaedt', 'b.horaedt', 'b.idpuerto')
            ->get();

        if ($puertos->isNotEmpty()) {
            $this->responder(200, $puertos);
        } else {
            $this->responder(404, ['detalles' => 'No hay ningún registrado']);
        }
    }

    /**
     * Ver Puerto de Destino por OT
     *
     * @param array<string, mixed> $params
     */
    public function showDestino(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $token = $this->validar_token();
        $ot = $params['ot'] ?? 0;

        if (class_exists('Log')) {
            \Log::create($token, 'puertos destino', 'Ver Registro', 'N/A', ' id ' . $ot);
        }

        $puertos = Capsule::table('puertos as a')
            ->join('ot_puertodestino as b', function ($join) {
                $join->on('a.id', '=', 'b.idpuerto')
                     ->orWhere(function ($query) {
                         $query->where('b.idpuerto', 0)
                               ->whereColumn('a.codigo', 'b.puerto');
                     });
            })
            ->where('b.ot', $ot)
            ->where('a.estado', 1)
            ->where('b.estado', 1)
            ->select('a.id', 'a.codigo', 'a.nombre', 'a.pais', 'b.fechaeta', 'b.horaeta', 'b.idpuerto')
            ->get();

        if ($puertos->isNotEmpty()) {
            $this->responder(200, $puertos);
        } else {
            $this->responder(404, ['detalles' => 'No hay ningún registrado']);
        }
    }

    /**
     * Ver Compañía Transportadora por OT
     *
     * @param array<string, mixed> $params
     */
    public function showCompaniaOt(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $token = $this->validar_token();
        $ot = $params['ot'] ?? 0;

        if (class_exists('Log')) {
            \Log::create($token, 'puertos destino', 'Ver Registro', 'N/A', ' id ' . $ot);
        }

        $companias = Capsule::table('companiatransportadora as a')
            ->join('ot_compania as b', 'a.id', '=', 'b.compania')
            ->where('b.ot', $ot)
            ->where('b.estado', 1)
            ->select('a.id', 'b.compania', 'a.nombre', 'a.rut', 'a.pais as codigopais')
            ->get();

        if ($companias->isNotEmpty()) {
            $this->responder(200, $companias);
        } else {
            $this->responder(404, ['detalles' => 'No hay ningún registrado']);
        }
    }

    /**
     * Crear Puerto
     *
     * @param array<string, mixed> $params
     */
    public function create(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $token = $this->validar_token();
        $data = $this->getParsedData();
        $usuario_id = \Token::obtener_atributo_token($token, 'id');

        if (class_exists('Log')) {
            \Log::create($token, 'puertos', 'Nuevo', 'N/A', json_encode($data));
        }

        try {
            $datos = [
                'pais'    => $data['pais'] ?? null,
                'nombre'  => $data['nombre'] ?? '',
                'codigo'  => $data['codigo'] ?? '',
                'usuario' => $usuario_id,
                'estado'  => 1
            ];

            /** @var Puerto $puerto */
            $puerto = Puerto::create($datos);

            $this->responder(200, [ ['id' => $puerto->id] ]);
        } catch (Exception $e) {
            $this->responder(500, ['detalle' => $e->getMessage()]);
        }
    }

    /**
     * Actualizar Puerto
     *
     * @param array<string, mixed> $params
     */
    public function update(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $token = $this->validar_token();
        $data = $this->getParsedData();
        $id = $data['id'] ?? null;
        $usuario_id = \Token::obtener_atributo_token($token, 'id');

        if (class_exists('Log')) {
            \Log::create($token, 'puertos', 'Actualizar', 'N/A', json_encode($data));
        }

        try {
            /** @var Puerto|null $puerto */
            $puerto = Puerto::withInactive()->find($id);
            if (!$puerto) {
                $this->responder(404, ['detalle' => 'No encontrado']);
                return;
            }

            $datosUpdate = [
                'pais'    => $data['pais'] ?? $puerto->pais,
                'nombre'  => $data['nombre'] ?? $puerto->nombre,
                'codigo'  => $data['codigo'] ?? $puerto->codigo,
                'estado'  => $data['estado'] ?? $puerto->estado,
                'usuario' => $usuario_id
            ];

            $puerto->update($datosUpdate);

            $this->responder(200, 'ok');
        } catch (Exception $e) {
            $this->responder(500, ['detalle' => $e->getMessage()]);
        }
    }

    /**
     * Eliminar (Soft Delete) Puerto
     *
     * @param array<string, mixed> $params
     */
    public function delete(array $params = [], ?object $request = null): void
    {
        $this->request = $request;
        $token = $this->validar_token();
        $id = $params['id'] ?? null;

        if (class_exists('Log')) {
            \Log::create($token, 'puertos', 'Eliminar', 'N/A', 'id ' . $id);
        }

        try {
            /** @var Puerto|null $puerto */
            $puerto = Puerto::withInactive()->find($id);
            if (!$puerto) {
                $this->responder(404, ['detalle' => 'No está autorizado para borrar']);
                return;
            }

            // Usamos delete de BaseModel o actualizamos el estado
            $puerto->estado = 0;
            $puerto->save();

            $this->responder(200, 'Se ha borrado con exito');
        } catch (Exception $e) {
            $this->responder(500, ['detalle' => $e->getMessage()]);
        }
    }
}
