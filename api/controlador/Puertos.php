<?php 
// DEPRECATED: Reemplazado por Arquitectura V2
 require_once "ControladorBase.php";
 require_once "modelo/puertos.modelo.php";
 require_once "Log.php";

 class Puertos extends ControladorBase{
   
       /*=============================================
	Mostrar una 
	=============================================*/
    public function show($id){
          // REGISTRAR LOG
          $token = $this->validar_token(); 
          $antes="N/A";
          $despues=" id " . $id["puertos"];
          $tipo = "puertos";
          $funcion =  "Ver Registro";
          $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);

          $puertos = ModeloPuertos::show("puertos", $id["puertos"]);

           if(!empty($puertos)){

               $json = array(
                 "status"=>200,
                 "detalle"=>$puertos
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

     public function showcodigo($id){
          // REGISTRAR LOG
          $token = $this->validar_token(); 
          $antes="N/A";
          $despues=" id " . $id["puertos"];
          $tipo = "puertos";
          $funcion =  "Ver Registro";
          $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);

          $puertos = ModeloPuertos::showcodigo("puertos", $id["puertos"]);

           if(!empty($puertos)){

               $json = array(
                 "status"=>200,
                 "detalle"=>$puertos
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

    public function indexchile(){

        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "Puertos";
        $funcion = "Listar Todo";
        $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);
    
    
        $puertos =  ModeloPuertos::indexchile("puertos");
    
        $respuesta='  <option value="0">Seleccione</option>';
    
    
    
          foreach ($puertos as $key => $value) {
    
    
            $respuesta = $respuesta . '<option value="'.$value->id.'"  >'.$value->nombre.'</option>';
    
          }
    
    
    
          echo  $respuesta;
    
    
    
        return;
    
      }
      public function indexselect(){

        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "Puertos";
        $funcion = "Listar Todo";
        $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);
    
    
        $puertos =  ModeloPuertos::index("puertos");
    
        $respuesta='  <option value="0">Seleccione</option>';
    
    
    
          foreach ($puertos as $key => $value) {
    
    
            $respuesta = $respuesta . '<option value="'.$value->id.'"  >'.$value->nombre.'</option>';
    
          }
    
    
    
          echo  $respuesta;
    
    
    
        return;
    
      }
    
           /*=============================================
	Mostrar una 
	=============================================*/
    public function showembarque($id){
        
    
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes="N/A";
        $despues=" id " . $id["puertosembarque"];
        $tipo = "puertos embarque";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);

      $puertos = ModeloPuertos::showembarque("puertos", $id["puertosembarque"]);

      if(!empty($puertos)){

          $json = array(

             "status"=>200,
             "detalle"=>$puertos
         );




     
         
                echo json_encode($puertos, true);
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
	Mostrar una 
	=============================================*/
    public function showdestino($id){
         
     
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes="N/A";
        $despues=" id " . $id["puertosdestino"];
        $tipo = "puertos destino";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);

      $puertos = ModeloPuertos::showdestino("puertos", $id["puertosdestino"]);

      if(!empty($puertos)){

          $json = array(

             "status"=>200,
             "detalle"=>$puertos
         );

         echo json_encode($puertos, true);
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
	Mostrar una 
	=============================================*/
    public function showcompaniaot($id){
        
    
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes="N/A";
        $despues=" id " . $id["companiaot"];
        $tipo = "puertos destino";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);

      $puertos = ModeloPuertos::showcompaniaot("ot_compania", $id["companiaot"]);

      if(!empty($puertos)){

          $json = array(

             "status"=>200,
             "detalle"=>$puertos
         );

         echo json_encode($puertos, true);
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
   
        //$this->validar_token_rol(99);

        $token = $this->validar_token(); 
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "puertos";
        $funcion = "Listar Todo";
        $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);

        $clausulasv =  ModeloPuertos::index("puertos");
          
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
        "pais"=>$_POST["pais"],
        "nombre"=>$_POST["nombre"],
        "codigo"=>$_POST["codigo"],
        "usuario"=>$_POST["usuario"]
        );
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=json_encode($datos);
        $tipo = "puertos";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloPuertos::create("puertos", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true);
        return;
    }

         /*=============================================
	Editar un puertos
	=============================================*/

    public function update($datos){


        $datos = array(
          "pais"=>$_POST["pais"],
          "nombre"=>$_POST["nombre"],
          "codigo"=>$_POST["codigo"],
        "estado"=>$_POST["estado"],
        "id"=>$_POST["id"],
        "usuario"=>$_POST["usuario"]
        );
    
        $token = $this->validar_token();
        $antes="N/A";
        $despues=json_encode($datos);
        $tipo = "puertos";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloPuertos::update("puertos", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true);
        return;
       }
    /*=============================================
	 ELIMINAR puertos
	 =============================================*/
     public function delete($params){

        $id = $params["puertos"];

      
		/*=============================================
		 l modelo
		=============================================*/
			
          // REGISTRAR LOG
          $token = $this->validar_token(); 
          $antes="N/A";
          $despues="id " . $id;
          $tipo = "puertos";
          $funcion =  "Eliminar";
          $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);

		 $delete = ModeloPuertos::delete("puertos", $id);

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