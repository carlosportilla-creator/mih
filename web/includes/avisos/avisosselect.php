<?php

// Inicializar variable de opción seleccionada
$opcCli = isset($opcCli) ? $opcCli : "";

$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] . '/avisos',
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


if (isset($array['detalle']) && is_array($array['detalle'])) {
    foreach ($array['detalle'] as $value) {
        $seleccionado = "";
        if (isset($value["nombre"]) && $value["nombre"] == $opcCli) {
            $seleccionado = "selected";
        }
        echo ' <option value="' . $value["id"] . '" ' . $seleccionado . '>' . $value["nombre"] . '</option>';
    }
}
