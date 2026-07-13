<?php
require_once "ControladorBase.php";
require_once "modelo/usuarios.modelo.php";
require_once "modelo/paginasroles.modelo.php";
require_once "modelo/usuariospaginas.modelo.php";
require_once "Log.php";
class Usuarios extends ControladorBase{
        /*=============================================
	Mostrar un usuario
	=============================================*/
    public function show($id){

         // REGISTRAR LOG
         $token = $this->validar_token();
         $antes="N/A";
         $despues=" id " . $id["usuarios"];
         $tipo = "Usuarios";
         $funcion =  "Ver Registro";
         $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);

        $usuario = ModeloUsuarios::show("usuarios", $id["usuarios"]);

        if(!empty($usuario)){

            $json = array(

               "status"=>200,
                "detalle"=>$usuario

           );

           echo json_encode($json, true);
           return;

          }else{

                        $json = array(

                            "status"=>404,
                            "total_registros"=>0,
                            "detalles"=>"No hay ningún usuario registrado ". $id[id]

                        );

                        echo json_encode($json, true);

                        return;

         }





    }

     /*=============================================
	 DESPLEGAR USUARIOS
	 =============================================*/

     public function index(){

        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "Usuarios";
        $funcion = "Listar Todo";
        $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);

        $usuarios =  ModeloUsuarios::index("usuarios");

        $json = array(

            "status"=>200,
            "detalle"=>$usuarios

        );


        echo json_encode($usuarios, true);

        return;

    }

      /*=============================================
	CREAR USUARIO
	=============================================*/

    public function create($datos){



                $encriptar = crypt("123123", '$2a$07$asxx54ahjppf45sd87a5a4dDDGsystemdev$');
                $datos = array(
                    "nombre"=>$_POST["nombre"],
                    "correo"=>$_POST["usuario"],
                    "pass1"=>$encriptar,
                    "rol"=>$_POST["rol"],
                    "tipo"=>$_POST["tipo"] 
                );

                $create = ModeloUsuarios::create("usuarios", $datos);
                foreach ($create as $key => $value) {
                    $idUsuario = $value->id;
                }


                // obtener registros de paginas rol   rol,pagina, crear, leer, actualizar, borrar, estado

                $paginasrol = ModeloPaginasRoles::show("paginasrol", $_POST["rol"]);

                 // REGISTRAR LOG
                 $token = $this->validar_token();
                 $antes="N/A";
                 $despues=json_encode($paginasrol);
                 $tipo = "Usuarios";
                 $funcion =  "Nuevo";
                 $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);




                foreach ($paginasrol as $key => $value) {

                    $datos2 = array(
                        "usuario"=>$idUsuario,
                        "rol"=>$_POST["rol"],
                        "pagina"=>$value->pagina,
                        "crear"=>$value->crear,
                        "leer"=>$value->leer,
                        "actualizar"=>$value->actualizar,
                        "borrar"=>$value->borrar

                    );

                    $create2 = ModeloUsuariosPaginas::create("usuariospaginas", $datos2);


                }



                echo json_encode($create , true);



                /*=============================================
                Respuesta del modelo
                =============================================*/

                /*
                if($create == "ok"){

                    $json = array(
                         "status"=>200,
                         "detalle"=>"Registro exitoso, su ROL ha sido creada"

                    );

                    echo json_encode($create, true);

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
	 ELIMINAR USUARIO
	 =============================================*/
     public function delete($params){

        $id = $params["usuarios"];

		/*=============================================
		  modelo
		=============================================*/

           // REGISTRAR LOG
           $token = $this->validar_token();
           $antes="N/A";
           $despues="id " . $id;
           $tipo = "Usuarios";
           $funcion =  "Eliminar";
           $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);


		 $delete = ModeloUsuarios::delete("usuarios", $id);

		 /*=============================================
			Respuesta del modelo
		 =============================================*/

		 if($delete == "ok"){
           	$json = array(
			"status"=>200,
			"detalle"=>"Se ha borrado su Usuario con exito"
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
	Editar un USUARIO
	=============================================*/

	public function update($datos){

        $datos = array("id"=>$_POST["id"],
            "nombre"=>$_POST["nombre"],
            "correo"=>$_POST["usuario"],
            "rol"=>$_POST["rol"],
            "tipo"=>$_POST["tipo"] 
        );

		

                             $usuario = ModeloUsuarios::show("usuarios", $_POST["id"]);

                             // REGISTRAR LOG
                             $token = $this->validar_token();
                             $antes=json_encode($usuario);
                             $despues=json_encode($datos);
                             $tipo = "Usuarios";
                             $funcion =  "Actualizar";
                             $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);

							$update = ModeloUsuarios::update("usuarios", $datos);

							/*=============================================
							Respuesta del modelo
							=============================================*/

							if($update == "ok"){

						    	$json = array(
					        	 	"status"=>200,
						    		"detalle"=>"Registro exitoso, su Usuario ha sido actualizado"

						    	);

						    	echo json_encode($json, true);

						    	return;

					   	 	}


	}
    
    public function updatepass($datos){
      /*
        $datos = array("id"=>$_POST["id"],
            "pass"=>$_POST["pass"],
            "correo"=>$_POST["usuario"]
        );

                            $id = $_POST["id"];

                            $pass = $_POST["pass"];
                            $pass = trim($pass);
                            $encriptar = crypt($pass, '$2a$07$asxx54ahjppf45sd87a5a4dDDGsystemdev$');
							$datos = array( "id"=>$id,
											"pass"=>$encriptar);
                                // REGISTRAR LOG
                            $token = $this->validar_token();
                            $antes=" id " . $id ;
                            $despues="";
                            $tipo = "Usuarios";
                            $funcion =  "Actualizar PASS";
                            $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);

							$update = ModeloUsuarios::updatepass("usuarios", $datos);

							/*=============================================
							Respuesta del modelo
							=============================================*/
/*
							if($update == "ok"){

						    	$json = array(
					        	 	"status"=>200,
						    		"detalle"=>"Registro exitoso, Password Usuario ha sido actualizado"

						    	);

						    	echo json_encode($json, true);

						    	return;



*/



	}



    /*=============================================
	Editar pass USUARIO
	=============================================*/

	public function updatepass2($params){

       // $id = $params["usuariosp"];
      /*
        parse_str(file_get_contents('php://input'), $datos);



							

                            $pass = $datos["pass"];
                            $pass = trim($pass);
                            $encriptar = crypt($pass, '$2a$07$asxx54ahjppf45sd87a5a4dDDGsystemdev$');
							$datos = array( "id"=>$id,
											"pass"=>$encriptar);
                              
                            $token = $this->validar_token();
                            $antes=" id " . $id ;
                            $despues="";
                            $tipo = "Usuarios";
                            $funcion =  "Actualizar PASS";
                            $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);

							$update = ModeloUsuarios::updatepass("usuarios", $datos);

						

							if($update == "ok"){

						    	$json = array(
					        	 	"status"=>200,
						    		"detalle"=>"Registro exitoso, Password Usuario ha sido actualizado"

						    	);

						    	echo json_encode($json, true);

						    	return;

					   	 	}



     */


	}

    /*=============================================
	Mostrar un usuario AGENTE
	=============================================*/
    public function showagente($id){

           // REGISTRAR LOG
         $token = $this->validar_token();
         $antes="N/A";
         $despues=" id " . $id["usuariosagente"];
         $tipo = "Usuarios";
         $funcion =  "Ver Registro Agente";
         $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);

        $usuario = ModeloUsuarios::showagente("usuarioagente", $id["usuariosagente"]);

        if(!empty($usuario)){

            $json = array(

               "status"=>200,
               "detalle"=>$usuario

           );

           echo json_encode($json, true);
           return;

          }else{

            $usuarioCrear = ModeloUsuarios::createagente("usuarioagente", $id["usuariosagente"]);
            $usuario = ModeloUsuarios::showagente("usuarioagente", $id["usuariosagente"]);
            if(!empty($usuario)){

                $json = array(

                   "status"=>200,
                   "detalle"=>$usuario

                );
               echo json_encode($json, true);
               return;

                }
         }





    }
    /*=============================================
	 Editar USUARIO AGENTE
	=============================================*/

	public function updateagente($params){

        $id = $params["usuarioagente"];
        parse_str(file_get_contents('php://input'), $datos);

        $datos = array( "id"=>$id,
		                "codigo"=>$datos["codigo"],
                        "rut"=>$datos["rut"],
                        "razon"=>$datos["razon"],
                        "direccion"=>$datos["direccion"],
                        "representante"=>$datos["representante"],
                        "region"=>$datos["region"],
                        "provincia"=>$datos["provincia"],
                        "comuna"=>$datos["comuna"],
                        "fono1"=>$datos["fono1"],
                        "fono2"=>$datos["fono2"],
                        "fax"=>$datos["fax"],
                        "correo"=>$datos["correo"],
                        "carnet"=>$datos["carnet"],
                        "despacho"=>$datos["despacho"]
                        );

         $agente = ModeloUsuarios::showagente("usuarioagente", $id);


          $token = $this->validar_token();
          $antes=json_encode($agente);
          $despues=json_encode($datos);
          $tipo = "Usuarios";
          $funcion =  "Actualizar agente";
          $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);

        $update = ModeloUsuarios::updateagente("usuarioagente", $datos);

							/*=============================================
							Respuesta del modelo
							=============================================*/

							if($update == "ok"){

						    	$json = array(
					        	 	"status"=>200,
						    		"detalle"=>"Registro exitoso, Password Usuario ha sido actualizado"

						    	);

						    	echo json_encode($json, true);

						    	return;

					   	 	}



    }

     /*=============================================
	Mostrar un usuario EMPLEADO
	=============================================*/
    public function showempleado($id){

        $usuario = ModeloUsuarios::showempleado("usuariosempleados", $id["usuariosemplea"]);

        if(!empty($usuario)){

            $json = array(

               "status"=>200,
               "detalle"=>$usuario

           );

           echo json_encode($json, true);
           return;

          }else{

            $usuarioCrear = ModeloUsuarios::createempleado("usuariosempleados", $id["usuariosemplea"]);
            $usuario = ModeloUsuarios::showempleado("usuariosempleados", $id["usuariosemplea"]);
            if(!empty($usuario)){

                $json = array(

                   "status"=>200,
                   "detalle"=>$usuario

                );
               echo json_encode($json, true);
               return;

                }
         }





    }


     /*=============================================
	 Editar USUARIO EMPLEADO
	=============================================*/

	public function updateempleado($params){

        $id = $params["usuarioemplea"];


        parse_str(file_get_contents('php://input'), $datos);

        $datos = array( "id"=>$id,
		                "rut"=>$datos["rut"],
                        "fechaIng"=>$datos["fechaIng"],
                        "fechaNac"=>$datos["fechaNac"],
                        "apePat"=>$datos["apePat"],
                        "apeMat"=>$datos["apeMat"],
                        "nombres"=>$datos["nombres"],
                        "direccion"=>$datos["direccion"],
                        "region"=>$datos["region"],
                        "provincia"=>$datos["provincia"],
                        "comuna"=>$datos["comuna"],
                        "fono1"=>$datos["fono1"],
                        "fono2"=>$datos["fono2"],
                        "area"=>$datos["area"],
                        "cargo"=>$datos["cargo"],
                        "correo"=>$datos["correo"],
                        "seccion"=>$datos["seccion"]
                        );






        $update = ModeloUsuarios::updateempleado("usuariosempleados", $datos);

							/*=============================================
							Respuesta del modelo
							=============================================*/

							if($update == "ok"){

						    	$json = array(
					        	 	"status"=>200,
						    		"detalle"=>"Registro exitoso, Password Usuario ha sido actualizado"

						    	);

						    	echo json_encode($json, true);

						    	return;

					   	 	}



    }

      /*=============================================
	 Editar USUARIO CLIENTE
	=============================================*/

	public function updatecliente($params){

        $id = $params["usuarioclient"];



        parse_str(file_get_contents('php://input'), $datos);


        $datos = array( "id"=>$id,
		                "rut"=>$datos["rut"],
                        "rutInter"=>$datos["rutInter"],
                        "comercial"=>$datos["comercial"],
                        "razon"=>$datos["razon"],
                        "nombres"=>$datos["nombres"],
                        "idCli"=>$datos["idCli"],
                        "brokerc"=>$datos["brokerc"]
                        );






        $update = ModeloUsuarios::updatecliente("usuariosclientes", $datos);

							/*=============================================
							Respuesta del modelo
							=============================================*/

							if($update == "ok"){

						    	$json = array(
					        	 	"status"=>200,
						    		"detalle"=>"Registro exitoso,  Usuario ha sido actualizado"

						    	);

						    	echo json_encode($json, true);

						    	return;

					   	 	}



    }



     /*=============================================
	Mostrar un usuario consignatario
	=============================================*/
    public function showconsiganatario($id){

        $usuario = ModeloUsuarios::showconsignatario("usuariosconsignatario", $id["usuariosconsig"]);

        if(!empty($usuario)){

            $json = array(

               "status"=>200,
               "detalle"=>$usuario

           );

           echo json_encode($json, true);
           return;

          }else{

            $usuarioCrear = ModeloUsuarios::createconsignatario("usuariosconsignatario", $id["usuariosconsig"]);
            $usuario = ModeloUsuarios::showconsignatario("usuariosconsignatario", $id["usuariosconsig"]);
            if(!empty($usuario)){

                $json = array(

                   "status"=>200,
                   "detalle"=>$usuario

                );
               echo json_encode($json, true);
               return;

                }
         }





    }



        /*=============================================
	 Editar USUARIO CONSIGNATARIO
	=============================================*/

	public function updateconsignatario($params){

        $id = $params["usuarioconsig"];



        parse_str(file_get_contents('php://input'), $datos);


        $datos = array( "id"=>$id,
		                "nombre"=>$datos["nombre"],
                        "pais"=>$datos["pais"],
                        "direccion"=>$datos["direccion"]
                        );






        $update = ModeloUsuarios::updateconsignatario("usuariosconsignatario", $datos);

							/*=============================================
							Respuesta del modelo
							=============================================*/

							if($update == "ok"){

						    	$json = array(
					        	 	"status"=>200,
						    		"detalle"=>"Registro exitoso,  Usuario ha sido actualizado"

						    	);

						    	echo json_encode($json, true);

						    	return;

					   	 	}



    }


   /*=============================================
	Mostrar un usuario CLIENTE
	=============================================*/
    public function showcliente($id){

        $usuario = ModeloUsuarios::showcliente("usuariosclientes", $id["usuariosclient"]);

        if(!empty($usuario)){

            $json = array(

               "status"=>200,
               "detalle"=>$usuario

           );

           echo json_encode($json, true);
           return;

          }else{

            $usuarioCrear = ModeloUsuarios::createcliente("usuariosclientes", $id["usuariosclient"]);
            $usuario = ModeloUsuarios::showcliente("usuariosclientes", $id["usuariosclient"]);
            if(!empty($usuario)){

                $json = array(

                   "status"=>200,
                   "detalle"=>$usuario

                );
               echo json_encode($json, true);
               return;

                }
         }





    }



         /*=============================================
	ENVIAR NUEVO PASS
	=============================================*/

    public function createnp(){

        $numero_aleatorio = rand(1,99999);

        $encriptar = crypt($numero_aleatorio, '$2a$07$asxx54ahjppf45sd87a5a4dDDGsystemdev$');

        $usuarioCrearNP = ModeloUsuarios::createnp("usuarios", $_POST["correo"],$encriptar);

        // El mensaje
        $mensaje = "Su nuevo Pass es ".$numero_aleatorio ;

        // Enviarlo
        mail($_POST["correo"], 'Nuevo Password', $mensaje);

        $json = array(

           "status"=>404,
           "detalle"=> $usuarioCrearNP ,
        );

       echo json_encode($json, true);

       return;

   }


   public function validarurl($datos){

    $porciones = explode("-", $_POST["url"]);
    $cantidad = count($porciones);


    $url="";
    if($cantidad == "1"){$url=$porciones[0];}
    if($cantidad == "2"){$url2=$porciones[1];}
    if($cantidad == "3"){$url=$porciones[0] ."-".$porciones[1];}
    $url=$porciones[0];
    $url2=$porciones[1];

    if($porciones[0]=="instructivo" && $porciones[1] != "update" ){
      $cantidad = "1";
      $url=$porciones[0];
      $url2="";
    }
    if($url==""){$url="error"; }



    $usuario = ModeloUsuarios::validarurl("usuarios", $url, $_POST["usuario"] );

    $acceso = $usuario[0][0];
    $contadorceros=0;
    $urlacceso="error";
    if($acceso=="1"){

      $urlacceso="error";


      if ($url2 == "create" ){ if ($usuario[0][1]=="1"){ $urlacceso=$porciones[0] ."-".$porciones[1];} else {$urlacceso="error"; }  }
      if ($url2 == "read" )  { if ($usuario[0][2]=="1"){ $urlacceso=$porciones[0] ."-".$porciones[1];} else {$urlacceso="error"; }  }
      if ($url2 == "update" ){ if ($usuario[0][3]=="1"){ $urlacceso=$porciones[0] ."-".$porciones[1];} else {$urlacceso="error";}   }
      if ($url2 == "delete" ){ if ($usuario[0][4]=="1"){ $urlacceso=$porciones[0] ."-".$porciones[1];} else {$urlacceso="error";}   }
      //validar solo control embarque
      if ($url2 == "detalle" ){ if ($usuario[0][1]=="1"){ $urlacceso=$porciones[0] ."-".$porciones[1];} else {$urlacceso="error"; }  }
      if ($url2 == "detalleupdate" ){ if ($usuario[0][1]=="1"){ $urlacceso=$porciones[0] ."-".$porciones[1];} else {$urlacceso="error"; }  }
      if ($url2 == "detallenew" ){ if ($usuario[0][1]=="1"){ $urlacceso=$porciones[0] ."-".$porciones[1];} else {$urlacceso="error"; }  }
      if ($url2 == "encabezado" ){ if ($usuario[0][1]=="1"){ $urlacceso=$porciones[0] ."-".$porciones[1];} else {$urlacceso="error"; }  }
      if ($url2 == "encabezadoupdate" ){ if ($usuario[0][1]=="1"){ $urlacceso=$porciones[0] ."-".$porciones[1];} else {$urlacceso="error"; }  }
      if ($url2 == "encabezadover" ){ if ($usuario[0][1]=="1"){ $urlacceso=$porciones[0] ."-".$porciones[1];} else {$urlacceso="error"; }  }
      if ($url2 == "guias" ){ if ($usuario[0][1]=="1"){ $urlacceso=$porciones[0] ."-".$porciones[1];} else {$urlacceso="error"; }  }
      if ($url2 == "guiassindus" ){ if ($usuario[0][1]=="1"){ $urlacceso=$porciones[0] ."-".$porciones[1];} else {$urlacceso="error"; }  }
      if ($url2 == "carga" ){ if ($usuario[0][1]=="1"){ $urlacceso=$porciones[0] ."-".$porciones[1];} else {$urlacceso="error"; }  }
      if ($url2 == "honorarios" ){ if ($usuario[0][1]=="1"){ $urlacceso=$porciones[0] ."-".$porciones[1];} else {$urlacceso="error"; }  }
      if ($url2 == "honorariosdetalle" ){ if ($usuario[0][1]=="1"){ $urlacceso=$porciones[0] ."-".$porciones[1];} else {$urlacceso="error"; }  }
      if ($url2 == "servicios" ){ if ($usuario[0][1]=="1"){ $urlacceso=$porciones[0] ."-".$porciones[1];} else {$urlacceso="error"; }  }

      if ($url == "instructivoembarque" ){
         if ($url2 == "create" ){
             if ($usuario[0][1]=="1"){ $urlacceso=$porciones[0]."-".$porciones[1];} else {$urlacceso="error"; }
         } else if (($url2 == "update" )){
          $urlacceso=$porciones[0]."-".$porciones[1];
         } else {
          if ($usuario[0][1]=="1"){ $urlacceso=$porciones[0];} else {$urlacceso="error"; }
         }


      }

      if ($url2 == "" ){
        if ($usuario[0][1]=="1" ||  $usuario[0][2]=="1" ||  $usuario[0][3]=="1"||  $usuario[0][4]=="1" ){
            $urlacceso=$porciones[0];}
        else {$urlacceso="error";}
     }

    }else{
        $urlacceso="error";
    }

    if(!empty($usuario)){

        $json = array(

           "status"=>200,
           "detalle"=>$urlacceso

       );

       echo json_encode($json, true);
       return;

      }else{
            $json = array(

                        "status"=>200,
                        "detalle"=>$urlacceso

                    );

                    echo json_encode($json, true);

                    return;

     }


}




}
