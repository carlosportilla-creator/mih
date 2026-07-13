<?php
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxReporteZarpados
{

    use HttpRequestHandlerTrait;

    /**
     * Obtiene el Reporte de Contenedores Zarpados
     * Parámetros requeridos: fecha_inicio, fecha_fin
     */
    public function obtreportezarpados()
    {
        $params = [];

        if (!empty($_POST['fecha_inicio'])) {
            $params[] = 'fecha_inicio=' . urlencode($_POST['fecha_inicio']);
        }
        if (!empty($_POST['fecha_fin'])) {
            $params[] = 'fecha_fin=' . urlencode($_POST['fecha_fin']);
        }

        // Si faltan fechas, la API devolverá error, pero lo manejamos
        $queryString = !empty($params) ? '?' . implode('&', $params) : '';

        // Llamada a la API endpoint que creamos: /reportezarpados
        echo $this->makeHttpRequest('GET', "reportezarpados" . $queryString);
    }
}

foreach ($_POST as $campo => $valor) {
    if (method_exists(AjaxReporteZarpados::class, $campo)) {
        $items = new AjaxReporteZarpados();
        $items->$campo();
    }
}
