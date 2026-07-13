<?php

require_once "ControladorBase.php";
require_once "modelo/control_operativo_cargas.modelo.php";
require_once "Log.php";

/**
 * Controlador de Control Operativo Cargas DUS
 *
 * Gestiona endpoints para consultas del Control Operativo de Cargas
 *
 * @package Controladores
 * @version 1.0
 */
class ControlOperativoCargas extends ControladorBase
{
  /**
   * Obtiene datos del Control Operativo Cargas con filtros básicos
   *
   * @api GET /controloperativocargas?dus_id=123&instructivo=456
   */
  public function index()
  {
    $token = $this->validar_token();

    // Parámetros básicos
    $dusId = isset($_GET["dus_id"]) && $_GET["dus_id"] !== '' ? (int)$_GET["dus_id"] : null;
    $instructivo = isset($_GET["instructivo"]) && $_GET["instructivo"] !== '' ? (int)$_GET["instructivo"] : null;

    // Logging simplificado
    $registroLog = Log::create(
      $token,
      "ControlOperativoCargas",
      "Consultar",
      "Control Operativo Cargas",
      "Filtros: dus_id=$dusId, instructivo=$instructivo"
    );

    try {
      $datos = ModeloControlOperativoCargas::obtenerControlOperativoCargas($dusId, $instructivo);
      $resumen = ModeloControlOperativoCargas::obtenerResumen(null);

      $json = array(
        "status" => !empty($datos) ? 200 : 404,
        "total_registros" => count($datos),
        "resumen" => $resumen,
        "detalle" => !empty($datos) ? $datos : "No se encontraron datos para los filtros especificados",
        "filtros" => array(
          "dus_id" => $dusId,
          "instructivo" => $instructivo
        )
      );
      echo json_encode($json, true);
    } catch (Exception $e) {
      echo json_encode(array("status" => 500, "detalle" => $e->getMessage()), true);
    }
  }

  /**
   * Obtiene Control Operativo Cargas filtrado por rango de fechas
   *
   * @api GET /controloperativocargas/porfecha?fecha_desde=YYYY-MM-DD&fecha_hasta=YYYY-MM-DD&codigo_despachador=AG001
   */
  public function porFecha()
  {
    $token = $this->validar_token();

    // Parámetros de fecha
    $fechaDesde = $_GET["fecha_desde"] ?? null;
    $fechaHasta = $_GET["fecha_hasta"] ?? null;
    $codigoDespachador = $_GET["codigo_despachador"] ?? null;

    // Logging simplificado
    $registroLog = Log::create(
      $token,
      "ControlOperativoCargas",
      "Por Fecha",
      "Control Operativo Cargas por Fecha",
      "Filtros: fecha_desde=$fechaDesde, fecha_hasta=$fechaHasta, codigo_despachador=$codigoDespachador"
    );

    try {
      $datos = ModeloControlOperativoCargas::obtenerPorFecha($fechaDesde, $fechaHasta, $codigoDespachador);

      $json = array(
        "status" => !empty($datos) ? 200 : 404,
        "total_registros" => count($datos),
        "detalle" => !empty($datos) ? $datos : "No se encontraron datos para los filtros especificados",
        "filtros" => array(
          "fecha_desde" => $fechaDesde,
          "fecha_hasta" => $fechaHasta,
          "codigo_despachador" => $codigoDespachador
        )
      );
      echo json_encode($json, true);
    } catch (InvalidArgumentException $e) {
      echo json_encode(array("status" => 400, "detalle" => $e->getMessage()), true);
    } catch (Exception $e) {
      echo json_encode(array("status" => 500, "detalle" => $e->getMessage()), true);
    }
  }

  /**
   * Obtiene resumen estadístico del Control Operativo Cargas
   *
   * @api GET /controloperativocargas/resumen?cliente=AGROTUNCAHUE
   */
  public function resumen()
  {
    $token = $this->validar_token();

    // Parámetro de cliente
    $cliente = $_GET["cliente"] ?? null;

    // Logging simplificado
    $registroLog = Log::create(
      $token,
      "ControlOperativoCargas",
      "Resumen",
      "Resumen Control Operativo Cargas",
      "Filtros: cliente=$cliente"
    );

    try {
      $resumen = ModeloControlOperativoCargas::obtenerResumen($cliente);

      $json = array(
        "status" => $resumen ? 200 : 404,
        "detalle" => $resumen ?: "No se encontraron datos para los filtros especificados",
        "filtros" => array(
          "cliente" => $cliente
        )
      );
      echo json_encode($json, true);
    } catch (Exception $e) {
      echo json_encode(array("status" => 500, "detalle" => $e->getMessage()), true);
    }
  }

  /**
   * Método alias para compatibilidad con cliente AJAX
   * Obtiene Control Operativo Cargas completo
   *
   * @api POST /controloperativocargas/obtcontroloperativocargas
   */
  public function obtcontroloperativocargas()
  {
    $token = $this->validar_token();

    // Obtener parámetros del POST
    $dusId = isset($_POST["dus_id"]) && $_POST["dus_id"] !== '' ? (int)$_POST["dus_id"] : null;
    $instructivo = isset($_POST["instructivo"]) && $_POST["instructivo"] !== '' ? (int)$_POST["instructivo"] : null;

    // Logging simplificado
    $registroLog = Log::create(
      $token,
      "ControlOperativoCargas",
      "Consultar AJAX",
      "Control Operativo Cargas (AJAX)",
      "Filtros: dus_id=$dusId, instructivo=$instructivo"
    );

    try {
      $datos = ModeloControlOperativoCargas::obtenerControlOperativoCargas($dusId, $instructivo);
      $resumen = ModeloControlOperativoCargas::obtenerResumen(null);

      $json = array(
        "status" => !empty($datos) ? 200 : 404,
        "total_registros" => count($datos),
        "resumen" => $resumen,
        "detalle" => !empty($datos) ? $datos : "No se encontraron datos para los filtros especificados",
        "filtros" => array(
          "dus_id" => $dusId,
          "instructivo" => $instructivo
        )
      );
      echo json_encode($json, true);
    } catch (Exception $e) {
      echo json_encode(array("status" => 500, "detalle" => $e->getMessage()), true);
    }
  }

  /**
   * Método alias para compatibilidad con cliente AJAX
   * Obtiene Control Operativo Cargas por fecha
   *
   * @api POST /controloperativocargas/obtporfecha
   */
  public function obtporfecha()
  {
    $token = $this->validar_token();

    // Obtener parámetros del POST
    $fechaDesde = $_POST["fecha_desde"] ?? null;
    $fechaHasta = $_POST["fecha_hasta"] ?? null;
    $codigoDespachador = $_POST["codigo_despachador"] ?? null;

    // Logging simplificado
    $registroLog = Log::create(
      $token,
      "ControlOperativoCargas",
      "Por Fecha AJAX",
      "Control Operativo Cargas por Fecha (AJAX)",
      "Filtros: fecha_desde=$fechaDesde, fecha_hasta=$fechaHasta, codigo_despachador=$codigoDespachador"
    );

    try {
      $datos = ModeloControlOperativoCargas::obtenerPorFecha($fechaDesde, $fechaHasta, $codigoDespachador);

      $json = array(
        "status" => !empty($datos) ? 200 : 404,
        "total_registros" => count($datos),
        "detalle" => !empty($datos) ? $datos : "No se encontraron datos para los filtros especificados",
        "filtros" => array(
          "fecha_desde" => $fechaDesde,
          "fecha_hasta" => $fechaHasta,
          "codigo_despachador" => $codigoDespachador
        )
      );
      echo json_encode($json, true);
    } catch (InvalidArgumentException $e) {
      echo json_encode(array("status" => 400, "detalle" => $e->getMessage()), true);
    } catch (Exception $e) {
      echo json_encode(array("status" => 500, "detalle" => $e->getMessage()), true);
    }
  }

  /**
   * Método alias para compatibilidad con cliente AJAX
   * Obtiene resumen estadístico
   *
   * @api POST /controloperativocargas/obtresumen
   */
  public function obtresumen()
  {
    $token = $this->validar_token();

    // Obtener parámetros del POST
    $cliente = $_POST["cliente"] ?? null;

    // Logging simplificado
    $registroLog = Log::create(
      $token,
      "ControlOperativoCargas",
      "Resumen AJAX",
      "Resumen Control Operativo Cargas (AJAX)",
      "Filtros: cliente=$cliente"
    );

    try {
      $resumen = ModeloControlOperativoCargas::obtenerResumen($cliente);

      $json = array(
        "status" => $resumen ? 200 : 404,
        "detalle" => $resumen ?: "No se encontraron datos para los filtros especificados",
        "filtros" => array(
          "cliente" => $cliente
        )
      );
      echo json_encode($json, true);
    } catch (Exception $e) {
      echo json_encode(array("status" => 500, "detalle" => $e->getMessage()), true);
    }
  }
}

