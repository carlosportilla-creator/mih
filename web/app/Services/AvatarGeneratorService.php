<?php

class AvatarGeneratorService
{
  /**
   * Genera la URL del avatar basado en el nombre.
   *
   * @param string $nombre Nombre del usuario.
   * @return string URL del avatar del usuario.
   */
  public static function generateAvatarUrl($nombre)
  {
    // Divide el nombre en partes para obtener las iniciales
    $parts = explode(' ', $nombre);
    $initials = '';

    // Construye las iniciales en función del número de partes en el nombre
    if (count($parts) >= 2) {
      $initials = strtoupper($parts[0][0] . ' ' . $parts[1][0]);
    } elseif (count($parts) == 1) {
      $initials = strtoupper(substr($parts[0], 0, 2));
    }

    // Parámetros para la generación del avatar
    $queryParams = [
      'nombre' => $initials,
      'background' => 'EBF4FF',
      'color' => '7F9CF5',
      'format' => 'svg',
      'size' => 64,
    ];

    // Construye la URL completa del avatar utilizando ui-avatars.com
    $avatarUrl = 'https://ui-avatars.com/api/?' . http_build_query($queryParams);

    return $avatarUrl;
  }
}
