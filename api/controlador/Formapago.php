<?php 
// DEPRECATED: Reemplazado por Arquitectura V2 (App\Controllers\FormaPagoController)
require_once "ControladorBase.php";
require_once "modelo/formapago.modelo.php";
require_once "Log.php";

class FormaPago extends ControladorBase{ 
   
       /*=============================================
	Mostrar una sola 
	=============================================*/
    public function show($id){
        
         // REGISTRAR LOG
         $token = $this->validar_token(); 
         $antes="N/A";
         $despues=" id " . $id["formapago"];
         $tipo = "Tipo bulto";
         $funcion =  "Ver Registro";
         $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
       
        $te = ModeloFormaPago::show("formapago", $id["formapago"]);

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

        
        $regiones =  ModeloFormaPago::index("formapago");
          
        $json = array(

            "status"=>200,
            "detalle"=>$regiones

        );

            
        echo json_encode($regiones, true);

        return;
      
    }  

    public function indexselect(){
   
        $token = $this->validar_token(); 
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "Tipo bulto";
        $funcion = "Listar Todo";
        $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);

        
        $formapago =  ModeloFormaPago::index("formapago");
          
        $respuesta='  <option value="0">Seleccione</option>';
    
    
    
        foreach ($formapago as $key => $value) {     
          if($value->estado == "1"){
            $respuesta = $respuesta . '<option value="'.$value->codigo.'" >'.$value->nombre.'</option>';
          }
          
  
        }
  
  
  
        echo  $respuesta;
  
  
  
      return;
      
    }  

      /*=============================================
	CREAR REGION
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
       

         $naves = ModeloFormaPago::index("formapago");
                 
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

                 $create = ModeloFormaPago::create("formapago", $datos);

            	
                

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

		
				 

                            
                            $region = ModeloFormaPago::show("formapago", $_POST["id"]);

                             // REGISTRAR LOG
                             $token = $this->validar_token(); 
                             $antes=json_encode($region);
                             $despues=json_encode($datos);
                             $tipo = "Fomrma Pago";
                             $funcion =  "Actualizar";
                             $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
							 
                             $update = ModeloFormaPago::update("formapago", $datos);
                           
							/*=============================================
							Respuesta del modelo
							=============================================*/

							if($update == "ok"){

						    	$json = array(
					        	 	"status"=>200,
						    		"detalle"=>"Registro exitoso, ha sido actualizado" . var_dump($datos)

						    	); 
						    	
						    	echo json_encode($json, true); 

						    	return;    	

					   	 	}

						


		

	}

    /*=============================================
	 ELIMINAR REGION
	 =============================================*/
     public function delete($params){

        $id = $params["formapago"];

      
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

 		 $delete = ModeloFormaPago::delete("formapago", $id);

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