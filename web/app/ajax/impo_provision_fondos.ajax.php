<?php
session_start();
require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxImpoProvisionFondos
{
    use HttpRequestHandlerTrait;

    public function listar()
    {
        if (isset($_POST["impo_expediente_id"])) {
            echo $this->makeHttpRequest('GET', "impoprovisionfondos/" . $_POST["impo_expediente_id"]);
        }
    }

    public function guardar()
    {
        if (isset($_POST["impo_expediente_id"]) && isset($_POST["monto"])) {
            $arreglo = array();
            $i = 0;
            $arreglo[$i][0] = "impo_expediente_id"; $arreglo[$i++][1] = isset($_POST["impo_expediente_id"]) ? $_POST["impo_expediente_id"] : "";
            $arreglo[$i][0] = "monto"; $arreglo[$i++][1] = isset($_POST["monto"]) ? $_POST["monto"] : "";         
            if (isset($_FILES["comprobante"]) && $_FILES["comprobante"]["tmp_name"]) {
                $arreglo[$i][0] = "comprobante"; 
                $arreglo[$i++][1] = fopen($_FILES["comprobante"]["tmp_name"], 'r');
            } else {
                $arreglo[$i][0] = "comprobante"; 
                $arreglo[$i++][1] = isset($_POST["comprobante"]) ? $_POST["comprobante"] : "";
            }

            $arreglo[$i][0] = "observaciones"; $arreglo[$i++][1] = isset($_POST["observaciones"]) ? $_POST["observaciones"] : "";
            $arreglo[$i][0] = "usuario_creacion"; $arreglo[$i++][1] = isset($_POST["usuario_creacion"]) ? $_POST["usuario_creacion"] : 1;

            echo $this->makeHttpRequest('POST', "impoprovisionfondos", $arreglo);
        }
    }

    public function eliminar()
    {
        if (isset($_POST["id"])) {
            $arreglo = array();
            $i = 0;
            $arreglo[$i][0] = "id"; $arreglo[$i++][1] = $_POST["id"];
            
            echo $this->makeHttpRequest('POST', "impoprovisionfondos/delete", $arreglo);
        }
    }
}

foreach ($_POST as $campo => $valor) {
    $items = new AjaxImpoProvisionFondos();
    if (method_exists(AjaxImpoProvisionFondos::class, $campo)) {  
        $items->$campo(); 
    }
}
