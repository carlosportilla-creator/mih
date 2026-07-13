<?php  
require_once "ControladorBase.php";
require_once "modelo/tipocompaniatransportadora.modelo.php";
require_once "Log.php"; 
  
class Tipocompaniatransportadora extends ControladorBase{   
  
    /*============================================= 
    /*======== DELETE  tipocompaniatransportadora   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["tipocompaniatransportadora"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "tipocompaniatransportadora";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloTipocompaniatransportadora::delete("tipocompaniatransportadora", $id);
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
  
    /*============================================= 
    /*======== CREATE  tipocompaniatransportadora   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "nombre"=>$_POST["nombre"],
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
        $tipo = "tipocompaniatransportadora";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloTipocompaniatransportadora::create("tipocompaniatransportadora", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  tipocompaniatransportadora   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["tipocompaniatransportadora"];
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
        "nombre"=>$_POST["nombre"]
        );
        $tipocompaniatransportadora = ModeloTipocompaniatransportadora::show("tipocompaniatransportadora", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($tipocompaniatransportadora);
        $despues=json_encode($datos);
        $tipo = "tipocompaniatransportadora";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloTipocompaniatransportadora::update("tipocompaniatransportadora", $datos);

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
    /*======== SOLO UN  tipocompaniatransportadora   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["tipocompaniatransportadora"];
        $tipo = "tipocompaniatransportadora";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $tipocompaniatransportadora = ModeloTipocompaniatransportadora::show("tipocompaniatransportadora", $id["tipocompaniatransportadora"]);
        if(!empty($tipocompaniatransportadora)){
            $json = array(
            "status"=>200,
            "detalle"=>$tipocompaniatransportadora 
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
    /*======== DESPLEGAR  tipocompaniatransportadora   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "tipocompaniatransportadora";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $tipocompaniatransportadora = ModeloTipocompaniatransportadora::index("tipocompaniatransportadora");
        if(!empty($tipocompaniatransportadora)){
            $json = array(
            "status"=>200,
            "detalle"=>$tipocompaniatransportadora 
            );
            echo json_encode($tipocompaniatransportadora, true);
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
