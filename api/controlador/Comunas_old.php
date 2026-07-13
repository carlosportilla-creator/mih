<?php
require_once "ControladorBase.php";
require_once "modelo/comunas.modelo.php";
require_once "Log.php";

class Comunas extends ControladorBase{


   /*=============================================
	 DESPLEGAR COMUNAS
	 =============================================*/

     public function index(){

        //$this->validar_token_rol(99);

        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "Comunas";
        $funcion = "Listar Todo";
        $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);
        $comunas =  ModeloComunas::index("comunas");

        $json = array(

            "status"=>200,
            "detalle"=>$comunas

        );


        echo json_encode($comunas, true);

        return;

    }

    /*=============================================
	CREAR COMUNA
	=============================================*/

    public function create($datos){


        $datos = array(
            "codigo"=>$_POST["codigo"],
            "region"=>$_POST["region"],
            "provincia"=>$_POST["provincia"],
            "comuna"=>$_POST["comuna"],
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

                 $datos = array( "codigo"=>$datos["codigo"],
                                 "region"=>$datos["region"],
                                 "provincia"=>$datos["provincia"],
                                 "comuna"=>$datos["comuna"],
                                 "usuario"=>$datos["usuario"]
                                 );
                  // REGISTRAR LOG
                  $token = $this->validar_token();
                  $antes="N/A";
                  $despues=json_encode($datos);
                  $tipo = "Comunas";
                  $funcion =  "Nuevo";
                  $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);

                 $create = ModeloComunas::create("comunas", $datos);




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
	Mostrar una sola comuna
	=============================================*/
    public function show($id){

         // REGISTRAR LOG
         $token = $this->validar_token();
         $antes="N/A";
         $despues=" id " . $id["comunas"];
         $tipo = "Comunas";
         $funcion =  "Ver Registro";
         $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);

        $comunas = ModeloComunas::show("comunas", $id["comunas"]);

        if(!empty($comunas)){

            $json = array(

               "status"=>200,
               "detalle"=>$comunas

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

    public function indexselect($id){


      $token = $this->validar_token();
      $antes="N/A";
      $despues=" id " . $id["comunasselect"];
      $tipo = "Comunas";
      $funcion =  "Ver Registro";
      $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);

     $comunas = ModeloComunas::showselect("comunas", $id["comunasselect"]);

     $respuesta='  <option value="0">Seleccione</option>';



     foreach ($comunas as $key => $value) {


       $respuesta = $respuesta . '<option value="'.$value->id.'"  >'.$value->nombre.'</option>';

     }



     echo  $respuesta;



   return;





 }

    /*=============================================
	Editar provincia
	=============================================*/

	public function update($params){

        $id = $params["comunas"];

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
											"codigo"=>$datos["codigo"],
                                            "region"=>$datos["region"],
											"provincia"=>$datos["provincia"],
                                            "comuna"=>$datos["comuna"]);

                             $comuna = ModeloComunas::show("comunas", $id);

                             // REGISTRAR LOG
                             $token = $this->validar_token();
                             $antes=json_encode($comuna);
                             $despues=json_encode($datos);
                             $tipo = "Comunas";
                             $funcion =  "Actualizar";
                             $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);

                             $update = ModeloComunas::update("comunas", $datos);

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
	 ELIMINAR COMUNAS
	 =============================================*/
     public function delete($params){

        $id = $params["comunas"];


		/*=============================================
		 l modelo
		=============================================*/
        // REGISTRAR LOG
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "Comunas";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);

		 $delete = ModeloComunas::delete("comunas", $id);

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
