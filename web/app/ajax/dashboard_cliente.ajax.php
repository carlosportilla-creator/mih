<?php
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

/**
 * AJAX Bridge para Dashboard Cliente
 */
class AjaxDashboardCliente
{
    use HttpRequestHandlerTrait;

    /**
     * Obtiene los datos del dashboard desde la API
     */
    public function obtdashboardcliente()
    {
        $params = [];

        if (!empty($_POST['fecha_inicio'])) {
            $params[] = 'fecha_inicio=' . urlencode($_POST['fecha_inicio']);
        }
        if (!empty($_POST['fecha_fin'])) {
            $params[] = 'fecha_fin=' . urlencode($_POST['fecha_fin']);
        }

        $queryString = !empty($params) ? '?' . implode('&', $params) : '';

        // Petición al endpoint de la API
        echo $this->makeHttpRequest('GET', "dashboardcliente" . $queryString);
    }
}

// Escuchar peticiones
foreach ($_POST as $campo => $valor) {
    if (method_exists(AjaxDashboardCliente::class, $campo)) {
        $items = new AjaxDashboardCliente();
        $items->$campo();
    }
}
