<?php
require_once "ControladorBase.php";
require_once "modelo/consignatarios.modelo.php";
require_once "Log.php";

class Consignatarios extends ControladorBase
{

  /**
   * Elimina un consignatario
   * @param array $params
   * @return void
   */
  public function delete($params)
  {
    $id = $params["consignatarios"];
    $token = $this->validar_token();
    $antes = "N/A";
    $despues = "id " . $id;
    $tipo = "consignatarios";
    $funcion =  "Eliminar";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
    $delete = ModeloConsignatarios::delete("consignatarios", $id);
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

  /**
   * Crea un consignatario
   * @param array $datos
   * @return void
   */
  public function create($datos)
  {

    $datos = array(
      "nombre" => $_POST["nombre"],
      "direccion" => $_POST["direccion"],
      "pais" => $_POST["pais"],
      "usuario" => $_POST["usuario"]
    );

    // Validar solo campos de texto (no números)
    $camposTexto = ["nombre", "direccion"];
    foreach ($camposTexto as $campo) {
      if (isset($datos[$campo]) && !preg_match('/^[(\)\=\&\$\;\-\_\*\"\<\>\?\¿\!\¡\:\,\.\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ°#@ ]+$/', $datos[$campo])) {
        $json = array(
          "status" => 404,
          "detalle" => "Error en el campo " . $campo
        );
        echo json_encode($json, true);
        return;
      }
    }
    $token = $this->validar_token();
    $antes = "N/A";
    $despues = json_encode($datos);
    $tipo = "consignatarios";
    $funcion =  "Nuevo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
    $create = ModeloConsignatarios::create("consignatarios", $datos);

    if ($create !== null) {
      $json = array(
        "status" => 200,
        "detalle" => $create
      );
      echo json_encode($json, true);
      return;
    } else {
      $json = array(
        "status" => 500,
        "detalle" => "Error al crear el consignatario"
      );
      echo json_encode($json, true);
      return;
    }
  }

  /**
   * Actualiza un consignatario
   * @param array $datos
   * @return void
   */
  public function update($datos)
  {
    $datos = array(
      "direccion" => $_POST["direccion"],
      "nombre" => $_POST["nombre"],
      "pais" => $_POST["pais"],
      "id" => $_POST["id"],
      "estado" => $_POST["estado"]
    );

    $id = $_POST["id"];

    // Validar solo campos de texto (no números)
    $camposTexto = ["nombre", "direccion"];
    foreach ($camposTexto as $campo) {
      if (isset($datos[$campo]) && !preg_match('/^[(\)\=\&\$\;\-\_\*\"\<\>\?\¿\!\¡\:\,\.\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ°#@\/\\ ]+$/', $datos[$campo])) {
        $json = array(
          "status" => 404,
          "detalle" => "Error en el campo " . $campo
        );
        echo json_encode($json, true);
        return;
      }
    }

    $consignatarios = ModeloConsignatarios::show("consignatarios", $id);
    // REGISTRAR LOG
    $token = $this->validar_token();
    $antes = json_encode($consignatarios);
    $despues = json_encode($datos);
    $tipo = "consignatarios";
    $funcion =  "Actualizar";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
    $update = ModeloConsignatarios::update("consignatarios", $datos);

    if ($update == "ok") {
      $json = array(
        "status" => 200,
        "detalle" => "Registro exitoso, ha sido actualizado"
      );
      echo json_encode($json, true);
      return;
    } else {
      $json = array(
        "status" => 500,
        "detalle" => "Error al actualizar el registro"
      );
      echo json_encode($json, true);
      return;
    }
  }

  /**
   * Muestra un consignatario
   * @param int $id
   * @return void
   */
  public function show($id)
  {

    $token = $this->validar_token();
    $antes = "N/A";
    $despues = " id " . $id["consignatarios"];
    $tipo = "consignatarios";
    $funcion =  "Ver Registro";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
    $consignatarios = ModeloConsignatarios::show("consignatarios", $id["consignatarios"]);
    if (!empty($consignatarios)) {
      $json = array(
        "status" => 200,
        "detalle" => $consignatarios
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

  /**
   * Lista consignatarios
   * @return void
   */
  public function index()
  {
    $token = $this->validar_token();
    $antes = "Listar Registros INDEX";
    $despues = "N/A";
    $tipo = "consignatarios";
    $funcion =  "Listar Todo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
    $consignatarios = ModeloConsignatarios::index("consignatarios");
    if (!empty($consignatarios)) {
      $json = array(
        "status" => 200,
        "detalle" => $consignatarios
      );
      echo json_encode($consignatarios, true);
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
}
