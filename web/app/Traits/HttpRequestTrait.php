<?php

namespace App\Traits;

use App\Services\GuzzleService;

trait HttpRequestTrait
{
  protected GuzzleService $guzzleService;

  public function __construct()
  {
    $this->guzzleService = new GuzzleService();
  }

  public function makeHttpRequest(string $method, string $url, array $data = null): string
  {
    $options = [];

    if ($method === 'POST' && !is_null($data)) {
      $options = $this->guzzleService->createMultipartData($data);
    }

    return $this->guzzleService->sendRequest($method, $url, $options);
  }
}
