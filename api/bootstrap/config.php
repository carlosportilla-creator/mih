<?php

use Illuminate\Database\Capsule\Manager as Capsule;
use Illuminate\Events\Dispatcher;
use Illuminate\Container\Container;

/**
 * Inicialización de Eloquent ORM
 * 
 * Se separa del archivo config.php principal para evitar conflictos 
 * con el sistema legacy durante la fase de migración.
 */

// Se asume que config.php ya fue cargado o las variables de entorno están disponibles
if (!defined('BD_HOST')) {
    // Si no están definidas, intentamos cargar .env si no se ha hecho
    if (file_exists(__DIR__ . '/../.env')) {
        $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
        $dotenv->load();
    }
}

if (!defined('TOKEN_KEY')) {
    define('TOKEN_KEY', $_ENV['TOKEN_KEY'] ?? 'dummy_testing_key_for_local_testing');
}
if (!defined('TOKEN_EXP_TIME')) {
    define('TOKEN_EXP_TIME', (int)($_ENV['TOKEN_EXP_TIME'] ?? 86400));
}

$capsule = new Capsule;

// Detección automática de entorno de desarrollo local (Valet o localhost)
$isLocal = false;
if (isset($_SERVER['HTTP_HOST'])) {
    $host = $_SERVER['HTTP_HOST'];
    if (strpos($host, '.test') !== false || strpos($host, 'localhost') !== false || strpos($host, '127.0.0.1') !== false || $host === '::1') {
        $isLocal = true;
    }
}

$db_host = defined('BD_HOST') ? BD_HOST : ($_ENV['BD_HOST'] ?? 'localhost');
$db_name = defined('BD_NAME') ? BD_NAME : ($_ENV['BD_NAME'] ?? 'mihsystem_refactor_test');
$db_user = defined('BD_USER') ? BD_USER : ($_ENV['BD_USER'] ?? 'root');
$db_pass = defined('BD_PASS') ? BD_PASS : ($_ENV['BD_PASS'] ?? '');

// Si estamos en entorno local, forzar el aislamiento usando la base de datos de test
if ($isLocal && ($db_user === 'mihsystem_m1hsyst3m' || $db_user === 'root' || empty($db_user))) {
    $db_host = 'localhost';
    $db_name = 'mihsystem_refactor_test';
    $db_user = 'root';
    $db_pass = '';
}

$capsule->addConnection([
    'driver'    => 'mysql',
    'host'      => $db_host,
    'database'  => $db_name,
    'username'  => $db_user,
    'password'  => $db_pass,
    'charset'   => 'utf8',
    'collation' => 'utf8_unicode_ci',
    'prefix'    => '',
]);

// Configuraciones opcionales pero recomendadas
$capsule->setEventDispatcher(new Dispatcher(new Container));
$capsule->setAsGlobal();
$capsule->bootEloquent();

return $capsule;
