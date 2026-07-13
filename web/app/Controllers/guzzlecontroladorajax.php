<?php
// App/Controllers/guzzlecontroladorajax.php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require '../../vendor/autoload.php';

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Psr7\Request;

class guzzleControlador
{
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ]
                ]
            ];
        }

        if ($aux == 9) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ]
                ]
            ];
        }


        if ($aux == 10) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ]
                ]
            ];
        }

        if ($aux == 11) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ]
                ]
            ];
        }

        if ($aux == 12) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ]
                ]
            ];
        }

        if ($aux == 13) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ],
                    [
                        'name' => $arreglo[13][0],
                        'contents' => $arreglo[13][1]
                    ]
                ]
            ];
        }

        if ($aux == 14) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ],
                    [
                        'name' => $arreglo[13][0],
                        'contents' => $arreglo[13][1]
                    ],
                    [
                        'name' => $arreglo[14][0],
                        'contents' => $arreglo[14][1]
                    ]
                ]
            ];
        }

        if ($aux == 15) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ],
                    [
                        'name' => $arreglo[13][0],
                        'contents' => $arreglo[13][1]
                    ],
                    [
                        'name' => $arreglo[14][0],
                        'contents' => $arreglo[14][1]
                    ],
                    [
                        'name' => $arreglo[15][0],
                        'contents' => $arreglo[15][1]
                    ]
                ]
            ];
        }

        if ($aux == 16) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ],
                    [
                        'name' => $arreglo[13][0],
                        'contents' => $arreglo[13][1]
                    ],
                    [
                        'name' => $arreglo[14][0],
                        'contents' => $arreglo[14][1]
                    ],
                    [
                        'name' => $arreglo[15][0],
                        'contents' => $arreglo[15][1]
                    ],
                    [
                        'name' => $arreglo[16][0],
                        'contents' => $arreglo[16][1]
                    ]
                ]
            ];
        }

        if ($aux == 17) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ],
                    [
                        'name' => $arreglo[13][0],
                        'contents' => $arreglo[13][1]
                    ],
                    [
                        'name' => $arreglo[14][0],
                        'contents' => $arreglo[14][1]
                    ],
                    [
                        'name' => $arreglo[15][0],
                        'contents' => $arreglo[15][1]
                    ],
                    [
                        'name' => $arreglo[16][0],
                        'contents' => $arreglo[16][1]
                    ],
                    [
                        'name' => $arreglo[17][0],
                        'contents' => $arreglo[17][1]
                    ]
                ]
            ];
        }

        if ($aux == 18) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ],
                    [
                        'name' => $arreglo[13][0],
                        'contents' => $arreglo[13][1]
                    ],
                    [
                        'name' => $arreglo[14][0],
                        'contents' => $arreglo[14][1]
                    ],
                    [
                        'name' => $arreglo[15][0],
                        'contents' => $arreglo[15][1]
                    ],
                    [
                        'name' => $arreglo[16][0],
                        'contents' => $arreglo[16][1]
                    ],
                    [
                        'name' => $arreglo[17][0],
                        'contents' => $arreglo[17][1]
                    ],
                    [
                        'name' => $arreglo[18][0],
                        'contents' => $arreglo[18][1]
                    ]
                ]
            ];
        }

        if ($aux == 19) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ],
                    [
                        'name' => $arreglo[13][0],
                        'contents' => $arreglo[13][1]
                    ],
                    [
                        'name' => $arreglo[14][0],
                        'contents' => $arreglo[14][1]
                    ],
                    [
                        'name' => $arreglo[15][0],
                        'contents' => $arreglo[15][1]
                    ],
                    [
                        'name' => $arreglo[16][0],
                        'contents' => $arreglo[16][1]
                    ],
                    [
                        'name' => $arreglo[17][0],
                        'contents' => $arreglo[17][1]
                    ],
                    [
                        'name' => $arreglo[18][0],
                        'contents' => $arreglo[18][1]
                    ],
                    [
                        'name' => $arreglo[19][0],
                        'contents' => $arreglo[19][1]
                    ]
                ]
            ];
        }

        if ($aux == 20) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ],
                    [
                        'name' => $arreglo[13][0],
                        'contents' => $arreglo[13][1]
                    ],
                    [
                        'name' => $arreglo[14][0],
                        'contents' => $arreglo[14][1]
                    ],
                    [
                        'name' => $arreglo[15][0],
                        'contents' => $arreglo[15][1]
                    ],
                    [
                        'name' => $arreglo[16][0],
                        'contents' => $arreglo[16][1]
                    ],
                    [
                        'name' => $arreglo[17][0],
                        'contents' => $arreglo[17][1]
                    ],
                    [
                        'name' => $arreglo[18][0],
                        'contents' => $arreglo[18][1]
                    ],
                    [
                        'name' => $arreglo[19][0],
                        'contents' => $arreglo[19][1]
                    ],
                    [
                        'name' => $arreglo[20][0],
                        'contents' => $arreglo[20][1]
                    ]
                ]
            ];
        }

        if ($aux == 21) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ],
                    [
                        'name' => $arreglo[13][0],
                        'contents' => $arreglo[13][1]
                    ],
                    [
                        'name' => $arreglo[14][0],
                        'contents' => $arreglo[14][1]
                    ],
                    [
                        'name' => $arreglo[15][0],
                        'contents' => $arreglo[15][1]
                    ],
                    [
                        'name' => $arreglo[16][0],
                        'contents' => $arreglo[16][1]
                    ],
                    [
                        'name' => $arreglo[17][0],
                        'contents' => $arreglo[17][1]
                    ],
                    [
                        'name' => $arreglo[18][0],
                        'contents' => $arreglo[18][1]
                    ],
                    [
                        'name' => $arreglo[19][0],
                        'contents' => $arreglo[19][1]
                    ],
                    [
                        'name' => $arreglo[20][0],
                        'contents' => $arreglo[20][1]
                    ],
                    [
                        'name' => $arreglo[21][0],
                        'contents' => $arreglo[21][1]
                    ]
                ]
            ];
        }


        if ($aux == 22) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ],
                    [
                        'name' => $arreglo[13][0],
                        'contents' => $arreglo[13][1]
                    ],
                    [
                        'name' => $arreglo[14][0],
                        'contents' => $arreglo[14][1]
                    ],
                    [
                        'name' => $arreglo[15][0],
                        'contents' => $arreglo[15][1]
                    ],
                    [
                        'name' => $arreglo[16][0],
                        'contents' => $arreglo[16][1]
                    ],
                    [
                        'name' => $arreglo[17][0],
                        'contents' => $arreglo[17][1]
                    ],
                    [
                        'name' => $arreglo[18][0],
                        'contents' => $arreglo[18][1]
                    ],
                    [
                        'name' => $arreglo[19][0],
                        'contents' => $arreglo[19][1]
                    ],
                    [
                        'name' => $arreglo[20][0],
                        'contents' => $arreglo[20][1]
                    ],
                    [
                        'name' => $arreglo[21][0],
                        'contents' => $arreglo[21][1]
                    ],
                    [
                        'name' => $arreglo[22][0],
                        'contents' => $arreglo[22][1]
                    ]
                ]
            ];
        }

        if ($aux == 23) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ],
                    [
                        'name' => $arreglo[13][0],
                        'contents' => $arreglo[13][1]
                    ],
                    [
                        'name' => $arreglo[14][0],
                        'contents' => $arreglo[14][1]
                    ],
                    [
                        'name' => $arreglo[15][0],
                        'contents' => $arreglo[15][1]
                    ],
                    [
                        'name' => $arreglo[16][0],
                        'contents' => $arreglo[16][1]
                    ],
                    [
                        'name' => $arreglo[17][0],
                        'contents' => $arreglo[17][1]
                    ],
                    [
                        'name' => $arreglo[18][0],
                        'contents' => $arreglo[18][1]
                    ],
                    [
                        'name' => $arreglo[19][0],
                        'contents' => $arreglo[19][1]
                    ],
                    [
                        'name' => $arreglo[20][0],
                        'contents' => $arreglo[20][1]
                    ],
                    [
                        'name' => $arreglo[21][0],
                        'contents' => $arreglo[21][1]
                    ],
                    [
                        'name' => $arreglo[22][0],
                        'contents' => $arreglo[22][1]
                    ],
                    [
                        'name' => $arreglo[23][0],
                        'contents' => $arreglo[23][1]
                    ]
                ]
            ];
        }

        if ($aux == 24) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ],
                    [
                        'name' => $arreglo[13][0],
                        'contents' => $arreglo[13][1]
                    ],
                    [
                        'name' => $arreglo[14][0],
                        'contents' => $arreglo[14][1]
                    ],
                    [
                        'name' => $arreglo[15][0],
                        'contents' => $arreglo[15][1]
                    ],
                    [
                        'name' => $arreglo[16][0],
                        'contents' => $arreglo[16][1]
                    ],
                    [
                        'name' => $arreglo[17][0],
                        'contents' => $arreglo[17][1]
                    ],
                    [
                        'name' => $arreglo[18][0],
                        'contents' => $arreglo[18][1]
                    ],
                    [
                        'name' => $arreglo[19][0],
                        'contents' => $arreglo[19][1]
                    ],
                    [
                        'name' => $arreglo[20][0],
                        'contents' => $arreglo[20][1]
                    ],
                    [
                        'name' => $arreglo[21][0],
                        'contents' => $arreglo[21][1]
                    ],
                    [
                        'name' => $arreglo[22][0],
                        'contents' => $arreglo[22][1]
                    ],
                    [
                        'name' => $arreglo[23][0],
                        'contents' => $arreglo[23][1]
                    ],
                    [
                        'name' => $arreglo[24][0],
                        'contents' => $arreglo[24][1]
                    ]
                ]
            ];
        }

        if ($aux == 25) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ],
                    [
                        'name' => $arreglo[13][0],
                        'contents' => $arreglo[13][1]
                    ],
                    [
                        'name' => $arreglo[14][0],
                        'contents' => $arreglo[14][1]
                    ],
                    [
                        'name' => $arreglo[15][0],
                        'contents' => $arreglo[15][1]
                    ],
                    [
                        'name' => $arreglo[16][0],
                        'contents' => $arreglo[16][1]
                    ],
                    [
                        'name' => $arreglo[17][0],
                        'contents' => $arreglo[17][1]
                    ],
                    [
                        'name' => $arreglo[18][0],
                        'contents' => $arreglo[18][1]
                    ],
                    [
                        'name' => $arreglo[19][0],
                        'contents' => $arreglo[19][1]
                    ],
                    [
                        'name' => $arreglo[20][0],
                        'contents' => $arreglo[20][1]
                    ],
                    [
                        'name' => $arreglo[21][0],
                        'contents' => $arreglo[21][1]
                    ],
                    [
                        'name' => $arreglo[22][0],
                        'contents' => $arreglo[22][1]
                    ],
                    [
                        'name' => $arreglo[23][0],
                        'contents' => $arreglo[23][1]
                    ],
                    [
                        'name' => $arreglo[24][0],
                        'contents' => $arreglo[24][1]
                    ],
                    [
                        'name' => $arreglo[25][0],
                        'contents' => $arreglo[25][1]
                    ]
                ]
            ];
        }

        if ($aux == 26) {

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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ],
                    [
                        'name' => $arreglo[13][0],
                        'contents' => $arreglo[13][1]
                    ],
                    [
                        'name' => $arreglo[14][0],
                        'contents' => $arreglo[14][1]
                    ],
                    [
                        'name' => $arreglo[15][0],
                        'contents' => $arreglo[15][1]
                    ],
                    [
                        'name' => $arreglo[16][0],
                        'contents' => $arreglo[16][1]
                    ],
                    [
                        'name' => $arreglo[17][0],
                        'contents' => $arreglo[17][1]
                    ],
                    [
                        'name' => $arreglo[18][0],
                        'contents' => $arreglo[18][1]
                    ],
                    [
                        'name' => $arreglo[19][0],
                        'contents' => $arreglo[19][1]
                    ],
                    [
                        'name' => $arreglo[20][0],
                        'contents' => $arreglo[20][1]
                    ],
                    [
                        'name' => $arreglo[21][0],
                        'contents' => $arreglo[21][1]
                    ],
                    [
                        'name' => $arreglo[22][0],
                        'contents' => $arreglo[22][1]
                    ],
                    [
                        'name' => $arreglo[23][0],
                        'contents' => $arreglo[23][1]
                    ],
                    [
                        'name' => $arreglo[24][0],
                        'contents' => $arreglo[24][1]
                    ],
                    [
                        'name' => $arreglo[25][0],
                        'contents' => $arreglo[25][1]
                    ],
                    [
                        'name' => $arreglo[26][0],
                        'contents' => $arreglo[26][1]
                    ]
                ]
            ];
        }

        if ($aux == 27) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ],
                    [
                        'name' => $arreglo[13][0],
                        'contents' => $arreglo[13][1]
                    ],
                    [
                        'name' => $arreglo[14][0],
                        'contents' => $arreglo[14][1]
                    ],
                    [
                        'name' => $arreglo[15][0],
                        'contents' => $arreglo[15][1]
                    ],
                    [
                        'name' => $arreglo[16][0],
                        'contents' => $arreglo[16][1]
                    ],
                    [
                        'name' => $arreglo[17][0],
                        'contents' => $arreglo[17][1]
                    ],
                    [
                        'name' => $arreglo[18][0],
                        'contents' => $arreglo[18][1]
                    ],
                    [
                        'name' => $arreglo[19][0],
                        'contents' => $arreglo[19][1]
                    ],
                    [
                        'name' => $arreglo[20][0],
                        'contents' => $arreglo[20][1]
                    ],
                    [
                        'name' => $arreglo[21][0],
                        'contents' => $arreglo[21][1]
                    ],
                    [
                        'name' => $arreglo[22][0],
                        'contents' => $arreglo[22][1]
                    ],
                    [
                        'name' => $arreglo[23][0],
                        'contents' => $arreglo[23][1]
                    ],
                    [
                        'name' => $arreglo[24][0],
                        'contents' => $arreglo[24][1]
                    ],
                    [
                        'name' => $arreglo[25][0],
                        'contents' => $arreglo[25][1]
                    ],
                    [
                        'name' => $arreglo[26][0],
                        'contents' => $arreglo[26][1]
                    ],
                    [
                        'name' => $arreglo[27][0],
                        'contents' => $arreglo[27][1]
                    ]
                ]
            ];
        }

        if ($aux == 28) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ],
                    [
                        'name' => $arreglo[13][0],
                        'contents' => $arreglo[13][1]
                    ],
                    [
                        'name' => $arreglo[14][0],
                        'contents' => $arreglo[14][1]
                    ],
                    [
                        'name' => $arreglo[15][0],
                        'contents' => $arreglo[15][1]
                    ],
                    [
                        'name' => $arreglo[16][0],
                        'contents' => $arreglo[16][1]
                    ],
                    [
                        'name' => $arreglo[17][0],
                        'contents' => $arreglo[17][1]
                    ],
                    [
                        'name' => $arreglo[18][0],
                        'contents' => $arreglo[18][1]
                    ],
                    [
                        'name' => $arreglo[19][0],
                        'contents' => $arreglo[19][1]
                    ],
                    [
                        'name' => $arreglo[20][0],
                        'contents' => $arreglo[20][1]
                    ],
                    [
                        'name' => $arreglo[21][0],
                        'contents' => $arreglo[21][1]
                    ],
                    [
                        'name' => $arreglo[22][0],
                        'contents' => $arreglo[22][1]
                    ],
                    [
                        'name' => $arreglo[23][0],
                        'contents' => $arreglo[23][1]
                    ],
                    [
                        'name' => $arreglo[24][0],
                        'contents' => $arreglo[24][1]
                    ],
                    [
                        'name' => $arreglo[25][0],
                        'contents' => $arreglo[25][1]
                    ],
                    [
                        'name' => $arreglo[26][0],
                        'contents' => $arreglo[26][1]
                    ],
                    [
                        'name' => $arreglo[27][0],
                        'contents' => $arreglo[27][1]
                    ],
                    [
                        'name' => $arreglo[28][0],
                        'contents' => $arreglo[28][1]
                    ]
                ]
            ];
        }

        if ($aux == 29) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ],
                    [
                        'name' => $arreglo[13][0],
                        'contents' => $arreglo[13][1]
                    ],
                    [
                        'name' => $arreglo[14][0],
                        'contents' => $arreglo[14][1]
                    ],
                    [
                        'name' => $arreglo[15][0],
                        'contents' => $arreglo[15][1]
                    ],
                    [
                        'name' => $arreglo[16][0],
                        'contents' => $arreglo[16][1]
                    ],
                    [
                        'name' => $arreglo[17][0],
                        'contents' => $arreglo[17][1]
                    ],
                    [
                        'name' => $arreglo[18][0],
                        'contents' => $arreglo[18][1]
                    ],
                    [
                        'name' => $arreglo[19][0],
                        'contents' => $arreglo[19][1]
                    ],
                    [
                        'name' => $arreglo[20][0],
                        'contents' => $arreglo[20][1]
                    ],
                    [
                        'name' => $arreglo[21][0],
                        'contents' => $arreglo[21][1]
                    ],
                    [
                        'name' => $arreglo[22][0],
                        'contents' => $arreglo[22][1]
                    ],
                    [
                        'name' => $arreglo[23][0],
                        'contents' => $arreglo[23][1]
                    ],
                    [
                        'name' => $arreglo[24][0],
                        'contents' => $arreglo[24][1]
                    ],
                    [
                        'name' => $arreglo[25][0],
                        'contents' => $arreglo[25][1]
                    ],
                    [
                        'name' => $arreglo[26][0],
                        'contents' => $arreglo[26][1]
                    ],
                    [
                        'name' => $arreglo[27][0],
                        'contents' => $arreglo[27][1]
                    ],
                    [
                        'name' => $arreglo[28][0],
                        'contents' => $arreglo[28][1]
                    ],
                    [
                        'name' => $arreglo[29][0],
                        'contents' => $arreglo[29][1]
                    ]
                ]
            ];
        }
        if ($aux == 30) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ],
                    [
                        'name' => $arreglo[13][0],
                        'contents' => $arreglo[13][1]
                    ],
                    [
                        'name' => $arreglo[14][0],
                        'contents' => $arreglo[14][1]
                    ],
                    [
                        'name' => $arreglo[15][0],
                        'contents' => $arreglo[15][1]
                    ],
                    [
                        'name' => $arreglo[16][0],
                        'contents' => $arreglo[16][1]
                    ],
                    [
                        'name' => $arreglo[17][0],
                        'contents' => $arreglo[17][1]
                    ],
                    [
                        'name' => $arreglo[18][0],
                        'contents' => $arreglo[18][1]
                    ],
                    [
                        'name' => $arreglo[19][0],
                        'contents' => $arreglo[19][1]
                    ],
                    [
                        'name' => $arreglo[20][0],
                        'contents' => $arreglo[20][1]
                    ],
                    [
                        'name' => $arreglo[21][0],
                        'contents' => $arreglo[21][1]
                    ],
                    [
                        'name' => $arreglo[22][0],
                        'contents' => $arreglo[22][1]
                    ],
                    [
                        'name' => $arreglo[23][0],
                        'contents' => $arreglo[23][1]
                    ],
                    [
                        'name' => $arreglo[24][0],
                        'contents' => $arreglo[24][1]
                    ],
                    [
                        'name' => $arreglo[25][0],
                        'contents' => $arreglo[25][1]
                    ],
                    [
                        'name' => $arreglo[26][0],
                        'contents' => $arreglo[26][1]
                    ],
                    [
                        'name' => $arreglo[27][0],
                        'contents' => $arreglo[27][1]
                    ],
                    [
                        'name' => $arreglo[28][0],
                        'contents' => $arreglo[28][1],
                    ],
                    [
                        'name' => $arreglo[29][0],
                        'contents' => $arreglo[29][1]
                    ],
                    [
                        'name' => $arreglo[30][0],
                        'contents' => $arreglo[30][1]
                    ]
                ]
            ];
        }
        if ($aux == 31) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ],
                    [
                        'name' => $arreglo[13][0],
                        'contents' => $arreglo[13][1]
                    ],
                    [
                        'name' => $arreglo[14][0],
                        'contents' => $arreglo[14][1]
                    ],
                    [
                        'name' => $arreglo[15][0],
                        'contents' => $arreglo[15][1]
                    ],
                    [
                        'name' => $arreglo[16][0],
                        'contents' => $arreglo[16][1]
                    ],
                    [
                        'name' => $arreglo[17][0],
                        'contents' => $arreglo[17][1]
                    ],
                    [
                        'name' => $arreglo[18][0],
                        'contents' => $arreglo[18][1]
                    ],
                    [
                        'name' => $arreglo[19][0],
                        'contents' => $arreglo[19][1]
                    ],
                    [
                        'name' => $arreglo[20][0],
                        'contents' => $arreglo[20][1]
                    ],
                    [
                        'name' => $arreglo[21][0],
                        'contents' => $arreglo[21][1]
                    ],
                    [
                        'name' => $arreglo[22][0],
                        'contents' => $arreglo[22][1]
                    ],
                    [
                        'name' => $arreglo[23][0],
                        'contents' => $arreglo[23][1]
                    ],
                    [
                        'name' => $arreglo[24][0],
                        'contents' => $arreglo[24][1]
                    ],
                    [
                        'name' => $arreglo[25][0],
                        'contents' => $arreglo[25][1]
                    ],
                    [
                        'name' => $arreglo[26][0],
                        'contents' => $arreglo[26][1]
                    ],
                    [
                        'name' => $arreglo[27][0],
                        'contents' => $arreglo[27][1]
                    ],
                    [
                        'name' => $arreglo[28][0],
                        'contents' => $arreglo[28][1],
                    ],
                    [
                        'name' => $arreglo[29][0],
                        'contents' => $arreglo[29][1]
                    ],
                    [
                        'name' => $arreglo[30][0],
                        'contents' => $arreglo[30][1]
                    ],
                    [
                        'name' => $arreglo[31][0],
                        'contents' => $arreglo[31][1]
                    ]
                ]
            ];
        }
        if ($aux == 32) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ],
                    [
                        'name' => $arreglo[13][0],
                        'contents' => $arreglo[13][1]
                    ],
                    [
                        'name' => $arreglo[14][0],
                        'contents' => $arreglo[14][1]
                    ],
                    [
                        'name' => $arreglo[15][0],
                        'contents' => $arreglo[15][1]
                    ],
                    [
                        'name' => $arreglo[16][0],
                        'contents' => $arreglo[16][1]
                    ],
                    [
                        'name' => $arreglo[17][0],
                        'contents' => $arreglo[17][1]
                    ],
                    [
                        'name' => $arreglo[18][0],
                        'contents' => $arreglo[18][1]
                    ],
                    [
                        'name' => $arreglo[19][0],
                        'contents' => $arreglo[19][1]
                    ],
                    [
                        'name' => $arreglo[20][0],
                        'contents' => $arreglo[20][1]
                    ],
                    [
                        'name' => $arreglo[21][0],
                        'contents' => $arreglo[21][1]
                    ],
                    [
                        'name' => $arreglo[22][0],
                        'contents' => $arreglo[22][1]
                    ],
                    [
                        'name' => $arreglo[23][0],
                        'contents' => $arreglo[23][1]
                    ],
                    [
                        'name' => $arreglo[24][0],
                        'contents' => $arreglo[24][1]
                    ],
                    [
                        'name' => $arreglo[25][0],
                        'contents' => $arreglo[25][1]
                    ],
                    [
                        'name' => $arreglo[26][0],
                        'contents' => $arreglo[26][1]
                    ],
                    [
                        'name' => $arreglo[27][0],
                        'contents' => $arreglo[27][1]
                    ],
                    [
                        'name' => $arreglo[28][0],
                        'contents' => $arreglo[28][1],
                    ],
                    [
                        'name' => $arreglo[29][0],
                        'contents' => $arreglo[29][1]
                    ],
                    [
                        'name' => $arreglo[30][0],
                        'contents' => $arreglo[30][1]
                    ],
                    [
                        'name' => $arreglo[31][0],
                        'contents' => $arreglo[31][1]
                    ],
                    [
                        'name' => $arreglo[32][0],
                        'contents' => $arreglo[32][1]
                    ]
                ]
            ];
        }
        if ($aux == 33) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ],
                    [
                        'name' => $arreglo[13][0],
                        'contents' => $arreglo[13][1]
                    ],
                    [
                        'name' => $arreglo[14][0],
                        'contents' => $arreglo[14][1]
                    ],
                    [
                        'name' => $arreglo[15][0],
                        'contents' => $arreglo[15][1]
                    ],
                    [
                        'name' => $arreglo[16][0],
                        'contents' => $arreglo[16][1]
                    ],
                    [
                        'name' => $arreglo[17][0],
                        'contents' => $arreglo[17][1]
                    ],
                    [
                        'name' => $arreglo[18][0],
                        'contents' => $arreglo[18][1]
                    ],
                    [
                        'name' => $arreglo[19][0],
                        'contents' => $arreglo[19][1]
                    ],
                    [
                        'name' => $arreglo[20][0],
                        'contents' => $arreglo[20][1]
                    ],
                    [
                        'name' => $arreglo[21][0],
                        'contents' => $arreglo[21][1]
                    ],
                    [
                        'name' => $arreglo[22][0],
                        'contents' => $arreglo[22][1]
                    ],
                    [
                        'name' => $arreglo[23][0],
                        'contents' => $arreglo[23][1]
                    ],
                    [
                        'name' => $arreglo[24][0],
                        'contents' => $arreglo[24][1]
                    ],
                    [
                        'name' => $arreglo[25][0],
                        'contents' => $arreglo[25][1]
                    ],
                    [
                        'name' => $arreglo[26][0],
                        'contents' => $arreglo[26][1]
                    ],
                    [
                        'name' => $arreglo[27][0],
                        'contents' => $arreglo[27][1]
                    ],
                    [
                        'name' => $arreglo[28][0],
                        'contents' => $arreglo[28][1],
                    ],
                    [
                        'name' => $arreglo[29][0],
                        'contents' => $arreglo[29][1]
                    ],
                    [
                        'name' => $arreglo[30][0],
                        'contents' => $arreglo[30][1]
                    ],
                    [
                        'name' => $arreglo[31][0],
                        'contents' => $arreglo[31][1]
                    ],
                    [
                        'name' => $arreglo[32][0],
                        'contents' => $arreglo[32][1]
                    ],
                    [
                        'name' => $arreglo[33][0],
                        'contents' => $arreglo[33][1]
                    ]
                ]
            ];
        }
        if ($aux == 34) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ],
                    [
                        'name' => $arreglo[13][0],
                        'contents' => $arreglo[13][1]
                    ],
                    [
                        'name' => $arreglo[14][0],
                        'contents' => $arreglo[14][1]
                    ],
                    [
                        'name' => $arreglo[15][0],
                        'contents' => $arreglo[15][1]
                    ],
                    [
                        'name' => $arreglo[16][0],
                        'contents' => $arreglo[16][1]
                    ],
                    [
                        'name' => $arreglo[17][0],
                        'contents' => $arreglo[17][1]
                    ],
                    [
                        'name' => $arreglo[18][0],
                        'contents' => $arreglo[18][1]
                    ],
                    [
                        'name' => $arreglo[19][0],
                        'contents' => $arreglo[19][1]
                    ],
                    [
                        'name' => $arreglo[20][0],
                        'contents' => $arreglo[20][1]
                    ],
                    [
                        'name' => $arreglo[21][0],
                        'contents' => $arreglo[21][1]
                    ],
                    [
                        'name' => $arreglo[22][0],
                        'contents' => $arreglo[22][1]
                    ],
                    [
                        'name' => $arreglo[23][0],
                        'contents' => $arreglo[23][1]
                    ],
                    [
                        'name' => $arreglo[24][0],
                        'contents' => $arreglo[24][1]
                    ],
                    [
                        'name' => $arreglo[25][0],
                        'contents' => $arreglo[25][1]
                    ],
                    [
                        'name' => $arreglo[26][0],
                        'contents' => $arreglo[26][1]
                    ],
                    [
                        'name' => $arreglo[27][0],
                        'contents' => $arreglo[27][1]
                    ],
                    [
                        'name' => $arreglo[28][0],
                        'contents' => $arreglo[28][1],
                    ],
                    [
                        'name' => $arreglo[29][0],
                        'contents' => $arreglo[29][1]
                    ],
                    [
                        'name' => $arreglo[30][0],
                        'contents' => $arreglo[30][1]
                    ],
                    [
                        'name' => $arreglo[31][0],
                        'contents' => $arreglo[31][1]
                    ],
                    [
                        'name' => $arreglo[32][0],
                        'contents' => $arreglo[32][1]
                    ],
                    [
                        'name' => $arreglo[33][0],
                        'contents' => $arreglo[33][1]
                    ],
                    [
                        'name' => $arreglo[34][0],
                        'contents' => $arreglo[34][1]
                    ]
                ]
            ];
        }
        if ($aux == 35) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ],
                    [
                        'name' => $arreglo[13][0],
                        'contents' => $arreglo[13][1]
                    ],
                    [
                        'name' => $arreglo[14][0],
                        'contents' => $arreglo[14][1]
                    ],
                    [
                        'name' => $arreglo[15][0],
                        'contents' => $arreglo[15][1]
                    ],
                    [
                        'name' => $arreglo[16][0],
                        'contents' => $arreglo[16][1]
                    ],
                    [
                        'name' => $arreglo[17][0],
                        'contents' => $arreglo[17][1]
                    ],
                    [
                        'name' => $arreglo[18][0],
                        'contents' => $arreglo[18][1]
                    ],
                    [
                        'name' => $arreglo[19][0],
                        'contents' => $arreglo[19][1]
                    ],
                    [
                        'name' => $arreglo[20][0],
                        'contents' => $arreglo[20][1]
                    ],
                    [
                        'name' => $arreglo[21][0],
                        'contents' => $arreglo[21][1]
                    ],
                    [
                        'name' => $arreglo[22][0],
                        'contents' => $arreglo[22][1]
                    ],
                    [
                        'name' => $arreglo[23][0],
                        'contents' => $arreglo[23][1]
                    ],
                    [
                        'name' => $arreglo[24][0],
                        'contents' => $arreglo[24][1]
                    ],
                    [
                        'name' => $arreglo[25][0],
                        'contents' => $arreglo[25][1]
                    ],
                    [
                        'name' => $arreglo[26][0],
                        'contents' => $arreglo[26][1]
                    ],
                    [
                        'name' => $arreglo[27][0],
                        'contents' => $arreglo[27][1]
                    ],
                    [
                        'name' => $arreglo[28][0],
                        'contents' => $arreglo[28][1],
                    ],
                    [
                        'name' => $arreglo[29][0],
                        'contents' => $arreglo[29][1]
                    ],
                    [
                        'name' => $arreglo[30][0],
                        'contents' => $arreglo[30][1]
                    ],
                    [
                        'name' => $arreglo[31][0],
                        'contents' => $arreglo[31][1]
                    ],
                    [
                        'name' => $arreglo[32][0],
                        'contents' => $arreglo[32][1]
                    ],
                    [
                        'name' => $arreglo[33][0],
                        'contents' => $arreglo[33][1]
                    ],
                    [
                        'name' => $arreglo[34][0],
                        'contents' => $arreglo[34][1]
                    ],
                    [
                        'name' => $arreglo[35][0],
                        'contents' => $arreglo[35][1]
                    ]
                ]
            ];
        }
        if ($aux == 36) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ],
                    [
                        'name' => $arreglo[13][0],
                        'contents' => $arreglo[13][1]
                    ],
                    [
                        'name' => $arreglo[14][0],
                        'contents' => $arreglo[14][1]
                    ],
                    [
                        'name' => $arreglo[15][0],
                        'contents' => $arreglo[15][1]
                    ],
                    [
                        'name' => $arreglo[16][0],
                        'contents' => $arreglo[16][1]
                    ],
                    [
                        'name' => $arreglo[17][0],
                        'contents' => $arreglo[17][1]
                    ],
                    [
                        'name' => $arreglo[18][0],
                        'contents' => $arreglo[18][1]
                    ],
                    [
                        'name' => $arreglo[19][0],
                        'contents' => $arreglo[19][1]
                    ],
                    [
                        'name' => $arreglo[20][0],
                        'contents' => $arreglo[20][1]
                    ],
                    [
                        'name' => $arreglo[21][0],
                        'contents' => $arreglo[21][1]
                    ],
                    [
                        'name' => $arreglo[22][0],
                        'contents' => $arreglo[22][1]
                    ],
                    [
                        'name' => $arreglo[23][0],
                        'contents' => $arreglo[23][1]
                    ],
                    [
                        'name' => $arreglo[24][0],
                        'contents' => $arreglo[24][1]
                    ],
                    [
                        'name' => $arreglo[25][0],
                        'contents' => $arreglo[25][1]
                    ],
                    [
                        'name' => $arreglo[26][0],
                        'contents' => $arreglo[26][1]
                    ],
                    [
                        'name' => $arreglo[27][0],
                        'contents' => $arreglo[27][1]
                    ],
                    [
                        'name' => $arreglo[28][0],
                        'contents' => $arreglo[28][1],
                    ],
                    [
                        'name' => $arreglo[29][0],
                        'contents' => $arreglo[29][1]
                    ],
                    [
                        'name' => $arreglo[30][0],
                        'contents' => $arreglo[30][1]
                    ],
                    [
                        'name' => $arreglo[31][0],
                        'contents' => $arreglo[31][1]
                    ],
                    [
                        'name' => $arreglo[32][0],
                        'contents' => $arreglo[32][1]
                    ],
                    [
                        'name' => $arreglo[33][0],
                        'contents' => $arreglo[33][1]
                    ],
                    [
                        'name' => $arreglo[34][0],
                        'contents' => $arreglo[34][1]
                    ],
                    [
                        'name' => $arreglo[35][0],
                        'contents' => $arreglo[35][1]
                    ],
                    [
                        'name' => $arreglo[36][0],
                        'contents' => $arreglo[36][1]
                    ]
                ]
            ];
        }
        if ($aux == 37) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ],
                    [
                        'name' => $arreglo[13][0],
                        'contents' => $arreglo[13][1]
                    ],
                    [
                        'name' => $arreglo[14][0],
                        'contents' => $arreglo[14][1]
                    ],
                    [
                        'name' => $arreglo[15][0],
                        'contents' => $arreglo[15][1]
                    ],
                    [
                        'name' => $arreglo[16][0],
                        'contents' => $arreglo[16][1]
                    ],
                    [
                        'name' => $arreglo[17][0],
                        'contents' => $arreglo[17][1]
                    ],
                    [
                        'name' => $arreglo[18][0],
                        'contents' => $arreglo[18][1]
                    ],
                    [
                        'name' => $arreglo[19][0],
                        'contents' => $arreglo[19][1]
                    ],
                    [
                        'name' => $arreglo[20][0],
                        'contents' => $arreglo[20][1]
                    ],
                    [
                        'name' => $arreglo[21][0],
                        'contents' => $arreglo[21][1]
                    ],
                    [
                        'name' => $arreglo[22][0],
                        'contents' => $arreglo[22][1]
                    ],
                    [
                        'name' => $arreglo[23][0],
                        'contents' => $arreglo[23][1]
                    ],
                    [
                        'name' => $arreglo[24][0],
                        'contents' => $arreglo[24][1]
                    ],
                    [
                        'name' => $arreglo[25][0],
                        'contents' => $arreglo[25][1]
                    ],
                    [
                        'name' => $arreglo[26][0],
                        'contents' => $arreglo[26][1]
                    ],
                    [
                        'name' => $arreglo[27][0],
                        'contents' => $arreglo[27][1]
                    ],
                    [
                        'name' => $arreglo[28][0],
                        'contents' => $arreglo[28][1],
                    ],
                    [
                        'name' => $arreglo[29][0],
                        'contents' => $arreglo[29][1]
                    ],
                    [
                        'name' => $arreglo[30][0],
                        'contents' => $arreglo[30][1]
                    ],
                    [
                        'name' => $arreglo[31][0],
                        'contents' => $arreglo[31][1]
                    ],
                    [
                        'name' => $arreglo[32][0],
                        'contents' => $arreglo[32][1]
                    ],
                    [
                        'name' => $arreglo[33][0],
                        'contents' => $arreglo[33][1]
                    ],
                    [
                        'name' => $arreglo[34][0],
                        'contents' => $arreglo[34][1]
                    ],
                    [
                        'name' => $arreglo[35][0],
                        'contents' => $arreglo[35][1]
                    ],
                    [
                        'name' => $arreglo[36][0],
                        'contents' => $arreglo[36][1]
                    ],
                    [
                        'name' => $arreglo[37][0],
                        'contents' => $arreglo[37][1]
                    ]
                ]
            ];
        }
        if ($aux == 38) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ],
                    [
                        'name' => $arreglo[13][0],
                        'contents' => $arreglo[13][1]
                    ],
                    [
                        'name' => $arreglo[14][0],
                        'contents' => $arreglo[14][1]
                    ],
                    [
                        'name' => $arreglo[15][0],
                        'contents' => $arreglo[15][1]
                    ],
                    [
                        'name' => $arreglo[16][0],
                        'contents' => $arreglo[16][1]
                    ],
                    [
                        'name' => $arreglo[17][0],
                        'contents' => $arreglo[17][1]
                    ],
                    [
                        'name' => $arreglo[18][0],
                        'contents' => $arreglo[18][1]
                    ],
                    [
                        'name' => $arreglo[19][0],
                        'contents' => $arreglo[19][1]
                    ],
                    [
                        'name' => $arreglo[20][0],
                        'contents' => $arreglo[20][1]
                    ],
                    [
                        'name' => $arreglo[21][0],
                        'contents' => $arreglo[21][1]
                    ],
                    [
                        'name' => $arreglo[22][0],
                        'contents' => $arreglo[22][1]
                    ],
                    [
                        'name' => $arreglo[23][0],
                        'contents' => $arreglo[23][1]
                    ],
                    [
                        'name' => $arreglo[24][0],
                        'contents' => $arreglo[24][1]
                    ],
                    [
                        'name' => $arreglo[25][0],
                        'contents' => $arreglo[25][1]
                    ],
                    [
                        'name' => $arreglo[26][0],
                        'contents' => $arreglo[26][1]
                    ],
                    [
                        'name' => $arreglo[27][0],
                        'contents' => $arreglo[27][1]
                    ],
                    [
                        'name' => $arreglo[28][0],
                        'contents' => $arreglo[28][1],
                    ],
                    [
                        'name' => $arreglo[29][0],
                        'contents' => $arreglo[29][1]
                    ],
                    [
                        'name' => $arreglo[30][0],
                        'contents' => $arreglo[30][1]
                    ],
                    [
                        'name' => $arreglo[31][0],
                        'contents' => $arreglo[31][1]
                    ],
                    [
                        'name' => $arreglo[32][0],
                        'contents' => $arreglo[32][1]
                    ],
                    [
                        'name' => $arreglo[33][0],
                        'contents' => $arreglo[33][1]
                    ],
                    [
                        'name' => $arreglo[34][0],
                        'contents' => $arreglo[34][1]
                    ],
                    [
                        'name' => $arreglo[35][0],
                        'contents' => $arreglo[35][1]
                    ],
                    [
                        'name' => $arreglo[36][0],
                        'contents' => $arreglo[36][1]
                    ],
                    [
                        'name' => $arreglo[37][0],
                        'contents' => $arreglo[37][1]
                    ],
                    [
                        'name' => $arreglo[38][0],
                        'contents' => $arreglo[38][1]
                    ]
                ]
            ];
        }
        if ($aux == 39) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ],
                    [
                        'name' => $arreglo[13][0],
                        'contents' => $arreglo[13][1]
                    ],
                    [
                        'name' => $arreglo[14][0],
                        'contents' => $arreglo[14][1]
                    ],
                    [
                        'name' => $arreglo[15][0],
                        'contents' => $arreglo[15][1]
                    ],
                    [
                        'name' => $arreglo[16][0],
                        'contents' => $arreglo[16][1]
                    ],
                    [
                        'name' => $arreglo[17][0],
                        'contents' => $arreglo[17][1]
                    ],
                    [
                        'name' => $arreglo[18][0],
                        'contents' => $arreglo[18][1]
                    ],
                    [
                        'name' => $arreglo[19][0],
                        'contents' => $arreglo[19][1]
                    ],
                    [
                        'name' => $arreglo[20][0],
                        'contents' => $arreglo[20][1]
                    ],
                    [
                        'name' => $arreglo[21][0],
                        'contents' => $arreglo[21][1]
                    ],
                    [
                        'name' => $arreglo[22][0],
                        'contents' => $arreglo[22][1]
                    ],
                    [
                        'name' => $arreglo[23][0],
                        'contents' => $arreglo[23][1]
                    ],
                    [
                        'name' => $arreglo[24][0],
                        'contents' => $arreglo[24][1]
                    ],
                    [
                        'name' => $arreglo[25][0],
                        'contents' => $arreglo[25][1]
                    ],
                    [
                        'name' => $arreglo[26][0],
                        'contents' => $arreglo[26][1]
                    ],
                    [
                        'name' => $arreglo[27][0],
                        'contents' => $arreglo[27][1]
                    ],
                    [
                        'name' => $arreglo[28][0],
                        'contents' => $arreglo[28][1],
                    ],
                    [
                        'name' => $arreglo[29][0],
                        'contents' => $arreglo[29][1]
                    ],
                    [
                        'name' => $arreglo[30][0],
                        'contents' => $arreglo[30][1]
                    ],
                    [
                        'name' => $arreglo[31][0],
                        'contents' => $arreglo[31][1]
                    ],
                    [
                        'name' => $arreglo[32][0],
                        'contents' => $arreglo[32][1]
                    ],
                    [
                        'name' => $arreglo[33][0],
                        'contents' => $arreglo[33][1]
                    ],
                    [
                        'name' => $arreglo[34][0],
                        'contents' => $arreglo[34][1]
                    ],
                    [
                        'name' => $arreglo[35][0],
                        'contents' => $arreglo[35][1]
                    ],
                    [
                        'name' => $arreglo[36][0],
                        'contents' => $arreglo[36][1]
                    ],
                    [
                        'name' => $arreglo[37][0],
                        'contents' => $arreglo[37][1]
                    ],
                    [
                        'name' => $arreglo[38][0],
                        'contents' => $arreglo[38][1]
                    ],
                    [
                        'name' => $arreglo[39][0],
                        'contents' => $arreglo[39][1]
                    ]
                ]
            ];
        }
        if ($aux == 40) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ],
                    [
                        'name' => $arreglo[13][0],
                        'contents' => $arreglo[13][1]
                    ],
                    [
                        'name' => $arreglo[14][0],
                        'contents' => $arreglo[14][1]
                    ],
                    [
                        'name' => $arreglo[15][0],
                        'contents' => $arreglo[15][1]
                    ],
                    [
                        'name' => $arreglo[16][0],
                        'contents' => $arreglo[16][1]
                    ],
                    [
                        'name' => $arreglo[17][0],
                        'contents' => $arreglo[17][1]
                    ],
                    [
                        'name' => $arreglo[18][0],
                        'contents' => $arreglo[18][1]
                    ],
                    [
                        'name' => $arreglo[19][0],
                        'contents' => $arreglo[19][1]
                    ],
                    [
                        'name' => $arreglo[20][0],
                        'contents' => $arreglo[20][1]
                    ],
                    [
                        'name' => $arreglo[21][0],
                        'contents' => $arreglo[21][1]
                    ],
                    [
                        'name' => $arreglo[22][0],
                        'contents' => $arreglo[22][1]
                    ],
                    [
                        'name' => $arreglo[23][0],
                        'contents' => $arreglo[23][1]
                    ],
                    [
                        'name' => $arreglo[24][0],
                        'contents' => $arreglo[24][1]
                    ],
                    [
                        'name' => $arreglo[25][0],
                        'contents' => $arreglo[25][1]
                    ],
                    [
                        'name' => $arreglo[26][0],
                        'contents' => $arreglo[26][1]
                    ],
                    [
                        'name' => $arreglo[27][0],
                        'contents' => $arreglo[27][1]
                    ],
                    [
                        'name' => $arreglo[28][0],
                        'contents' => $arreglo[28][1],
                    ],
                    [
                        'name' => $arreglo[29][0],
                        'contents' => $arreglo[29][1]
                    ],
                    [
                        'name' => $arreglo[30][0],
                        'contents' => $arreglo[30][1]
                    ],
                    [
                        'name' => $arreglo[31][0],
                        'contents' => $arreglo[31][1]
                    ],
                    [
                        'name' => $arreglo[32][0],
                        'contents' => $arreglo[32][1]
                    ],
                    [
                        'name' => $arreglo[33][0],
                        'contents' => $arreglo[33][1]
                    ],
                    [
                        'name' => $arreglo[34][0],
                        'contents' => $arreglo[34][1]
                    ],
                    [
                        'name' => $arreglo[35][0],
                        'contents' => $arreglo[35][1]
                    ],
                    [
                        'name' => $arreglo[36][0],
                        'contents' => $arreglo[36][1]
                    ],
                    [
                        'name' => $arreglo[37][0],
                        'contents' => $arreglo[37][1]
                    ],
                    [
                        'name' => $arreglo[38][0],
                        'contents' => $arreglo[38][1]
                    ],
                    [
                        'name' => $arreglo[39][0],
                        'contents' => $arreglo[39][1]
                    ],
                    [
                        'name' => $arreglo[40][0],
                        'contents' => $arreglo[40][1]
                    ]
                ]
            ];
        }
        if ($aux == 41) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ],
                    [
                        'name' => $arreglo[13][0],
                        'contents' => $arreglo[13][1]
                    ],
                    [
                        'name' => $arreglo[14][0],
                        'contents' => $arreglo[14][1]
                    ],
                    [
                        'name' => $arreglo[15][0],
                        'contents' => $arreglo[15][1]
                    ],
                    [
                        'name' => $arreglo[16][0],
                        'contents' => $arreglo[16][1]
                    ],
                    [
                        'name' => $arreglo[17][0],
                        'contents' => $arreglo[17][1]
                    ],
                    [
                        'name' => $arreglo[18][0],
                        'contents' => $arreglo[18][1]
                    ],
                    [
                        'name' => $arreglo[19][0],
                        'contents' => $arreglo[19][1]
                    ],
                    [
                        'name' => $arreglo[20][0],
                        'contents' => $arreglo[20][1]
                    ],
                    [
                        'name' => $arreglo[21][0],
                        'contents' => $arreglo[21][1]
                    ],
                    [
                        'name' => $arreglo[22][0],
                        'contents' => $arreglo[22][1]
                    ],
                    [
                        'name' => $arreglo[23][0],
                        'contents' => $arreglo[23][1]
                    ],
                    [
                        'name' => $arreglo[24][0],
                        'contents' => $arreglo[24][1]
                    ],
                    [
                        'name' => $arreglo[25][0],
                        'contents' => $arreglo[25][1]
                    ],
                    [
                        'name' => $arreglo[26][0],
                        'contents' => $arreglo[26][1]
                    ],
                    [
                        'name' => $arreglo[27][0],
                        'contents' => $arreglo[27][1]
                    ],
                    [
                        'name' => $arreglo[28][0],
                        'contents' => $arreglo[28][1],
                    ],
                    [
                        'name' => $arreglo[29][0],
                        'contents' => $arreglo[29][1]
                    ],
                    [
                        'name' => $arreglo[30][0],
                        'contents' => $arreglo[30][1]
                    ],
                    [
                        'name' => $arreglo[31][0],
                        'contents' => $arreglo[31][1]
                    ],
                    [
                        'name' => $arreglo[32][0],
                        'contents' => $arreglo[32][1]
                    ],
                    [
                        'name' => $arreglo[33][0],
                        'contents' => $arreglo[33][1]
                    ],
                    [
                        'name' => $arreglo[34][0],
                        'contents' => $arreglo[34][1]
                    ],
                    [
                        'name' => $arreglo[35][0],
                        'contents' => $arreglo[35][1]
                    ],
                    [
                        'name' => $arreglo[36][0],
                        'contents' => $arreglo[36][1]
                    ],
                    [
                        'name' => $arreglo[37][0],
                        'contents' => $arreglo[37][1]
                    ],
                    [
                        'name' => $arreglo[38][0],
                        'contents' => $arreglo[38][1]
                    ],
                    [
                        'name' => $arreglo[39][0],
                        'contents' => $arreglo[39][1]
                    ],
                    [
                        'name' => $arreglo[40][0],
                        'contents' => $arreglo[40][1]
                    ],
                    [
                        'name' => $arreglo[41][0],
                        'contents' => $arreglo[41][1]
                    ]
                ]
            ];
        }
        if ($aux == 42) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ],
                    [
                        'name' => $arreglo[13][0],
                        'contents' => $arreglo[13][1]
                    ],
                    [
                        'name' => $arreglo[14][0],
                        'contents' => $arreglo[14][1]
                    ],
                    [
                        'name' => $arreglo[15][0],
                        'contents' => $arreglo[15][1]
                    ],
                    [
                        'name' => $arreglo[16][0],
                        'contents' => $arreglo[16][1]
                    ],
                    [
                        'name' => $arreglo[17][0],
                        'contents' => $arreglo[17][1]
                    ],
                    [
                        'name' => $arreglo[18][0],
                        'contents' => $arreglo[18][1]
                    ],
                    [
                        'name' => $arreglo[19][0],
                        'contents' => $arreglo[19][1]
                    ],
                    [
                        'name' => $arreglo[20][0],
                        'contents' => $arreglo[20][1]
                    ],
                    [
                        'name' => $arreglo[21][0],
                        'contents' => $arreglo[21][1]
                    ],
                    [
                        'name' => $arreglo[22][0],
                        'contents' => $arreglo[22][1]
                    ],
                    [
                        'name' => $arreglo[23][0],
                        'contents' => $arreglo[23][1]
                    ],
                    [
                        'name' => $arreglo[24][0],
                        'contents' => $arreglo[24][1]
                    ],
                    [
                        'name' => $arreglo[25][0],
                        'contents' => $arreglo[25][1]
                    ],
                    [
                        'name' => $arreglo[26][0],
                        'contents' => $arreglo[26][1]
                    ],
                    [
                        'name' => $arreglo[27][0],
                        'contents' => $arreglo[27][1]
                    ],
                    [
                        'name' => $arreglo[28][0],
                        'contents' => $arreglo[28][1],
                    ],
                    [
                        'name' => $arreglo[29][0],
                        'contents' => $arreglo[29][1]
                    ],
                    [
                        'name' => $arreglo[30][0],
                        'contents' => $arreglo[30][1]
                    ],
                    [
                        'name' => $arreglo[31][0],
                        'contents' => $arreglo[31][1]
                    ],
                    [
                        'name' => $arreglo[32][0],
                        'contents' => $arreglo[32][1]
                    ],
                    [
                        'name' => $arreglo[33][0],
                        'contents' => $arreglo[33][1]
                    ],
                    [
                        'name' => $arreglo[34][0],
                        'contents' => $arreglo[34][1]
                    ],
                    [
                        'name' => $arreglo[35][0],
                        'contents' => $arreglo[35][1]
                    ],
                    [
                        'name' => $arreglo[36][0],
                        'contents' => $arreglo[36][1]
                    ],
                    [
                        'name' => $arreglo[37][0],
                        'contents' => $arreglo[37][1]
                    ],
                    [
                        'name' => $arreglo[38][0],
                        'contents' => $arreglo[38][1]
                    ],
                    [
                        'name' => $arreglo[39][0],
                        'contents' => $arreglo[39][1]
                    ],
                    [
                        'name' => $arreglo[40][0],
                        'contents' => $arreglo[40][1]
                    ],
                    [
                        'name' => $arreglo[41][0],
                        'contents' => $arreglo[41][1]
                    ],
                    [
                        'name' => $arreglo[42][0],
                        'contents' => $arreglo[42][1]
                    ]
                ]
            ];
        }
        if ($aux == 43) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ],
                    [
                        'name' => $arreglo[13][0],
                        'contents' => $arreglo[13][1]
                    ],
                    [
                        'name' => $arreglo[14][0],
                        'contents' => $arreglo[14][1]
                    ],
                    [
                        'name' => $arreglo[15][0],
                        'contents' => $arreglo[15][1]
                    ],
                    [
                        'name' => $arreglo[16][0],
                        'contents' => $arreglo[16][1]
                    ],
                    [
                        'name' => $arreglo[17][0],
                        'contents' => $arreglo[17][1]
                    ],
                    [
                        'name' => $arreglo[18][0],
                        'contents' => $arreglo[18][1]
                    ],
                    [
                        'name' => $arreglo[19][0],
                        'contents' => $arreglo[19][1]
                    ],
                    [
                        'name' => $arreglo[20][0],
                        'contents' => $arreglo[20][1]
                    ],
                    [
                        'name' => $arreglo[21][0],
                        'contents' => $arreglo[21][1]
                    ],
                    [
                        'name' => $arreglo[22][0],
                        'contents' => $arreglo[22][1]
                    ],
                    [
                        'name' => $arreglo[23][0],
                        'contents' => $arreglo[23][1]
                    ],
                    [
                        'name' => $arreglo[24][0],
                        'contents' => $arreglo[24][1]
                    ],
                    [
                        'name' => $arreglo[25][0],
                        'contents' => $arreglo[25][1]
                    ],
                    [
                        'name' => $arreglo[26][0],
                        'contents' => $arreglo[26][1]
                    ],
                    [
                        'name' => $arreglo[27][0],
                        'contents' => $arreglo[27][1]
                    ],
                    [
                        'name' => $arreglo[28][0],
                        'contents' => $arreglo[28][1],
                    ],
                    [
                        'name' => $arreglo[29][0],
                        'contents' => $arreglo[29][1]
                    ],
                    [
                        'name' => $arreglo[30][0],
                        'contents' => $arreglo[30][1]
                    ],
                    [
                        'name' => $arreglo[31][0],
                        'contents' => $arreglo[31][1]
                    ],
                    [
                        'name' => $arreglo[32][0],
                        'contents' => $arreglo[32][1]
                    ],
                    [
                        'name' => $arreglo[33][0],
                        'contents' => $arreglo[33][1]
                    ],
                    [
                        'name' => $arreglo[34][0],
                        'contents' => $arreglo[34][1]
                    ],
                    [
                        'name' => $arreglo[35][0],
                        'contents' => $arreglo[35][1]
                    ],
                    [
                        'name' => $arreglo[36][0],
                        'contents' => $arreglo[36][1]
                    ],
                    [
                        'name' => $arreglo[37][0],
                        'contents' => $arreglo[37][1]
                    ],
                    [
                        'name' => $arreglo[38][0],
                        'contents' => $arreglo[38][1]
                    ],
                    [
                        'name' => $arreglo[39][0],
                        'contents' => $arreglo[39][1]
                    ],
                    [
                        'name' => $arreglo[40][0],
                        'contents' => $arreglo[40][1]
                    ],
                    [
                        'name' => $arreglo[41][0],
                        'contents' => $arreglo[41][1]
                    ],
                    [
                        'name' => $arreglo[42][0],
                        'contents' => $arreglo[42][1]
                    ],
                    [
                        'name' => $arreglo[43][0],
                        'contents' => $arreglo[43][1]
                    ]
                ]
            ];
        }
        if ($aux == 44) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ],
                    [
                        'name' => $arreglo[13][0],
                        'contents' => $arreglo[13][1]
                    ],
                    [
                        'name' => $arreglo[14][0],
                        'contents' => $arreglo[14][1]
                    ],
                    [
                        'name' => $arreglo[15][0],
                        'contents' => $arreglo[15][1]
                    ],
                    [
                        'name' => $arreglo[16][0],
                        'contents' => $arreglo[16][1]
                    ],
                    [
                        'name' => $arreglo[17][0],
                        'contents' => $arreglo[17][1]
                    ],
                    [
                        'name' => $arreglo[18][0],
                        'contents' => $arreglo[18][1]
                    ],
                    [
                        'name' => $arreglo[19][0],
                        'contents' => $arreglo[19][1]
                    ],
                    [
                        'name' => $arreglo[20][0],
                        'contents' => $arreglo[20][1]
                    ],
                    [
                        'name' => $arreglo[21][0],
                        'contents' => $arreglo[21][1]
                    ],
                    [
                        'name' => $arreglo[22][0],
                        'contents' => $arreglo[22][1]
                    ],
                    [
                        'name' => $arreglo[23][0],
                        'contents' => $arreglo[23][1]
                    ],
                    [
                        'name' => $arreglo[24][0],
                        'contents' => $arreglo[24][1]
                    ],
                    [
                        'name' => $arreglo[25][0],
                        'contents' => $arreglo[25][1]
                    ],
                    [
                        'name' => $arreglo[26][0],
                        'contents' => $arreglo[26][1]
                    ],
                    [
                        'name' => $arreglo[27][0],
                        'contents' => $arreglo[27][1]
                    ],
                    [
                        'name' => $arreglo[28][0],
                        'contents' => $arreglo[28][1],
                    ],
                    [
                        'name' => $arreglo[29][0],
                        'contents' => $arreglo[29][1]
                    ],
                    [
                        'name' => $arreglo[30][0],
                        'contents' => $arreglo[30][1]
                    ],
                    [
                        'name' => $arreglo[31][0],
                        'contents' => $arreglo[31][1]
                    ],
                    [
                        'name' => $arreglo[32][0],
                        'contents' => $arreglo[32][1]
                    ],
                    [
                        'name' => $arreglo[33][0],
                        'contents' => $arreglo[33][1]
                    ],
                    [
                        'name' => $arreglo[34][0],
                        'contents' => $arreglo[34][1]
                    ],
                    [
                        'name' => $arreglo[35][0],
                        'contents' => $arreglo[35][1]
                    ],
                    [
                        'name' => $arreglo[36][0],
                        'contents' => $arreglo[36][1]
                    ],
                    [
                        'name' => $arreglo[37][0],
                        'contents' => $arreglo[37][1]
                    ],
                    [
                        'name' => $arreglo[38][0],
                        'contents' => $arreglo[38][1]
                    ],
                    [
                        'name' => $arreglo[39][0],
                        'contents' => $arreglo[39][1]
                    ],
                    [
                        'name' => $arreglo[40][0],
                        'contents' => $arreglo[40][1]
                    ],
                    [
                        'name' => $arreglo[41][0],
                        'contents' => $arreglo[41][1]
                    ],
                    [
                        'name' => $arreglo[42][0],
                        'contents' => $arreglo[42][1]
                    ],
                    [
                        'name' => $arreglo[43][0],
                        'contents' => $arreglo[43][1]
                    ],
                    [
                        'name' => $arreglo[44][0],
                        'contents' => $arreglo[44][1]
                    ]
                ]
            ];
        }
        if ($aux == 45) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ],
                    [
                        'name' => $arreglo[13][0],
                        'contents' => $arreglo[13][1]
                    ],
                    [
                        'name' => $arreglo[14][0],
                        'contents' => $arreglo[14][1]
                    ],
                    [
                        'name' => $arreglo[15][0],
                        'contents' => $arreglo[15][1]
                    ],
                    [
                        'name' => $arreglo[16][0],
                        'contents' => $arreglo[16][1]
                    ],
                    [
                        'name' => $arreglo[17][0],
                        'contents' => $arreglo[17][1]
                    ],
                    [
                        'name' => $arreglo[18][0],
                        'contents' => $arreglo[18][1]
                    ],
                    [
                        'name' => $arreglo[19][0],
                        'contents' => $arreglo[19][1]
                    ],
                    [
                        'name' => $arreglo[20][0],
                        'contents' => $arreglo[20][1]
                    ],
                    [
                        'name' => $arreglo[21][0],
                        'contents' => $arreglo[21][1]
                    ],
                    [
                        'name' => $arreglo[22][0],
                        'contents' => $arreglo[22][1]
                    ],
                    [
                        'name' => $arreglo[23][0],
                        'contents' => $arreglo[23][1]
                    ],
                    [
                        'name' => $arreglo[24][0],
                        'contents' => $arreglo[24][1]
                    ],
                    [
                        'name' => $arreglo[25][0],
                        'contents' => $arreglo[25][1]
                    ],
                    [
                        'name' => $arreglo[26][0],
                        'contents' => $arreglo[26][1]
                    ],
                    [
                        'name' => $arreglo[27][0],
                        'contents' => $arreglo[27][1]
                    ],
                    [
                        'name' => $arreglo[28][0],
                        'contents' => $arreglo[28][1],
                    ],
                    [
                        'name' => $arreglo[29][0],
                        'contents' => $arreglo[29][1]
                    ],
                    [
                        'name' => $arreglo[30][0],
                        'contents' => $arreglo[30][1]
                    ],
                    [
                        'name' => $arreglo[31][0],
                        'contents' => $arreglo[31][1]
                    ],
                    [
                        'name' => $arreglo[32][0],
                        'contents' => $arreglo[32][1]
                    ],
                    [
                        'name' => $arreglo[33][0],
                        'contents' => $arreglo[33][1]
                    ],
                    [
                        'name' => $arreglo[34][0],
                        'contents' => $arreglo[34][1]
                    ],
                    [
                        'name' => $arreglo[35][0],
                        'contents' => $arreglo[35][1]
                    ],
                    [
                        'name' => $arreglo[36][0],
                        'contents' => $arreglo[36][1]
                    ],
                    [
                        'name' => $arreglo[37][0],
                        'contents' => $arreglo[37][1]
                    ],
                    [
                        'name' => $arreglo[38][0],
                        'contents' => $arreglo[38][1]
                    ],
                    [
                        'name' => $arreglo[39][0],
                        'contents' => $arreglo[39][1]
                    ],
                    [
                        'name' => $arreglo[40][0],
                        'contents' => $arreglo[40][1]
                    ],
                    [
                        'name' => $arreglo[41][0],
                        'contents' => $arreglo[41][1]
                    ],
                    [
                        'name' => $arreglo[42][0],
                        'contents' => $arreglo[42][1]
                    ],
                    [
                        'name' => $arreglo[43][0],
                        'contents' => $arreglo[43][1]
                    ],
                    [
                        'name' => $arreglo[44][0],
                        'contents' => $arreglo[44][1]
                    ],
                    [
                        'name' => $arreglo[45][0],
                        'contents' => $arreglo[45][1]
                    ]
                ]
            ];
        }
        if ($aux == 46) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ],
                    [
                        'name' => $arreglo[13][0],
                        'contents' => $arreglo[13][1]
                    ],
                    [
                        'name' => $arreglo[14][0],
                        'contents' => $arreglo[14][1]
                    ],
                    [
                        'name' => $arreglo[15][0],
                        'contents' => $arreglo[15][1]
                    ],
                    [
                        'name' => $arreglo[16][0],
                        'contents' => $arreglo[16][1]
                    ],
                    [
                        'name' => $arreglo[17][0],
                        'contents' => $arreglo[17][1]
                    ],
                    [
                        'name' => $arreglo[18][0],
                        'contents' => $arreglo[18][1]
                    ],
                    [
                        'name' => $arreglo[19][0],
                        'contents' => $arreglo[19][1]
                    ],
                    [
                        'name' => $arreglo[20][0],
                        'contents' => $arreglo[20][1]
                    ],
                    [
                        'name' => $arreglo[21][0],
                        'contents' => $arreglo[21][1]
                    ],
                    [
                        'name' => $arreglo[22][0],
                        'contents' => $arreglo[22][1]
                    ],
                    [
                        'name' => $arreglo[23][0],
                        'contents' => $arreglo[23][1]
                    ],
                    [
                        'name' => $arreglo[24][0],
                        'contents' => $arreglo[24][1]
                    ],
                    [
                        'name' => $arreglo[25][0],
                        'contents' => $arreglo[25][1]
                    ],
                    [
                        'name' => $arreglo[26][0],
                        'contents' => $arreglo[26][1]
                    ],
                    [
                        'name' => $arreglo[27][0],
                        'contents' => $arreglo[27][1]
                    ],
                    [
                        'name' => $arreglo[28][0],
                        'contents' => $arreglo[28][1],
                    ],
                    [
                        'name' => $arreglo[29][0],
                        'contents' => $arreglo[29][1]
                    ],
                    [
                        'name' => $arreglo[30][0],
                        'contents' => $arreglo[30][1]
                    ],
                    [
                        'name' => $arreglo[31][0],
                        'contents' => $arreglo[31][1]
                    ],
                    [
                        'name' => $arreglo[32][0],
                        'contents' => $arreglo[32][1]
                    ],
                    [
                        'name' => $arreglo[33][0],
                        'contents' => $arreglo[33][1]
                    ],
                    [
                        'name' => $arreglo[34][0],
                        'contents' => $arreglo[34][1]
                    ],
                    [
                        'name' => $arreglo[35][0],
                        'contents' => $arreglo[35][1]
                    ],
                    [
                        'name' => $arreglo[36][0],
                        'contents' => $arreglo[36][1]
                    ],
                    [
                        'name' => $arreglo[37][0],
                        'contents' => $arreglo[37][1]
                    ],
                    [
                        'name' => $arreglo[38][0],
                        'contents' => $arreglo[38][1]
                    ],
                    [
                        'name' => $arreglo[39][0],
                        'contents' => $arreglo[39][1]
                    ],
                    [
                        'name' => $arreglo[40][0],
                        'contents' => $arreglo[40][1]
                    ],
                    [
                        'name' => $arreglo[41][0],
                        'contents' => $arreglo[41][1]
                    ],
                    [
                        'name' => $arreglo[42][0],
                        'contents' => $arreglo[42][1]
                    ],
                    [
                        'name' => $arreglo[43][0],
                        'contents' => $arreglo[43][1]
                    ],
                    [
                        'name' => $arreglo[44][0],
                        'contents' => $arreglo[44][1]
                    ],
                    [
                        'name' => $arreglo[45][0],
                        'contents' => $arreglo[45][1]
                    ],
                    [
                        'name' => $arreglo[46][0],
                        'contents' => $arreglo[46][1]
                    ]
                ]
            ];
        }
        if ($aux == 47) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ],
                    [
                        'name' => $arreglo[13][0],
                        'contents' => $arreglo[13][1]
                    ],
                    [
                        'name' => $arreglo[14][0],
                        'contents' => $arreglo[14][1]
                    ],
                    [
                        'name' => $arreglo[15][0],
                        'contents' => $arreglo[15][1]
                    ],
                    [
                        'name' => $arreglo[16][0],
                        'contents' => $arreglo[16][1]
                    ],
                    [
                        'name' => $arreglo[17][0],
                        'contents' => $arreglo[17][1]
                    ],
                    [
                        'name' => $arreglo[18][0],
                        'contents' => $arreglo[18][1]
                    ],
                    [
                        'name' => $arreglo[19][0],
                        'contents' => $arreglo[19][1]
                    ],
                    [
                        'name' => $arreglo[20][0],
                        'contents' => $arreglo[20][1]
                    ],
                    [
                        'name' => $arreglo[21][0],
                        'contents' => $arreglo[21][1]
                    ],
                    [
                        'name' => $arreglo[22][0],
                        'contents' => $arreglo[22][1]
                    ],
                    [
                        'name' => $arreglo[23][0],
                        'contents' => $arreglo[23][1]
                    ],
                    [
                        'name' => $arreglo[24][0],
                        'contents' => $arreglo[24][1]
                    ],
                    [
                        'name' => $arreglo[25][0],
                        'contents' => $arreglo[25][1]
                    ],
                    [
                        'name' => $arreglo[26][0],
                        'contents' => $arreglo[26][1]
                    ],
                    [
                        'name' => $arreglo[27][0],
                        'contents' => $arreglo[27][1]
                    ],
                    [
                        'name' => $arreglo[28][0],
                        'contents' => $arreglo[28][1],
                    ],
                    [
                        'name' => $arreglo[29][0],
                        'contents' => $arreglo[29][1]
                    ],
                    [
                        'name' => $arreglo[30][0],
                        'contents' => $arreglo[30][1]
                    ],
                    [
                        'name' => $arreglo[31][0],
                        'contents' => $arreglo[31][1]
                    ],
                    [
                        'name' => $arreglo[32][0],
                        'contents' => $arreglo[32][1]
                    ],
                    [
                        'name' => $arreglo[33][0],
                        'contents' => $arreglo[33][1]
                    ],
                    [
                        'name' => $arreglo[34][0],
                        'contents' => $arreglo[34][1]
                    ],
                    [
                        'name' => $arreglo[35][0],
                        'contents' => $arreglo[35][1]
                    ],
                    [
                        'name' => $arreglo[36][0],
                        'contents' => $arreglo[36][1]
                    ],
                    [
                        'name' => $arreglo[37][0],
                        'contents' => $arreglo[37][1]
                    ],
                    [
                        'name' => $arreglo[38][0],
                        'contents' => $arreglo[38][1]
                    ],
                    [
                        'name' => $arreglo[39][0],
                        'contents' => $arreglo[39][1]
                    ],
                    [
                        'name' => $arreglo[40][0],
                        'contents' => $arreglo[40][1]
                    ],
                    [
                        'name' => $arreglo[41][0],
                        'contents' => $arreglo[41][1]
                    ],
                    [
                        'name' => $arreglo[42][0],
                        'contents' => $arreglo[42][1]
                    ],
                    [
                        'name' => $arreglo[43][0],
                        'contents' => $arreglo[43][1]
                    ],
                    [
                        'name' => $arreglo[44][0],
                        'contents' => $arreglo[44][1]
                    ],
                    [
                        'name' => $arreglo[45][0],
                        'contents' => $arreglo[45][1]
                    ],
                    [
                        'name' => $arreglo[46][0],
                        'contents' => $arreglo[46][1]
                    ],
                    [
                        'name' => $arreglo[47][0],
                        'contents' => $arreglo[47][1]
                    ]
                ]
            ];
        }
        if ($aux == 48) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ],
                    [
                        'name' => $arreglo[13][0],
                        'contents' => $arreglo[13][1]
                    ],
                    [
                        'name' => $arreglo[14][0],
                        'contents' => $arreglo[14][1]
                    ],
                    [
                        'name' => $arreglo[15][0],
                        'contents' => $arreglo[15][1]
                    ],
                    [
                        'name' => $arreglo[16][0],
                        'contents' => $arreglo[16][1]
                    ],
                    [
                        'name' => $arreglo[17][0],
                        'contents' => $arreglo[17][1]
                    ],
                    [
                        'name' => $arreglo[18][0],
                        'contents' => $arreglo[18][1]
                    ],
                    [
                        'name' => $arreglo[19][0],
                        'contents' => $arreglo[19][1]
                    ],
                    [
                        'name' => $arreglo[20][0],
                        'contents' => $arreglo[20][1]
                    ],
                    [
                        'name' => $arreglo[21][0],
                        'contents' => $arreglo[21][1]
                    ],
                    [
                        'name' => $arreglo[22][0],
                        'contents' => $arreglo[22][1]
                    ],
                    [
                        'name' => $arreglo[23][0],
                        'contents' => $arreglo[23][1]
                    ],
                    [
                        'name' => $arreglo[24][0],
                        'contents' => $arreglo[24][1]
                    ],
                    [
                        'name' => $arreglo[25][0],
                        'contents' => $arreglo[25][1]
                    ],
                    [
                        'name' => $arreglo[26][0],
                        'contents' => $arreglo[26][1]
                    ],
                    [
                        'name' => $arreglo[27][0],
                        'contents' => $arreglo[27][1]
                    ],
                    [
                        'name' => $arreglo[28][0],
                        'contents' => $arreglo[28][1],
                    ],
                    [
                        'name' => $arreglo[29][0],
                        'contents' => $arreglo[29][1]
                    ],
                    [
                        'name' => $arreglo[30][0],
                        'contents' => $arreglo[30][1]
                    ],
                    [
                        'name' => $arreglo[31][0],
                        'contents' => $arreglo[31][1]
                    ],
                    [
                        'name' => $arreglo[32][0],
                        'contents' => $arreglo[32][1]
                    ],
                    [
                        'name' => $arreglo[33][0],
                        'contents' => $arreglo[33][1]
                    ],
                    [
                        'name' => $arreglo[34][0],
                        'contents' => $arreglo[34][1]
                    ],
                    [
                        'name' => $arreglo[35][0],
                        'contents' => $arreglo[35][1]
                    ],
                    [
                        'name' => $arreglo[36][0],
                        'contents' => $arreglo[36][1]
                    ],
                    [
                        'name' => $arreglo[37][0],
                        'contents' => $arreglo[37][1]
                    ],
                    [
                        'name' => $arreglo[38][0],
                        'contents' => $arreglo[38][1]
                    ],
                    [
                        'name' => $arreglo[39][0],
                        'contents' => $arreglo[39][1]
                    ],
                    [
                        'name' => $arreglo[40][0],
                        'contents' => $arreglo[40][1]
                    ],
                    [
                        'name' => $arreglo[41][0],
                        'contents' => $arreglo[41][1]
                    ],
                    [
                        'name' => $arreglo[42][0],
                        'contents' => $arreglo[42][1]
                    ],
                    [
                        'name' => $arreglo[43][0],
                        'contents' => $arreglo[43][1]
                    ],
                    [
                        'name' => $arreglo[44][0],
                        'contents' => $arreglo[44][1]
                    ],
                    [
                        'name' => $arreglo[45][0],
                        'contents' => $arreglo[45][1]
                    ],
                    [
                        'name' => $arreglo[46][0],
                        'contents' => $arreglo[46][1]
                    ],
                    [
                        'name' => $arreglo[47][0],
                        'contents' => $arreglo[47][1]
                    ],
                    [
                        'name' => $arreglo[48][0],
                        'contents' => $arreglo[48][1]
                    ]
                ]
            ];
        }
        if ($aux == 49) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ],
                    [
                        'name' => $arreglo[13][0],
                        'contents' => $arreglo[13][1]
                    ],
                    [
                        'name' => $arreglo[14][0],
                        'contents' => $arreglo[14][1]
                    ],
                    [
                        'name' => $arreglo[15][0],
                        'contents' => $arreglo[15][1]
                    ],
                    [
                        'name' => $arreglo[16][0],
                        'contents' => $arreglo[16][1]
                    ],
                    [
                        'name' => $arreglo[17][0],
                        'contents' => $arreglo[17][1]
                    ],
                    [
                        'name' => $arreglo[18][0],
                        'contents' => $arreglo[18][1]
                    ],
                    [
                        'name' => $arreglo[19][0],
                        'contents' => $arreglo[19][1]
                    ],
                    [
                        'name' => $arreglo[20][0],
                        'contents' => $arreglo[20][1]
                    ],
                    [
                        'name' => $arreglo[21][0],
                        'contents' => $arreglo[21][1]
                    ],
                    [
                        'name' => $arreglo[22][0],
                        'contents' => $arreglo[22][1]
                    ],
                    [
                        'name' => $arreglo[23][0],
                        'contents' => $arreglo[23][1]
                    ],
                    [
                        'name' => $arreglo[24][0],
                        'contents' => $arreglo[24][1]
                    ],
                    [
                        'name' => $arreglo[25][0],
                        'contents' => $arreglo[25][1]
                    ],
                    [
                        'name' => $arreglo[26][0],
                        'contents' => $arreglo[26][1]
                    ],
                    [
                        'name' => $arreglo[27][0],
                        'contents' => $arreglo[27][1]
                    ],
                    [
                        'name' => $arreglo[28][0],
                        'contents' => $arreglo[28][1],
                    ],
                    [
                        'name' => $arreglo[29][0],
                        'contents' => $arreglo[29][1]
                    ],
                    [
                        'name' => $arreglo[30][0],
                        'contents' => $arreglo[30][1]
                    ],
                    [
                        'name' => $arreglo[31][0],
                        'contents' => $arreglo[31][1]
                    ],
                    [
                        'name' => $arreglo[32][0],
                        'contents' => $arreglo[32][1]
                    ],
                    [
                        'name' => $arreglo[33][0],
                        'contents' => $arreglo[33][1]
                    ],
                    [
                        'name' => $arreglo[34][0],
                        'contents' => $arreglo[34][1]
                    ],
                    [
                        'name' => $arreglo[35][0],
                        'contents' => $arreglo[35][1]
                    ],
                    [
                        'name' => $arreglo[36][0],
                        'contents' => $arreglo[36][1]
                    ],
                    [
                        'name' => $arreglo[37][0],
                        'contents' => $arreglo[37][1]
                    ],
                    [
                        'name' => $arreglo[38][0],
                        'contents' => $arreglo[38][1]
                    ],
                    [
                        'name' => $arreglo[39][0],
                        'contents' => $arreglo[39][1]
                    ],
                    [
                        'name' => $arreglo[40][0],
                        'contents' => $arreglo[40][1]
                    ],
                    [
                        'name' => $arreglo[41][0],
                        'contents' => $arreglo[41][1]
                    ],
                    [
                        'name' => $arreglo[42][0],
                        'contents' => $arreglo[42][1]
                    ],
                    [
                        'name' => $arreglo[43][0],
                        'contents' => $arreglo[43][1]
                    ],
                    [
                        'name' => $arreglo[44][0],
                        'contents' => $arreglo[44][1]
                    ],
                    [
                        'name' => $arreglo[45][0],
                        'contents' => $arreglo[45][1]
                    ],
                    [
                        'name' => $arreglo[46][0],
                        'contents' => $arreglo[46][1]
                    ],
                    [
                        'name' => $arreglo[47][0],
                        'contents' => $arreglo[47][1]
                    ],
                    [
                        'name' => $arreglo[48][0],
                        'contents' => $arreglo[48][1]
                    ],
                    [
                        'name' => $arreglo[49][0],
                        'contents' => $arreglo[49][1]
                    ]
                ]
            ];
        }
        if ($aux == 50) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ],
                    [
                        'name' => $arreglo[13][0],
                        'contents' => $arreglo[13][1]
                    ],
                    [
                        'name' => $arreglo[14][0],
                        'contents' => $arreglo[14][1]
                    ],
                    [
                        'name' => $arreglo[15][0],
                        'contents' => $arreglo[15][1]
                    ],
                    [
                        'name' => $arreglo[16][0],
                        'contents' => $arreglo[16][1]
                    ],
                    [
                        'name' => $arreglo[17][0],
                        'contents' => $arreglo[17][1]
                    ],
                    [
                        'name' => $arreglo[18][0],
                        'contents' => $arreglo[18][1]
                    ],
                    [
                        'name' => $arreglo[19][0],
                        'contents' => $arreglo[19][1]
                    ],
                    [
                        'name' => $arreglo[20][0],
                        'contents' => $arreglo[20][1]
                    ],
                    [
                        'name' => $arreglo[21][0],
                        'contents' => $arreglo[21][1]
                    ],
                    [
                        'name' => $arreglo[22][0],
                        'contents' => $arreglo[22][1]
                    ],
                    [
                        'name' => $arreglo[23][0],
                        'contents' => $arreglo[23][1]
                    ],
                    [
                        'name' => $arreglo[24][0],
                        'contents' => $arreglo[24][1]
                    ],
                    [
                        'name' => $arreglo[25][0],
                        'contents' => $arreglo[25][1]
                    ],
                    [
                        'name' => $arreglo[26][0],
                        'contents' => $arreglo[26][1]
                    ],
                    [
                        'name' => $arreglo[27][0],
                        'contents' => $arreglo[27][1]
                    ],
                    [
                        'name' => $arreglo[28][0],
                        'contents' => $arreglo[28][1],
                    ],
                    [
                        'name' => $arreglo[29][0],
                        'contents' => $arreglo[29][1]
                    ],
                    [
                        'name' => $arreglo[30][0],
                        'contents' => $arreglo[30][1]
                    ],
                    [
                        'name' => $arreglo[31][0],
                        'contents' => $arreglo[31][1]
                    ],
                    [
                        'name' => $arreglo[32][0],
                        'contents' => $arreglo[32][1]
                    ],
                    [
                        'name' => $arreglo[33][0],
                        'contents' => $arreglo[33][1]
                    ],
                    [
                        'name' => $arreglo[34][0],
                        'contents' => $arreglo[34][1]
                    ],
                    [
                        'name' => $arreglo[35][0],
                        'contents' => $arreglo[35][1]
                    ],
                    [
                        'name' => $arreglo[36][0],
                        'contents' => $arreglo[36][1]
                    ],
                    [
                        'name' => $arreglo[37][0],
                        'contents' => $arreglo[37][1]
                    ],
                    [
                        'name' => $arreglo[38][0],
                        'contents' => $arreglo[38][1]
                    ],
                    [
                        'name' => $arreglo[39][0],
                        'contents' => $arreglo[39][1]
                    ],
                    [
                        'name' => $arreglo[40][0],
                        'contents' => $arreglo[40][1]
                    ],
                    [
                        'name' => $arreglo[41][0],
                        'contents' => $arreglo[41][1]
                    ],
                    [
                        'name' => $arreglo[42][0],
                        'contents' => $arreglo[42][1]
                    ],
                    [
                        'name' => $arreglo[43][0],
                        'contents' => $arreglo[43][1]
                    ],
                    [
                        'name' => $arreglo[44][0],
                        'contents' => $arreglo[44][1]
                    ],
                    [
                        'name' => $arreglo[45][0],
                        'contents' => $arreglo[45][1]
                    ],
                    [
                        'name' => $arreglo[46][0],
                        'contents' => $arreglo[46][1]
                    ],
                    [
                        'name' => $arreglo[47][0],
                        'contents' => $arreglo[47][1]
                    ],
                    [
                        'name' => $arreglo[48][0],
                        'contents' => $arreglo[48][1]
                    ],
                    [
                        'name' => $arreglo[49][0],
                        'contents' => $arreglo[49][1]
                    ],
                    [
                        'name' => $arreglo[50][0],
                        'contents' => $arreglo[50][1]
                    ]
                ]
            ];
        }
        if ($aux == 51) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ],
                    [
                        'name' => $arreglo[13][0],
                        'contents' => $arreglo[13][1]
                    ],
                    [
                        'name' => $arreglo[14][0],
                        'contents' => $arreglo[14][1]
                    ],
                    [
                        'name' => $arreglo[15][0],
                        'contents' => $arreglo[15][1]
                    ],
                    [
                        'name' => $arreglo[16][0],
                        'contents' => $arreglo[16][1]
                    ],
                    [
                        'name' => $arreglo[17][0],
                        'contents' => $arreglo[17][1]
                    ],
                    [
                        'name' => $arreglo[18][0],
                        'contents' => $arreglo[18][1]
                    ],
                    [
                        'name' => $arreglo[19][0],
                        'contents' => $arreglo[19][1]
                    ],
                    [
                        'name' => $arreglo[20][0],
                        'contents' => $arreglo[20][1]
                    ],
                    [
                        'name' => $arreglo[21][0],
                        'contents' => $arreglo[21][1]
                    ],
                    [
                        'name' => $arreglo[22][0],
                        'contents' => $arreglo[22][1]
                    ],
                    [
                        'name' => $arreglo[23][0],
                        'contents' => $arreglo[23][1]
                    ],
                    [
                        'name' => $arreglo[24][0],
                        'contents' => $arreglo[24][1]
                    ],
                    [
                        'name' => $arreglo[25][0],
                        'contents' => $arreglo[25][1]
                    ],
                    [
                        'name' => $arreglo[26][0],
                        'contents' => $arreglo[26][1]
                    ],
                    [
                        'name' => $arreglo[27][0],
                        'contents' => $arreglo[27][1]
                    ],
                    [
                        'name' => $arreglo[28][0],
                        'contents' => $arreglo[28][1],
                    ],
                    [
                        'name' => $arreglo[29][0],
                        'contents' => $arreglo[29][1]
                    ],
                    [
                        'name' => $arreglo[30][0],
                        'contents' => $arreglo[30][1]
                    ],
                    [
                        'name' => $arreglo[31][0],
                        'contents' => $arreglo[31][1]
                    ],
                    [
                        'name' => $arreglo[32][0],
                        'contents' => $arreglo[32][1]
                    ],
                    [
                        'name' => $arreglo[33][0],
                        'contents' => $arreglo[33][1]
                    ],
                    [
                        'name' => $arreglo[34][0],
                        'contents' => $arreglo[34][1]
                    ],
                    [
                        'name' => $arreglo[35][0],
                        'contents' => $arreglo[35][1]
                    ],
                    [
                        'name' => $arreglo[36][0],
                        'contents' => $arreglo[36][1]
                    ],
                    [
                        'name' => $arreglo[37][0],
                        'contents' => $arreglo[37][1]
                    ],
                    [
                        'name' => $arreglo[38][0],
                        'contents' => $arreglo[38][1]
                    ],
                    [
                        'name' => $arreglo[39][0],
                        'contents' => $arreglo[39][1]
                    ],
                    [
                        'name' => $arreglo[40][0],
                        'contents' => $arreglo[40][1]
                    ],
                    [
                        'name' => $arreglo[41][0],
                        'contents' => $arreglo[41][1]
                    ],
                    [
                        'name' => $arreglo[42][0],
                        'contents' => $arreglo[42][1]
                    ],
                    [
                        'name' => $arreglo[43][0],
                        'contents' => $arreglo[43][1]
                    ],
                    [
                        'name' => $arreglo[44][0],
                        'contents' => $arreglo[44][1]
                    ],
                    [
                        'name' => $arreglo[45][0],
                        'contents' => $arreglo[45][1]
                    ],
                    [
                        'name' => $arreglo[46][0],
                        'contents' => $arreglo[46][1]
                    ],
                    [
                        'name' => $arreglo[47][0],
                        'contents' => $arreglo[47][1]
                    ],
                    [
                        'name' => $arreglo[48][0],
                        'contents' => $arreglo[48][1]
                    ],
                    [
                        'name' => $arreglo[49][0],
                        'contents' => $arreglo[49][1]
                    ],
                    [
                        'name' => $arreglo[50][0],
                        'contents' => $arreglo[50][1]
                    ],
                    [
                        'name' => $arreglo[51][0],
                        'contents' => $arreglo[51][1]
                    ]
                ]
            ];
        }
        if ($aux == 52) {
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
                    ],
                    [
                        'name' => $arreglo[8][0],
                        'contents' => $arreglo[8][1]
                    ],
                    [
                        'name' => $arreglo[9][0],
                        'contents' => $arreglo[9][1]
                    ],
                    [
                        'name' => $arreglo[10][0],
                        'contents' => $arreglo[10][1]
                    ],
                    [
                        'name' => $arreglo[11][0],
                        'contents' => $arreglo[11][1]
                    ],
                    [
                        'name' => $arreglo[12][0],
                        'contents' => $arreglo[12][1]
                    ],
                    [
                        'name' => $arreglo[13][0],
                        'contents' => $arreglo[13][1]
                    ],
                    [
                        'name' => $arreglo[14][0],
                        'contents' => $arreglo[14][1]
                    ],
                    [
                        'name' => $arreglo[15][0],
                        'contents' => $arreglo[15][1]
                    ],
                    [
                        'name' => $arreglo[16][0],
                        'contents' => $arreglo[16][1]
                    ],
                    [
                        'name' => $arreglo[17][0],
                        'contents' => $arreglo[17][1]
                    ],
                    [
                        'name' => $arreglo[18][0],
                        'contents' => $arreglo[18][1]
                    ],
                    [
                        'name' => $arreglo[19][0],
                        'contents' => $arreglo[19][1]
                    ],
                    [
                        'name' => $arreglo[20][0],
                        'contents' => $arreglo[20][1]
                    ],
                    [
                        'name' => $arreglo[21][0],
                        'contents' => $arreglo[21][1]
                    ],
                    [
                        'name' => $arreglo[22][0],
                        'contents' => $arreglo[22][1]
                    ],
                    [
                        'name' => $arreglo[23][0],
                        'contents' => $arreglo[23][1]
                    ],
                    [
                        'name' => $arreglo[24][0],
                        'contents' => $arreglo[24][1]
                    ],
                    [
                        'name' => $arreglo[25][0],
                        'contents' => $arreglo[25][1]
                    ],
                    [
                        'name' => $arreglo[26][0],
                        'contents' => $arreglo[26][1]
                    ],
                    [
                        'name' => $arreglo[27][0],
                        'contents' => $arreglo[27][1]
                    ],
                    [
                        'name' => $arreglo[28][0],
                        'contents' => $arreglo[28][1],
                    ],
                    [
                        'name' => $arreglo[29][0],
                        'contents' => $arreglo[29][1]
                    ],
                    [
                        'name' => $arreglo[30][0],
                        'contents' => $arreglo[30][1]
                    ],
                    [
                        'name' => $arreglo[31][0],
                        'contents' => $arreglo[31][1]
                    ],
                    [
                        'name' => $arreglo[32][0],
                        'contents' => $arreglo[32][1]
                    ],
                    [
                        'name' => $arreglo[33][0],
                        'contents' => $arreglo[33][1]
                    ],
                    [
                        'name' => $arreglo[34][0],
                        'contents' => $arreglo[34][1]
                    ],
                    [
                        'name' => $arreglo[35][0],
                        'contents' => $arreglo[35][1]
                    ],
                    [
                        'name' => $arreglo[36][0],
                        'contents' => $arreglo[36][1]
                    ],
                    [
                        'name' => $arreglo[37][0],
                        'contents' => $arreglo[37][1]
                    ],
                    [
                        'name' => $arreglo[38][0],
                        'contents' => $arreglo[38][1]
                    ],
                    [
                        'name' => $arreglo[39][0],
                        'contents' => $arreglo[39][1]
                    ],
                    [
                        'name' => $arreglo[40][0],
                        'contents' => $arreglo[40][1]
                    ],
                    [
                        'name' => $arreglo[41][0],
                        'contents' => $arreglo[41][1]
                    ],
                    [
                        'name' => $arreglo[42][0],
                        'contents' => $arreglo[42][1]
                    ],
                    [
                        'name' => $arreglo[43][0],
                        'contents' => $arreglo[43][1]
                    ],
                    [
                        'name' => $arreglo[44][0],
                        'contents' => $arreglo[44][1]
                    ],
                    [
                        'name' => $arreglo[45][0],
                        'contents' => $arreglo[45][1]
                    ],
                    [
                        'name' => $arreglo[46][0],
                        'contents' => $arreglo[46][1]
                    ],
                    [
                        'name' => $arreglo[47][0],
                        'contents' => $arreglo[47][1]
                    ],
                    [
                        'name' => $arreglo[48][0],
                        'contents' => $arreglo[48][1]
                    ],
                    [
                        'name' => $arreglo[49][0],
                        'contents' => $arreglo[49][1]
                    ],
                    [
                        'name' => $arreglo[50][0],
                        'contents' => $arreglo[50][1]
                    ],
                    [
                        'name' => $arreglo[51][0],
                        'contents' => $arreglo[51][1]
                    ],
                    [
                        'name' => $arreglo[52][0],
                        'contents' => $arreglo[52][1]
                    ]
                ]
            ];
        }
        return $datos;
    }

    public function  usePost($direccion, $datos)
    {
        try {
            $client = new Client(['timeout' => 15.0, 'connect_timeout' => 15.0]);
            $headers = ['Authorization' => 'Bearer ' . $_SESSION["token"]];
            $options = $datos;
            $request = new Request('POST',  $_SESSION["rapi"] . '/' . $direccion, $headers);
            $res = $client->sendAsync($request, $options)->wait();
            return $res->getBody();
        } catch (\GuzzleHttp\Exception\BadResponseException $e) {
            if ($e->hasResponse()) {
                return $e->getResponse()->getBody()->getContents();
            }
            return json_encode(["status" => 500, "detalles" => "Guzzle Response Error: " . $e->getMessage()]);
        } catch (\Exception $e) {
            return json_encode(["status" => 500, "detalles" => "Guzzle Request Error: " . $e->getMessage()]);
        }
    }

    public function  useGet($direccion)
    {
        try {
            $client = new Client(['timeout' => 15.0, 'connect_timeout' => 15.0]);
            $headers = ['Authorization' => 'Bearer ' . $_SESSION["token"]];
            $request = new Request('GET', $_SESSION["rapi"] . '/' . $direccion, $headers);
            $res = $client->sendAsync($request)->wait();
            return $res->getBody();
        } catch (\GuzzleHttp\Exception\BadResponseException $e) {
            if ($e->hasResponse()) {
                return $e->getResponse()->getBody()->getContents();
            }
            return json_encode(["status" => 500, "detalles" => "Guzzle Response Error: " . $e->getMessage()]);
        } catch (\Exception $e) {
            return json_encode(["status" => 500, "detalles" => "Guzzle Request Error: " . $e->getMessage()]);
        }
    }

    public function  useDelete($direccion)
    {

        $client = new Client(['timeout' => 15.0, 'connect_timeout' => 15.0]);
        $headers = ['Authorization' => 'Bearer ' . $_SESSION["token"]];
        $request = new Request('DELETE', $_SESSION["rapi"] . '/' . $direccion, $headers);
        $res = $client->sendAsync($request)->wait();
        return $res->getBody();
    }
}
