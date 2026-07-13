<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require 'vendor/autoload.php';

use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request;

/**
 * Controlador para gestionar peticiones HTTP utilizando GuzzleHttp.
 *
 * Este controlador facilita la creación y manejo de peticiones HTTP GET, POST y DELETE.
 * Utiliza tokens de autenticación almacenados en la sesión para autorizar las peticiones.
 */
class guzzleControlador
{
    /**
     * Crea una estructura de datos para el cuerpo de una petición HTTP de tipo multipart/form-data.
     *
     * @param array $arreglo Datos que serán enviados a través de la petición. Cada elemento del arreglo
     *                       debe ser un sub-arreglo con dos elementos: nombre del campo y contenido.
     * @return array Retorna un arreglo estructurado para usar como cuerpo de la petición HTTP.
     */
    public function createDatos($arreglo)
    {

        $longitud = count($arreglo);

        $aux = $longitud - 1;


        if ($aux == 0) {
            $datos = [
                'multipart' => [
                    [
                        'name' => $arreglo[0][0],
                        'contents' => $arreglo[0][1]
                    ]
                ]
            ];
        }

        if ($aux == 1) {
            $datos = [
                'multipart' => [
                    [
                        'name' => $arreglo[0][0],
                        'contents' => $arreglo[0][1]
                    ],
                    [
                        'name' => $arreglo[1][0],
                        'contents' => $arreglo[1][1]
                    ]
                ]
            ];
        }

        if ($aux == 2) {
            $datos = [
                'multipart' => [
                    [
                        'name' => $arreglo[0][0],
                        'contents' => $arreglo[0][1]
                    ],
                    [
                        'name' => $arreglo[1][0],
                        'contents' => $arreglo[1][1]
                    ],
                    [
                        'name' => $arreglo[2][0],
                        'contents' => $arreglo[2][1]
                    ]
                ]
            ];
        }

        if ($aux == 3) {
            $datos = [
                'multipart' => [
                    [
                        'name' => $arreglo[0][0],
                        'contents' => $arreglo[0][1]
                    ],
                    [
                        'name' => $arreglo[1][0],
                        'contents' => $arreglo[1][1]
                    ],
                    [
                        'name' => $arreglo[2][0],
                        'contents' => $arreglo[2][1]
                    ],
                    [
                        'name' => $arreglo[3][0],
                        'contents' => $arreglo[3][1]
                    ]
                ]
            ];
        }

        if ($aux == 4) {
            $datos = [
                'multipart' => [
                    [
                        'name' => $arreglo[0][0],
                        'contents' => $arreglo[0][1]
                    ],
                    [
                        'name' => $arreglo[1][0],
                        'contents' => $arreglo[1][1]
                    ],
                    [
                        'name' => $arreglo[2][0],
                        'contents' => $arreglo[2][1]
                    ],
                    [
                        'name' => $arreglo[3][0],
                        'contents' => $arreglo[3][1]
                    ],
                    [
                        'name' => $arreglo[4][0],
                        'contents' => $arreglo[4][1]
                    ]
                ]
            ];
        }

        if ($aux == 5) {
            $datos = [
                'multipart' => [
                    [
                        'name' => $arreglo[0][0],
                        'contents' => $arreglo[0][1]
                    ],
                    [
                        'name' => $arreglo[1][0],
                        'contents' => $arreglo[1][1]
                    ],
                    [
                        'name' => $arreglo[2][0],
                        'contents' => $arreglo[2][1]
                    ],
                    [
                        'name' => $arreglo[3][0],
                        'contents' => $arreglo[3][1]
                    ],
                    [
                        'name' => $arreglo[4][0],
                        'contents' => $arreglo[4][1]
                    ],
                    [
                        'name' => $arreglo[5][0],
                        'contents' => $arreglo[5][1]
                    ]
                ]
            ];
        }

        if ($aux == 6) {
            $datos = [
                'multipart' => [
                    [
                        'name' => $arreglo[0][0],
                        'contents' => $arreglo[0][1]
                    ],
                    [
                        'name' => $arreglo[1][0],
                        'contents' => $arreglo[1][1]
                    ],
                    [
                        'name' => $arreglo[2][0],
                        'contents' => $arreglo[2][1]
                    ],
                    [
                        'name' => $arreglo[3][0],
                        'contents' => $arreglo[3][1]
                    ],
                    [
                        'name' => $arreglo[4][0],
                        'contents' => $arreglo[4][1]
                    ],
                    [
                        'name' => $arreglo[5][0],
                        'contents' => $arreglo[5][1]
                    ],
                    [
                        'name' => $arreglo[6][0],
                        'contents' => $arreglo[6][1]
                    ]
                ]
            ];
        }

        if ($aux == 7) {
            $datos = [
                'multipart' => [
                    [
                        'name' => $arreglo[0][0],
                        'contents' => $arreglo[0][1]
                    ],
                    [
                        'name' => $arreglo[1][0],
                        'contents' => $arreglo[1][1]
                    ],
                    [
                        'name' => $arreglo[2][0],
                        'contents' => $arreglo[2][1]
                    ],
                    [
                        'name' => $arreglo[3][0],
                        'contents' => $arreglo[3][1]
                    ],
                    [
                        'name' => $arreglo[4][0],
                        'contents' => $arreglo[4][1]
                    ],
                    [
                        'name' => $arreglo[5][0],
                        'contents' => $arreglo[5][1]
                    ],
                    [
                        'name' => $arreglo[6][0],
                        'contents' => $arreglo[6][1]
                    ],
                    [
                        'name' => $arreglo[7][0],
                        'contents' => $arreglo[7][1]
                    ]
                ]
            ];
        }

        if ($aux == 8) {
            $datos = [
                'multipart' => [
                    ['name' => $arreglo[0][0], 'contents' => $arreglo[0][1]],
                    ['name' => $arreglo[1][0], 'contents' => $arreglo[1][1]],
                    ['name' => $arreglo[2][0], 'contents' => $arreglo[2][1]],
                    ['name' => $arreglo[3][0], 'contents' => $arreglo[3][1]],
                    ['name' => $arreglo[4][0], 'contents' => $arreglo[4][1]],
                    ['name' => $arreglo[5][0], 'contents' => $arreglo[5][1]],
                    ['name' => $arreglo[6][0], 'contents' => $arreglo[6][1]],
                    ['name' => $arreglo[7][0], 'contents' => $arreglo[7][1]],
                    ['name' => $arreglo[8][0], 'contents' => $arreglo[8][1]]
                ]
            ];
        }

        if ($aux == 9) {
            $datos = [
                'multipart' => [
                    ['name' => $arreglo[0][0], 'contents' => $arreglo[0][1]],
                    ['name' => $arreglo[1][0], 'contents' => $arreglo[1][1]],
                    ['name' => $arreglo[2][0], 'contents' => $arreglo[2][1]],
                    ['name' => $arreglo[3][0], 'contents' => $arreglo[3][1]],
                    ['name' => $arreglo[4][0], 'contents' => $arreglo[4][1]],
                    ['name' => $arreglo[5][0], 'contents' => $arreglo[5][1]],
                    ['name' => $arreglo[6][0], 'contents' => $arreglo[6][1]],
                    ['name' => $arreglo[7][0], 'contents' => $arreglo[7][1]],
                    ['name' => $arreglo[8][0], 'contents' => $arreglo[8][1]],
                    ['name' => $arreglo[9][0], 'contents' => $arreglo[9][1]]
                ]
            ];
        }

        return $datos;
    }

    /**
     * Envía una petición GET usando Guzzle con autenticación via token.
     *
     * @param string $direccion URL relativa para la petición.
     * @return string Respuesta del servidor.
     */
    public function  useGet($direccion)
    {
        $client = new Client();
        $headers = ['Authorization' => 'Bearer ' . $_SESSION["token"]];
        $request = new Request('GET', $_SESSION["rapi"] . '/' . $direccion, $headers);
        $res = $client->sendAsync($request)->wait();

        return $res->getBody();
    }

    /**
     * Envía una petición POST usando Guzzle con autenticación via token.
     *
     * @param string $direccion URL relativa para la petición.
     * @param array $datos Datos a enviar en el cuerpo de la petición.
     * @return string Respuesta del servidor.
     */
    public function  usePost($direccion, $datos)
    {
        $client = new Client();
        $options = $datos;

        if ($direccion == "login") {

            $request = new Request('POST', $_SESSION["rapi"] . '/login');
            $res = $client->sendAsync($request, $options)->wait();
        } else {

            $headers = ['Authorization' => 'Bearer ' . $_SESSION["token"]];

            $request = new Request('POST',  $_SESSION["rapi"] . '/' . $direccion, $headers);
            $res = $client->sendAsync($request, $options)->wait();
        }

        return $res->getBody();
    }

    /**
     * Envía una petición PUT usando Guzzle con autenticación via token.
     *
     * @param string $direccion URL relativa para la petición.
     * @param array $datos Datos a enviar en el cuerpo de la petición.
     * @return string Respuesta del servidor.
     */
    public function usePut($direccion, $datos)
    {
        $client = new Client();
        $headers = ['Authorization' => 'Bearer ' . $_SESSION["token"]];
        $options = $datos;
        $request = new Request('PUT', $_SESSION["rapi"] . '/' . $direccion, $headers);
        $res = $client->sendAsync($request, $options)->wait();
        return $res->getBody();
    }

    /**
     * Envía una petición DELETE usando Guzzle con autenticación via token.
     *
     * @param string $direccion URL relativa para la petición.
     * @return string Respuesta del servidor.
     */
    public function  useDelete($direccion)
    {

        $client = new Client();
        $headers = ['Authorization' => 'Bearer ' . $_SESSION["token"]];
        $request = new Request('DELETE', $_SESSION["rapi"] . '/' . $direccion, $headers);
        $res = $client->sendAsync($request)->wait();

        return $res->getBody();
    }
}
