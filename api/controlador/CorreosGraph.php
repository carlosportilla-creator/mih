<?php

require_once "ControladorBase.php";
require_once "modelo/avisos.modelo.php";
require_once "modelo/dus.modelo.php";
require_once "Log.php";

use App\Services\MicrosoftGraphService;

class CorreosGraph extends ControladorBase
{
  private $graphService;

  public function __construct()
  {
    $this->graphService = new MicrosoftGraphService();
  }

  /**
   * Endpoint genérico para procesar avisos de correo via Microsoft Graph
   */
  public function enviarAviso()
  {
    try {
      $this->logToFile("ENDPOINT enviarAviso llamado via " . $_SERVER['REQUEST_METHOD']);
      $jsonInput = file_get_contents('php://input');
      $datos = json_decode($jsonInput, true);

      if (!$datos) {
        if (!empty($_POST)) {
          $datos = $_POST;
          $this->logToFile("Datos recibidos via $_POST: " . json_encode($datos));
        } else {
          $this->logToFile("ERROR: No se recibieron datos (php://input vacío y $_POST vacío). rawInput length: " . strlen($jsonInput));
          $this->responder(400, "Datos invalidos o faltantes.");
          return;
        }
      } else {
        $this->logToFile("Datos recibidos via JSON: " . json_encode($datos));
      }

      if (isset($datos['aviso'])) {
        $_POST = $datos;
        $this->proceso($datos);
        return;
      }

      if (!isset($datos['destinatarios'], $datos['asunto'], $datos['cuerpo'])) {
        $this->responder(400, "Faltan campos obligatorios para envío genérico.");
        return;
      }

      $fromEmail = getenv('MS_GRAPH_USER_ID') ?: 'avisos@mih.cl';
      $attachments = [];
      if (isset($datos['adjuntos']) && is_array($datos['adjuntos'])) {
        foreach ($datos['adjuntos'] as $adj) {
          $item = $this->graphService->formatAttachment($adj['ruta'], $adj['nombre']);
          if ($item) $attachments[] = $item;
        }
      }

      $this->graphService->sendMail($fromEmail, $datos['asunto'], $datos['cuerpo'], $datos['destinatarios'], $attachments);
      $this->registrarLog($datos);
      $this->responder(200, "Correo enviado exitosamente.");
    } catch (\Throwable $t) {
      $this->logToFile("FATAL ERROR en enviarAviso: " . $t->getMessage() . " en " . $t->getFile() . ":" . $t->getLine());
      $this->responder(500, "Error interno del servidor: " . $t->getMessage());
    }
  }

  /**
   * Lógica portada de Avisos::proceso ($datos)
   */
  public function proceso($datos = array())
  {
    try {
      if (empty($datos) && !empty($_POST)) {
        $datos = $_POST;
      }
      $this->logToFile("PROCESO GLOBAL INICIADO. Datos: " . json_encode($datos));

      $avisoType = isset($datos["aviso"]) ? trim((string)$datos["aviso"]) : null;
      $this->graphService->currentAvisoType = $avisoType;
      $this->logToFile("DEBUG PROCESO: avisoType='$avisoType' (Type: " . gettype($avisoType) . ")");

      $fromEmail = getenv('MS_GRAPH_USER_ID') ?: 'avisos@mih.cl';
      $templateDir = dirname(__DIR__) . '/templates/';
      $respuestaAPI = "SI"; // Default success assumption as in legacy Avisos.php

      /*=============================================
      SELECTOR DE TIPOS DE AVISO
      =============================================*/
      switch ($avisoType) {
        case "1":
          $respuestaAPI = $this->ejecutarAvisoZarpe($datos);
          break;

        case "1_test":
          $respuestaAPI = $this->ejecutarAvisoZarpeTest($datos);
          break;

        case "3": // AVISO NRO 3: AVISO DE DUS
          $respuestaAPI = $this->ejecutarAvisoDus($datos);
          break;

        case "3_test": // MODO TEST PARA AVISO DE DUS
          $respuestaAPI = $this->ejecutarAvisoDusTest($datos);
          break;

        case "4": // AVISO NRO 4: AVISO DE ANULACIÓN DE DUS
          $respuestaAPI = $this->ejecutarAvisoAnulacionDus($datos);
          break;

        case "4_test": // MODO TEST PARA AVISO DE ANULACIÓN
          $respuestaAPI = $this->ejecutarAvisoAnulacionDusTest($datos);
          break;

        case "8": // AVISO NRO 8: ROLEO DE INSTRUCTIVO (CAMBIO OT)
          $respuestaAPI = $this->ejecutarAvisoRoleoDus($datos);
          break;

        case "7": // AVISO NRO 7: SOLICITUD DE PAGO
          $respuestaAPI = $this->ejecutarAvisoSolicitudPago($datos);
          break;

        case "7_test": // MODO TEST PARA SOLICITUD DE PAGO
          $respuestaAPI = $this->ejecutarAvisoSolicitudPagoTest($datos);
          break;

        case "7_test_anulacion": // MODO TEST ESPECÍFICO PARA PREVISUALIZAR ANULACIÓN
          $datos['estado'] = "3";
          $respuestaAPI = $this->ejecutarAvisoSolicitudPago($datos, true);
          break;

        case "9": // AVISO NRO 9 IMPORTACION: SOLICITUD DE PAGO
          $respuestaAPI = $this->ejecutarAvisoSolicitudPagoImpo($datos);
          break;

        case "9_test": // MODO TEST PARA SOLICITUD DE PAGO IMPORTACION
          $respuestaAPI = $this->ejecutarAvisoSolicitudPagoImpoTest($datos);
          break;

        case "7_reversa": // NOTIFICACIÓN DE REVERSA DE PAGO
          $respuestaAPI = $this->ejecutarAvisoReversa($datos);
          break;

        case "2":
        case "5":
        case "6":
          $this->logToFile("AVISO $avisoType: Recibido (Placeholder)");
          $respuestaAPI = "SI";
          break;

        case "10": // AVISO NRO 10: DUS PENDIENTES DE LEGALIZAR
          $respuestaAPI = $this->ejecutarAvisoLegalizacionesPendientes($datos);
          break;

        case "77": // TEST
          try {
            $this->graphService->sendMail($fromEmail, "TEST CASE 77", "<p>Test via Graph</p>", "mpereira@mih.cl");
            $respuestaAPI = "SI";
          } catch (\Exception $e) {
            $respuestaAPI = "NO2";
          }
          break;

        default:
          $this->logToFile("AVISO $avisoType: No implementado o genérico");
          $respuestaAPI = "NO";
          break;
      }

      $this->logToFile("PROCESO FINALIZADO. Respuesta: $respuestaAPI");
      $json = ["status" => 200, "detalle" => $respuestaAPI];
      echo json_encode($json, JSON_UNESCAPED_UNICODE);
    } catch (\Throwable $t) {
      $this->logToFile("FATAL ERROR en proceso(): " . $t->getMessage() . " en " . $t->getFile() . ":" . $t->getLine());
      $json = ["status" => 500, "detalle" => "NO2"];
      echo json_encode($json, JSON_UNESCAPED_UNICODE);
    }
  }

  /**
   * Helper para pruebas manuales/directas pasando el cuerpo ya renderizado
   */
  public function proceso_directo($destinatarios, $asunto, $cuerpo, $attachments = [])
  {
    $fromEmail = getenv('MS_GRAPH_USER_ID') ?: 'avisos@mih.cl';
    return $this->graphService->sendMail($fromEmail, $asunto, $cuerpo, $destinatarios, $attachments);
  }

  private function registrarLog($datos)
  {
    try {
      $nombre = "Sistema";
      $idusuario = 0;
      $ip = "127.0.0.1";

      $authorization = isset($_SERVER['HTTP_AUTHORIZATION']) ? $_SERVER['HTTP_AUTHORIZATION'] : '';
      if (!empty($authorization)) {
        $token = str_replace('Bearer ', '', $authorization);
        if (Token::validar_token($token) === "OK") {
          $nombre = Token::obtener_atributo_token($token, 'nombre_usuario');
          $idusuario = Token::obtener_atributo_token($token, 'id');
          $ip = Token::obtener_atributo_token($token, 'ip');
        }
      }

      $fecha = date('Y-m-d H:i:s');
      $hora  = date('H:i:s');
      $tipo = "correos_graph";
      $funcion = "envio_notificacion";
      $antes = "N/A";
      $despues = json_encode([
        "asunto" => $datos['asunto'] ?? 'Proceso Tradicional',
        "aviso" => $datos['aviso'] ?? 'Genérico',
        "usuario" => $datos['usuario'] ?? 'Sistema'
      ]);

      require_once "modelo/log.modelo.php";
      ModeloLog::create("log", $nombre, $idusuario, $fecha, $hora, $tipo, $funcion, $antes, $despues, $ip);
    } catch (\Throwable $t) {
      $this->logToFile("FATAL ERROR en registrarLog: " . $t->getMessage() . " en " . $t->getFile() . ":" . $t->getLine());
    }
  }

  private function responder($status, $detalle)
  {
    $json = ["status" => $status, "detalle" => $detalle];
    echo json_encode($json, JSON_UNESCAPED_UNICODE);
  }

  private function logToFile($msg)
  {
    $entry = "CORREOS_GRAPH: " . (is_array($msg) ? json_encode($msg) : $msg);
    error_log($entry);

    // Mantener también el log a archivo por compatibilidad
    $logFile = dirname(__DIR__) . '/log/debug_correos.log';
    $fileEntry = "[" . date('Y-m-d H:i:s') . "] " . $entry . "\n";
    @file_put_contents($logFile, $fileEntry, FILE_APPEND);
  }

  /**
   * Elimina un registro de aviso.
   *
   * @param array $params Parámetros obtenidos de la ruta (ID)
   * @return void
   */
  public function delete($params)
  {
    $id = current($params);
    $token = $this->validar_token();
    Log::create($token, "avisos", "Eliminar", "N/A", "id " . $id);

    $delete = ModeloAvisos::delete("avisos", $id);
    if ($delete == "ok") {
      $this->responder(200, "Se ha borrado con exito");
    } else {
      $this->responder(404, "No está autorizado para borrar");
    }
  }

  /**
   * Crea un nuevo registro de aviso.
   *
   * @param array $datos Datos enviados (se leen desde POST)
   * @return void
   */
  public function create($datos)
  {
    $datosToSave = [
      "nombre"      => $_POST["nombre"] ?? "",
      "descripcion" => $_POST["descripcion"] ?? "",
      "usuario"     => $_POST["usuario"] ?? ""
    ];

    foreach ($datosToSave as $key => $valueDatos) {
      if (!empty($valueDatos) && !preg_match('/^[(\)\=\&\$\;\-\_\*\"\<\>\?\¿\!\¡\:\,\.\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $valueDatos)) {
        $this->responder(404, "Error en el campo " . $key);
        return;
      }
    }

    $token = $this->validar_token();
    Log::create($token, "avisos", "Nuevo", "N/A", json_encode($datosToSave));

    $create = ModeloAvisos::create("avisos", $datosToSave);
    if (isset($create['status']) && $create['status'] == 404) {
      $this->responder(404, $create['detalle']);
    } else {
      $this->responder(200, $create);
    }
  }

  /**
   * Actualiza un registro existente de aviso.
   *
   * @param array $params Parámetros obtenidos de la ruta (ID)
   * @return void
   */
  public function update($params)
  {
    $id = current($params);
    parse_str(file_get_contents('php://input'), $datosPut);

    $datosToSave = [
      "id"          => $id,
      "nombre"      => $datosPut["nombre"] ?? "",
      "descripcion" => $datosPut["descripcion"] ?? ""
    ];

    foreach ($datosToSave as $key => $valueDatos) {
      if (!empty($valueDatos) && !preg_match('/^[(\)\=\&\$\;\-\_\*\"\<\>\?\¿\!\¡\:\,\.\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $valueDatos)) {
        $this->responder(404, "Error en el campo " . $key);
        return;
      }
    }

    $avisos = ModeloAvisos::show("avisos", $id);
    $token = $this->validar_token();
    Log::create($token, "avisos", "Actualizar", json_encode($avisos), json_encode($datosToSave));

    $update = ModeloAvisos::update("avisos", $datosToSave);
    if ($update == "ok") {
      $this->responder(200, "Registro exitoso, ha sido actualizado");
    } else {
      $this->responder(500, "Error actualizando el registro");
    }
  }

  /**
   * Muestra un registro individual de aviso.
   *
   * @param array $id Parámetros obtenidos de la ruta (ID)
   * @return void
   */
  public function show($id)
  {
    $idBuscado = current($id);
    $token = $this->validar_token();
    Log::create($token, "avisos", "Ver Registro", "N/A", " id " . $idBuscado);

    $avisos = ModeloAvisos::show("avisos", $idBuscado);
    if (!empty($avisos)) {
      $this->responder(200, $avisos);
    } else {
      $json = ["status" => 404, "total_registros" => 0, "detalles" => "No hay ningún aviso registrado"];
      echo json_encode($json, JSON_UNESCAPED_UNICODE);
    }
  }

  /**
   * Retorna una lista completa de los registros de avisos.
   *
   * @return void
   */
  public function index()
  {
    $token = $this->validar_token();
    Log::create($token, "avisos", "Listar Todo", "Listar Registros INDEX", "N/A");

    $avisos = ModeloAvisos::index("avisos");
    if (!empty($avisos)) {
      $this->responder(200, $avisos);
    } else {
      $json = ["status" => 404, "total_registros" => 0, "detalles" => "No hay ningún aviso registrado"];
      echo json_encode($json, JSON_UNESCAPED_UNICODE);
    }
  }

  /**
   * Ejecuta el proceso de Aviso de Zarpe (Aviso Tipo 1) para un manifiesto.
   * 
   * Esta función coordina el envío de correos individuales a cada exportador vinculado
   * al manifiesto y, posteriormente, genera un reporte consolidado para el área administrativa.
   * 
   * @param array $datos Datos del aviso (debe contener el campo 'manifiesto').
   * @return string Respuesta del proceso ("SI" o "NO_INFO_NAVE").
   */
  private function ejecutarAvisoZarpe($datos)
  {
    $manifiesto = $datos["manifiesto"] ?? "";
    $this->logToFile("INICIO AVISO 1: Manifiesto=$manifiesto");
    $resultado = "SI";

    try {
      // 1. Obtener correos de administración configurados para este tipo de aviso
      $detCorreosBase = ModeloAvisos::showcorreostipoaviso("clientes", "1");
      $correosAdmin = $detCorreosBase[0]->correo ?? "";

      // 2. Obtener información de la motonave e itinerario base
      $vesselInfo = $this->obtenerInfoNave($manifiesto);
      if (!$vesselInfo) {
        $this->logToFile("AVISO 1: No se encontró información de la nave para el manifiesto $manifiesto");
        return "NO_INFO_NAVE";
      }

      // 3. Obtener listado de exportadores asociados al manifiesto
      $rutsRaw = ModeloAvisos::showinfozarpe("clientes", $manifiesto);
      if (empty($rutsRaw)) {
        $this->logToFile("AVISO 1: No hay clientes asociados (showinfozarpe vacío)");
        return "SI";
      }

      // 4. Preparar el consolidado y obtener clientes únicos (RUTs) consolidados
      $uniqueClients = [];
      $consolidado = $this->prepararEstructuraConsolidada($manifiesto, $uniqueClients);

      $idOrdenEjemplo = "N/A";
      if (!empty($uniqueClients)) {
        $keys = array_keys($uniqueClients);
        $idOrdenEjemplo = $uniqueClients[$keys[0]]->lista_ots[0] ?? "N/A";
      }

      // 5. Ciclo de notificaciones individuales por exportador
      foreach ($uniqueClients as $rut => $clientData) {
        // Lógica de consolidación modularizada para el reporte administrativo
        $this->consolidarDatosCliente($clientData, $consolidado);

        $this->logToFile("AVISO 1: Procesando cliente $rut");
        // Notificación específica al cliente y acumulación de ETAs en el consolidado
        $this->notificarClienteZarpe($manifiesto, $rut, $clientData, $vesselInfo, $consolidado);
      }

      // 7. Envío del reporte consolidado final al área administrativa
      if (!empty($correosAdmin)) {
        $this->notificarResumenAdmin($manifiesto, $vesselInfo, $correosAdmin, $consolidado, false, $idOrdenEjemplo);
        $this->logToFile("AVISO 1: Resumen administrativo enviado.");
      }
    } catch (\Throwable $t) {
      $this->logToFile("AVISO 1 ERROR FATAL: " . $t->getMessage());
      $resultado = "NO_ERROR";
    }

    return $resultado;
  }

  /**
   * Obtiene la información básica de la nave y ETD del manifiesto
   * 
   * @param string $manifiesto Nro de Manifiesto
   * @return array|null Datos de la nave o null si no se encuentra
   */
  private function obtenerInfoNave($manifiesto)
  {
    // showinfoetd ya filtra por estado = 1 y c.estado = 1 en el modelo
    $info = ModeloAvisos::showinfoetd("clientes", $manifiesto);
    if (empty($info)) return null;

    return [
      'nombre' => $info[0]->nombrenave ?? "N/A",
      'fecha' => $info[0]->fecha ?? "",
      'hora' => $info[0]->hora ?? ""
    ];
  }

  /**
   * Notifica a un exportador individual sobre el zarpe y acumula datos para el reporte administrativo.
   * 
   * @param string $manifiesto Nro de Manifiesto
   * @param string $rut RUT del exportador
   * @param object $clientData Datos básicos del cliente y la orden
   * @param array $vesselInfo Información de la nave e itinerario
   * @param array &$consolidado Referencia al arreglo donde se acumulan puertos y ETAs
   */
  private function notificarClienteZarpe($manifiesto, $rut, $clientData, $vesselInfo, &$consolidado, $emailForzado = null)
  {
    $templateDir = dirname(__DIR__) . '/templates/';
    $fromEmail = getenv('MS_GRAPH_USER_ID') ?: 'avisos@mih.cl';

    // Datos maestros para el template (se extraen de clientData y vesselInfo)
    // Se usan los arreglos consolidados en ejecutarAvisoZarpe
    $auxIdOrdenTrabajo = !empty($clientData->lista_ots) ? implode(', ', $clientData->lista_ots) : ($clientData->idorden ?? "");
    $auxExportador = $clientData->nombreexportador ?? "";
    $auxReferencia = !empty($clientData->lista_referencias) ? implode(', ', $clientData->lista_referencias) : ($clientData->referencia ?? "");
    $auxPuertoembarque = !empty($clientData->lista_puertos_embarque) ? implode(' / ', $clientData->lista_puertos_embarque) : ($clientData->glosapuertoembarque51 ?? "");
    $auxNombrenave = $vesselInfo['nombre'];
    $auxFecha = $vesselInfo['fecha'];
    $auxHora = $vesselInfo['hora'];

    $auxItinerarioFilas = "";
    $auxPaisDestino = "";
    $auxHoraEta = "";

    // 1. Obtener ETAs y Puertos específicos de este exportador en este manifiesto
    // showretazarpe ya filtra por estado = 1 y b.estado = 1 e incluye el oficial JOIN con paises.
    $etas = ModeloAvisos::showretazarpe($manifiesto, $rut);
    foreach ($etas as $v) {
      $destPais = !empty($v->pais) ? $v->pais : "N/A";
      $p = ($v->puerto ?? "") . " - " . $destPais;
      $f = ($v->fecha ?? "") . " " . ($v->hora ?? "");

      $auxItinerarioFilas .= '<tr>
        <td style="padding:8px; border:1px solid #ccc; text-align:left;">' . $p . '</td>
        <td style="padding:8px; border:1px solid #ccc; text-align:left;">' . $f . '</td>
      </tr>';

      // 2. Acumular información para el reporte resumen de administración
      if (isset($consolidado['puertos_destino']) && !in_array($p, $consolidado['puertos_destino'])) {
        $consolidado['puertos_destino'][] = $p;
        $consolidado['fechas'][] = $f; // Mantenemos paridad en el consolidado
      }

      $auxPaisDestino = ""; // Se limpia para evitar duplicar en el footer del template
      $auxHoraEta = $v->hora ?? "";
    }
    // NOTA: Se ha eliminado el fallback a showeta($manifiesto) para asegurar que el cliente 
    // solo reciba información de los puertos asociados estrictamente a su carga.

    // 3. Obtener correos configurados para el aviso tipo 1 en la ficha del cliente
    $emailsRaw = ModeloAvisos::showCorreo("clientes", $rut);
    $clientEmails = [];
    foreach ($emailsRaw as $c) {
      if (($c->aviso ?? '') == "1") {
        $clientEmails[] = trim($c->correo);
      }
    }

    // 4. Ejecutar envío si existen destinatarios configurados o si es un envío forzado (test)
    if (!empty($clientEmails) || !empty($emailForzado)) {
      $para = !empty($emailForzado) ? $emailForzado : implode(',', array_unique($clientEmails));
      $asunto = 'Aviso ZARPE ETD ' . $auxNombrenave . " - " . $auxPuertoembarque;

      if (!empty($emailForzado)) $asunto = "[PRUEBA CLIENTE] " . $asunto;

      include $templateDir . 'email_etd.php'; // Genera la variable $aux_cuerpo

      try {
        $this->graphService->sendMail($fromEmail, $asunto, $aux_cuerpo, $para);
        $this->logToFile("AVISO 1: Notificación enviada a cliente exitosamente ($para)");
      } catch (\Exception $e) {
        $this->logToFile("AVISO 1 ERROR enviando a cliente $para: " . $e->getMessage());
      }
    } else {
      $this->logToFile("AVISO 1: El exportador $rut no posee correos configurados para este aviso.");
    }
  }

  /**
   * Envía un reporte resumen consolidado a los administradores del sistema.
   * 
   * @param string $manifiesto Nro de Manifiesto
   * @param array $vesselInfo Información de la nave e itinerario
   * @param string $correosAdmin Lista de correos de administración (separados por coma)
   * @param array $consolidado Estructura con datos acumulados de exportadores, puertos y fechas
   * @param bool $isTest Indica si el envío es una prueba (añade prefijo al asunto y aviso en cuerpo)
   * @param string $ot Nro de Orden de Trabajo base para el reporte
   */
  private function notificarResumenAdmin($manifiesto, $vesselInfo, $correosAdmin, $consolidado, $isTest = false, $ot = "N/A")
  {
    $templateDir = dirname(__DIR__) . '/templates/';
    $fromEmail = getenv('MS_GRAPH_USER_ID') ?: 'avisos@mih.cl';

    // Preparación de variables para el template email_etd.php
    $auxIdOrdenTrabajo = ($ot !== "N/A") ? $ot : "RESUMEN MANIFIESTO $manifiesto";
    $auxExportador = !empty($consolidado['exportadores']) ? implode(', ', $consolidado['exportadores']) : "REPORTE CONSOLIDADO";
    $auxReferencia = !empty($consolidado['referencias']) ? implode(', ', $consolidado['referencias']) : "N/A";
    $auxPuertoembarque = !empty($consolidado['puertos_embarque']) ? implode(', ', $consolidado['puertos_embarque']) : "N/A";
    $auxNombrenave = ($vesselInfo['nombre'] ?? "N/A") . " - " . $manifiesto;
    $auxFecha = $vesselInfo['fecha'] ?? "";
    $auxHora = $vesselInfo['hora'] ?? "";

    $auxItinerarioFilas = "";
    if (!empty($consolidado['puertos_destino'])) {
      foreach ($consolidado['puertos_destino'] as $idx => $p) {
        $f = $consolidado['fechas'][$idx] ?? "";
        $auxItinerarioFilas .= '<tr>
          <td style="padding:8px; border:1px solid #ccc; text-align:left;">' . $p . '</td>
          <td style="padding:8px; border:1px solid #ccc; text-align:left;">' . $f . '</td>
        </tr>';
      }
    }

    $auxPaisDestino = "";
    $auxHoraEta = "";

    // Fallback: Si el consolidado técnico está vacío, intentamos rescatar ETAs directamente desde el manifiesto
    if (empty($auxPuertoDestino)) {
      $manifestEta = ModeloAvisos::showeta($manifiesto);
      foreach ($manifestEta as $me) {
        $auxPuertoDestino .= ($me->puerto ?? "") . " " . ($me->pais ?? "") . "<br>";
        $auxFechaEta .= ($me->fecha ?? "") . " " . ($me->hora ?? "") . "<br>";
      }
    }

    include $templateDir . 'email_etd.php'; // Genera $aux_cuerpo

    $asunto = 'Aviso ZARPE ETD ' . $auxNombrenave . " [RESUMEN ADMIN]";
    if ($isTest) $asunto = "[PRUEBA] " . $asunto;

    try {
      $this->graphService->sendMail($fromEmail, $asunto, $aux_cuerpo, $correosAdmin);
      $this->logToFile("AVISO 1: Resumen administrativo enviado a: $correosAdmin");
    } catch (\Exception $e) {
      $this->logToFile("AVISO 1 ERROR enviando resumen administrativo ($correosAdmin): " . $e->getMessage());
    }
  }

  /**
   * Ejecuta una simulación del proceso de Aviso de Zarpe (Aviso Tipo 1) para diseño y validación.
   * 
   * Esta función consolida toda la data técnica del manifiesto pero NO realiza envíos a los exportadores.
   * El objetivo es permitir a los administradores previsualizar el reporte consolidado.
   * 
   * @param array $datos Datos de la prueba (debe contener 'manifiesto').
   * @return string Respuesta del proceso ("SI" o "NO_INFO_NAVE").
   */
  private function ejecutarAvisoZarpeTest($datos)
  {
    $manifiesto = $datos["manifiesto"] ?? "";
    $this->logToFile("INICIO AVISO 1 TEST: Manifiesto=$manifiesto");
    $resultado = "SI";

    try {
      // 1. Datos básicos de administración e itinerario
      $detCorreosBase = ModeloAvisos::showcorreostipoaviso("clientes", "1");
      $correosAdmin = $detCorreosBase[0]->correo ?? "";

      $vesselInfo = $this->obtenerInfoNave($manifiesto);
      if (!$vesselInfo) {
        $this->logToFile("AVISO 1 TEST: No se encontró información de la nave.");
        return "NO_INFO_NAVE";
      }

      // 2. Preparar el consolidado simulado recorriendo todos los exportadores del manifiesto
      $uniqueClients = [];
      $consolidado = $this->prepararEstructuraConsolidada($manifiesto, $uniqueClients);
      $idOrdenEjemplo = "N/A";

      if (!empty($uniqueClients)) {
        foreach ($uniqueClients as $rut => $clientData) {
          if ($idOrdenEjemplo == "N/A") $idOrdenEjemplo = $clientData->idorden ?? "N/A";

          // Lógica de consolidación modularizada
          $this->consolidarDatosCliente($clientData, $consolidado);

          // Para el test, debemos cargar manualmente los destinos ya que no llamamos a notificarClienteZarpe
          $etas = ModeloAvisos::showretazarpe($manifiesto, $rut);
          foreach ($etas as $v) {
            $destPais = !empty($v->pais) ? $v->pais : "N/A";
            $p = ($v->puerto ?? "") . " - " . $destPais;
            $f = ($v->fecha ?? "") . " " . ($v->hora ?? "");

            if (!in_array($p, $consolidado['puertos_destino'])) {
              $consolidado['puertos_destino'][] = $p;
              $consolidado['fechas'][] = $f;
            }
          }
        }
      }

      // 3. Envío del reporte de prueba marcado como [PRUEBA] (FORZADO A mpereira@mih.cl)
      $this->notificarResumenAdmin($manifiesto, $vesselInfo, "mpereira@mih.cl", $consolidado, true, $idOrdenEjemplo);
      $this->logToFile("AVISO 1 TEST: Reporte Admin enviado a mpereira@mih.cl.");

      // 4. Envío forzado de una muestra tipo cliente a mpereira@mih.cl para validación visual
      if (!empty($uniqueClients)) {
        $keys = array_keys($uniqueClients);
        $firstRut = reset($keys);

        if ($firstRut) {
          $this->notificarClienteZarpe($manifiesto, $firstRut, $uniqueClients[$firstRut], $vesselInfo, $consolidado, "mpereira@mih.cl");
          $this->logToFile("AVISO 1 TEST: Muestra tipo cliente enviada a mpereira@mih.cl");
        }
      } else {
        $this->logToFile("AVISO 1 TEST: Sin clientes asociados para generar muestra.");
      }
    } catch (\Throwable $t) {
      $this->logToFile("AVISO 1 TEST ERROR FATAL: " . $t->getMessage());
      $resultado = "NO_ERROR";
    }

    return $resultado;
  }

  /**
   * Helper modular para inicializar la estructura consolidada y obtener clientes únicos.
   */
  private function prepararEstructuraConsolidada($manifiesto, &$uniqueClients = [])
  {
    $rutsRaw = ModeloAvisos::showinfozarpe("clientes", $manifiesto);
    $consolidado = [
      'puertos_embarque' => [],
      'puertos_destino'  => [],
      'fechas'           => [],
      'exportadores'     => [],
      'referencias'      => []
    ];

    if (!empty($rutsRaw)) {
      foreach ($rutsRaw as $row) {
        $rut = $row->rut;
        if (!isset($uniqueClients[$rut])) {
          $uniqueClients[$rut] = $row;
          $uniqueClients[$rut]->lista_ots = [$row->idorden];
          $uniqueClients[$rut]->lista_referencias = [$row->referencia];
          $uniqueClients[$rut]->lista_puertos_embarque = [$row->glosapuertoembarque51];
        } else {
          if (!empty($row->idorden) && !in_array($row->idorden, $uniqueClients[$rut]->lista_ots)) {
            $uniqueClients[$rut]->lista_ots[] = $row->idorden;
          }
          if (!empty($row->referencia) && !in_array($row->referencia, $uniqueClients[$rut]->lista_referencias)) {
            $uniqueClients[$rut]->lista_referencias[] = $row->referencia;
          }
          if (!empty($row->glosapuertoembarque51) && !in_array($row->glosapuertoembarque51, $uniqueClients[$rut]->lista_puertos_embarque)) {
            $uniqueClients[$rut]->lista_puertos_embarque[] = $row->glosapuertoembarque51;
          }
        }
      }
    }
    return $consolidado;
  }

  /**
   * Helper modular para inyectar datos de un cliente en el arreglo consolidado.
   */
  private function consolidarDatosCliente($clientData, &$consolidado)
  {
    // Puertos Origen (Consolidados)
    if (!empty($clientData->lista_puertos_embarque)) {
      foreach ($clientData->lista_puertos_embarque as $p) {
        $puertoOrig = $p . " - CHILE";
        if (!in_array($puertoOrig, $consolidado['puertos_embarque'])) {
          $consolidado['puertos_embarque'][] = $puertoOrig;
        }
      }
    }

    // Nombre Comercial Exportador (Mayúscula para el reporte)
    if (!empty($clientData->nombreexportador) && !in_array(strtoupper($clientData->nombreexportador), $consolidado['exportadores'])) {
      $consolidado['exportadores'][] = strtoupper($clientData->nombreexportador);
    }

    // Referencias Únicas (Consolidadas)
    if (!empty($clientData->lista_referencias)) {
      foreach ($clientData->lista_referencias as $ref) {
        if (!in_array($ref, $consolidado['referencias'])) {
          $consolidado['referencias'][] = $ref;
        }
      }
    }
  }

  /**
   * Procesa y ejecuta el flujo completo de Aviso de Creación de DUS (Caso 3).
   * 
   * @param array $datos Datos recibidos en la petición (deben incluir 'interno')
   * @return string "SI" si el envío fue exitoso, "NO" o "NO2" en caso contrario
   */
  private function ejecutarAvisoDus($datos)
  {
    $interno = $datos["interno"] ?? "";
    $this->logToFile("DEBUG AVISO 3 (DUS): Iniciando para Interno=$interno");

    // 1. Obtener correos base de administración
    $detCorreosBase = ModeloAvisos::showcorreostipoaviso("clientes", "3");
    $correosAdmin = $detCorreosBase[0]->correo ?? "";

    // 2. Obtener toda la información estructurada del DUS
    $detalle = $this->obtenerDetalleDUS($interno);

    // Si no tenemos la información mínima del exportador, no podemos continuar
    if (empty($detalle['exportador'])) {
      $this->logToFile("DEBUG AVISO 3: Error, información de exportador no encontrada para interno $interno.");
      return "NO";
    }

    // 3. Proceder a la notificación delegando en el método especializado
    return $this->notificarClienteDus($interno, $detalle, $correosAdmin);
  }

  /**
   * Recolecta toda la información técnica necesaria de un DUS consultando múltiples tablas.
   * Centraliza las llamadas al modelo en un solo objeto de datos estructurado.
   * 
   * @param int $interno ID del instructivo / interno
   * @return array Arreglo asociativo con la data consolidada del DUS
   */
  private function obtenerDetalleDUS($interno)
  {
    $info = [
      'exportador'    => null,
      'transporte'    => null,
      'consignatario' => null,
      'encabezado'    => null,
      'base'          => null,
      'nombrenave'    => '',
      'especies'      => ''
    ];

    // Exportador y referencias principales
    $info['exportador'] = ModeloDus::showInsT("dus_exportador", $interno);

    // Información de Nave y Transportadora
    $info['transporte'] = ModeloDus::showInsT("dus_destino_y_transporte", $interno);
    $docsTransporte = ModeloDus::showsIns("dus_documentos_de_transporte", $interno);
    $info['nombrenave'] = !empty($docsTransporte) ? ($docsTransporte[0]->nombrenave ?? "") : "";

    // Consignatario (Recibidor)
    $info['consignatario'] = ModeloDus::showInsT("dus_consignatario", $interno);

    // Encabezado técnico (Aduana, SPS)
    $info['encabezado'] = ModeloDus::showInsT("dus_encabezado", $interno);

    // Información básica del DUS (Fecha de creación)
    $info['base'] = ModeloDus::showDus("dus", $interno);

    // Consolidación de Especies (Items) - Evita duplicados en la glosa de especies
    $items = ModeloDus::showsIns("dus_items", $interno);
    if (!empty($items)) {
      $especiesUnicas = [];
      foreach ($items as $item) {
        if (!empty($item->nombreespecie) && !in_array($item->nombreespecie, $especiesUnicas)) {
          $especiesUnicas[] = $item->nombreespecie;
        }
      }
      $info['especies'] = implode(", ", $especiesUnicas);
    }

    return $info;
  }

  /**
   * Procesa y ejecuta el modo de prueba para el Aviso de DUS.
   * A diferencia del envío real, este solo se despacha a la administración y marca el correo como [PRUEBA].
   * 
   * @param array $datos Datos recibidos en la petición (debe incluir 'interno')
   * @return string "SI" si el envío fue exitoso, "NO" o "NO2" en caso contrario
   */
  private function ejecutarAvisoDusTest($datos)
  {
    $interno = $datos["interno"] ?? "";
    $this->logToFile("INICIO AVISO 3 TEST (DUS): Interno=$interno");

    // 1. Obtener solo correos de administración (base) para la prueba
    $detCorreosBase = ModeloAvisos::showcorreostipoaviso("clientes", "3");
    $correosAdmin = $detCorreosBase[0]->correo ?? "";

    // 2. Obtener información técnica del DUS
    $detalle = $this->obtenerDetalleDUS($interno);
    if (empty($detalle['exportador'])) {
      $this->logToFile("AVISO 3 TEST: Exportador no encontrado para interno $interno.");
      return "NO";
    }

    // 3. Notificar forzando el modo test (isTest = true)
    return $this->notificarClienteDus($interno, $detalle, $correosAdmin, true);
  }

  /**
   * Genera el cuerpo del correo (vía template) y realiza el despacho mediante servicio Graph.
   * 
   * @param int $interno ID del instructivo
   * @param array $info Información consolidada del DUS obtenida por obtenerDetalleDUS
   * @param string $correosAdmin Destinatarios administrativos base
   * @param bool $isTest Indica si es un envío de prueba
   * @return string "SI" si éxito, "NO2" si hubo error en el envío
   */
  private function notificarClienteDus($interno, $info, $correosAdmin, $isTest = false)
  {
    $templateDir = dirname(__DIR__) . '/templates/';
    $fromEmail = getenv('MS_GRAPH_USER_ID') ?: 'avisos@mih.cl';

    // Mapeo de variables requeridas específicamente por la plantilla 'templates/email_dus.php'
    // Se mantienen los nombres heredados ($aux...) para asegurar compatibilidad con el diseño HTML
    $auxExportador      = substr($info['exportador']->nombreexportador ?? "", 0, 70);
    $auxRut             = $info['exportador']->rutexportador ?? "";
    $auxReferencia      = $info['exportador']->referencia ?? "";
    $auxAgente          = $info['exportador']->nombreagente ?? "";
    $auxCod             = $info['exportador']->codagente ?? "";
    $auxBooking         = $info['exportador']->booking ?? "";

    $auxNombrenave      = substr($info['nombrenave'], 0, 20);
    $auxPuertoembarque  = $info['transporte']->glosapuertoembarque51 ?? "";
    $auxPuertodestino   = substr($info['transporte']->glosapuertodesembarque51 ?? "", 0, 20);
    $auxCompa           = $info['transporte']->nombrecompaniatransportadora ?? "";

    $auxRecibidor       = $info['consignatario']->nombreconsignatario ?? "";

    $auxDus             = ($info['encabezado']->aduanadespacho ?? "") . "-" . ($info['encabezado']->aduanadv ?? "");
    $auxSps             = $info['encabezado']->sps ?? "";

    $auxFecha           = $info['base']->fecha ?? "";
    $auxEspecie         = $info['especies'];

    // Etiqueta dinámica según el tipo de especie (1: FRUTAS -> SPS, 2: CONGELADO -> NEPEX, 3: MISELANEO -> N/A)
    $tipoEspecieId      = $info['encabezado']->tipoespecie ?? 1;
    switch ($tipoEspecieId) {
      case 1:
        $auxLabelSps = "SPS";
        break;
      case 2:
        $auxLabelSps = "NEPEX";
        break;
      case 3:
        $auxLabelSps = "N/A";
        break;
      default:
        $auxLabelSps = "SPS";
        break;
    }

    // Carga de la plantilla. Nota: El template utiliza las variables locales definidas anteriormente.
    // Genera automáticamente la variable $aux_cuerpo
    include $templateDir . 'email_dus.php';

    // Recuperación de correos electrónicos adicionales configurados para este RUT específico
    // En modo TEST, no se incluyen los correos del cliente real
    $destinatariosCliente = "";
    if (!$isTest) {
      $configCorreos = ModeloDus::showCorreo("clientes", $auxRut);
      if (!empty($configCorreos)) {
        foreach ($configCorreos as $c) {
          if (($c->aviso ?? '') == "3") { // Garantiza que solo se incluyan correos para el Aviso 3 (DUS)
            $destinatariosCliente .= $c->correo . ", ";
          }
        }
      }
    }

    $para = $destinatariosCliente . $correosAdmin;
    $asunto = 'Aviso Creación de DUS ' . $auxNombrenave . " - " . $auxRecibidor;
    if ($isTest) $asunto = "[PRUEBA] " . $asunto;

    $this->logToFile("DEBUG AVISO 3" . ($isTest ? " TEST" : "") . ": Despacho final para: $para");

    try {
      $this->graphService->sendMail($fromEmail, $asunto, $aux_cuerpo, $para);
      $this->logToFile("AVISO 3" . ($isTest ? " TEST" : "") . " ENVIADO EXITOSAMENTE: Destinatarios ($para)");
      return "SI";
    } catch (\Exception $e) {
      $this->logToFile("AVISO 3" . ($isTest ? " TEST" : "") . " ERROR GraphAPI enviando a $para: " . $e->getMessage());
      return "NO2";
    }
  }

  /**
   * Procesa y ejecuta el flujo de Aviso de Anulación de DUS (Caso 3_ANULACION).
   * 
   * @param array $datos Datos recibidos en la petición (debe incluir 'id')
   * @return string "SI" o "NO" dependiendo del resultado
   */
  public function ejecutarAvisoAnulacionDus($datos)
  {
    $id = $datos["id"] ?? "";
    $this->logToFile("DEBUG AVISO ANULACIÓN DUS: Iniciando para ID=$id");

    // 1. Obtener correos base de administración para avisos tipo 4 (Anulación)
    $detCorreosBase = ModeloAvisos::showcorreostipoaviso("clientes", "4");
    $correosAdmin = $detCorreosBase[0]->correo ?? "";

    // 2. Obtener información consolidada del DUS
    $detalle = $this->obtenerDetalleDUS($id);
    if (empty($detalle['exportador'])) {
      $this->logToFile("AVISO ANULACIÓN: Error, información de exportador no encontrada para ID $id.");
      return "NO";
    }

    // 3. Obtener información específica de la anulación (N° Resolución, Motivo)
    $anulacion = ModeloDus::showAnulacion($id);
    if (!$anulacion) {
      $this->logToFile("AVISO ANULACIÓN: No se encontró registro en dus_anulados para ID $id.");
      return "NO";
    }

    return $this->notificarAnulacionDus($id, $detalle, $anulacion, $correosAdmin);
  }

  /**
   * Función pública para disparar el test de anulación vía API
   */
  public function testAnulacionSimple($datos)
  {
    $id = $datos["id"] ?? "";
    return $this->ejecutarAvisoAnulacionDusTest(["id" => $id]);
  }

  private function ejecutarAvisoAnulacionDusTest($datos)
  {
    $id = $datos["id"] ?? "";
    $this->logToFile("INICIO AVISO 4 TEST (ANULACIÓN): ID=$id");

    $detCorreosBase = ModeloAvisos::showcorreostipoaviso("clientes", "4");
    $correosAdmin = $detCorreosBase[0]->correo ?? "mpereira@mih.cl";

    $detalle = $this->obtenerDetalleDUS($id);
    if (empty($detalle['exportador'])) return "NO";

    $anulacion = ModeloDus::showAnulacion($id);
    if (!$anulacion) {
      $anulacion = ["resolucion" => "TEST-999", "motivo" => "1", "fecha_anulacion" => date("Y-m-d H:i:s")];
    }

    return $this->notificarAnulacionDus($id, $detalle, $anulacion, $correosAdmin, true);
  }

  private function notificarAnulacionDus($id, $info, $anulacion, $correosAdmin, $esTest = false)
  {
    $templateDir = dirname(__DIR__) . '/templates/';
    $fromEmail = getenv('MS_GRAPH_USER_ID') ?: 'avisos@mih.cl';

    // Variables para el template de anulación
    $auxExportador      = $info['exportador']->nombreexportador ?? "";
    $auxRut             = $info['exportador']->rutexportador ?? "";
    $auxReferencia      = $info['exportador']->referencia ?? "";
    $auxAgente          = $info['exportador']->nombreagente ?? "";
    $auxBooking         = $info['exportador']->booking ?? "";
    $auxNombrenave      = $info['nombrenave'];
    $auxPuertoembarque  = $info['transporte']->glosapuertoembarque51 ?? "";
    $auxPuertodestino   = $info['transporte']->glosapuertodesembarque51 ?? "";
    $auxDus             = ($info['encabezado']->aduanadespacho ?? "") . "-" . ($info['encabezado']->aduanadv ?? "");
    $auxSps             = $info['encabezado']->sps ?? "";

    // Datos específicos de la anulación
    $auxResolucion      = $anulacion['resolucion'] ?? "N/A";
    $auxMotivo          = $anulacion['motivo'] ?? "N/A";
    $auxFechaAnulacion  = $anulacion['fecha_anulacion'] ?? date("Y-m-d H:i:s");

    if ($auxMotivo == "1") $auxMotivo = "FACTURABLE";
    else if ($auxMotivo == "2") $auxMotivo = "NO FACTURABLE";

    // Incluimos el nuevo template de anulación
    $templatePath = $templateDir . 'email_anulacion_dus.php';
    if (file_exists($templatePath)) {
      include $templatePath;
    } else {
      $this->logToFile("AVISO ANULACIÓN: Error, no se encontró el template en: " . $templatePath);
      // Fallback al genérico si realmente no existe el de anulación
      if (file_exists($templateDir . 'email_dus.php')) {
        include $templateDir . 'email_dus.php';
      }
    }

    // Recopilar destinatarios del cliente configurados para Aviso Tipo 4 (Anulación)
    $destinatariosCliente = "";
    if (!$esTest) {
      $configCorreos = ModeloDus::showCorreo("clientes", $auxRut);
      if (!empty($configCorreos)) {
        foreach ($configCorreos as $c) {
          if (($c->aviso ?? '') == "4") { // Uso estricto del Aviso Tipo 4
            $destinatariosCliente .= $c->correo . ", ";
          }
        }
      }
    }

    $para = $esTest ? $correosAdmin : ($destinatariosCliente . $correosAdmin);
    $asunto = ($esTest ? '[TEST] ' : '') . 'AVISO ANULACIÓN DUS: ' . $auxDus . " | " . $auxExportador;

    try {
      $this->graphService->sendMail($fromEmail, $asunto, $aux_cuerpo, $para);
      $this->logToFile("AVISO ANULACIÓN ENVIADO EXITOSAMENTE a $para");
      return "SI";
    } catch (\Exception $e) {
      $this->logToFile("AVISO ANULACIÓN ERROR: " . $e->getMessage());
      return "NO2";
    }
  }

  /**
   * Procesa el aviso de Roleo de Instructivo (Cambio de OT/Nave)
   */
  public function ejecutarAvisoRoleoDus($datos)
  {
    $id = $datos["id"] ?? "";
    $origen = $datos["origen"] ?? null;
    $destino = $datos["destino"] ?? null;

    $this->logToFile("DEBUG AVISO ROLEO DUS: Iniciando para ID=$id");

    if (!$origen || !$destino) {
      $this->logToFile("AVISO ROLEO: Error, faltan datos de origen o destino para ID $id.");
      return "NO";
    }

    // 1. Obtener correos base de administración para avisos tipo 8 (Roleo)
    $detCorreosBase = ModeloAvisos::showcorreostipoaviso("clientes", "8");
    if (empty($detCorreosBase)) {
      $detCorreosBase = ModeloAvisos::showcorreostipoaviso("clientes", "4"); // Fallback a Anulación
    }
    $correosAdmin = $detCorreosBase[0]->correo ?? "mpereira@mih.cl";

    return $this->notificarRoleoDus($id, $origen, $destino, $correosAdmin);
  }

  /**
   * Genera el cuerpo del correo de Roleo y lo envía
   */
  private function notificarRoleoDus($id, $origen, $destino, $correosAdmin)
  {
    $templateDir = dirname(__DIR__) . '/templates/';
    $fromEmail = getenv('MS_GRAPH_USER_ID') ?: 'avisos@mih.cl';

    // Variables para el template
    $auxId = $id;
    $auxCliente = $origen["cliente"] ?? "S/I";

    $auxOtOrigen = $origen["ot_origen"] ?? "S/I";
    $auxNaveOrigen = $origen["nave_origen"] ?? "S/I";
    $auxManifOrigen = $origen["manifiesto_origen"] ?? "S/I";

    $auxOtDestino = $destino["ot_destino"] ?? "S/I";
    $auxNaveDestino = $destino["nave_destino"] ?? "S/I";
    $auxManifDestino = $destino["manifiesto_destino"] ?? "S/I";

    // Cargar template
    ob_start();
    include $templateDir . 'email_roleodus.php';
    $aux_cuerpo = ob_get_clean();

    // Obtener correos de clientes asociados al instructivo (Mismo criterio que Aviso 3)
    $destinatariosCliente = "";
    $infoExportador = ModeloDus::showInsT("dus_exportador", $id);
    $auxRut = $infoExportador->rutexportador ?? "";

    if ($auxRut != "") {
      $configCorreos = ModeloDus::showCorreo("clientes", $auxRut);
      if (!empty($configCorreos)) {
        foreach ($configCorreos as $c) {
          if (($c->aviso ?? '') == "8") { // Filtro para Aviso 8: Roleo
            $destinatariosCliente .= $c->correo . ", ";
          }
        }
      }
    }

    $para = $destinatariosCliente . $correosAdmin;
    $asunto = 'AVISO CAMBIO DE NAVE / ROLEO DUS: ' . $auxId . " | " . $auxCliente;

    try {
      $this->graphService->sendMail($fromEmail, $asunto, $aux_cuerpo, $para);
      $this->logToFile("AVISO ROLEO ENVIADO: $para");
      return "SI";
    } catch (\Exception $e) {
      $this->logToFile("AVISO ROLEO ERROR: " . $e->getMessage());
      return "NO2";
    }
  }

  /**
   * Ejecuta el flujo de notificación para una Solicitud de Pago (Aviso 7).
   * Soporta modo real y modo prueba.
   */
  private function ejecutarAvisoSolicitudPago($datos, $isTest = false)
  {
    $auxid = $datos["indice"] ?? "";
    $auxestado = $datos["estado"] ?? "";
    $fromEmail = getenv('MS_GRAPH_USER_ID') ?: 'avisos@mih.cl';
    $templateDir = dirname(__DIR__) . '/templates/';
    $avisoType = "7";

    try {
      $this->logToFile("DEBUG AVISO 7 (PAGO): Iniciando para ID=$auxid, Estado=$auxestado, Test=" . ($isTest ? 'SI' : 'NO'));

      // Solo oficializar en base de datos si NO es una prueba
      if (!$isTest) {
        $fechaActual = date('Y-m-d');
        ModeloAvisos::oficializarSolicitud($auxid, $auxestado, $fechaActual);
      }

      $detsolicitud = ModeloAvisos::showSolicitud("solicitudesdepago", $auxid);
      if (empty($detsolicitud)) {
        $this->logToFile("AVISO 7 ERROR: Solicitud $auxid no encontrada.");
        return "NO";
      }

      $valuesol = $detsolicitud[0];

      // Variables base de la solicitud
      $auxId = \App\Services\PrefixDictionary::PAGO_EXPORTACION . "-" . $valuesol->id;
      $auxRutCliente = !empty($valuesol->rutcliente) ? $valuesol->rutcliente : $valuesol->rutexportador;

      // Construcción del asunto y cabecera
      $prefix = $isTest ? "[TEST] " : "";
      $auxcabd = sprintf(
        "%s%s-%s %s - %s",
        $prefix,
        $valuesol->nombreproveedor,
        $valuesol->rutproveedor,
        $valuesol->nombreservicio,
        ($valuesol->nombretiposervicio ?? "")
      );

      // Mapeo de variables (Formateo Profesional)
      $auxPuertoembarque = $valuesol->nombrepuerto;
      $auxBooking         = $valuesol->booking;
      $auxNombrenave      = $valuesol->motonave;
      $auxCliente         = $valuesol->cliente;
      $auxInstructivo     = $valuesol->instructivo;
      if (!empty($auxInstructivo)) {
          $auxInstructivo = str_replace(
              \App\Services\PrefixDictionary::EXPEDIENTE_EXPORTACION, 
              \App\Services\PrefixDictionary::EXPEDIENTE_EXPORTACION . "-", 
              $auxInstructivo
          );
      }
      $auxTipooperacion   = strtoupper($valuesol->nombretipooperacion ?? 'EXPORTACION');
      $auxOT              = $valuesol->ot;
      $auxCantidad        = $valuesol->cantidad;
      $auxMonto           = "$" . number_format((float)$valuesol->monto, 0, ',', '.');
      $auxProveedor       = $valuesol->nombreproveedor . " " .  $valuesol->rutproveedor;
      $auxBanco           = $valuesol->nombrebanco;
      $auxTipoCuenta      = $valuesol->nombretipocuenta;
      $auxNumeroCuenta    = $valuesol->numerocuenta;
      $auxEmailProveedor  = $valuesol->correo;
      $auxNotas           = $valuesol->obs;
      $auxUsuario         = $valuesol->nombreusuario;
      $auxServicio        = $valuesol->nombreservicio . " - " . $valuesol->nombretiposervicio;
      $auxReferencia      = $valuesol->referencia;
      $auxfechacreacion   = !empty($valuesol->fechacreacion) ? $valuesol->fechacreacion : date('d-m-Y');
      $auxfechapagado     = ($valuesol->estado == "4" && !empty($valuesol->fechapagado)) ? $valuesol->fechapagado : "POR PAGAR";
      $auxEstado          = ($valuesol->estado == "4") ? "PAGADO" : "POR PAGAR";
      // Broker (despachador aduanero) registrado en el instructivo DUS
      $auxNombrebroker    = $valuesol->nombrebroker ?? "";

      // Selección de Template (Anulación vs Estándar)
      $templateFile = ($auxestado == "3") ? 'email_anulacion_solicitudpago.php' : 'email_solicitudespago.php';
      include $templateDir . $templateFile;

      // Adjuntos
      $attachments = [];
      $detadjunto = ModeloAvisos::showAdjunto("solicitudesdepago_adjunto", $auxid);
      foreach ($detadjunto as $adj) {
        $file_path = "../client1/solicitudesdepago/" . $auxid . "/" . $adj->ruta;
        $item = $this->graphService->formatAttachment($file_path, $adj->ruta);
        if ($item) $attachments[] = $item;
      }

      // --- Gestión de Destinatarios Unificada ---
      $destinatarios = [];

      // Email del usuario autenticado (Siempre recibe en modo Real y Test)
      $token = $this->validar_token();
      $emailAutenticado = Token::obtener_atributo_token($token, 'email_usuario');
      if ($emailAutenticado && strpos($emailAutenticado, '@') !== false) {
          $destinatarios[] = trim($emailAutenticado);
      }

      if (!$isTest) {
        // Añadir proveedor si existe
        if (!empty($auxEmailProveedor) && strpos($auxEmailProveedor, '@') !== false) {
            $destinatarios[] = trim($auxEmailProveedor);
        }

        // Si no es prueba, añadir destinatarios reales
        $configCorreos = ModeloAvisos::showCorreo("clientes", $auxRutCliente);
        if (!empty($configCorreos)) {
          foreach ($configCorreos as $c) {
            if (($c->aviso ?? "") == $avisoType && !empty($c->correo)) {
              $destinatarios[] = trim($c->correo);
            }
          }
        }

        $detB = ModeloAvisos::showcorreostipoaviso("clientes", $avisoType);
        if (!empty($detB[0]->correo)) {
          $destinatarios[] = trim($detB[0]->correo);
        }

        // Regla de Tesorería (Solo si NO es pago final/comprobante)
        if ($auxestado != "4") {
          $destinatarios[] = "tesoreria@mih.cl";
        }
      }

      $para = implode(", ", array_unique(array_filter($destinatarios)));
      
      if (empty($para)) {
          $this->logToFile("AVISO 7 ERROR: No hay destinatarios válidos.");
          return "NO2 - Error interno: No hay destinatarios válidos";
      }
      
      $asunto = "AVISO SOLICITUD DE PAGO $auxId $auxcabd";

      // Envío Final
      $this->graphService->sendMail($fromEmail, $asunto, $aux_cuerpo, $para, $attachments);
      $this->logToFile("AVISO 7 " . ($isTest ? '[TEST] ' : '') . "ENVIADO A: $para");

      return "SI";
    } catch (\Throwable $e) {
      $this->logToFile("AVISO 7 CRITICAL ERROR: " . $e->getMessage() . " en " . $e->getFile() . ":" . $e->getLine());
      return "NO2";
    }
  }

  /**
   * Ejecuta el flujo de prueba para la Solicitud de Pago (Aviso 7 TEST).
   */
  private function ejecutarAvisoSolicitudPagoTest($datos)
  {
    return $this->ejecutarAvisoSolicitudPago($datos, true);
  }
  /**
   * Ejecuta el flujo de notificación para una Reversa de Pago.
   */
  private function ejecutarAvisoReversa($datos)
  {
    $auxid = $datos["id_solicitud_pago"] ?? "";
    $fromEmail = getenv('MS_GRAPH_USER_ID') ?: 'avisos@mih.cl';
    $templateDir = dirname(__DIR__) . '/templates/';

    try {
      $this->logToFile("DEBUG AVISO REVERSA: Iniciando para ID=$auxid");

      $detsolicitud = ModeloAvisos::showSolicitud("solicitudesdepago", $auxid);
      if (empty($detsolicitud)) {
        $this->logToFile("AVISO REVERSA ERROR: Solicitud $auxid no encontrada.");
        return "NO";
      }

      $valuesol = $detsolicitud[0];
      $para = $valuesol->correo;

      if (empty($para)) {
        $this->logToFile("AVISO REVERSA ERROR: No hay correo destinatario para ID $auxid");
        return "NO";
      }

      $asunto = "AVISO DE AJUSTE / REVERSA: " . $valuesol->nombreproveedor . " - OT " . ($valuesol->ot ?? 'N/A');

      ob_start();
      include $templateDir . 'email_reversa_solicitudpago.php';
      $aux_cuerpo = ob_get_clean();

      $this->graphService->sendMail($fromEmail, $asunto, $aux_cuerpo, $para);
      $this->logToFile("AVISO REVERSA ENVIADO: $para");
      return "SI";
    } catch (\Exception $e) {
      $this->logToFile("AVISO REVERSA ERROR: " . $e->getMessage());
      return "NO2";
    }
  }

  /**
   * Ejecuta el flujo de notificación para una Solicitud de Pago de Importación (Aviso 7_impo).
   */
  private function ejecutarAvisoSolicitudPagoImpo($datos, $isTest = false)
  {
    $auxid = $datos["indice"] ?? "";
    $auxestado = $datos["estado"] ?? "";
    $fromEmail = getenv('MS_GRAPH_USER_ID') ?: 'avisos@mih.cl';
    $templateDir = dirname(__DIR__) . '/templates/';
    $avisoType = "9"; // Aviso 9 para clientes (Importación Solicitud de Pago)

    try {
      $this->logToFile("DEBUG AVISO 9 (PAGO IMPORTACION): Iniciando para ID=$auxid, Estado=$auxestado, Test=" . ($isTest ? 'SI' : 'NO'));

      // Requerir el modelo de importacion pago
      require_once "modelo/impo_solicitud_pago.modelo.php";

      $valuesol = ModeloImpoSolicitudPago::showConDetalles($auxid);
      if (empty($valuesol)) {
        $this->logToFile("AVISO 9 ERROR: Solicitud $auxid no encontrada.");
        return "NO";
      }

      // Variables base de la solicitud
      require_once "app/Services/PrefixDictionary.php";
      $auxId = \App\Services\PrefixDictionary::PAGO_IMPORTACION . "-" . $valuesol["id"];
      $auxRutCliente = !empty($valuesol["rut_cliente"]) ? $valuesol["rut_cliente"] : "";

      // Construcción del asunto y cabecera
      $prefix = $isTest ? "[TEST] " : "";
      $auxcabd = sprintf(
        "%s%s-%s %s",
        $prefix,
        $valuesol["nombre_proveedor"],
        $valuesol["rut_proveedor"],
        $valuesol["nombre_servicio"]
      );

      // Mapeo de variables (Formateo Profesional)
      $auxExpediente      = $valuesol["codigo_expediente"] ?? "N/A";
      if ($auxExpediente !== "N/A") {
          $auxExpediente = str_replace(
              \App\Services\PrefixDictionary::EXPEDIENTE_IMPORTACION, 
              \App\Services\PrefixDictionary::EXPEDIENTE_IMPORTACION . "-", 
              $auxExpediente
          );
      }
      $auxEta             = $valuesol["eta_fecha"] ?? "N/A";
      $auxCliente         = $valuesol["nombre_cliente"] ?? "N/A";
      $auxTipooperacion   = 'IMPORTACION';
      $auxCantidad        = isset($valuesol["cantidad"]) ? (int)$valuesol["cantidad"] : 0;
      $auxMonto           = "$" . number_format((float)$valuesol["monto"], 0, ',', '.');
      $auxProveedor       = $valuesol["nombre_proveedor"] . " " .  $valuesol["rut_proveedor"];
      $auxBanco           = $valuesol["nombre_banco"];
      $auxTipoCuenta      = $valuesol["nombre_tipocuenta"];
      $auxNumeroCuenta    = $valuesol["numero_cuenta"];
      $auxEmailProveedor  = $valuesol["correo_proveedor"];
      $auxNotas           = $valuesol["observaciones"] ?? "";
      
      // Obtener nombre de usuario
      $auxUsuario = "Sistema";
      if (!empty($valuesol["usuario_creacion"])) {
          require_once "modelo/usuarios.modelo.php";
          $usuarioInfo = ModeloUsuarios::show("usuarios", $valuesol["usuario_creacion"]);
          if (!empty($usuarioInfo)) {
              $auxUsuario = $usuarioInfo[0]->nombre;
          }
      }

      $auxServicio        = $valuesol["nombre_servicio"];
      $auxDocumentoTransporte = "N/A"; // Podría obtenerse cruzando con el expediente
      $auxNumeroDI        = "N/A"; // También del expediente
      
      // Buscar información del expediente
      require_once "modelo/importacion.modelo.php";
      if (!empty($valuesol["impo_expediente_id"])) {
          $exp = ModeloImportacion::show("impo_expediente", $valuesol["impo_expediente_id"]);
          if (!empty($exp)) {
              $auxDocumentoTransporte = $exp[0]["numero_documento_transporte"] ?? "N/A";
              $auxNumeroDI = $exp[0]["numero_di"] ?? "N/A";
          }
      }

      $auxfechacreacion   = !empty($valuesol["fecha_creacion"]) ? date('d-m-Y', strtotime($valuesol["fecha_creacion"])) : date('d-m-Y');
      $auxfechapagado     = ($valuesol["estado"] == "4" && !empty($valuesol["fecha_pagado"])) ? date('d-m-Y', strtotime($valuesol["fecha_pagado"])) : "POR PAGAR";
      $auxEstado          = ($valuesol["estado"] == "4") ? "PAGADO" : (($valuesol["estado"] == "3") ? "ANULADO" : (($valuesol["estado"] == "2") ? "PENDIENTE" : "POR PAGAR"));
      $auxFecha           = date('d-m-Y');

      // Selección de Template (Anulación vs Estándar)
      $templateFile = ($auxestado == "3") ? 'email_anulacion_solicitudpago.php' : 'email_solicitudespago_impo.php';
      
      // Si se usa anulación, hay variables que el template antiguo espera
      $auxOT = "Exp. " . $auxExpediente;
      $auxInstructivo = "";
      $auxBooking = "";
      $auxNombrenave = "";
      $auxReferencia = "";
      $auxNombrebroker = "";
      $auxPuertoembarque = "";

      include $templateDir . $templateFile;

      // Adjuntos: Asumiendo que pueden existir adjuntos en un directorio especifico para impo
      // O si se guardan en la misma tabla de adjuntos, se adaptaria aqui
      $attachments = [];
      require_once "modelo/impo_solicitud_pago.modelo.php";
      $docs = ModeloImpoSolicitudPago::obtenerDocumentos($auxid);
      if (!empty($docs)) {
          foreach ($docs as $doc) {
              if (file_exists($doc->ruta_archivo)) {
                  $item = $this->graphService->formatAttachment($doc->ruta_archivo, basename($doc->ruta_archivo));
                  if ($item) $attachments[] = $item;
              }
          }
      }

      // --- Gestión de Destinatarios Unificada ---
      $destinatarios = [];

      // Email del usuario autenticado (Siempre recibe en modo Real y Test)
      $token = $this->validar_token();
      $emailAutenticado = Token::obtener_atributo_token($token, 'email_usuario');
      if ($emailAutenticado && strpos($emailAutenticado, '@') !== false) {
          $destinatarios[] = trim($emailAutenticado);
      }

      if (!$isTest) {
        // Añadir proveedor si existe
        if (!empty($auxEmailProveedor) && strpos($auxEmailProveedor, '@') !== false) {
            $destinatarios[] = trim($auxEmailProveedor);
        }

        // Si no es prueba, añadir destinatarios reales
        if (!empty($auxRutCliente)) {
            $configCorreos = ModeloAvisos::showCorreo("clientes", $auxRutCliente);
            if (!empty($configCorreos)) {
            foreach ($configCorreos as $c) {
                if (($c->aviso ?? "") == $avisoType && !empty($c->correo)) {
                $destinatarios[] = trim($c->correo);
                }
            }
            }
        }

        $detB = ModeloAvisos::showcorreostipoaviso("clientes", $avisoType);
        if (!empty($detB[0]->correo)) {
          $destinatarios[] = trim($detB[0]->correo);
        }

        // Regla de Tesorería (Solo si NO es pago final/comprobante)
        if ($auxestado != "4") {
          $destinatarios[] = "tesoreria@mih.cl";
        }
      }

      $para = implode(", ", array_unique(array_filter($destinatarios)));
      
      if (empty($para)) {
          $this->logToFile("AVISO 9 ERROR: No hay destinatarios válidos.");
          return "NO2 - Error interno: No hay destinatarios válidos";
      }

      $asunto = "AVISO SOLICITUD DE PAGO IMP $auxId $auxcabd";

      // Envío Final
      $this->graphService->sendMail($fromEmail, $asunto, $aux_cuerpo, $para, $attachments);
      $this->logToFile("AVISO 9 " . ($isTest ? '[TEST] ' : '') . "ENVIADO A: $para");

      return "SI";
    } catch (\Throwable $e) {
      $this->logToFile("AVISO 9 CRITICAL ERROR: " . $e->getMessage() . " en " . $e->getFile() . ":" . $e->getLine());
      return "NO2 - Error interno: " . $e->getMessage() . " en " . basename($e->getFile()) . ":" . $e->getLine();
    }
  }

  private function ejecutarAvisoSolicitudPagoImpoTest($datos)
  {
    return $this->ejecutarAvisoSolicitudPagoImpo($datos, true);
  }

  /**
   * Ejecuta el proceso de Aviso de DUS Pendientes por Legalizar (Aviso Tipo 10)
   * 
   * @param array $datos Datos del aviso
   * @return string Respuesta del proceso ("SI", "YA_ENVIADO" o "NO_PENDIENTES")
   */
  private function ejecutarAvisoLegalizacionesPendientes($datos)
  {
    $this->logToFile("INICIO AVISO 10: Legalizaciones Pendientes");
    $resultado = "SI";

    try {
      // 1. Verificar si ya se envió hoy una notificación de aviso 10 para evitar spam
      $forceSend = isset($datos['force_send']) && ($datos['force_send'] === 'true' || $datos['force_send'] === true || $datos['force_send'] === 1 || $datos['force_send'] === '1');

      if (!$forceSend) {
          $db = Conexion::conectar();
          $stmtCheck = $db->prepare("SELECT id FROM log WHERE tipo = 'correos_graph' AND DATE(fecha) = CURDATE() AND despues LIKE '%\"aviso\":\"10\"%' LIMIT 1");
          $stmtCheck->execute();
          $alreadySent = $stmtCheck->fetch();
          $stmtCheck->closeCursor();
          $stmtCheck = null;

          if ($alreadySent) {
            $this->logToFile("AVISO 10: Ya se envió una notificación de legalizaciones pendientes hoy. Omitiendo envío.");
            return "YA_ENVIADO";
          }
      }

      // 2. Obtener correos de administración para este tipo de aviso (Aviso 10)
      $detCorreosBase = ModeloAvisos::showcorreostipoaviso("clientes", "10");
      $correosAdmin = $detCorreosBase[0]->correo ?? "";

      if (empty($correosAdmin)) {
        $this->logToFile("AVISO 10: No hay destinatarios configurados en la base para el aviso 10. Usando fallback.");
        $correosAdmin = "mpereira@mih.cl"; // Fallback de seguridad
      }

      // Si es un re-envío forzado, por ahora enviamos únicamente a mpereira@mih.cl para pruebas
      if ($forceSend) {
        $correosAdmin = "mpereira@mih.cl";
      }

      // 3. Obtener DUS pendientes de legalización
      $pendientes = ModeloAvisos::obtenerDUSPendientesLegalizar();
      if (empty($pendientes)) {
        $this->logToFile("AVISO 10: No existen DUS pendientes con plazo <= 10 días.");
        return "NO_PENDIENTES";
      }

      // 4. Formatear la tabla de itinerario/lista en el email
      $auxFilas = "";
      foreach ($pendientes as $p) {
        $dias = (int)$p->DiasPorVencer;
        $diasTexto = $dias < 0 ? "Vencido hace " . abs($dias) . "d" : ($dias == 0 ? "Vence Hoy" : "Quedan " . $dias . "d");
        $colorDias = $dias <= 5 ? "#d9534f" : "#f0ad4e"; // rojo o naranja

        $otTexto = htmlspecialchars($p->OT ?: '-');
        $instructivoTexto = htmlspecialchars($p->InstructivoID ?: '-');
        $prorrogaTexto = (isset($p->ProrrogaActiva) && $p->ProrrogaActiva == 1) ? 'Sí' : 'No';

        $auxFilas .= '<tr>
          <td style="padding:10px; border:1px solid #ccc; text-align:left;">' . htmlspecialchars($p->DUS ?: 'S/N') . '</td>
          <td style="padding:10px; border:1px solid #ccc; text-align:left;">' . htmlspecialchars($p->NombreCliente ?: 'SIN ASIGNAR') . '</td>
          <td style="padding:10px; border:1px solid #ccc; text-align:left;">' . $otTexto . '</td>
          <td style="padding:10px; border:1px solid #ccc; text-align:left;">' . $instructivoTexto . '</td>
          <td style="padding:10px; border:1px solid #ccc; text-align:left;">' . $prorrogaTexto . '</td>
          <td style="padding:10px; border:1px solid #ccc; text-align:left;">' . ($p->FechaAceptacion ? date("d-m-Y", strtotime($p->FechaAceptacion)) : '-') . '</td>
          <td style="padding:10px; border:1px solid #ccc; text-align:left; font-weight:bold; color:' . $colorDias . ';">' . $diasTexto . '</td>
        </tr>';
      }

      $templateDir = dirname(__DIR__) . '/templates/';
      $fromEmail = getenv('MS_GRAPH_USER_ID') ?: 'avisos@mih.cl';

      // 5. Cargar plantilla de correo
      include $templateDir . 'email_legalizaciones_pendientes.php'; // Define $aux_cuerpo

      $asunto = 'Aviso de DUS Pendientes por Legalizar - MIH';
      if (isset($datos['is_test']) && $datos['is_test']) {
        $asunto = '[PRUEBA] ' . $asunto;
      }

      $this->graphService->sendMail($fromEmail, $asunto, $aux_cuerpo, $correosAdmin);
      $this->logToFile("AVISO 10: Correo enviado a: $correosAdmin");

      // 6. Registrar log de envío para el control diario
      $this->registrarLog([
        "asunto" => $asunto,
        "aviso" => "10",
        "usuario" => $datos["usuario"] ?? "Sistema"
      ]);

    } catch (\Throwable $t) {
      $this->logToFile("AVISO 10 ERROR FATAL: " . $t->getMessage() . " en " . $t->getFile() . ":" . $t->getLine());
      $resultado = "NO_ERROR";
    }

    return $resultado;
  }
}
