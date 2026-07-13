<?php  
require_once "ControladorBase.php";
require_once "modelo/companiastransportadoras.modelo.php";
require_once "Log.php"; 
  
class Companiastransportadoras extends ControladorBase{   
  
    /*============================================= 
    /*======== DELETE  companiastransportadoras   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["companiastransportadoras"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "companiastransportadoras";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloCompaniastransportadoras::delete("companiatransportadora", $id);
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
    /*======== CREATE  companiastransportadoras   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "nombre"=>$_POST["nombre"],
        "pais"=>$_POST["pais"],
        "abreviatura"=>$_POST["abreviatura"],
        "rut"=>$_POST["rut"],
        "tipo"=>$_POST["tipo"],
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
        $tipo = "companiastransportadoras";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloCompaniastransportadoras::create("companiatransportadora", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  companiastransportadoras   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["companiastransportadoras"];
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
        "nombre"=>$datos["nombre"],
        "pais"=>$datos["pais"],
        "abreviatura"=>$datos["abreviatura"],
        "rut"=>$datos["rut"],
        "tipo"=>$datos["tipo"],
        "id"=>$id
        );
        $companiastransportadoras = ModeloCompaniastransportadoras::show("companiatransportadora", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($companiastransportadoras);
        $despues=json_encode($datos);
        $tipo = "companiastransportadoras";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloCompaniastransportadoras::update("companiatransportadora", $datos);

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
    /*======== SOLO UN  companiastransportadoras   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["companiastransportadoras"];
        $tipo = "companiastransportadoras";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $companiastransportadoras = ModeloCompaniastransportadoras::show("companiatransportadora", $id["companiastransportadoras"]);
        if(!empty($companiastransportadoras)){
            $json = array(
            "status"=>200,
            "detalle"=>$companiastransportadoras 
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
    /*======== DESPLEGAR  companiastransportadoras   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "companiastransportadoras";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $companiastransportadoras = ModeloCompaniastransportadoras::index("companiatransportadora");
        if(!empty($companiastransportadoras)){
            $json = array(
            "status"=>200,
            "detalle"=>$companiastransportadoras 
            );
            echo json_encode($companiastransportadoras, true);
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
