<?php  
require_once "ControladorBase.php";
require_once "modelo/despachador.modelo.php";
require_once "Log.php"; 
  
class Despachador extends ControladorBase{   
  
    /*============================================= 
    /*======== DELETE  despachador   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["despachador"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "despachador";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloDespachador::delete("despachador", $id);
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
    /*======== CREATE  despachador   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"],
        "clave"=>$_POST["clave"],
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
        $tipo = "despachador";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloDespachador::create("despachador", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  despachador   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["despachador"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"],
        "clave"=>$_POST["clave"]
        );
        $despachador = ModeloDespachador::show("despachador", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($despachador);
        $despues=json_encode($datos);
        $tipo = "despachador";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloDespachador::update("despachador", $datos);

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
    /*======== SOLO UN  despachador   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["despachador"];
        $tipo = "despachador";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $despachador = ModeloDespachador::show("despachador", $id["despachador"]);
        if(!empty($despachador)){
            $json = array(
            "status"=>200,
            "detalle"=>$despachador 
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
    /*======== DESPLEGAR  despachador   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "despachador";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $despachador = ModeloDespachador::index("despachador");
        if(!empty($despachador)){
            $json = array(
            "status"=>200,
            "detalle"=>$despachador 
            );
            echo json_encode($despachador, true);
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
