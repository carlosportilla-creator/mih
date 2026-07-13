<?php  
require_once "ControladorBase.php";
require_once "modelo/tipodocumentopago.modelo.php";
require_once "Log.php"; 
  
class Tipodocumentopago extends ControladorBase{   
  
    /*============================================= 
    /*======== DELETE  tipodocumentopago   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["tipodocumentopago"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "tipodocumentopago";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloTipodocumentopago::delete("tipodocumentopago", $id);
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
    /*======== CREATE  tipodocumentopago   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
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
        $tipo = "tipodocumentopago";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloTipodocumentopago::create("tipodocumentopago", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  tipodocumentopago   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["tipodocumentopago"];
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
        "tipo"=>$datos["tipo"]
        );
        $tipodocumentopago = ModeloTipodocumentopago::show("tipodocumentopago", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($tipodocumentopago);
        $despues=json_encode($datos2);
        $tipo = "tipodocumentopago";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloTipodocumentopago::update("tipodocumentopago", $datos2);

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
    /*======== SOLO UN  tipodocumentopago   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["tipodocumentopago"];
        $tipo = "tipodocumentopago";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $tipodocumentopago = ModeloTipodocumentopago::show("tipodocumentopago", $id["tipodocumentopago"]);
        if(!empty($tipodocumentopago)){
            $json = array(
            "status"=>200,
            "detalle"=>$tipodocumentopago 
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
    /*======== DESPLEGAR  tipodocumentopago   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "tipodocumentopago";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $tipodocumentopago = ModeloTipodocumentopago::index("tipodocumentopago");
        if(!empty($tipodocumentopago)){
            $json = array(
            "status"=>200,
            "detalle"=>$tipodocumentopago 
            );
            echo json_encode($tipodocumentopago, true);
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
