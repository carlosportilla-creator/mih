<?php
// rutas/rutas.php

function encuentra_ruta_exacta($uri, $rutas)
{
    if (array_key_exists($uri, $rutas)) {
        /*
            si $uri existe en las $rutas, es una ruta exacta (sin parametros dinamicos)
            y se puede usar $uri como indice del array $rutas
        */
        return [$uri => $rutas[$uri]];
    }

    return [];
}

function encuentra_ruta_regex($uri, $rutas)
{
    return array_filter(
        $rutas,
        function ($value) use ($uri) {
            // para poder hacer busqueda con regex, se debe modificar "/" por "\/"
            // tambien se elimina el primer "/"
            $regex = str_replace('/', '\/', ltrim($value, '/'));

            /*
                Ejemplo:

                /^user\/[a-z0-9]+$/

                las barras / al inicio y al fin son necesarias para la busqueda
                el signo ^ indica el comienzo del texto
                el signo $ indica el fin dle texto

            */
            return preg_match("/^$regex$/", ltrim($uri, '/')); // ltrim para eliminar la / del comienzo
        },
        ARRAY_FILTER_USE_KEY // para retornar las keys del array filtrado
    );
}

function obtener_parametros($uri, $ruta_encontrada)
{
    if (!empty($ruta_encontrada)) {
        $ruta_regex = array_keys($ruta_encontrada)[0];

        /*
            array_diff retorna los elementos que no se encuentren en dos arreglos. Ej:

            $arr1 = ['user', '1',        'name', 'Eduardo'];
            $arr2 = ['user', '[0-9]+',   'name', '[a-z-A-Z]+'];

            array_diff($arr1, $arr2);

            respuesta:

                array(2):
                {
                    [1] => string (1) "1"
                    [3] => string (7) "Eduardo"
                }

            *** la respuesta mantiene los indices! (1 y 3 en este caso)
            *** el orden de los parametros es importante! array_diff($arr1, $arr2) != array_diff($arr2, $arr1) !!!

        */

        return array_diff(
            $uri,
            explode("/", ltrim($ruta_regex, "/"))
        );
    }

    return [];
}

function formatear_parametros($uri, $params)
{
    /*
        hasta aqui, si la URI era "user/123/name/Eduardo", los parametros son por ejemplo:
        [
            1 => 123,
            3 => "Eduardo"
        ]

        faltaría lograr que los parámetros queden de esta forma:
        [
            "user" => 123,
            "name" => "Eduardo"
        ]

    */

    $params_datos = [];

    foreach ($params as $index => $param) {
        /* 
            mismo ejemplo, acá params tiene los indices 1 y 3, y queremos llegar a 
            "user" y "name", que son indices 0 y 2

            por eso usa $uri[$index-1], con lo que llega a "user" y "name" y los asigna 
            como indice del nuevo array $params_datos 
        */

        $params_datos[$uri[$index - 1]] = $param;
    }

    return $params_datos;
}

function carga_controller($ruta, $params)
{
    /* 
        acá $ruta tendrá por ejemplo el valor

            array(1) { ["/"]=> string(10) "Home@index" }
    */

    [$controller, $method] = explode("@", array_values($ruta)[0]);

    $ruta_controller = RUTA_CONTROLLERS . $controller . ".php";

    // var_Dump($ruta_controller);
    // die();

    if (!file_exists($ruta_controller)) {
        throw new Exception("El controller $controller no existe");
    }

    require $ruta_controller;

    $obj_controller = new $controller;

    if (!method_exists($obj_controller, $method)) {
        throw new Exception("El metodo $method no existe en el controller $controller");
    }

    $obj_controller->$method($params);
}


function rutas()
{
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (defined('URL_BASE')) {
        $base_path = rtrim(parse_url(URL_BASE, PHP_URL_PATH), '/');
        if (!empty($base_path) && strpos($uri, $base_path) === 0) {
            $uri = substr($uri, strlen($base_path));
        }
    }
    if ($uri !== "/") $uri = rtrim($uri, "/");
    if (empty($uri)) $uri = "/";

    $rutas = require "config_rutas.php";
    $tipo_request = $_SERVER["REQUEST_METHOD"];

    $ruta_encontrada = encuentra_ruta_exacta($uri, $rutas[$tipo_request]);

    /*
        no encontro ruta exacta, buscara ruta dinamica con regex
    */
    $params = [];
    if (empty($ruta_encontrada)) {
        $ruta_encontrada = encuentra_ruta_regex($uri, $rutas[$tipo_request]);

        $uri = explode("/", ltrim($uri, "/"));

        $params = obtener_parametros($uri, $ruta_encontrada);
        $params = formatear_parametros($uri, $params);
    }

    if (!empty($ruta_encontrada)) {
        carga_controller($ruta_encontrada, $params);
        return;
    }

    throw new Exception('Ocurrio un error');
}
