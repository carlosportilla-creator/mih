<?php

class AcuerdoComercialService
{
    private $apiUrl;
    private $token;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->apiUrl = $_SESSION["rapi"] ?? 'http://prod-api-v1.test';
        $this->token = $_SESSION["token"] ?? '';
    }

    private function makeRequest($method, $endpoint, $data = null)
    {
        $curl = curl_init();
        
        $url = $this->apiUrl . '/v2/' . ltrim($endpoint, '/');
        
        $options = [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => strtoupper($method),
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $this->token
            ],
        ];

        if ($data !== null && strtoupper($method) !== 'GET') {
            $options[CURLOPT_POSTFIELDS] = http_build_query($data);
            $options[CURLOPT_HTTPHEADER][] = 'Content-Type: application/x-www-form-urlencoded';
        }

        curl_setopt_array($curl, $options);
        $response = curl_exec($curl);
        
        if (curl_errno($curl)) {
            $error_msg = curl_error($curl);
            curl_close($curl);
            return json_encode([
                "status" => 500,
                "detalle" => "Error de conexión: " . $error_msg
            ]);
        }
        
        curl_close($curl);
        return $response;
    }

    public function getAll()
    {
        return $this->makeRequest('GET', 'acuerdoscomerciales');
    }

    public function getById($id)
    {
        return $this->makeRequest('GET', 'acuerdoscomerciales/' . $id);
    }

    public function create($data)
    {
        return $this->makeRequest('POST', 'acuerdoscomerciales', $data);
    }

    public function update($data)
    {
        return $this->makeRequest('POST', 'acuerdoscomerciales/update', $data); // El backend actual usa POST para update
    }

    public function delete($id)
    {
        return $this->makeRequest('DELETE', 'acuerdoscomerciales/' . $id);
    }
    
    public function getTipos()
    {
        return $this->makeRequest('GET', 'acuerdoscomerciales/tipos');
    }
}
