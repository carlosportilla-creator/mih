<?php  
require_once "ControladorBase.php";
require_once "modelo/vistosbuenos.modelo.php";
require_once "Log.php"; 
  
class Vistosbuenos extends ControladorBase{   
  
    /*============================================= 
    /*======== DELETE  vistosbuenos   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["vistosbuenos"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "vistosbuenos";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloVistosbuenos::delete("vistosbueno", $id);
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
    /*======== CREATE  vistosbuenos   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "secuencia"=>$_POST["secuencia"],
        "codigo"=>$_POST["codigo"],
        "resolucion"=>$_POST["resolucion"],
        "glosa"=>$_POST["glosa"],
        "envio"=>$_POST["envio"],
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
        $tipo = "vistosbuenos";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloVistosbuenos::create("vistosbueno", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  vistosbuenos   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["vistosbuenos"];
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
        "secuencia"=>$_POST["secuencia"],
        "codigo"=>$_POST["codigo"],
        "resolucion"=>$_POST["resolucion"],
        "glosa"=>$_POST["glosa"],
        "envio"=>$_POST["envio"]
        );
        $vistosbuenos = ModeloVistosbuenos::show("vistosbuenos", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($vistosbuenos);
        $despues=json_encode($datos);
        $tipo = "vistosbuenos";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloVistosbuenos::update("vistosbueno", $datos);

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
    /*======== SOLO UN  vistosbuenos   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["vistosbuenos"];
        $tipo = "vistosbuenos";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $vistosbuenos = ModeloVistosbuenos::show("vistosbueno", $id["vistosbuenos"]);
        if(!empty($vistosbuenos)){
            $json = array(
            "status"=>200,
            "detalle"=>$vistosbuenos 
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
    /*======== SOLO UN  vistosbuenos   =============== 
    =============================================*/ 
    public function showdus($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["vistosbuenosdus"];
        $tipo = "vistosbuenosdus";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $vistosbuenos = ModeloVistosbuenos::showdus("dus_vistosbuenos", $id["vistosbuenosdus"]);
        if(!empty($vistosbuenos)){
            $json = array(
            "status"=>200,
            "detalle"=>$vistosbuenos 
            );
            echo json_encode($vistosbuenos, true);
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
    /*======== DESPLEGAR  vistosbuenos   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "vistosbuenos";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $vistosbuenos = ModeloVistosbuenos::index("vistosbueno");
        if(!empty($vistosbuenos)){
            $json = array(
            "status"=>200,
            "detalle"=>$vistosbuenos 
            );
            echo json_encode($vistosbuenos, true);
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
