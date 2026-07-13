<?php 

require_once "ControladorBase.php";
require_once "modelo/especies.modelo.php";
require_once "Log.php";

class Especies extends ControladorBase{
   
       /*=============================================
	Mostrar una sola ESPECIE
	=============================================*/
    public function show($id){
        
         // REGISTRAR LOG
         $token = $this->validar_token(); 
         $antes="N/A";
         $despues=" id " . $id["especies"];
         $tipo = "Especies";
         $funcion =  "Ver Registro";
         $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
       
         $especies = ModeloEspecies::show("especiesvariedades", $id["especies"]);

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
	 DESPLEGAR 
	 =============================================*/
    
     public function index(){
   
    

        $token = $this->validar_token(); 
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "Especies";
        $funcion = "Listar Todo";
        $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);


        $ev =  ModeloEspecies::index("especiesvariedades");
          
        $json = array(

            "status"=>200,
            "detalle"=>$ev

        );

            
        echo json_encode($ev, true);

        return;
      
    }  

      /*=============================================
	CREAR ESPECIES
	=============================================*/

    public function create($datos){

        
        $datos = array( 
            "codigo"=>$_POST["codigo"],
            "codigosiz"=>$_POST["codigosiz"],
            "codigosaam"=>$_POST["codigosaam"],
            "tipo"=>$_POST["tipo"],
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
            
*/
           
                 /*=============================================
                 Llevar datos al modelo
                 =============================================*/
 
                 $datos = array( "codigo"=>$datos["codigo"],
                                 "codigosiz"=>$_POST["codigosiz"],
                                 "codigosaam"=>$_POST["codigosaam"],
                                 "tipo"=>$_POST["tipo"],
                                 "indice"=>$_POST["indice"],
                                 "descripcion"=>$_POST["descripcion"],
                                 "descripcioningl"=>$_POST["descripcioningl"],
                                 "nombrecientifico"=>$_POST["nombrecientifico"],
                                 "arancel"=>$_POST["codigoarancel"],
                                 "unidad"=>$_POST["unidad"],
                                 "carozo"=>$_POST["carozo"],
                                 "vino"=>$_POST["vino"],
                                 "usuario"=>$datos["usuario"]
                                 ); 

                   // REGISTRAR LOG
                   $token = $this->validar_token(); 
                   $antes="N/A";
                   $despues=json_encode($datos);
                   $tipo = "Especie";
                   $funcion =  "Nuevo";
                   $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
                  

                 $create = ModeloEspecies::create("especiesvariedades", $datos);

            	
                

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
	Editar un ESPECIES
	=============================================*/

	public function update($params){

        $id = $params["especies"];

      
        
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


					       
                 //   echo json_encode($id ."-". $datos["codigo"] ."-". $datos["nombre"], true); 
							/*=============================================
							Llevar datos al modelo
							=============================================*/
                           
                        
			
							$datos = array( "id"=>$id,
											"codigo"=>$datos["codigo"],
                                            "codigosizeal"=>$datos["codigosizeal"],
                                            "codigosaam"=>$datos["codigosaam"],
                                            "tipo"=>$datos["tipo"],
                                            "indice"=>$datos["indice"],
                                            "descripcion"=>$datos["descripcion"],
                                            "descripcioningles"=>$datos["descripcioningles"],
                                            "nombrecientifico"=>$datos["nombrecientifico"],
                                            "codigoarancel"=>$datos["codigoarancel"],
                                            "unidadmedida"=>$datos["unidadmedida"],
                                            "carozo"=>$datos["carozo"],
											"tratamientovino"=>$datos["tratamientovino"]);

                                        
                             $especie = ModeloEspecies::show("especiesvariedades", $id);

                             // REGISTRAR LOG
                             $token = $this->validar_token(); 
                             $antes=json_encode($especie);
                             $despues=json_encode($datos);
                             $tipo = "Especies";
                             $funcion =  "Actualizar";
                             $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);

							 $update = ModeloEspecies::update("especiesvariedades", $datos);
                           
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
	 ELIMINAR ESPECIE
	 =============================================*/
     public function delete($params){

        $id = $params["especies"];

      
		/*=============================================
		 l modelo
		=============================================*/
			 
          // REGISTRAR LOG
          $token = $this->validar_token(); 
          $antes="N/A";
          $despues="id " . $id;
          $tipo = "Areas";
          $funcion =  "Eliminar";
          $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues); 

		 $delete = ModeloEspecies::delete("especiesvariedades", $id);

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