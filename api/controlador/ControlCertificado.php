<?php

require_once "ControladorBase.php";
require_once "modelo/control_certificado.modelo.php";
require_once "Log.php";

/**
 * Controlador de Control de Certificados Fitosanitarios
 *
 * Gestiona consultas del control de certificados (SAG, SENASA, SERNAPESCA, etc.)
 * Solo operaciones de lectura (no CRUD completo)
 *
 * @package Controladores
 * @version 1.0
 */
class ControlCertificado extends ControladorBase
{
  /**
   * Obtiene datos del control de certificados con filtros avanzados
   *
   * @api GET /controlcertificado?glosa=SAG&cliente=NOMBRE&puerto_embarque=PUERTO&orden=glosa|cliente|serie&limite=50&offset=0
   */
  public function index()
  {
    $token = $this->validar_token();

    // Filtros avanzados
    $filtros = [];
    if (!empty($_GET["glosa"])) {
      $filtros["glosa"] = $_GET["glosa"];
    }
    if (!empty($_GET["cliente"])) {
      $filtros["cliente"] = $_GET["cliente"];
    }
    if (!empty($_GET["puerto_embarque"])) {
      $filtros["puerto_embarque"] = $_GET["puerto_embarque"];
    }
    if (!empty($_GET["puerto_llegada"])) {
      $filtros["puerto_llegada"] = $_GET["puerto_llegada"];
    }
    if (!empty($_GET["fecha_inicio"])) {
      $filtros["fecha_inicio"] = $_GET["fecha_inicio"];
    }
    if (!empty($_GET["fecha_fin"])) {
      $filtros["fecha_fin"] = $_GET["fecha_fin"];
    }
    if (!empty($_GET["orden"]) && in_array($_GET["orden"], ["glosa", "cliente", "serie"])) {
      $filtros["orden"] = $_GET["orden"];
    }
    if (!empty($_GET["limite"]) && is_numeric($_GET["limite"]) && $_GET["limite"] > 0) {
      $filtros["limite"] = (int)$_GET["limite"];
    }
    if (!empty($_GET["offset"]) && is_numeric($_GET["offset"]) && $_GET["offset"] >= 0) {
      $filtros["offset"] = (int)$_GET["offset"];
    }

    // Logging
    $registroLog = Log::create(
      $token,
      "ControlCertificado",
      "Consultar",
      "Control de Certificados Fitosanitarios",
      "Filtros: " . json_encode($filtros)
    );

    try {
      $datos = ModeloControlCertificado::obtenerControlCertificados($filtros);
      $resumen = ModeloControlCertificado::obtenerResumenControl($filtros);

      $json = array(
        "status" => !empty($datos) ? 200 : 404,
        "total_registros" => count($datos),
        "resumen" => $resumen,
        "detalle" => !empty($datos) ? $datos : "No se encontraron datos para los filtros especificados",
        "filtros" => $filtros
      );
      echo json_encode($json, true);
    } catch (Exception $e) {
      echo json_encode(array("status" => 500, "detalle" => "Error: " . $e->getMessage()), true);
    }
  }

  /**
   * Obtiene resumen del control de certificados
   *
   * @api GET /controlcertificado/resumen?glosa=SAG&cliente=NOMBRE
   */
  public function resumen()
  {
    $token = $this->validar_token();

    // Filtros para resumen
    $filtros = [];
    if (!empty($_GET["glosa"])) {
      $filtros["glosa"] = $_GET["glosa"];
    }
    if (!empty($_GET["cliente"])) {
      $filtros["cliente"] = $_GET["cliente"];
    }
    if (!empty($_GET["puerto_embarque"])) {
      $filtros["puerto_embarque"] = $_GET["puerto_embarque"];
    }
    if (!empty($_GET["fecha_inicio"])) {
      $filtros["fecha_inicio"] = $_GET["fecha_inicio"];
    }
    if (!empty($_GET["fecha_fin"])) {
      $filtros["fecha_fin"] = $_GET["fecha_fin"];
    }

    // Logging
    $registroLog = Log::create(
      $token,
      "ControlCertificado",
      "Resumen",
      "Resumen Control de Certificados",
      "Filtros: " . json_encode($filtros)
    );

    try {
      $resumen = ModeloControlCertificado::obtenerResumenControl($filtros);

      $json = array(
        "status" => $resumen ? 200 : 404,
        "detalle" => $resumen ?: "No se encontraron datos para los filtros especificados",
        "filtros" => $filtros
      );
      echo json_encode($json, true);
    } catch (Exception $e) {
      echo json_encode(array("status" => 500, "detalle" => "Error: " . $e->getMessage()), true);
    }
  }
}
