<?php

// DEPRECATED: Reemplazado por Arquitectura V2
 

require_once "ControladorBase.php";
require_once "modelo/tipobulto.modelo.php";
require_once "Log.php";

class Tipobulto extends ControladorBase{ 
   
       /*=============================================
	Mostrar una sola 
	=============================================*/
    public function show($id){
        
         // REGISTRAR LOG
         $token = $this->validar_token(); 
         $antes="N/A";
         $despues=" id " . $id["tipobulto"];
         $tipo = "Tipo bulto";
         $funcion =  "Ver Registro";
         $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
       
        $te = ModeloTipobulto::show("tipobulto", $id["tipobulto"]);

        if(!empty($te)){

            $json = array(

               "status"=>200,
               "detalle"=>$te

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
	 DESPLEGAR REGIONES
	 =============================================*/
     
     public function index(){
   
        $token = $this->validar_token(); 
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "Tipo bulto";
        $funcion = "Listar Todo";
        $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);
 
        
        $regiones =  ModeloTipobulto::index("tipobulto");
          
        $json = array(

            "status"=>200,
            "detalle"=>$regiones

        );

            
        echo json_encode($regiones, true);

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
       

         $naves = ModeloTipobulto::index("tipobulto");
                 
             foreach ($naves as $key => $value) {
                     
                     if($value->codigo == $datos["codigo"]){

                         $json = array(

                             "status"=>404,
                             "detalle"=>"El Codigo de region ya existe en la base de datos"

                         );

                         echo json_encode($json, true);	

                         return;

                     }

                     if($value->nombre == $datos["nombre"]){

                         $json = array(

                             "status"=>404,
                             "detalle"=>"El Nombre de Region ya existe en la base de datos"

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
                  $tipo = "Tipo bulto";
                  $funcion =  "Nuevo";
                  $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);  

                 $create = ModeloTipobulto::create("tipobulto", $datos);

            	
                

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
	Editar 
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


					       
        
                            
                            $region = ModeloTipobulto::show("tipobulto", $datos["id"]);

                             // REGISTRAR LOG
                             $token = $this->validar_token(); 
                             $antes=json_encode($region);
                             $despues=json_encode($datos);
                             $tipo = "Tipo bulto";
                             $funcion =  "Actualizar";
                             $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
							 
                             $update = ModeloTipobulto::update("tipobulto", $datos);
                           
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
	 ELIMINAR REGION
	 =============================================*/
     public function delete($params){

        $id = $params["tipobulto"];

      
		/*=============================================
		 l modelo
		=============================================*/
			
           
         // REGISTRAR LOG
         $token = $this->validar_token(); 
         $antes="N/A";
         $despues="id " . $id;
         $tipo = "Tipo bulto";
         $funcion =  "Eliminar";
         $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);

 		 $delete = ModeloTipobulto::delete("tipobulto", $id);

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