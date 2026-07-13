<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxControlOperativoCargas
{

    use HttpRequestHandlerTrait;

    /**
     * Obtiene el Control Operativo Cargas con filtros básicos
     * Parámetros opcionales: dus_id, instructivo
     */
    public function obtcontroloperativocargas()
    {
        // Construir query string con parámetros disponibles
        $params = [];

        if (!empty($_POST['fecha_inicio'])) {
            $params[] = 'fecha_inicio=' . urlencode($_POST['fecha_inicio']);
        }
        if (!empty($_POST['fecha_fin'])) {
            $params[] = 'fecha_fin=' . urlencode($_POST['fecha_fin']);
        }
        if (!empty($_POST['dus_id']) && is_numeric($_POST['dus_id'])) {
            $params[] = 'dus_id=' . urlencode($_POST['dus_id']);
        }
        if (!empty($_POST['instructivo']) && is_numeric($_POST['instructivo'])) {
            $params[] = 'instructivo=' . urlencode($_POST['instructivo']);
        }

        $queryString = !empty($params) ? '?' . implode('&', $params) : '';
        echo $this->makeHttpRequest('GET', "controloperativocargas" . $queryString);
    }

    /**
     * Obtiene Control Operativo Cargas filtrado por rango de fechas
     * Parámetros opcionales: fecha_desde, fecha_hasta, codigo_despachador
     */
    public function obtporfecha()
    {
        $params = [];

        if (!empty($_POST['fecha_desde'])) {
            $params[] = 'fecha_desde=' . urlencode($_POST['fecha_desde']);
        }
        if (!empty($_POST['fecha_hasta'])) {
            $params[] = 'fecha_hasta=' . urlencode($_POST['fecha_hasta']);
        }
        if (!empty($_POST['codigo_despachador'])) {
            $params[] = 'codigo_despachador=' . urlencode($_POST['codigo_despachador']);
        }

        $queryString = !empty($params) ? '?' . implode('&', $params) : '';
        echo $this->makeHttpRequest('GET', "controloperativocargas/porfecha" . $queryString);
    }

    /**
     * Obtiene resumen estadístico del Control Operativo Cargas
     * Parámetros opcionales: cliente
     */
    public function obtresumen()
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

        $queryString = !empty($params) ? '?' . implode('&', $params) : '';
        echo $this->makeHttpRequest('GET', "controloperativocargas/resumen" . $queryString);
    }

    /**
     * Exporta el Control Operativo Cargas (usa el mismo endpoint que obtcontroloperativocargas)
     * Parámetros opcionales: dus_id, instructivo
     */
    public function exportarcontroloperativocargas()
    {
        $params = [];

        if (!empty($_POST['fecha_inicio'])) {
            $params[] = 'fecha_inicio=' . urlencode($_POST['fecha_inicio']);
        }
        if (!empty($_POST['fecha_fin'])) {
            $params[] = 'fecha_fin=' . urlencode($_POST['fecha_fin']);
        }
        if (!empty($_POST['dus_id']) && is_numeric($_POST['dus_id'])) {
            $params[] = 'dus_id=' . urlencode($_POST['dus_id']);
        }
        if (!empty($_POST['instructivo']) && is_numeric($_POST['instructivo'])) {
            $params[] = 'instructivo=' . urlencode($_POST['instructivo']);
        }

        $queryString = !empty($params) ? '?' . implode('&', $params) : '';
        echo $this->makeHttpRequest('GET', "controloperativocargas" . $queryString);
    }
}

foreach ($_POST as $campo => $valor) {
    $items = new AjaxControlOperativoCargas();
    if (method_exists(AjaxControlOperativoCargas::class, $campo)) {
        $items->$campo();
    }
}
