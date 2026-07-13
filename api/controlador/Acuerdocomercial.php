<?php  
require_once "ControladorBase.php";
require_once "modelo/acuerdocomercial.modelo.php";
require_once "Log.php"; 
  
class Acuerdocomercial extends ControladorBase{   
  
    /*============================================= 
    /*======== DELETE  acuerdocomercial   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["acuerdocomercial"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "acuerdocomercial";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloAcuerdocomercial::delete("acuerdocomercial", $id);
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
    /*======== CREATE  acuerdocomercial   =============== 
    =============================================*/  
    public function create($datos){ 
  

        $datos = array(
        "nombre"=>$_POST["nombre"],
        "descripcion"=>$_POST["descripcion"],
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
        $tipo = "acuerdocomercial";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloAcuerdocomercial::create("acuerdocomercial", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  acuerdocomercial   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["acuerdocomercial"];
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
        "descripcion"=>$datos["descripcion"],
        "estado"=>$datos["estado"],
        "id"=>$datos["id"]
        );
        $acuerdocomercial = ModeloAcuerdocomercial::show("acuerdocomercial", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($acuerdocomercial);
        $despues=json_encode($datos);
        $tipo = "acuerdocomercial";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloAcuerdocomercial::update("acuerdocomercial", $datos);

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
    /*======== SOLO UN  acuerdocomercial   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["acuerdocomercial"];
        $tipo = "acuerdocomercial";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $acuerdocomercial = ModeloAcuerdocomercial::show("acuerdocomercial", $id["acuerdocomercial"]);
        if(!empty($acuerdocomercial)){
            $json = array(
            "status"=>200,
            "detalle"=>$acuerdocomercial 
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
    /*======== DESPLEGAR  acuerdocomercial   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "acuerdocomercial";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $acuerdocomercial = ModeloAcuerdocomercial::index("acuerdocomercial");
        if(!empty($acuerdocomercial)){
            $json = array(
            "status"=>200,
            "detalle"=>$acuerdocomercial 
            );
            echo json_encode($acuerdocomercial, true);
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
