

<?php
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxCargos
{

    use HttpRequestHandlerTrait;

    public function obtcargos()
    {

        echo $this->makeHttpRequest('GET', "cargos");
    }

    public function obtcargosselect()
    {
        echo $this->makeHttpRequest('GET', "cargosselect");
    }

    public function obtcargo()
    {
        echo $this->makeHttpRequest('GET', "cargos/" . $_POST["id"]);
    }

    public function nuevocargos()
    {
        $arreglo = array();
        $arreglo[0][0] = "nombre";
        $arreglo[0][1] = $_POST["nombre"];
        $arreglo[1][0] = "codigo";
        $arreglo[1][1] = $_POST["codigo"];
        $arreglo[2][0] = "usuario";
        $arreglo[2][1] = $_SESSION["idusuario"];
        echo $this->makeHttpRequest('POST', "cargos", $arreglo);
    }

    public function actcargos()
    {
        $arreglo[0][0] = "nombre";
        $arreglo[0][1] = $_POST["nombre"];
        $arreglo[1][0] = "codigo";
        $arreglo[1][1] = $_POST["codigo"];
        $arreglo[2][0] = "estado";
        $arreglo[2][1] = $_POST["estado"];
        $arreglo[3][0] = "id";
        $arreglo[3][1] = $_POST["id"];
        $arreglo[4][0] = "usuario";
        $arreglo[4][1] = $_SESSION["idusuario"];
        echo $this->makeHttpRequest('POST', "cargosupdate", $arreglo);
    }

    public function eliminarcargos()
    {
        echo $this->makeHttpRequest('DELETE', "cargos/" . $_POST["id"]);
    }
}

foreach ($_POST as $campo => $valor) {
    $items = new AjaxCargos();
    if (method_exists(AjaxCargos::class, $campo)) {
        $items->$campo();
    }
}
?>
