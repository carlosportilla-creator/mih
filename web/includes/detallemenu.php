<?php

// Función para validar y corregir la estructura de las etiquetas de ícono
function validarIcono($icono)
{
    // Validar si la etiqueta contiene una apertura de <i> y un cierre correspondiente
    if (strpos($icono, '</i>') === false) {
        // Si no tiene cierre, se agrega </i> al final
        return $icono . '</i>';
    }
    return $icono;
}
 
function fetchData($url, $method = 'GET', $headers = [], $postFields = '')
{
    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_POSTFIELDS => $postFields,
        CURLOPT_HTTPHEADER => $headers,
    ]);

    $response = curl_exec($curl);
    curl_close($curl);

    return $response;
}

// Generar encabezados para la autenticación
$authHeaders = [ 'Authorization: Bearer ' . $_SESSION["token"] ];

// Obtener páginas para el rol específico
$urlPaginas = $_SESSION["rapi"] . '/paginas-rolact/' . $_SESSION["rol"];
$response = fetchData($urlPaginas, 'GET', $authHeaders);
$array = json_decode($response, true);

// Obtener el menú principal
$urlMenu = $_SESSION["rapi"] . '/menu';
$response2 = fetchData($urlMenu, 'GET', $authHeaders);
$array2 = json_decode($response2, true);

$auxnombre = "collapsePages";
$auxconta = 1;

foreach ($array2 as $value2) {
    if ($value2["id"] > 1) {
        // Opciones del menú raíz
        if ($value2["padre"] == 1) {
            $aux = "";
            $auxnombref = $auxnombre . $auxconta;

            foreach ($array as $value) {
                if ($value2["id"] == $value["menu"]) {
                    $aux .= '<a class="nav-link" href="' . $value["urlpagina"] . '">' . $value["nombre"] . '</a>';
                }
            }

            // Buscar hijos del menú
            $auxmenuhijo = "";
            $auxnombre2 = "collapsePages2";
            $auxconta2 = 1;
   
            if( $aux!="") {

                  foreach ($array2 as $value3) {
                            if ($value3["padre"] == $value2["id"]) {
                                $auxnombref2 = $auxnombre2 . $auxconta2;
                                $auxmenuhijo = '<a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#' . $auxnombref2 . '" aria-expanded="false" aria-controls="' . $auxnombref . '">
                                        <div class="nav-link-icon">
                                        <i data-feather="users"></i>
                                        </div>
                                        ' . $value3["nombre"] . '
                                        <div class="sidenav-collapse-arrow">
                                        <i class="fas fa-angle-down"></i>
                                        </div>
                                    </a>
                                    <div class="collapse bg-dark" id="' . $auxnombref2 . '" data-bs-parent="#accordionSidenav">
                                    <nav class="sidenav-menu-nested nav">' . $aux . '</nav>
                                    </div>';
                                $auxconta2++;
                            }
                        }

                          // Validar la estructura del ícono antes de usarlo
            $auxicono = $value2["icono"] ?: "<i data-feather='activity'></i>";
            $auxicono = validarIcono($auxicono);  // Validación de ícono con la nueva función

            $auxTit = ($value2["titulo"] != "") ? '<div class="sidenav-menu-heading">' . $value2["titulo"] . '</div>' : '';

            echo $auxTit . '<a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#' . $auxnombref . '" aria-expanded="false" aria-controls="' . $auxnombref . '">
                    <div class="nav-link-icon">
                    ' . $auxicono . '
                    </div>
                    ' . $value2["nombre"] . '
                    <div class="sidenav-collapse-arrow">
                    <i class="fas fa-angle-down"></i>
                    </div>
                </a>
                <div class="collapse bg-dark" id="' . $auxnombref . '" data-bs-parent="#accordionSidenav">
                <nav class="sidenav-menu-nested nav">
                    ' . $auxmenuhijo . '
                    ' . $aux . '
                </nav>
                </div>';
            $auxconta++;
            $aux = "";

                
            }
          
          
        }
    }
}
