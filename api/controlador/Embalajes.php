<?php

require_once "ControladorBase.php";
require_once "modelo/embalajes.modelo.php";
require_once "Log.php";

class Embalajes extends ControladorBase
{

  /*=============================================
	Mostrar
	=============================================*/
  public function show($id)
  {



    // REGISTRAR LOG
    $token = $this->validar_token();
    $antes = "N/A";
    $despues = " id " . $id["embalajes"];
    $tipo = "Embalajes";
    $funcion =  "Ver Registro";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $area = ModeloEmbalajes::show("embalajes", $id["embalajes"]);

    if (!empty($area)) {

      $json = array(

        "status" => 200,
        "detalle" => $area

      );

      echo json_encode($json, true);
      return;
    } else {

      $json = array(

        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No hay ningún  registrado"

      );

      echo json_encode($json, true);

      return;
    }
  }


  /*=============================================
	 DESPLEGAR
	 =============================================*/

  public function index()
  {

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
    $antes = "Listar Registros INDEX";
    $despues = "N/A";
    $tipo = "Embalajes";
    $funcion = "Listar Todo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);


    $embalajes =  ModeloEmbalajes::index("embalajes");

    $json = array(

      "status" => 200,
      "detalle" => $embalajes

    );


    echo json_encode($embalajes, true);

    return;
  }

  /*=============================================
	CREAR
	=============================================*/

  public function create($datos)
  {


    $datos = array(
      "codigo" => $_POST["codigo"],
      "nombre" => $_POST["nombre"],
      "usuario" => $_POST["usuario"]
    );

    /*=============================================
           Validar datos
          =============================================*/

    foreach ($datos as $key => $valueDatos) {
      if (isset($valueDatos) && !preg_match('/^[(\\)\\=\\&\\$\\;\\-\\_\\*\\"\\<\\>\\?\\¿\\!\\¡\\:\\,\\.\\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $valueDatos)) {

        $json = array(

          "status" => 404,
          "detalle" => "Error en el campo " . $key

        );

        echo json_encode($json, true);

        return;
      }
    }

    /*=============================================
          Validar que el CODIGO Y NOMBRE NO ESTEN RETIDOS
         =============================================*/




    $naves = ModeloEmbalajes::index("embalajes");

    foreach ($naves as $key => $value) {

      if ($value->codigo == $datos["codigo"]) {

        $json = array(

          "status" => 404,
          "detalle" => "El Codigo ya existe en la base de datos"

        );

        echo json_encode($json, true);

        return;
      }

      if ($value->nombre == $datos["nombre"]) {

        $json = array(

          "status" => 404,
          "detalle" => "El Nombre ya existe en la base de datos"

        );

        echo json_encode($json, true);

        return;
      }
    }






    /*=============================================
                 Llevar datos al modelo
                 =============================================*/
    $fecha = date('Y-m-d H:i:s');
    $datos = array(
      "codigo" => $datos["codigo"],
      "nombre" => $datos["nombre"],
      "fecha" => $fecha,
      "usuario" => $datos["usuario"]
    );

    // REGISTRAR LOG
    $token = $this->validar_token();
    $antes = "N/A";
    $despues = json_encode($datos);
    $tipo = "Embalajes";
    $funcion =  "Nuevo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $create = ModeloEmbalajes::create("embalajes", $datos);




    /*=============================================
                 Respuesta del modelo
                 =============================================*/

    $json = array(
      "status" => 200,
      "detalle" => $create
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

  public function update($params)
  {

    $id = $params["embalajes"];

    parse_str(file_get_contents('php://input'), $datos);

    /*=============================================
		Validar credenciales del cliente
		=============================================*/



    /*=============================================
					Validar datos
					=============================================*/

    foreach ($datos as $key => $valueDatos) {

      if (isset($valueDatos) && !preg_match('/^[(\\)\\=\\&\\$\\;\\-\\_\\*\\"\\<\\>\\?\\¿\\!\\¡\\:\\,\\.\\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $valueDatos)) {

        $json = array(

          "status" => 404,
          "detalle" => "Error en el campo " . $key

        );

        echo json_encode($json, true);

        return;
      }
    }



    //   echo json_encode($id ."-". $datos["codigo"] ."-". $datos["nombre"], true);
    /*=============================================
							Llevar datos al modelo
							=============================================*/
    $fecha = date('Y-m-d H:i:s');
    $datos = array(
      "id" => $id,
      "codigo" => $datos["codigo"],
      "fecha" => $fecha,
      "nombre" => $datos["nombre"]
    );

    $area = ModeloEmbalajes::show("embalajes", $id);

    // REGISTRAR LOG
    $token = $this->validar_token();
    $antes = json_encode($area);
    $despues = json_encode($datos);
    $tipo = "Embalajes";
    $funcion =  "Actualizar";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);




    $update = ModeloEmbalajes::update("embalajes", $datos);

    /*=============================================
							Respuesta del modelo
							=============================================*/

    if ($update == "ok") {

      $json = array(
        "status" => 200,
        "detalle" => "Registro exitoso, ha sido actualizado"

      );

      echo json_encode($json, true);

      return;
    }
  }

  /*=============================================
	 ELIMINAR
	 =============================================*/
  public function delete($params)
  {

    $id = $params["embalajes"];


    /*=============================================
		 l modelo
		=============================================*/

    // REGISTRAR LOG
    $token = $this->validar_token();
    $antes = "N/A";
    $despues = "id " . $id;
    $tipo = "Embalajes";
    $funcion =  "Eliminar";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);


    $delete = ModeloEmbalajes::delete("embalajes", $id);

    /*=============================================
			Respuesta del modelo
		 =============================================*/

    if ($delete == "ok") {
      $json = array(
        "status" => 200,
        "detalle" => "Se ha borrado con exito"
      );

      echo json_encode($json, true);

      return;
    } else {

      $json = array(

        "status" => 404,
        "detalle" => "No está autorizado para borrar "

      );

      echo json_encode($json, true);

      return;
    }
  }
}
