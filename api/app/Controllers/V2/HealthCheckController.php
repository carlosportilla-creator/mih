<?php

declare(strict_types=1);

namespace App\Controllers\V2;

use App\Controllers\BaseController;
use App\Models\AcuerdoComercial;
use Psr\Http\Message\ServerRequestInterface as Request;

/**
 * Modelo/Controlador class
 */
class HealthCheckController extends BaseController
{
    /**
     * Muestra información de salud del sistema V2.
     *
     * @param array $params Parámetros de la URL
     * @param Request $request Objeto Request PSR-7
     */
    public function status($params, Request $request)
    {
        try {
            // Verificación básica de conectividad a BD usando un conteo rápido
            $count = AcuerdoComercial::count();

            // Retorno de respuesta
            $this->responder(200, "Arquitectura V2 Operativa", [
                "stack" => [
                    "orm" => "Eloquent",
                    "router" => "PSR-7",
                    "db_status" => "Connected"
                ],
                "data_summary" => [
                    "acuerdos_comerciales_activos" => $count
                ]
            ]);
            return;
        } catch (\Exception $e) {
            // Retorno de respuesta
            $this->responder(500, "Error en la conexión a la Base de Datos V2", [
                "db_status" => "Disconnected",
                "error" => $e->getMessage()
            ]);
            return;
        }
    }
}
