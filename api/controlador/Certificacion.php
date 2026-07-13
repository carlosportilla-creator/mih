<?php
require_once "ControladorBase.php";

require_once "modelo/certificacion.modelo.php";
require_once "Log.php";

class Certificacion extends ControladorBase 
{

  public function index(){ 

    $token = $this->validar_token();
    $antes = "Listar Registros INDEX";
    $despues = "N/A";
    $tipo = "Certificacion";
    $funcion = "Listar Todo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);


    $certificacion =  ModeloCertificacion::index("certificacion");

    $json = array(

      "status" => 200,
      "detalle" => $certificacion

    );


    echo json_encode($certificacion, true);

    return;
  }

  public function index2()
  {

    $token = $this->validar_token();
    $antes = "Listar Registros INDEX";
    $despues = "N/A";
    $tipo = "Certificacion";
    $funcion = "Listar Todo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);


    $certificacion =  ModeloCertificacion::index2("solicitudesdepago");

    $json = array(

      "status" => 200,
      "detalle" => $certificacion

    );


    echo json_encode($certificacion, true);

    return;
  }

  public function indexdetalle($id)
  {

    $token = $this->validar_token();
    $antes = "Listar Registros INDEX";
    $despues = "N/A";
    $tipo = "Certificacion Detalle";
    $funcion = "Listar Todo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);


    $certificacion =  ModeloCertificacion::indexdetalle("certificacion", $id["certificaciondetalle"]);

    $json = array(

      "status" => 200,
      "detalle" => $certificacion

    );


    echo json_encode($certificacion, true);

    return;
  }
  public function showdetalle($id)
  {

    $token = $this->validar_token();
    $antes = "Listar Registros INDEX";
    $despues = "N/A";
    $tipo = "Certificacion Detalle";
    $funcion = "Listar Todo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);


    $certificacion =  ModeloCertificacion::showdetalle("certificacion", $id["certificaciondet"]);

    $json = array(

      "status" => 200,
      "detalle" => $certificacion

    );


    echo json_encode($json, true);

    return;
  }

  public function showdus($id)
  {
    $token = $this->validar_token();
    $antes = "Listar Registros INDEX";
    $despues = "N/A";
    $tipo = "Certificacion Detalle";
    $funcion = "Listar Todo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);


    $certificacion =  ModeloCertificacion::indexdetalle("certificacion", $id["certificaciondusselect"]);

    $respuesta = '  <option value="0">Seleccione</option>';



    foreach ($certificacion as $key => $value) {


      $respuesta = $respuesta . '<option value="' . $value->instructivo . '"  >' . $value->aduanadespacho . '-' . $value->aduanadv . '</option>';
    }



    echo  $respuesta;



    return;
  }

  public function showdetalledus($id)
  {

    $token = $this->validar_token();
    $antes = "Listar Registros INDEX";
    $despues = "N/A";
    $tipo = "Certificacion Detalle";
    $funcion = "Listar Todo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);


    $certificacion =  ModeloCertificacion::showdetalledus("certificacion", $id["certificaciondetallenueva"]);

    $json = array(

      "status" => 200,
      "detalle" => $certificacion

    );


    echo json_encode($json, true);

    return;
  }

  public function update($datos)
  {


    $datos = array(
      "tipo" => $_POST["tipo"],
      "fecha" => $_POST["fecha"],
      "serie" => $_POST["serie"],
      "id" => $_POST["id"],
      "tipocodigo" => $_POST["tipocodigo"],
      "emision" => $_POST["emision"],
      "item" => $_POST["item"],
      "notas" => $_POST["notas"],
      "usuario" => $_POST["usuario"],
      "seleccionado" => 1
    );

    $token = $this->validar_token();
    $antes = "N/A";
    $despues = json_encode($datos);
    $tipo = "certificacion";
    $funcion =  "Actualizar";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
    $create = ModeloCertificacion::update("dus_vistosbuenos", $datos);
    $json = array(
      "status" => 200,
      "detalle" => $create
    );
    echo json_encode($json, true);
    return;
  }

  public function create($datos)
  {


    $datos = array(
      "tipo" => $_POST["tipo"],
      "tipocodigo" => $_POST["tipocodigo"],
      "dus" => $_POST["dus"],
      "fecha" => $_POST["fecha"],
      "serie" => $_POST["serie"],
      "emision" => $_POST["emision"],
       "item" => $_POST["item"],
      "notas" => $_POST["notas"],
      "usuario" => $_POST["usuario"],
      "seleccionado" => 1
    );

    $token = $this->validar_token();
    $antes = "N/A";
    $despues = json_encode($datos);
    $tipo = "certificacion";
    $funcion =  "Nuevo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
    $create = ModeloCertificacion::create("dus_vistosbuenos", $datos);
    $json = array(
      "status" => 200,
      "detalle" => $create
    );
    echo json_encode($json, true);
    return;
  }
}
