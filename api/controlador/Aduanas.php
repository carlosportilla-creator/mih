<?php 

require_once "ControladorBase.php";
require_once "modelo/aduanas.modelo.php";
require_once "Log.php";

class Aduanas extends ControladorBase{
   
       /*=============================================
	Mostrar una sola cargos
	=============================================*/
    public function show($id){
        
        
        
          // REGISTRAR LOG
          $token = $this->validar_token(); 
          $antes="N/A";
          $despues=" id " . $id["aduanas"];
          $tipo = "Aduanas";
          $funcion =  "Ver Registro";
          $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
                
        $area = ModeloAduanas::show("aduanas", $id["aduanas"]);

        if(!empty($area)){

            $json = array(

               "status"=>200,
               "detalle"=>$area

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
  
        /*
        $authorization = $_SERVER['HTTP_AUTHORIZATION'];
        $token = str_replace('Bearer ', '', $authorization);

        $valido = Token::validar_token($token);
        */

        


        // REGISTRAR LOG
        // Token::obtener_atributo_token($token, 'nombre_usuario')

       //  print_r('llamada efectuada por: ' . Token::obtener_atributo_token($token, 'nombre_usuario'));
       // die();
       // $auxUsuario =  Token::obtener_atributo_token($token, 'nombre_usuario');
        //$this->validar_token_rol(99);
        
        $token = $this->validar_token(); 
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "Aduanas";
        $funcion = "Listar Todo";
        $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);
      

        $aduanas =  ModeloAduanas::index("aduanas");
          
        $json = array(

            "status"=>200,
            "detalle"=>$aduanas

        );

            
        echo json_encode($aduanas, true);

        return;
      
    }  


    public function indexselect(){
  
      
        
        $token = $this->validar_token(); 
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "Aduanas";
        $funcion = "Listar Todo";
        $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);
      

        $aduanas =  ModeloAduanas::index("aduanas");

         $respuesta='  <option value="0">Seleccione</option>';

          
        foreach ($aduanas as $key => $value) {


                $respuesta = $respuesta . '<option value="'.htmlspecialchars($value->codigo).'"    >'.htmlspecialchars($value->nombre).'</option>';

            }



            echo  $respuesta;



            return;
      
    }  

      /*=============================================
	CREAR AREA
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
         

        

         $naves = ModeloAduanas::index("aduanas");
                 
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
                 $fecha = date('Y-m-d H:i:s');
                 $datos = array( "codigo"=>$datos["codigo"],
                                 "nombre"=>$datos["nombre"],
                                 "fecha"=>$fecha,
                                 "usuario"=>$datos["usuario"]
                                 );
                 
                 // REGISTRAR LOG
                 $token = $this->validar_token(); 
                 $antes="N/A";
                 $despues=json_encode($datos);
                 $tipo = "Aduanas";
                 $funcion =  "Nuevo";
                 $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
                 
                 $create = ModeloAduanas::create("aduanas", $datos);

            	
                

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
	Editar un cargos
	=============================================*/

	public function update($datos){

       
        $datos = array( 
            "codigo"=>$_POST["codigo"],
            "nombre"=>$_POST["nombre"],
            "id"=>$_POST["id"],
            "estado"=>$_POST["estado"],
            "usuario"=>$_POST["usuario"]
        );
        
       

		/*=============================================
		Validar credenciales del cliente
		=============================================*/

		
				
				


					       
                 //   echo json_encode($id ."-". $datos["codigo"] ."-". $datos["nombre"], true); 
							/*=============================================
							Llevar datos al modelo
							=============================================*/
                       

                             $area = ModeloAduanas::show("aduanas", $_POST["id"]);

                             // REGISTRAR LOG
                            $token = $this->validar_token(); 
                            $antes=json_encode($area);
                            $despues=json_encode($datos);
                            $tipo = "Aduanas";
                            $funcion =  "Actualizar";
                            $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
                           
                           
                             

							$update = ModeloAduanas::update("aduanas", $datos);
                           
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
	 ELIMINAR AREAS
	 =============================================*/
     public function delete($params){

        $id = $params["aduanas"];

      
		/*=============================================
		 l modelo
		=============================================*/
		  
         // REGISTRAR LOG
         $token = $this->validar_token(); 
         $antes="N/A";
         $despues="id " . $id;
         $tipo = "Aduanas";
         $funcion =  "Eliminar";
         $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        

		 $delete = ModeloAduanas::delete("aduanas", $id);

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