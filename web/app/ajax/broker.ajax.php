<?php
session_start();
require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxBroker
{

    use HttpRequestHandlerTrait;
 
    public function obtbroker()
    {
        echo $this->makeHttpRequest('GET', "broker");
    }

    public function obtbrokerselect()
    {
        echo $this->makeHttpRequest('GET', "brokerselect");
    }

    public function obtbrokerdet()
    {
        echo $this->makeHttpRequest('GET', "broker/" . $_POST["id"]);
    }

    public function nuevobroker()
    {
        $arreglo = array();
        $arreglo[0][0] = "nombre";
        $arreglo[0][1] = $_POST["nombre"];
        $arreglo[1][0] = "titular";
        $arreglo[1][1] = $_POST["titular"];
        $arreglo[2][0] = "usuario";
        $arreglo[2][1] = $_SESSION["idusuario"];
        echo $this->makeHttpRequest('POST', "broker", $arreglo);
    }

    public function actBroker()
    {
        $arreglo[0][0] = "nombre";
        $arreglo[0][1] = $_POST["nombre"];
        $arreglo[1][0] = "estado";
        $arreglo[1][1] = $_POST["estado"];
        $arreglo[2][0] = "id";
        $arreglo[2][1] = $_POST["id"];
        $arreglo[3][0] = "titular";
        $arreglo[3][1] = $_POST["titular"];
        $arreglo[4][0] = "usuario";
        $arreglo[4][1] = $_SESSION["idusuario"];
        echo $this->makeHttpRequest('POST', "brokerupdate", $arreglo);
    }

    public function eliminarbroker()
    {
        echo $this->makeHttpRequest('DELETE', "broker/" . $_POST["id"]);
    }
}

foreach ($_POST as $campo => $valor) {
    $items = new AjaxBroker();
    if (method_exists(AjaxBroker::class, $campo)) {
        $items->$campo();
    }
}
