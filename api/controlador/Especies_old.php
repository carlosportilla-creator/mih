<?php  
require_once "ControladorBase.php";
require_once "modelo/especies.modelo.php";
require_once "Log.php"; 
  
class Especies extends ControladorBase{   
  
    /*============================================= 
    /*======== DELETE  especies   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["especies"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "especies";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues); 
        $delete = ModeloEspecies::delete("especies", $id);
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
    /*======== CREATE  especies   =============== 
    =============================================*/ 
    public function create($datos){ 
  
        $datos = array(
        "codigoarancel"=>$_POST["codigoarancel"],
        "descripcion"=>$_POST["descripcion"],
        "descripcioningles"=>$_POST["descripcioningles"],
        "nombrecientifico"=>$_POST["nombrecientifico"],
        "unidadmedida"=>$_POST["unidadmedida"],
        "carozo"=>$_POST["carozo"],
        "tipo"=>$_POST["tipo"],
        "tratamientovino"=>$_POST["tratamientovino"],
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
        $tipo = "especies";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloEspecies::create("especies", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  especies   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["especies"];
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
        "codigoarancel"=>$datos["codigoarancel"],
        "descripcion"=>$datos["descripcion"],
        "descripcioningles"=>$datos["descripcioningles"],
        "nombrecientifico"=>$datos["nombrecientifico"],
        "unidadmedida"=>$datos["unidadmedida"],
        "carozo"=>$datos["carozo"],
        "tipo"=>$datos["tipo"],
        "tratamientovino"=>$datos["tratamientovino"],
        "estado"=>$datos["estado"],
        "id"=>$id
        );
        $especies = ModeloEspecies::show("especies", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($especies);
        $despues=json_encode($datos);
        $tipo = "especies";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloEspecies::update("especies", $datos);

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
    /*======== SOLO UN  especies   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["especies"];
        $tipo = "especies";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $especies = ModeloEspecies::show("especies", $id["especies"]);
        if(!empty($especies)){
            $json = array(
            "status"=>200,
            "detalle"=>$especies 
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
    /*======== DESPLEGAR  especies   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "especies";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $especies = ModeloEspecies::index("especies");
        if(!empty($especies)){
            $json = array(
            "status"=>200,
            "detalle"=>$especies 
            );
            echo json_encode($especies, true);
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


    public function indexselect(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "especies";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $especies = ModeloEspecies::index("especies");
        
       

         $respuesta='  <option value="0">Seleccione</option>';
    
    
    
          foreach ($especies as $key => $value) {     
    
            $respuesta = $respuesta . '<option value="'.$value->codigo.'"  >'.$value->descripcion.'</option>';
    
          }
    
    
    
          echo  $respuesta;
    
    
    
        return;


    }

    public function indexselectcliente($id){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "especies";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $especies = ModeloEspecies::indexselectcliente("especies",$id["especiesselectcliente"]);
        
       

         $respuesta='  <option value="0">Seleccione</option>';
    
    
    
          foreach ($especies as $key => $value) {     
    
            $respuesta = $respuesta . '<option value="'.$value->id.'"  >'.$value->descripcion.'</option>';
    
          }
    
    
    
          echo  $respuesta;
    
    
    
        return;


    }

    
 
 
} 
