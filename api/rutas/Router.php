<?php

use GuzzleHttp\Psr7\ServerRequest;

/**
 * Router Moderno para MIH System
 * 
 * Soporta namespaces PSR-4, rutas legacy y utiliza Guzzle PSR-7 para el manejo de datos.
 */
class Router
{
    private $routes = [];

    public function __construct()
    {
        // Carga las rutas desde el archivo de configuración existente
        $this->routes = require 'config_rutas.php';
    }

    /**
     * Procesa la petición actual
     */
    public function handleRequest()
    {
        // Utilizamos ServerRequest de Guzzle (PSR-7) para capturar la petición de forma moderna
        $request = ServerRequest::fromGlobals();
        $uri = $request->getUri()->getPath();
        if ($uri !== "/") $uri = rtrim($uri, "/");
        
        $method = $request->getMethod();

        // Buscamos coincidencia en el array de rutas para el método HTTP actual
        foreach ($this->routes[$method] ?? [] as $route => $action) {
            if ($this->match($route, $uri, $params)) {
                $this->invokeAction($action, $params, $request);
                return;
            }
        }

        // Si no hay coincidencia, error 404
        $this->error404($uri);
    }

    /**
     * Compara la ruta de configuración con la URI actual
     */
    private function match($route, $uri, &$params)
    {
        // Normalización de la ruta de configuración (soportando el formato legacy con regex)
        $regex = str_replace('/', '\/', ltrim($route, '/'));
        
        // Soporte para sintaxis {param} además de regex puro
        $regex = preg_replace('/\{([a-z]+)\}/', '(?P<\1>[^\/]+)', $regex);

        if (preg_match("/^$regex$/", ltrim($uri, '/'), $matches)) {
            // Extraemos solo los parámetros nombrados o capturas de regex
            $params = array_filter($matches, function($key) {
                return is_string($key) || (is_int($key) && $key > 0);
            }, ARRAY_FILTER_USE_KEY);
            
            // Si el formato es legacy (indices numéricos), intentamos mapear nombres si es posible
            // Para mantener compatibilidad total con el router antiguo:
            if (empty($params) && !empty($matches)) {
                $params = $this->formatearParametrosLegacy($uri, $route, $matches);
            }

            return true;
        }

        return false;
    }

    /**
     * Mapea los parámetros capturados por regex al formato que esperan los controladores legacy
     */
    private function formatearParametrosLegacy($uri, $route, $matches)
    {
        $uriArray = explode("/", ltrim($uri, "/"));
        $routeArray = explode("/", ltrim($route, "/"));
        $params = [];
        
        foreach ($matches as $index => $value) {
            if ($index > 0 && isset($uriArray[$index - 1])) {
                $key = $uriArray[$index - 1];
                $params[$key] = $value;
            }
        }
        return $params;
    }

    /**
     * Instancia el controlador y ejecuta el método
     */
    private function invokeAction($action, $params, $request)
    {
        [$controller, $method] = explode('@', $action);

        // Soporte para controladores con Namespace (App\Controllers)
        if (strpos($controller, 'App\\') === 0) {
            if (!class_exists($controller)) {
                throw new Exception("Controlador $controller no encontrado vía Autoloader.");
            }
            $obj = new $controller();
        } else {
            // Soporte para controladores Legacy
            $ruta_controller = RUTA_CONTROLLERS . $controller . ".php";
            if (!file_exists($ruta_controller)) {
                throw new Exception("Controlador legacy $controller no existe en $ruta_controller");
            }
            require_once $ruta_controller;
            $obj = new $controller();
        }

        if (!method_exists($obj, $method)) {
            throw new Exception("El método $method no existe en $controller");
        }

        // Pasamos los parámetros de la URI y el objeto Request (Guzzle) como segundo argumento
        // Esto permite que los controladores modernos usen el objeto Request directamente.
        $obj->$method($params, $request);
    }

    private function error404($uri)
    {
        header("Content-Type: application/json", true, 404);
        echo json_encode([
            "cd_error" => 404,
            "txt_error" => "Ruta no encontrada: [$uri]"
        ]);
        exit;
    }
}
