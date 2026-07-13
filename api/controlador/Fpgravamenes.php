<?php  
// DEPRECATED: Reemplazado por Arquitectura V2
require_once "ControladorBase.php";
require_once "modelo/fpgravamenes.modelo.php";
require_once "Log.php"; 
  
class Fpgravamenes extends ControladorBase{   
  
    /*============================================= 
    /*======== DELETE  fpgravamenes   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["fpgravamenes"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "fpgravamenes";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloFpgravamenes::delete("fpgravamenes", $id);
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
    /*======== CREATE  fpgravamenes   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "tipo"=>$_POST["tipo"],
        "sigla"=>$_POST["sigla"],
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
        $tipo = "fpgravamenes";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloFpgravamenes::create("fpgravamenes", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  fpgravamenes   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["fpgravamenes"];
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

        $datos2 = array(
         "id"=>$id,   
        "codigo"=>$datos["codigo"],
        "tipo"=>$datos["tipo"],
        "sigla"=>$datos["sigla"]
        );
        $fpgravamenes = ModeloFpgravamenes::show("fpgravamenes", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($fpgravamenes);
        $despues=json_encode($datos2);
        $tipo = "fpgravamenes";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloFpgravamenes::update("fpgravamenes", $datos2);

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
    /*======== SOLO UN  fpgravamenes   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["fpgravamenes"];
        $tipo = "fpgravamenes";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $fpgravamenes = ModeloFpgravamenes::show("fpgravamenes", $id["fpgravamenes"]);
        if(!empty($fpgravamenes)){
            $json = array(
            "status"=>200,
            "detalle"=>$fpgravamenes 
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
    /*======== DESPLEGAR  fpgravamenes   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "fpgravamenes";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $fpgravamenes = ModeloFpgravamenes::index("fpgravamenes");
        if(!empty($fpgravamenes)){
            $json = array(
            "status"=>200,
            "detalle"=>$fpgravamenes 
            );
            echo json_encode($fpgravamenes, true);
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
