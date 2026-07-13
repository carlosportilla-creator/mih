<?php 
error_reporting(E_ALL & ~E_DEPRECATED & ~E_WARNING & ~E_NOTICE);
ini_set('display_errors', 0);
session_start();
require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxImpoSolicitudPago  
{
    use HttpRequestHandlerTrait;

    public function getExpedientePagos()
    {
        $id = $_POST["impoId"];
        echo $this->makeHttpRequest('GET', "impo-pagos/expediente/$id");
    }

    public function createPago()
    {
        $arreglo = array();
        $i = 0;
        
        $arreglo[$i][0] = "impo_expediente_id"; $arreglo[$i++][1] = $_POST["impo_expediente_id"] ?? null;
        $arreglo[$i][0] = "proveedor_id"; $arreglo[$i++][1] = $_POST["proveedor_id"] ?? null;
        $arreglo[$i][0] = "banco_id"; $arreglo[$i++][1] = $_POST["banco_id"] ?? null;
        $arreglo[$i][0] = "tipocuenta_id"; $arreglo[$i++][1] = $_POST["tipocuenta_id"] ?? null;
        $arreglo[$i][0] = "cuenta_id"; $arreglo[$i++][1] = $_POST["cuenta_id"] ?? null;
        $arreglo[$i][0] = "servicio_id"; $arreglo[$i++][1] = $_POST["servicio_id"] ?? null;
        $arreglo[$i][0] = "tipo_servicio_id"; $arreglo[$i++][1] = $_POST["tipo_servicio_id"] ?? null;
        $arreglo[$i][0] = "cantidad"; $arreglo[$i++][1] = $_POST["cantidad"] ?? null;
        $arreglo[$i][0] = "moneda_id"; $arreglo[$i++][1] = $_POST["moneda_id"] ?? null;
        $arreglo[$i][0] = "monto"; $arreglo[$i++][1] = $_POST["monto"] ?? null;
        $arreglo[$i][0] = "observaciones"; $arreglo[$i++][1] = $_POST["observaciones"] ?? null;
        $arreglo[$i][0] = "usuario"; $arreglo[$i++][1] = $_SESSION["id"] ?? 1;

        echo $this->makeHttpRequest('POST', "impo-pagos", $arreglo);
    }

    public function cambiarEstado()
    {
        $arreglo = array();
        $i = 0;
        $arreglo[$i][0] = "id"; $arreglo[$i++][1] = $_POST["id"] ?? null;
        $arreglo[$i][0] = "estado"; $arreglo[$i++][1] = $_POST["estado"] ?? null;

        foreach ($_FILES as $key => $file) {
            if (strpos($key, 'documento_') === 0 && $file["tmp_name"]) {
                $arreglo[$i][0] = $key; 
                $arreglo[$i++][1] = fopen($file["tmp_name"], 'r');
            }
        }

        echo $this->makeHttpRequest('POST', "impo-pagos-estado", $arreglo);
    }

    public function deletePago()
    {
        $id = $_POST["deleteId"];
        echo $this->makeHttpRequest('DELETE', "impo-pagos/$id");
    }
    
    public function avisoSolicitudes()
    {
        $arreglo = array();
        $arreglo[0][0] = "indice";
        $arreglo[0][1] = $_POST["indice"] ?? null;
        $arreglo[1][0] = "aviso";
        $arreglo[1][1] = $_POST["aviso"] ?? null;
        $arreglo[2][0] = "usuario";
        $arreglo[2][1] = $_SESSION["idusuario"] ?? 1;
        $arreglo[3][0] = "estado";
        $arreglo[3][1] = $_POST["estado"] ?? null;

        try {
            echo $this->makeHttpRequest('POST', "enviar_correo", $arreglo);
        } catch (\Throwable $e) {
            echo "Exception in makeHttpRequest: " . $e->getMessage();
            if (method_exists($e, 'getResponse') && $e->getResponse()) {
                echo "\nResponse: " . $e->getResponse()->getBody()->getContents();
            }
        }
    }

    // Auxiliares Bancarios
    public function getBancos()
    {
        $proveedor_id = $_POST["proveedorId"];
        echo $this->makeHttpRequest('GET', "impo-pagos/bancos/$proveedor_id");
    }

    public function getTiposCuenta()
    {
        $proveedor_id = $_POST["proveedorId"];
        $banco_id = $_POST["bancoId"];
        echo $this->makeHttpRequest('GET', "impo-pagos/tipos-cuenta/$proveedor_id/$banco_id");
    }

    public function getCuentas()
    {
        $proveedor_id = $_POST["proveedorId"];
        $banco_id = $_POST["bancoId"];
        $tipocuenta_id = $_POST["tipocuentaId"];
        echo $this->makeHttpRequest('GET', "impo-pagos/cuentas/$proveedor_id/$banco_id/$tipocuenta_id");
    }
}

// Router Simple
if(isset($_POST["getExpedientePagos"])){
    $a = new AjaxImpoSolicitudPago();
    $a->getExpedientePagos();
}

if(isset($_POST["createPago"])){
    $a = new AjaxImpoSolicitudPago();
    $a->createPago();
}

if(isset($_POST["cambiarEstado"])){
    $a = new AjaxImpoSolicitudPago();
    $a->cambiarEstado();
}

if(isset($_POST["deletePago"])){
    $a = new AjaxImpoSolicitudPago();
    $a->deletePago();
}

if(isset($_POST["getBancos"])){
    $a = new AjaxImpoSolicitudPago();
    $a->getBancos();
}

if(isset($_POST["getTiposCuenta"])){
    $a = new AjaxImpoSolicitudPago();
    $a->getTiposCuenta();
}

if(isset($_POST["getCuentas"])){
    $a = new AjaxImpoSolicitudPago();
    $a->getCuentas();
}

if(isset($_POST["avisoSolicitudes"])){
    $a = new AjaxImpoSolicitudPago();
    $a->avisoSolicitudes();
}
