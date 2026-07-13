<?php

declare(strict_types=1);

namespace App\Controllers;

/**
 * BaseController
 *
 * Clase base para todos los controladores modernos en app/Controllers.
 * Proporciona métodos de utilidad compartidos, como la validación de tokens.
 */
abstract class BaseController
{
    /**
     * @var \Psr\Http\Message\ServerRequestInterface
     */
    protected $request;

    /**
     * Extrae los datos de la petición (POST o JSON body) utilizando el objeto Request.
     */
    protected function getParsedData($request = null)
    {
        $req = $request ?? $this->request;
        if (!$req) {
            $json = json_decode(file_get_contents('php://input'), true);
            return $json ?: $_POST;
        }

        $contentType = $req->getHeaderLine('Content-Type');
        if (strpos($contentType, 'application/json') !== false) {
            return json_decode($req->getBody()->getContents(), true) ?? [];
        }

        return $req->getParsedBody() ?? $_POST;
    }

    /**
     * Valida el token de seguridad presente en la solicitud.
     *
     * @return string El token validado.
     */
    protected function validar_token()
    {
        // Bypass para testing local agresivo
        if (defined('DUS_TEST_MODE') && DUS_TEST_MODE === true) {
            return "TOKEN_TEST_MODE";
        }

        $authorization = isset($_SERVER['HTTP_AUTHORIZATION']) ? $_SERVER['HTTP_AUTHORIZATION'] : '';

        if (empty($authorization)) {
            if (defined('DUS_TEST_MODE') && DUS_TEST_MODE === true) {
                return null;
            }
            http_response_code(401);
            header('Content-Type: application/json');
            die(json_encode(["status" => 401, "detalle" => "Sin encabezado de autorización"]));
        }

        $token = str_replace('Bearer ', '', $authorization);

        // Carga manual de dependencias legacy si no están en el autoloader
        if (!class_exists('Token')) {
            require_once "utils/Token.php";
        }

        $resp = \Token::validar_token($token);
        if ($resp != "OK") {
            if (defined('DUS_TEST_MODE') && DUS_TEST_MODE === true) {
                return null;
            }
            http_response_code(401);
            header('Content-Type: application/json');
            die(json_encode(["status" => 401, "detalle" => "Error en el token: [$resp]"]));
        }

        return $token;
    }

    /**
     * Envía una respuesta JSON estandarizada.
     *
     * @param int $status Código de estado HTTP
     * @param mixed $detalle Datos o mensaje de detalle
     * @param array $extra Datos adicionales para el JSON
     */
    protected function responder($status, $detalle, $extra = [])
    {
        if (!defined('DUS_TEST_MODE') || DUS_TEST_MODE !== true) {
            http_response_code($status);
            header('Content-Type: application/json');
        }

        $respuesta = array_merge([
            "status" => $status,
            "detalle" => $detalle
        ], $extra);

        echo json_encode($respuesta, JSON_UNESCAPED_UNICODE);

        if (!defined('DUS_TEST_MODE') || DUS_TEST_MODE !== true) {
            exit;
        }
    }
}
