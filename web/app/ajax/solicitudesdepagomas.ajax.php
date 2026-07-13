<?php

session_start();
require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxSolicitudesdepagomas{

     use HttpRequestHandlerTrait; 

     public function solicitudesdepagomasiva() {
            $arreglo = array();

            // Estructura basada en los parámetros solicitados
            $arreglo[0][0] = "proveedor";
            $arreglo[0][1] = $_POST["proveedor"];
            
            $arreglo[1][0] = "rut";
            $arreglo[1][1] = $_POST["rut"];
            
            $arreglo[2][0] = "tipoembarque";
            $arreglo[2][1] = $_POST["tipoembarque"];
            
            $arreglo[3][0] = "banco";
            $arreglo[3][1] = $_POST["banco"];
            
            $arreglo[4][0] = "tipocuenta";
            $arreglo[4][1] = $_POST["tipocuenta"];
            
            $arreglo[5][0] = "cuenta";
            $arreglo[5][1] = $_POST["cuenta"];
            
            $arreglo[6][0] = "correo";
            $arreglo[6][1] = $_POST["correo"];
            
            $arreglo[7][0] = "servicio";
            $arreglo[7][1] = $_POST["servicio"];
            
            $arreglo[8][0] = "tiposervicio";
            $arreglo[8][1] = $_POST["tiposervicio"];
            
            $arreglo[9][0] = "cantidad";
            $arreglo[9][1] = $_POST["cantidad"];
            
            $arreglo[10][0] = "monto";
            $arreglo[10][1] = $_POST["monto"];
            
            $arreglo[11][0] = "notas";
            $arreglo[11][1] = $_POST["notas"];
            
            // El usuario se obtiene de la sesión como en tu ejemplo
            $arreglo[12][0] = "usuario";
            $arreglo[12][1] = $_SESSION["idusuario"];

            // Se envía al endpoint de solicitudes masivas
            echo $this->makeHttpRequest('POST', "solicitudesdepagomasiva", $arreglo);
    }
}

 foreach ($_POST as $campo => $valor) {

        $items = new AjaxSolicitudesdepagomas();
        if (method_exists(AjaxSolicitudesdepagomas::class, $campo)) {
            $items->$campo();
        }
}   