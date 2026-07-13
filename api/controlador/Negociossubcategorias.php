<?php  
require_once "ControladorBase.php";
require_once "modelo/negociossubcategorias.modelo.php";
require_once "Log.php"; 
  
class Negociossubcategorias extends ControladorBase{   
  
    /*============================================= 
    /*======== DELETE  negociossubcategorias   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["negociossubcategorias"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "negociossubcategorias";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloNegociossubcategorias::delete("negociossubcategorias", $id);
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
    /*======== CREATE  negociossubcategorias   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "nombre"=>$_POST["nombre"],
        "categoria"=>$_POST["categoria"],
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
        $tipo = "negociossubcategorias";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloNegociossubcategorias::create("negociossubcategorias", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  negociossubcategorias   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["negociossubcategorias"];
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
        "categoria"=>$_POST["categoria"]
        );
        $negociossubcategorias = ModeloNegociossubcategorias::show("negociossubcategorias", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($negociossubcategorias);
        $despues=json_encode($datos);
        $tipo = "negociossubcategorias";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloNegociossubcategorias::update("negociossubcategorias", $datos);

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
    /*======== SOLO UN  negociossubcategorias   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["negociossubcategorias"];
        $tipo = "negociossubcategorias";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $negociossubcategorias = ModeloNegociossubcategorias::show("negociossubcategorias", $id["negociossubcategorias"]);
        if(!empty($negociossubcategorias)){
            $json = array(
            "status"=>200,
            "detalle"=>$negociossubcategorias 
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
    /*======== DESPLEGAR  negociossubcategorias   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "negociossubcategorias";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $negociossubcategorias = ModeloNegociossubcategorias::index("negociossubcategorias");
        if(!empty($negociossubcategorias)){
            $json = array(
            "status"=>200,
            "detalle"=>$negociossubcategorias 
            );
            echo json_encode($negociossubcategorias, true);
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
