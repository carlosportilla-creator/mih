<?php

// DEPRECATED: Reemplazado por Arquitectura V2
  
require_once "ControladorBase.php";
require_once "modelo/regions.modelo.php";
require_once "Log.php"; 
  
class Regions extends ControladorBase{   
  
    /*============================================= 
    /*======== DELETE  regions   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["regions"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "regions";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloRegions::delete("regiones", $id);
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
    /*======== CREATE  regions   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "nombre"=>$_POST["nombre"],
        "codigo"=>$_POST["codigo"],
        "pais"=>$_POST["pais"],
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
        $tipo = "regions";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloRegions::create("regiones", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  regions   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["regions"];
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
        "codigo"=>$datos["codigo"],
        "id"=>$datos["id"],
        "estado"=>$datos["estado"],
        "pais"=>$datos["pais"]
        );
        $regions = ModeloRegions::show("regiones", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($regions);
        $despues=json_encode($datos);
        $tipo = "regions";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloRegions::update("regiones", $datos);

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
    /*======== SOLO UN  regions   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["regions"];
        $tipo = "regions";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $regions = ModeloRegions::show("regiones", $id["regions"]);
        if(!empty($regions)){
            $json = array(
            "status"=>200,
            "detalle"=>$regions 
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
    /*======== DESPLEGAR  regions   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "regions";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $regions = ModeloRegions::index("regiones");
        if(!empty($regions)){
            $json = array(
            "status"=>200,
            "detalle"=>$regions 
            );
            echo json_encode($regions, true);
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
