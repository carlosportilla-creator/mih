<?php
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxCertificacion
{

    use HttpRequestHandlerTrait;

    public function obtcertificacion()
    {

        echo $this->makeHttpRequest('GET', "certificacion");
    }

    public function obtsolicitudes()
    {
        $params = [];
        if (!empty($_POST['fecha_inicio'])) $params[] = 'fecha_inicio=' . urlencode($_POST['fecha_inicio']);
        if (!empty($_POST['fecha_fin'])) $params[] = 'fecha_fin=' . urlencode($_POST['fecha_fin']);
        $queryString = !empty($params) ? '?' . implode('&', $params) : '';
        echo $this->makeHttpRequest('GET', "certificacionsol" . $queryString);
    }


    public function obtcertificaciondetalle()
    {

        echo $this->makeHttpRequest('GET', "certificaciondetalle/" . $_POST["ot"]);
    }

    public function obtcertificaciondetnueva()
    {

        echo $this->makeHttpRequest('GET', "certificaciondetallenueva/" . $_POST["id"]);
    }

    public function obtCertificaciondet()
    {

        echo $this->makeHttpRequest('GET', "certificaciondet/" . $_POST["id"]);
    }

    public function actcertificacion()
    {

        $arreglo[0][0] = "tipo";
        $arreglo[0][1] = $_POST["tipo"];
        $arreglo[1][0] = "fecha";
        $arreglo[1][1] = $_POST["fecha"];
        $arreglo[2][0] = "serie";
        $arreglo[2][1] = $_POST["serie"];
        $arreglo[3][0] = "id";
        $arreglo[3][1] = $_POST["id"];
        $arreglo[4][0] = "usuario";
        $arreglo[4][1] = $_SESSION["idusuario"];
        $arreglo[5][0] = "tipocodigo";
        $arreglo[5][1] = $_POST["tipocodigo"];
        $arreglo[6][0] = "emision";
        $arreglo[6][1] = $_POST["emision"];
        $arreglo[7][0] = "item";
        $arreglo[7][1] = $_POST["item"];
        $arreglo[8][0] = "notas";
        $arreglo[8][1] = $_POST["notas"];
        echo $this->makeHttpRequest('POST', "certificacionupdate", $arreglo);
    }

    public function obtcertificaciondusselect()
    {

        echo $this->makeHttpRequest('GET', "certificaciondusselect/" . $_POST["ot"]);
    }

    public function nuevocertificacion()
    {
        $arreglo = array();
        $arreglo[0][0] = "tipo";
        $arreglo[0][1] = $_POST["tipo"];
        $arreglo[1][0] = "dus";
        $arreglo[1][1] = $_POST["dus"];
        $arreglo[2][0] = "fecha";
        $arreglo[2][1] = $_POST["fecha"];
        $arreglo[3][0] = "serie";
        $arreglo[3][1] = $_POST["serie"];
        $arreglo[4][0] = "usuario";
        $arreglo[4][1] = $_SESSION["idusuario"];
        $arreglo[5][0] = "tipocodigo";
        $arreglo[5][1] = $_POST["tipocodigo"];
        $arreglo[6][0] = "emision";
        $arreglo[6][1] = $_POST["emision"];
        $arreglo[7][0] = "item";
        $arreglo[7][1] = $_POST["item"];
        $arreglo[8][0] = "notas";
        $arreglo[8][1] = $_POST["notas"];
        echo $this->makeHttpRequest('POST', "certificacion", $arreglo);
    }
}

foreach ($_POST as $campo => $valor) {

    $items = new AjaxCertificacion();
    if (method_exists(AjaxCertificacion::class, $campo)) {
        $items->$campo();
    }
}
