<?php

// Inicializar variable $paisOpc si no está definida
$paisOpc = isset($paisOpc) ? $paisOpc : 0;

$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] . '/paises',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'GET',
    CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
    ),
));


$response = curl_exec($curl);

curl_close($curl);

$array = json_decode($response, true);
echo ' <option value="0">Seleccione</option>';


if ($paisOpc > 0) {

    foreach ($array as $value) {
        $seleccionado = "";
        if ($value["codigo"] == $paisOpc) {
            $seleccionado = "selected";
        }
        echo ' <option value="' . $value["codigo"] . '" ' . $seleccionado . '>' . $value["nombre"] . '</option>';
    }
} else {

    foreach ($array as $value) {
        echo ' <option value="' . $value["codigo"] . '">' . $value["nombre"] . '</option>';
    }
}
