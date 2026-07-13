<?php

require_once "ControladorBase.php";
require_once "modelo/control_contenedores.modelo.php";
require_once "Log.php";

/**
 * Controlador de Control Contenedores DUS
 *
 * Gestiona endpoints para consultas del Control de Contenedores
 *
 * @package Controladores
 * @version 1.0
 */
class ControlContenedores extends ControladorBase
{
  /**
   * Obtiene datos del Control Contenedores con filtros avanzados
   *
   * @api GET /controlcontenedores?fecha_inicio=YYYY-MM-DD&fecha_fin=YYYY-MM-DD&cliente=NOMBRE&ot=OT&despacho=DESPACHO&agente=COD&limite=50
   */
  public function index()
  {
    $token = $this->validar_token();

    // Parámetros básicos
    $fechaInicio = $_GET["fecha_inicio"] ?? null;
    $fechaFin = $_GET["fecha_fin"] ?? null;

    // Filtros avanzados
    $filtros = [];
    if (!empty($_GET["cliente"])) {
      $filtros["cliente"] = $_GET["cliente"];
    }
    if (!empty($_GET["ot"])) {
      $filtros["ot"] = $_GET["ot"];
    }
    if (!empty($_GET["despacho"])) {
      $filtros["despacho"] = $_GET["despacho"];
    }
    if (!empty($_GET["agente"])) {
      $filtros["agente"] = $_GET["agente"];
    }
    if (!empty($_GET["limite"]) && is_numeric($_GET["limite"]) && $_GET["limite"] > 0) {
      $filtros["limite"] = (int)$_GET["limite"];
    }

    // Logging simplificado
    $registroLog = Log::create(
      $token,
      "ControlContenedores",
      "Consultar",
      "Control Contenedores",
      "Filtros: " . json_encode(array_merge(['fecha_inicio' => $fechaInicio, 'fecha_fin' => $fechaFin], $filtros))
    );

    try {
      // Consulta con filtros avanzados (validación delegada al modelo)
      $datos = ModeloControlContenedores::obtenerControlContenedores($fechaInicio, $fechaFin, $filtros);
      $resumen = ModeloControlContenedores::obtenerResumenControl($fechaInicio, $fechaFin, $filtros);

      $json = array(
        "status" => !empty($datos) ? 200 : 404,
        "total_registros" => count($datos),
        "resumen" => $resumen,
        "detalle" => !empty($datos) ? $datos : "No se encontraron datos para los filtros especificados",
        "filtros" => array_merge(
          array("fecha_inicio" => $fechaInicio, "fecha_fin" => $fechaFin),
          $filtros
        )
      );
      echo json_encode($json, true);
    } catch (InvalidArgumentException $e) {
      echo json_encode(array("status" => 400, "detalle" => $e->getMessage()), true);
    }
  }

  /**
   * Obtiene resumen del Control Contenedores con filtros avanzados
   *
   * @api GET /controlcontenedores/resumen?fecha_inicio=YYYY-MM-DD&fecha_fin=YYYY-MM-DD&cliente=NOMBRE&agente=COD
   */
  public function resumen()
  {
    $token = $this->validar_token();

    // Parámetros básicos
    $fechaInicio = $_GET["fecha_inicio"] ?? null;
    $fechaFin = $_GET["fecha_fin"] ?? null;

    // Filtros para resumen
    $filtros = [];
    if (!empty($_GET["cliente"])) {
      $filtros["cliente"] = $_GET["cliente"];
    }
    if (!empty($_GET["agente"])) {
      $filtros["agente"] = $_GET["agente"];
    }

    // Logging simplificado
    $registroLog = Log::create(
      $token,
      "ControlContenedores",
      "Resumen",
      "Resumen Control Contenedores",
      "Filtros: " . json_encode(array_merge(['fecha_inicio' => $fechaInicio, 'fecha_fin' => $fechaFin], $filtros))
    );

    try {
      $resumen = ModeloControlContenedores::obtenerResumenControl($fechaInicio, $fechaFin, $filtros);

      $json = array(
        "status" => $resumen ? 200 : 404,
        "detalle" => $resumen ?: "No se encontraron datos para los filtros especificados",
        "filtros" => array_merge(
          array("fecha_inicio" => $fechaInicio, "fecha_fin" => $fechaFin),
          $filtros
        )
      );
      echo json_encode($json, true);
    } catch (InvalidArgumentException $e) {
      echo json_encode(array("status" => 400, "detalle" => $e->getMessage()), true);
    }
  }

  /**
   * Obtiene Control Contenedores por cliente específico con filtros avanzados
   *
   * @api GET /controlcontenedores/cliente/{nombre}?fecha_inicio=YYYY-MM-DD&fecha_fin=YYYY-MM-DD&ot=OT&agente=COD&limite=50
   */
  public function porCliente($params)
  {
    $token = $this->validar_token();

    $nombreCliente = $params["nombre"] ?? null;
    $fechaInicio = $_GET["fecha_inicio"] ?? null;
    $fechaFin = $_GET["fecha_fin"] ?? null;

    if (!$nombreCliente) {
      $json = array(
        "status" => 400,
        "detalle" => "Nombre de cliente requerido"
      );
      echo json_encode($json, true);
      return;
    }

    // Filtros adicionales para cliente
    $filtros = [];
    if (!empty($_GET["ot"])) {
      $filtros["ot"] = $_GET["ot"];
    }
    if (!empty($_GET["agente"])) {
      $filtros["agente"] = $_GET["agente"];
    }
    if (!empty($_GET["limite"]) && is_numeric($_GET["limite"]) && $_GET["limite"] > 0) {
      $filtros["limite"] = (int)$_GET["limite"];
    }

    // Logging simplificado
    $registroLog = Log::create(
      $token,
      "ControlContenedores",
      "Por Cliente",
      "Control Contenedores por Cliente",
      "Cliente: $nombreCliente, Filtros: " . json_encode(array_merge(['fecha_inicio' => $fechaInicio, 'fecha_fin' => $fechaFin], $filtros))
    );

    try {
      $datos = ModeloControlContenedores::obtenerPorCliente($nombreCliente, $fechaInicio, $fechaFin, $filtros);

      $json = array(
        "status" => !empty($datos) ? 200 : 404,
        "total_registros" => count($datos),
        "cliente" => $nombreCliente,
        "detalle" => !empty($datos) ? $datos : "No se encontraron datos para el cliente especificado",
        "filtros" => array_merge(
          array("fecha_inicio" => $fechaInicio, "fecha_fin" => $fechaFin),
          $filtros
        )
      );
      echo json_encode($json, true);
    } catch (InvalidArgumentException $e) {
      echo json_encode(array("status" => 400, "detalle" => $e->getMessage()), true);
    }
  }

  /**
   * Método alias para compatibilidad con cliente AJAX
   * Obtiene Control Contenedores completo
   *
   * @api POST /controlcontenedores/obtcontrolcontenedores
   */
  public function obtcontrolcontenedores()
  {
    $token = $this->validar_token();

    // Obtener parámetros del POST
    $fechaInicio = $_POST["fecha_inicio"] ?? null;
    $fechaFin = $_POST["fecha_fin"] ?? null;

    // Filtros adicionales
    $filtros = [];
    if (!empty($_POST["cliente"])) {
      $filtros["cliente"] = $_POST["cliente"];
    }
    if (!empty($_POST["ot"])) {
      $filtros["ot"] = $_POST["ot"];
    }
    if (!empty($_POST["despacho"])) {
      $filtros["despacho"] = $_POST["despacho"];
    }
    if (!empty($_POST["agente"])) {
      $filtros["agente"] = $_POST["agente"];
    }
    if (!empty($_POST["limite"]) && is_numeric($_POST["limite"]) && $_POST["limite"] > 0) {
      $filtros["limite"] = (int)$_POST["limite"];
    }

    // Logging simplificado
    $registroLog = Log::create(
      $token,
      "ControlContenedores",
      "Consultar AJAX",
      "Control Contenedores (AJAX)",
      "Filtros: " . json_encode(array_merge(['fecha_inicio' => $fechaInicio, 'fecha_fin' => $fechaFin], $filtros))
    );

    try {
      $datos = ModeloControlContenedores::obtenerControlContenedores($fechaInicio, $fechaFin, $filtros);
      $resumen = ModeloControlContenedores::obtenerResumenControl($fechaInicio, $fechaFin, $filtros);

      $json = array(
        "status" => !empty($datos) ? 200 : 404,
        "total_registros" => count($datos),
        "resumen" => $resumen,
        "detalle" => !empty($datos) ? $datos : "No se encontraron datos para los filtros especificados",
        "filtros" => array_merge(
          array("fecha_inicio" => $fechaInicio, "fecha_fin" => $fechaFin),
          $filtros
        )
      );
      echo json_encode($json, true);
    } catch (InvalidArgumentException $e) {
      echo json_encode(array("status" => 400, "detalle" => $e->getMessage()), true);
    }
  }

  /**
   * Método alias para compatibilidad con cliente AJAX
   * Obtiene resumen del Control Contenedores
   *
   * @api POST /controlcontenedores/obtresumencontrol
   */
  public function obtresumencontrol()
  {
    $token = $this->validar_token();

    // Obtener parámetros del POST
    $fechaInicio = $_POST["fecha_inicio"] ?? null;
    $fechaFin = $_POST["fecha_fin"] ?? null;

    // Filtros para resumen
    $filtros = [];
    if (!empty($_POST["cliente"])) {
      $filtros["cliente"] = $_POST["cliente"];
    }
    if (!empty($_POST["agente"])) {
      $filtros["agente"] = $_POST["agente"];
    }

    // Logging simplificado
    $registroLog = Log::create(
      $token,
      "ControlContenedores",
      "Resumen AJAX",
      "Resumen Control Contenedores (AJAX)",
      "Filtros: " . json_encode(array_merge(['fecha_inicio' => $fechaInicio, 'fecha_fin' => $fechaFin], $filtros))
    );

    try {
      $resumen = ModeloControlContenedores::obtenerResumenControl($fechaInicio, $fechaFin, $filtros);

      $json = array(
        "status" => $resumen ? 200 : 404,
        "detalle" => $resumen ?: "No se encontraron datos para los filtros especificados",
        "filtros" => array_merge(
          array("fecha_inicio" => $fechaInicio, "fecha_fin" => $fechaFin),
          $filtros
        )
      );
      echo json_encode($json, true);
    } catch (InvalidArgumentException $e) {
      echo json_encode(array("status" => 400, "detalle" => $e->getMessage()), true);
    }
  }

  /**
   * Método alias para compatibilidad con cliente AJAX
   * Obtiene Control Contenedores por cliente específico
   *
   * @api POST /controlcontenedores/obtcontrolcontenedoresporcliente
   */
  public function obtcontrolcontenedoresporcliente()
  {
    $token = $this->validar_token();

    // Obtener parámetros del POST
    $nombreCliente = $_POST["nombre"] ?? null;
    $fechaInicio = $_POST["fecha_inicio"] ?? null;
    $fechaFin = $_POST["fecha_fin"] ?? null;

    if (!$nombreCliente) {
      $json = array(
        "status" => 400,
        "detalle" => "Nombre de cliente requerido"
      );
      echo json_encode($json, true);
      return;
    }

    // Filtros adicionales para cliente
    $filtros = [];
    if (!empty($_POST["ot"])) {
      $filtros["ot"] = $_POST["ot"];
    }
    if (!empty($_POST["agente"])) {
      $filtros["agente"] = $_POST["agente"];
    }
    if (!empty($_POST["limite"]) && is_numeric($_POST["limite"]) && $_POST["limite"] > 0) {
      $filtros["limite"] = (int)$_POST["limite"];
    }

    // Logging simplificado
    $registroLog = Log::create(
      $token,
      "ControlContenedores",
      "Por Cliente AJAX",
      "Control Contenedores por Cliente (AJAX)",
      "Cliente: $nombreCliente, Filtros: " . json_encode(array_merge(['fecha_inicio' => $fechaInicio, 'fecha_fin' => $fechaFin], $filtros))
    );

    try {
      $datos = ModeloControlContenedores::obtenerPorCliente($nombreCliente, $fechaInicio, $fechaFin, $filtros);

      $json = array(
        "status" => !empty($datos) ? 200 : 404,
        "total_registros" => count($datos),
        "cliente" => $nombreCliente,
        "detalle" => !empty($datos) ? $datos : "No se encontraron datos para el cliente especificado",
        "filtros" => array_merge(
          array("fecha_inicio" => $fechaInicio, "fecha_fin" => $fechaFin),
          $filtros
        )
      );
      echo json_encode($json, true);
    } catch (InvalidArgumentException $e) {
      echo json_encode(array("status" => 400, "detalle" => $e->getMessage()), true);
    }
  }
}
