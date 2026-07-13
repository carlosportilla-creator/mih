<?php
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxMenu
{
    use HttpRequestHandlerTrait;

    public function obtMenus()
    {
        echo $this->makeHttpRequest('GET', "menu");
    }
    public function obtMenusselect()
    {
        echo $this->makeHttpRequest('GET', "menuselect");
    }

    public function obtMenu()
    {
        echo $this->makeHttpRequest('GET', "menu/" . $_POST["id"]);
    }

    public function nuevoMenu()
    {
        $arreglo = array();
        $arreglo[0][0] = "nombre";
        $arreglo[0][1] = $_POST["nombre"];

        if (isset($_POST["padre"]) && $_POST["padre"] !== "" && $_POST["padre"] !== "0") {
            $arreglo[1][0] = "padre";
            $arreglo[1][1] = $_POST["padre"];
        } else {
            echo json_encode([
                "status" => 400,
                "message" => "El campo 'padre' es obligatorio y debe tener un valor válido."
            ]);
            return;
        }

        $arreglo[2][0] = "icono";
        $arreglo[2][1] = $_POST["icono"];
        $arreglo[3][0] = "usuario";
        $arreglo[3][1] = $_SESSION["idusuario"];

        if (isset($_POST["titulo"]) && !empty($_POST["titulo"])) {
            $arreglo[] = ["titulo", $_POST["titulo"]];
        }

        // Realizar la solicitud a la API y capturar la respuesta real de la API (para verificar la creación)
        $respuesta = $this->makeHttpRequest('POST', "menu", $arreglo);
        $respuesta_api = json_decode($respuesta, true);

        // Verificar si la respuesta de la API es exitosa (suponiendo que la API de creación devuelve un status específico)
        if ($respuesta_api && isset($respuesta_api['status']) && $respuesta_api['status'] == 200) {
            echo json_encode([
                "status" => 200,
                "message" => "El menú ha sido creado exitosamente.",
                "detalle" => $respuesta_api
            ]);
        } else {
            echo json_encode([
                "status" => 500,
                "message" => "Error al crear el menú. Verifique la API.",
                "respuesta_api" => $respuesta_api
            ]);
        }
    }



    public function actMenu()
    {
        $arreglo = array();

        $arreglo[0][0] = "nombre";
        $arreglo[0][1] = $_POST["nombre"];
        $arreglo[1][0] = "padre";
        $arreglo[1][1] = $_POST["padre"];
        $arreglo[2][0] = "icono";
        $arreglo[2][1] = $_POST["icono"];
        $arreglo[3][0] = "estado";
        $arreglo[3][1] = $_POST["estado"];
        $arreglo[4][0] = "id";
        $arreglo[4][1] = $_POST["id"];
        $arreglo[5][0] = "usuario";
        $arreglo[5][1] = $_SESSION["idusuario"];

        $index = 6;
        if (isset($_POST["orden"])) {
            $arreglo[$index][0] = "orden";
            $arreglo[$index][1] = $_POST["orden"];
            $index++;
        }

        if (isset($_POST["titulo"]) && !empty($_POST["titulo"])) {
            $arreglo[$index][0] = "titulo";
            $arreglo[$index][1] = $_POST["titulo"];
        }

        // Realizar la solicitud a la API y capturar la respuesta real de la API
        $respuesta = $this->makeHttpRequest('POST', "menuupdate", $arreglo);
        $respuesta_api = json_decode($respuesta, true);

        // Verificar la respuesta de la API y devolver la respuesta correcta
        if ($respuesta_api && isset($respuesta_api['status']) && $respuesta_api['status'] == 200) {
            echo json_encode([
                "status" => 200,
                "message" => "El menú ha sido actualizado exitosamente.",
                "detalle" => $respuesta_api
            ]);
        } else {
            echo json_encode([
                "status" => 500,
                "message" => "Error al actualizar el menú. Verifique la API.",
                "respuesta_api" => $respuesta_api
            ]);
        }
    }




    public function eliminarMenu()
    {
        echo $this->makeHttpRequest('DELETE', "menu/" . $_POST["id"]);
    }
}

foreach ($_POST as $campo => $valor) {
    $items = new AjaxMenu();
    if (method_exists(AjaxMenu::class, $campo)) {
        $items->$campo();
    }
}
