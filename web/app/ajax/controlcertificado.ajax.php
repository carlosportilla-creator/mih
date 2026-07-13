<?php
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxControlCertificado
{

    use HttpRequestHandlerTrait;

    public function obtcontrolcertificado()
    {
        $params = [];
        if (!empty($_POST['fecha_inicio'])) $params[] = 'fecha_inicio=' . urlencode($_POST['fecha_inicio']);
        if (!empty($_POST['fecha_fin'])) $params[] = 'fecha_fin=' . urlencode($_POST['fecha_fin']);
        $queryString = !empty($params) ? '?' . implode('&', $params) : '';
        echo $this->makeHttpRequest('GET', "controlcertificado" . $queryString);
    }

    public function obtresumencontrol()
    {
        $params = [];
        if (!empty($_POST['fecha_inicio'])) $params[] = 'fecha_inicio=' . urlencode($_POST['fecha_inicio']);
        if (!empty($_POST['fecha_fin'])) $params[] = 'fecha_fin=' . urlencode($_POST['fecha_fin']);
        $queryString = !empty($params) ? '?' . implode('&', $params) : '';
        echo $this->makeHttpRequest('GET', "controlcertificado/resumen" . $queryString);
    }

    public function exportarcontrolcertificado()
    {
        $params = [];
        if (!empty($_POST['fecha_inicio'])) $params[] = 'fecha_inicio=' . urlencode($_POST['fecha_inicio']);
        if (!empty($_POST['fecha_fin'])) $params[] = 'fecha_fin=' . urlencode($_POST['fecha_fin']);
        $queryString = !empty($params) ? '?' . implode('&', $params) : '';
        echo $this->makeHttpRequest('GET', "controlcertificado" . $queryString);
    }
}

foreach ($_POST as $campo => $valor) {
    $items = new AjaxControlCertificado();
    if (method_exists(AjaxControlCertificado::class, $campo)) {
        $items->$campo();
    }
}
