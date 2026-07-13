<?php

class Token
{

  //-------------------------------------------------------------------------------------
  // PARAMETROS
  // clave, deberia estar en un config o ENV
  //private static $secret_key = 'F2FB68511A2DAEB1B5AC66F8FA92D';
  private static $secret_key = TOKEN_KEY;

  // tiempo de expiracion
  //private static $exp_time = 60 * 60 * 24;
  private static $exp_time = TOKEN_EXP_TIME;
  //-------------------------------------------------------------------------------------



  public static function obtener_token($array_payload)
  {
    // header del JWT
    $arr_header = ['alg' => 'HS256', 'typ' => 'JWT'];
    $json_header = json_encode($arr_header);
    $encoded_header = Token::base64url_encode($json_header);

    // por defecto payload debe llevar el iat (issued at) y el exp (expiration time)
    $array_default = [
      'iat' => time(),
      'exp' => time() + Token::$exp_time
    ];


    // payload del JWT
    $arr_payload = array_merge($array_default, $array_payload);
    $json_payload = json_encode($arr_payload);
    $encoded_payload = Token::base64url_encode($json_payload);


    // se concatenan header y payload
    $header_payload = $encoded_header . '.' . $encoded_payload;

    // para crear la firma se usa un hash con algoritmo sha256 y la clave. La firma tambien se convierte a base64
    $firma = Token::base64url_encode(hash_hmac('sha256', $header_payload, Token::$secret_key, true));

    // se crea el token JWT concatenando header, payload y firma
    $jwt_token = $header_payload . '.' . $firma;

    // retornar el token
    return $jwt_token;
  }


  public static function validar_token($token)
  {
    $valores_jwt = explode('.', $token);
    if (count($valores_jwt) !== 3) {
      return "INVALIDO";
    }

    // desarmar el token
    $header_jwt_recibido    = $valores_jwt[0];
    $payload_jwt_recibido   = $valores_jwt[1];
    $firma_jwt_recibido     = $valores_jwt[2];

    // concatenar header y payload del JWT recibido
    $header_payload_jwt_recibido = $header_jwt_recibido . '.' . $payload_jwt_recibido;

    // crear la firma con el mismo metodo
    $resultado_firma = Token::base64url_encode(hash_hmac('sha256', $header_payload_jwt_recibido, Token::$secret_key, true));

    // valida si firmas coinciden
    if ($resultado_firma !== $firma_jwt_recibido) {
      return "INVALIDO";
    }

    $exp = Token::obtener_atributo_token($token, 'exp');

    if ($exp < time()) {
      return "EXPIRADO";
    }

    return "OK";
  }


  public static function obtener_atributo_token($token, $atributo)
  {
    // convertir a array con split por '.'
    $valores_jwt = explode('.', $token);

    // recuperar payload
    $payload_jwt_recibido   = $valores_jwt[1];

    $arr_payload = json_decode(Token::base64url_decode($payload_jwt_recibido), true);

    if (array_key_exists($atributo, $arr_payload)) {
      return $arr_payload[$atributo];
    } else {
      return "NO_ENCONTRADO";
    }
  }


  //-------------------------------------------------------------------------------------
  // FUNCIONES PARA RESOLVER PROBLEMAS CON PADDING
  //-------------------------------------------------------------------------------------
  public static function base64url_encode($data)
  {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
  }

  public static function base64url_decode($data)
  {
    return base64_decode(str_pad(strtr($data, '-_', '+/'), strlen($data) % 4, '=', STR_PAD_RIGHT));
  }
}
