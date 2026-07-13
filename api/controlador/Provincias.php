<?php 
require_once "ControladorBase.php";
require_once "modelo/provincias.modelo.php";
require_once "Log.php";      


class Provincias extends ControladorBase{

     
   /*=============================================
	 DESPLEGAR PROVINCIA
	 =============================================*/
    
     public function index(){ 
   
        $token = $this->validar_token(); 
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "Provincias";
        $funcion = "Listar Todo";
        $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);
        
        $provincias =  ModeloProvincias::index("provincias");
          
        $json = array(

            "status"=>200,
            "detalle"=>$provincias

        );

            
        echo json_encode($provincias, true);

        return;
      
    }  

    /*=============================================
	CREAR 
	=============================================*/

    public function create($datos){

        
        $datos = array( 
            "codigo"=>$_POST["codigo"],
            "region"=>$_POST["region"],
            "provincia"=>$_POST["provincia"],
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
       
         /*

         $naves = ModeloRegiones::index("regiones");
                 
             foreach ($naves as $key => $value) {
                     
                     if($value->codigo == $datos["codigo"]){

                         $json = array(

                             "status"=>404,
                             "detalle"=>"El Codigo de provincia ya existe en la base de datos"

                         );

                         echo json_encode($json, true);	

                         return;

                     }

                     if($value->nombre == $datos["nombre"]){

                         $json = array(

                             "status"=>404,
                             "detalle"=>"El Nombre de Provincia ya existe en la base de datos"

                         );

                         echo json_encode($json, true);	

                         return;

                         
                     }

              }
            
*/
           
                 /*=============================================
                 Llevar datos al modelo
                 =============================================*/
                 $fecha = date('Y-m-d H:i:s');
                 $datos = array( "codigo"=>$datos["codigo"],
                                 "region"=>$datos["region"],
                                 "provincia"=>$datos["provincia"],
                                 "fecha"=>$fecha,
                                 "usuario"=>$datos["usuario"]
                                 );

                  // REGISTRAR LOG
                  $token = $this->validar_token(); 
                  $antes="N/A";
                  $despues=json_encode($datos);
                  $tipo = "Provincias";
                  $funcion =  "Nuevo";
                  $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);                

                 $create = ModeloProvincias::create("provincias", $datos);

            	
                

                 /*=============================================
                 Respuesta del modelo
                 =============================================*/
                 $json = array(
                    "status"=>200,
                    "detalle"=> $create
               );  
               
               echo json_encode($json, true); 

               return; 
                 /*
                 if($create == "ok"){

                     $json = array(
                          "status"=>200,
                          "detalle"=>"Registro exitoso, su region ha sido creada"

                     ); 
                     
                     echo json_encode($json, true); 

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
	Mostrar una sola provincia
	=============================================*/
    public function show($id){
        
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes="N/A";
        $despues=" id " . $id["provincias"];
        $tipo = "Provincias";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
       
        $provincias = ModeloProvincias::show("provincias", $id["provincias"]);

        if(!empty($provincias)){

            $json = array(

               "status"=>200,
               "detalle"=>$provincias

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
	Editar provincia
	=============================================*/

	public function update($params){

        $id = $params["provincias"];
        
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
                            $fecha = date('Y-m-d H:i:s');
							$datos = array( "id"=>$id,
											"codigo"=>$datos["codigo"],
                                            "region"=>$datos["region"],
                                            "fecha"=>$fecha,
											"provincia"=>$datos["provincia"]);

                             $provincia = ModeloProvincias::show("provincias", $id);

                             // REGISTRAR LOG
                             $token = $this->validar_token(); 
                             $antes=json_encode($provincia);
                             $despues=json_encode($datos);
                             $tipo = "Provincia";
                             $funcion =  "Actualizar";
                             $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);                 

							$update = ModeloProvincias::update("provincias", $datos);
                           
							/*=============================================
							Respuesta del modelo
							=============================================*/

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
	 ELIMINAR PROVINCIA
	 =============================================*/
     public function delete($params){

        $id = $params["provincias"];

      
		/*=============================================
		 l modelo
		=============================================*/
			
         // REGISTRAR LOG
         $token = $this->validar_token(); 
         $antes="N/A";
         $despues="id " . $id;
         $tipo = "Provincia";
         $funcion =  "Eliminar";
         $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);

		 $delete = ModeloProvincias::delete("provincias", $id);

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