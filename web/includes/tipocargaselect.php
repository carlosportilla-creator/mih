<?php

$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] .'/tipocarga',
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
// Compatibilidad V2: la data está en "detalle" si el status es 200
$array = isset($json["detalle"]) ? $json["detalle"] : (is_array($json) ? $json : []);

foreach ($array as $value) {
    if (isset($value["codigo"]) && isset($value["nombre"])) {
        echo '<option value="'.$value["id"].'">'.$value["nombre"].'</option>';
    }
}
?>
