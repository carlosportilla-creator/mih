<?php

/**
 * Clase ServiciosAduana
 * 
 * Clase principal para la interacción con los servicios web de Aduana.
 * Maneja el envío y recepción de documentos SOAP para procesos como RecibeDUS y ConsultaDUS.
 */
class ServiciosAduana
{
  private $custom_user;
  private $custom_pass;

  public function __construct($custom_user = null, $custom_pass = null)
  {
    $this->custom_user = $custom_user;
    $this->custom_pass = $custom_pass;
  }

  /**
   * Registra en una bitácora la operación SOAP realizada, sanitizando credenciales.
   * Cumple con reglas de sandbox y no almacena XML crudo.
   * 
   * @param string $operacion 'recibe' o 'consulta'
   * @param string $endpoint URL del endpoint
   * @param string $tipo_envio 'AT', 'LEG', 'ACL', 'ACLEG'
   * @param float $tiempo_respuesta Tiempo en segundos que tardó la llamada.
   * @param string $resultado 'SUCCESS' o 'ERROR'
   * @param string|int $codigo_respuesta Código de respuesta de la aduana o error.
   * @param string $instructivo_id ID del instructivo para trazabilidad (opcional).
   */
  public static function registrarLog($operacion, $endpoint, $tipo_envio, $tiempo_respuesta, $resultado, $codigo_respuesta, $instructivo_id = "")
  {
    $log_dir = __DIR__ . '/../logs';
    if (!is_dir($log_dir)) {
      mkdir($log_dir, 0755, true);
    }
    $log_file = $log_dir . '/aduana_webservice.log';
    $fecha = date('Y-m-d H:i:s');

    $mensaje = sprintf(
      "[%s] EP: %s | TIPO: %s | RESP: %.4fs | ESTADO: %s | COD: %s | INST: %s | USUARIO: ***masked***\n",
      $fecha,
      $endpoint,
      $tipo_envio,
      $tiempo_respuesta,
      $resultado,
      $codigo_respuesta,
      !empty($instructivo_id) ? $instructivo_id : "N/A"
    );

    error_log($mensaje, 3, $log_file);
  }

  /**
   * Obtiene la configuración del servicio aduana según el ambiente (Producción o Testing/Sandbox).
   * 
   * @param string $tipo 'recibe' o 'consulta'
   * @return array Con claves: 'url', 'usuario', 'password'
   */
  private function obt_config_servicio($tipo)
  {
    $is_sandbox = false;

    // 1. Detección por URL_BASE
    if (defined('URL_BASE')) {
      $url_base = URL_BASE;
      if (str_contains($url_base, 'localhost') || str_contains($url_base, '127.0.0.1') || str_contains($url_base, 'test') || str_contains($url_base, 'staging')) {
        $is_sandbox = true;
      }
    }

    // 2. Detección por variable de entorno específica si existe
    if (isset($_ENV['ADUANA_ENV'])) {
      $is_sandbox = (strtolower($_ENV['ADUANA_ENV']) === 'testing' || strtolower($_ENV['ADUANA_ENV']) === 'sandbox');
    }

    if ($is_sandbox) {
      $url = $_ENV['ADUANA_TESTING_WS_' . ($tipo === 'recibe' ? 'RECIBE' : 'CONSULTA') . '_DUS']
        ?? $_ENV['URL_WS_' . ($tipo === 'recibe' ? 'RECIBE' : 'CONSULTA') . '_DUS_ADUANA']
        ?? null;
      $usuario = $_ENV['ADUANA_TESTING_USUARIO'] ?? $_ENV['USUARIO_ADUANA'] ?? '';
      $password = $_ENV['ADUANA_TESTING_PASSWORD'] ?? $_ENV['PASSWORD_ADUANA'] ?? '';
    } else {
      $url = $_ENV['ADUANA_PROD_WS_' . ($tipo === 'recibe' ? 'RECIBE' : 'CONSULTA') . '_DUS']
        ?? $_ENV['URL_WS_' . ($tipo === 'recibe' ? 'RECIBE' : 'CONSULTA') . '_DUS_ADUANA']
        ?? null;
      // Credenciales inyectadas dinámicamente desde BD para producción (obligatorias)
      $usuario = $this->custom_user;
      $password = $this->custom_pass;
    }

    return [
      'url' => $url,
      'usuario' => $usuario,
      'password' => $password
    ];
  }

  /**
   * Envía un documento DUS al servicio de recepción de Aduana.
   * 
   * @param string $txt_xml_datos XML SOAP completo con el DUS a enviar.
   * @param string $instructivo_id ID del instructivo para trazabilidad (opcional).
   * @return array Estructura estandarizada con claves: "cd_error" (int), "txt_error" (string), "respuesta" (array).
   */
  public function recibe_dus($txt_xml_datos, $instructivo_id = "")
  {
    if (defined('DUS_TEST_MODE') && DUS_TEST_MODE === true) {
      return array(
        "cd_error" => 0,
        "txt_error" => "OK",
        "respuesta" => array(
          "codigo" => 0,
          "descripcion" => "Aceptado (MOCK TESTING)",
          "numeroInterno" => "1444"
        )
      );
    }

    $config = $this->obt_config_servicio('recibe');
    $url = $config['url'];
    if (!$url) {
      return ["cd_error" => -1, "txt_error" => "Error: URL de servicio recibe DUS no definida", "respuesta" => []];
    }

    // Obtener TipoEnvio del XML
    preg_match('/<elem:TipoEnvio>(.*?)<\/elem:TipoEnvio>/', $txt_xml_datos, $matches);
    $tipo_envio = $matches[1] ?? 'AT';

    $start_time = microtime(true);
    $resp = $this->llamada_soap($url, $txt_xml_datos, $config['usuario'], $config['password']);
    $end_time = microtime(true);
    $tiempo_respuesta = $end_time - $start_time;

    if ($resp["error"]) {
      self::registrarLog('recibe', $url, $tipo_envio, $tiempo_respuesta, 'ERROR', $resp["error"], $instructivo_id);

      $resp = array(
        "cd_error" => -1,
        "txt_error" => "Error en llamada a WS Aduana (RecibeDUS) [" . $resp["error"] . "]",
        "respuesta" => []
      );
      return $resp;
    } else {
      try {
        $xml_obj = @simplexml_load_string($resp["resp"]);
        if ($xml_obj !== false) {
          $xml_obj->registerXPathNamespace('soapenv', 'http://schemas.xmlsoap.org/soap/envelope/');
          $xml_obj->registerXPathNamespace('soap', 'http://schemas.xmlsoap.org/soap/envelope/');
          $body = @$xml_obj->xpath('//soap:Body')[0] ?? @$xml_obj->xpath('//soapenv:Body')[0];
          if ($body) {
            $xml = $body->asXML();
          } else {
            $xml = $resp["resp"];
          }
        } else {
          $xml = $resp["resp"];
        }
      } catch (Exception $e) {
        $xml = $resp["resp"];
      }

      $arr_resp = $this->obt_arreglo_respuesta($xml);

      $codigo_respuesta = $arr_resp['Codigo'] ?? ($arr_resp['codigo'] ?? 'N/A');
      $resultado_log = ($codigo_respuesta == 0) ? "SUCCESS" : "ERROR";

      self::registrarLog('recibe', $url, $tipo_envio, $tiempo_respuesta, $resultado_log, $codigo_respuesta, $instructivo_id);

      $resp = array(
        "cd_error" => 0,
        "txt_error" => "OK",
        "respuesta" => $arr_resp
      );
      return $resp;
    }
  }

  /**
   * Consulta el estado de un DUS previamente enviado.
   * Incluye lógica de reintento automático en caso de respuesta vacía inicial.
   * 
   * @param string $txt_xml_datos XML SOAP consulta generado por ConsultaDUS::obt_xml.
   * @param string $instructivo_id ID del instructivo para trazabilidad (opcional).
   * @return array Estructura estandarizada con claves: "cd_error" (int), "txt_error" (string), "respuesta" (array).
   */
  public function consulta_dus($txt_xml_datos, $instructivo_id = "")
  {
    if (defined('DUS_TEST_MODE') && DUS_TEST_MODE === true) {
      return array(
        "cd_error" => 0,
        "txt_error" => "OK",
        "respuesta" => array(
          "codigo" => 0,
          "descripcion" => "Consulta exitosa (MOCK TESTING)",
          "estado" => "Aceptado"
        )
      );
    }

    $config = $this->obt_config_servicio('consulta');
    $url = $config['url'];
    if (!$url) {
      return ["cd_error" => -1, "txt_error" => "Error: URL de servicio consulta DUS no definida", "respuesta" => []];
    }

    // Obtener TipoEnvio
    preg_match('/<elem:TipoEnvio>(.*?)<\/elem:TipoEnvio>/', $txt_xml_datos, $matches);
    $tipo_envio = $matches[1] ?? 'AT';

    $start_time = microtime(true);
    $resp = $this->llamada_soap($url, $txt_xml_datos, $config['usuario'], $config['password']);
    $end_time = microtime(true);
    $tiempo_respuesta = $end_time - $start_time;

    if ($resp["error"]) {
      self::registrarLog('consulta', $url, $tipo_envio, $tiempo_respuesta, 'ERROR', $resp["error"], $instructivo_id);

      $resp = array(
        "cd_error" => -1,
        "txt_error" => "Error en llamada a WS Aduana (ConsultaDUS) [" . $resp["error"] . "]",
        "respuesta" => []
      );
      return $resp;
    } else {
      try {
        $xml_obj = @simplexml_load_string($resp["resp"]);
        if ($xml_obj !== false) {
          $xml_obj->registerXPathNamespace('soapenv', 'http://schemas.xmlsoap.org/soap/envelope/');
          $xml_obj->registerXPathNamespace('soap', 'http://schemas.xmlsoap.org/soap/envelope/');
          $body = @$xml_obj->xpath('//soap:Body')[0] ?? @$xml_obj->xpath('//soapenv:Body')[0];
          if ($body) {
            $xml = $body->asXML();
          } else {
            $xml = $resp["resp"];
          }
        } else {
          $xml = $resp["resp"];
        }
      } catch (Exception $e) {
        $xml = $resp["resp"];
      }

      $arr_resp = $this->obt_arreglo_respuesta($xml);

      if (count($arr_resp) == 0) {
        // REINTENTAR
        $start_time = microtime(true);
        $resp = $this->llamada_soap($url, $txt_xml_datos, $config['usuario'], $config['password']);
        $end_time = microtime(true);
        $tiempo_respuesta = $end_time - $start_time;

        if ($resp["error"]) {
          self::registrarLog('consulta', $url, $tipo_envio, $tiempo_respuesta, 'ERROR', $resp["error"] . " (reintento)", $instructivo_id);

          $resp = array(
            "cd_error" => -1,
            "txt_error" => "Error en llamada a WS Aduana (ConsultaDUS - reintento) [" . $resp["error"] . "]",
            "respuesta" => []
          );
          return $resp;
        } else {
          try {
            $xml_obj = @simplexml_load_string($resp["resp"]);
            if ($xml_obj !== false) {
              $xml_obj->registerXPathNamespace('soapenv', 'http://schemas.xmlsoap.org/soap/envelope/');
              $xml_obj->registerXPathNamespace('soap', 'http://schemas.xmlsoap.org/soap/envelope/');
              $body = @$xml_obj->xpath('//soap:Body')[0] ?? @$xml_obj->xpath('//soapenv:Body')[0];
              if ($body) {
                $xml = $body->asXML();
              } else {
                $xml = $resp["resp"];
              }
            } else {
              $xml = $resp["resp"];
            }
          } catch (Exception $e) {
            $xml = $resp["resp"];
          }
          $arr_resp = $this->obt_arreglo_respuesta($xml);

          $estado = $arr_resp['estado'] ?? ($arr_resp['Estado'] ?? 'N/A');
          self::registrarLog('consulta', $url, $tipo_envio, $tiempo_respuesta, 'SUCCESS', $estado . " (reintento)", $instructivo_id);

          $resp = array(
            "cd_error" => 0,
            "txt_error" => "OK",
            "respuesta" => $arr_resp
          );

          return $resp;
        }
      }

      $estado = $arr_resp['estado'] ?? ($arr_resp['Estado'] ?? 'N/A');
      self::registrarLog('consulta', $url, $tipo_envio, $tiempo_respuesta, 'SUCCESS', $estado, $instructivo_id);

      $resp = array(
        "cd_error" => 0,
        "txt_error" => "OK",
        "respuesta" => $arr_resp
      );

      return $resp;
    }
  }

  /**
   * Realiza la llamada HTTP POST al servicio SOAP de Aduana usando cURL.
   * Cuenta con reintento automático (máximo 1 reintento) y control de excepciones.
   * 
   * @param string $url_ws_aduana URL del servicio web objetivo.
   * @param string $txt_xml_datos Cuerpo del mensaje XML SOAP.
   * @param string $usuario Usuario de autenticación básica.
   * @param string $password Contraseña de autenticación básica.
   * @return array Resultado crudo con claves: "resp" (string respuesta) y "error" (string error curl).
   */
  private function llamada_soap($url_ws_aduana, $txt_xml_datos, $usuario, $password)
  {
    // Limpiar entidades HTML comunes que rompen el parser XML estricto de Aduana
    $txt_xml_datos = str_replace('&nbsp;', ' ', $txt_xml_datos);
    $intentos = 0;
    $max_intentos = 2; // Intento inicial + 1 reintento
    $last_error = null;

    while ($intentos < $max_intentos) {
      $intentos++;
      try {
        $curl = curl_init();
        if ($curl === false) {
          throw new Exception("No se pudo inicializar cURL");
        }

        curl_setopt_array($curl, array(
          CURLOPT_PORT => "80",
          CURLOPT_URL => $url_ws_aduana,
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_SSL_VERIFYPEER => true,
          CURLOPT_ENCODING => "",
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 15,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => "POST",
          CURLOPT_POSTFIELDS => $txt_xml_datos,
          CURLOPT_HTTPHEADER => array(
            "Content-Type: text/xml;charset=UTF-8",
            "SOAPAction: \"\""
          ),
        ));

        curl_setopt($curl, CURLOPT_USERPWD, $usuario . ":" . $password);

        $resp   = curl_exec($curl);
        $error  = curl_error($curl);
        curl_close($curl);

        if ($error) {
          throw new Exception($error);
        }

        return [
          "resp"  =>  $resp,
          "error" => null
        ];
      } catch (Exception $e) {
        $last_error = $e->getMessage();
        if ($intentos < $max_intentos) {
          // Pausa antes del reintento (500ms)
          usleep(500000);
        }
      }
    }

    return [
      "resp"  =>  null,
      "error" => $last_error
    ];
  }

  /**
   * Procesa la cadena XML de respuesta y la convierte en un arreglo asociativo.
   * Limpia los namespaces SOAP para facilitar la conversión a JSON y luego a Array.
   * 
   * @param string $xml Cadena XML de respuesta del servicio.
   * @return array Arreglo asociativo con los datos de la respuesta.
   */
  private function obt_arreglo_respuesta($xml)
  {
    $xml_string = $xml;
    $xml_string = str_replace("<?xml version=\"1.0\"?>", "", $xml_string);
    $xml_string = str_replace("<soapenv:Envelope xmlns:soapenv=\"http://schemas.xmlsoap.org/soap/envelope/\">", "", $xml_string);
    $xml_string = str_replace("<soapenv:Header/>", "", $xml_string);
    $xml_string = str_replace("<soapenv:Body>", "", $xml_string);
    $xml_string = str_replace("</soapenv:Body>", "", $xml_string);
    $xml_string = str_replace("</soapenv:Envelope>", "", $xml_string);

    $xml_string = preg_replace('/(<\/?)(soapenv:|soap:|env:|elem:)/i', '$1', $xml_string);
    $xml = @simplexml_load_string($xml_string);
    if ($xml === false) {
      return [];
    }
    $json = json_encode($xml);
    $array = json_decode($json, TRUE);

    return $array;
  }
}
