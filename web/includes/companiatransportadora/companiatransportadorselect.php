<?php

// Verifica si $opcCompania está definida, si no le asigna un valor por defecto
$opcCompania = isset($opcCompania) ? $opcCompania : "";

$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] . '/companiatransportadora',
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

$json = json_decode($response, true);
$array = isset($json["detalle"]) ? $json["detalle"] : $json;

// Ordenar alfabéticamente por nombre
if (is_array($array)) {
    usort($array, function ($a, $b) {
        return strcasecmp($a['nombre'], $b['nombre']);
    });
}

echo ' <option value="0">Seleccione</option>';

if ($opcCompania != "") {
    foreach ($array as $value) {
        if ($value["rut"] != "") {
            $seleccionado = "";
            if ($value["nombre"] == $opcCompania) {
                $seleccionado = "selected";
            }
            echo ' <option value="' . $value["id"] . '" pais="' . $value["codigopais"] . '" rut="' . $value["rut"] . '"  ' . $seleccionado . '>' . mb_strtoupper($value["nombre"]) . '</option>';
        }
    }
} else {
    foreach ($array as $value) {
        if ($value["rut"] != "") {
            echo ' <option value="' . $value["id"] . '"  pais="' . $value["codigopais"] . '" rut="' . $value["rut"] . '"  >' . mb_strtoupper($value["nombre"]) . '</option>';
        }
    }
}
