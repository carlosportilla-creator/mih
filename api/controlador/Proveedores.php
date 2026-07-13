<?php

require_once "ControladorBase.php";
require_once "modelo/proveedores.modelo.php";
require_once "Log.php";

/**
 * Controlador de Proveedores
 *
 * Gestiona las operaciones CRUD para proveedores del sistema.
 *
 * @package Controladores
 * @author MIHSystem
 * @version 1.0
 * @since 2024
 */
class Proveedores extends ControladorBase
{
  /**
   * Mostrar un solo proveedor por ID
   * @api
   */
  public function show($id)
  {
    $idProv = is_array($id) ? $id["proveedores"] : $id;
    $token = $this->validar_token();

    $proveedor = ModeloProveedores::show("proveedores", $idProv);

    // Registrar Log
    Log::create($token, "Proveedores", "Ver Registro", "N/A", "id " . $idProv);

    if (!empty($proveedor)) {
      $json = [
        "status" => 200,
        "detalle" => $proveedor
      ];
    } else {
      $json = [
        "status" => 404,
        "detalle" => "Proveedor no encontrado"
      ];
    }

    echo json_encode($json);
    return;
  }

  /**
   * Listar proveedores para select HTML
   * @api
   */
  public function indexselect()
  {
    $this->validar_token();
    $proveedores = ModeloProveedores::index("proveedores");

    usort($proveedores, function ($a, $b) {
      return strcasecmp($a->nombre ?? '', $b->nombre ?? '');
    });

    $respuesta = '<option value="0">Seleccione</option>';
    foreach ($proveedores as $value) {
      if ((int)$value->estado === 1) {
        $nombre = htmlspecialchars($value->nombre ?? '', ENT_QUOTES, 'UTF-8');
        $rut = htmlspecialchars($value->rut ?? '', ENT_QUOTES, 'UTF-8');
        $email = htmlspecialchars($value->email ?? '', ENT_QUOTES, 'UTF-8');
        $respuesta .= '<option value="' . $value->id . '" data-correo="' . $email . '" data-rut="' . $rut . '">' . $nombre . '</option>';
      }
    }

    echo $respuesta;
    return;
  }

  /**
   * Listar todos los proveedores (JSON)
   * @api
   */
  public function index()
  {
    $token = $this->validar_token();
    $proveedores = ModeloProveedores::index("proveedores");

    // Registrar Log
    Log::create($token, "Proveedores", "Listar Todo", "N/A", "N/A");

    echo json_encode($proveedores);
    return;
  }

  /**
   * Crear un nuevo proveedor
   * @api
   */
  public function create($datos = [])
  {
    $datos = [
      "nombre" => $_POST["nombre"],
      "rut" => $_POST["rut"],
      "cuentas" => isset($_POST["cuentas"]) ? $_POST["cuentas"] : "[]",
      "email" => $_POST["email"],
      "instituciones" => $_POST["instituciones"],
      "usuario" => $_POST["usuario"]
    ];

    // Validación Regex (Excluir campos JSON y nombre que se normaliza en modelo)
    foreach ($datos as $key => $value) {
      if ($key === "cuentas" || $key === "instituciones" || $key === "nombre") continue;
      if (isset($value) && $value !== "" && !preg_match('/^[(\\)\\=\\&\\$\\;\\-\\_\\*\\"\\<\\>\\?\\¿\\!\\¡\\:\\,\\.\\@\\/0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]*$/', $value)) {
        $json = ["status" => 404, "detalle" => "Error en el formato del campo " . $key];
        echo json_encode($json);
        return;
      }
    }

    // Procesar RUT (Formateo y Unicidad)
    $procesamientoRUT = ModeloProveedores::procesarRUT($datos["rut"], "proveedores");
    if (is_array($procesamientoRUT) && isset($procesamientoRUT["error"]) && $procesamientoRUT["error"]) {
      $json = ["status" => 404, "detalle" => $procesamientoRUT["error"]];
      echo json_encode($json);
      return;
    }
    $datos["rut"] = $procesamientoRUT['rut_formateado'];

    $token = $this->validar_token();
    $antes = "N/A";
    $despues = json_encode($datos);

    // Registrar Log
    Log::create($token, "Proveedores", "Nuevo", $antes, $despues);

    $create = ModeloProveedores::create("proveedores", $datos);

    if (is_array($create) && isset($create["error"]) && $create["error"]) {
      echo json_encode($create);
      return;
    }

    $json = [
      "status" => 200,
      "detalle" => $create
    ];
    echo json_encode($json);
    return;
  }

  /**
   * Actualizar un proveedor existente
   * @api
   */
  public function update($datos = [])
  {
    try {
      $datos = [
        "id" => $_POST["id"],
        "nombre" => $_POST["nombre"],
        "rut" => $_POST["rut"],
        "cuentas" => isset($_POST["cuentas"]) ? $_POST["cuentas"] : "[]",
        "email" => $_POST["email"],
        "instituciones" => $_POST["instituciones"],
        "estado" => $_POST["estado"],
        "usuario" => $_POST["usuario"]
      ];

      // Validación Regex (Excluir campos JSON y nombre)
      foreach ($datos as $key => $value) {
        if ($key === "cuentas" || $key === "instituciones" || $key === "nombre") continue;
        if (isset($value) && $value !== "" && !preg_match('/^[(\\)\\=\\&\\$\\;\\-\\_\\*\\"\\<\\>\\?\\¿\\!\\¡\\:\\,\\.\\@\\/0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]*$/', $value)) {
          $json = ["status" => 404, "detalle" => "Error en el formato del campo " . $key];
          echo json_encode($json);
          return;
        }
      }

      // Procesar RUT (Excluyendo el ID actual)
      $procesamientoRUT = ModeloProveedores::procesarRUT($datos["rut"], "proveedores", $datos["id"]);
      if (is_array($procesamientoRUT) && isset($procesamientoRUT["error"]) && $procesamientoRUT["error"]) {
        $json = ["status" => 404, "detalle" => $procesamientoRUT["error"]];
        echo json_encode($json);
        return;
      }
      $datos["rut"] = $procesamientoRUT['rut_formateado'];

      $token = $this->validar_token();
      $actual = ModeloProveedores::show("proveedores", $datos["id"]);

      // Registrar Log
      Log::create($token, "Proveedores", "Actualizar", json_encode($actual), json_encode($datos));

      $update = ModeloProveedores::update("proveedores", $datos);

      if (is_array($update) && isset($update["error"]) && $update["error"]) {
        echo json_encode($update);
        return;
      }

      if ($update == "ok") {
        $json = ["status" => 200, "detalle" => "Actualizado con éxito"];
      } else {
        $json = ["status" => 404, "detalle" => "Error al actualizar"];
      }

      echo json_encode($json);
    } catch (Exception $e) {
      echo json_encode(["status" => 500, "detalle" => "Fatal Error en API: " . $e->getMessage()]);
    }
    return;
  }

  /**
   * Eliminar (desactivar) un proveedor
   * @api
   */
  public function delete($params)
  {
    $id = is_array($params) ? $params["proveedores"] : $params;
    $token = $this->validar_token();

    // Registrar Log
    Log::create($token, "Proveedores", "Eliminar", "N/A", "id " . $id);

    $delete = ModeloProveedores::delete("proveedores", $id);

    if ($delete == "ok") {
      $json = ["status" => 200, "detalle" => "Borrado con éxito"];
    } else {
      $json = ["status" => 404, "detalle" => "No se pudo borrar"];
    }

    echo json_encode($json);
    return;
  }
}
