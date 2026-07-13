<?php

$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] . '/agentes',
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

if ($opcCli != "") {
    echo ' <option value="0">Seleccione</option>';
    foreach ($array as $value) {
        $seleccionado = "";
        if (trim($value["codigoagente"]) == trim($opcCli)) {
            $seleccionado = "selected";
        }
        echo ' <option value="' . $value["codigoagente"] . '"  value2="' . $value["id"] . '" ' . $seleccionado . '>' . $value["razonsocial"] . '</option>';
    }
} else {
    echo ' <option value="0">-Seleccione</option>';
    foreach ($array as $value) {
        echo ' <option  value="' . $value["codigoagente"] . '" value2="' . $value["id"] . '">' . $value["razonsocial"] . '</option>';
    }
}
