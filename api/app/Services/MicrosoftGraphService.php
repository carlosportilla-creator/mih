<?php

namespace App\Services;

class MicrosoftGraphService
{
    private $tenantId;
    private $clientId;
    private $clientSecret;
    private $authUrl;
    private $graphUrl = "https://graph.microsoft.com/v1.0";
    public $currentAvisoType = null;

    public function __construct()
    {
        // Se recomienda mover estos valores a variables de entorno (.env)
        $this->tenantId = $_ENV['MS_GRAPH_TENANT_ID'] ?? '';
        $this->clientId = $_ENV['MS_GRAPH_CLIENT_ID'] ?? '';
        $this->clientSecret = $_ENV['MS_GRAPH_CLIENT_SECRET'] ?? '';

        $this->authUrl = "https://login.microsoftonline.com/{$this->tenantId}/oauth2/v2.0/token";
        $this->graphUrl = "https://graph.microsoft.com/v1.0";
    }

    /**
     * Obtiene el Token de Acceso usando Client Credentials Flow
     */
    public function getAccessToken()
    {
        if (empty($this->tenantId) || empty($this->clientId) || empty($this->clientSecret)) {
            throw new \Exception("Faltan credenciales de Microsoft Graph en el entorno (Tenant, Client o Secret).");
        }

        $payload = [
            'client_id' => $this->clientId,
            'scope' => 'https://graph.microsoft.com/.default',
            'client_secret' => $this->clientSecret,
            'grant_type' => 'client_credentials',
        ];

        $ch = curl_init($this->authUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($payload));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($response === false) {
            throw new \Exception("Error de cURL al conectar con Microsoft: " . $curlError);
        }

        $data = json_decode($response, true);

        if ($httpCode !== 200 || !isset($data['access_token'])) {
            $errorMsg = $data['error_description'] ?? $data['error'] ?? "HTTP $httpCode - Response: $response";
            throw new \Exception("Error obteniendo Access Token: " . $errorMsg);
        }

        return $data['access_token'];
    }

    /**
     * Envía un correo electrónico a través de Microsoft Graph
     */
    public function sendMail($fromUserEmail, $subject, $content, $toRecipients, $attachments = [])
    {
        $accessToken = $this->getAccessToken();
        $url = "{$this->graphUrl}/users/{$fromUserEmail}/sendMail";

        $message = [
            "message" => [
                "subject" => $subject,
                "body" => [
                    "contentType" => "HTML",
                    "content" => $content
                ],
                "toRecipients" => array_map(function ($email) {
                    return ["emailAddress" => ["address" => trim($email)]];
                }, explode(',', $toRecipients)),
                "attachments" => $attachments
            ],
            "saveToSentItems" => "true"
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($message));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer {$accessToken}",
            "Content-Type: application/json"
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        // Debug log
        $typeStr = $this->currentAvisoType ? " [Case: {$this->currentAvisoType}]" : "";
        $logFile = dirname(__DIR__, 2) . '/logs/debug_correos.log';
        $log_entry = "[" . date('Y-m-d H:i:s') . "] GRAPH SEND MAIL{$typeStr}. Status: $httpCode. Response: $response\n";
        @file_put_contents($logFile, $log_entry, FILE_APPEND);

        if ($httpCode < 200 || $httpCode >= 300) {
            $errorData = json_decode($response, true);
            $errorMsg = $errorData['error']['message'] ?? 'Unknown Graph API Error';
            throw new \Exception("Error enviando correo via Graph: " . $errorMsg . " - Detail: " . $response);
        }

        return true;
    }

    /**
     * Helper para formatear adjuntos para Graph API
     */
    public function formatAttachment($filePath, $fileName)
    {
        if (!file_exists($filePath)) {
            return null;
        }

        $content = base64_encode(file_get_contents($filePath));
        $mimeType = 'application/octet-stream';

        if (function_exists('finfo_open')) {
            $finfo = \finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = \finfo_file($finfo, $filePath);
            \finfo_close($finfo);
        } elseif (function_exists('mime_content_type')) {
            $mimeType = mime_content_type($filePath);
        }

        return [
            "@odata.type" => "#microsoft.graph.fileAttachment",
            "name" => $fileName,
            "contentType" => $mimeType,
            "contentBytes" => $content
        ];
    }
}
