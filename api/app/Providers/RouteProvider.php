<?php

namespace App\Providers;

use InvalidArgumentException;
use GuzzleHttp\Psr7\ServerRequest;
use Psr\Http\Message\ServerRequestInterface;
use FastRoute\Dispatcher;
use FastRoute\RouteCollector;

use function FastRoute\simpleDispatcher;

/**
 * Clase RouteProvider
 *
 * Enrutador moderno impulsado por nikic/fast-route.
 */
class RouteProvider
{
    /**
     * Array que contiene todas las rutas registradas, organizadas por método HTTP.
     * @var array<string, array<string, callable|string|array<int, string>>>
     */
    private static array $routes = ['GET' => [], 'POST' => [], 'PUT' => [], 'DELETE' => []];

    /**
     * @param callable|string|array<int, string> $callback
     */
    public static function get(string $uri, callable|string|array $callback): void
    {
        self::validateRoute('GET', $uri, $callback);
    }

    /**
     * @param callable|string|array<int, string> $callback
     */
    public static function post(string $uri, callable|string|array $callback): void
    {
        self::validateRoute('POST', $uri, $callback);
    }

    /**
     * @param callable|string|array<int, string> $callback
     */
    public static function put(string $uri, callable|string|array $callback): void
    {
        self::validateRoute('PUT', $uri, $callback);
    }

    /**
     * @param callable|string|array<int, string> $callback
     */
    public static function delete(string $uri, callable|string|array $callback): void
    {
        self::validateRoute('DELETE', $uri, $callback);
    }

    /**
     * @param callable|string|array<int, string> $callback
     */
    private static function validateRoute(string $method, string $uri, callable|string|array $callback): void
    {
        $uri = '/' . trim($uri, '/');
        self::$routes[strtoupper($method)][$uri] = $callback;
    }

    /**
     * Maneja la solicitud actual usando FastRoute.
     */
    public static function dispatch(): void
    {
        $request = ServerRequest::fromGlobals();
        $method = $request->getMethod();

        // Manejo automático de CORS preflight (OPTIONS)
        if ($method === 'OPTIONS') {
            if (!headers_sent()) {
                header('Access-Control-Allow-Origin: *');
                header('Access-Control-Allow-Methods: POST, GET, OPTIONS, DELETE, PUT');
                header('Access-Control-Allow-Headers: Authorization, Content-Type, X-Requested-With');
            }
            http_response_code(200);
            exit;
        }

        $uri = '/' . trim($request->getUri()->getPath(), '/');
        if (defined('URL_BASE')) {
            $base_path = trim(parse_url(URL_BASE, PHP_URL_PATH), '/');
            if (!empty($base_path) && strpos(trim($uri, '/'), $base_path) === 0) {
                $uri = '/' . trim(substr(trim($uri, '/'), strlen($base_path)), '/');
            }
        }

        // Normalizar URI de la solicitud eliminando el punto de entrada si está presente
        if (($pos = strpos($uri, '/v2.php/')) !== false) {
            $uri = substr($uri, $pos + 7);
        } elseif (($pos = strpos($uri, '/index.php/')) !== false) {
            $uri = substr($uri, $pos + 10);
        }

        // Crear el Dispatcher de FastRoute
        $dispatcher = simpleDispatcher(function (RouteCollector $r) {
            foreach (self::$routes as $httpMethod => $routes) {
                foreach ($routes as $routeUri => $callback) {
                    $r->addRoute($httpMethod, $routeUri, $callback);
                }
            }
        });

        // Despachar la ruta
        $routeInfo = $dispatcher->dispatch($method, $uri);

        switch ($routeInfo[0]) {
            case Dispatcher::NOT_FOUND:
                http_response_code(404);
                echo json_encode(["status" => 404, "detalle" => "Ruta no encontrada: {$uri}"]);
                break;
            case Dispatcher::METHOD_NOT_ALLOWED:
                $allowedMethods = $routeInfo[1];
                http_response_code(405);
                echo json_encode([
                    "status" => 405,
                    "detalle" => "Método {$method} no permitido",
                    "allowed" => $allowedMethods
                ]);
                break;
            case Dispatcher::FOUND:
                $handler = $routeInfo[1];
                $vars = $routeInfo[2]; // Parámetros extraídos por FastRoute (ej. ['id' => 123])

                // Mapear los $vars a la estructura legacy si es necesario,
                // o simplemente pasarlos directo. Para mantener compatibilidad pasamos el array asociativo.
                $response = self::executeCallback($handler, $vars, $request);
                self::handleResponse($response);
                break;
        }
    }

    /**
     * @param callable|string|array<int, string> $callback
     * @param array<string, string> $params
     */
    private static function executeCallback(callable|string|array $callback, array $params, ServerRequestInterface $request): mixed
    {
        // Caso 1: String format "Controller@Method" (Legacy)
        if (is_string($callback) && strpos($callback, '@') !== false) {
            [$class, $method] = explode('@', $callback);

            // Soporte para namespaces
            if (strpos($class, 'App\\') !== 0) {
                $rutaBase = defined('RUTA_CONTROLLERS') ? RUTA_CONTROLLERS : __DIR__ . '/../Controllers/';
                $rutaLegacy = $rutaBase . $class . ".php";
                if (file_exists($rutaLegacy)) {
                    require_once $rutaLegacy;
                }
            }

            $controller = new $class();
            return $controller->{$method}($params, $request);
        }

        // Caso 2: Callable (Closure o función)
        if (is_callable($callback)) {
            return $callback($params, $request);
        }

        // Caso 3: Array [Class, Method]
        if (is_array($callback)) {
            list($class, $method) = $callback;
            $controller = new $class();
            return $controller->{$method}($params, $request);
        }

        throw new InvalidArgumentException('El callback no es válido para la ruta');
    }

    private static function handleResponse(mixed $response): void
    {
        if ($response === null) {
            return; // Si el controlador ya hizo echo y exit
        }

        if (is_array($response) || is_object($response)) {
            header('Content-Type: application/json');
            echo json_encode($response, JSON_UNESCAPED_UNICODE);
        } else {
            echo $response;
        }
        exit;
    }
}
