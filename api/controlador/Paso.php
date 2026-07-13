<?php  
require_once "ControladorBase.php";
require_once "modelo/paso.modelo.php";
require_once "Log.php"; 
  
class Paso extends ControladorBase{   
  
    /*============================================= 
    /*======== DELETE  paso   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["paso"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "paso";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloPaso::delete("paso", $id);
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
    /*======== CREATE  paso   =============== 
    =============================================*/ 
    public function create($datos){ 
       
        $datos = array(
        "crud"=>$_POST["crud"],
         "campo"=>$_POST["campo"],
        "opcion"=>$_POST["opcion"],
        "valor"=>$_POST["valor"],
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
        $tipo = "paso";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloPaso::create("paso", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($create, true); 
        

        
        return;

    


    }
  
    /*============================================= 
    /*======== ACTUALIZAR  paso   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["paso"];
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
        "crud"=>$_POST["crud"],
        "usuario"=>$_POST["usuario"],
        "campo"=>$_POST["campo"],
        "opcion"=>$_POST["opcion"],
        "valor"=>$_POST["valor"]
        );
        $paso = ModeloPaso::show("paso", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($paso);
        $despues=json_encode($datos);
        $tipo = "paso";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloPaso::update("paso", $datos);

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
    /*======== SOLO UN  paso   =============== 
    =============================================*/ 
    public function show($id){ 
        
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["paso"];
        $tipo = "paso";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $paso = ModeloPaso::show("paso", $id["paso"]);
        if(!empty($paso)){
            $json = array(
            "status"=>200,
            "detalle"=>$paso 
            );
            echo json_encode($paso, true);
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
    /*======== DESPLEGAR  paso   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "paso";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $paso = ModeloPaso::index("paso");
        if(!empty($paso)){
            $json = array(
            "status"=>200,
            "detalle"=>$paso 
            );
            echo json_encode($paso, true);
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
