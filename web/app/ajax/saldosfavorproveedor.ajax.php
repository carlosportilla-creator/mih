<?php
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

/**
 * Ajax para el Reporte de Saldos a Favor de Proveedores
 */
class AjaxSaldosFavorProveedor
{
    use HttpRequestHandlerTrait;

    /**
     * Obtiene el listado global de saldos a favor
     */
    public function obttodossaldosfavor()
    {
        $response = $this->makeHttpRequest('GET', "saldosfavorproveedor");
        error_log("AJAX PROXY (Global): " . $response);
        echo $response;
    }

    /**
     * Obtiene el detalle de saldos de un proveedor específico
     */
    public function obtsaldosfavorproveedor()
    {
        $id = $_POST["obtsaldosfavorproveedor"];
        $response = $this->makeHttpRequest('GET', "saldosfavorproveedor/" . $id);
        error_log("AJAX PROXY (Detail ID $id): " . $response);
        echo $response;
    }
}

// Procesar peticiones POST
foreach ($_POST as $campo => $valor) {
    if (method_exists(AjaxSaldosFavorProveedor::class, $campo)) {
        $items = new AjaxSaldosFavorProveedor();
        $items->$campo();
    }
}
