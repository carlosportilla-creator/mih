<?php
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxAvisos
{

    use HttpRequestHandlerTrait;


    public function obtcomunasselect()
    {
        echo $this->makeHttpRequest('GET', "comunasselect/" . $_POST["id"]);
    }

    public function enviarAviso()
    {
        $datos = array();
        $datos[0][0] = "aviso";
        $datos[0][1] = $_POST["aviso"];
        $datos[1][0] = "manifiesto";
        $datos[1][1] = $_POST["manifiesto"];
        if (isset($_POST["force_send"])) {
            $datos[2][0] = "force_send";
            $datos[2][1] = $_POST["force_send"];
        }

        echo $this->makeHttpRequest('POST', "avisoscorreo", $datos);
    }
}

foreach ($_POST as $campo => $valor) {

    $items = new AjaxAvisos();
    if (method_exists(AjaxAvisos::class, $campo)) {
        $items->$campo();
    }
}
