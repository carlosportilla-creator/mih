<?php 

require_once "modelo/naves-tipo.modelo.php";

class NavesTipo{


     /*=============================================
	 DESPLEGAR TIPO NAVES
	 =============================================*/
    
     public function index(){
        
    
        $naves =  ModeloNavesTipo::index("navestipo");
          
        $json = array(

            "status"=>200,
            "detalle"=>$naves

        );

       

      
        echo json_encode($naves, true);

        return;
      
    }  
    

     /*=============================================
	 ELIMINAR TIPO NAVE
	 =============================================*/
    public function delete($params){
          
        $id = $params['naves-tipo'];
      
		/*=============================================
		 l modelo
		=============================================*/
						
		 $delete = ModeloNaves::delete("navestipo", $id);

		 /*=============================================
			Respuesta del modelo
		 =============================================*/

		 if($delete == "ok"){
           	$json = array(
			"status"=>200,
			"detalle"=>"Se ha borrado su tipo nave con exito"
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
	CREAR TIPO NAVE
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
          Validar que el CODIGO Y NOMBRE NO ESTEN RETIDOS
         =============================================*/
       
         $naves = ModeloNavesTipo::index("navestipo",);
                 
             foreach ($naves as $key => $value) {
                     
                     
                     if($value->nombre == $datos["nombre"]){

                         $json = array(

                             "status"=>404,
                             "detalle"=>"El Nombre Nave ya existe en la base de datos"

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

                 $create = ModeloNavesTipo::create("navestipo", $datos);

                 /*=============================================
                 Respuesta del modelo
                 =============================================*/

                 if($create == "ok"){

                     $json = array(
                          "status"=>200,
                          "detalle"=>"Registro exitoso, su Tipo Nave ha sido creada"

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
             
            
     }




    /*=============================================
	Mostrar un tipo nave
	=============================================*/
    public function show($id){
        
         $navetipo = ModeloNavesTipo::show("navestipo", $id);
 
         if(!empty($navetipo)){
 
             $json = array(
 
                "status"=>200,
                "detalle"=>$navetipo
 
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
	Editar un NAVE
	=============================================*/

	public function update($params){

        $id = $params['naves-tipo'];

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

							$update = ModeloNavesTipo::update("navestipo", $datos);

							/*=============================================
							Respuesta del modelo
							=============================================*/

							if($update == "ok"){

						    	$json = array(
					        	 	"status"=>200,
						    		"detalle"=>"Registro exitoso, su tipo de nave ha sido actualizado"

						    	); 
						    	
						    	echo json_encode($json, true); 

						    	return;    	

					   	 	}

						


		

	}





    }

