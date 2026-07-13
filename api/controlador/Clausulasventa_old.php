<?php 

require_once "ControladorBase.php";
require_once "modelo/clausulasventa.modelo.php";
require_once "Log.php";

class Clausulasventa extends ControladorBase{
   
       /*=============================================
	Mostrar una 
	=============================================*/
    public function show($id){
        

        
          // REGISTRAR LOG
          $token = $this->validar_token(); 
          $antes="N/A";
          $despues=" id " . $id["cargos"];
          $tipo = "Clausulas venta";
          $funcion =  "Ver Registro";
          $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);

        $clausulas = ModeloClausulasventa::show("clausulasventa", $id["clausulasventa"]);

        if(!empty($clausulas)){

            $json = array(

               "status"=>200,
               "detalle"=>$clausulas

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
	 DESPLEGAR CARGOS
	 =============================================*/
    
     public function index(){
   
        //$this->validar_token_rol(99);

        $token = $this->validar_token(); 
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "Clausulas Venta";
        $funcion = "Listar Todo";
        $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);

        $clausulasv =  ModeloClausulasventa::index("clausulasventa");
          
        $json = array(

            "status"=>200,
            "detalle"=>$$clausulasv

        );

            
        echo json_encode($clausulasv, true);

        return;
      
    }  

      /*=============================================
	CREAR
	=============================================*/

    public function create($datos){

      
        $datos = array( 
            "codigo"=>$_POST["codigo"],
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
          Validar que el CODIGO Y NOMBRE NO ESTEN RETIDOS
         =============================================*/
       

         $naves = ModeloClausulasventa::index("clausulasventa");
                 
             foreach ($naves as $key => $value) {
                     
                     if($value->codigo == $datos["codigo"]){

                         $json = array(

                             "status"=>404,
                             "detalle"=>"El Codigo ya existe en la base de datos"

                         );

                         echo json_encode($json, true);	

                         return;

                     }

                     if($value->nombre == $datos["nombre"]){

                         $json = array(

                             "status"=>404,
                             "detalle"=>"El Nombre ya existe en la base de datos"

                         );

                         echo json_encode($json, true);	

                         return;

                         
                     }

              }
            

           
                 /*=============================================
                 Llevar datos al modelo
                 =============================================*/
 
                 $datos = array( "codigo"=>$datos["codigo"],
                                 "nombre"=>$datos["nombre"],
                                 "usuario"=>$datos["usuario"]
                                 );
                 
                    // REGISTRAR LOG
                 $token = $this->validar_token(); 
                 $antes="N/A";
                 $despues=json_encode($datos);
                 $tipo = "Clausulas Venta";
                 $funcion =  "Nuevo";
                 $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
                 


                 $create = ModeloClausulasventa::create("clausulasventa", $datos);

            	
                // $aux = $create->id;

                 /*=============================================
                 Respuesta del modelo
                 =============================================*/

              //   if(is_numeric($create['id'])){

                     $json = array(
                          "status"=>200,
                          "detalle"=> $create
                     ); 
                     
                     echo json_encode($json, true); 

                     return;    	

                 /*    }else{

                        $json = array(
                            "status"=>200,
                            "detalle"=>"error al registrar"

                    ); 
                    */
                    
                 //   echo json_encode($json, true); 

                  //  return;  
            //     }
             
            
     }
   

         /*=============================================
	Editar un cargos
	=============================================*/

	public function update($params){

       $datos = array( 
            "codigo"=>$_POST["codigo"],
            "nombre"=>$_POST["nombre"],
            "estado"=>$_POST["estado"],
            "id"=>$_POST["id"],
            "usuario"=>$_POST["usuario"]
        );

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


					       
               
					

                             $cargo = ModeloClausulasventa::show("clausulasventa", $datos["id"]);

                             // REGISTRAR LOG
                             $token = $this->validar_token(); 
                             $antes=json_encode($cargo);
                             $despues=json_encode($datos);
                             $tipo = "Clausulas Venta";
                             $funcion =  "Actualizar";
                             $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);                

							$update = ModeloClausulasventa::update("clausulasventa", $datos);
                           
							/*=============================================
							Respuesta del modelo
							=============================================*/

							if($update == "ok"){

						    	$json = array(
					        	 	"status"=>200,
						    		"detalle"=>"Registro exitoso, ha sido actualizado...."

						    	); 
						    	
						    	echo json_encode($json, true); 

						    	return;    	

					   	 	}

						


		

	}

    /*=============================================
	 ELIMINAR CARGOS
	 =============================================*/
     public function delete($params){

        $id = $params["clausulasventa"];

      
		/*=============================================
		 l modelo
		=============================================*/
			
          // REGISTRAR LOG
          $token = $this->validar_token(); 
          $antes="N/A";
          $despues="id " . $id;
          $tipo = "Clausulas Venta";
          $funcion =  "Eliminar";
          $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);

		 $delete = ModeloClausulasventa::delete("clausulasventa", $id);

		 /*=============================================
			Respuesta del modelo
		 =============================================*/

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

}