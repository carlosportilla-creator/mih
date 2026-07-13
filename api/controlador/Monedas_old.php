<?php

require_once "ControladorBase.php";
require_once "modelo/monedas.modelo.php";
require_once "Log.php";

class Monedas extends ControladorBase
{

  /*=============================================
	Mostrar una
	=============================================*/
  public function show($id)
  {



    // REGISTRAR LOG
    $token = $this->validar_token();
    $antes = "N/A";
    $despues = " id " . $id["monedas"];
    $tipo = "monedas";
    $funcion =  "Ver Registro";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $monedas = ModeloMonedas::show("monedas", $id["monedas"]);

    if (!empty($monedas)) {

      $json = array(

        "status" => 200,
        "detalle" => $monedas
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
	 DESPLEGAR monedas
	 =============================================*/

  public function index()
  {

    //$this->validar_token_rol(99);

    $token = $this->validar_token();
    $antes = "Listar Registros INDEX";
    $despues = "N/A";
    $tipo = "monedas";
    $funcion = "Listar Todo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $clausulasv =  ModeloMonedas::index("monedas");

    $json = array(

      "status" => 200,
      "detalle" => $$clausulasv

    );


    echo json_encode($clausulasv, true);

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


    $naves = ModeloMonedas::index("monedas");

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

    $datos = array(
      "codigo" => $datos["codigo"],
      "nombre" => $datos["nombre"],
      "usuario" => $datos["usuario"]
    );

    // REGISTRAR LOG
    $token = $this->validar_token();
    $antes = "N/A";
    $despues = json_encode($datos);
    $tipo = "monedas";
    $funcion =  "Nuevo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);



    $create = ModeloMonedas::create("monedas", $datos);


    // $aux = $create->id;

    /*=============================================
                 Respuesta del modelo
                 =============================================*/

    //   if(is_numeric($create['id'])){

    $json = array(
      "status" => 200,
      "detalle" => $create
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
	Editar un monedas
	=============================================*/

  public function update($params)
  {

    $id = $params["monedas"];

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

    $cargo = ModeloMonedas::show("monedas", $id);

    // REGISTRAR LOG
    $token = $this->validar_token();
    $antes = json_encode($cargo);
    $despues = json_encode($datos);
    $tipo = "monedas";
    $funcion =  "Actualizar";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $update = ModeloMonedas::update("monedas", $datos);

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
	 ELIMINAR monedas
	 =============================================*/
  public function delete($params)
  {

    $id = $params["monedas"];


    /*=============================================
		 l modelo
		=============================================*/

    // REGISTRAR LOG
    $token = $this->validar_token();
    $antes = "N/A";
    $despues = "id " . $id;
    $tipo = "monedas";
    $funcion =  "Eliminar";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $delete = ModeloMonedas::delete("monedas", $id);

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
