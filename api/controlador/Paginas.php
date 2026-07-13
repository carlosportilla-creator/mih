<?php

require_once "ControladorBase.php";
require_once "modelo/paginas.modelo.php";
require_once "modelo/roles.modelo.php";
require_once "modelo/paginasroles.modelo.php";
require_once "Log.php";

/**
 * Controlador de Páginas
 *
 * Gestiona las operaciones CRUD para páginas del sistema.
 *
 * @package Controladores
 * @author MIHSystem
 * @version 1.0
 * @since 2024
 */
class Paginas extends ControladorBase
{
  /**
   * Muestra una página específica
   *
   * @param array $id Array con el ID de la página en $id["paginas"]
   * @return void Retorna JSON con datos de la página o error 404
   */
  public function show($id)
  {
    $token = $this->validar_token();
    $antes = "N/A";
    $despues = " id " . $id["paginas"];
    $tipo = "Paginas";
    $funcion = "Ver Registro";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $pagina = ModeloPaginas::show("paginas", $id["paginas"]);

    if (!empty($pagina)) {
      $json = array(
        "status" => 200,
        "detalle" => $pagina
      );
      echo json_encode($json, true);
      return;
    } else {
      $json = array(
        "status" => 404,
        "total_registros" => 0,
        "detalles" => "No se encontró la página solicitada"
      );
      echo json_encode($json, true);
      return;
    }
  }

  /**
   * Lista todas las páginas activas
   *
   * @return void Retorna JSON con array de páginas activas
   * @api GET /paginas
   */
  public function index()
  {
    $paginas = ModeloPaginas::index("paginas");
    echo json_encode($paginas, true);
    return;
  }

  /**
   * Crea una nueva página
   *
   * @param array $datos Datos de la página a crear
   * @return void Retorna JSON con resultado de la operación
   * @api POST /paginas
   */
  public function create($datos)
  {
    $datos = array(
      "nombre" => $_POST["nombre"],
      "url" => $_POST["url"],
      "menu" => $_POST["menu"],
      "usuario" => $_POST["usuario"],
      "estado" => 1
    );

    // Validar cada campo contra caracteres especiales maliciosos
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

    // Validación eficiente de unicidad usando método del modelo
    if (!ModeloPaginas::verificarNombreUnico("paginas", $datos["nombre"])) {
      $json = array(
        "status" => 404,
        "detalle" => "El Nombre ya existe en la base de datos"
      );
      echo json_encode($json, true);
      return;
    }


    // Registrar log de auditoría
    $token = $this->validar_token();
    $antes = "N/A";
    $despues = json_encode($datos);
    $tipo = "Paginas";
    $funcion = "Nuevo";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    // Crear la página en la base de datos
    $create = ModeloPaginas::create("paginas", $datos);

    // Crear permisos automáticos para todos los roles existentes
    // Al crear una nueva página, se crean automáticamente permisos base (todos en 0)
    $roles = ModeloRoles::index("roles");

    foreach ($roles as $key => $value) {
      $idrol = $value->id;
      $datos2 = array(
        "rol" => $idrol,
        "pagina" => $create["id"],
        "auxcreate" => "0",    // Crear: deshabilitado
        "auxread" => "0",      // Leer: deshabilitado
        "auxwrite" => "0",     // Escribir: deshabilitado
        "auxdelete" => "0"     // Eliminar: deshabilitado
      );
      $create2 = ModeloPaginasRoles::create("paginasrol", $datos2);
    }

    if (is_array($create) && isset($create["id"])) {
      $json = array(
        "status" => 200,
        "detalle" => "Registro exitoso, su página ha sido creada"
      );
      echo json_encode($json, true);
      return;
    } else {
      $json = array(
        "status" => 500,
        "detalle" => "error al registrar"
      );
      echo json_encode($json, true);
      return;
    }
  }

  /**
   * Actualiza una página existente
   *
   * @param array $datos Datos actualizados de la página
   * @return void Retorna JSON con resultado de la operación
   * @api PUT /paginas/{id}
   */
  public function update($datos)
  {
    $datos = array(
      "nombre" => $_POST["nombre"],
      "url" => $_POST["url"],
      "menu" => $_POST["menu"],
      "estado" => $_POST["estado"],
      "id" => $_POST["id"],
      "usuario" => $_POST["usuario"]
    );

    // Validación de campos siguiendo patrón de otros controladores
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

    // Validación de unicidad del nombre (excluyendo la página actual)
    if (!ModeloPaginas::verificarNombreUnico("paginas", $datos["nombre"], $datos["id"])) {
      $json = array(
        "status" => 404,
        "detalle" => "El Nombre ya existe en la base de datos"
      );
      echo json_encode($json, true);
      return;
    }

    // Obtener estado anterior para logs de auditoría
    $pagina = ModeloPaginas::show("paginas", $datos["id"]);

    // Registrar log de auditoría con estado anterior y posterior
    $token = $this->validar_token();
    $antes = json_encode($pagina);
    $despues = json_encode($datos);
    $tipo = "Paginas";
    $funcion = "Actualizar";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    // Ejecutar actualización en la base de datos
    $update = ModeloPaginas::update("paginas", $datos);

    if ($update == "ok") {
      $json = array(
        "status" => 200,
        "detalle" => "Registro exitoso, ha sido actualizado"
      );
      echo json_encode($json, true);
      return;
    }
  }

  /**
   * Elimina una página (eliminación lógica)
   *
   * @param array $params Array con el ID de la página en $params["paginas"]
   * @return void Retorna JSON con resultado de la operación
   * @api DELETE /paginas/{id}
   */
  public function delete($params)
  {
    $id = $params["paginas"];

    // Registrar log de auditoría
    $token = $this->validar_token();
    $antes = "N/A";
    $despues = "id " . $id;
    $tipo = "Paginas";
    $funcion = "Eliminar";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $delete = ModeloPaginas::delete("paginas", $id);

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
        "detalle" => "Error al eliminar la página"
      );
      echo json_encode($json, true);
      return;
    }
  }
}
