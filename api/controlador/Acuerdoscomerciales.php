<?php
// DEPRECATED: Reemplazado por Arquitectura V2
require_once "ControladorBase.php";
require_once "modelo/acuerdoscomerciales.modelo.php";
require_once "Log.php";

class Acuerdoscomerciales extends ControladorBase
{

  /*=============================================
    /*======== DELETE  acuerdoscomerciales   ===============
    =============================================*/
  public function delete($params)
  {

    $id = $params["acuerdoscomerciales"];
    $token = $this->validar_token();
    $antes = "N/A";
    $despues = "id " . $id;
    $tipo = "acuerdoscomerciales";
    $funcion =  "Eliminar";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
    $delete = ModeloAcuerdoscomerciales::delete("acuerdoscomerciales", $id);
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

  /*=============================================
    /*======== CREATE  acuerdoscomerciales   ===============
    =============================================*/
  public function create($datos)
  {


    $datos = array(
      "tipoacuerdo" => $_POST["tipoacuerdo"],
      "pais" => $_POST["pais"],
      "sigla" => $_POST["sigla"],
      "nombre" => $_POST["nombre"],
      "codigo" => $_POST["codigo"],
      "usuario" => $_POST["usuario"]
    );

    $token = $this->validar_token();
    $antes = "N/A";
    $despues = json_encode($datos);
    $tipo = "acuerdoscomerciales";
    $funcion =  "Nuevo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
    $create = ModeloAcuerdoscomerciales::create("acuerdoscomerciales", $datos);
    $json = array(
      "status" => 200,
      "detalle" => $create
    );
    echo json_encode($json, true);
    return;
  }

  /*=============================================
    /*======== ACTUALIZAR  acuerdoscomerciales   ===============
    =============================================*/
  public function update($datos)
  {


    $datos = array(
      "tipoacuerdo" => $_POST["tipoacuerdo"],
      "pais" => $_POST["pais"],
      "sigla" => $_POST["sigla"],
      "nombre" => $_POST["nombre"],
      "codigo" => $_POST["codigo"],
      "estado" => $_POST["estado"],
      "id" => $_POST["id"],
      "usuario" => $_POST["usuario"]
    );

    $token = $this->validar_token();
    $antes = "N/A";
    $despues = json_encode($datos);
    $tipo = "acuerdoscomerciales";
    $funcion =  "Actualizar";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
    $create = ModeloAcuerdoscomerciales::update("acuerdoscomerciales", $datos);
    $json = array(
      "status" => 200,
      "detalle" => $create
    );
    echo json_encode($json, true);
    return;
  }

  /*=============================================
    /*======== SOLO UN  acuerdoscomerciales   ===============
    =============================================*/
  public function show($id)
  {

    $token = $this->validar_token();
    $antes = "N/A";
    $despues = " id " . $id["acuerdoscomerciales"];
    $tipo = "acuerdoscomerciales";
    $funcion =  "Ver Registro";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
    $acuerdoscomerciales = ModeloAcuerdoscomerciales::show("acuerdoscomerciales", $id["acuerdoscomerciales"]);
    if (!empty($acuerdoscomerciales)) {
      $json = array(
        "status" => 200,
        "detalle" => $acuerdoscomerciales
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

  public function showpais($id)
  {

    $token = $this->validar_token();
    $antes = "N/A";
    $despues = " id " . $id["acuerdoscomerciales"];
    $tipo = "acuerdoscomerciales";
    $funcion =  "Ver Registro";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
    $acuerdoscomerciales = ModeloAcuerdoscomerciales::showpais("acuerdoscomerciales", $id["acuerdoscomercialespais"]);
    if (!empty($acuerdoscomerciales)) {
      $json = array(
        "status" => 200,
        "detalle" => $acuerdoscomerciales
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
    /*======== DESPLEGAR  acuerdoscomerciales   ===============
    =============================================*/
  public function index()
  {

    $token = $this->validar_token();
    $antes = "Listar Registros INDEX";
    $despues = "N/A";
    $tipo = "acuerdoscomerciales";
    $funcion =  "Listar Todo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    // Captura de filtros dinámicos
    $filtros = [];
    if (isset($_REQUEST['estado'])) {
      $filtros['estado'] = $_REQUEST['estado'];
    }

    $acuerdoscomerciales = ModeloAcuerdoscomerciales::index("acuerdoscomerciales", $filtros);

    if (!empty($acuerdoscomerciales)) {
      $json = array(
        "status" => 200,
        "detalle" => $acuerdoscomerciales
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

  public function indextiposelect()
  {

    $token = $this->validar_token();
    $antes = "Listar Registros INDEX";
    $despues = "N/A";
    $tipo = "Tipo Acuerdos Comerciales";
    $funcion = "Listar Todo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $resp =   ModeloAcuerdoscomerciales::index("tipoacuerdocomercial");
    $respuesta = '  <option value="0">Seleccione</option>';

    foreach ($resp as $key => $value) {
      $respuesta = $respuesta . '<option value="' . $value->id . '"  >' . $value->nombre . '</option>';
    }
    echo  $respuesta;

    return;
  }
}
