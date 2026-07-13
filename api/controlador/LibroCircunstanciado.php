<?php

require_once "ControladorBase.php";
require_once "modelo/libro_circunstanciado.modelo.php";
require_once "Log.php";

/**
 * Controlador de Libro Circunstanciado DUS
 *
 * Gestiona endpoints para consultas del Libro Circunstanciado
 *
 * @package Controladores
 * @version 1.0
 */
class LibroCircunstanciado extends ControladorBase
{
  /**
   * Obtiene datos del Libro Circunstanciado con filtros avanzados
   *
   * @api GET /librocircunstanciado?fecha_inicio=YYYY-MM-DD&fecha_fin=YYYY-MM-DD&estado=DISPONIBLE|AT|LEG|INSTRUCTIVO_SIN_ENCABEZADO|INSTRUCTIVO_NO_EXISTE|SIN_DUS&despachador=COD&cliente=NOMBRE&orden=fecha|cliente|estado|agente&limite=50&offset=0
   */
  public function index()
  {
    $token = $this->validar_token();

    // Parámetros básicos
    $fechaInicio = $_GET["fecha_inicio"] ?? null;
    $fechaFin = $_GET["fecha_fin"] ?? null;

    // Filtros avanzados
    $filtros = [];
    if (!empty($_GET["estado"]) && in_array($_GET["estado"], ["DISPONIBLE", "AT", "LEG", "INSTRUCTIVO_SIN_ENCABEZADO", "INSTRUCTIVO_NO_EXISTE", "SIN_DUS", "ANULADO"])) {
      $filtros["estado"] = $_GET["estado"];
    }
    if (!empty($_GET["despachador"])) {
      $filtros["despachador"] = $_GET["despachador"];
    }
    if (!empty($_GET["cliente"])) {
      $filtros["cliente"] = $_GET["cliente"];
    }
    if (!empty($_GET["orden"]) && in_array($_GET["orden"], ["fecha", "cliente", "estado", "agente"])) {
      $filtros["orden"] = $_GET["orden"];
    }
    if (!empty($_GET["limite"]) && is_numeric($_GET["limite"]) && $_GET["limite"] > 0) {
      $filtros["limite"] = (int)$_GET["limite"];
    }
    if (!empty($_GET["offset"]) && is_numeric($_GET["offset"]) && $_GET["offset"] >= 0) {
      $filtros["offset"] = (int)$_GET["offset"];
    }

    // Logging simplificado
    $registroLog = Log::create(
      $token,
      "LibroCircunstanciado",
      "Consultar",
      "Libro Circunstanciado",
      "Filtros: " . json_encode(array_merge(['fecha_inicio' => $fechaInicio, 'fecha_fin' => $fechaFin], $filtros))
    );

    try {
      // Consulta con filtros avanzados (validación delegada al modelo)
      $datos = ModeloLibroCircunstanciado::obtenerLibroCircunstanciado($fechaInicio, $fechaFin, $filtros);
      $resumen = ModeloLibroCircunstanciado::obtenerResumenLibro($fechaInicio, $fechaFin, $filtros);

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
   * Obtiene resumen del Libro Circunstanciado con filtros avanzados
   *
   * @api GET /librocircunstanciado/resumen?fecha_inicio=YYYY-MM-DD&fecha_fin=YYYY-MM-DD&estado=DISPONIBLE|AT|LEG|INSTRUCTIVO_SIN_ENCABEZADO|INSTRUCTIVO_NO_EXISTE|SIN_DUS&despachador=COD
   */
  public function resumen()
  {
    $token = $this->validar_token();

    // Parámetros básicos
    $fechaInicio = $_GET["fecha_inicio"] ?? null;
    $fechaFin = $_GET["fecha_fin"] ?? null;

    // Filtros para resumen
    $filtros = [];
    if (!empty($_GET["estado"]) && in_array($_GET["estado"], ["DISPONIBLE", "AT", "LEG", "INSTRUCTIVO_SIN_ENCABEZADO", "INSTRUCTIVO_NO_EXISTE", "SIN_DUS", "ANULADO"])) {
      $filtros["estado"] = $_GET["estado"];
    }
    if (!empty($_GET["despachador"])) {
      $filtros["despachador"] = $_GET["despachador"];
    }

    // Logging simplificado
    $registroLog = Log::create(
      $token,
      "LibroCircunstanciado",
      "Resumen",
      "Resumen Libro Circunstanciado",
      "Filtros: " . json_encode(array_merge(['fecha_inicio' => $fechaInicio, 'fecha_fin' => $fechaFin], $filtros))
    );

    try {
      $resumen = ModeloLibroCircunstanciado::obtenerResumenLibro($fechaInicio, $fechaFin, $filtros);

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
   * Obtiene Libro Circunstanciado por cliente específico con filtros avanzados
   *
   * @api GET /librocircunstanciado/cliente/{nombre}?fecha_inicio=YYYY-MM-DD&fecha_fin=YYYY-MM-DD&estado=DISPONIBLE|AT|LEG|INSTRUCTIVO_SIN_ENCABEZADO|INSTRUCTIVO_NO_EXISTE|SIN_DUS&orden=fecha|estado|agente&limite=50&offset=0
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
    if (!empty($_GET["estado"]) && in_array($_GET["estado"], ["DISPONIBLE", "AT", "LEG", "INSTRUCTIVO_SIN_ENCABEZADO", "INSTRUCTIVO_NO_EXISTE", "SIN_DUS", "ANULADO"])) {
      $filtros["estado"] = $_GET["estado"];
    }
    if (!empty($_GET["orden"]) && in_array($_GET["orden"], ["fecha", "estado", "agente"])) {
      $filtros["orden"] = $_GET["orden"];
    }
    if (!empty($_GET["limite"]) && is_numeric($_GET["limite"]) && $_GET["limite"] > 0) {
      $filtros["limite"] = (int)$_GET["limite"];
    }
    if (!empty($_GET["offset"]) && is_numeric($_GET["offset"]) && $_GET["offset"] >= 0) {
      $filtros["offset"] = (int)$_GET["offset"];
    }

    // Logging simplificado
    $registroLog = Log::create(
      $token,
      "LibroCircunstanciado",
      "Por Cliente",
      "Libro Circunstanciado por Cliente",
      "Cliente: $nombreCliente, Filtros: " . json_encode(array_merge(['fecha_inicio' => $fechaInicio, 'fecha_fin' => $fechaFin], $filtros))
    );

    try {
      $datos = ModeloLibroCircunstanciado::obtenerPorCliente($nombreCliente, $fechaInicio, $fechaFin, $filtros);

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
   * Obtiene Libro Circunstanciado completo
   *
   * @api POST /librocircunstanciado/obtlibrocircunstanciado
   */
  public function obtlibrocircunstanciado()
  {
    $token = $this->validar_token();

    // Obtener parámetros del POST
    $fechaInicio = $_POST["fecha_inicio"] ?? null;
    $fechaFin = $_POST["fecha_fin"] ?? null;

    // Filtros adicionales
    $filtros = [];
    if (!empty($_POST["estado"]) && in_array($_POST["estado"], ["DISPONIBLE", "AT", "LEG", "INSTRUCTIVO_SIN_ENCABEZADO", "INSTRUCTIVO_NO_EXISTE", "SIN_DUS", "ANULADO"])) {
      $filtros["estado"] = $_POST["estado"];
    }
    if (!empty($_POST["despachador"])) {
      $filtros["despachador"] = $_POST["despachador"];
    }
    if (!empty($_POST["cliente"])) {
      $filtros["cliente"] = $_POST["cliente"];
    }
    if (!empty($_POST["orden"]) && in_array($_POST["orden"], ["fecha", "cliente", "estado", "agente"])) {
      $filtros["orden"] = $_POST["orden"];
    }
    if (!empty($_POST["limite"]) && is_numeric($_POST["limite"]) && $_POST["limite"] > 0) {
      $filtros["limite"] = (int)$_POST["limite"];
    }
    if (!empty($_POST["offset"]) && is_numeric($_POST["offset"]) && $_POST["offset"] >= 0) {
      $filtros["offset"] = (int)$_POST["offset"];
    }

    // Logging simplificado
    $registroLog = Log::create(
      $token,
      "LibroCircunstanciado",
      "Consultar AJAX",
      "Libro Circunstanciado (AJAX)",
      "Filtros: " . json_encode(array_merge(['fecha_inicio' => $fechaInicio, 'fecha_fin' => $fechaFin], $filtros))
    );

    try {
      $datos = ModeloLibroCircunstanciado::obtenerLibroCircunstanciado($fechaInicio, $fechaFin, $filtros);
      $resumen = ModeloLibroCircunstanciado::obtenerResumenLibro($fechaInicio, $fechaFin, $filtros);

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
   * Obtiene resumen del Libro Circunstanciado
   *
   * @api POST /librocircunstanciado/obtresumenlibro
   */
  public function obtresumenlibro()
  {
    $token = $this->validar_token();

    // Obtener parámetros del POST
    $fechaInicio = $_POST["fecha_inicio"] ?? null;
    $fechaFin = $_POST["fecha_fin"] ?? null;

    // Filtros para resumen
    $filtros = [];
    if (!empty($_POST["estado"]) && in_array($_POST["estado"], ["DISPONIBLE", "AT", "LEG", "INSTRUCTIVO_SIN_ENCABEZADO", "INSTRUCTIVO_NO_EXISTE", "SIN_DUS", "ANULADO"])) {
      $filtros["estado"] = $_POST["estado"];
    }
    if (!empty($_POST["despachador"])) {
      $filtros["despachador"] = $_POST["despachador"];
    }

    // Logging simplificado
    $registroLog = Log::create(
      $token,
      "LibroCircunstanciado",
      "Resumen AJAX",
      "Resumen Libro Circunstanciado (AJAX)",
      "Filtros: " . json_encode(array_merge(['fecha_inicio' => $fechaInicio, 'fecha_fin' => $fechaFin], $filtros))
    );

    try {
      $resumen = ModeloLibroCircunstanciado::obtenerResumenLibro($fechaInicio, $fechaFin, $filtros);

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
   * Obtiene Libro Circunstanciado por cliente específico
   *
   * @api POST /librocircunstanciado/obtlibrocircunstanciadoporcliente
   */
  public function obtlibrocircunstanciadoporcliente()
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
    if (!empty($_POST["estado"]) && in_array($_POST["estado"], ["DISPONIBLE", "AT", "LEG", "INSTRUCTIVO_SIN_ENCABEZADO", "INSTRUCTIVO_NO_EXISTE", "SIN_DUS", "ANULADO"])) {
      $filtros["estado"] = $_POST["estado"];
    }
    if (!empty($_POST["orden"]) && in_array($_POST["orden"], ["fecha", "estado", "agente"])) {
      $filtros["orden"] = $_POST["orden"];
    }
    if (!empty($_POST["limite"]) && is_numeric($_POST["limite"]) && $_POST["limite"] > 0) {
      $filtros["limite"] = (int)$_POST["limite"];
    }
    if (!empty($_POST["offset"]) && is_numeric($_POST["offset"]) && $_POST["offset"] >= 0) {
      $filtros["offset"] = (int)$_POST["offset"];
    }

    // Logging simplificado
    $registroLog = Log::create(
      $token,
      "LibroCircunstanciado",
      "Por Cliente AJAX",
      "Libro Circunstanciado por Cliente (AJAX)",
      "Cliente: $nombreCliente, Filtros: " . json_encode(array_merge(['fecha_inicio' => $fechaInicio, 'fecha_fin' => $fechaFin], $filtros))
    );

    try {
      $datos = ModeloLibroCircunstanciado::obtenerPorCliente($nombreCliente, $fechaInicio, $fechaFin, $filtros);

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
   * Activa la prórroga de un DUS
   *
   * @api POST /librocircunstanciado/prorroga/{id}
   */
  public function activarProrroga($params)
  {
    $token = $this->validar_token();

    // El router extrae el ID basándose en el segmento anterior ("prorroga")
    $id = $params["id"] ?? $params["prorroga"] ?? null;

    if (!$id) {
      $json = array(
        "status" => 400,
        "detalle" => "ID de instructivo requerido"
      );
      echo json_encode($json, true);
      return;
    }

    $registroLog = Log::create(
      $token,
      "LibroCircunstanciado",
      "Activar Prorroga",
      "Prorroga DUS",
      "ID Instructivo: $id"
    );

    try {
      $resultado = ModeloLibroCircunstanciado::activarProrroga($id);

      $json = array(
        "status" => $resultado ? 200 : 400,
        "detalle" => $resultado ? "Prorroga activada exitosamente" : "No se pudo activar la prorroga. El DUS no existe o no esta en tramite."
      );
      echo json_encode($json, true);
    } catch (Exception $e) {
      echo json_encode(array("status" => 500, "detalle" => $e->getMessage()), true);
    }
  }
}
