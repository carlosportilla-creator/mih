<?php
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxControlContenedores
{

    use HttpRequestHandlerTrait;

    /**
     * Obtiene el Control de Contenedores con filtros avanzados
     * Parámetros opcionales: fecha_inicio, fecha_fin, cliente, ot, despacho, agente, limite
     */
    public function obtcontrolcontenedores()
    {
        // Construir query string con todos los parámetros disponibles
        $params = [];

        if (!empty($_POST['fecha_inicio'])) {
            $params[] = 'fecha_inicio=' . urlencode($_POST['fecha_inicio']);
        }
        if (!empty($_POST['fecha_fin'])) {
            $params[] = 'fecha_fin=' . urlencode($_POST['fecha_fin']);
        }

        if (!empty($_POST['cliente'])) {
            $params[] = 'cliente=' . urlencode($_POST['cliente']);
        }
        if (!empty($_POST['ot'])) {
            $params[] = 'ot=' . urlencode($_POST['ot']);
        }
        if (!empty($_POST['despacho'])) {
            $params[] = 'despacho=' . urlencode($_POST['despacho']);
        }
        if (!empty($_POST['agente'])) {
            $params[] = 'agente=' . urlencode($_POST['agente']);
        }

        if (!empty($_POST['limite']) && is_numeric($_POST['limite'])) {
            $params[] = 'limite=' . urlencode($_POST['limite']);
        }

        $queryString = !empty($params) ? '?' . implode('&', $params) : '';
        echo $this->makeHttpRequest('GET', "controlcontenedores" . $queryString);
    }

    /**
     * Obtiene resumen estadístico del Control de Contenedores
     * Parámetros opcionales: fecha_inicio, fecha_fin, cliente, agente
     */
    public function obtresumencontrol()
    {
        $params = [];

        if (!empty($_POST['fecha_inicio'])) {
            $params[] = 'fecha_inicio=' . urlencode($_POST['fecha_inicio']);
        }
        if (!empty($_POST['fecha_fin'])) {
            $params[] = 'fecha_fin=' . urlencode($_POST['fecha_fin']);
        }

        if (!empty($_POST['cliente'])) {
            $params[] = 'cliente=' . urlencode($_POST['cliente']);
        }
        if (!empty($_POST['agente'])) {
            $params[] = 'agente=' . urlencode($_POST['agente']);
        }

        $queryString = !empty($params) ? '?' . implode('&', $params) : '';
        echo $this->makeHttpRequest('GET', "controlcontenedores/resumen" . $queryString);
    }

    /**
     * Obtiene Control Contenedores filtrado por cliente
     * Parámetros requeridos: nombre
     * Parámetros opcionales: fecha_inicio, fecha_fin, ot, agente, limite
     */
    public function obtcontrolcontenedoresporcliente()
    {
        if (empty($_POST['nombre'])) {
            echo json_encode([
                'status' => 400,
                'detalle' => 'El nombre del cliente es requerido'
            ]);
            return;
        }

        $params = [];

        if (!empty($_POST['fecha_inicio'])) {
            $params[] = 'fecha_inicio=' . urlencode($_POST['fecha_inicio']);
        }
        if (!empty($_POST['fecha_fin'])) {
            $params[] = 'fecha_fin=' . urlencode($_POST['fecha_fin']);
        }

        if (!empty($_POST['ot'])) {
            $params[] = 'ot=' . urlencode($_POST['ot']);
        }
        if (!empty($_POST['agente'])) {
            $params[] = 'agente=' . urlencode($_POST['agente']);
        }

        if (!empty($_POST['limite']) && is_numeric($_POST['limite'])) {
            $params[] = 'limite=' . urlencode($_POST['limite']);
        }

        $queryString = !empty($params) ? '?' . implode('&', $params) : '';
        $nombreCliente = urlencode($_POST['nombre']);

        echo $this->makeHttpRequest('GET', "controlcontenedores/cliente/$nombreCliente" . $queryString);
    }

    /**
     * Exporta el Control de Contenedores (usa el mismo endpoint que obtcontrolcontenedores)
     * Parámetros opcionales: fecha_inicio, fecha_fin, cliente, ot, despacho, agente
     */
    public function exportarcontrolcontenedores()
    {
        $params = [];

        if (!empty($_POST['fecha_inicio'])) {
            $params[] = 'fecha_inicio=' . urlencode($_POST['fecha_inicio']);
        }
        if (!empty($_POST['fecha_fin'])) {
            $params[] = 'fecha_fin=' . urlencode($_POST['fecha_fin']);
        }

        if (!empty($_POST['cliente'])) {
            $params[] = 'cliente=' . urlencode($_POST['cliente']);
        }
        if (!empty($_POST['ot'])) {
            $params[] = 'ot=' . urlencode($_POST['ot']);
        }
        if (!empty($_POST['despacho'])) {
            $params[] = 'despacho=' . urlencode($_POST['despacho']);
        }
        if (!empty($_POST['agente'])) {
            $params[] = 'agente=' . urlencode($_POST['agente']);
        }

        $queryString = !empty($params) ? '?' . implode('&', $params) : '';
        echo $this->makeHttpRequest('GET', "controlcontenedores" . $queryString);
    }
}

foreach ($_POST as $campo => $valor) {
    $items = new AjaxControlContenedores();
    if (method_exists(AjaxControlContenedores::class, $campo)) {
        $items->$campo();
    }
}
