<?php
class Conexion
{
  static private $conexion = null;

  static public function conectar()
  {
    if (self::$conexion !== null) {
      return self::$conexion;
    }

    try {
      $dsn = "mysql:host=" . BD_HOST . ";dbname=" . BD_NAME;
      $opciones = array(
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"
      );
      self::$conexion = new PDO($dsn, BD_USER, BD_PASS, $opciones);
      return self::$conexion;
    } catch (PDOException $e) {
      // Manejo de errores en la conexión - Sanitizado
      $msg = "Error de conexión: " . $e->getMessage();

      // Loggear el error completo con fines de debugging internamente de forma segura
      $logPath = __DIR__ . '/../logs/debug_correos.log';
      file_put_contents($logPath, "[" . date("Y-m-d H:i:s") . "] CONEXION FATAL: " . $msg . "\n", FILE_APPEND);

      // Responder de forma controlada sin exponer detalles de la BD
      http_response_code(500);
      echo json_encode([
        "status" => 500,
        "detalle" => "Error interno del servidor. No se pudo establecer la conexión con la base de datos."
      ]);
      exit(); // Detiene la ejecución del script
    }
  }
}
