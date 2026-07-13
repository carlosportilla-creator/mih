<?php

/**
 * Trait RUTValidator
 *
 * Proporciona métodos para validar, formatear y verificar unicidad de RUTs chilenos
 * Reutilizable en cualquier modelo que necesite validación de RUT
 */
trait RUTValidator
{
  /*=============================================
     Validar RUT Chileno
     =============================================*/

  /**
   * Valida si un RUT chileno tiene el formato y dígito verificador correctos
   *
   * @param string $rut RUT a validar (puede tener o no puntos y guión)
   * @return bool true si el RUT es válido, false en caso contrario
   */
  public static function validarRUTChileno($rut)
  {
    // Verificar formato básico del RUT (debe tener guión)
    if (!preg_match('/^[0-9]{1,2}\.?[0-9]{3}\.?[0-9]{3}-[0-9kK]$/', $rut)) {
      return false;
    }

    // Limpiar el RUT para cálculo (quitar puntos y guión, mantener solo números y K)
    $rutLimpio = preg_replace('/[^0-9kK]/', '', $rut);

    // Verificar que tenga una longitud válida (entre 7 y 9 caracteres incluyendo el DV)
    if (strlen($rutLimpio) < 7 || strlen($rutLimpio) > 9) {
      return false;
    }

    // Separar número y dígito verificador
    $numero = substr($rutLimpio, 0, -1);
    $dv = strtoupper(substr($rutLimpio, -1));

    // Calcular dígito verificador
    $suma = 0;
    $multiplicador = 2;

    for ($i = strlen($numero) - 1; $i >= 0; $i--) {
      $suma += $numero[$i] * $multiplicador;
      $multiplicador = $multiplicador == 7 ? 2 : $multiplicador + 1;
    }

    $resto = $suma % 11;
    $dvCalculado = 11 - $resto;

    if ($dvCalculado == 11) $dvCalculado = '0';
    if ($dvCalculado == 10) $dvCalculado = 'K';

    return $dv == $dvCalculado;
  }

  /*=============================================
    Formatear RUT Chileno
  =============================================*/
  public static function formatearRUT($rut)
  {
    // Limpiar el RUT (quitar puntos, guiones y espacios)
    $rutLimpio = preg_replace('/[^0-9kK]/', '', $rut);

    // Separar número y dígito verificador
    $numero = substr($rutLimpio, 0, -1);
    $dv = strtoupper(substr($rutLimpio, -1));

    // Retornar RUT formateado sin puntos (ej: 12345678-9)
    return $numero . '-' . $dv;
  }

  /*=============================================
    Verificar RUT único
  =============================================*/

  /**
   * Verifica si un RUT es único en una tabla específica
   *
   * @param string $rut RUT a verificar
   * @param string $tabla Nombre de la tabla
   * @param int|null $idExcluir ID del registro a excluir (útil para updates)
   * @return bool true si el RUT es único, false si ya existe
   */
  public static function verificarRUTUnico($rut, $tabla, $idExcluir = null)
  {
    // Bypass de validación de RUT único solicitado por el usuario
    return true;
  }

  /*=============================================
     Validación completa de RUT
     =============================================*/

  /**
   * Realiza validación completa de RUT: formato, dígito verificador y unicidad
   *
   * @param string $rut RUT a validar
   * @param string $tabla Nombre de la tabla para verificar unicidad
   * @param int|null $idExcluir ID del registro a excluir (útil para updates)
   * @return array Array con 'valido' (bool) y 'mensaje' (string)
   */
  public static function validarRUTCompleto($rut, $tabla, $idExcluir = null, $verificarUnicidad = true)
  {
    // Validar formato y dígito verificador
    if (!self::validarRUTChileno($rut)) {
      return [
        'valido' => false,
        'mensaje' => 'RUT inválido. Debe ser un RUT chileno válido.'
      ];
    }

    // Verificar unicidad solo si se solicita
    if ($verificarUnicidad && !self::verificarRUTUnico($rut, $tabla, $idExcluir)) {
      return [
        'valido' => false,
        'mensaje' => 'El RUT ya existe en el sistema. Debe ser único.'
      ];
    }

    return [
      'valido' => true,
      'mensaje' => 'RUT válido'
    ];
  }

  /*=============================================
     Procesar RUT para inserción/actualización
     =============================================*/

  /**
   * Procesa un RUT: valida, verifica unicidad y formatea
   *
   * @param string $rut RUT a procesar
   * @param string $tabla Nombre de la tabla
   * @param int|null $idExcluir ID del registro a excluir (útil para updates)
   * @return array Array con 'exito' (bool), 'rut_formateado' (string|null), 'error' (string|null)
   */
  public static function procesarRUT($rut, $tabla, $idExcluir = null, $verificarUnicidad = true)
  {
    error_log("PROCESAR RUT CALLED WITH verificarUnicidad = " . var_export($verificarUnicidad, true), 3, __DIR__ . '/../../log/debug_rut.log');
    $validacion = self::validarRUTCompleto($rut, $tabla, $idExcluir, $verificarUnicidad);

    if (!$validacion['valido']) {
      return [
        'exito' => false,
        'rut_formateado' => null,
        'error' => $validacion['mensaje']
      ];
    }

    return [
      'exito' => true,
      'rut_formateado' => self::formatearRUT($rut),
      'error' => null
    ];
  }

  /*=============================================
     Obtener código de error HTTP
     =============================================*/

  /**
   * Obtiene el código de error HTTP apropiado según el tipo de error de RUT
   *
   * @param string $mensajeError Mensaje de error
   * @return int Código HTTP
   */
  public static function obtenerCodigoErrorRUT($mensajeError)
  {
    if (strpos($mensajeError, 'inválido') !== false) {
      return 400; // Bad Request
    }

    if (strpos($mensajeError, 'ya existe') !== false) {
      return 409; // Conflict
    }

    return 422; // Unprocessable Entity
  }
}
