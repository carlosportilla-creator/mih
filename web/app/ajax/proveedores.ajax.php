<?php
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxProveedores
{

    use HttpRequestHandlerTrait;

    public function obtproveedores()
    {

        echo $this->makeHttpRequest('GET', "proveedores");
    }

    public function obtproveedor()
    {

        echo $this->makeHttpRequest('GET', "proveedores/" . $_POST["id"]);
    }

    public function nuevoproveedores()
    {
        try {
            $arreglo = array();
            $arreglo[0][0] = "nombre";
            $arreglo[0][1] = $_POST["nombre"];
            $arreglo[1][0] = "rut";
            $arreglo[1][1] = $_POST["rut"];
            $arreglo[2][0] = "cuentas";
            $arreglo[2][1] = $_POST["cuentas"];
            $arreglo[3][0] = "email";
            $arreglo[3][1] = $_POST["email"];
            $arreglo[4][0] = "instituciones";
            $arreglo[4][1] = $_POST["instituciones"];
            $arreglo[5][0] = "usuario";
            $arreglo[5][1] = $_SESSION["idusuario"];

            echo $this->makeHttpRequest('POST', "proveedores", $arreglo);
        } catch (Exception $e) {
            echo json_encode(["status" => 500, "detalle" => "Error en Proxy (Nuevo): " . $e->getMessage()]);
        }
    }


    public function actproveedor()
    {
        try {
            $arreglo = array();
            $arreglo[0][0] = "nombre";
            $arreglo[0][1] = $_POST["nombre"];
            $arreglo[1][0] = "rut";
            $arreglo[1][1] = $_POST["rut"];
            $arreglo[2][0] = "cuentas";
            $arreglo[2][1] = $_POST["cuentas"];
            $arreglo[3][0] = "email";
            $arreglo[3][1] = $_POST["email"];
            $arreglo[4][0] = "instituciones";
            $arreglo[4][1] = $_POST["instituciones"];
            $arreglo[5][0] = "estado";
            $arreglo[5][1] = $_POST["estado"];
            $arreglo[6][0] = "id";
            $arreglo[6][1] = $_POST["id"];
            $arreglo[7][0] = "usuario";
            $arreglo[7][1] = $_SESSION["idusuario"];

            echo $this->makeHttpRequest('POST', "proveedoresupdate", $arreglo);
        } catch (Exception $e) {
            echo json_encode(["status" => 500, "detalle" => "Error en Proxy (Act): " . $e->getMessage()]);
        }
    }

    public function eliminarproveedores()
    {

        echo $this->makeHttpRequest('DELETE', "proveedores/" . $_POST["id"]);
    }
}

foreach ($_POST as $campo => $valor) {

    $items = new AjaxProveedores();
    if (method_exists(AjaxProveedores::class, $campo)) {
        $items->$campo();
    }
}
