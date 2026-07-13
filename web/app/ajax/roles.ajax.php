<?php
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxRoles
{

    use HttpRequestHandlerTrait;

    public function obtrolesselect()
    {
        echo $this->makeHttpRequest('GET', "rolesselect");
    }

    public function nuevousuarios()
    {
        $arreglo = array();
        $arreglo[0][0] = "tipo";
        $arreglo[0][1] = $_POST["tipo"];
        $arreglo[1][0] = "rol";
        $arreglo[1][1] = $_POST["rol"];
        $arreglo[2][0] = "usuario";
        $arreglo[2][1] = $_POST["usuario"];
        $arreglo[3][0] = "nombre";
        $arreglo[3][1] = $_POST["nombre"];
        $arreglo[4][0] = "usuario";
        $arreglo[4][1] = $_SESSION["idusuario"];
        echo $this->makeHttpRequest('POST', "usuarios", $arreglo);
    }
}

foreach ($_POST as $campo => $valor) {
    $items = new AjaxRoles();
    if (method_exists(AjaxRoles::class, $campo)) {
        $items->$campo();
    }
}
