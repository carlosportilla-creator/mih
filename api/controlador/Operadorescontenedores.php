<?php  
require_once "ControladorBase.php";
require_once "modelo/operadorescontenedores.modelo.php";
require_once "Log.php"; 
  
class Operadorescontenedores extends ControladorBase{   
  
    /*============================================= 
    /*======== DELETE  operadorescontenedores   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["operadorescontenedores"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "operadorescontenedores";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloOperadorescontenedores::delete("operadorescontenedores", $id);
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
    /*======== CREATE  operadorescontenedores   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nresol"=>$_POST["nresol"],
        "fecharesol"=>$_POST["fecharesol"],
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
        $tipo = "operadorescontenedores";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloOperadorescontenedores::create("operadorescontenedores", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  operadorescontenedores   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["operadorescontenedores"];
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
        "id"=>$id,    
        "codigo"=>$datos["codigo"],
        "nresol"=>$datos["nresol"],
        "fecharesol"=>$datos["fecharesol"],
        "nombre"=>$datos["nombre"]
        );
        $operadorescontenedores = ModeloOperadorescontenedores::show("operadorescontenedores", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($operadorescontenedores);
        $despues=json_encode($datos);
        $tipo = "operadorescontenedores";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloOperadorescontenedores::update("operadorescontenedores", $datos);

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
    /*======== SOLO UN  operadorescontenedores   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["operadorescontenedores"];
        $tipo = "operadorescontenedores";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $operadorescontenedores = ModeloOperadorescontenedores::show("operadorescontenedores", $id["operadorescontenedores"]);
        if(!empty($operadorescontenedores)){
            $json = array(
            "status"=>200,
            "detalle"=>$operadorescontenedores 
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
    /*======== DESPLEGAR  operadorescontenedores   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "operadorescontenedores";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $operadorescontenedores = ModeloOperadorescontenedores::index("operadorescontenedores");
        if(!empty($operadorescontenedores)){
            $json = array(
            "status"=>200,
            "detalle"=>$operadorescontenedores 
            );
            echo json_encode($operadorescontenedores, true);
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
