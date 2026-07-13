<?php

require_once "utils/Token.php";

/**
 * Clase ControladorBase
 *
 * Clase base para controladores que requieren autenticación mediante tokens.
 */
class ControladorBase
{
  /**
   * Método para validar la presencia y autenticidad del token en la petición.
   *
   * @return string El token válido.
   * @throws string Mensaje de error si el token no es válido o está ausente.
   */
  public function validar_token()
  {
    // Obtiene el encabezado 'Authorization' de la solicitud HTTP
    $authorization = isset($_SERVER['HTTP_AUTHORIZATION']) ? $_SERVER['HTTP_AUTHORIZATION'] : '';

    // Verifica si el encabezado está presente
    if (empty($authorization)) {
      die("Sin encabezado de autorización");
    }

    // Extrae el token del encabezado
    $token = str_replace('Bearer ', '', $authorization);

    // Valida el token utilizando la clase Token
    $resp = Token::validar_token($token);

    // Verifica si la validación del token fue exitosa
    if ($resp != "OK") {
      echo "Error en el token: [$resp]";
      die();
    }

    // Devuelve el token válido
    return $token;
  }

  /**
   * Método para validar el rol asociado al token.
   *
   * @param string $rol_autorizado El rol que se espera tener para autorización.
   * @throws string Mensaje de error si el rol no es el esperado o el token no es válido.
   */
  public function validar_token_rol($rol_autorizado)
  {
    // Obtiene el encabezado 'Authorization' de la solicitud HTTP
    $authorization = $_SERVER['HTTP_AUTHORIZATION'];

    // Verifica si el encabezado está presente
    if (empty($authorization)) {
      die("Sin encabezado de autorización");
    }

    // Extrae el token del encabezado
    $token = str_replace('Bearer ', '', $authorization);

    // Valida el token utilizando la clase Token
    $resp = Token::validar_token($token);

    // Verifica si la validación del token fue exitosa
    if ($resp != "OK") {
      echo "Error en el token: [$resp]";
      die();
    }

    // Obtiene el rol del token
    $rol = Token::obtener_atributo_token($token, "rol_usuario");

    // Compara el rol obtenido con el rol autorizado
    if ($rol !== $rol_autorizado) {
      http_response_code(401);
      echo "NO AUTORIZADO";
      die();
    }
  }
}
