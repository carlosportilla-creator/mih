<?php 
require_once "ControladorBase.php";
require_once "modelo/roles.modelo.php";
require_once "Log.php";
 
class Roles extends ControladorBase{

      /*=============================================
	 DESPLEGAR ROLES
	 =============================================*/
    
     public function index(){
   
        $token = $this->validar_token(); 
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "Roles";
        $funcion = "Listar Todo";
        $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);
        $roles =  ModeloRoles::index("roles");
          
                  
        echo json_encode($roles, true);

        return;
      
    }  

      /*=============================================
	CREAR ROL
	=============================================*/

    public function create($datos){
          
        $datos = array( 
            "nombre"=>$_POST["nombre"],
            "usuario"=>$_POST["usuario"]
        );	

      
        /*=============================================
          Validar datos
         =============================================*/

        foreach ($datos as $key => $valueDatos) {
                    if(isset($valueDatos) && !preg_match('/^[(\\)\\=\\&\\$\\;\\-\\_\\*\\"\\<\\>\\?\\¿\\!\\¡\\:\\,\\.\\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $valueDatos)){

                        $json = array(

                            "status"=>404,
                            "detalle"=>"Error en el campo ".$key

                        );

                        echo json_encode($json, true);

                        return;
                    }

        }

                /*=============================================
                Llevar datos al modelo
                =============================================*/

                $datos = array( "nombre"=>$datos["nombre"],
                                "usuario"=>$datos["usuario"]
                                );
                                
                  // REGISTRAR LOG
                  $token = $this->validar_token(); 
                  $antes="N/A";
                  $despues=json_encode($datos);
                  $tipo = "Roles";
                  $funcion =  "Nuevo";
                  $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);

                $create = ModeloRoles::create("roles", $datos);

                echo json_encode($create , true); 

                /*=============================================
                Respuesta del modelo
                =============================================*/

                /*
                if($create == "ok"){

                    $json = array(
                         "status"=>200,
                         "detalle"=>"Registro exitoso, su ROL ha sido creada"

                    ); 
                    
                    echo json_encode($create, true); 

                    return;    	

                    }else{

                    $json = array(
                        "status"=>200,
                       "detalle"=>"error al registrar"

                   ); 
                   
                   echo json_encode($json, true); 

                   return;  
                }
                */
            
           
    } 

     /*=============================================
	 ELIMINAR ROL
	 =============================================*/
     public function delete($params){
          
        $id = $params["roles"];
      
		/*=============================================
		  modelo
		=============================================*/
		 
           // REGISTRAR LOG
           $token = $this->validar_token(); 
           $antes="N/A";
           $despues="id " . $id;
           $tipo = "Roles";
           $funcion =  "Eliminar";
           $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);

		 $delete = ModeloRoles::delete("roles", $id);

		 /*=============================================
			Respuesta del modelo
		 =============================================*/

		 if($delete == "ok"){
           	$json = array(
			"status"=>200,
			"detalle"=>"Se ha borrado su Rol con exito"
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
	Mostrar un rol
	=============================================*/
    public function show($id){
        
         // REGISTRAR LOG
         $token = $this->validar_token(); 
         $antes="N/A";
         $despues=" id " . $id["roles"];
         $tipo = "Roles";
         $funcion =  "Ver Registro";
         $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
       
        $rol = ModeloRoles::show("roles", $id["roles"]);

        if(!empty($rol)){

            $json = array(

               "status"=>200,
               "detalle"=>$rol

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
	Editar un ROL
	=============================================*/

	public function update($params){

        $id = $params["roles"];

        parse_str(file_get_contents('php://input'), $datos);

		/*=============================================
		Validar credenciales del cliente
		=============================================*/

		
				
					/*=============================================
					Validar datos
					=============================================*/

					foreach ($datos as $key => $valueDatos) {

						if(isset($valueDatos) && !preg_match('/^[(\\)\\=\\&\\$\\;\\-\\_\\*\\"\\<\\>\\?\\¿\\!\\¡\\:\\,\\.\\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $valueDatos)){

							$json = array(

								"status"=>404,
								"detalle"=>"Error en el campo ".$key

							);

							echo json_encode($json, true);

							return;
						}

					}

					

							/*=============================================
							Llevar datos al modelo
							=============================================*/
			
							$datos = array( "id"=>$id,
											"nombre"=>$datos["nombre"]);


                            $rol = ModeloRoles::show("roles", $id);

                              // REGISTRAR LOG
                            $token = $this->validar_token(); 
                            $antes=json_encode($rol);
                            $despues=json_encode($datos);
                            $tipo = "Roles";
                            $funcion =  "Actualizar";
                            $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);               

							$update = ModeloRoles::update("roles", $datos);

							/*=============================================
							Respuesta del modelo
							=============================================*/

							if($update == "ok"){

						    	$json = array(
					        	 	"status"=>200,
						    		"detalle"=>"Registro exitoso, su ROL ha sido actualizado"

						    	); 
						    	
						    	echo json_encode($json, true); 

						    	return;    	

					   	 	}

						


		

	}


  
}
