<?php

require_once "ControladorBase.php";
require_once "modelo/dus.modelo.php";
require_once "Log.php";

// SERVICIO ADUANA
include "servicio_aduana/recibe_dus.php";
include "servicio_aduana/consulta_dus.php";
include "servicio_aduana/servicios_aduana.php";

class Dus2 extends ControladorBase
{

        public function create(){

        // echo "llegando ";
        echo json_encode("llegando ", true);
        return;
        }
 }       