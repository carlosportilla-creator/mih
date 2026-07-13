<?php 
// DEPRECATED: Reemplazado por Arquitectura V2
require_once "ControladorBase.php";
require_once "modelo/viatransporte.modelo.php";
require_once "Log.php";

class Viatransporte extends ControladorBase{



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
       

         $naves = ModeloViatransporte::index("viatransporte");
                 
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
                 $tipo = "Via Transporte";
                 $funcion =  "Nuevo";
                 $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
                 


                 $create = ModeloViatransporte::create("viatransporte", $datos);

            	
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
	Mostrar una sola 
	=============================================*/
    public function show($id){
        

        
          // REGISTRAR LOG
          $token = $this->validar_token(); 
          $antes="N/A";
          $despues=" id " . $id["cargos"];
          $tipo = "Via Transporte";
          $funcion =  "Ver Registro";
          $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);

        $via = ModeloViatransporte::show("viatransporte", $id["viatransporte"]);

        if(!empty($via)){

            $json = array(

               "status"=>200,
               "detalle"=>$via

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

    public function indexselect(){


        echo "en via de transporte";
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "Viatransporte";
        $funcion = "Listar Todo";
        $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);
    
    
        $viatransporte =  ModeloViatransporte::index("viatransporte");
    
        $respuesta='  <option value="0">Seleccione</option>';
    
    
    
          foreach ($viatransporte as $key => $value) {
    
    
            $respuesta = $respuesta . '<option value="'.$value->id.'"  >'.$value->nombre.'</option>';
    
          }
    
    
    
          echo  $respuesta;
    
    
    
        return;
    
      }
    /*=============================================
	 DESPLEGAR 
	 =============================================*/
    
     public function index(){
   
        //$this->validar_token_rol(99);

        $token = $this->validar_token(); 
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "Via Transporte";
        $funcion = "Listar Todo";
        $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);

        $via =  ModeloViatransporte::index("viatransporte");
          
        $json = array(

            "status"=>200,
            "detalle"=>$via

        );

            
        echo json_encode($via, true);

        return;
      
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

		


                             $cargo = ModeloViatransporte::show("viatransporte", $_POST["id"]);

                             // REGISTRAR LOG
                             $token = $this->validar_token(); 
                             $antes=json_encode($cargo);
                             $despues=json_encode($datos);
                             $tipo = "Via Transporte";
                             $funcion =  "Actualizar";
                             $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);                

							$update = ModeloViatransporte::update("viatransporte", $datos);
                           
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
	 ELIMINAR 
	 =============================================*/
     public function delete($params){

        $id = $params["viatransporte"];

      
		/*=============================================
		 l modelo
		=============================================*/
			
          // REGISTRAR LOG
          $token = $this->validar_token(); 
          $antes="N/A";
          $despues="id " . $id;
          $tipo = "Via Transsporte";
          $funcion =  "Eliminar";
          $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);

		 $delete = ModeloViatransporte::delete("viatransporte", $id);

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