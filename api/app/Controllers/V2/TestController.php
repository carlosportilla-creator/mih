<?php

declare(strict_types=1);

namespace App\Controllers\V2;

use App\Controllers\BaseController;
use App\Models\AcuerdoComercial;
use Psr\Http\Message\ServerRequestInterface as Request;

/**
 * Modelo/Controlador class
 */
class TestController extends BaseController
{
    /**
     * Muestra información del sistema V2.
     *
     * @param array $params Parámetros de la URL
     * @param Request $request Objeto Request PSR-7
     */
    public function status($params, Request $request)
    {
        // El blindaje ya está aplicado en el modelo BaseModel
        $count = AcuerdoComercial::count();

        // Retorno de respuesta
        $this->responder(200, "Arquitectura V2 Operativa", [
            "stack" => [
                "orm" => "Eloquent 13.x",
                "router" => "PSR-7",
                "db_status" => "Connected"
            ],
            "data_summary" => [
                "acuerdos_comerciales_activos" => $count
            ]
        ]);
            return;
    }

    /**
     * Ejemplo de obtención de un recurso específico.
     */
    public function showAcuerdo($params, Request $request)
    {
        $id = $params['id'] ?? null;

        if (!$id) {
            // Retorno de respuesta
            $this->responder(400, "ID no proporcionado");
            return;
        }

        $acuerdo = AcuerdoComercial::find($id);

        if (!$acuerdo) {
            // Retorno de respuesta
            $this->responder(404, "Acuerdo comercial no encontrado (o está inactivo por blindaje)");
            return;
        }

        // Retorno de respuesta
        $this->responder(200, $acuerdo);
            return;
    }
}
