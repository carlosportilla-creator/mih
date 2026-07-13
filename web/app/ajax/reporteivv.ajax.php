<?php
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxReporteIVV
{
    use HttpRequestHandlerTrait;

    /**
     * Obtiene el Reporte de Informe de Valor y Variación (IVV)
     * Parámetros requeridos: fecha_inicio, fecha_fin
     */
    public function obtreporteivv()
    {
        $params = [];

        if (!empty($_POST['fecha_inicio'])) {
            $params[] = 'fecha_inicio=' . urlencode($_POST['fecha_inicio']);
        }
        if (!empty($_POST['ot'])) {
            $params[] = 'ot=' . urlencode($_POST['ot']);
        }
        if (!empty($_POST['cliente'])) {
            $params[] = 'cliente=' . urlencode($_POST['cliente']);
        }

        // El usuario se envía para validación de seguridad (id de usuario logueado)
        if (!empty($_SESSION['idusuario'])) {
            $params[] = 'usuario=' . urlencode($_SESSION['idusuario']);
        }

        $queryString = !empty($params) ? '?' . implode('&', $params) : '';

        // Llamada a la API endpoint: /reporteivv
        echo $this->makeHttpRequest('GET', "reporteivv" . $queryString);
    }
}

foreach ($_POST as $campo => $valor) {
    if (method_exists(AjaxReporteIVV::class, $campo)) {
        $items = new AjaxReporteIVV();
        $items->$campo();
    }
}
