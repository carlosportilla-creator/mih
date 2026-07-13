<?php  
require_once "ControladorBase.php";
require_once "modelo/acuerdocomercialdetalle.modelo.php";
require_once "Log.php"; 
  
class Acuerdocomercialdetalle extends ControladorBase{   
  
    /*============================================= 
    /*======== DELETE  acuerdocomercialdetalle   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["acuerdocomercialdetalle"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "acuerdocomercialdetalle";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloAcuerdocomercialdetalle::delete("acuerdocomercialdetalle", $id);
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
    /*======== CREATE  acuerdocomercialdetalle   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "nombre"=>$_POST["nombre"],
        "descripcion"=>$_POST["descripcion"],
        "acuerdocomercial"=>$_POST["acuerdocomercial"],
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
        $tipo = "acuerdocomercialdetalle";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloAcuerdocomercialdetalle::create("acuerdocomercialdetalle", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  acuerdocomercialdetalle   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["acuerdocomercialdetalle"];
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
        "nombre"=>$_POST["nombre"],
        "descripcion"=>$_POST["descripcion"],
        "acuerdocomercial"=>$_POST["acuerdocomercial"]
        );
        $acuerdocomercialdetalle = ModeloAcuerdocomercialdetalle::show("acuerdocomercialdetalle", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($acuerdocomercialdetalle);
        $despues=json_encode($datos);
        $tipo = "acuerdocomercialdetalle";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloAcuerdocomercialdetalle::update("acuerdocomercialdetalle", $datos);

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
    /*======== SOLO UN  acuerdocomercialdetalle   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["acuerdocomercialdetalle"];
        $tipo = "acuerdocomercialdetalle";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $acuerdocomercialdetalle = ModeloAcuerdocomercialdetalle::show("acuerdocomercialdetalle", $id["acuerdocomercialdetalle"]);
        if(!empty($acuerdocomercialdetalle)){
            $json = array(
            "status"=>200,
            "detalle"=>$acuerdocomercialdetalle 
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
    /*======== DESPLEGAR  acuerdocomercialdetalle   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "acuerdocomercialdetalle";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $acuerdocomercialdetalle = ModeloAcuerdocomercialdetalle::index("acuerdocomercialdetalle");
        if(!empty($acuerdocomercialdetalle)){
            $json = array(
            "status"=>200,
            "detalle"=>$acuerdocomercialdetalle 
            );
            echo json_encode($acuerdocomercialdetalle, true);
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
