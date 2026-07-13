<?php 
session_start();
require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxProformas  
{
    use HttpRequestHandlerTrait;

    public function obtProformas()
    {
        echo $this->makeHttpRequest('GET', "proformas");
    }

    public function obtProformasDisponibles()
    {
        echo $this->makeHttpRequest('GET', "proformas/disponibles");
    }

    public function nuevaProforma()
    {
        $arreglo = array();
        $i = 0;
        
        $arreglo[$i][0] = "cliente_id"; $arreglo[$i++][1] = $_POST["cliente_id"] ?? null;
        $arreglo[$i][0] = "consignante"; $arreglo[$i++][1] = $_POST["consignante"] ?? null;
        $arreglo[$i][0] = "moneda_id"; $arreglo[$i++][1] = $_POST["moneda_id"] ?? null;
        $arreglo[$i][0] = "valor_total"; $arreglo[$i++][1] = $_POST["valor_total"] ?? null;
        $arreglo[$i][0] = "fecha_emision"; $arreglo[$i++][1] = $_POST["fecha_emision"] ?? null;
        $arreglo[$i][0] = "observaciones"; $arreglo[$i++][1] = $_POST["observaciones"] ?? null;
        $arreglo[$i][0] = "usuario"; $arreglo[$i++][1] = $_SESSION["idusuario"] ?? 1;

        echo $this->makeHttpRequest('POST', "proformas/create", $arreglo);
    }

    public function mostrarProforma()
    {
        $id = $_POST["mostrarProforma"];
        echo $this->makeHttpRequest('GET', "proformas/$id");
    }

    public function actualizarProforma()
    {
        $id = $_POST["id"];
        $arreglo = array();
        $i = 0;
        
        $arreglo[$i][0] = "cliente_id"; $arreglo[$i++][1] = $_POST["cliente_id"] ?? null;
        $arreglo[$i][0] = "consignante"; $arreglo[$i++][1] = $_POST["consignante"] ?? null;
        $arreglo[$i][0] = "moneda_id"; $arreglo[$i++][1] = $_POST["moneda_id"] ?? null;
        $arreglo[$i][0] = "valor_total"; $arreglo[$i++][1] = $_POST["valor_total"] ?? null;
        $arreglo[$i][0] = "fecha_emision"; $arreglo[$i++][1] = $_POST["fecha_emision"] ?? null;
        $arreglo[$i][0] = "observaciones"; $arreglo[$i++][1] = $_POST["observaciones"] ?? null;

        echo $this->makeHttpRequest('POST', "proformas/update/$id", $arreglo);
    }

    public function cambiarEstadoProforma()
    {
        $id = $_POST["id"];
        $arreglo = array();
        $arreglo[0][0] = "estado"; $arreglo[0][1] = $_POST["estado"];

        echo $this->makeHttpRequest('POST', "proformas/estado/$id", $arreglo);
    }
}

foreach ($_POST as $campo => $valor) {
    $items = new AjaxProformas();
    if (method_exists(AjaxProformas::class, $campo)) {  
        $items->$campo(); 
    }
}
