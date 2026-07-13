<?php

namespace App\Resolvers;

/**
 * Class ApiResolver
 *
 * @package App\Resolvers
 */
class ApiResolver
{
  /**
   * Realiza una solicitud cURL al endpoint especificado y devuelve la respuesta decodificada como un array asociativo.
   *
   * @param string $endpoint El endpoint al cual realizar la solicitud cURL.
   * @return array|null Devuelve la respuesta decodificada como un array asociativo.
   */
  public function curlRequest(string $endpoint, string $method = 'GET', array $postData = []): ?array
  {
    $curl = curl_init();

    // Configuración de las opciones de cURL
    curl_setopt_array($curl, [
      CURLOPT_URL => $_SESSION["rapi"] . $endpoint,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => $method,
      CURLOPT_HTTPHEADER => [
        'Authorization: Bearer ' . $_SESSION["token"]
      ],
    ]);

    // Si es una solicitud POST o PUT, agregar datos al cuerpo de la solicitud
    if ($method === 'POST' || $method === 'PUT') {
      curl_setopt($curl, CURLOPT_POSTFIELDS, $postData);
    }

    $response = curl_exec($curl);

    // Verificar errores de cURL
    if (curl_errno($curl)) {
      echo 'Error en la conexión cURL: ' . curl_error($curl);
    }

    curl_close($curl);

    // Decodificar la respuesta como un array asociativo
    return json_decode($response, true);
  }
}
