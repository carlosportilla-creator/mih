<?php  
require_once "ControladorBase.php";
require_once "modelo/users.modelo.php";
require_once "Log.php"; 
  
class Users extends ControladorBase{   
     
    /*=============================================
	Editar pass USUARIO
	=============================================*/

	public function updatepass($params){

        $id = $params["usersp"];

        parse_str(file_get_contents('php://input'), $datos);

			

							/*=============================================
							Llevar datos al modelo
							=============================================*/
			                 
                            $pass = $datos["pass"];
                            $pass = trim($pass);
                            $encriptar = crypt($pass, '$2a$07$asxx54ahjppf45sd87a5a4dDDGsystemdev$');
							$datos = array( "id"=>$id,
											"pass"=>$encriptar);
                                // REGISTRAR LOG
                            $token = $this->validar_token(); 
                            $antes=" id " . $id ;
                            $despues="";
                            $tipo = "Usuarios";
                            $funcion =  "Actualizar PASS";
                            $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);

							$update = ModeloUsers::updatepass("usuarios", $datos);

							/*=============================================
							Respuesta del modelo
							=============================================*/

							if($update == "ok"){

						    	$json = array(
					        	 	"status"=>200,
						    		"detalle"=>"Registro exitoso, Password Usuario ha sido actualizado"

						    	); 
						    	
						    	echo json_encode($json, true); 

						    	return;    	

					   	 	}

						


		

	}


    /*============================================= 
    /*======== DELETE  users   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["users"];
        $token = $this->validar_token();
        $antes="N/A"; 
        $despues="id " . $id;
        $tipo = "users";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloUsers::delete("users", $id);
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
    /*======== CREATE  users   =============== 
    =============================================*/ 
    public function create($datos){ 
  
        $datos = array(
        "nombre"=>$_POST["nombre"],
        "usuario"=>$_POST["usuario"],
        "rol"=>$_POST["rol"], 
        "tipo"=>$_POST["tipo"]
        );

       
        
        $token = $this->validar_token(); 
        $antes="N/A";
        $despues=json_encode($datos);
        $tipo = "users";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloUsers::create("usuarios", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json , true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  users   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["users"];
        parse_str(file_get_contents('php://input'), $datos);

        
        $datos = array(
        "nombre"=>$datos["nombre"],
        "usuario"=>$datos["usuario"],
        "rol"=>$datos["rol"],
        "tipo"=>$datos["tipo"],
        "estado"=>$datos["estado"],
        "id"=>$id
        );
        $users = ModeloUsers::show("users", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($users);
        $despues=json_encode($datos);
        $tipo = "users";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloUsers::update("users", $datos);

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
    /*======== SOLO UN  users   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["users"];
        $tipo = "users";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $users = ModeloUsers::show("users", $id["users"]);
        if(!empty($users)){
            $json = array(
            "status"=>200,
            "detalle"=>$users 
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
    /*======== DESPLEGAR  users   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "users";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $users = ModeloUsers::index("users");
        if(!empty($users)){
            $json = array(
            "status"=>200,
            "detalle"=>$users 
            );
            echo json_encode($users, true);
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
