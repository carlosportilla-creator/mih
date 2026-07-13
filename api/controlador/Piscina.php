<?php  
require_once "ControladorBase.php";
require_once "modelo/piscina.modelo.php";
require_once "Log.php"; 
   
class Piscina extends ControladorBase{   
  
    /*============================================= 
    /*======== DELETE  piscina   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["piscina"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "piscina";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloPiscina::delete("piscina", $id);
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
    /*======== CREATE  piscina   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "inicio"=>$_POST["inicio"],
        "fin"=>$_POST["fin"],
        "total"=>$_POST["total"],
         "agente"=>$_POST["agente"],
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
        $tipo = "piscina";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloPiscina::create("piscina", $datos);
       // var_dump($create);
       // $auxD = json_encode($create, true);
       // echo "---";
        //var_dump($auxD);
       //  echo "---";
       $auxId = $create[0]->id;

    
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
                //creacion detalle piscina 
                $auxInicio = (int)$_POST["inicio"];
                $auxFin = (int)$_POST["fin"];


                for ($i = $auxInicio; $i <=  $auxFin; $i++) {
                   
                    $createdet = ModeloPiscina::createDetalle("piscinadetalle",  $auxId, $i);
                    
                }


        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  piscina   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["piscina"];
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
        "inicio"=>$_POST["inicio"],
        "fin"=>$_POST["fin"],
        "total"=>$_POST["total"]
        );
        $piscina = ModeloPiscina::show("piscina", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($piscina);
        $despues=json_encode($datos);
        $tipo = "piscina";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloPiscina::update("piscina", $datos);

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
    /*======== SOLO UN  piscina   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["piscina"];
        $tipo = "piscina";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $piscina = ModeloPiscina::show("piscina", $id["piscina"]);
        if(!empty($piscina)){
            $json = array(
            "status"=>200,
            "detalle"=>$piscina 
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
    /*======== SOLO UN  piscina   =============== 
    =============================================*/ 
    public function showagente($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["piscinaagente"];
        $tipo = "piscina";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $piscina = ModeloPiscina::showagente("piscina", $id["piscinaagente"]);
        if(!empty($piscina)){
            $json = array(
            "status"=>200,
            "detalle"=>$piscina 
            );
            echo json_encode($piscina, true);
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
    /*======== DESPLEGAR  piscina   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "piscina";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $piscina = ModeloPiscina::index("piscina");
        if(!empty($piscina)){
            $json = array(
            "status"=>200,
            "detalle"=>$piscina 
            );
            echo json_encode($piscina, true);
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
       
 
    public function obtcodigo($datos){ 

        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "piscina detalle";
        $funcion =  "obtener nro piscina";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $piscina = ModeloPiscina::indexdagente("piscinadetalle",$_POST["agente"]);
        if(!empty($piscina)){
            $json = array(
            "status"=>200,
            "detalle"=>$piscina 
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
    /*======== DESPLEGAR  piscina detalle   =============== 
    =============================================*/ 
    public function indexd(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "piscina detalle";
        $funcion =  "obtener nro piscina";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $piscina = ModeloPiscina::indexd("piscinadetalle");
        if(!empty($piscina)){
            $json = array(
            "status"=>200,
            "detalle"=>$piscina 
            );
            echo json_encode($piscina, true);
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
