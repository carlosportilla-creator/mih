<?php
// './config.php'

date_default_timezone_set('America/Santiago');

require_once __DIR__ . '/vendor/autoload.php';

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Validar que las variables de entorno requeridas no estén vacías
$dotenv->required([
  'URL_BASE',
  'BD_HOST',
  'BD_NAME',
  'BD_USER'
])->notEmpty();

$dotenv->required([
  'BD_PASS'
]);

// Validación adicional de variables de entorno

// Valida que URL_BASE sea una URL válida
if (!filter_var($_ENV['URL_BASE'], FILTER_VALIDATE_URL)) {
  throw new Exception('La variable de entorno URL_BASE no es una URL válida.');
}

// Valida que BD_HOST sea un nombre de host o dirección IP válidos
if (
  !filter_var($_ENV['BD_HOST'], FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) &&
  !filter_var($_ENV['BD_HOST'], FILTER_VALIDATE_IP)
) {
  throw new Exception('La variable de entorno BD_HOST no es un nombre de host o dirección IP válida.');
}

// Valida que BD_NAME, BD_USER y BD_PASS no contengan caracteres inesperados (opcional)
if (!preg_match('/^[a-zA-Z0-9_]+$/', $_ENV['BD_NAME'])) {
  throw new Exception('La variable de entorno BD_NAME contiene caracteres no permitidos.');
}

if (!preg_match('/^[a-zA-Z0-9_]+$/', $_ENV['BD_USER'])) {
  throw new Exception('La variable de entorno BD_USER contiene caracteres no permitidos.');
}

// Puedes validar BD_PASS con una expresión regular más robusta o un criterio personalizado según tus necesidades

// Valida que TOKEN_EXP_TIME sea un número entero
if (!filter_var($_ENV['TOKEN_EXP_TIME'], FILTER_VALIDATE_INT)) {
  throw new Exception('La variable de entorno TOKEN_EXP_TIME no es un número entero válido.');
}

// Valida que PUERTO_CORREO sea un número de puerto válido
if (
  !filter_var($_ENV['PUERTO_CORREO'], FILTER_VALIDATE_INT) ||
  (int)$_ENV['PUERTO_CORREO'] < 1 || (int)$_ENV['PUERTO_CORREO'] > 65535
) {
  throw new Exception('La variable de entorno PUERTO_CORREO no es un número de puerto válido.');
}

// Definir las constantes después de validar
define("URL_BASE", $_ENV['URL_BASE']);
define("RUTA_CONTROLLERS", __DIR__ . "/" . $_ENV['RUTA_CONTROLLERS']);
define("BD_HOST", $_ENV['BD_HOST']);
define("BD_NAME", $_ENV['BD_NAME']);
define("BD_USER", $_ENV['BD_USER']);
define("BD_PASS", $_ENV['BD_PASS']);
define("KEY_PASS", $_ENV['KEY_PASS']);
define("TOKEN_KEY", $_ENV['TOKEN_KEY']);
define("TOKEN_EXP_TIME", $_ENV['TOKEN_EXP_TIME']);
define("USUARIO_ADUANA", $_ENV['USUARIO_ADUANA'] ?? '');
define("PASSWORD_ADUANA", $_ENV['PASSWORD_ADUANA'] ?? '');
define("URL_WS_RECIBE_DUS_ADUANA", $_ENV['URL_WS_RECIBE_DUS_ADUANA']);
define("URL_WS_CONSULTA_DUS_ADUANA", $_ENV['URL_WS_CONSULTA_DUS_ADUANA']);
define("USUARIO_CORREO", $_ENV['USUARIO_CORREO']);
define("HOST_CORREO", $_ENV['HOST_CORREO'] ?? '');
define("PASS_CORREO", $_ENV['PASS_CORREO']);
define("SERVIDOR_CORREO", $_ENV['SERVIDOR_CORREO']);
define("PUERTO_CORREO", $_ENV['PUERTO_CORREO']);
define("RUTA_DOC_DUS", $_ENV['RUTA_DOC_DUS']);
define("EMAIL_LOGO_URL", $_ENV['EMAIL_LOGO_URL'] ?? 'https://mihsystem.cl/assets/images/logo-mih.png');
