<?php

require_once "ControladorBase.php";
require_once "modelo/log.modelo.php";

class Log extends ControladorBase
{

  /*=============================================
	CREAR REGISTRO LOG
	=============================================*/

  public static function create($token, $tipo, $funcion, $antes, $despues)
  {
    $nombre     =  Token::obtener_atributo_token($token, 'nombre_usuario');
    $idusuario  =  Token::obtener_atributo_token($token, 'id');
    $ip  =  Token::obtener_atributo_token($token, 'ip');

    //  date_default_timezone_set('UTC');
    $fecha = date('Y-m-d H:i:s');
    $hora  = date('H:i:s');

    $create = ModeloLog::create("log", $nombre, $idusuario, $fecha, $hora, $tipo, $funcion, $antes, $despues, $ip);

    return $create;
  }


  /*=============================================
	MOSTRAR LOGS
	=============================================*/

  /*=============================================
	MOSTRAR LOGS (SOLO CREACION Y ACTUALIZACION)
	=============================================*/
  public function audit($params)
  {

    $token = $this->validar_token();
    $id_usuario = Token::obtener_atributo_token($token, 'id');
    $id_rol = Token::obtener_atributo_token($token, 'rol_usuario');

    $item = null;
    $valor = null;

    if ($id_rol != 1 && $id_rol != 2) {
      $item = "usuario";
      $valor = $id_usuario;
    }

    $logs = ModeloLog::mdlMostrarLogAudit("log", $item, $valor);

    $json = array(
      "status" => 200,
      "total" => count($logs),
      "detalle" => $logs
    );

    echo json_encode($json, true);
    return;
  }

  /*=============================================
	MOSTRAR LOGS (TODOS)
	=============================================*/

  public function index($params)
  {

    $token = $this->validar_token();
    $id_usuario = Token::obtener_atributo_token($token, 'id');
    $id_rol = Token::obtener_atributo_token($token, 'rol_usuario');
    $nombre_usuario = Token::obtener_atributo_token($token, 'nombre_usuario');

    $item = null;
    $valor = null;

    // Assuming id_rol 1 is Webmaster & Supervidor is id 2 (based on common practice). 
    if ($id_rol != 1 && $id_rol != 2) {
      $item = "usuario";
      $valor = $id_usuario;
    }

    $logs = ModeloLog::mdlMostrarLog("log", $item, $valor);

    $json = array(
      "status" => 200,
      "total" => count($logs),
      "detalle" => $logs
    );

    echo json_encode($json, true);
    return;
  }
}
