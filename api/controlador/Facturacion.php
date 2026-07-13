<?php  
require_once "ControladorBase.php";
require_once "modelo/facturacion.modelo.php";
require_once "Log.php";  
  
class Facturacion extends ControladorBase{   
  
    /*============================================= 
    /*======== DELETE  facturacion   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["facturacion"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "facturacion";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloFacturacion::delete("facturacion", $id);
        if($delete == "ok"){
            $json = array(
            "status"=>200,
            "detalle"=>"Se ha borrado con exito"
            );
            echo json_encode($json, true);
            return;
        }else{
            $json = array(
            "status"=>404,
            "detalle"=>"No está autorizado para borrar "
            );
            echo json_encode($json, true);
            return;
        }
        
    }
  

    public function create($datos){ 
  

        $datos = array(
        "ot"=>$_POST["ot"],
        "cliente"=>$_POST["cliente"],
        "agente"=>$_POST["agente"],
        "usuario"=>$_POST["usuario"]
        );

        foreach ($datos as $key => $valueDatos) {

            if(isset($valueDatos) && !preg_match('/^[(\)\=\&\$\;\-\_\*\"\<\>\?\¿\!\¡\:\,\.\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $valueDatos)){

                $json = array(
                "status"=>404,
                "detalle"=>"Error en el campo ".$key
                );
                echo json_encode($json, true);
                return;
            }
        }

        $token = $this->validar_token(); 
        $antes="N/A";
        $despues=json_encode($datos);
        $tipo = "facturacion";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloFacturacion::create("facturacion", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
    
    public function obtdetalle($datos){ 
  

        $datos = array("usuario"=>$_POST["usuario"]);

                /*
                        foreach ($datos as $key => $valueDatos) {

                            if(isset($valueDatos) && !preg_match('/^[(\)\=\&\$\;\-\_\*\"\<\>\?\¿\!\¡\:\,\.\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $valueDatos)){

                                $json = array(
                                "status"=>404,
                                "detalle"=>"Error en el campo ".$key
                                );
                                echo json_encode($json, true);
                                return;
                            }
                        }
                */

        $token = $this->validar_token(); 
        $antes="N/A";
        $despues=json_encode($datos);
        $tipo = "facturacion detalle";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloFacturacion::obtdetalle("factura_detalle", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($create, true); 
        return;


    }


    public function createdetalle($datos){ 
  

        $datos = array(
            "item"=>$_POST["item"],
            "cliente"=>$_POST["cliente"],
            "ot"=>$_POST["ot"],
            "dus"=>$_POST["dus"],
            "usuario"=>$_POST["usuario"]
        );
/*
        foreach ($datos as $key => $valueDatos) {

            if(isset($valueDatos) && !preg_match('/^[(\)\=\&\$\;\-\_\*\"\<\>\?\¿\!\¡\:\,\.\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $valueDatos)){

                $json = array(
                "status"=>404,
                "detalle"=>"Error en el campo ".$key
                );
                echo json_encode($json, true);
                return;
            }
        }
*/
        $token = $this->validar_token(); 
        $antes="N/A";
        $despues=json_encode($datos);
        $tipo = "facturacion detalle";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloFacturacion::createdetalle("factura_detalle", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
    
    /*============================================= 
    /*======== ACTUALIZAR  facturacion   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["facturacion"];
        parse_str(file_get_contents('php://input'), $datos);

        foreach ($datos as $key => $valueDatos) {

            if(isset($valueDatos) && !preg_match('/^[(\)\=\&\$\;\-\_\*\"\<\>\?\¿\!\¡\:\,\.\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $valueDatos)){

                $json = array(
                "status"=>404,
                "detalle"=>"Error en el campo ".$key
                );
                echo json_encode($json, true);
                return;
            }
        }

        $datos = array(
        "ot"=>$_POST["ot"],
        "cliente"=>$_POST["cliente"],
        "agente"=>$_POST["agente"]
        );
        $facturacion = ModeloFacturacion::show("facturacion", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($facturacion);
        $despues=json_encode($datos);
        $tipo = "facturacion";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloFacturacion::update("facturacion", $datos);

        if($update == "ok"){

            $json = array(
            "status"=>200,
            "detalle"=>"Registro exitoso, ha sido actualizado"
            );
            echo json_encode($json, true);
            return;
        }
    }
  
    /*============================================= 
    /*======== SOLO UN  facturacion   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["facturacion"];
        $tipo = "facturacion";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $facturacion = ModeloFacturacion::show("facturacion", $id["facturacion"]);
        if(!empty($facturacion)){
            $json = array(
            "status"=>200,
            "detalle"=>$facturacion 
            );
            echo json_encode($json, true);
            return;
        }else{
            $json = array(
            "status"=>404,
            "total_registros"=>0,
            "detalles"=>"No hay ningún  registrado"
            );
            echo json_encode($json, true);
            return;
        }
    }
  
    /*============================================= 
    /*======== DESPLEGAR  facturacion   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "facturacion";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $facturacion = ModeloFacturacion::index("facturacion");
        if(!empty($facturacion)){
            $json = array(
            "status"=>200,
            "detalle"=>$facturacion 
            );
            echo json_encode($facturacion, true);
            return;
        }else{
            $json = array(
            "status"=>404,
            "total_registros"=>0,
            "detalles"=>"No hay ningún  registrado"
            );
            echo json_encode($json, true);
            return;
        }
    }
 
 
} 
