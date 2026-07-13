<?php

require_once "ControladorBase.php";
require_once "modelo/menu.modelo.php";
require_once "Log.php";

class Menu extends ControladorBase
{

  /*=============================================
	Mostrar un men
	=============================================*/
  public function show($id)
  { 

    // REGISTRAR LOG
    $token =  $this->validar_token();
    $antes = "N/A";
    $despues = " id " . $id["menu"];
    $tipo = "Menu";
    $funcion =  "Ver Registro";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $menu = ModeloMenu::show("menu", $id["menu"]);

    if (!empty($menu)) {

      $json = array(

        "status" => 200,
        "detalle" => $menu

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
	 DESPLEGAR MENU
	 =============================================*/

  public function index()
  {



    $token =    $this->validar_token();

    $antes = "Listar Registros INDEX";
    $despues = "N/A";
    $tipo = "Menu";
    $funcion = "Listar Todo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);


    $menu =  ModeloMenu::index("menu");

    $json = array(

      "status" => 200,
      "detalle" => $menu

    );


    echo json_encode($menu, true);

    return;
  }
  public function indexselect(){

    $token = $this->validar_token();
    $antes="Listar Registros INDEX";
    $despues="N/A";
    $tipo = "Bancos";
    $funcion = "Listar Todo";
    $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);


    $menu =  ModeloMenu::index("menu");

    $respuesta='  <option value="0">Seleccione</option>';



      foreach ($menu as $key => $value) {


        $respuesta = $respuesta . '<option value="'.$value->id.'"  >'.$value->nombre.'</option>';

      }



      echo  $respuesta;



    return;

  }
  /*=============================================
	CREAR MENU
	=============================================*/

  public function create($datos)
  {


    $datos = array(
      "nombre" => $_POST["nombre"],
      "padre" => $_POST["padre"],
      "icono" => $_POST["icono"],
      "titulo" => $_POST["titulo"],
      "usuario" => $_POST["usuario"]
    );

    /*=============================================
           Validar datos
          =============================================*/
    /*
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
         */

    /*=============================================
          Validar que el CODIGO Y NOMBRE NO ESTEN RETIDOS
         =============================================*/


    $menu = ModeloMenu::index("menu");

    foreach ($menu as $key => $value) {


      if ($value->nombre == $datos["nombre"]) {

        $json = array(

          "status" => 404,
          "detalle" => "El Nombre  ya existe en la base de datos"

        );

        echo json_encode($json, true);

        return;
      }
    }



    /*=============================================
                 Llevar datos al modelo
                 =============================================*/

    $datos = array(
      "nombre" => $datos["nombre"],
      "padre" => $datos["padre"],
      "usuario" => $datos["usuario"],
      "icono" => $datos["icono"],
      "titulo" => $datos["titulo"]
    );

    // REGISTRAR LOG
    $token = $this->validar_token();
    $antes = "N/A";
    $despues = json_encode($datos);
    $tipo = "Menu";
    $funcion =  "Nuevo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $create = ModeloMenu::create("menu", $datos);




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

  public  function update($params)
  {

    if (isset($_POST["id"])) {
      $id = $_POST["id"];
      $datos = $_POST;
    } else {
      $id = $params["menu"];
      parse_str(file_get_contents('php://input'), $datos);
    }

    /*=============================================
		Validar credenciales del cliente
		=============================================*/



    /*=============================================
					Validar datos
					=============================================*/
    /*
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

               */

    //   echo json_encode($id ."-". $datos["codigo"] ."-". $datos["nombre"], true);
    /*=============================================
							Llevar datos al modelo
							=============================================*/

    $fecha = date('Y-m-d H:i:s');


    $datos = array(
      "id" => $id,
      "nombre" => isset($datos["nombre"]) ? $datos["nombre"] : null,
      "padre" => isset($datos["padre"]) ? $datos["padre"] : null,
      "icono" => isset($datos["icono"]) ? $datos["icono"] : null,
      "titulo" => isset($datos["titulo"]) ? $datos["titulo"] : null,
      "orden" => isset($datos["orden"]) ? $datos["orden"] : null,
      "fecha" => $fecha
    );

    $menu = ModeloMenu::show("menu", $id);

    // REGISTRAR LOG
    $token =    $this->validar_token();    //$this->validar_token();
    $antes = json_encode($menu);
    $despues = json_encode($datos);
    $tipo = "Menu";
    $funcion =  "Actualizar";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $update = ModeloMenu::update("menu", $datos);

    /*=============================================
							Respuesta del modelo
							=============================================*/

    if ($update == "ok") {
      $json = array(
        "status" => 200,
        "detalle" => "Registro exitoso, ha sido actualizado"
      );
    } else {
      $json = array(
        "status" => 500,
        "detalle" => "Error al actualizar el menú."
      );
    }

    echo json_encode($json, true);
    return;
  }

  /*=============================================
	 ELIMINAR REGION
	 =============================================*/
  public function delete($params)
  {

    $id = $params["menu"];


    /*=============================================
		 l modelo
		=============================================*/


    // REGISTRAR LOG
    $token =      $this->validar_token();    //$this->validar_token();
    $antes = "N/A";
    $despues = "id " . $id;
    $tipo = "Menu";
    $funcion =  "Eliminar";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $delete = ModeloMenu::delete("menu", $id);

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
