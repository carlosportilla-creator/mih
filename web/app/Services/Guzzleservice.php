<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

class GuzzleService
{
  private Client $client;

  public function __construct()
  {
    $this->client = new Client([
      'base_uri' => $_SESSION['rapi'],
      'headers' => [
        'Authorization' => 'Bearer ' . $_SESSION['token']
      ]
    ]);
  }

  public function sendRequest(string $method, string $uri, array $options = []): string
  {
    try {
      $response = $this->client->request($method, $uri, $options);
      return (string) $response->getBody();
    } catch (GuzzleException $e) {
      return 'Request failed: ' . $e->getMessage();
    }
  }

  public function createMultipartData(array $data): array
  {
    return [
      'multipart' => array_map(fn ($item) => ['name' => $item[0], 'contents' => $item[1]], $data)
    ];
  }
}
