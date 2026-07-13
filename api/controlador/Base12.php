<?php  
require_once "ControladorBase.php";
require_once "modelo/base12.modelo.php";
require_once "Log.php"; 
  
class Base12 extends ControladorBase{   
  
    /*============================================= 
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== DELETE  base12   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["base12"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "base12";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloBase12::delete("base12", $id);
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
    /*======== CREATE  base12   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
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
        $tipo = "base12";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloBase12::create("base12", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  base12   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["base12"];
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
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"]
        );
        $base12 = ModeloBase12::show("base12", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($base12);
        $despues=json_encode($datos);
        $tipo = "base12";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloBase12::update("base12", $datos);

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
    /*======== DESPLEGAR  base12   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "base12";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::index("base12");
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
    /*======== SOLO UN  base12   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["base12"];
        $tipo = "base12";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $base12 = ModeloBase12::show("base12", $id["base12"]);
        if(!empty($base12)){
            $json = array(
            "status"=>200,
            "detalle"=>$base12 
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
 
 
} 
