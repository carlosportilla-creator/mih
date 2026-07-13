<?php

// Verifica si $opcCompania está definida, si no le asigna un valor por defecto
$opcCompania = isset($opcCompania) ? $opcCompania : "";

$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] . '/companiaot/'.$uno,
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

if (isset($json["cd_error"]) || !is_array($array)) {
    $array = [];
} else {
    // If it's a single object (associative array), wrap it in an array
    if (count($array) > 0 && !isset($array[0])) {
        $array = [$array];
    }
}

// Ordenar alfabéticamente por nombre
if (is_array($array)) {
    usort($array, function ($a, $b) {
        return strcasecmp($a['nombre'], $b['nombre']);
    });
}

echo ' <option value="0">Seleccione</option>';

if (is_array($array)) {
    if ($opcCompania != "") {
        foreach ($array as $value) {
            $rut = isset($value["rut"]) ? $value["rut"] : "";
            $codigopais = isset($value["codigopais"]) ? $value["codigopais"] : "";
            $seleccionado = "";
            if (isset($value["nombre"]) && $value["nombre"] == $opcCompania) {
                $seleccionado = "selected";
            }
            $nombre = isset($value["nombre"]) ? mb_strtoupper($value["nombre"]) : "";
            echo ' <option value="' . (isset($value["id"]) ? $value["id"] : "") . '" pais="' . $codigopais . '" rut="' . $rut . '"  ' . $seleccionado . '>' . $nombre . '</option>';
        }
    } else {
        foreach ($array as $value) {
            $rut = isset($value["rut"]) ? $value["rut"] : "";
            $codigopais = isset($value["codigopais"]) ? $value["codigopais"] : "";
            $nombre = isset($value["nombre"]) ? mb_strtoupper($value["nombre"]) : "";
            echo ' <option value="' . (isset($value["id"]) ? $value["id"] : "") . '"  pais="' . $codigopais . '" rut="' . $rut . '"  >' . $nombre . '</option>';
        }
    }
}
