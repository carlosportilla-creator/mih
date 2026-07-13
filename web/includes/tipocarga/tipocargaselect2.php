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
$array = isset($json["detalle"]) ? $json["detalle"] : (is_array($json) ? $json : []);

echo "<option value=\"0\">Seleccione..</option>";
foreach ($array as $value) {
    if (isset($value["codigo"]) && isset($value["nombre"])) {
        if (isset($opcSelect) && trim((string)$value["codigo"]) == trim((string)$opcSelect)) {
            echo '<option value="'.$value["id"].'" selected>'.$value["nombre"].'</option>';
        } else {
            echo '<option value="'.$value["id"].'">'.$value["nombre"].'</option>';
        }
    }
}
?>
