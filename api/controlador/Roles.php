<?php  
require_once "ControladorBase.php";
require_once "modelo/roles.modelo.php";
require_once "Log.php"; 
  
class Roles extends ControladorBase{   
  
    /*============================================= 
    /*======== DELETE  roles   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["roles"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "roles";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloRoles::delete("roles", $id);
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
    /*======== CREATE  roles   =============== 
    =============================================*/ 
    public function create($datos){ 
  
        $datos = array(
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
        $tipo = "roles";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloRoles::create("roles", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  roles   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["roles"];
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
        "estado"=>$datos["estado"],
        "id"=>$id
        );
        $roles = ModeloRoles::show("roles", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($roles);
        $despues=json_encode($datos);
        $tipo = "roles";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloRoles::update("roles", $datos);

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
    /*======== SOLO UN  roles   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["roles"];
        $tipo = "roles";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $roles = ModeloRoles::show("roles", $id["roles"]);
        if(!empty($roles)){
            $json = array(
            "status"=>200,
            "detalle"=>$roles 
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
    /*======== DESPLEGAR  roles   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "roles";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $roles = ModeloRoles::index("roles");
        if(!empty($roles)){
            $json = array(
            "status"=>200,
            "detalle"=>$roles  
            );
            echo json_encode($roles, true);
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
        $tipo = "roles";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $roles = ModeloRoles::index("roles");
        
        $respuesta='  <option value="0">Seleccione</option>';

         foreach ($roles as $key => $value) {
  
       $respuesta = $respuesta . '<option value="'.$value->id.'"  >'.$value->nombre.'</option>';
  
        }
  
  
  
        echo  $respuesta;
  
  
  
      return;
    }

    /*============================================= 
    /*======== CLONAR roles   =============== 
    =============================================*/ 
    public function clonar($params){ 
        $id_original = null;
        if (isset($params["rolesclonar"])) {
            $id_original = $params["rolesclonar"];
        } elseif (isset($params["roles"])) {
            $id_original = $params["roles"];
        }

        if (!$id_original && isset($_POST["roles"])) {
            $id_original = $_POST["roles"];
        }
        
        // Dependiendo de cómo se envíe, puede estar en $_POST o en input stream.
        // Si no está en $_POST, leemos del input (usado en PUT/algunos POST en la API V1)
        if (isset($_POST["nombre"])) {
            $nuevo_nombre = $_POST["nombre"];
            $usuario = $_POST["usuario"];
        } else {
            parse_str(file_get_contents('php://input'), $datos);
            $nuevo_nombre = isset($datos["nombre"]) ? $datos["nombre"] : '';
            $usuario = isset($datos["usuario"]) ? $datos["usuario"] : '';
        }

        if(isset($nuevo_nombre) && !preg_match('/^[(\)\=\&\$\;\-\_\*\"\<\>\?\¿\!\¡\:\,\.\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $nuevo_nombre)){
            $json = array(
            "status"=>404,
            "detalle"=>"Error en el campo nombre"
            );
            echo json_encode($json, true);
            return;
        }

        $token = $this->validar_token(); 
        $antes = "N/A";
        $despues = "Clonar id $id_original a nuevo nombre $nuevo_nombre";
        $tipo = "roles";
        $funcion =  "Clonar";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        
        $clone = ModeloRoles::clonar("roles", $id_original, $nuevo_nombre, $usuario);
        
        if($clone){
            $json = array(
            "status"=>200,
            "detalle"=> $clone
            );
            echo json_encode($json, true); 
            return;
        }
    }
 
 
} 
